<?php
/**
 * Conteúdos · 2026-12
 *
 * Duas áreas novas no menu, ao lado do Blog:
 *  - Instruções técnicas (/instrucoes-tecnicas/): vídeos de orientação sobre o material.
 *    Os vídeos e shorts ficam em torcisao_instrucoes_videos() e os temas da lateral em
 *    torcisao_instrucoes_topics(). O texto digitado no editor da página aparece abaixo dos vídeos.
 *  - Notícias (/noticias/): notícias da indústria do aço, atualizadas sozinhas todo dia
 *    (inc/torcisao-noticias-aco.php). Posts do site com a categoria "Notícias" aparecem
 *    antes, em "Da Torcisão", e saem da listagem do Blog.
 *
 * As páginas e a categoria são criadas uma vez, na primeira visita de um administrador ao
 * painel depois do deploy. Se uma delas for apagada de propósito, não é recriada.
 */
if (!defined('ABSPATH')) exit;

const TORCISAO_CONTEUDOS_VERSION = '2026.12.15.1';

function torcisao_conteudos_pages() {
    return [
        'instrucoes' => [
            'title' => 'Instruções técnicas',
            'slug' => 'instrucoes-tecnicas',
            'template' => 'page-instrucoes-tecnicas.php',
            'seo_title' => 'Instruções técnicas | Vídeos de orientação | Torcisão Trefilados',
            'seo_desc' => 'Vídeos de orientação da Torcisão Trefilados sobre o uso correto de arame trefilado, barra trefilada e haste de aterramento.',
        ],
        'noticias' => [
            'title' => 'Notícias',
            'slug' => 'noticias',
            'template' => 'page-noticias.php',
            'seo_title' => 'Notícias do Aço | Siderurgia e mercado de aço | Torcisão Trefilados',
            'seo_desc' => 'Notícias da siderurgia e da indústria do aço no Brasil, atualizadas todos os dias pela Torcisão Trefilados.',
        ],
    ];
}

/**
 * Temas (segmentos) da página de instruções técnicas, na ordem em que aparecem na lateral.
 * Para criar um tema novo, acrescente uma linha aqui e use a chave em 'topics' dos vídeos.
 */
function torcisao_instrucoes_topics() {
    return apply_filters('torcisao_instrucoes_topics', [
        'arame-trefilado' => 'Arame trefilado',
        'barra-trefilada' => 'Barra trefilada',
        'haste-de-aterramento' => 'Haste de aterramento',
        'compra-e-embalagem' => 'Compra e embalagem',
        'manuseio' => 'Uso e manuseio',
        'fabricacao' => 'Fabricação',
    ]);
}

/**
 * Vídeos da página de instruções técnicas. O primeiro vídeo comum abre no player grande.
 *  - id: o código do YouTube (o que vem depois de youtu.be/ ou de /shorts/)
 *  - type: 'video' ou 'short'
 *  - topics: chaves de torcisao_instrucoes_topics()
 *  - duration: só para mostrar na miniatura (opcional)
 */
function torcisao_instrucoes_videos() {
    return apply_filters('torcisao_instrucoes_videos', [
        [
            'id' => 'i-pESpoWt94',
            'type' => 'video',
            'title' => 'Arame trefilado: rolo ou spider? Como escolher',
            'text' => 'Rolo ou spider: veja como escolher a embalagem do arame trefilado de acordo com o seu equipamento, o espaço de armazenagem e o ritmo de consumo da sua produção.',
            'duration' => '2:23',
            'topics' => ['arame-trefilado', 'compra-e-embalagem'],
            'product' => ['label' => 'Arame trefilado', 'url' => '/arame-trefilado/'],
        ],
        [
            'id' => 'UKOtTZjDgBI',
            'type' => 'video',
            'title' => 'Lote mínimo de arame trefilado: rolo ou spider?',
            'text' => 'Qual é o lote mínimo para comprar arame trefilado e quando vale pedir em rolo ou em spider. Entenda a diferença entre as duas embalagens e escolha a que encaixa melhor no consumo e no equipamento da sua produção.',
            'duration' => '2:09',
            'topics' => ['arame-trefilado', 'compra-e-embalagem'],
            'product' => ['label' => 'Arame trefilado', 'url' => '/arame-trefilado/'],
        ],
        [
            'id' => 'NOKKsdAQGbk',
            'type' => 'video',
            'title' => 'Identificação das pontas para desbobinamento',
            'text' => 'Como encontrar a ponta certa do rolo de arame trefilado antes de desbobinar. A identificação feita na fábrica, dentro do padrão de qualidade Torcisão, faz o arame sair sem embaraçar, evita perda de material e paradas na sua produção.',
            'duration' => '2:04',
            'topics' => ['arame-trefilado', 'manuseio'],
            'product' => ['label' => 'Arame trefilado', 'url' => '/arame-trefilado/'],
        ],
        [
            'id' => 'VkLb50tnObE',
            'type' => 'short',
            'title' => 'Fabricação de hastes de aterramento',
            'text' => 'Um pouco da linha de produção das hastes de aterramento Torcisão.',
            'topics' => ['haste-de-aterramento', 'fabricacao'],
            'product' => ['label' => 'Haste de aterramento', 'url' => '/haste-de-aterramento/'],
        ],
    ]);
}

/** ID da página criada pelo tema, se estiver publicada (0 caso contrário). */
function torcisao_conteudos_page_id($key) {
    $ids = (array) get_option('torcisao_conteudos_page_ids', []);
    $id = (int) ($ids[$key] ?? 0);
    if (!$id) {
        $p = torcisao_conteudos_pages()[$key] ?? null;
        $found = $p ? get_page_by_path($p['slug']) : null;
        $id = $found ? (int) $found->ID : 0;
    }
    return ($id && get_post_status($id) === 'publish') ? $id : 0;
}

/** URL da página ('' enquanto não existir; o menu só mostra o link quando ela existe). */
function torcisao_conteudos_url($key) {
    $id = torcisao_conteudos_page_id($key);
    return $id ? (string) get_permalink($id) : '';
}

/** ID da categoria "Notícias" (0 se ainda não existe). */
function torcisao_noticias_cat_id() {
    $term = get_term_by('slug', 'noticias', 'category');
    return $term ? (int) $term->term_id : 0;
}

/** Post é notícia? (usado no "Voltar" da matéria) */
function torcisao_is_noticia($post_id) {
    $cat = torcisao_noticias_cat_id();
    return $cat && has_category($cat, $post_id);
}

/* Criação das páginas e da categoria, uma vez por versão */
add_action('admin_init', function () {
    if (!current_user_can('publish_pages') || get_option('torcisao_conteudos_version') === TORCISAO_CONTEUDOS_VERSION) return;

    if (!torcisao_noticias_cat_id()) {
        $term = wp_insert_term('Notícias', 'category', ['slug' => 'noticias', 'description' => 'Novidades da Torcisão Trefilados.']);
        if (!is_wp_error($term) && function_exists('pll_set_term_language')) pll_set_term_language((int) $term['term_id'], 'pt');
    }

    $ids = (array) get_option('torcisao_conteudos_page_ids', []);
    foreach (torcisao_conteudos_pages() as $key => $p) {
        if (array_key_exists($key, $ids)) continue;   // já criada antes (se foi apagada de propósito, não recria)
        $existing = get_page_by_path($p['slug']);
        if ($existing) { $ids[$key] = (int) $existing->ID; continue; }
        $id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $p['title'],
            'post_name' => $p['slug'],
            'post_content' => '',
            'meta_input' => [
                '_wp_page_template' => $p['template'],
                '_yoast_wpseo_title' => $p['seo_title'],
                '_yoast_wpseo_metadesc' => $p['seo_desc'],
            ],
        ], true);
        if (is_wp_error($id) || !$id) continue;
        if (function_exists('pll_set_post_language')) pll_set_post_language($id, 'pt');
        $ids[$key] = (int) $id;
    }
    update_option('torcisao_conteudos_page_ids', $ids, false);
    update_option('torcisao_conteudos_version', TORCISAO_CONTEUDOS_VERSION, false);
});

/* Feed principal do blog (/blog/): notícias ficam só em /noticias/ */
add_action('pre_get_posts', function ($q) {
    if (is_admin() || !$q->is_main_query() || !$q->is_home()) return;
    $cat = torcisao_noticias_cat_id();
    if ($cat) $q->set('category__not_in', [$cat]);
});

/* Dados estruturados dos vídeos (ajuda o Google a mostrar o vídeo na busca) */
add_action('wp_head', function () {
    if (!is_page_template('page-instrucoes-tecnicas.php')) return;
    $items = [];
    foreach (torcisao_instrucoes_videos() as $v) {
        $items[] = [
            '@type' => 'VideoObject',
            'name' => $v['title'],
            'description' => $v['text'],
            'thumbnailUrl' => 'https://i.ytimg.com/vi/' . $v['id'] . '/' . (($v['type'] ?? '') === 'short' ? 'oardefault' : 'maxresdefault') . '.jpg',
            'embedUrl' => 'https://www.youtube-nocookie.com/embed/' . $v['id'],
            'contentUrl' => 'https://www.youtube.com/watch?v=' . $v['id'],
            'uploadDate' => !empty($v['published']) ? $v['published'] : get_the_date('c', get_queried_object_id()),
            'publisher' => ['@type' => 'Organization', 'name' => 'Torcisão Trefilados'],
        ];
    }
    if (!$items) return;
    $data = count($items) === 1 ? ['@context' => 'https://schema.org'] + $items[0] : ['@context' => 'https://schema.org', '@graph' => $items];
    echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 20);

/* Menu "Conteúdos" do cabeçalho (desktop): abre ao passar o mouse e no clique/toque/Enter.
   z-index próprio: o hover de .tor-blog (global-polish) usa transform, e sem isso a
   Calculadora de aço, que vem depois no HTML, ficava por cima do menu aberto. */
add_action('wp_head', function () {
    echo '<style id="torcisao-content-menu">'
        . '.tor-content-menu{position:relative;z-index:1060;padding:0!important;transform:none!important}'
        . '.tor-content-menu:hover .tor-content-trigger{color:var(--th-orange,#ef7b30)}'
        . '.tor-content-trigger{display:flex;align-items:center;gap:6px;padding:10px 2px;border:0;background:transparent;color:inherit;font:inherit;cursor:pointer;white-space:nowrap}'
        . '.tor-content-trigger svg{width:14px;height:14px;transition:transform .2s ease}'
        . '.tor-content-dropdown{position:absolute;top:100%;left:50%;z-index:1040;min-width:280px;margin-top:6px;padding:8px;display:grid;gap:2px;background:var(--th-card,#fff);border:1px solid var(--th-line,rgba(24,25,27,.1));border-radius:18px;box-shadow:0 18px 44px rgba(20,20,20,.14);opacity:0;visibility:hidden;transform:translate(-50%,6px);transition:opacity .18s ease,transform .18s ease,visibility 0s linear .18s}'
        . '.tor-content-dropdown:before{content:"";position:absolute;left:0;right:0;top:-10px;height:10px}'
        . '.tor-content-menu:hover .tor-content-dropdown,.tor-content-menu.is-open .tor-content-dropdown{opacity:1;visibility:visible;transform:translate(-50%,0);transition:opacity .18s ease,transform .18s ease}'
        . '.tor-content-menu:hover .tor-content-trigger svg,.tor-content-menu.is-open .tor-content-trigger svg{transform:rotate(180deg)}'
        . '.tor-content-dropdown a{display:grid;gap:3px;padding:11px 14px;border-radius:12px;color:var(--th-ink,#18191b);text-decoration:none;white-space:normal}'
        . '.tor-content-dropdown a:hover,.tor-content-dropdown a:focus-visible{background:rgba(239,123,48,.10)}'
        . '.tor-content-dropdown strong{font:800 .9rem/1.2 Montserrat,sans-serif}'
        . '.tor-content-dropdown small{font:500 .76rem/1.35 Montserrat,sans-serif;color:#7b8085}'
        . 'html[data-bs-theme="dark"] .tor-content-dropdown{background:#1c1d1f;border-color:rgba(255,255,255,.1)}'
        . 'html[data-bs-theme="dark"] .tor-content-dropdown a{color:#f2f2f2}html[data-bs-theme="dark"] .tor-content-dropdown small{color:#aab0b5}'
        . '@media(prefers-reduced-motion:reduce){.tor-content-dropdown,.tor-content-trigger svg{transition:none!important}}'
        . "</style>\n";
}, 30);

add_action('wp_footer', function () {
    ?>
<script>(function(){var m=document.querySelector('[data-content-menu]');if(!m)return;var b=m.querySelector('.tor-content-trigger');function set(o){m.classList.toggle('is-open',o);b.setAttribute('aria-expanded',o?'true':'false');}b.addEventListener('click',function(e){e.preventDefault();set(!m.classList.contains('is-open'));});document.addEventListener('click',function(e){if(!m.contains(e.target))set(false);});document.addEventListener('keydown',function(e){if(e.key==='Escape'&&m.classList.contains('is-open')){set(false);b.focus();}});m.addEventListener('mouseleave',function(){set(false);});m.addEventListener('focusout',function(e){if(!m.contains(e.relatedTarget))set(false);});})();</script>
    <?php
}, 30);
