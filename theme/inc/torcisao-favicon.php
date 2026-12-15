<?php
/**
 * Favicon que acompanha o tema do navegador · 2026-12
 *
 * Navegador claro: logo escura. Navegador escuro (escolhido ou automático): logo branca.
 * O SVG (assets/torcisao-favicon.svg) traz as duas versões e troca com
 * @media (prefers-color-scheme: dark). Navegadores sem favicon SVG (Safari) usam o
 * "Ícone do site" do WordPress, que continua valendo também para o ícone do iPhone.
 *
 * O WordPress imprimia o Ícone do site (logo preta) em todas as páginas e ele tinha
 * prioridade; por isso a saída padrão (wp_site_icon) é trocada pela de baixo.
 */
if (!defined('ABSPATH')) exit;

function torcisao_favicon_tags() {
    $svg = get_template_directory() . '/assets/torcisao-favicon.svg';
    if (!file_exists($svg)) { wp_site_icon(); return; }
    $svg_url = get_template_directory_uri() . '/assets/torcisao-favicon.svg?v=' . filemtime($svg);
    if (has_site_icon()) {
        echo '<link rel="icon" href="' . esc_url(get_site_icon_url(32)) . '" sizes="32x32">' . "\n";
    }
    echo '<link rel="icon" href="' . esc_url($svg_url) . '" type="image/svg+xml">' . "\n";
    if (has_site_icon()) {
        echo '<link rel="apple-touch-icon" href="' . esc_url(get_site_icon_url(180)) . '">' . "\n";
    }
}

add_action('init', function () {
    remove_action('wp_head', 'wp_site_icon', 99);
    add_action('wp_head', 'torcisao_favicon_tags', 99);
});
