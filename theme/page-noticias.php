<?php
/**
 * Template Name: Notícias
 *
 * Notícias da indústria do aço, atualizadas sozinhas uma vez por dia
 * (ver inc/torcisao-noticias-aco.php). Cada card abre a matéria no site original.
 * Posts do próprio site com a categoria "Notícias" aparecem antes, em "Da Torcisão".
 *
 * @package Torcisao_Trefilados
 */
get_header();

/* Lista vazia ou velha: busca agora mesmo (não depende do WP-Cron) */
if (function_exists('torcisao_aco_news_maybe_refresh_now')) torcisao_aco_news_maybe_refresh_now();
$data = function_exists('torcisao_aco_news_get') ? torcisao_aco_news_get() : ['updated' => 0, 'items' => []];
/* Sem notícias: não deixa o WP Fastest Cache guardar a página vazia */
if (!$data['items'] && !defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
$items = $data['items'];
$search = isset($_GET['busca']) ? sanitize_text_field(wp_unslash($_GET['busca'])) : '';
if ($search !== '') {
    $items = array_values(array_filter($items, function ($i) use ($search) {
        return mb_stripos($i['title'] . ' ' . $i['source'], $search) !== false;
    }));
}

$own = null;
$news_cat = function_exists('torcisao_noticias_cat_id') ? torcisao_noticias_cat_id() : 0;
if ($news_cat && $search === '') {
    $own = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'cat' => $news_cat, 'lang' => 'pt', 'ignore_sticky_posts' => true]);
}

function torcisao_noticias_ago($ts) {
    if (!$ts) return '';
    $diff = time() - $ts;
    if ($diff < HOUR_IN_SECONDS) return 'agora há pouco';
    if ($diff < DAY_IN_SECONDS) { $h = (int) floor($diff / HOUR_IN_SECONDS); return 'há ' . $h . ($h === 1 ? ' hora' : ' horas'); }
    if ($diff < 7 * DAY_IN_SECONDS) { $d = (int) floor($diff / DAY_IN_SECONDS); return 'há ' . $d . ($d === 1 ? ' dia' : ' dias'); }
    return wp_date('d/m/Y', $ts);
}
?>
<style>
.tor-news-page{padding-top:40px;background:var(--th-bg,#f5f3f1);color:var(--th-ink,#18191b);min-height:70vh}
.tor-news-container{width:min(1180px,calc(100% - 48px));margin:0 auto}
.tor-news-hero{padding:44px 0 34px;text-align:center;border-bottom:1px solid rgba(24,25,27,.08)}
.tor-news-kicker{display:inline-flex;align-items:center;gap:8px;border-radius:999px;background:#fff1e8;color:#ef6f21;font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;padding:8px 12px}
.tor-news-kicker i{width:8px;height:8px;border-radius:50%;background:#ef7b30;box-shadow:0 0 0 4px rgba(239,123,48,.18)}
.tor-news-hero h1{margin:16px 0 0;font-size:clamp(2.2rem,4vw,3.25rem);line-height:1.05;font-weight:800;letter-spacing:-.04em;color:#ef7b30}
.tor-news-hero p{max-width:640px;margin:16px auto 0;color:#747a80;font-size:1.05rem;line-height:1.6}
.tor-news-search{max-width:640px;margin:28px auto 0;display:flex;background:#fff;border:1px solid rgba(24,25,27,.10);border-radius:999px;padding:6px;box-shadow:0 14px 35px rgba(24,25,27,.07)}
.tor-news-search input{flex:1;min-width:0;border:0;background:transparent;padding:0 18px;font:500 .95rem/1.2 Montserrat,sans-serif;outline:0;color:#18191b}
.tor-news-search button{border:0;border-radius:999px;background:#ef7b30;color:#fff;font-weight:800;padding:14px 24px;cursor:pointer}
.tor-news-body{padding:46px 0 74px}
.tor-news-head{display:flex;align-items:baseline;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:0 0 22px}
.tor-news-head h2{margin:0;font-size:clamp(1.6rem,3vw,2.3rem);font-weight:800;letter-spacing:-.03em}
.tor-news-head small{color:#7b8085;font-size:.82rem}
.tor-news-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.tor-news-card{position:relative;display:flex;flex-direction:column;gap:12px;min-height:160px;padding:22px 22px 20px;background:#fff;border:1px solid rgba(24,25,27,.09);border-radius:22px;box-shadow:0 12px 30px rgba(24,25,27,.05);transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}
.tor-news-card:hover{transform:translateY(-3px);box-shadow:0 20px 44px rgba(24,25,27,.10);border-color:rgba(239,123,48,.4)}
.tor-news-card--lead{grid-column:span 2;background:linear-gradient(135deg,#1c1d1f,#2a2b2e);color:#fff;border-color:transparent}
.tor-news-source{display:flex;align-items:center;gap:8px;font-size:.74rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;color:#ef6f21}
.tor-news-source img{width:16px;height:16px;border-radius:4px}
.tor-news-card h3{margin:0;font-size:1.08rem;line-height:1.3;font-weight:800;letter-spacing:-.01em}
.tor-news-card--lead h3{font-size:1.6rem;line-height:1.2;max-width:34ch}
.tor-news-card h3 a{color:inherit;text-decoration:none}
.tor-news-card h3 a:after{content:"";position:absolute;inset:0;border-radius:inherit}
.tor-news-card h3 a:focus-visible{outline:none}.tor-news-card:focus-within{outline:3px solid #ef7b30;outline-offset:2px}
.tor-news-meta{margin-top:auto;display:flex;justify-content:space-between;align-items:center;font-size:.8rem;color:#7b8085}
.tor-news-card--lead .tor-news-meta{color:#c9cdd1}.tor-news-card--lead .tor-news-source{color:#ff9a57}
.tor-news-meta span:last-child{font-weight:800;color:#ef6f21}
.tor-news-own{margin-bottom:40px}
.tor-news-own-list{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.tor-news-own-list a{display:grid;gap:8px;padding:20px 22px;border-radius:22px;background:#fff1e8;color:#18191b;text-decoration:none;border:1px solid rgba(239,123,48,.25)}
.tor-news-own-list strong{font-size:1rem;line-height:1.3}.tor-news-own-list small{color:#8a6a55}
.tor-news-empty{padding:34px;border-radius:22px;background:#fff;border:1px dashed rgba(24,25,27,.18);color:#5f656b;text-align:center}
.tor-news-note{margin:26px 0 0;color:#8a8f94;font-size:.8rem;text-align:center}
html[data-bs-theme="dark"] .tor-news-page{background:#101112;color:#f7f7f7}
html[data-bs-theme="dark"] .tor-news-card,html[data-bs-theme="dark"] .tor-news-search,html[data-bs-theme="dark"] .tor-news-empty{background:#1c1d1f;border-color:rgba(255,255,255,.1)}
html[data-bs-theme="dark"] .tor-news-card--lead{background:linear-gradient(135deg,#2a1a10,#1c1d1f);border-color:rgba(239,123,48,.3)}
html[data-bs-theme="dark"] .tor-news-search input{color:#fff}
html[data-bs-theme="dark"] .tor-news-hero p,html[data-bs-theme="dark"] .tor-news-meta,html[data-bs-theme="dark"] .tor-news-head small,html[data-bs-theme="dark"] .tor-news-empty{color:#b9bec3}
html[data-bs-theme="dark"] .tor-news-own-list a{background:rgba(239,123,48,.12);color:#f7f7f7}html[data-bs-theme="dark"] .tor-news-own-list small{color:#d9b49c}
html[data-bs-theme="dark"] .tor-news-kicker{background:rgba(239,123,48,.16)}
@media(min-width:1400px){.tor-news-container{width:min(1560px,calc(100% - 96px))}.tor-news-grid,.tor-news-own-list{grid-template-columns:repeat(4,minmax(0,1fr))}.tor-news-hero .tor-news-container{width:min(1180px,calc(100% - 48px))}}
@media(max-width:1000px){.tor-news-grid,.tor-news-own-list{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.tor-news-page{padding-top:28px}.tor-news-container{width:min(100% - 28px,1180px)}.tor-news-grid,.tor-news-own-list{grid-template-columns:1fr}.tor-news-card{min-height:0}.tor-news-meta{margin-top:6px}.tor-news-card--lead{grid-column:auto}.tor-news-card--lead h3{font-size:1.25rem}.tor-news-search button{padding:13px 18px}.tor-news-body{padding-top:32px}}
@media(prefers-reduced-motion:reduce){.tor-news-card{transition:none}}
</style>
<main class="tor-news-page">
    <section class="tor-news-hero"><div class="tor-news-container">
        <span class="tor-news-kicker"><i aria-hidden="true"></i> Atualizado todos os dias</span>
        <h1>Notícias do Aço</h1>
        <p>O que está acontecendo na siderurgia e na indústria do aço no Brasil, reunido das principais fontes do setor.</p>
        <form class="tor-news-search" role="search" method="get" action="<?php echo esc_url(get_permalink()); ?>">
            <input type="text" name="busca" placeholder="Buscar nas notícias..." aria-label="Buscar nas notícias" value="<?php echo esc_attr($search); ?>">
            <button type="submit">Buscar</button>
        </form>
    </div></section>

    <section class="tor-news-body"><div class="tor-news-container">
        <?php if ($own && $own->have_posts()) : ?>
        <div class="tor-news-own">
            <div class="tor-news-head"><h2>Da Torcisão</h2></div>
            <div class="tor-news-own-list">
                <?php while ($own->have_posts()) : $own->the_post(); ?>
                <a href="<?php the_permalink(); ?>"><small><?php echo esc_html(get_the_date('d/m/Y')); ?></small><strong><?php the_title(); ?></strong></a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="tor-news-head">
            <h2><?php echo $search !== '' ? 'Resultados para “' . esc_html($search) . '”' : 'Últimas do setor'; ?></h2>
            <?php if ($data['updated']) : ?><small>Atualizado em <?php echo esc_html(wp_date('d/m/Y \à\s H:i', $data['updated'])); ?></small><?php endif; ?>
        </div>

        <?php if ($items) : ?>
        <div class="tor-news-grid">
            <?php foreach ($items as $n => $i) : $lead = ($n === 0 && $search === ''); ?>
            <article class="tor-news-card<?php echo $lead ? ' tor-news-card--lead' : ''; ?>">
                <?php if ($i['source'] !== '') : ?><div class="tor-news-source"><?php echo esc_html($i['source']); ?></div><?php endif; ?>
                <h3><a href="<?php echo esc_url($i['link']); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html($i['title']); ?></a></h3>
                <div class="tor-news-meta"><span><?php echo esc_html(torcisao_noticias_ago($i['date'])); ?></span><span aria-hidden="true">Ler na fonte ↗</span></div>
            </article>
            <?php endforeach; ?>
        </div>
        <p class="tor-news-note">As matérias abrem no site de cada veículo. A Torcisão apenas reúne os links e não é responsável pelo conteúdo.</p>
        <?php elseif ($search !== '') : ?>
        <div class="tor-news-empty">Nenhuma notícia encontrada para “<?php echo esc_html($search); ?>”.</div>
        <?php else : ?>
        <div class="tor-news-empty">As notícias do setor estão sendo carregadas. Volte em alguns minutos.</div>
        <?php if (current_user_can('manage_options')) : $log = get_option('torcisao_aco_news_log'); ?>
        <div class="tor-news-empty" style="margin-top:14px;text-align:left;font-size:.85rem">
            <strong>Só administradores veem este quadro.</strong> Resultado da última busca<?php echo !empty($log['time']) ? ' (' . esc_html(wp_date('d/m/Y H:i', $log['time'])) . ')' : ''; ?>:
            <ul style="margin:8px 0 0;padding-left:18px"><?php foreach ((array) ($log['lines'] ?? ['ainda não rodou']) as $line) echo '<li>' . esc_html($line) . '</li>'; ?></ul>
            <p style="margin:10px 0 0"><a href="<?php echo esc_url(admin_url('?torcisao_noticias_refresh=1')); ?>">Buscar de novo agora</a></p>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div></section>
</main>
<?php get_footer(); ?>
