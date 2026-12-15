<?php
/**
 * Revisão de responsividade · dez/2026
 *
 * Ajustes de celular e tablet (menu do topo no tablet deitado, rodapé no celular
 * e miniaturas das páginas de produto). Impresso depois de todo o resto do <head>
 * (prioridade 1001) para não perder para as regras antigas com !important.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    $f = get_template_directory() . '/assets/torcisao-responsive-review-2026-12.css';
    if (!file_exists($f)) return;
    echo '<link rel="stylesheet" id="torcisao-responsive-review-css" href="'
        . esc_url(get_template_directory_uri() . '/assets/torcisao-responsive-review-2026-12.css?v=' . filemtime($f))
        . '" media="all">' . "\n";
}, 1001);
