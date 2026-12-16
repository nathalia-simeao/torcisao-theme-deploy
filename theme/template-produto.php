<?php
/**
 * Template Name: Subpágina de produto
 *
 * Mesmo padrão de template-aplicacao.php. Conteúdo em inc/torcisao-product-pages.php
 * (chave em _torcisao_prod).
 */
$tp_key = function_exists('torcisao_prod_current_key') ? torcisao_prod_current_key() : '';
if (!$tp_key) {
    get_header();
    echo '<main class="hf-page"><section class="hf-top"><div class="hf-wrap"><h1 class="hf-title">' . esc_html(get_the_title()) . '</h1></div></section></main>';
    get_footer();
    return;
}
$tp = torcisao_prod_pages()[$tp_key];
$tp_line = $tp['line'];
$tp_en = ($tp['lang'] ?? 'pt') === 'en';
$tp_line_name = $tp_en ? 'Grounding rod' : ['arame' => 'Arame trefilado', 'barra' => 'Barra trefilada', 'haste' => 'Haste de aterramento'][$tp_line];
/* quote_url: a página não tem formulário próprio e os botões de cotação levam para o contato. */
$tp_quote_url = empty($tp['quote_url']) ? '' : home_url($tp['quote_url']);
$tp_quote_href = $tp_quote_url ?: '#cotacao';
$tp_quote_class = $tp_quote_url ? '' : ' js-ta-form-link';
$tp_t = $tp_en
    ? ['crumbs' => 'You are here', 'home' => 'Home', 'quote' => 'Request a quote', 'wa' => 'Chat on WhatsApp', 'trust' => ['Direct from the factory', 'ISO 9001', 'Technical support'], 'faq' => 'FAQ', 'cta' => 'Sales team', 'alt' => 'Grounding rod connector: ']
    : ['crumbs' => 'Você está em', 'home' => 'Início', 'quote' => 'Solicitar cotação', 'wa' => 'Falar no WhatsApp', 'trust' => ['Direto da fábrica', 'ISO 9001', 'Atendimento técnico'], 'faq' => 'Perguntas frequentes', 'cta' => 'Atendimento comercial', 'alt' => 'Conector '];
$tp_line_url = get_permalink($tp['parent']);
$tp_assets = get_template_directory_uri();
$tp_wa = 'https://wa.me/551123349989?text=' . rawurlencode($tp_en ? 'Hello! I came from the "' . $tp['title'] . '" page on the Torcisão website and would like a quote.' : 'Olá! Vim pela página "' . $tp['title'] . '" da Torcisão e gostaria de uma cotação.');
get_header();
?>
<link rel="stylesheet" href="<?php echo esc_url($tp_assets . '/assets/torcisao-haste-family.css'); ?>?v=20261215">
<link rel="stylesheet" href="<?php echo esc_url($tp_assets . '/assets/torcisao-haste-aeo-v1.css'); ?>?v=20260921-2">
<link rel="stylesheet" href="<?php echo esc_url($tp_assets . '/assets/torcisao-application-page.css'); ?>?v=20261215-2">
<link rel="stylesheet" href="<?php echo esc_url($tp_assets . '/assets/torcisao-application-page-v2.css'); ?>?v=20261215-3">
<style id="tp-produto">html[data-bs-theme="dark"] .ta-form-card{background:#fff!important;border-color:rgba(255,255,255,.14)!important;color:#171717;color-scheme:light}html[data-bs-theme="dark"] .ta-form-card .ta-form-loading{color:#60666b}
.tp-page .hf-section-head{margin-bottom:22px}.tp-page .hf-section-intro a{color:var(--hf-orange);font-weight:700}.tp-after{margin-top:18px!important}.tp-page .ta-faq a{color:var(--hf-orange);font-weight:700}
.tp-page .hf-availability-table th,.tp-page .hf-availability-table td{font-size:.9rem;padding:14px 20px;vertical-align:middle}.tp-page .hf-availability-table tr:last-child td{border-bottom:0}
.tp-page .hf-spec-grid .ta-product-img{border:1px solid var(--hf-line);border-radius:18px;aspect-ratio:auto;min-height:260px;height:100%}.tp-page .hf-spec-grid{align-items:stretch}
.tp-model{display:flex;align-items:center;gap:18px}.tp-model img{width:96px;height:96px;object-fit:contain;flex:0 0 96px}</style>
<main class="hf-page ta-page tp-page" id="produto" data-tp-key="<?php echo esc_attr($tp_key); ?>" data-ta-line="<?php echo esc_attr($tp_line); ?>">

  <section class="hf-top ta-hero"><div class="hf-wrap">
    <nav class="ta-crumbs" aria-label="<?php echo esc_attr($tp_t['crumbs']); ?>">
      <a href="<?php echo esc_url(home_url($tp_en ? '/en/inicio-english/' : '/')); ?>"><?php echo esc_html($tp_t['home']); ?></a><span aria-hidden="true">›</span>
      <a href="<?php echo esc_url($tp_line_url); ?>"><?php echo esc_html($tp_line_name); ?></a><span aria-hidden="true">›</span>
      <span aria-current="page"><?php echo esc_html($tp['title']); ?></span>
    </nav>
    <span class="hf-section-kicker"><?php echo esc_html($tp_line_name); ?></span>
    <div class="ta-hero-copy">
      <h1 class="hf-title"><?php echo esc_html($tp['h1']); ?></h1>
      <p class="hf-intro"><?php echo esc_html($tp['intro']); ?></p>
    </div>
    <div class="ta-hero-actions">
      <a class="hf-btn hf-btn-primary<?php echo $tp_quote_class; ?>" href="<?php echo esc_url($tp_quote_href); ?>" data-analytics-origin="produto_hero" data-analytics-product="<?php echo esc_attr($tp_key); ?>"><i class="bi bi-clipboard-check"></i> <?php echo esc_html($tp_t['quote']); ?></a>
      <a class="hf-btn hf-btn-secondary" href="<?php echo esc_url($tp_wa); ?>" target="_blank" rel="noopener" data-analytics-origin="produto_hero_whatsapp" data-analytics-product="<?php echo esc_attr($tp_key); ?>"><i class="bi bi-whatsapp"></i> <?php echo esc_html($tp_t['wa']); ?></a>
      <?php if ($tp_line !== 'haste'): ?><button type="button" class="hf-btn hf-btn-secondary js-ta-calc" data-product="<?php echo esc_attr($tp_line); ?>"><i class="bi bi-calculator"></i> Calcular peso e metragem</button><?php endif; ?>
    </div>
    <ul class="ta-trust">
      <li><i class="bi bi-buildings"></i> <?php echo esc_html($tp_t['trust'][0]); ?></li>
      <li><i class="bi bi-patch-check"></i> <?php echo esc_html($tp_t['trust'][1]); ?></li>
      <li><i class="bi bi-person-gear"></i> <?php echo esc_html($tp_t['trust'][2]); ?></li>
    </ul>
  </div></section>

  <?php foreach ($tp['sections'] as $s): ?>
  <section class="hf-section"><div class="hf-wrap">
    <div class="hf-section-head"><h2 class="hf-section-title"><?php echo esc_html($s['h2']); ?></h2>
      <?php if (!empty($s['text'])): ?><p class="hf-section-intro"><?php echo torcisao_prod_text($s['text']); ?></p><?php endif; ?></div>
    <?php if (!empty($s['table'])): [$tp_head, $tp_rows] = $s['table']; ?>
    <?php if (!empty($s['image'])): ?><div class="hf-spec-grid"><?php endif; ?>
    <div class="hf-availability-card"><table class="hf-availability-table">
      <thead><tr><?php foreach ($tp_head as $c): ?><th><?php echo esc_html($c); ?></th><?php endforeach; ?></tr></thead>
      <tbody><?php foreach ($tp_rows as $i => $row): ?><tr><?php foreach ($row as $j => $c): ?><td><?php
        if ($j === 0 && !empty($s['row_images'][$i])) echo '<span class="tp-model"><img src="' . esc_url($s['row_images'][$i]) . '" alt="' . esc_attr($tp_t['alt'] . $c) . '" width="96" height="96" loading="lazy" decoding="async">' . esc_html($c) . '</span>';
        else echo esc_html($c); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
    </table></div>
    <?php if (!empty($s['image'])): ?><div class="ta-product-img"><img src="<?php echo esc_url($s['image'][0]); ?>" alt="<?php echo esc_attr($s['image'][1]); ?>" loading="lazy" decoding="async"></div></div><?php endif; ?>
    <?php endif; ?>
    <?php if (!empty($s['list'])): ?><ul class="ta-check"><?php foreach ($s['list'] as $c): ?><li><i class="bi bi-check2-circle"></i><?php echo esc_html($c); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if (!empty($s['after'])): ?><p class="hf-section-intro tp-after"><?php echo torcisao_prod_text($s['after']); ?></p><?php endif; ?>
  </div></section>
  <?php endforeach; ?>

  <?php if (!$tp_quote_url): ?>
  <section class="hf-section ta-form-section" id="cotacao"><div class="hf-wrap"><div class="ta-form-grid">
    <div class="ta-form-copy">
      <span class="hf-section-kicker">Cotação</span>
      <h2 class="hf-section-title">Solicite sua cotação</h2>
      <p>Preencha o formulário com <?php echo esc_html($tp['quote_fields']); ?>. Em seguida, o time comercial valida a especificação e retorna com preço e prazo.</p>
      <ul class="ta-check">
        <li><i class="bi bi-check2-circle"></i>Atendimento direto com a fábrica</li>
        <li><i class="bi bi-check2-circle"></i>Validação técnica da especificação</li>
        <li><i class="bi bi-check2-circle"></i>Prefere conversar? <a href="<?php echo esc_url($tp_wa); ?>" target="_blank" rel="noopener" data-analytics-origin="produto_form_whatsapp">Chame no WhatsApp</a></li>
      </ul>
    </div>
    <div class="ta-form-card">
      <div id="taQuoteForm" data-form-id="<?php echo esc_attr(torcisao_app_form_id($tp_line)); ?>" data-preselect="<?php echo esc_attr(wp_json_encode($tp['preselect'], JSON_UNESCAPED_UNICODE)); ?>" data-analytics-origin="produto_formulario" data-analytics-product="<?php echo esc_attr($tp_key); ?>">
        <p class="ta-form-loading">Carregando o formulário…</p>
      </div>
    </div>
  </div></div></section>
  <?php endif; ?>

  <section class="hf-section" id="faq"><div class="hf-wrap">
    <div class="hf-section-head"><h2 class="hf-section-title"><?php echo esc_html($tp_t['faq']); ?></h2></div>
    <div class="hf-mini-faq ta-faq">
      <div class="hf-mini-faq-grid">
        <?php foreach ($tp['faq'] as $f): ?><details><summary><?php echo esc_html($f[0]); ?></summary><p><?php echo torcisao_prod_text($f[1]); ?></p></details><?php endforeach; ?>
      </div>
    </div>
  </div></section>

  <?php if ($tp['related']): ?>
  <section class="hf-section ta-related"><div class="hf-wrap">
    <span class="hf-section-kicker">Veja também</span>
    <div class="ta-related-list"><?php foreach ($tp['related'] as [$t, $u]): ?><a href="<?php echo esc_url(home_url($u)); ?>"><?php echo esc_html($t); ?> <i class="bi bi-arrow-right"></i></a><?php endforeach; ?></div>
  </div></section>
  <?php endif; ?>

  <section class="hf-cta"><div class="hf-wrap"><div class="hf-cta-box">
    <div class="hf-cta-copy"><span class="hf-section-kicker"><?php echo esc_html($tp_t['cta']); ?></span>
      <h2><?php echo esc_html($tp['cta']); ?></h2></div>
    <div class="hf-cta-side ta-cta-side">
      <a class="hf-btn hf-btn-primary<?php echo $tp_quote_class; ?>" href="<?php echo esc_url($tp_quote_href); ?>" data-analytics-origin="produto_cta" data-analytics-product="<?php echo esc_attr($tp_key); ?>"><i class="bi bi-clipboard-check"></i> <?php echo esc_html($tp_t['quote']); ?></a>
      <a class="hf-btn hf-btn-secondary" href="<?php echo esc_url($tp_wa); ?>" target="_blank" rel="noopener" data-analytics-origin="produto_cta_whatsapp" data-analytics-product="<?php echo esc_attr($tp_key); ?>"><i class="bi bi-whatsapp"></i> <?php echo esc_html($tp_t['wa']); ?></a>
    </div>
  </div></div></section>
</main>
<script>window.TORCISAO_APP_PAGE=<?php echo wp_json_encode(['key' => $tp_key, 'line' => $tp_line, 'title' => $tp['title']]); ?>;</script>
<script defer src="<?php echo esc_url($tp_assets . '/assets/torcisao-application-page.js'); ?>?v=20261216-2"></script>
<?php get_footer();
