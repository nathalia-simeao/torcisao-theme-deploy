<?php
/**
 * Template Name: Instruções técnicas
 *
 * Vídeos de orientação sobre o material Torcisão. A lista de vídeos fica em
 * inc/torcisao-conteudos-2026.php (torcisao_instrucoes_videos). O texto do editor
 * da página aparece abaixo dos vídeos.
 *
 * O vídeo só carrega o player do YouTube quando a pessoa clica (miniatura antes),
 * para não pesar o carregamento da página.
 *
 * @package Torcisao_Trefilados
 */
get_header();

$videos = function_exists('torcisao_instrucoes_videos') ? torcisao_instrucoes_videos() : [];
$featured = $videos ? array_shift($videos) : null;
$contact_url = function_exists('torcisao_contact_url') ? torcisao_contact_url('pt') : home_url('/contato/');
$whatsapp = 'https://wa.me/551123349989?text=' . rawurlencode('Olá! Vi as instruções técnicas no site da Torcisão e tenho uma dúvida sobre o material.');

if (!function_exists('torcisao_instrucoes_video_html')) {
    function torcisao_instrucoes_video_html($v, $eager = false) {
        $id = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $v['id']);
        $title = (string) ($v['title'] ?? '');
        ob_start(); ?>
        <div class="tor-it-player" data-yt="<?php echo esc_attr($id); ?>">
            <button type="button" class="tor-it-play" aria-label="<?php echo esc_attr('Assistir: ' . $title); ?>">
                <img src="https://i.ytimg.com/vi/<?php echo esc_attr($id); ?>/maxresdefault.jpg" onload="if(this.naturalWidth<200&&!this.dataset.f){this.dataset.f=1;this.src=this.src.replace('maxresdefault','sddefault');}" onerror="if(!this.dataset.f){this.dataset.f=1;this.src=this.src.replace('maxresdefault','sddefault');}" alt="" width="1280" height="720" <?php echo $eager ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
                <span class="tor-it-play-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
            </button>
            <noscript><a href="https://www.youtube.com/watch?v=<?php echo esc_attr($id); ?>" target="_blank" rel="noopener">Assistir no YouTube</a></noscript>
        </div>
        <?php return ob_get_clean();
    }
}
?>
<style>
.tor-it-page{padding-top:40px;background:var(--th-bg,#f5f3f1);color:var(--th-ink,#18191b);min-height:70vh}
.tor-it-container{width:min(1180px,calc(100% - 48px));margin:0 auto}
.tor-it-hero{padding:44px 0 34px;text-align:center}
.tor-it-kicker{display:inline-flex;border-radius:999px;background:#fff1e8;color:#ef6f21;font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;padding:8px 12px}
.tor-it-hero h1{margin:16px 0 0;font-size:clamp(2.2rem,4vw,3.25rem);line-height:1.05;font-weight:800;letter-spacing:-.04em;color:#ef7b30}
.tor-it-hero p{max-width:680px;margin:18px auto 0;color:#747a80;font-size:1.05rem;line-height:1.6}
.tor-it-main{padding:8px 0 74px}
.tor-it-feature{display:grid;grid-template-columns:1fr;max-width:1000px;margin:0 auto;background:#fff;border:1px solid rgba(24,25,27,.09);border-radius:28px;overflow:hidden;box-shadow:0 16px 38px rgba(24,25,27,.06)}
.tor-it-player{position:relative;aspect-ratio:16/9;background:#111;min-width:0}
.tor-it-player iframe,.tor-it-play,.tor-it-play img{position:absolute;inset:0;width:100%;height:100%;border:0}
.tor-it-play{padding:0;cursor:pointer;background:#111;display:block}
.tor-it-play img{object-fit:cover;opacity:.96;transition:opacity .2s ease}
.tor-it-tags{display:flex;flex-wrap:wrap;gap:8px}
.tor-it-kicker--product{background:#ef7b30;color:#fff;text-decoration:none}.tor-it-kicker--product:hover{background:#e0661c;color:#fff}
.tor-it-kicker--soft{background:rgba(24,25,27,.06);color:#5f656b}
.tor-it-play:hover img,.tor-it-play:focus-visible img{opacity:1}
.tor-it-play-icon{position:absolute;left:50%;top:50%;width:76px;height:76px;transform:translate(-50%,-50%);display:grid;place-items:center;border-radius:50%;background:#ef7b30;color:#fff;box-shadow:0 14px 34px rgba(0,0,0,.28);transition:transform .2s ease}
.tor-it-play-icon svg{width:32px;height:32px;margin-left:4px}
.tor-it-play:hover .tor-it-play-icon,.tor-it-play:focus-visible .tor-it-play-icon{transform:translate(-50%,-50%) scale(1.07)}
.tor-it-play:focus-visible{outline:3px solid #ef7b30;outline-offset:-3px}
.tor-it-feature-body{padding:30px 34px 34px;display:grid;grid-template-columns:minmax(0,1fr) 260px;gap:12px 40px;align-items:start}
.tor-it-feature-copy{display:flex;flex-direction:column;align-items:flex-start;min-width:0}
.tor-it-feature-body h2{margin:12px 0 10px;font-size:1.6rem;line-height:1.15;font-weight:800;letter-spacing:-.02em}
.tor-it-feature-body p{margin:0;color:#5f656b;line-height:1.7}
.tor-it-actions{display:grid;grid-template-columns:1fr;gap:10px;align-self:center}
.tor-it-btn{display:flex;align-items:center;justify-content:center;gap:8px;min-height:48px;border-radius:999px;padding:0 22px;font-weight:800;font-size:.9rem;text-decoration:none;background:#ef7b30;color:#fff}
.tor-it-btn--ghost{background:transparent;color:#ef6f21;border:1px solid rgba(239,123,48,.45)}
.tor-it-btn:hover{filter:brightness(1.05);color:#fff}.tor-it-btn--ghost:hover{background:#fff1e8;color:#ef6f21}
.tor-it-more{margin-top:46px}
.tor-it-more>h2{margin:0 0 22px;font-size:clamp(1.6rem,3vw,2.2rem);font-weight:800;letter-spacing:-.03em}
.tor-it-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px}
.tor-it-card{background:#fff;border:1px solid rgba(24,25,27,.09);border-radius:24px;overflow:hidden;box-shadow:0 12px 30px rgba(24,25,27,.05)}
.tor-it-card-body{padding:20px 22px 24px}.tor-it-card-body h3{margin:0 0 6px;font-size:1.12rem;font-weight:800}.tor-it-card-body p{margin:0;color:#5f656b;line-height:1.6;font-size:.92rem}
.tor-it-content{margin-top:46px;background:#fff;border:1px solid rgba(24,25,27,.09);border-radius:28px;padding:34px;line-height:1.75;color:#3d4146}
.tor-it-content>*:first-child{margin-top:0}.tor-it-content>*:last-child{margin-bottom:0}
.tor-it-content h2,.tor-it-content h3{color:var(--th-ink,#18191b);font-weight:800;letter-spacing:-.02em}
html[data-bs-theme="dark"] .tor-it-page{background:#101112;color:#f7f7f7}
html[data-bs-theme="dark"] .tor-it-feature,html[data-bs-theme="dark"] .tor-it-card,html[data-bs-theme="dark"] .tor-it-content{background:#1c1d1f;border-color:rgba(255,255,255,.1)}
html[data-bs-theme="dark"] .tor-it-hero p,html[data-bs-theme="dark"] .tor-it-feature-body p,html[data-bs-theme="dark"] .tor-it-card-body p,html[data-bs-theme="dark"] .tor-it-content{color:#b9bec3}
html[data-bs-theme="dark"] .tor-it-content h2,html[data-bs-theme="dark"] .tor-it-content h3{color:#f7f7f7}
html[data-bs-theme="dark"] .tor-it-kicker{background:rgba(239,123,48,.16)}html[data-bs-theme="dark"] .tor-it-kicker--product{background:#ef7b30;color:#fff}html[data-bs-theme="dark"] .tor-it-kicker--soft{background:rgba(255,255,255,.08);color:#c9cdd1}
@media(max-width:900px){.tor-it-page{padding-top:28px}.tor-it-feature-body{grid-template-columns:1fr;padding:24px}.tor-it-actions{margin-top:12px}}
@media(max-width:620px){.tor-it-container{width:min(100% - 28px,1180px)}.tor-it-hero{padding:34px 0 26px}.tor-it-play-icon{width:62px;height:62px}.tor-it-content{padding:22px}}
@media(prefers-reduced-motion:reduce){.tor-it-play img,.tor-it-play-icon{transition:none}}
</style>
<main class="tor-it-page">
    <section class="tor-it-hero"><div class="tor-it-container">
        <span class="tor-it-kicker">Orientação técnica</span>
        <h1><?php echo esc_html(get_the_title() ?: 'Instruções técnicas'); ?></h1>
        <p>Vídeos da equipe Torcisão com orientações sobre o nosso material, para você usar cada produto do jeito certo.</p>
    </div></section>

    <section class="tor-it-main"><div class="tor-it-container">
        <?php if ($featured) : ?>
        <article class="tor-it-feature">
            <?php echo torcisao_instrucoes_video_html($featured, true); ?>
            <div class="tor-it-feature-body">
                <div class="tor-it-feature-copy">
                <div class="tor-it-tags">
                    <?php if (!empty($featured['product'])) : ?><a class="tor-it-kicker tor-it-kicker--product" href="<?php echo esc_url(home_url($featured['product']['url'])); ?>"><?php echo esc_html($featured['product']['label']); ?></a><?php endif; ?>
                    <span class="tor-it-kicker tor-it-kicker--soft">Vídeo</span>
                </div>
                <h2><?php echo esc_html($featured['title']); ?></h2>
                <p><?php echo esc_html($featured['text']); ?></p>
                </div>
                <div class="tor-it-actions">
                    <a class="tor-it-btn" href="<?php echo esc_url($whatsapp); ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> Tirar uma dúvida</a>
                    <?php if ($contact_url) : ?><a class="tor-it-btn tor-it-btn--ghost" href="<?php echo esc_url($contact_url); ?>">Falar com a equipe</a><?php endif; ?>
                    <a class="tor-it-btn tor-it-btn--ghost" href="https://www.youtube.com/@TorcisaoTrefilados" target="_blank" rel="noopener"><i class="bi bi-youtube" aria-hidden="true"></i> Nosso canal</a>
                </div>
            </div>
        </article>
        <?php endif; ?>

        <?php if ($videos) : ?>
        <div class="tor-it-more">
            <h2>Mais vídeos de orientação</h2>
            <div class="tor-it-grid">
                <?php foreach ($videos as $v) : ?>
                <article class="tor-it-card">
                    <?php echo torcisao_instrucoes_video_html($v); ?>
                    <div class="tor-it-card-body"><h3><?php echo esc_html($v['title']); ?></h3><p><?php echo esc_html($v['text']); ?></p></div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php while (have_posts()) : the_post(); if (trim((string) get_the_content()) !== '') : ?>
        <div class="tor-it-content"><?php the_content(); ?></div>
        <?php endif; endwhile; ?>
    </div></section>
</main>
<script>
document.addEventListener('click',function(e){
    var btn=e.target.closest&&e.target.closest('.tor-it-play');
    if(!btn)return;
    var box=btn.parentNode,id=box.getAttribute('data-yt');
    if(!id)return;
    var f=document.createElement('iframe');
    f.src='https://www.youtube-nocookie.com/embed/'+encodeURIComponent(id)+'?autoplay=1&rel=0&modestbranding=1';
    f.title=btn.getAttribute('aria-label')||'Vídeo';
    f.allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
    f.allowFullscreen=true;
    f.referrerPolicy='strict-origin-when-cross-origin';
    box.replaceChildren(f);
    f.focus();
});
</script>
<?php get_footer(); ?>
