<?php
/**
 * Template Name: Instruções técnicas
 *
 * Vídeos de orientação sobre o material Torcisão, num layout parecido com o do YouTube:
 *  - lateral esquerda: Vídeos / Shorts e os temas (segmentos) que filtram a lista;
 *  - centro: o vídeo grande, com título, texto e botões de contato;
 *  - direita: a playlist do tema escolhido.
 * Os vídeos e os temas ficam em inc/torcisao-conteudos-2026.php
 * (torcisao_instrucoes_videos e torcisao_instrucoes_topics). O texto do editor da página
 * aparece abaixo dos vídeos.
 *
 * Funciona sem JavaScript: os temas e a playlist são links (?tema=, ?v=, ?ver=shorts).
 * Com JavaScript, a troca acontece na hora, sem recarregar. O player do YouTube só carrega
 * quando a pessoa clica (miniatura antes), para não pesar a página.
 *
 * @package Torcisao_Trefilados
 */
get_header();

$all_videos = function_exists('torcisao_instrucoes_videos') ? torcisao_instrucoes_videos() : [];
$all_topics = function_exists('torcisao_instrucoes_topics') ? torcisao_instrucoes_topics() : [];
$contact_url = function_exists('torcisao_contact_url') ? torcisao_contact_url('pt') : home_url('/contato/');
$whatsapp = 'https://wa.me/551123349989?text=' . rawurlencode('Olá! Vi as instruções técnicas no site da Torcisão e tenho uma dúvida sobre o material.');
$channel_url = 'https://www.youtube.com/@TorcisaoTrefilados';

/* Normaliza a lista: id seguro, tipo e temas válidos. */
$items = [];
foreach ($all_videos as $v) {
    $id = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($v['id'] ?? ''));
    if ($id === '') continue;
    $items[] = [
        'id' => $id,
        'type' => (($v['type'] ?? 'video') === 'short') ? 'short' : 'video',
        'title' => (string) ($v['title'] ?? ''),
        'text' => (string) ($v['text'] ?? ''),
        'duration' => (string) ($v['duration'] ?? ''),
        'topics' => array_values(array_filter((array) ($v['topics'] ?? []), function ($t) use ($all_topics) { return isset($all_topics[$t]); })),
        'product' => !empty($v['product']['label']) ? ['label' => (string) $v['product']['label'], 'url' => home_url((string) $v['product']['url'])] : null,
    ];
}
$videos = array_values(array_filter($items, function ($v) { return $v['type'] === 'video'; }));
$shorts = array_values(array_filter($items, function ($v) { return $v['type'] === 'short'; }));

/* Só mostra temas que têm pelo menos um vídeo ou short. */
$topic_counts = [];
foreach ($items as $v) foreach ($v['topics'] as $t) $topic_counts[$t][$v['type']] = ($topic_counts[$t][$v['type']] ?? 0) + 1;
$topics = array_filter($all_topics, function ($k) use ($topic_counts) { return !empty($topic_counts[$k]); }, ARRAY_FILTER_USE_KEY);

/* Estado inicial vindo da URL (também é o que funciona sem JavaScript). */
$q_topic = isset($_GET['tema']) ? sanitize_key(wp_unslash($_GET['tema'])) : '';
$cur_topic = isset($topics[$q_topic]) ? $q_topic : '';
$in_topic = function ($v) use (&$cur_topic) { return $cur_topic === '' || in_array($cur_topic, $v['topics'], true); };
$has_long = (bool) array_filter($videos, $in_topic);
$cur_view = (isset($_GET['ver']) && $_GET['ver'] === 'shorts' && $shorts) || (!$has_long && $shorts) ? 'shorts' : 'videos';
$q_v = isset($_GET['v']) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string) wp_unslash($_GET['v'])) : '';
$current = null;
foreach ($videos as $v) if ($v['id'] === $q_v) { $current = $v; break; }
if (!$current) foreach ($videos as $v) if ($in_topic($v)) { $current = $v; break; }
if (!$current && $videos) $current = $videos[0];

$page_url = get_permalink();
$tor_url = function ($args) use ($page_url) {
    $args = array_filter($args, function ($x) { return $x !== '' && $x !== null; });
    return $args ? add_query_arg($args, $page_url) : $page_url;
};
$thumb = function ($v, $eager = false) {
    if ($v['type'] === 'short') {
        $src = 'https://i.ytimg.com/vi/' . $v['id'] . '/oardefault.jpg';
        $fix = "onerror=\"if(!this.dataset.f){this.dataset.f=1;this.src=this.src.replace('oardefault','hqdefault');}\"";
        $wh = 'width="1080" height="1920"';
    } else {
        $src = 'https://i.ytimg.com/vi/' . $v['id'] . '/maxresdefault.jpg';
        $fix = "onload=\"if(this.naturalWidth<200&&!this.dataset.f){this.dataset.f=1;this.src=this.src.replace('maxresdefault','sddefault');}\" onerror=\"if(!this.dataset.f){this.dataset.f=1;this.src=this.src.replace('maxresdefault','sddefault');}\"";
        $wh = 'width="1280" height="720"';
    }
    return '<img src="' . esc_url($src) . '" ' . $fix . ' alt="" ' . $wh . ' ' . ($eager ? 'fetchpriority="high"' : 'loading="lazy"') . ' decoding="async">';
};
$play_icon = '<span class="tor-it-play-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>';
$topic_labels = function ($v) use ($all_topics) { return implode(' · ', array_map(function ($t) use ($all_topics) { return $all_topics[$t]; }, $v['topics'])); };
/* Contagem da lateral: vídeos + shorts de cada tema. */
$count_in = function ($topic) use ($items) {
    $n = 0;
    foreach ($items as $v) if ($topic === '' || in_array($topic, $v['topics'], true)) $n++;
    return $n;
};
?>
<style>
.tor-it-page{padding-top:40px;background:var(--th-bg,#f5f3f1);color:var(--th-ink,#18191b);min-height:70vh}
.tor-it-container{width:min(1560px,calc(100% - 48px));margin:0 auto}
.tor-it-hero{padding:0 0 20px;display:flex;align-items:flex-end;justify-content:space-between;gap:24px;flex-wrap:wrap}
.tor-it-kicker{display:inline-flex;align-items:center;gap:6px;border-radius:999px;background:#fff1e8;color:#ef6f21;font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;padding:7px 12px;text-decoration:none}
.tor-it-hero h1{margin:12px 0 0;font-size:clamp(2rem,3.4vw,2.8rem);line-height:1.05;font-weight:800;letter-spacing:-.04em;color:#ef7b30}
.tor-it-hero>div{flex:1 1 520px;min-width:0}
.tor-it-hero p{max-width:none;text-wrap:pretty;margin:10px 0 0;color:#747a80;font-size:1rem;line-height:1.55}
.tor-it-channel{display:inline-flex;align-items:center;gap:8px;min-height:42px;padding:0 18px;border-radius:999px;border:1px solid rgba(24,25,27,.14);color:inherit;font-weight:700;font-size:.9rem;text-decoration:none;background:#fff}
.tor-it-channel i{color:#e62117;font-size:1.15rem}.tor-it-channel:hover{border-color:#ef7b30;color:#ef6f21}

/* Layout em 3 colunas, como o YouTube */
.tor-vt{display:grid;grid-template-columns:220px minmax(0,1fr) 400px;gap:28px;align-items:start;padding-bottom:70px}
.tor-vt[data-view="shorts"]{grid-template-columns:220px minmax(0,1fr)}
.tor-vt[data-view="shorts"] .tor-vt-watch,.tor-vt[data-view="shorts"] .tor-vt-list{display:none}
.tor-vt[data-view="videos"] .tor-vt-shorts{display:none}
.tor-vt-shorts{grid-column:2}

/* Lateral */
.tor-vt-side{position:sticky;top:110px;display:flex;flex-direction:column;gap:2px}
.tor-vt-side-title{margin:16px 12px 6px;font-size:.74rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#8a9096}
.tor-vt-side hr{margin:12px 8px;border:0;border-top:1px solid rgba(24,25,27,.1);opacity:1}
.tor-vt-nav{display:flex;align-items:center;gap:14px;min-height:42px;padding:0 12px;border-radius:12px;color:inherit;text-decoration:none;font-weight:600;font-size:.94rem;line-height:1.2;transition:background .15s ease}
.tor-vt-nav i{font-size:1.15rem;width:22px;text-align:center;color:#5f656b}
.tor-vt-nav:hover{background:rgba(24,25,27,.06);color:inherit}
.tor-vt-nav[aria-current="true"]{background:#fff1e8;color:#d9601a;font-weight:800}
.tor-vt-nav[aria-current="true"] i{color:#ef7b30}
.tor-vt-nav .tor-vt-count{margin-left:auto;font-size:.76rem;font-weight:700;color:#8a9096}
.tor-vt-dot{width:8px;height:8px;border-radius:50%;background:#c9cdd1;margin:0 7px;flex:0 0 auto}
.tor-vt-nav[aria-current="true"] .tor-vt-dot{background:#ef7b30}

/* Player grande */
.tor-it-player{position:relative;aspect-ratio:16/9;background:#111;border-radius:18px;overflow:hidden;min-width:0}
.tor-it-player iframe,.tor-it-play,.tor-it-play img{position:absolute;inset:0;width:100%;height:100%;border:0}
.tor-it-play{padding:0;cursor:pointer;background:#111;display:block}
.tor-it-play img{object-fit:cover;opacity:.96;transition:opacity .2s ease}
.tor-it-play:hover img,.tor-it-play:focus-visible img{opacity:1}
.tor-it-play-icon{position:absolute;left:50%;top:50%;width:72px;height:72px;transform:translate(-50%,-50%);display:grid;place-items:center;border-radius:50%;background:#ef7b30;color:#fff;box-shadow:0 14px 34px rgba(0,0,0,.28);transition:transform .2s ease}
.tor-it-play-icon svg{width:30px;height:30px;margin-left:4px}
.tor-it-play:hover .tor-it-play-icon,.tor-it-play:focus-visible .tor-it-play-icon{transform:translate(-50%,-50%) scale(1.07)}
.tor-it-play:focus-visible{outline:3px solid #ef7b30;outline-offset:-3px}
.tor-vt-info{padding:18px 2px 0}
.tor-vt-info h2{margin:10px 0 0;font-size:1.45rem;line-height:1.2;font-weight:800;letter-spacing:-.02em}
.tor-vt-tags{display:flex;flex-wrap:wrap;gap:8px}
.tor-vt-tag{display:inline-flex;align-items:center;min-height:28px;padding:0 12px;border-radius:999px;background:rgba(24,25,27,.06);color:#5f656b;font-size:.78rem;font-weight:700;text-decoration:none;border:0;cursor:pointer;font-family:inherit}
.tor-vt-tag:hover{background:#fff1e8;color:#ef6f21}
.tor-vt-tag--product{background:#ef7b30;color:#fff}.tor-vt-tag--product:hover{background:#e0661c;color:#fff}
.tor-vt-actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}
.tor-it-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;border-radius:999px;padding:0 20px;font-weight:800;font-size:.88rem;text-decoration:none;background:#ef7b30;color:#fff}
.tor-it-btn--ghost{background:rgba(24,25,27,.06);color:inherit}
.tor-it-btn:hover{filter:brightness(1.05);color:#fff}.tor-it-btn--ghost:hover{background:#fff1e8;color:#ef6f21;filter:none}
.tor-vt-desc{margin-top:16px;background:#fff;border:1px solid rgba(24,25,27,.08);border-radius:16px;padding:16px 18px;color:#4a4f55;line-height:1.7;font-size:.95rem}
.tor-vt-desc p{margin:0}

/* Playlist à direita */
.tor-vt-list{background:#fff;border:1px solid rgba(24,25,27,.09);border-radius:18px;overflow:hidden;position:sticky;top:110px;max-height:calc(100vh - 140px);display:flex;flex-direction:column}
.tor-vt-list-head{padding:16px 18px 12px;border-bottom:1px solid rgba(24,25,27,.08)}
.tor-vt-list-head h2{margin:0;font-size:1.08rem;font-weight:800;letter-spacing:-.01em}
.tor-vt-list-head p{margin:4px 0 0;color:#8a9096;font-size:.8rem}
.tor-vt-items{list-style:none;margin:0;padding:8px 0;overflow:auto}
.tor-vt-item a{display:grid;grid-template-columns:22px 144px minmax(0,1fr);gap:10px;align-items:start;padding:8px 14px 8px 8px;color:inherit;text-decoration:none}
.tor-vt-item a:hover{background:rgba(24,25,27,.04)}
.tor-vt-item[aria-current="true"] a{background:#fff1e8}
.tor-vt-idx{align-self:center;text-align:center;font-size:.75rem;color:#8a9096;font-weight:700}
.tor-vt-item[aria-current="true"] .tor-vt-idx{color:#ef7b30}
.tor-vt-thumb{position:relative;aspect-ratio:16/9;border-radius:10px;overflow:hidden;background:#222}
.tor-vt-thumb img{width:100%;height:100%;object-fit:cover;display:block}
.tor-vt-dur{position:absolute;right:6px;bottom:6px;background:rgba(0,0,0,.8);color:#fff;font-size:.7rem;font-weight:700;padding:2px 5px;border-radius:5px}
.tor-vt-item h3{margin:0;font-size:.9rem;line-height:1.3;font-weight:700;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.tor-vt-item small{display:block;margin-top:4px;color:#8a9096;font-size:.76rem}
.tor-vt-empty{padding:18px;color:#8a9096;font-size:.9rem}

/* Shorts */
.tor-vt-shelf{grid-column:2;margin-top:6px}
.tor-vt-side{grid-row:1/span 3}.tor-vt-list{grid-column:3;grid-row:1/span 2}
.tor-vt[data-view="shorts"] .tor-vt-shelf{display:none}
.tor-vt-shelf-head,.tor-vt-shorts-head{display:flex;align-items:center;gap:10px;margin:0 0 14px}
.tor-vt-shelf-head h2,.tor-vt-shorts-head h2{margin:0;font-size:1.2rem;font-weight:800;letter-spacing:-.01em}
.tor-vt-shelf-head i,.tor-vt-shorts-head i{color:#ef7b30;font-size:1.25rem}
.tor-vt-shorts-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:18px}
.tor-vt-shelf .tor-vt-shorts-grid{grid-template-columns:repeat(auto-fill,minmax(170px,210px))}
.tor-vt-short h3{margin:10px 2px 0;font-size:.9rem;line-height:1.3;font-weight:700}
.tor-vt-short small{display:block;margin:3px 2px 0;color:#8a9096;font-size:.76rem}
.tor-vt-short .tor-it-player{aspect-ratio:9/16;border-radius:14px}
.tor-vt-short .tor-it-play-icon{width:56px;height:56px}
.tor-vt-shorts>p.tor-vt-empty{padding:0}

.tor-it-content{margin-top:30px;background:#fff;border:1px solid rgba(24,25,27,.09);border-radius:18px;padding:26px;line-height:1.75;color:#3d4146}
.tor-it-content>*:first-child{margin-top:0}.tor-it-content>*:last-child{margin-bottom:0}
.tor-it-content h2,.tor-it-content h3{color:var(--th-ink,#18191b);font-weight:800;letter-spacing:-.02em}

/* Modo escuro */
html[data-bs-theme="dark"] .tor-it-page{background:#101112;color:#f7f7f7}
html[data-bs-theme="dark"] .tor-vt-list,html[data-bs-theme="dark"] .tor-vt-desc,html[data-bs-theme="dark"] .tor-it-content,html[data-bs-theme="dark"] .tor-it-channel{background:#1c1d1f;border-color:rgba(255,255,255,.1)}
html[data-bs-theme="dark"] .tor-vt-list-head{border-color:rgba(255,255,255,.08)}
html[data-bs-theme="dark"] .tor-it-hero p,html[data-bs-theme="dark"] .tor-vt-desc,html[data-bs-theme="dark"] .tor-it-content{color:#b9bec3}
html[data-bs-theme="dark"] .tor-it-content h2,html[data-bs-theme="dark"] .tor-it-content h3{color:#f7f7f7}
html[data-bs-theme="dark"] .tor-it-kicker{background:rgba(239,123,48,.16)}
html[data-bs-theme="dark"] .tor-vt-nav i{color:#b9bec3}
html[data-bs-theme="dark"] .tor-vt-nav:hover,html[data-bs-theme="dark"] .tor-vt-item a:hover{background:rgba(255,255,255,.06)}
html[data-bs-theme="dark"] .tor-vt-nav[aria-current="true"],html[data-bs-theme="dark"] .tor-vt-item[aria-current="true"] a{background:rgba(239,123,48,.16);color:#ffb27f}
html[data-bs-theme="dark"] .tor-vt-side hr{border-color:rgba(255,255,255,.1)}
html[data-bs-theme="dark"] .tor-vt-tag,html[data-bs-theme="dark"] .tor-it-btn--ghost{background:rgba(255,255,255,.08);color:#e3e5e7}
html[data-bs-theme="dark"] .tor-vt-tag--product{background:#ef7b30;color:#fff}

/* Telas médias: playlist desce para baixo do vídeo */
@media(max-width:1280px){
  .tor-vt{grid-template-columns:200px minmax(0,1fr)}
  .tor-vt-list{grid-column:2;grid-row:auto;position:static;max-height:none}
  .tor-vt-shelf{grid-column:2}
}
/* Tablet e celular: a lateral vira uma faixa de botões no topo */
@media(max-width:900px){
  .tor-it-page{padding-top:24px}
  .tor-vt,.tor-vt[data-view="shorts"]{grid-template-columns:minmax(0,1fr);gap:18px}
  .tor-vt-list,.tor-vt-shelf,.tor-vt-shorts{grid-column:auto}
  .tor-vt-side{grid-row:auto}
  .tor-vt-side{position:static;flex-direction:row;gap:8px;overflow-x:auto;padding:2px 0 6px;margin:0 -2px;scrollbar-width:none}
  .tor-vt-side::-webkit-scrollbar{display:none}
  .tor-vt-side hr,.tor-vt-side-title,.tor-vt-side .tor-vt-count,.tor-vt-dot{display:none}
  .tor-vt-nav{flex:0 0 auto;min-height:38px;padding:0 14px;gap:8px;border-radius:999px;background:rgba(24,25,27,.06);font-size:.86rem;white-space:nowrap}
  .tor-vt-nav i{width:auto;font-size:1rem}
  html[data-bs-theme="dark"] .tor-vt-nav{background:rgba(255,255,255,.08)}
}
@media(max-width:620px){
  .tor-it-container{width:min(100% - 28px,1560px)}
  .tor-it-hero{padding:0 0 14px}
  .tor-it-player{border-radius:14px}
  .tor-it-play-icon{width:60px;height:60px}
  .tor-vt-info h2{font-size:1.22rem}
  .tor-vt-actions .tor-it-btn{flex:1 1 auto}
  .tor-vt-item a{grid-template-columns:132px minmax(0,1fr);padding:8px 12px}
  .tor-vt-idx{display:none}
  .tor-vt-shorts-grid,.tor-vt-shelf .tor-vt-shorts-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
  .tor-it-content{padding:20px}
}
@media(prefers-reduced-motion:reduce){.tor-it-play img,.tor-it-play-icon,.tor-vt-nav{transition:none}}
</style>
<main class="tor-it-page" id="tor-it-page">
<script>
/* Encaixa o começo da página logo abaixo do cabeçalho fixo (que muda de altura com a
   faixa de cotação e no celular), sem sobrar nem faltar espaço. */
(function(){
    var page=document.getElementById('tor-it-page'),h=document.getElementById('torHeader');
    if(!page||!h)return;
    function fit(){
        if(window.scrollY>5)return; /* mede só com a página no topo, quando o cabeçalho está no tamanho cheio */
        var bottom=h.getBoundingClientRect().bottom;
        var top=page.getBoundingClientRect().top+window.scrollY;
        page.style.paddingTop=Math.max(0,Math.round(bottom-top+22))+'px';
    }
    fit();window.addEventListener('load',fit);window.addEventListener('resize',fit);
})();
</script>
    <div class="tor-it-container">
    <section class="tor-it-hero">
        <div>
            <span class="tor-it-kicker">Orientação técnica</span>
            <h1><?php echo esc_html(get_the_title() ?: 'Instruções técnicas'); ?></h1>
            <p>Vídeos da equipe Torcisão com orientações sobre o nosso material. Escolha um tema para ver só os vídeos dele.</p>
        </div>
        <a class="tor-it-channel" href="<?php echo esc_url($channel_url); ?>" target="_blank" rel="noopener"><i class="bi bi-youtube" aria-hidden="true"></i> Inscreva-se no canal</a>
    </section>

    <div class="tor-vt" data-view="<?php echo esc_attr($cur_view); ?>" data-topic="<?php echo esc_attr($cur_topic); ?>">
        <nav class="tor-vt-side" aria-label="Vídeos por tema">
            <?php if ($videos) : ?>
            <a class="tor-vt-nav" data-view-link="videos" href="<?php echo esc_url($tor_url(['tema' => $cur_topic])); ?>" aria-current="<?php echo $cur_view === 'videos' ? 'true' : 'false'; ?>"><i class="bi bi-play-btn" aria-hidden="true"></i> Vídeos</a>
            <?php endif; ?>
            <?php if ($shorts) : ?>
            <a class="tor-vt-nav" data-view-link="shorts" href="<?php echo esc_url($tor_url(['ver' => 'shorts', 'tema' => $cur_topic])); ?>" aria-current="<?php echo $cur_view === 'shorts' ? 'true' : 'false'; ?>"><i class="bi bi-phone" aria-hidden="true"></i> Shorts</a>
            <?php endif; ?>
            <hr>
            <span class="tor-vt-side-title">Temas</span>
            <a class="tor-vt-nav" data-topic-link="" href="<?php echo esc_url($tor_url(['ver' => $cur_view === 'shorts' ? 'shorts' : ''])); ?>" aria-current="<?php echo $cur_topic === '' ? 'true' : 'false'; ?>"><span class="tor-vt-dot" aria-hidden="true"></span> Todos os temas<span class="tor-vt-count" data-count=""><?php echo (int) $count_in(''); ?></span></a>
            <?php foreach ($topics as $key => $label) : $n = $count_in($key); ?>
            <a class="tor-vt-nav" data-topic-link="<?php echo esc_attr($key); ?>" href="<?php echo esc_url($tor_url(['tema' => $key, 'ver' => $cur_view === 'shorts' ? 'shorts' : ''])); ?>" aria-current="<?php echo $cur_topic === $key ? 'true' : 'false'; ?>"><span class="tor-vt-dot" aria-hidden="true"></span> <?php echo esc_html($label); ?><span class="tor-vt-count" data-count="<?php echo esc_attr($key); ?>"><?php echo (int) $n; ?></span></a>
            <?php endforeach; ?>
        </nav>

        <?php if ($current) : ?>
        <section class="tor-vt-watch" aria-label="Vídeo em destaque">
            <div class="tor-it-player" id="tor-vt-main" data-yt="<?php echo esc_attr($current['id']); ?>">
                <button type="button" class="tor-it-play" aria-label="<?php echo esc_attr('Assistir: ' . $current['title']); ?>"><?php echo $thumb($current, true); echo $play_icon; ?></button>
                <noscript><a href="https://www.youtube.com/watch?v=<?php echo esc_attr($current['id']); ?>" target="_blank" rel="noopener">Assistir no YouTube</a></noscript>
            </div>
            <div class="tor-vt-info">
                <div class="tor-vt-tags" id="tor-vt-tags">
                    <?php if ($current['product']) : ?><a class="tor-vt-tag tor-vt-tag--product" href="<?php echo esc_url($current['product']['url']); ?>"><?php echo esc_html($current['product']['label']); ?></a><?php endif; ?>
                    <?php foreach ($current['topics'] as $t) : if ($current['product'] && $all_topics[$t] === $current['product']['label']) continue; ?>
                    <a class="tor-vt-tag" data-topic-link="<?php echo esc_attr($t); ?>" href="<?php echo esc_url($tor_url(['tema' => $t])); ?>"><?php echo esc_html($all_topics[$t]); ?></a>
                    <?php endforeach; ?>
                </div>
                <h2 id="tor-vt-title"><?php echo esc_html($current['title']); ?></h2>
                <div class="tor-vt-actions">
                    <a class="tor-it-btn" href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> Tirar uma dúvida</a>
                    <?php if ($contact_url) : ?><a class="tor-it-btn tor-it-btn--ghost" href="<?php echo esc_url($contact_url); ?>"><i class="bi bi-envelope" aria-hidden="true"></i> Falar com a equipe</a><?php endif; ?>
                    <a class="tor-it-btn tor-it-btn--ghost" id="tor-vt-yt" href="https://www.youtube.com/watch?v=<?php echo esc_attr($current['id']); ?>" target="_blank" rel="noopener"><i class="bi bi-youtube" aria-hidden="true"></i> Ver no YouTube</a>
                </div>
                <div class="tor-vt-desc"><p id="tor-vt-text"><?php echo esc_html($current['text']); ?></p></div>
            </div>

        </section>

        <aside class="tor-vt-list" aria-label="Playlist">
            <div class="tor-vt-list-head">
                <h2 id="tor-vt-list-title"><?php echo esc_html($cur_topic ? $topics[$cur_topic] : 'Todos os vídeos'); ?></h2>
                <p><span id="tor-vt-list-pos"></span>Torcisão Trefilados</p>
            </div>
            <ol class="tor-vt-items">
                <?php foreach ($videos as $i => $v) : ?>
                <li class="tor-vt-item" data-id="<?php echo esc_attr($v['id']); ?>" data-topics="<?php echo esc_attr(implode(' ', $v['topics'])); ?>" aria-current="<?php echo $v['id'] === $current['id'] ? 'true' : 'false'; ?>"<?php echo $in_topic($v) ? '' : ' hidden'; ?>>
                    <a href="<?php echo esc_url($tor_url(['v' => $v['id'], 'tema' => $cur_topic])); ?>">
                        <span class="tor-vt-idx"><?php echo $v['id'] === $current['id'] ? '▶' : (int) ($i + 1); ?></span>
                        <span class="tor-vt-thumb"><img src="https://i.ytimg.com/vi/<?php echo esc_attr($v['id']); ?>/mqdefault.jpg" alt="" width="320" height="180" loading="lazy" decoding="async"><?php if ($v['duration']) : ?><span class="tor-vt-dur"><?php echo esc_html($v['duration']); ?></span><?php endif; ?></span>
                        <div><h3><?php echo esc_html($v["title"]); ?></h3><small><?php echo esc_html($topic_labels($v)); ?></small></div>
                    </a>
                </li>
                <?php endforeach; ?>
            </ol>
            <p class="tor-vt-empty" id="tor-vt-list-empty" hidden>Ainda não temos vídeos longos neste tema. Veja os Shorts ou escolha outro tema.</p>
        </aside>

        <?php if ($shorts) : ?>
            <div class="tor-vt-shelf" id="tor-vt-shelf">
                <div class="tor-vt-shelf-head"><i class="bi bi-phone" aria-hidden="true"></i><h2>Shorts</h2></div>
                <div class="tor-vt-shorts-grid">
                    <?php foreach ($shorts as $s) : ?>
                    <article class="tor-vt-short" data-topics="<?php echo esc_attr(implode(' ', $s['topics'])); ?>"<?php echo $in_topic($s) ? '' : ' hidden'; ?>>
                        <div class="tor-it-player" data-yt="<?php echo esc_attr($s['id']); ?>" data-short="1"><button type="button" class="tor-it-play" aria-label="<?php echo esc_attr('Assistir: ' . $s['title']); ?>"><?php echo $thumb($s); echo $play_icon; ?></button></div>
                        <h3><?php echo esc_html($s['title']); ?></h3>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($shorts) : ?>
        <section class="tor-vt-shorts" aria-label="Shorts">
            <div class="tor-vt-shorts-head"><i class="bi bi-phone" aria-hidden="true"></i><h2 id="tor-vt-shorts-title">Shorts<?php echo $cur_topic ? ' · ' . esc_html($topics[$cur_topic]) : ''; ?></h2></div>
            <div class="tor-vt-shorts-grid">
                <?php foreach ($shorts as $s) : ?>
                <article class="tor-vt-short" data-topics="<?php echo esc_attr(implode(' ', $s['topics'])); ?>"<?php echo $in_topic($s) ? '' : ' hidden'; ?>>
                    <div class="tor-it-player" data-yt="<?php echo esc_attr($s['id']); ?>" data-short="1"><button type="button" class="tor-it-play" aria-label="<?php echo esc_attr('Assistir: ' . $s['title']); ?>"><?php echo $thumb($s); echo $play_icon; ?></button></div>
                    <h3><?php echo esc_html($s['title']); ?></h3>
                    <small><?php echo esc_html($topic_labels($s)); ?></small>
                </article>
                <?php endforeach; ?>
            </div>
            <p class="tor-vt-empty" id="tor-vt-shorts-empty" hidden>Ainda não temos shorts neste tema.</p>
        </section>
        <?php endif; ?>
    </div>

    <?php while (have_posts()) : the_post(); if (trim((string) get_the_content()) !== '') : ?>
    <div class="tor-it-content" style="margin-bottom:70px"><?php the_content(); ?></div>
    <?php endif; endwhile; ?>
    </div>
</main>
<script id="tor-vt-data" type="application/json"><?php echo wp_json_encode(['videos' => $videos, 'topics' => $topics], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP); ?></script>
<script>
(function(){
    var root=document.querySelector('.tor-vt');if(!root)return;
    var data={};try{data=JSON.parse(document.getElementById('tor-vt-data').textContent);}catch(e){}
    var videos=data.videos||[],topics=data.topics||{},byId={};
    videos.forEach(function(v){byId[v.id]=v;});
    var state={view:root.getAttribute('data-view'),topic:root.getAttribute('data-topic')||'',id:(document.getElementById('tor-vt-main')||{}).getAttribute?document.getElementById('tor-vt-main').getAttribute('data-yt'):''};
    var ICON='<span class="tor-it-play-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>';
    function esc(s){return String(s).replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
    function inTopic(list){return !state.topic||(' '+list+' ').indexOf(' '+state.topic+' ')>-1;}
    function embed(box,autoplay){
        var id=box.getAttribute('data-yt');if(!id)return;
        var f=document.createElement('iframe');
        f.src='https://www.youtube-nocookie.com/embed/'+encodeURIComponent(id)+'?autoplay='+(autoplay?1:0)+'&rel=0&modestbranding=1&playsinline=1';
        var b=box.querySelector('.tor-it-play');f.title=(b&&b.getAttribute('aria-label'))||'Vídeo';
        f.allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        f.allowFullscreen=true;f.referrerPolicy='strict-origin-when-cross-origin';
        box.replaceChildren(f);f.focus();
    }
    function syncUrl(){
        var u=new URL(location.href);
        ['tema','ver','v'].forEach(function(k){u.searchParams.delete(k);});
        if(state.topic)u.searchParams.set('tema',state.topic);
        if(state.view==='shorts')u.searchParams.set('ver','shorts');
        else if(state.id&&videos.length&&state.id!==videos[0].id)u.searchParams.set('v',state.id);
        history.replaceState(null,'',u.pathname+u.search+u.hash);
    }
    function showVideo(id,autoplay){
        var v=byId[id],box=document.getElementById('tor-vt-main');if(!v||!box)return;
        state.id=id;
        box.setAttribute('data-yt',id);
        box.innerHTML='<button type="button" class="tor-it-play" aria-label="'+esc('Assistir: '+v.title)+'"><img src="https://i.ytimg.com/vi/'+esc(id)+'/maxresdefault.jpg" alt="" width="1280" height="720" decoding="async">'+ICON+'</button>';
        var img=box.querySelector('img');
        img.onload=function(){if(this.naturalWidth<200&&!this.dataset.f){this.dataset.f=1;this.src=this.src.replace('maxresdefault','sddefault');}};
        img.onerror=function(){if(!this.dataset.f){this.dataset.f=1;this.src=this.src.replace('maxresdefault','sddefault');}};
        document.getElementById('tor-vt-title').textContent=v.title;
        document.getElementById('tor-vt-text').textContent=v.text;
        document.getElementById('tor-vt-yt').href='https://www.youtube.com/watch?v='+encodeURIComponent(id);
        var tags='';
        if(v.product)tags+='<a class="tor-vt-tag tor-vt-tag--product" href="'+esc(v.product.url)+'">'+esc(v.product.label)+'</a>';
        (v.topics||[]).forEach(function(t){if(!topics[t]||(v.product&&topics[t]===v.product.label))return;tags+='<a class="tor-vt-tag" data-topic-link="'+esc(t)+'" href="?tema='+esc(t)+'">'+esc(topics[t])+'</a>';});
        document.getElementById('tor-vt-tags').innerHTML=tags;
        if(autoplay)embed(box,true);
        render();
    }
    function render(){
        root.setAttribute('data-view',state.view);
        var type=state.view==='shorts'?'.tor-vt-shorts':'.tor-vt-list';
        root.querySelectorAll('[data-view-link]').forEach(function(a){a.setAttribute('aria-current',a.getAttribute('data-view-link')===state.view?'true':'false');});
        root.querySelectorAll('.tor-vt-side [data-topic-link]').forEach(function(a){a.setAttribute('aria-current',a.getAttribute('data-topic-link')===state.topic?'true':'false');});
        /* playlist */
        var shown=0,pos=0;
        root.querySelectorAll('.tor-vt-item').forEach(function(li){
            var ok=inTopic(li.getAttribute('data-topics'));li.hidden=!ok;
            if(ok){shown++;li.querySelector('.tor-vt-idx').textContent=li.getAttribute('data-id')===state.id?'▶':shown;if(li.getAttribute('data-id')===state.id)pos=shown;}
            li.setAttribute('aria-current',li.getAttribute('data-id')===state.id?'true':'false');
            var a=li.querySelector('a'),u=new URL(a.href);u.searchParams.delete('tema');if(state.topic)u.searchParams.set('tema',state.topic);a.href=u.toString();
        });
        var lt=document.getElementById('tor-vt-list-title');if(lt)lt.textContent=state.topic?topics[state.topic]:'Todos os vídeos';
        var lp=document.getElementById('tor-vt-list-pos');if(lp)lp.textContent=shown?((pos||'–')+' / '+shown+' · '):'';
        var le=document.getElementById('tor-vt-list-empty');if(le)le.hidden=shown>0;
        /* shorts (prateleira e grade) */
        var shelfN=0,gridN=0;
        root.querySelectorAll('.tor-vt-short').forEach(function(s){var ok=inTopic(s.getAttribute('data-topics'));s.hidden=!ok;if(ok){if(s.closest('.tor-vt-shelf'))shelfN++;else gridN++;}});
        var shelf=document.getElementById('tor-vt-shelf');if(shelf)shelf.hidden=shelfN===0;
        var se=document.getElementById('tor-vt-shorts-empty');if(se)se.hidden=gridN>0;
        var st=document.getElementById('tor-vt-shorts-title');if(st)st.textContent='Shorts'+(state.topic?' · '+topics[state.topic]:'');
        /* links da lateral mantêm o outro filtro */
        root.querySelectorAll('.tor-vt-side a').forEach(function(a){
            var u=new URL(a.href),vl=a.getAttribute('data-view-link'),tl=a.getAttribute('data-topic-link');
            u.searchParams.delete('v');
            if(vl!==null){u.searchParams.delete('tema');if(state.topic)u.searchParams.set('tema',state.topic);}
            if(tl!==null){u.searchParams.delete('ver');if(state.view==='shorts')u.searchParams.set('ver','shorts');}
            a.href=u.toString();
        });
        syncUrl();
    }
    root.addEventListener('click',function(e){
        if(e.defaultPrevented||e.button>0||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;
        var t=e.target;
        var play=t.closest('.tor-it-play');
        if(play){embed(play.parentNode,true);return;}
        var view=t.closest('[data-view-link]');
        if(view){e.preventDefault();state.view=view.getAttribute('data-view-link');render();if(window.innerWidth<=900)root.scrollIntoView({behavior:'smooth',block:'start'});return;}
        var topic=t.closest('[data-topic-link]');
        if(topic){
            e.preventDefault();
            state.topic=topic.getAttribute('data-topic-link')||'';
            var hasLong=videos.some(function(v){return !state.topic||(v.topics||[]).indexOf(state.topic)>-1;});
            if(state.view==='videos'&&!hasLong&&root.querySelector('.tor-vt-shorts'))state.view='shorts';
            var cur=byId[state.id];
            if(state.view==='videos'&&cur&&state.topic&&(cur.topics||[]).indexOf(state.topic)<0){
                var first=videos.filter(function(v){return (v.topics||[]).indexOf(state.topic)>-1;})[0];
                if(first){showVideo(first.id,false);return;}
            }
            render();return;
        }
        var item=t.closest('.tor-vt-item a');
        if(item){
            e.preventDefault();
            showVideo(item.parentNode.getAttribute('data-id'),true);
            if(window.innerWidth<=1280)document.getElementById('tor-vt-main').scrollIntoView({behavior:'smooth',block:'center'});
        }
    });
    render();
})();
</script>
<?php get_footer(); ?>
