<?php
/**
 * 2026-12 · Yoast: análise com o texto real das páginas do tema + og:image.
 *
 * 1) As páginas de produto, de aplicação, a home, contato, blog e políticas são
 *    montadas pelos templates PHP do tema (ou por um bloco HTML). No editor, o
 *    Yoast só enxerga o conteúdo do post, que nessas páginas está vazio — por isso
 *    as notas de SEO e de legibilidade ficavam "ruim"/"ok" mesmo com a página cheia
 *    de texto. Aqui o editor busca a página publicada e entrega ao Yoast o texto que
 *    o visitante lê (o <main>, sem menus, botões, formulários e widgets).
 *    Enquanto esse texto carrega, o botão Atualizar fica travado, para a nota salva
 *    nunca ser a da página vazia.
 * 2) Páginas sem imagem de compartilhamento ganham uma og:image coerente com a
 *    linha de produto (ou a foto institucional de arames e barras).
 */
if (!defined('ABSPATH')) exit;

/** A página deve ser analisada pelo HTML publicado (e não pelo conteúdo do editor)? */
function torcisao_yoast_use_rendered($post) {
    if (!$post || $post->post_type !== 'page' || $post->post_status !== 'publish') return false;
    if ((int) get_option('page_on_front') === (int) $post->ID) return true;
    $tpl = (string) get_page_template_slug($post);
    if ($tpl !== '' && $tpl !== 'default' && strpos($tpl, 'elementor') === false) return true;
    /* Conteúdo feito só de bloco HTML (com <style>) ou vazio: o texto editável não representa a página. */
    $content = (string) $post->post_content;
    $content = preg_replace('#<!-- wp:html -->.*?<!-- /wp:html -->#s', ' ', $content);
    $content = preg_replace('#<(style|script)[^>]*>.*?</\1>#si', ' ', $content);
    return str_word_count(wp_strip_all_tags($content)) < 60;
}

add_action('enqueue_block_editor_assets', function () {
    if (!defined('WPSEO_VERSION')) return;
    $post = get_post();
    if (!torcisao_yoast_use_rendered($post)) return;
    $file = '/assets/torcisao-yoast-template-analysis.js';
    wp_enqueue_script(
        'torcisao-yoast-template-analysis',
        get_template_directory_uri() . $file,
        ['wp-hooks', 'wp-data', 'wp-dom-ready'],
        (string) filemtime(get_template_directory() . $file),
        true
    );
    wp_localize_script('torcisao-yoast-template-analysis', 'torcisaoYoastTemplate', [
        'url' => add_query_arg('torcisao_yoast_analysis', '1', get_permalink($post)),
    ]);
});

/* A cópia lida pelo editor não deve vir de cache. */
add_action('send_headers', function () {
    if (isset($_GET['torcisao_yoast_analysis'])) nocache_headers();
});

/* ------------------------------------------------------------
 * og:image para páginas sem imagem própria
 * ------------------------------------------------------------ */
function torcisao_yoast_fallback_og_image() {
    if (!is_page()) return '';
    $media = 'https://torcisao.com.br/wp-content/uploads/2026/';
    if (function_exists('torcisao_app_current_key') && ($key = torcisao_app_current_key())) {
        $page = torcisao_app_pages()[$key];
        $first = $page['products'][0] ?? '';
        $products = torcisao_app_products();
        if ($first && !empty($products[$first]['img'])) return $products[$first]['img'];
    }
    if (function_exists('torcisao_prod_current_key') && ($key = torcisao_prod_current_key()) && !empty(torcisao_prod_pages()[$key]['og'])) return torcisao_prod_pages()[$key]['og'];
    $path = trim((string) wp_parse_url(get_permalink(), PHP_URL_PATH), '/');
    if (preg_match('#(^|/)(arame-trefilado|drawn-wire|alambre-trefilado)(/|$)#', $path)) return $media . '09/arametrefiladorolo-768x768.png';
    if (preg_match('#(^|/)(barra-trefilada|drawn-bar|barra-de-acero-trefilada)(/|$)#', $path)) return $media . '09/barratrefiladabtca1.png';
    if (preg_match('#(^|/)(haste-de-aterramento|grounding-rod|varilla-de-puesta-a-tierra)(/|$)#', $path)) return $media . '11/contato-hastes-aterramento-torcisao.webp';
    return $media . '11/contato-arames-barras-torcisao.webp';
}

add_filter('wpseo_add_opengraph_additional_images', function ($images) {
    if (!is_object($images) || !method_exists($images, 'has_images') || $images->has_images()) return $images;
    $url = torcisao_yoast_fallback_og_image();
    if ($url) $images->add_image_by_url($url);
    return $images;
});
