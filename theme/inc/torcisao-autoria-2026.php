<?php
/**
 * 2026-12 · Quadro de autoria no fim dos posts do blog.
 *
 * O plugin Torcisão Theo Core imprime, via the_content, um quadro
 * <section class="tor-author-review"> com título, "Autoria editorial", a bio
 * do autor e a data. A pedido do editorial, o post mostra só uma linha:
 * "Publicado e revisado por Nathalia Simeão · 02/12/2026".
 *
 * O código do plugin instalado não está versionado (a versão no site é mais
 * nova que a 1.6.2 do repositório), então o tema reescreve o HTML gerado,
 * com prioridade alta para rodar depois do plugin. Se o quadro mudar de
 * formato no plugin, a regex não casa e o original continua aparecendo.
 *
 * @package Torcisao_Trefilados
 */

if (!defined('ABSPATH')) exit;

function torcisao_autoria_texto() {
    $lang = function_exists('torcisao_request_language') ? torcisao_request_language() : 'pt';
    $textos = [
        'pt' => ['linha' => 'Publicado e revisado por', 'aria' => 'Publicação e revisão do conteúdo'],
        'en' => ['linha' => 'Published and reviewed by', 'aria' => 'Content publication and review'],
        'es' => ['linha' => 'Publicado y revisado por', 'aria' => 'Publicación y revisión del contenido'],
    ];
    return $textos[$lang] ?? $textos['pt'];
}

add_filter('the_content', function ($content) {
    if (!is_singular('post') || strpos($content, 'tor-author-review') === false) return $content;

    return preg_replace_callback(
        '#<section\b[^>]*class="[^"]*\btor-author-review\b[^"]*"[^>]*>(.*?)</section>#is',
        function ($m) {
            $miolo = $m[1];
            $t = torcisao_autoria_texto();

            // Mantém o link e o nome do autor que o plugin já gerou.
            $autor = '';
            if (preg_match('#<a\b[^>]*>.*?</a>#is', $miolo, $a)) {
                $autor = $a[0];
            } else {
                $nome = get_the_author_meta('display_name', (int) get_post_field('post_author', get_the_ID()));
                $autor = esc_html($nome ?: 'Nathalia Simeão');
            }

            // Mantém a data com <time datetime>, que ajuda o Google.
            $data = '';
            if (preg_match('#<time\b[^>]*>.*?</time>#is', $miolo, $d)) {
                $data = ' <span class="tor-author-review__sep" aria-hidden="true">·</span> ' . $d[0];
            }

            return '<section class="tor-author-review tor-author-review--simples" aria-label="' . esc_attr($t['aria']) . '">'
                . '<p>' . esc_html($t['linha']) . ' ' . $autor . $data . '</p>'
                . '</section>';
        },
        $content
    );
}, 99);
