<?php
if (!defined('ABSPATH')) exit;

/* Preview Codespaces: detecta o host encaminhado antes de gerar URLs do tema. */
$preview_file = get_template_directory().'/inc/preview-codespaces.php';
if (file_exists($preview_file)) require_once $preview_file;

/* Idiomas PT/EN/ES: Polylang em produção e ?lang= no preview. */
$i18n_file = get_template_directory().'/inc/torcisao-i18n.php';
if (file_exists($i18n_file)) require_once $i18n_file;

/* Suplementos completos de tradução, políticas e proteção da marca. */
$translated_assets_file = get_template_directory().'/inc/torcisao-translated-page-assets.php';
if (file_exists($translated_assets_file)) require_once $translated_assets_file;

$server_i18n_hotfix_file = get_template_directory().'/inc/torcisao-server-i18n-hotfix.php';
if (file_exists($server_i18n_hotfix_file)) require_once $server_i18n_hotfix_file;


/*
 * Fonte de verdade do idioma da interface: a própria URL.
 * PT-BR é a rota sem prefixo; EN usa /en/; ES usa /es/.
 * No preview, ?lang=pt|en|es pode forçar explicitamente o idioma.
 */
function torcisao_request_language(){
    if (isset($_GET['lang'])) {
        $requested = sanitize_key(wp_unslash($_GET['lang']));
        if (in_array($requested,['pt','en','es'],true)) return $requested;
    }
    $request_uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '/';
    $path = (string) parse_url($request_uri, PHP_URL_PATH);
    if (preg_match('#^/(en|es)(?:/|$)#i',$path,$m)) return strtolower($m[1]);
    return 'pt';
}

/* Substitui os hooks antigos que podiam herdar o locale do usuário logado. */
remove_action('template_redirect','torcisao_start_i18n_buffer',-999);
remove_filter('language_attributes','torcisao_language_attributes_filter',20);
remove_filter('body_class','torcisao_i18n_body_classes');

function torcisao_translate_exact_copy($text,$map){
    $text = str_replace(['Torcisão Drawns','Torcisão Drawn'],['Torcisão Trefilados','Torcisão Trefilados'],(string)$text);
    if ($text === '') return $text;
    if (!preg_match('/^(\s*)(.*?)(\s*)$/su',$text,$m)) return $text;
    $core = $m[2];
    if ($core === 'Torcisão Trefilados') return $m[1].'Torcisão Trefilados'.$m[3];
    return $m[1].(array_key_exists($core,$map) ? $map[$core] : $core).$m[3];
}

function torcisao_translate_rendered_html_by_request($html){
    $lang = torcisao_request_language();
    if ($lang === 'pt' || !$html) return $html;
    $map = function_exists('torcisao_i18n_map') ? torcisao_i18n_map($lang) : [];
    if (!$map) return $html;
    $protected = [];
    $html = preg_replace_callback('#<(script|style)\b[^>]*>.*?</\1>#is',function($m) use (&$protected){
        $token='__TORCISAO_PROTECTED_'.count($protected).'__';
        $protected[$token]=$m[0];
        return $token;
    },$html);
    $html = preg_replace_callback('/>([^<]+)</u',function($m) use ($map){return '>'.torcisao_translate_exact_copy($m[1],$map).'<';},$html);
    $html = preg_replace_callback('/\s(aria-label|title|placeholder)=("|\')(.*?)\2/isu',function($m) use ($map){return ' '.$m[1].'='.$m[2].torcisao_translate_exact_copy($m[3],$map).$m[2];},$html);
    if ($protected) $html = strtr($html,$protected);
    return $html;
}
function torcisao_start_i18n_buffer_by_request(){
    if (torcisao_request_language() !== 'pt') ob_start('torcisao_translate_rendered_html_by_request');
}
add_action('template_redirect','torcisao_start_i18n_buffer_by_request',-999);

function torcisao_language_attributes_by_request($output){
    $locale=['pt'=>'pt-BR','en'=>'en-US','es'=>'es-ES'][torcisao_request_language()] ?? 'pt-BR';
    return preg_replace('/lang=("|\')[^"\']*("|\')/i','lang="'.esc_attr($locale).'"',$output);
}
add_filter('language_attributes','torcisao_language_attributes_by_request',20);
function torcisao_i18n_body_classes_by_request($classes){$classes[]='tor-lang-'.torcisao_request_language();return $classes;}
add_filter('body_class','torcisao_i18n_body_classes_by_request');

/* Recursos do footer: inclui o endpoint seguro do formulário de currículo. */
$footer_functions = get_template_directory().'/inc/torcisao-footer-functions.php';
if (file_exists($footer_functions)) require_once $footer_functions;

function torcisao_theme_setup(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','gallery','caption','style','script']);
    register_nav_menus(['primary'=>'Menu principal']);
}
add_action('after_setup_theme','torcisao_theme_setup');

/* As páginas Home traduzidas já existem no Polylang, mas não são a page_on_front do WordPress. */
function torcisao_is_home_experience(){
    if (is_front_page()) return true;
    if (is_page([1223,1224])) return true;
    if (is_page()) {
        $slug = get_page_template_slug(get_queried_object_id());
        if (in_array($slug,['template-home-en.php','template-home-es.php'],true)) return true;
    }
    return false;
}

function torcisao_theme_assets(){
    $uri = get_template_directory_uri();
    $ver = wp_get_theme()->get('Version') ?: '2026.09.06';
    $is_home = torcisao_is_home_experience();
    $is_home_pt = is_front_page() && torcisao_request_language()==='pt';
    $is_product_page = is_page([1621,1622,1623,1627,1628,1629,1630,1631,1632]);
    $is_barra_page = is_page(1622);
    wp_enqueue_style('torcisao-fonts','https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap',[],null);
    wp_enqueue_style('bootstrap-icons','https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',[],null);
    wp_enqueue_style('torcisao-style',get_stylesheet_uri(),[],$ver);
    wp_enqueue_style('torcisao-header',$uri.'/assets/torcisao-header-recovery.css',['torcisao-style'],$ver);
    wp_enqueue_style('torcisao-header-scroll-blur',$uri.'/assets/torcisao-header-scroll-blur.css',['torcisao-header'],$ver);
    wp_enqueue_style('torcisao-phase6',$uri.'/assets/torcisao-phase6.css',['torcisao-header-scroll-blur'],$ver);
    wp_enqueue_style('torcisao-phase8',$uri.'/assets/torcisao-phase8.css',['torcisao-phase6'],$ver);
    wp_enqueue_style('torcisao-global-polish',$uri.'/assets/torcisao-global-polish.css',['torcisao-phase8'],$ver);
    wp_enqueue_style('torcisao-mobile-menu-polish',$uri.'/assets/torcisao-mobile-menu-polish.css',['torcisao-global-polish'],'20260907-4');
    wp_enqueue_style('torcisao-commercial-handoff',$uri.'/assets/torcisao-commercial-handoff.css',['torcisao-mobile-menu-polish'],$ver);
    wp_enqueue_style('torcisao-footer-recovery',$uri.'/assets/torcisao-footer-recovery.css',['torcisao-commercial-handoff'],'20260907-2');
    wp_enqueue_style('torcisao-footer-group-v2',$uri.'/assets/torcisao-footer-group-v2.css',['torcisao-footer-recovery'],'20261216-1');
    wp_enqueue_style('torcisao-footer-polish-v3',$uri.'/assets/torcisao-footer-polish-v3.css',['torcisao-footer-group-v2'],'20260907-1');
    if ($is_home) {
        wp_enqueue_style('torcisao-products-explorer',$uri.'/assets/torcisao-products-explorer.css',['torcisao-commercial-handoff'],$ver);
        wp_enqueue_style('torcisao-explorer-image-calibration',$uri.'/assets/torcisao-explorer-image-calibration.css',['torcisao-products-explorer'],$ver);
        wp_enqueue_style('torcisao-explorer-layout-phase10',$uri.'/assets/torcisao-explorer-layout-phase10.css',['torcisao-explorer-image-calibration'],$ver);
        wp_enqueue_style('torcisao-explorer-depth',$uri.'/assets/torcisao-explorer-depth.css',['torcisao-explorer-layout-phase10'],$ver);
        wp_enqueue_style('torcisao-mobile-product-tabs',$uri.'/assets/torcisao-mobile-product-tabs.css',['torcisao-explorer-depth'],'20260906-2108');
        wp_enqueue_style('torcisao-quality-recovery',$uri.'/assets/torcisao-quality-recovery.css',['torcisao-mobile-product-tabs'],$ver);
        wp_enqueue_style('torcisao-quality-polish',$uri.'/assets/torcisao-quality-polish.css',['torcisao-quality-recovery'],$ver);
        wp_enqueue_style('torcisao-social-proof',$uri.'/assets/torcisao-social-proof.css',['torcisao-quality-polish'],$ver);
        wp_enqueue_style('torcisao-motion-scrollbar-fix',$uri.'/assets/torcisao-motion-scrollbar-fix.css',['torcisao-social-proof'],'20260906-1915');
        wp_enqueue_style('torcisao-about-history',$uri.'/assets/torcisao-about-history.css',['torcisao-motion-scrollbar-fix'],$ver);
        wp_enqueue_style('torcisao-about-stability',$uri.'/assets/torcisao-about-stability.css',['torcisao-about-history'],'20260906-2325');
        wp_enqueue_style('torcisao-quote-safe-zone',$uri.'/assets/torcisao-quote-safe-zone.css',['torcisao-about-stability'],'20260906-2350');
        wp_enqueue_style('torcisao-timeline-mobile',$uri.'/assets/torcisao-timeline-mobile.css',['torcisao-quote-safe-zone'],'20260907-3');
        wp_enqueue_style('torcisao-home-mobile-final',$uri.'/assets/torcisao-home-mobile-final.css',['torcisao-timeline-mobile'],'20260907-5');
    }
    wp_enqueue_style('torcisao-mobile-blog-footer-v5',$uri.'/assets/torcisao-mobile-blog-footer-v5.css',$is_home?['torcisao-home-mobile-final']:['torcisao-footer-polish-v3'],'20260907-2');
    wp_enqueue_style('torcisao-industrial-logo-balance-v6',$uri.'/assets/torcisao-industrial-logo-balance-v6.css',['torcisao-mobile-blog-footer-v5'],'20260907-2');
    wp_enqueue_style('torcisao-global-alignment-v7',$uri.'/assets/torcisao-global-alignment-v7.css',['torcisao-industrial-logo-balance-v6'],'20260907-1');
    wp_enqueue_style('torcisao-section-rhythm-v8',$uri.'/assets/torcisao-section-rhythm-v8.css',['torcisao-global-alignment-v7'],'20260907-1');
    if ($is_product_page) {
        wp_enqueue_style('torcisao-product-pages-v9',$uri.'/assets/torcisao-product-pages-v9.css',['torcisao-section-rhythm-v8'],'20260907-1');
        wp_enqueue_style('torcisao-product-pages-v10',$uri.'/assets/torcisao-product-pages-v10.css',['torcisao-product-pages-v9'],'20260907-2');
        wp_enqueue_style('torcisao-haste-application-v11',$uri.'/assets/torcisao-haste-application-v11.css',['torcisao-product-pages-v10'],'20261218-1');
        wp_enqueue_style('torcisao-product-interaction-v12',$uri.'/assets/torcisao-product-interaction-v12.css',['torcisao-haste-application-v11'],'20260907-3');
        wp_enqueue_style('torcisao-product-assistant-v13',$uri.'/assets/torcisao-product-assistant-v13.css',['torcisao-product-interaction-v12'],'20260907-1');
        wp_enqueue_style('torcisao-barra-commercial-v14',$uri.'/assets/torcisao-barra-commercial-v14.css',['torcisao-product-assistant-v13'],'20260907-1');
        wp_enqueue_style('torcisao-product-spec-balance-v16',$uri.'/assets/torcisao-product-spec-balance-v16.css',['torcisao-barra-commercial-v14'],'20260907-1');
        wp_enqueue_style('torcisao-product-quote-tab-v17',$uri.'/assets/torcisao-product-quote-tab-v17.css',['torcisao-product-spec-balance-v16'],'20260907-1');
        if (is_page(1622)) {
            wp_enqueue_style('torcisao-btc-gallery-v20',$uri.'/assets/torcisao-btc-gallery-v20.css',['torcisao-product-quote-tab-v17'],'20260907-2');
            wp_enqueue_style('torcisao-product-stage-v21',$uri.'/assets/torcisao-product-stage-v21.css',['torcisao-btc-gallery-v20'],'20260907-1');
        }
    }
    wp_enqueue_script('torcisao-header',$uri.'/assets/torcisao-header-recovery.js',[], $ver, true);
    wp_enqueue_script('torcisao-phase8',$uri.'/assets/torcisao-phase8.js',['torcisao-header'], $ver, true);
    if ($is_home) {
        if ($is_home_pt) {
            wp_enqueue_script('torcisao-home-lazy-runtime',$uri.'/assets/torcisao-home-lazy-runtime.js',['torcisao-phase8'],'20261215-medal1',true);
        } else {
            wp_enqueue_script('torcisao-products-explorer',$uri.'/assets/torcisao-products-explorer.js',['torcisao-phase8'], $ver, true);
            wp_enqueue_script('torcisao-explorer-image-calibration',$uri.'/assets/torcisao-explorer-image-calibration.js',['torcisao-products-explorer'], $ver, true);
            wp_enqueue_script('torcisao-explorer-pre3d',$uri.'/assets/torcisao-explorer-pre3d.js',['torcisao-explorer-image-calibration'], $ver, true);
            wp_enqueue_script('torcisao-quality-recovery',$uri.'/assets/torcisao-quality-recovery.js',['torcisao-explorer-pre3d'], $ver, true);
            wp_enqueue_script('torcisao-social-proof',$uri.'/assets/torcisao-social-proof.js',['torcisao-quality-recovery'], '20260922-2', true);
            wp_enqueue_script('torcisao-about-history',$uri.'/assets/torcisao-about-history.js',['torcisao-phase8'], '20261215-medal1', true);
            wp_enqueue_script('torcisao-timeline-mobile',$uri.'/assets/torcisao-timeline-mobile.js',['torcisao-about-history'], '20260906-2112', true);
        }
    }
    $skip_legacy_lens = $is_home || is_page(1622);
    if (!$skip_legacy_lens) {
        wp_enqueue_script('torcisao-lens-wheel-zoom',$uri.'/assets/torcisao-lens-wheel-zoom.js',$is_home?['torcisao-social-proof']:['torcisao-phase8'], $ver, true);
    }
    $commercial_handoff_dep = $skip_legacy_lens ? (($is_home_pt || !$is_home) ? ['torcisao-phase8'] : ['torcisao-social-proof']) : ['torcisao-lens-wheel-zoom'];
    wp_enqueue_script('torcisao-commercial-handoff',$uri.'/assets/torcisao-commercial-handoff.js',$commercial_handoff_dep, $ver, true);
    if ($is_product_page && !$is_barra_page) {
        wp_enqueue_script('torcisao-product-pages-v9',$uri.'/assets/torcisao-product-pages-v9.js',['torcisao-phase8'],'20260907-1',true);
        wp_enqueue_script('torcisao-product-pages-v10',$uri.'/assets/torcisao-product-pages-v10.js',['torcisao-product-pages-v9'],'20261112-1',true);
        if (is_page(1623)) {
            wp_enqueue_script('torcisao-haste-application-v11',$uri.'/assets/torcisao-haste-application-v11.js',['torcisao-product-pages-v10'],'20260907-2',true);
        }
        $interaction_dep = is_page(1623) ? ['torcisao-haste-application-v11'] : ['torcisao-product-pages-v10'];
        wp_enqueue_script('torcisao-product-interaction-v12',$uri.'/assets/torcisao-product-interaction-v12.js',$interaction_dep,'20260907-2',true);
        wp_enqueue_script('torcisao-product-assistant-v13',$uri.'/assets/torcisao-product-assistant-v13.js',['torcisao-product-interaction-v12'],'20260907-3',true);
        wp_enqueue_script('torcisao-barra-commercial-v14',$uri.'/assets/torcisao-barra-commercial-v14.js',['torcisao-product-assistant-v13'],'20260907-1',true);
        wp_enqueue_script('torcisao-product-data-consistency-v16',$uri.'/assets/torcisao-product-data-consistency-v16.js',['torcisao-barra-commercial-v14'],'20260907-1',true);
        wp_enqueue_script('torcisao-product-quote-tab-v17',$uri.'/assets/torcisao-product-quote-tab-v17.js',['torcisao-product-data-consistency-v16'],'20260907-1',true);
    }
    if (!$is_home_pt) {
        wp_enqueue_script('torcisao-footer-recovery',$uri.'/assets/torcisao-footer-recovery.js',['torcisao-commercial-handoff'], '20261105-1', true);
        wp_enqueue_script('torcisao-footer-group-v2',$uri.'/assets/torcisao-footer-group-v2.js',['torcisao-footer-recovery'], '20261216-1', true);
    }

    /* Runtime exato: evita traduções parciais como "Torcisão Drawns". */
    $request_lang = torcisao_request_language();
    if ($request_lang !== 'pt') {
        wp_enqueue_script('torcisao-i18n-runtime-v32',$uri.'/assets/torcisao-i18n-runtime-v32.js',['torcisao-footer-group-v2'],'20260907-1',true);
        wp_localize_script('torcisao-i18n-runtime-v32','TORCISAO_I18N_CONFIG',[
            'lang'=>$request_lang,
            'locale'=>['pt'=>'pt-BR','en'=>'en-US','es'=>'es-ES'][$request_lang] ?? 'pt-BR',
            'map'=>function_exists('torcisao_i18n_map') ? torcisao_i18n_map($request_lang) : [],
        ]);
    }
}
add_action('wp_enqueue_scripts','torcisao_theme_assets');

/*
 * Home PT: consolida o CSS próprio do tema no HTML para eliminar dezenas de
 * solicitações render-blocking em redes móveis. A ordem abaixo replica a
 * cascata atual. Fontes e Bootstrap Icons permanecem externos.
 */
function torcisao_is_pt_home_request(){
    return is_front_page() && function_exists('torcisao_request_language') && torcisao_request_language()==='pt';
}

function torcisao_home_inline_css(){
    if (!torcisao_is_pt_home_request()) return;

    $theme = get_template_directory();
    $files = [
        'style.css',
        'assets/torcisao-header-recovery.css',
        'assets/torcisao-header-scroll-blur.css',
        'assets/torcisao-phase6.css',
        'assets/torcisao-phase8.css',
        'assets/torcisao-global-polish.css',
        'assets/torcisao-mobile-menu-polish.css',
        'assets/torcisao-commercial-handoff.css',
        'assets/torcisao-footer-recovery.css',
        'assets/torcisao-footer-group-v2.css',
        'assets/torcisao-footer-polish-v3.css',
        'assets/torcisao-products-explorer.css',
        'assets/torcisao-explorer-image-calibration.css',
        'assets/torcisao-explorer-layout-phase10.css',
        'assets/torcisao-explorer-depth.css',
        'assets/torcisao-mobile-product-tabs.css',
        'assets/torcisao-quality-recovery.css',
        'assets/torcisao-quality-polish.css',
        'assets/torcisao-social-proof.css',
        'assets/torcisao-motion-scrollbar-fix.css',
        'assets/torcisao-about-history.css',
        'assets/torcisao-about-stability.css',
        'assets/torcisao-quote-safe-zone.css',
        'assets/torcisao-timeline-mobile.css',
        'assets/torcisao-home-mobile-final.css',
        'assets/torcisao-mobile-blog-footer-v5.css',
        'assets/torcisao-industrial-logo-balance-v6.css',
        'assets/torcisao-global-alignment-v7.css',
        'assets/torcisao-section-rhythm-v8.css',
        'assets/torcisao-btc-gallery-v20.css',
        'assets/torcisao-arame-gallery-v22.css',
        'assets/torcisao-haste-gallery-v23.css',
        'assets/torcisao-closeout-v25.css',
        'assets/torcisao-footer-segments-v39.css',
        'assets/torcisao-calculator-input-polish-v40.css',
        'assets/torcisao-home.css',
        'assets/torcisao-home-phase5.css',
        'assets/torcisao-home-phase7.css',
    ];

    $css = '';
    foreach ($files as $relative) {
        $path = $theme.'/'.$relative;
        if (!is_readable($path)) continue;
        $chunk = file_get_contents($path);
        if ($chunk === false || $chunk === '') continue;
        /* url() relativo resolve a partir do arquivo CSS; inline no <head> ele passaria a
           apontar para a raiz do site (ex.: /lgcabecalho400.png dava 404 na home). */
        $chunk_dir = dirname($relative);
        $chunk_base = trailingslashit(get_template_directory_uri() . ($chunk_dir === '.' ? '' : '/' . $chunk_dir));
        $chunk = preg_replace('~url\(\s*([\'"]?)(?![\'"]?(?:data:|https?:|/|#))~i', 'url($1' . $chunk_base, $chunk);
        $css .= "\n/* ".$relative." */\n".$chunk."\n";
    }

    if ($css !== '') {
        echo "<style id=\"torcisao-home-inline-css\">\n".$css."\n</style>\n";
    }
}
add_action('wp_head','torcisao_home_inline_css',99);

function torcisao_suppress_pt_home_styles($html,$handle,$href,$media){
    if (!torcisao_is_pt_home_request()) return $html;

    $handles = [
        'torcisao-style',
        'torcisao-header',
        'torcisao-header-scroll-blur',
        'torcisao-phase6',
        'torcisao-phase8',
        'torcisao-global-polish',
        'torcisao-mobile-menu-polish',
        'torcisao-commercial-handoff',
        'torcisao-footer-recovery',
        'torcisao-footer-group-v2',
        'torcisao-footer-polish-v3',
        'torcisao-products-explorer',
        'torcisao-explorer-image-calibration',
        'torcisao-explorer-layout-phase10',
        'torcisao-explorer-depth',
        'torcisao-mobile-product-tabs',
        'torcisao-quality-recovery',
        'torcisao-quality-polish',
        'torcisao-social-proof',
        'torcisao-motion-scrollbar-fix',
        'torcisao-about-history',
        'torcisao-about-stability',
        'torcisao-quote-safe-zone',
        'torcisao-timeline-mobile',
        'torcisao-home-mobile-final',
        'torcisao-mobile-blog-footer-v5',
        'torcisao-industrial-logo-balance-v6',
        'torcisao-global-alignment-v7',
        'torcisao-section-rhythm-v8',
        'torcisao-home-gallery-barra-v20',
        'torcisao-home-gallery-arame-v22',
        'torcisao-home-gallery-haste-v23',
        'torcisao-closeout-v25',
        'torcisao-footer-segments-v39',
        'torcisao-calculator-input-polish-v40',
        'wp-block-library',
        'elementor-frontend',
        'base-desktop',
        'base-mobile',
        'elementor-gf-roboto',
        'elementor-gf-robotoslab',
    ];
    return in_array($handle,$handles,true) ? '' : $html;
}
add_filter('style_loader_tag','torcisao_suppress_pt_home_styles',PHP_INT_MAX,4);

function torcisao_async_pt_home_external_styles($html,$handle,$href,$media){
    if (!torcisao_is_pt_home_request()) return $html;
    if (!in_array($handle,['torcisao-fonts','bootstrap-icons'],true)) return $html;

    $safe_href = esc_url($href);
    return '<link rel="preload" as="style" href="'.$safe_href.'" onload="this.onload=null;this.rel=\'stylesheet\'">'
        .'<noscript><link rel="stylesheet" href="'.$safe_href.'"></noscript>';
}
add_filter('style_loader_tag','torcisao_async_pt_home_external_styles',PHP_INT_MAX-1,4);

/* Prioriza a imagem LCP da página canônica de Barra Trefilada. */
function torcisao_preload_barra_lcp_image(){
    if (!is_page(1622)) return;
    $requested = isset($_GET['tipo']) ? sanitize_key(wp_unslash($_GET['tipo'])) : 'btc';
    $map = [
        /* mesmas fotos recortadas (fundo transparente) que o template mostra no carregamento */
        'btc' => 'barratrefiladabtca1.png',
        'mtc' => 'barratrefiladamtca1.png',
        'atc' => 'barratrefiladaatca1.png',
        'ressulfurado' => 'barratrefiladaressulfuradoa1.png',
    ];
    $kind = isset($map[$requested]) ? $requested : 'btc';
    $href = 'https://torcisao.com.br/wp-content/uploads/2026/09/'.$map[$kind];
    echo '<link rel="preload" as="image" href="'.esc_url($href).'" fetchpriority="high">'."\n";
}
add_action('wp_head','torcisao_preload_barra_lcp_image',2);

/*
 * Site Kit: preserva o Sign in with Google no wp-login/profile,
 * mas evita carregar a biblioteca de autenticação na página pública de Barra,
 * onde não há botão nem One Tap ativo.
 */
function torcisao_disable_public_siwg_on_barra(){
    if (!(is_front_page() || is_page([1621,1622,1623,1627,1628,1629,1630,1631,1632]))) return;
    global $wp_filter;
    if (empty($wp_filter['template_redirect']) || empty($wp_filter['template_redirect']->callbacks)) return;

    foreach ($wp_filter['template_redirect']->callbacks as $priority => $callbacks) {
        foreach ($callbacks as $callback) {
            $fn = $callback['function'] ?? null;
            if (!is_array($fn) || !is_object($fn[0] ?? null) || ($fn[1] ?? '') !== 'register_tag') continue;
            if (get_class($fn[0]) !== 'Google\\Site_Kit\\Modules\\Sign_In_With_Google') continue;
            remove_action('template_redirect', $fn, $priority);
        }
    }
}
add_action('template_redirect','torcisao_disable_public_siwg_on_barra',1);

/* Hreflang PT/EN/ES: deixado exclusivamente a cargo do Polylang.
 * Evita conjuntos duplicados/conflictantes nas páginas traduzidas.
 *
 * x-default: usamos a versão PT como fallback apenas nas famílias principais
 * de produto e nas três versões da Home. O hreflang espanhol permanece "es"
 * (genérico), pois o conteúdo não é exclusivo da Espanha.
 */
function torcisao_output_x_default_hreflang(){
    if (!is_page()) return;

    $page_id = get_queried_object_id();
    $fallback_map = [
        /* Home PT / EN / ES */
        762  => 762,
        1223 => 762,
        1224 => 762,

        /* Arame PT / EN / ES */
        1621 => 1621,
        1629 => 1621,
        1630 => 1621,

        /* Barra PT / EN / ES */
        1622 => 1622,
        1631 => 1622,
        1632 => 1622,

        /* Haste PT / EN / ES */
        1623 => 1623,
        1627 => 1623,
        1628 => 1623,
    ];

    if (!isset($fallback_map[$page_id])) return;

    $fallback_url = get_permalink($fallback_map[$page_id]);
    if (!$fallback_url) return;

    echo '<link rel="alternate" href="'.esc_url($fallback_url).'" hreflang="x-default" />'."\n";
}
add_action('wp_head','torcisao_output_x_default_hreflang',4);

function torcisao_asset($path){
    return esc_url(get_template_directory_uri().'/'.ltrim($path,'/'));
}

function torcisao_preview_note(){
    if (function_exists('wp_get_environment_type') && wp_get_environment_type()==='local' && current_user_can('edit_theme_options')) {
        echo '<div class="tor-preview-badge">PREVIEW GITHUB · BRANCH DE RECONSTRUÇÃO</div>';
    }
}
add_action('wp_body_open','torcisao_preview_note',1);


function torcisao_commercial_handoff_markup(){
    ?>
    <div class="tor-commercial-offer-overlay" id="torCommercialHandoff" aria-hidden="true">
      <section class="tor-commercial-offer-card" role="dialog" aria-modal="true" aria-labelledby="torCommercialHandoffTitle">
        <button type="button" class="tor-commercial-offer-close" data-commercial-close aria-label="Fechar">×</button>
        <div class="tor-commercial-offer-mark"><i class="bi bi-whatsapp"></i></div>
        <small>PRÓXIMO PASSO</small>
        <h3 id="torCommercialHandoffTitle" data-commercial-title>Quer falar com o comercial sobre isso?</h3>
        <p data-commercial-copy>Leve o histórico desta consulta para o WhatsApp e continue com a equipe Torcisão sem precisar começar do zero.</p>
        <div class="tor-commercial-offer-context" data-commercial-context></div>
        <div class="tor-commercial-offer-actions">
          <button type="button" class="tor-commercial-offer-whatsapp" data-commercial-whatsapp>Falar com o comercial no WhatsApp</button>
          <button type="button" class="tor-commercial-offer-dismiss" data-commercial-dismiss>Agora não</button>
        </div>
      </section>
    </div>
    <?php
}
add_action('wp_footer','torcisao_commercial_handoff_markup',5);

function torcisao_set_origin_field_script(){
    ?>
    <script>
    window.addEventListener('message', function(event){
      if(!event.data || event.data.type !== 'hsFormCallback' || event.data.eventName !== 'onFormReady') return;
      document.querySelectorAll('input[name="pagina_de_origem_do_lead"]').forEach(function(el){
        if(!el.value) el.value = document.body.dataset.torcisaoOrigin || location.pathname;
      });
    });
    </script>
    <?php
}
add_action('wp_footer','torcisao_set_origin_field_script',30);

/* Políticas: no preview, exibe sempre o domínio oficial e mantém contatos contidos. */
function torcisao_policy_contact_assets(){
    $policy_templates = [
        'politicadeprivacidade.php','politicadecookies.php',
        'politicadeprivacidade-en.php','politicadeprivacidade-es.php',
        'politicadecookies-en.php','politicadecookies-es.php',
    ];
    if (!is_page_template($policy_templates)) return;
    $uri = get_template_directory_uri();
    wp_enqueue_style('torcisao-policy-contact-v26',$uri.'/assets/torcisao-policy-contact-v26.css',[],'20260907-1');
    wp_enqueue_script('torcisao-policy-contact-v26',$uri.'/assets/torcisao-policy-contact-v26.js',[],'20260907-1',true);
}
add_action('wp_enqueue_scripts','torcisao_policy_contact_assets',120);

/* FAQPage JSON-LD das páginas principais de produto e guias técnicos. */
/* Guias de Hastes: PT 1674 | EN 1736 | ES 1737 */
function torcisao_output_product_faq_schema(){
    $lang = function_exists('torcisao_request_language') ? torcisao_request_language() : 'pt';
    $page_id = get_queried_object_id();
    $is_pt_product = is_page([1621,1622,1623]) && $lang === 'pt';
    $is_grounding_guide = is_single([1674,1736,1737]);

    if (!$is_pt_product && !$is_grounding_guide) return;

    $faqs = [
        1623 => [
            ['Qual a diferença entre baixa e alta camada?','A Torcisão trabalha com opções de baixa camada, de até 20 mícrons, e alta camada, de 254 mícrons. De qualquer forma, a escolha deve seguir a especificação técnica e a condição de instalação do projeto; em aplicações de SPDA, confirme a exigência normativa com o responsável técnico.'],
            ['Quais normas consultar em projetos de SPDA?','Em primeiro lugar, a ABNT NBR 5419:2026 trata da proteção contra descargas atmosféricas. Além disso, para hastes de aço cobreado, consulte a ABNT NBR 13571. Por fim, para os conectores da linha Torcisão, a referência publicada é a ABNT NBR 5370. Em todo o caso, o memorial e o responsável técnico devem definir os requisitos aplicáveis ao projeto.'],
            ['O que informar para solicitar cotação?','Informe aplicação, camada, bitola, comprimento, modelo de conector ou cabo quando aplicável, quantidade e qualquer requisito técnico previsto no desenho ou memorial.'],
        ],
        1622 => [
            ['O que é barra trefilada e como ela é produzida?','Barra trefilada é um perfil de aço obtido por trefilação a frio. Nesse processo, o material passa por uma matriz para reduzir e controlar sua seção, melhorando precisão dimensional e acabamento superficial. Assim, a escolha do aço, da bitola, da tolerância e do acabamento deve seguir a aplicação da peça.'],
            ['A Torcisão fabrica barra redonda trefilada?','Sim. Toda a linha de barras trefiladas da Torcisão é em perfil redondo: baixo teor de carbono (SAE 1004 a 1020), de 2,00 a 15,88 mm; médio (SAE 1035 a 1050), alto (SAE 1060 a 1090) e aço ressulfurado 11SMn37, de 4,76 a 15,88 mm. Além disso, tolerância e acabamento são confirmados na cotação.'],
            ['A Torcisão fornece aço trefilado 1020 redondo?','Sim. O aço SAE 1020 faz parte da linha de baixo teor de carbono (SAE 1004 a 1020), fornecida como barra redonda trefilada em bitolas de 2,00 a 15,88 mm. Então, informe bitola, comprimento, quantidade e acabamento para confirmar disponibilidade e prazo.'],
            ['Barra trefilada é o mesmo que ferro trefilado?','No dia a dia, muita gente chama a barra de aço trefilada de ferro trefilado ou ferro redondo trefilado. Contudo, o material é aço-carbono trefilado a frio. Por isso, na cotação, o que define o produto é o aço, a bitola e o acabamento.'],
            ['Quais as vantagens do aço 11SMn37 na usinagem?','O 11SMn37 é um aço ressulfurado de usinabilidade melhorada. O enxofre controlado favorece inclusões de sulfeto de manganês, que ajudam na formação e na quebra do cavaco durante operações de corte. Assim, em usinagem seriada, isso pode contribuir para maior estabilidade do processo e produtividade. Contudo, o resultado final também depende da peça, ferramenta, lubrificação, parâmetros de usinagem e condição de fornecimento.'],
            ['Qual a diferença entre barra trefilada, polida e reendireitada?','A barra trefilada passa por trabalho a frio para melhorar controle dimensional e condição superficial. Quando o projeto exige requisitos adicionais de retilineidade ou superfície, podem ser avaliadas etapas de reendireitamento e polimento. Em todo o caso, diâmetro, ovalização, retilineidade, rugosidade, comprimento e tolerância devem seguir o desenho e a especificação do pedido.'],
            ['Como escolher entre barras BTC, MTC e ATC?','O teor de carbono é um dos fatores de seleção. Aços de baixo teor de carbono costumam ser avaliados quando conformabilidade, ductilidade ou soldabilidade têm maior peso. Por outro lado, faixas intermediárias podem equilibrar resistência e processamento. Aços de maior teor de carbono entram em aplicações que exigem maior dureza, resistência ao desgaste ou resposta a tratamento térmico. Além disso, para peças críticas, considere fadiga, usinagem, acabamento e propriedades finais.'],
            ['O que enviar para uma cotação técnica de barras trefiladas?','Informe grau ou especificação do aço, perfil, bitola, comprimento, quantidade, tolerâncias, acabamento, aplicação e requisitos de documentação ou ensaio. Para aço ressulfurado, consulte também o guia de compra de barras 11SMn37.'],
            ['A Torcisão entrega barra trefilada com urgência?','Sim, quando a bitola e a liga estão em estoque. Informe a data necessária na cotação para que a equipe confirme o prazo. Itens reendireitados e polidos passam por etapas adicionais e levam mais tempo.'],
            ['Dá para pedir várias bitolas e comprimentos no mesmo pedido?','Sim. A Torcisão fabrica barras redondas BTC, MTC, ATC e 11SMn37 em várias bitolas, e o pedido pode reunir medidas diferentes, com lote mínimo de 500 kg por bitola.'],
            ['Onde comprar barra trefilada 11SMn37 no Brasil?','A Torcisão fabrica e fornece barras trefiladas em aço ressulfurado 11SMn37 para clientes industriais. A empresa está localizada em São Paulo e atende demandas B2B em diferentes regiões. Na linha 11SMn37, trabalha com perfil redondo e bitolas de 4,76 mm a 15,88 mm. Por fim, tolerância, acabamento, quantidade, disponibilidade e prazo são confirmados em cada cotação.'],
            ['Existe barra 11SMn37 a pronta entrega?','Estoque industrial é dinâmico. Por isso, a Torcisão verifica a disponibilidade real da bitola, acabamento e quantidade no momento da consulta. Sempre que o prazo for crítico, informe isso já na cotação.'],
            ['Qual o prazo de entrega de barras trefiladas para pedidos urgentes?','O prazo é confirmado em cada proposta e depende da disponibilidade em estoque, do acabamento e da programação da linha; barras reendireitadas e polidas passam por etapas adicionais. Para pedidos urgentes, informe bitola, aço, acabamento, quantidade e a data necessária: a equipe verifica o estoque e avalia uma condição de atendimento prioritário.'],
            ['Qual o lote mínimo para comprar barra trefilada direto da fábrica?','O lote mínimo é de 500 kg por bitola.'],
            ['Quais aplicações usam barras trefiladas?','Barras trefiladas podem ser avaliadas para pinos, pistões, bujões, válvulas, porcas, componentes automotivos e itens de sistemas hidráulicos e pneumáticos. De todo modo, o aço e a condição de fornecimento devem acompanhar os requisitos mecânicos, de usinagem e acabamento da peça.'],
            ['Como comparar custo-benefício entre fabricantes?','Além do preço por quilograma, compare tolerância, repetibilidade dimensional, acabamento, usinabilidade, prazo, logística, suporte e risco de retrabalho. Em contratos recorrentes, estabilidade de fornecimento pode ter impacto maior no custo total do que uma pequena diferença no preço unitário.'],
            ['Como solicitar uma cotação rápida de barras trefiladas?','Informe aço, perfil, bitola, comprimento, quantidade, tolerância, acabamento, aplicação e local de entrega. Se houver laudo, ensaio ou tratamento específico, inclua o requisito desde o início.'],
            ['Fornecedor direto ou distribuidor: o que avaliar?','Na compra direta de fabricante, confirme capacidade de atender à especificação, estabilidade do processo, documentação, prazo e suporte pós-venda. Para fornecimentos recorrentes, considere também continuidade, logística e tratamento de não conformidades.'],
        ],
        1621 => [
            ['Qual a diferença entre arame BTC, MTC e ATC?','As siglas indicam faixas de baixo, médio e alto teor de carbono. Essa variação altera o equilíbrio entre conformabilidade, resistência e dureza, por isso a classe de aço deve ser escolhida conforme a peça e o processo de fabricação.'],
            ['Quando avaliar rolo ou spider?','Rolo e spider são formas de fornecimento diferentes. A escolha depende de manuseio, armazenamento, alimentação da linha e continuidade do processo. A disponibilidade e a condição de fornecimento devem ser confirmadas na cotação.'],
            ['O que informar para cotar arame trefilado?','Informe aplicação, classe ou faixa de aço, bitola, forma de fornecimento, quantidade e qualquer requisito de resistência, dureza, acabamento ou tolerância previsto na especificação.'],
        ],
        1674 => [
            ['Haste de 254 µm é sempre a melhor escolha?','Não existe uma resposta universal. A alta camada possui uma camada nominal de cobre mais espessa, mas a escolha deve seguir a especificação, as condições de instalação e os critérios do responsável técnico.'],
            ['Haste de 20 µm pode ser usada em SPDA?','A aplicação em um sistema de SPDA não deve ser definida apenas pela espessura da camada. É necessário verificar o projeto, a ABNT NBR 5419 e os demais requisitos aplicáveis à instalação.'],
            ['Como saber qual bitola e comprimento comprar?','Bitola e comprimento devem seguir o desenho, memorial ou especificação do projeto. Quando essa informação não estiver definida, ela deve ser validada com o responsável técnico antes da compra.'],
            ['A Torcisão trabalha com conectores para haste?','Sim. A linha contempla Olhal Simples, Olhal Reforçado, Grampo U Simples e Grampo U Reforçado. A combinação adequada deve ser confirmada de acordo com haste, condutor e projeto.'],
        ],
        1736 => [
            ['Is a 254 µm grounding rod always the best choice?','There is no universal answer. The high-layer option has a thicker nominal copper layer. However, the choice should follow the specification, installation conditions and the responsible engineer\'s criteria.'],
            ['Can a 20 µm grounding rod be used in an LPS?','The use of a rod in a lightning protection system should not be defined only by layer thickness. First, check the project and ABNT NBR 5419. Then verify the other requirements applicable to the installation.'],
            ['How do I know which diameter and length to buy?','Diameter and length should follow the drawing, technical specification or project requirements. Otherwise, validate this information with the responsible engineer before purchase.'],
            ['Does Torcisão supply grounding rod connectors?','Yes. The line includes Standard Eye Connector, Reinforced Eye Connector, Standard U-Clamp and Reinforced U-Clamp. The appropriate combination must be confirmed according to the rod, conductor and project.'],
        ],
        1737 => [
            ['¿Una varilla de 254 µm es siempre la mejor opción?','No existe una respuesta universal. La opción de alta capa tiene una capa nominal de cobre más gruesa. Sin embargo, la elección debe seguir la especificación, las condiciones de instalación y los criterios del responsable técnico.'],
            ['¿Se puede usar una varilla de 20 µm en un SPDA?','El uso de una varilla en un sistema de protección contra descargas atmosféricas no debe definirse solo por el espesor de la capa. Primero, revise el proyecto y la ABNT NBR 5419. Después, compruebe los demás requisitos aplicables a la instalación.'],
            ['¿Cómo saber qué diámetro y longitud comprar?','El diámetro y la longitud deben seguir el plano, la memoria técnica o la especificación del proyecto. De lo contrario, valide esta información con el responsable técnico antes de la compra.'],
            ['¿Torcisão suministra conectores para varillas?','Sí. La línea incluye Conector de Ojal Simple, Conector de Ojal Reforzado, Abrazadera U Simple y Abrazadera U Reforzada. La combinación adecuada debe confirmarse según la varilla, el conductor y el proyecto.'],
        ],
    ];
    if (empty($faqs[$page_id])) return;

    $main_entity = [];
    foreach ($faqs[$page_id] as $faq) {
        $main_entity[] = [
            '@type' => 'Question',
            'name' => $faq[0],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq[1],
            ],
        ];
    }

    $url = get_permalink($page_id);
    if (!$url) return;

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        '@id' => $url . '#faq',
        'url' => $url,
        'inLanguage' => ['pt'=>'pt-BR','en'=>'en-US','es'=>'es-ES'][$lang] ?? 'pt-BR',
        'mainEntity' => $main_entity,
    ];

    echo "\n<script type=\"application/ld+json\" id=\"torcisao-faq-schema\">";
    echo wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    echo "</script>\n";
}
add_action('wp_head','torcisao_output_product_faq_schema',30);



/* Enriquecimento da entidade Organization gerada pelo Yoast SEO. */
function torcisao_enrich_organization_schema($data, $context){
    $official_socials = [
        'facebook'  => 'https://www.facebook.com/torcisaotrefilados/',
        'instagram' => 'https://www.instagram.com/torcisaotrefilados/',
        'linkedin'  => 'https://www.linkedin.com/company/torcisaotrefilados/',
        'youtube'   => 'https://www.youtube.com/@TorcisaoTrefilados',
    ];

    $same_as = isset($data['sameAs']) && is_array($data['sameAs']) ? $data['sameAs'] : [];
    $normalized_same_as = [];

    foreach ($same_as as $url) {
        if (!is_string($url) || $url === '') continue;

        if (stripos($url, 'facebook.com/') !== false) {
            $normalized_same_as[] = $official_socials['facebook'];
        } elseif (stripos($url, 'instagram.com/') !== false) {
            $normalized_same_as[] = $official_socials['instagram'];
        } elseif (stripos($url, 'linkedin.com/') !== false) {
            $normalized_same_as[] = $official_socials['linkedin'];
        } elseif (stripos($url, 'youtube.com/') !== false) {
            $normalized_same_as[] = $official_socials['youtube'];
        } else {
            $normalized_same_as[] = $url;
        }
    }

    foreach ($official_socials as $official_url) {
        if (!in_array($official_url, $normalized_same_as, true)) {
            $normalized_same_as[] = $official_url;
        }
    }

    $data['sameAs'] = array_values(array_unique($normalized_same_as));
    $data['alternateName'] = 'Torcisão';
    $data['taxID'] = '62.147.178/0001-17';
    $data['telephone'] = '+55 11 2334-9989';
    $data['email'] = 'contatotrefilados@torcisao.com.br';
    $data['address'] = [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Rua Francisco Pedroso de Toledo, 138/166',
        'addressLocality' => 'São Paulo',
        'addressRegion' => 'SP',
        'postalCode' => '04185-150',
        'addressCountry' => 'BR',
    ];
    $data['description'] = 'Fabricante de barras trefiladas, arames trefilados redondos (BTC, MTC, ATC) e hastes de aterramento cobreadas com conectores, em São Paulo. Não fabrica escoras ou acessórios para construção, que são da Torcisão Industrial (torcisao.ind.br).';
    $data['knowsAbout'] = [ 'Barras trefiladas', 'Aço 11SMn37', 'Arame trefilado', 'Haste de aterramento', 'SPDA', 'Conectores NBR 5370' ];
    $data['contactPoint'] = [
        [
            '@type' => 'ContactPoint',
            'contactType' => 'sales',
            'telephone' => '+55 11 2334-9989',
            'email' => 'contatotrefilados@torcisao.com.br',
        ],
    ];

    return $data;
}
add_filter('wpseo_schema_organization','torcisao_enrich_organization_schema',11,2);

/* Uma só Organização no schema em todos os idiomas.
 * Nas homes /en/ e /es/ o plugin de idiomas muda o endereço base do site e o Yoast
 * gera outra Organização (ex.: /en/inicio-english/#organization). Aqui essas variações
 * viram a Organização principal (https://torcisao.com.br/#organization, url da home)
 * e as referências a ela (publisher, about, logo) são corrigidas.
 */
function torcisao_unify_organization_schema($graph){
    if (!is_array($graph)) return $graph;

    $root    = 'https://torcisao.com.br/';
    $org_id  = $root . '#organization';
    $logo_id = $root . '#/schema/logo/image/';
    $map     = [];

    foreach ($graph as $piece) {
        if (empty($piece['@type']) || empty($piece['@id'])) continue;
        if (in_array('Organization', (array) $piece['@type'], true) && $piece['@id'] !== $org_id) {
            $map[$piece['@id']] = $org_id;
            if (!empty($piece['logo']['@id']))  $map[$piece['logo']['@id']]  = $logo_id;
            if (!empty($piece['image']['@id'])) $map[$piece['image']['@id']] = $logo_id;
        }
    }
    if (empty($map)) return $graph;

    $walk = function($node) use (&$walk, $map){
        if (!is_array($node)) return $node;
        foreach ($node as $key => $value) {
            if ($key === '@id' && is_string($value) && isset($map[$value])) {
                $node[$key] = $map[$value];
            } elseif (is_array($value)) {
                $node[$key] = $walk($value);
            }
        }
        return $node;
    };
    $graph = $walk($graph);

    foreach ($graph as $i => $piece) {
        if (!empty($piece['@type']) && in_array('Organization', (array) $piece['@type'], true)) {
            $graph[$i]['url'] = $root;
        }
    }
    return $graph;
}
add_filter('wpseo_schema_graph','torcisao_unify_organization_schema',20);



/* Dados estruturados (Service + catálogo) das três famílias principais em PT/EN/ES.
 * Sem Offer, preço, disponibilidade ou SKU: a Torcisão trabalha com cotação
 * consultiva e esses dados não são publicados como condição fixa no site.
 */
function torcisao_output_product_schema(){
    $page_id = get_queried_object_id();
    if (!in_array($page_id, [1621,1629,1630,1622,1631,1632,1623,1627,1628], true)) return;

    $url = get_permalink($page_id);
    if (!$url) return;

    $brand = [
        '@type' => 'Brand',
        'name' => 'Torcisão Trefilados',
    ];
    $manufacturer = [
        '@id' => 'https://torcisao.com.br/#organization',
    ];

    $groups = [
        /* Hastes de aterramento */
        1623 => [
            'name' => 'Haste de Aterramento',
            'description' => 'Fabricante de hastes de aterramento de baixa e alta camada, com opções de 20 e 254 mícrons, medidas, conectores e suporte técnico para cotação.',
            'category' => 'Hastes de aterramento',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/baixacamada.png','https://torcisao.com.br/wp-content/uploads/2026/09/altacamada.png'],
            'variesBy' => ['espessura da camada de cobre'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Camadas disponíveis','value'=>'Baixa camada de até 20 µm e alta camada de 254 µm'],
                ['@type'=>'PropertyValue','name'=>'Aplicação','value'=>'Sistemas de aterramento e SPDA, conforme especificação do projeto'],
            ],
            'variants' => [
                ['slug'=>'baixa-camada','name'=>'Haste de Aterramento - Baixa Camada','description'=>'Haste de aterramento com camada de cobre de até 20 µm.','material'=>['Aço','Cobre'],'property'=>['name'=>'Camada de cobre','value'=>'até 20 µm']],
                ['slug'=>'alta-camada','name'=>'Haste de Aterramento - Alta Camada','description'=>'Haste de aterramento com camada de cobre de 254 µm.','material'=>['Aço','Cobre'],'property'=>['name'=>'Camada de cobre','value'=>'254 µm']],
            ],
        ],
        1627 => [
            'name' => 'Grounding Rod',
            'description' => 'Explore Torcisão grounding rods with low and high copper coating options, technical specifications and support for your project.',
            'category' => 'Grounding rods',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/baixacamada.png','https://torcisao.com.br/wp-content/uploads/2026/09/altacamada.png'],
            'variesBy' => ['copper coating thickness'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Available coatings','value'=>'Low coating up to 20 µm and high coating of 254 µm'],
                ['@type'=>'PropertyValue','name'=>'Application','value'=>'Grounding and lightning protection systems, according to project specification'],
            ],
            'variants' => [
                ['slug'=>'low-coating','name'=>'Grounding Rod - Low Copper Coating','description'=>'Grounding rod with copper coating up to 20 µm.','material'=>['Steel','Copper'],'property'=>['name'=>'Copper coating','value'=>'up to 20 µm']],
                ['slug'=>'high-coating','name'=>'Grounding Rod - High Copper Coating','description'=>'Grounding rod with 254 µm copper coating.','material'=>['Steel','Copper'],'property'=>['name'=>'Copper coating','value'=>'254 µm']],
            ],
        ],
        1628 => [
            'name' => 'Varilla de Puesta a Tierra',
            'description' => 'Fabricante de varillas de puesta a tierra de baja y alta capa, con opciones de 20 y 254 micras, medidas, conectores y soporte técnico para cotización.',
            'category' => 'Varillas de puesta a tierra',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/baixacamada.png','https://torcisao.com.br/wp-content/uploads/2026/09/altacamada.png'],
            'variesBy' => ['espesor de la capa de cobre'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Capas disponibles','value'=>'Baja capa de hasta 20 µm y alta capa de 254 µm'],
                ['@type'=>'PropertyValue','name'=>'Aplicación','value'=>'Sistemas de puesta a tierra y SPDA, según la especificación del proyecto'],
            ],
            'variants' => [
                ['slug'=>'baja-capa','name'=>'Varilla de Puesta a Tierra - Baja Capa','description'=>'Varilla de puesta a tierra con capa de cobre de hasta 20 µm.','material'=>['Acero','Cobre'],'property'=>['name'=>'Capa de cobre','value'=>'hasta 20 µm']],
                ['slug'=>'alta-capa','name'=>'Varilla de Puesta a Tierra - Alta Capa','description'=>'Varilla de puesta a tierra con capa de cobre de 254 µm.','material'=>['Acero','Cobre'],'property'=>['name'=>'Capa de cobre','value'=>'254 µm']],
            ],
        ],

        /* Barras trefiladas */
        1622 => [
            'name' => 'Barra Trefilada de Aço',
            'description' => 'Conheça barras trefiladas BTC, MTC, ATC e aço ressulfurado 11SMn37 da Torcisão, com precisão dimensional, acabamento e suporte técnico para cotação.',
            'category' => 'Barras trefiladas de aço',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladabtca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladamtca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaatca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaressulfuradoa1.png'],
            'variesBy' => ['https://schema.org/material'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Classes disponíveis','value'=>'BTC, MTC, ATC e aço ressulfurado 11SMn37'],
                ['@type'=>'PropertyValue','name'=>'Acabamento','value'=>'Trefilado ou trefilado polido, conforme especificação'],
            ],
            'variants' => [
                ['slug'=>'btc','name'=>'Barra Trefilada BTC - Baixo Carbono','description'=>'Barra trefilada de aço de baixo carbono.','material'=>'Aço carbono BTC','property'=>['name'=>'Classe de aço','value'=>'BTC - baixo carbono']],
                ['slug'=>'mtc','name'=>'Barra Trefilada MTC - Médio Carbono','description'=>'Barra trefilada de aço de médio carbono.','material'=>'Aço carbono MTC','property'=>['name'=>'Classe de aço','value'=>'MTC - médio carbono']],
                ['slug'=>'atc','name'=>'Barra Trefilada ATC - Alto Carbono','description'=>'Barra trefilada de aço de alto carbono.','material'=>'Aço carbono ATC','property'=>['name'=>'Classe de aço','value'=>'ATC - alto carbono']],
                ['slug'=>'11smn37','name'=>'Barra Trefilada em Aço 11SMn37','description'=>'Barra trefilada em aço ressulfurado 11SMn37 para aplicações de usinagem.','material'=>'Aço ressulfurado 11SMn37','property'=>['name'=>'Classe de aço','value'=>'11SMn37']],
            ],
        ],
        1631 => [
            'name' => 'Drawn Steel Bar',
            'description' => 'Explore Torcisão drawn bar solutions in low, medium and high carbon and resulfurized steel for demanding industrial applications.',
            'category' => 'Drawn steel bars',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladabtca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladamtca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaatca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaressulfuradoa1.png'],
            'variesBy' => ['https://schema.org/material'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Available classes','value'=>'BTC, MTC, ATC and 11SMn37 resulfurized steel'],
                ['@type'=>'PropertyValue','name'=>'Finish','value'=>'Drawn or drawn and polished, according to specification'],
            ],
            'variants' => [
                ['slug'=>'btc','name'=>'BTC Drawn Steel Bar - Low Carbon','description'=>'Low-carbon drawn steel bar.','material'=>'BTC low-carbon steel','property'=>['name'=>'Steel class','value'=>'BTC - low carbon']],
                ['slug'=>'mtc','name'=>'MTC Drawn Steel Bar - Medium Carbon','description'=>'Medium-carbon drawn steel bar.','material'=>'MTC medium-carbon steel','property'=>['name'=>'Steel class','value'=>'MTC - medium carbon']],
                ['slug'=>'atc','name'=>'ATC Drawn Steel Bar - High Carbon','description'=>'High-carbon drawn steel bar.','material'=>'ATC high-carbon steel','property'=>['name'=>'Steel class','value'=>'ATC - high carbon']],
                ['slug'=>'11smn37','name'=>'11SMn37 Drawn Steel Bar','description'=>'Drawn bar in 11SMn37 resulfurized steel for machining applications.','material'=>'11SMn37 resulfurized steel','property'=>['name'=>'Steel class','value'=>'11SMn37']],
            ],
        ],
        1632 => [
            'name' => 'Barra de Acero Trefilada',
            'description' => 'Conozca barras trefiladas BTC, MTC, ATC y acero resulfurado 11SMn37 de Torcisão, con precisión dimensional, acabado y soporte técnico para cotización.',
            'category' => 'Barras de acero trefiladas',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladabtca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladamtca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaatca1.png','https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaressulfuradoa1.png'],
            'variesBy' => ['https://schema.org/material'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Clases disponibles','value'=>'BTC, MTC, ATC y acero resulfurado 11SMn37'],
                ['@type'=>'PropertyValue','name'=>'Acabado','value'=>'Trefilado o trefilado y pulido, según especificación'],
            ],
            'variants' => [
                ['slug'=>'btc','name'=>'Barra Trefilada BTC - Bajo Carbono','description'=>'Barra de acero trefilada de bajo carbono.','material'=>'Acero al carbono BTC','property'=>['name'=>'Clase de acero','value'=>'BTC - bajo carbono']],
                ['slug'=>'mtc','name'=>'Barra Trefilada MTC - Medio Carbono','description'=>'Barra de acero trefilada de medio carbono.','material'=>'Acero al carbono MTC','property'=>['name'=>'Clase de acero','value'=>'MTC - medio carbono']],
                ['slug'=>'atc','name'=>'Barra Trefilada ATC - Alto Carbono','description'=>'Barra de acero trefilada de alto carbono.','material'=>'Acero al carbono ATC','property'=>['name'=>'Clase de acero','value'=>'ATC - alto carbono']],
                ['slug'=>'11smn37','name'=>'Barra Trefilada en Acero 11SMn37','description'=>'Barra trefilada en acero resulfurado 11SMn37 para aplicaciones de mecanizado.','material'=>'Acero resulfurado 11SMn37','property'=>['name'=>'Clase de acero','value'=>'11SMn37']],
            ],
        ],

        /* Arames trefilados */
        1621 => [
            'name' => 'Arame Trefilado de Aço',
            'description' => 'Conheça arames trefilados BTC, MTC e ATC da Torcisão, em rolos ou spiders, com opções de bitola e suporte técnico para aplicações industriais e cotação.',
            'category' => 'Arames trefilados de aço',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/arametrefiladorolo.png'],
            'variesBy' => ['https://schema.org/material'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Classes disponíveis','value'=>'BTC 1004 a 1020; MTC 1035 a 1050; ATC 1060 a 1090'],
                ['@type'=>'PropertyValue','name'=>'Forma de fornecimento','value'=>'Rolos ou spiders'],
            ],
            'variants' => [
                ['slug'=>'btc','name'=>'Arame Trefilado BTC - Baixo Carbono','description'=>'Arame trefilado BTC em aço de baixo carbono, faixa SAE 1004 a 1020.','material'=>'Aço carbono BTC','property'=>['name'=>'Faixa SAE','value'=>'1004 a 1020']],
                ['slug'=>'mtc','name'=>'Arame Trefilado MTC - Médio Carbono','description'=>'Arame trefilado MTC em aço de médio carbono, faixa SAE 1035 a 1050.','material'=>'Aço carbono MTC','property'=>['name'=>'Faixa SAE','value'=>'1035 a 1050']],
                ['slug'=>'atc','name'=>'Arame Trefilado ATC - Alto Carbono','description'=>'Arame trefilado ATC em aço de alto carbono, faixa SAE 1060 a 1090.','material'=>'Aço carbono ATC','property'=>['name'=>'Faixa SAE','value'=>'1060 a 1090']],
            ],
        ],
        1629 => [
            'name' => 'Drawn Steel Wire',
            'description' => 'Explore Torcisão drawn wire solutions in low, medium and high carbon steel, with technical specifications for industrial applications.',
            'category' => 'Drawn steel wire',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/arametrefiladorolo.png'],
            'variesBy' => ['https://schema.org/material'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Available classes','value'=>'BTC 1004 to 1020; MTC 1035 to 1050; ATC 1060 to 1090'],
                ['@type'=>'PropertyValue','name'=>'Supply form','value'=>'Coils or spiders'],
            ],
            'variants' => [
                ['slug'=>'btc','name'=>'BTC Drawn Steel Wire - Low Carbon','description'=>'BTC low-carbon drawn steel wire, SAE range 1004 to 1020.','material'=>'BTC low-carbon steel','property'=>['name'=>'SAE range','value'=>'1004 to 1020']],
                ['slug'=>'mtc','name'=>'MTC Drawn Steel Wire - Medium Carbon','description'=>'MTC medium-carbon drawn steel wire, SAE range 1035 to 1050.','material'=>'MTC medium-carbon steel','property'=>['name'=>'SAE range','value'=>'1035 to 1050']],
                ['slug'=>'atc','name'=>'ATC Drawn Steel Wire - High Carbon','description'=>'ATC high-carbon drawn steel wire, SAE range 1060 to 1090.','material'=>'ATC high-carbon steel','property'=>['name'=>'SAE range','value'=>'1060 to 1090']],
            ],
        ],
        1630 => [
            'name' => 'Alambre Trefilado de Acero',
            'description' => 'Conozca alambres trefilados BTC, MTC y ATC de Torcisão, en rollos o spiders, con opciones de diámetro y soporte técnico para aplicaciones industriales.',
            'category' => 'Alambres trefilados de acero',
            'image' => ['https://torcisao.com.br/wp-content/uploads/2026/09/arametrefiladorolo.png'],
            'variesBy' => ['https://schema.org/material'],
            'additionalProperty' => [
                ['@type'=>'PropertyValue','name'=>'Clases disponibles','value'=>'BTC 1004 a 1020; MTC 1035 a 1050; ATC 1060 a 1090'],
                ['@type'=>'PropertyValue','name'=>'Forma de suministro','value'=>'Rollos o spiders'],
            ],
            'variants' => [
                ['slug'=>'btc','name'=>'Alambre Trefilado BTC - Bajo Carbono','description'=>'Alambre trefilado BTC en acero de bajo carbono, rango SAE 1004 a 1020.','material'=>'Acero al carbono BTC','property'=>['name'=>'Rango SAE','value'=>'1004 a 1020']],
                ['slug'=>'mtc','name'=>'Alambre Trefilado MTC - Medio Carbono','description'=>'Alambre trefilado MTC en acero de medio carbono, rango SAE 1035 a 1050.','material'=>'Acero al carbono MTC','property'=>['name'=>'Rango SAE','value'=>'1035 a 1050']],
                ['slug'=>'atc','name'=>'Alambre Trefilado ATC - Alto Carbono','description'=>'Alambre trefilado ATC en acero de alto carbono, rango SAE 1060 a 1090.','material'=>'Acero al carbono ATC','property'=>['name'=>'Rango SAE','value'=>'1060 a 1090']],
            ],
        ],
    ];

    if (empty($groups[$page_id])) return;
    $data = $groups[$page_id];

    /* 2026-11: antes era ProductGroup/Product. O Google exige preço (offers), avaliação
     * ou nota para esse tipo e marcava "Snippets do produto: item inválido" no Search Console.
     * Como a Torcisão não publica preço e não vamos inventar avaliações, as linhas passam a
     * ser descritas como Service (fornecimento sob cotação) com catálogo das classes. */
    $items = [];
    foreach ($data['variants'] as $variant) {
        $items[] = [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                '@id' => $url.'#linha-'.$variant['slug'],
                'name' => $variant['name'],
                'description' => $variant['description'],
                'url' => $url,
            ],
        ];
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        '@id' => $url.'#fornecimento',
        'url' => $url,
        'name' => $data['name'],
        'description' => $data['description'],
        'image' => $data['image'],
        'serviceType' => $data['category'],
        'category' => $data['category'],
        'brand' => $brand,
        'provider' => $manufacturer,
        'areaServed' => ['@type' => 'Country', 'name' => 'Brasil'],
        'mainEntityOfPage' => ['@id' => $url],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => $data['name'],
            'itemListElement' => $items,
        ],
    ];

    echo "\n<script type=\"application/ld+json\" id=\"torcisao-product-schema\">";
    echo wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    echo "</script>\n";
}
add_action('wp_head','torcisao_output_product_schema',31);


/* ============================================================
 * 2026-11 · Trava de resultado + contato nas ferramentas
 * (calculadora de aço, tolerância dimensional e Theo).
 * Os leads são recebidos pelo plugin privado Torcisão Theo Core 1.5+
 * em /wp-json/torcisao/v1/lead. Sem o plugin, as ferramentas seguem
 * funcionando e a trava não aparece.
 * ============================================================ */
function torcisao_lead_gate_assets(){
    if (is_admin()) return;
    if (!function_exists('torcisao_lead_route')) return; // plugin privado ausente
    $uri = get_template_directory_uri();
    wp_enqueue_style('torcisao-lead-gate', $uri.'/assets/torcisao-lead-gate.css', [], '20261215-1');
    wp_enqueue_script('torcisao-lead-gate', $uri.'/assets/torcisao-lead-gate.js', [], '20261215-1', true);
}
add_action('wp_enqueue_scripts', 'torcisao_lead_gate_assets', 200);

/* 2026-11 · UTMs guardadas desde a página de entrada e preenchidas em todos os
   formulários HubSpot (campos ocultos utm_source, utm_medium, utm_campaign…). */
function torcisao_attribution_assets(){
    if (is_admin()) return;
    wp_enqueue_script('torcisao-hubspot-attribution', get_template_directory_uri().'/assets/torcisao-hubspot-attribution-v1.js', [], '20261104-1', false);
}
add_action('wp_enqueue_scripts', 'torcisao_attribution_assets', 5);
add_filter('script_loader_tag', function($tag, $handle){
    if ($handle !== 'torcisao-hubspot-attribution') return $tag;
    return str_replace('<script ', '<script data-torcisao-hubspot-attribution ', $tag);
}, 10, 2);

/* 2026-11 · Páginas de aplicação ("Arame trefilado para molas"…), criadas como rascunho */
$torcisao_applications_file = get_template_directory().'/inc/torcisao-applications.php';
if (file_exists($torcisao_applications_file)) require_once $torcisao_applications_file;

/* 2026-12 · Caixa de autor (página de autor e posts). */
$torcisao_autor_file = get_template_directory().'/inc/torcisao-autor.php';
if (file_exists($torcisao_autor_file)) require_once $torcisao_autor_file;

/* 2026-12 · Subpáginas de produto (arame BTC e conectores). */
$torcisao_product_pages_file = get_template_directory().'/inc/torcisao-product-pages.php';
if (file_exists($torcisao_product_pages_file)) require_once $torcisao_product_pages_file;

/* 2026-11 · SEO: redirecionamento dos endereços antigos e links para as páginas de aplicação */
$torcisao_seo_file = get_template_directory().'/inc/torcisao-seo-2026.php';
if (file_exists($torcisao_seo_file)) require_once $torcisao_seo_file;

/* 2026-11 · Contato em inglês e espanhol (páginas do Polylang geradas a partir de /contato/) */
$torcisao_contact_i18n_file = get_template_directory().'/inc/torcisao-contact-i18n.php';
if (file_exists($torcisao_contact_i18n_file)) require_once $torcisao_contact_i18n_file;

/* 2026-11 · Snippets que estavam no WPCode (#1638, #2057, #2058), agora versionados no tema */
$torcisao_wpcode_migrated_file = get_template_directory().'/inc/torcisao-wpcode-migrated-2026.php';
if (file_exists($torcisao_wpcode_migrated_file)) require_once $torcisao_wpcode_migrated_file;

/* 2026-11 · Performance no celular: CSS do tema em um arquivo, ícones sem bloquear, UTM com defer */
$torcisao_perf_bundle_file = get_template_directory().'/inc/torcisao-perf-bundle-2026.php';
if (file_exists($torcisao_perf_bundle_file)) require_once $torcisao_perf_bundle_file;

/* 2026-11 · Performance parte 2: GTM/HubSpot tracking após a 1ª interação e fotos em WebP */
$torcisao_perf_delay_file = get_template_directory().'/inc/torcisao-perf-delay-images-2026.php';
if (file_exists($torcisao_perf_delay_file)) require_once $torcisao_perf_delay_file;

/* 2026-11 · Black Friday: reserva o espaço do banner (CLS) e pré-carrega a imagem (LCP). Apagar depois de 30/11 */
$torcisao_bf2026_file = get_template_directory().'/inc/torcisao-black-friday-2026.php';
if (file_exists($torcisao_bf2026_file)) require_once $torcisao_bf2026_file;

/* 2026-12 · Blog: quadro de autoria vira uma linha "Publicado e revisado por …" (sem bio) */
$torcisao_autoria_file = get_template_directory().'/inc/torcisao-autoria-2026.php';
if (file_exists($torcisao_autoria_file)) require_once $torcisao_autoria_file;

/* 2026-12 · Instruções técnicas (vídeos de orientação) e Notícias, no menu ao lado do Blog */
$torcisao_conteudos_file = get_template_directory().'/inc/torcisao-conteudos-2026.php';
if (file_exists($torcisao_conteudos_file)) require_once $torcisao_conteudos_file;

/* 2026-12 · Vídeos e shorts novos do canal do YouTube entram sozinhos em Instruções técnicas */
$torcisao_youtube_canal_file = get_template_directory().'/inc/torcisao-youtube-canal.php';
if (file_exists($torcisao_youtube_canal_file)) require_once $torcisao_youtube_canal_file;

/* 2026-12 · Notícias do aço: feeds do setor lidos uma vez por dia e mostrados em /noticias/ */
$torcisao_noticias_aco_file = get_template_directory().'/inc/torcisao-noticias-aco.php';
if (file_exists($torcisao_noticias_aco_file)) require_once $torcisao_noticias_aco_file;

/* 2026-12 · Favicon: logo escura no navegador claro, branca no navegador escuro */
$torcisao_favicon_file = get_template_directory().'/inc/torcisao-favicon.php';
if (file_exists($torcisao_favicon_file)) require_once $torcisao_favicon_file;

/* 2026-12 · Mapa do rodapé sob demanda (carrega quando aparece na tela) */
$torcisao_footer_map_file = get_template_directory().'/inc/torcisao-footer-map.php';
if (file_exists($torcisao_footer_map_file)) require_once $torcisao_footer_map_file;

/* Blog: a consulta principal da página de posts usa os mesmos 6 posts por página
   da listagem do tema (page-blog.php). Com 10 (padrão de Configurações > Leitura),
   /blog/page/2/ dava 404 mesmo com o link "Próxima" aparecendo. */
add_action('pre_get_posts', function($q){
    if (is_admin() || !$q->is_main_query()) return;
    /* Categorias usam o mesmo modelo (category.php → page-blog.php), que mostra 7 e depois 8 por página.
       Com 6 aqui, /categoria/.../page/N/ existe para todas as páginas da listagem. */
    if ($q->is_home() || $q->is_category()) $q->set('posts_per_page', 6);
});

/* Imagens do tema: o repositório do WP Pusher não leva imagens, e cada "Update theme"
   substitui a pasta do tema e apagava logo e fotos de produto. Aqui o tema guarda uma
   cópia em wp-content/uploads/torcisao-theme-assets/ (que o deploy não toca) e repõe
   em assets/ o que estiver faltando. Na primeira vez, busca as imagens no tema antigo
   "novo-trefilados", ainda instalado no servidor. */
function torcisao_restore_theme_images(){
    $imgs = ['lgcabecalho400.png','lgcabecalhoclara220.png','lgcabecalhoclara400.png','arame1.webp','barra1.webp','barra2.webp','barra3.jpg','barra4.jpg','hastealta.png','hastebaixa.webp'];
    $dest = trailingslashit(get_template_directory()) . 'assets/';
    $missing = [];
    foreach ($imgs as $f) { if (!file_exists($dest . $f)) $missing[] = $f; }
    if (!$missing) return;
    $up = wp_upload_dir(null, false);
    if (empty($up['basedir'])) return;
    $store  = trailingslashit($up['basedir']) . 'torcisao-theme-assets/';
    $legacy = trailingslashit(WP_CONTENT_DIR) . 'themes/novo-trefilados/assets/';
    if (!is_dir($store)) wp_mkdir_p($store);
    foreach ($imgs as $f) {
        if (!file_exists($store . $f)) {
            foreach ([$dest . $f, $legacy . $f] as $src) {
                if (file_exists($src)) { @copy($src, $store . $f); break; }
            }
        }
    }
    foreach ($missing as $f) {
        if (file_exists($store . $f)) @copy($store . $f, $dest . $f);
    }
}
add_action('init', 'torcisao_restore_theme_images', 1);

/* SEO mobile (Lighthouse "áreas de toque"): links do rodapé e "Ver todos os artigos"
   tinham 16–22 px de altura e ficavam colados no celular. */
add_action('wp_head', function(){
    echo "<style id=\"torcisao-tap-targets\">@media(max-width:767.98px){.tor-footer-links a{display:flex;align-items:center;min-height:44px}.ts-related-all a{display:inline-flex;align-items:center;min-height:44px}}</style>\n";
}, 99);

/* SEO mobile (auditoria HubSpot, dez/2026): fonte e áreas de toque que o gerador
   torcisao-mobile-seo.css não cobre, por perderem em especificidade para regras com !important. */
add_action('wp_head', function(){
    echo "<style id=\"torcisao-mobile-a11y-fixes\">@media(max-width:767.98px){"
        . "html body.home .th-home .th-hero-content .th-eyebrow{font-size:12px!important}"
        . "html body .tor-footer-v2 .tor-footer-industrial-label,html body .tor-industrial-word small{font-size:12px!important;letter-spacing:normal!important;white-space:nowrap}"
        . "html body .tor-control-pill button{width:44px!important;height:44px!important}"
        . "html body .ta-crumbs a,html body nav.breadcrumb-nav a,html body .tor-article-back,html body .tor-article-related-head a,html body .tor-blog-link{display:inline-flex;align-items:center;min-height:32px}"
        . "html body .th-home .th-hero-dots button{width:28px!important;height:24px!important;padding:10px 0!important;box-sizing:border-box!important;background-clip:content-box!important}"
        . "html body .th-home .th-hero-dots button.is-active{width:48px!important}"
        . "html body .tor-year-btn,html body .tor-year-btn > span{font-size:12px!important}"
        . "}</style>\n";
}, 1000);

/* SEO mobile: fonte mínima de 12px e largura travada na largura da tela.
   Impresso direto no <head> (fora do bundle de performance) para ficar por último.
   O arquivo é gerado por tools/gerar-fonte-minima-mobile.py: rode de novo ao criar estilos com fonte < 12px. */
add_action('wp_head', function(){
    $f = get_template_directory() . '/assets/torcisao-mobile-seo.css';
    if (!file_exists($f)) return;
    echo '<link rel="stylesheet" id="torcisao-mobile-seo-css" href="' . esc_url(get_template_directory_uri() . '/assets/torcisao-mobile-seo.css?v=' . filemtime($f)) . '" media="all">' . "\n";
}, 999);

/* Páginas de produto: tabelas com fonte maior e sem palavra solta, subtítulos equilibrados.
   Impresso depois do torcisao-mobile-seo.css (999) para valer sobre ele. */
add_action('wp_head', function(){
    if (!is_page()) return;
    $f = get_template_directory() . '/assets/torcisao-product-readability.css';
    if (!file_exists($f)) return;
    echo '<link rel="stylesheet" id="torcisao-product-readability-css" href="' . esc_url(get_template_directory_uri() . '/assets/torcisao-product-readability.css?v=' . filemtime($f)) . '" media="all">' . "\n";
}, 1001);

/* 2026-12 · Revisão de celular e tablet (menu no tablet deitado, rodapé e galerias no celular) */
$torcisao_responsive_review_file = get_template_directory().'/inc/torcisao-responsive-review.php';
if (file_exists($torcisao_responsive_review_file)) require_once $torcisao_responsive_review_file;

/* 2026-12 · Yoast analisa o texto real das páginas do tema e og:image para páginas sem imagem */
$torcisao_yoast_template_file = get_template_directory().'/inc/torcisao-yoast-template-analysis.php';
if (file_exists($torcisao_yoast_template_file)) require_once $torcisao_yoast_template_file;

/* 2026-12 · Logo do cabeçalho animada, igual à assinatura de e-mail */
$torcisao_logo_animada_file = get_template_directory().'/inc/torcisao-logo-animada.php';
if (file_exists($torcisao_logo_animada_file)) require_once $torcisao_logo_animada_file;

/* 2026-12 · Faixa de cotação acima do cabeçalho (prova social, "ao vivo" e botão de cotação) */
$torcisao_faixa_cotacao_file = get_template_directory().'/inc/torcisao-faixa-cotacao.php';
if (file_exists($torcisao_faixa_cotacao_file)) require_once $torcisao_faixa_cotacao_file;

/* 2026-12 · Cabeçalhos de segurança (Saúde do Site), inclusive nas páginas em cache */
$torcisao_cabecalhos_seguranca_file = get_template_directory().'/inc/torcisao-cabecalhos-seguranca.php';
if (file_exists($torcisao_cabecalhos_seguranca_file)) require_once $torcisao_cabecalhos_seguranca_file;
