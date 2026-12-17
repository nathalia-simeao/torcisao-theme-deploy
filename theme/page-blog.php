<?php
/**
 * Template Name: Blog
 *
 * Layout "mosaico + lateral": topo no visual da home (gradiente laranja + quadriculado),
 * categorias em botões, os 3 artigos mais novos em mosaico, lista em 2 colunas e
 * lateral fixa com "Mais lidos" e o card de cotação.
 *
 * @package Torcisao_Trefilados
 */
get_header();

$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
$blog_lang = function_exists('torcisao_request_language') ? torcisao_request_language() : (function_exists('pll_current_language') ? pll_current_language('slug') : 'pt');
if (!in_array($blog_lang, ['pt','en','es'], true)) $blog_lang = 'pt';
$paged = max(1, (int) (get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1)));

/* Notícias usa esta mesma listagem, só com a categoria "Notícias" ($GLOBALS['torcisao_listing_mode']).
   No Blog, os posts dessa categoria ficam de fora. */
$is_news = (($GLOBALS['torcisao_listing_mode'] ?? 'blog') === 'noticias');
$news_cat = function_exists('torcisao_noticias_cat_id') ? torcisao_noticias_cat_id() : 0;

/* Textos da página nos três idiomas */
$tb_txt = [
    'pt' => [
        'eyebrow' => $is_news ? 'Notícias Torcisão' : 'Blog Torcisão',
        'h1a' => $is_news ? 'Notícias' : 'Conteúdo técnico',
        'h1b' => $is_news ? 'da Torcisão' : 'sobre aço trefilado',
        'lead' => $is_news ? 'Lançamentos, feiras, certificações e o que está acontecendo na fábrica.' : 'Guias sobre barras, arames e hastes de aterramento: normas, especificação, prazo e compra.',
        'search' => 'Buscar por palavra-chave...', 'search_btn' => 'Buscar', 'search_aria' => 'Buscar no blog',
        'all' => 'Todos', 'cats_aria' => 'Categorias do blog',
        'new' => 'Novo', 'by' => 'por', 'read' => 'min de leitura',
        'latest' => $is_news ? 'Últimas notícias' : 'Artigos mais recentes', 'more' => 'Mais artigos',
        'results' => 'Resultados para', 'none' => $is_news ? 'Nenhuma notícia publicada' : 'Nenhum artigo encontrado',
        'popular' => $is_news ? 'Do blog' : 'Mais lidos',
        'cta_t' => 'Cotação direto da fábrica', 'cta_p' => 'Barras, arames e hastes de aterramento sob especificação.', 'cta_b' => 'Fazer cotação',
        'prev' => '← Anterior', 'next' => 'Próxima →', 'pag_aria' => 'Navegação de páginas do blog',
    ],
    'en' => [
        'eyebrow' => 'Torcisão Blog', 'h1a' => 'Technical content', 'h1b' => 'on cold-drawn steel',
        'lead' => 'Guides on bars, wires and grounding rods: standards, specification, lead time and purchasing.',
        'search' => 'Search by keyword...', 'search_btn' => 'Search', 'search_aria' => 'Search the blog',
        'all' => 'All', 'cats_aria' => 'Blog categories',
        'new' => 'New', 'by' => 'by', 'read' => 'min read',
        'latest' => 'Latest articles', 'more' => 'More articles',
        'results' => 'Results for', 'none' => 'No articles found',
        'popular' => 'Most read',
        'cta_t' => 'Quotes straight from the mill', 'cta_p' => 'Bars, wires and grounding rods made to your specification.', 'cta_b' => 'Request a quote',
        'prev' => '← Previous', 'next' => 'Next →', 'pag_aria' => 'Blog pagination',
    ],
    'es' => [
        'eyebrow' => 'Blog Torcisão', 'h1a' => 'Contenido técnico', 'h1b' => 'sobre acero trefilado',
        'lead' => 'Guías sobre barras, alambres y varillas de puesta a tierra: normas, especificación, plazo y compra.',
        'search' => 'Buscar por palabra clave...', 'search_btn' => 'Buscar', 'search_aria' => 'Buscar en el blog',
        'all' => 'Todos', 'cats_aria' => 'Categorías del blog',
        'new' => 'Nuevo', 'by' => 'por', 'read' => 'min de lectura',
        'latest' => 'Artículos más recientes', 'more' => 'Más artículos',
        'results' => 'Resultados para', 'none' => 'No se encontraron artículos',
        'popular' => 'Más leídos',
        'cta_t' => 'Cotización directa de fábrica', 'cta_p' => 'Barras, alambres y varillas de puesta a tierra según especificación.', 'cta_b' => 'Solicitar cotización',
        'prev' => '← Anterior', 'next' => 'Siguiente →', 'pag_aria' => 'Paginación del blog',
    ],
];
$t = $tb_txt[$blog_lang];

/* Página de categoria (category.php usa este mesmo modelo): título com o nome da categoria,
   descrição dela como subtítulo e o botão da categoria marcado. */
$cat_term = (is_category() && get_queried_object() instanceof WP_Term) ? get_queried_object() : null;
if ($cat_term) {
    $about = ['pt' => 'Artigos sobre', 'en' => 'Articles about', 'es' => 'Artículos sobre'];
    $t['h1a'] = $about[$blog_lang];
    $t['h1b'] = $cat_term->name;
    $cat_desc = trim(wp_strip_all_tags(term_description($cat_term->term_id, 'category')));
    if ($cat_desc !== '') $t['lead'] = $cat_desc;
}

/* Paginação: na 1ª página, 3 artigos no mosaico + 4 na lista (7). Nas seguintes, 8 na lista.
   Na busca não há mosaico: 8 por página. O pre_get_posts do functions.php deixa a consulta
   principal com 6 por página, então /blog/page/N/ continua existindo para todas as páginas daqui. */
$per_first = 7;
$per_page = 8;
$use_bento = ($search_query === '');
$args = ['post_type' => 'post', 'lang' => $blog_lang, 'ignore_sticky_posts' => true];
if ($use_bento) {
    if ($paged <= 1) $args['posts_per_page'] = $per_first;
    else { $args['posts_per_page'] = $per_page; $args['offset'] = $per_first + ($paged - 2) * $per_page; }
} else {
    $args['posts_per_page'] = $per_page;
    $args['paged'] = $paged;
}
if ($cat_term) $args['cat'] = (int) $cat_term->term_id;
if ($is_news) { if ($news_cat) $args['cat'] = $news_cat; else $args['post__in'] = [0]; }
elseif ($news_cat) $args['category__not_in'] = [$news_cat];
if ($search_query !== '') $args['s'] = $search_query;
$blog_query = new WP_Query($args);

if ($use_bento) {
    $found = (int) $blog_query->found_posts;
    $max_pages = $found <= $per_first ? 1 : 1 + (int) ceil(($found - $per_first) / $per_page);
} else {
    $max_pages = (int) $blog_query->max_num_pages;
}

$listing_url = $is_news && function_exists('torcisao_conteudos_url') && torcisao_conteudos_url('noticias') ? torcisao_conteudos_url('noticias') : (function_exists('torcisao_page_url') ? torcisao_page_url('blog', $blog_lang) : home_url('/blog/'));
$quote_url = add_query_arg('cotacao', '1', $blog_lang === 'pt' ? home_url('/') : home_url('/' . $blog_lang . '/'));
$popular_args = ['post_type'=>'post','posts_per_page'=>3,'orderby'=>'comment_count','order'=>'DESC','lang'=>$blog_lang,'ignore_sticky_posts'=>true];
if ($news_cat) $popular_args['category__not_in'] = [$news_cat];   // na página de Notícias, o box mostra os últimos do Blog
if ($is_news) $popular_args['orderby'] = 'date';

/* Prévia local (localhost): sem posts no banco, puxa os do site no ar pela API */
$remote_posts = [];
$remote_categories = [];
$preview_home = (string) home_url('/');
$is_preview = (
    (function_exists('wp_get_environment_type') && wp_get_environment_type() === 'local') ||
    strpos($preview_home, 'localhost') !== false ||
    strpos($preview_home, '127.0.0.1') !== false
);
if ($is_preview && !$is_news && !$blog_query->have_posts()) {
    $remote_args = ['per_page' => $per_first, 'status' => 'publish', '_embed' => 1, 'lang' => $blog_lang];
    if ($search_query !== '') $remote_args['search'] = $search_query;
    $response = wp_remote_get(add_query_arg($remote_args, 'https://torcisao.com.br/wp-json/wp/v2/posts'), ['timeout' => 10]);
    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $decoded = json_decode(wp_remote_retrieve_body($response), true);
        if (is_array($decoded)) $remote_posts = $decoded;
    }
    $cat_response = wp_remote_get(add_query_arg(['per_page' => 100, 'hide_empty' => 'true', 'lang' => $blog_lang], 'https://torcisao.com.br/wp-json/wp/v2/categories'), ['timeout' => 10]);
    if (!is_wp_error($cat_response) && wp_remote_retrieve_response_code($cat_response) === 200) {
        $decoded_cats = json_decode(wp_remote_retrieve_body($cat_response), true);
        if (is_array($decoded_cats)) $remote_categories = $decoded_cats;
    }
}

/* Tempo de leitura aproximado (200 palavras por minuto) */
function tor_blog_read_minutes($text) {
    $words = str_word_count(wp_strip_all_tags((string) $text));
    return max(1, (int) round($words / 200));
}

/* Normaliza um post (local ou da API) num array só, para o HTML ser um só */
function tor_blog_item_local() {
    $cats = get_the_category();
    $tid = get_post_thumbnail_id();
    return [
        'title' => get_the_title(),
        'link' => get_permalink(),
        'date' => get_the_date('d/m/Y'),
        'iso' => get_the_date('c'),
        'author' => get_the_author(),
        'thumb' => get_the_post_thumbnail_url(get_the_ID(), 'large') ?: '',
        'srcset' => $tid ? (string) wp_get_attachment_image_srcset($tid, 'large') : '',
        'cat' => !empty($cats) ? $cats[0]->name : '',
        'excerpt' => get_the_excerpt(),
        'minutes' => tor_blog_read_minutes(get_post_field('post_content', get_the_ID())),
        'external' => false,
    ];
}
function tor_blog_item_remote($post) {
    $cat = '';
    foreach (($post['_embedded']['wp:term'] ?? []) as $terms) {
        if (!empty($terms[0]['taxonomy']) && $terms[0]['taxonomy'] === 'category') { $cat = $terms[0]['name'] ?? ''; break; }
    }
    return [
        'title' => wp_strip_all_tags($post['title']['rendered'] ?? ''),
        'link' => $post['link'] ?? '#',
        'date' => !empty($post['date']) ? date_i18n('d/m/Y', strtotime($post['date'])) : '',
        'iso' => $post['date'] ?? '',
        'author' => $post['_embedded']['author'][0]['name'] ?? 'Torcisão',
        'thumb' => $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '',
        'srcset' => '',
        'cat' => $cat,
        'excerpt' => wp_strip_all_tags($post['excerpt']['rendered'] ?? ''),
        'minutes' => tor_blog_read_minutes($post['content']['rendered'] ?? ''),
        'external' => true,
    ];
}

$items = [];
if ($blog_query->have_posts()) {
    while ($blog_query->have_posts()) { $blog_query->the_post(); $items[] = tor_blog_item_local(); }
    wp_reset_postdata();
} elseif ($remote_posts) {
    foreach ($remote_posts as $remote) $items[] = tor_blog_item_remote($remote);
}

$bento = ($use_bento && $paged <= 1) ? array_slice($items, 0, 3) : [];
$list = ($use_bento && $paged <= 1) ? array_slice($items, 3) : $items;
$fallback = get_template_directory_uri() . '/assets/barra2.webp';

/* Categorias (botões abaixo do título) */
$chips = [];
if (!$is_news) {
    if ($is_preview && $remote_categories) {
        foreach ($remote_categories as $c) if (!empty($c['count'])) $chips[] = ['name' => $c['name'] ?? '', 'count' => (int) $c['count'], 'url' => $c['link'] ?? '#'];
    } else {
        $cats = get_categories(['orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true, 'lang' => $blog_lang, 'exclude' => $news_cat ? [$news_cat] : []]);
        foreach ($cats as $c) $chips[] = ['name' => $c->name, 'count' => (int) $c->count, 'url' => get_category_link($c->term_id), 'on' => $cat_term && (int) $cat_term->term_id === (int) $c->term_id];
    }
}

/* Atributos do link (posts da API abrem em nova aba) */
function tor_blog_link_attrs($it) {
    return 'href="' . esc_url($it['link']) . '"' . ($it['external'] ? ' target="_blank" rel="noopener"' : '');
}
function tor_blog_img($it, $fallback, $sizes, $eager = false) {
    $out = '<img src="' . esc_url($it['thumb'] ?: $fallback) . '"';
    if ($it['srcset']) $out .= ' srcset="' . esc_attr($it['srcset']) . '" sizes="' . esc_attr($sizes) . '"';
    $out .= ' alt="' . esc_attr($it['title']) . '" width="1024" height="576" decoding="async"';
    $out .= $eager ? ' fetchpriority="high"' : ' loading="lazy"';
    return $out . '>';
}
?>
<style>
.tor-blog-page{--tb-o:var(--th-orange,#ef7b30);--tb-od:var(--th-orange-dark,#c9611e);--tb-ink:#17191c;--tb-mut:#5d6267;--tb-card:#fff;--tb-bd:rgba(23,25,28,.09);--tb-soft:#fff1e8;--tb-line:rgba(23,25,28,.06);--tb-paint:radial-gradient(900px 620px at 78% 280px,rgba(239,123,48,.22),rgba(239,123,48,0) 70%),linear-gradient(120deg,#f4f2ef,#ece8e3 60%,#f2f0ee);position:relative;background:var(--tb-paint);color:var(--tb-ink);min-height:70vh;font-family:Montserrat,sans-serif}
html[data-bs-theme="dark"] .tor-blog-page{--tb-ink:#f7f7f7;--tb-mut:#b8bcc0;--tb-card:#1c1d1f;--tb-bd:rgba(255,255,255,.1);--tb-soft:#3a2414;--tb-line:rgba(255,255,255,.035);--tb-paint:radial-gradient(900px 620px at 78% 280px,rgba(239,123,48,.30),rgba(239,123,48,0) 70%),linear-gradient(120deg,#0f1011,#1c1d1f 60%,#141516);background:var(--tb-paint)}
.tor-blog-page a{text-decoration:none;color:inherit}
/* Igual à home: o fundo (gradiente + quadriculado) sobe por trás do cabeçalho fixo, que fica transparente
   enquanto a página está no topo. Ao rolar, o cabeçalho volta ao fundo normal. */
body .tor-blog-page{margin-top:-180px;padding-top:180px}
@media(max-width:991.98px){body .tor-blog-page{margin-top:-124px;padding-top:124px}}
html.tor-blog-at-top body .tor-header:not(.is-compact),html.tor-blog-at-top[data-bs-theme="dark"] body .tor-header:not(.is-compact){background:transparent!important;border-bottom-color:transparent!important;box-shadow:none!important;-webkit-backdrop-filter:none!important;backdrop-filter:none!important}
body .tor-header{transition:height .32s cubic-bezier(.22,.61,.36,1),background-color .3s ease,border-color .3s ease,box-shadow .3s ease!important}
.tor-blog-container{position:relative;width:min(1560px,calc(100% - 2 * clamp(28px,4vw,72px)));margin:0 auto}
.tor-blog-hero,.tor-blog-content{position:relative;z-index:1}.tor-blog-hero{padding:48px 0 0}
.tor-blog-grid-bg{position:absolute;inset:0;pointer-events:none;background-image:linear-gradient(var(--tb-line) 1px,transparent 1px),linear-gradient(90deg,var(--tb-line) 1px,transparent 1px);background-size:64px 64px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 55%);mask-image:linear-gradient(90deg,transparent,#000 55%)}
/* Topo: título na largura toda; embaixo, textos à esquerda e a busca centralizada na coluna da direita */
.tor-blog-top{display:grid;grid-template-columns:minmax(0,1fr) minmax(340px,500px);column-gap:clamp(28px,4vw,64px);align-items:center}
.tor-blog-head{grid-column:1/-1}
.tor-blog-eb{display:flex;gap:12px;align-items:center;color:var(--tb-o);font-weight:700;font-size:13px;letter-spacing:.08em;text-transform:uppercase}
.tor-blog-eb:before{content:"";width:28px;height:2px;background:var(--tb-o)}
.tor-blog-hero h1{margin:14px 0 0;font-size:clamp(2.2rem,3.6vw,3.4rem);line-height:1.02;font-weight:800;letter-spacing:-.04em;color:var(--tb-ink)}
/* Desktop: título numa linha só (a parte laranja segue na mesma linha). Tablet e celular: quebra em duas. */
.tor-blog-hero h1 span{color:var(--tb-o)}
@media(max-width:991.98px){.tor-blog-hero h1 span{display:block}}
.tor-blog-lead{margin:14px 0 0;color:var(--tb-mut);font-size:1.02rem;line-height:1.6}
.tor-blog-intro{margin:12px 0 0;color:var(--tb-mut);font-size:.95rem;line-height:1.6}
.tor-blog-search{justify-self:center;width:100%;display:flex;background:var(--tb-card);border:1px solid var(--tb-bd);border-radius:999px;padding:7px;box-shadow:0 14px 35px rgba(24,25,27,.08)}
.tor-blog-search input{flex:1;min-width:0;border:0;background:transparent;padding:0 22px;font:500 1.05rem/1.2 Montserrat,sans-serif;outline:0;color:var(--tb-ink)}
.tor-blog-btn,.tor-blog-search button{display:inline-flex;align-items:center;gap:8px;border:0;border-radius:999px;background:var(--tb-o);color:#fff!important;font:700 14px/1 Montserrat,sans-serif;padding:14px 22px;min-height:44px;cursor:pointer;transition:background .2s ease,transform .2s ease}
.tor-blog-btn:hover,.tor-blog-search button:hover{background:var(--tb-od)}
.tor-blog-search button{min-height:56px;padding:0 30px;font-size:15px}
.tor-blog-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:24px}
.tor-blog-chip{display:inline-flex;align-items:center;gap:6px;min-height:38px;padding:8px 15px;border-radius:999px;border:1px solid var(--tb-bd);background:var(--tb-card);font-size:13px;font-weight:700;transition:border-color .2s ease,color .2s ease}
.tor-blog-chip:hover{border-color:var(--tb-o);color:var(--tb-o)}
.tor-blog-chip i{font-style:normal;color:var(--tb-mut);font-weight:600}
.tor-blog-chip.is-on{background:var(--tb-o);border-color:var(--tb-o);color:#fff}.tor-blog-chip.is-on:hover{color:#fff}
.tor-blog-badge{display:inline-flex;align-self:flex-start;border-radius:999px;background:var(--tb-soft);color:var(--tb-o);font-size:.72rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;padding:6px 11px}
.tor-blog-meta{font-size:.82rem;color:var(--tb-mut);margin:0}
.tor-blog-summary{color:var(--tb-mut);line-height:1.6;font-size:.92rem;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.tor-blog-card{display:flex;flex-direction:column;background:var(--tb-card);border:1px solid var(--tb-bd);border-radius:24px;overflow:hidden;box-shadow:0 16px 38px rgba(24,25,27,.06);transition:transform .2s ease,box-shadow .2s ease}
.tor-blog-card:hover{transform:translateY(-3px);box-shadow:0 22px 50px rgba(24,25,27,.11)}
.tor-blog-card img{display:block;width:100%;object-fit:cover}
.tor-blog-card h3{margin:10px 0 6px;font-size:1.1rem;line-height:1.28;font-weight:800;color:var(--tb-ink)}
.tor-blog-card:hover h3{color:var(--tb-o)}
.tor-blog-card-body{display:flex;flex-direction:column;gap:6px;padding:20px 22px 24px}
/* mosaico */
.tor-blog-bento{display:grid;grid-template-columns:1.5fr 1fr;grid-template-rows:1fr 1fr;gap:18px;margin-top:34px}
.tor-blog-card--featured{grid-row:span 2;position:relative;min-height:clamp(460px,30vw,520px);border-radius:28px;border:0;color:#fff}
.tor-blog-card--featured img{position:absolute;inset:0;height:100%}
.tor-blog-card--featured:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,10,12,0) 28%,rgba(10,10,12,.88))}
.tor-blog-card--featured .tor-blog-card-body{position:absolute;left:0;right:0;bottom:0;z-index:1;padding:30px}
.tor-blog-card--featured h3,.tor-blog-card--featured h2{margin:10px 0 8px;font-size:clamp(1.4rem,2.4vw,2rem);line-height:1.12;letter-spacing:-.02em;font-weight:800;color:#fff}
.tor-blog-card--featured:hover h2{color:#fff}
.tor-blog-card--featured .tor-blog-meta,.tor-blog-card--featured .tor-blog-summary{color:#dfe2e5}
.tor-blog-card--featured .tor-blog-badge{background:var(--tb-o);color:#fff}
.tor-blog-card--side{display:grid;grid-template-columns:clamp(150px,12vw,200px) minmax(0,1fr)}
.tor-blog-card--side img{height:100%;min-height:150px}
.tor-blog-card--side .tor-blog-card-body{justify-content:center;padding:18px 20px}
.tor-blog-card--side h3{font-size:1rem}
/* corpo */
.tor-blog-content{padding:56px 0 74px}
.tor-blog-layout{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:36px;align-items:start}
.tor-blog-main>h2{margin:0 0 22px;font-size:clamp(1.5rem,2.6vw,2rem);font-weight:800;letter-spacing:-.03em;color:var(--tb-ink)}
.tor-blog-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.tor-blog-list .tor-blog-card img{height:clamp(190px,14vw,250px)}
.tor-blog-empty{color:var(--tb-mut)}
.tor-blog-sidebar{display:grid;gap:18px;position:sticky;top:104px}
.tor-blog-sidebox{background:var(--tb-card);border:1px solid var(--tb-bd);border-radius:24px;padding:22px}
.tor-blog-sidebox h4{margin:0 0 10px;font-size:1.05rem;font-weight:800;color:var(--tb-ink)}
.tor-blog-sidebox ol{list-style:none;margin:0;padding:0;counter-reset:tbn}
.tor-blog-sidebox li{counter-increment:tbn;display:grid;grid-template-columns:34px 1fr;gap:6px;padding:12px 0;font-size:.9rem;font-weight:600;line-height:1.38}
.tor-blog-sidebox li+li{border-top:1px solid var(--tb-bd)}
.tor-blog-sidebox li:before{content:counter(tbn);font-size:1.4rem;font-weight:800;color:var(--tb-o);line-height:1}
.tor-blog-sidebox li a:hover{color:var(--tb-o)}
.tor-blog-cta{position:relative;overflow:hidden;background:#17191c;color:#fff;border-radius:24px;padding:24px}
.tor-blog-cta:before{content:"";position:absolute;right:-60px;top:-60px;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,rgba(239,123,48,.55),rgba(239,123,48,0) 68%);pointer-events:none}
.tor-blog-cta h4{position:relative;margin:0 0 6px;font-size:1.15rem;font-weight:800;color:#fff}
.tor-blog-cta p{position:relative;margin:0 0 16px;color:#c9cdd1;font-size:.9rem;line-height:1.5}
.tor-blog-cta .tor-blog-btn{position:relative}
.tor-blog-pagination ul{list-style:none;padding:0;margin:40px 0 0;display:flex;gap:8px;flex-wrap:wrap;justify-content:center}
.tor-blog-pagination a,.tor-blog-pagination span{display:grid;place-items:center;min-width:44px;height:44px;border-radius:999px;border:1px solid var(--tb-bd);background:var(--tb-card);font-weight:700;padding:0 14px}
.tor-blog-pagination a:hover{border-color:var(--tb-o);color:var(--tb-o)}
.tor-blog-pagination .current{background:var(--tb-o);color:#fff;border-color:var(--tb-o)}
@media(max-width:991.98px){.tor-blog-top{grid-template-columns:1fr}.tor-blog-search{margin-top:24px;max-width:560px;justify-self:start}.tor-blog-bento{grid-template-columns:1fr;grid-template-rows:auto}.tor-blog-card--featured{grid-row:auto;min-height:360px}.tor-blog-layout{grid-template-columns:1fr}.tor-blog-sidebar{position:static;grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:620px){.tor-blog-container{width:calc(100% - 28px)}.tor-blog-hero{padding:34px 0 0}.tor-blog-search button{min-height:50px;padding:0 22px}.tor-blog-list{grid-template-columns:1fr}.tor-blog-card--side{grid-template-columns:110px minmax(0,1fr)}.tor-blog-card--side img{min-height:120px}.tor-blog-card--featured{min-height:320px}.tor-blog-card--featured .tor-blog-card-body{padding:22px}.tor-blog-sidebar{grid-template-columns:1fr}.tor-blog-content{padding:40px 0 56px}}
@media(prefers-reduced-motion:reduce){.tor-blog-card,.tor-blog-btn{transition:none}.tor-blog-card:hover{transform:none}}
</style>
<main class="tor-blog-page"><div class="tor-blog-grid-bg" aria-hidden="true"></div>
<section class="tor-blog-hero"><div class="tor-blog-container">
 <div class="tor-blog-top">
  <div class="tor-blog-head">
   <div class="tor-blog-eb"><?php echo esc_html($t['eyebrow']); ?></div>
   <h1><?php echo esc_html($t['h1a']); ?> <span><?php echo esc_html($t['h1b']); ?></span></h1>
  </div>
  <div class="tor-blog-text">
   <p class="tor-blog-lead"><?php echo esc_html($t['lead']); ?></p>
   <?php if (!$is_news && !$cat_term && $blog_lang === 'pt' && $search_query === '' && $paged <= 1) : ?><p class="tor-blog-intro">Aqui você encontra conteúdos técnicos sobre barras trefiladas, arames trefilados e hastes de aterramento. Além disso, publicamos guias sobre normas, especificação e compra de aço para a indústria. Assim, compradores e engenheiros comparam as opções antes de pedir uma cotação. Por isso, cada artigo traz critérios práticos, como aço, bitola, tolerância e prazo.</p><?php endif; ?>
  </div>
  <form class="tor-blog-search" role="search" method="get" action="<?php echo esc_url($listing_url); ?>"><input type="text" name="s" placeholder="<?php echo esc_attr($t['search']); ?>" aria-label="<?php echo esc_attr($t['search_aria']); ?>" value="<?php echo esc_attr($search_query); ?>"><button type="submit"><?php echo esc_html($t['search_btn']); ?></button></form>
 </div>
 <?php if ($chips) : ?><nav class="tor-blog-chips" aria-label="<?php echo esc_attr($t['cats_aria']); ?>"><a class="tor-blog-chip<?php echo ($search_query === '' && !$cat_term) ? ' is-on' : ''; ?>" href="<?php echo esc_url($listing_url); ?>"><?php echo esc_html($t['all']); ?></a><?php foreach ($chips as $c) : ?><a class="tor-blog-chip<?php echo !empty($c['on']) ? ' is-on' : ''; ?>" href="<?php echo esc_url($c['url']); ?>"<?php echo !empty($c['on']) ? ' aria-current="page"' : ''; ?><?php echo $is_preview ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html($c['name']); ?><i><?php echo (int) $c['count']; ?></i></a><?php endforeach; ?></nav><?php endif; ?>
 <?php if ($bento) : $f = $bento[0]; ?>
 <div class="tor-blog-bento">
  <a class="tor-blog-card tor-blog-card--featured" <?php echo tor_blog_link_attrs($f); ?>><?php echo tor_blog_img($f, $fallback, '(max-width: 991px) 92vw, 700px', true); ?><div class="tor-blog-card-body"><?php if ($f['cat']) : ?><span class="tor-blog-badge"><?php echo esc_html($t['new'] . ' · ' . $f['cat']); ?></span><?php endif; ?><h2><?php echo esc_html($f['title']); ?></h2><p class="tor-blog-summary"><?php echo esc_html(wp_trim_words($f['excerpt'], 30)); ?></p><p class="tor-blog-meta"><time datetime="<?php echo esc_attr($f['iso']); ?>"><?php echo esc_html($f['date']); ?></time> · <?php echo esc_html($t['by'] . ' ' . $f['author']); ?> · <?php echo (int) $f['minutes'] . ' ' . esc_html($t['read']); ?></p></div></a>
  <?php foreach (array_slice($bento, 1) as $it) : ?><a class="tor-blog-card tor-blog-card--side" <?php echo tor_blog_link_attrs($it); ?>><?php echo tor_blog_img($it, $fallback, '(max-width: 620px) 110px, 150px'); ?><div class="tor-blog-card-body"><?php if ($it['cat']) : ?><span class="tor-blog-badge"><?php echo esc_html($it['cat']); ?></span><?php endif; ?><h3><?php echo esc_html($it['title']); ?></h3><p class="tor-blog-meta"><time datetime="<?php echo esc_attr($it['iso']); ?>"><?php echo esc_html($it['date']); ?></time> · <?php echo (int) $it['minutes'] . ' ' . esc_html($t['read']); ?></p></div></a><?php endforeach; ?>
 </div>
 <?php endif; ?>
</div></section>
<section class="tor-blog-content"><div class="tor-blog-container"><div class="tor-blog-layout">
 <div class="tor-blog-main">
  <?php if ($list || !$bento || $search_query !== '') : ?><h2><?php echo $search_query !== '' ? esc_html($t['results']) . ': “' . esc_html($search_query) . '”' : esc_html($bento ? $t['more'] : $t['latest']); ?></h2><?php endif; ?>
  <?php if ($list) : ?>
  <div class="tor-blog-list"><?php foreach ($list as $it) : ?><a class="tor-blog-card" <?php echo tor_blog_link_attrs($it); ?>><?php echo tor_blog_img($it, $fallback, '(max-width: 620px) 92vw, 400px'); ?><div class="tor-blog-card-body"><?php if ($it['cat']) : ?><span class="tor-blog-badge"><?php echo esc_html($it['cat']); ?></span><?php endif; ?><h3><?php echo esc_html($it['title']); ?></h3><p class="tor-blog-summary"><?php echo esc_html(wp_trim_words($it['excerpt'], 22)); ?></p><p class="tor-blog-meta"><time datetime="<?php echo esc_attr($it['iso']); ?>"><?php echo esc_html($it['date']); ?></time> · <?php echo (int) $it['minutes'] . ' ' . esc_html($t['read']); ?></p></div></a><?php endforeach; ?></div>
  <?php elseif (!$bento) : ?><p class="tor-blog-empty"><?php echo esc_html($t['none']); ?><?php echo $search_query !== '' ? ': “' . esc_html($search_query) . '”' : ''; ?>.</p><?php endif; ?>
  <?php if ($max_pages > 1 && !$remote_posts) : ?><nav class="tor-blog-pagination" aria-label="<?php echo esc_attr($t['pag_aria']); ?>"><?php echo paginate_links(['total' => $max_pages, 'current' => $paged, 'prev_text' => $t['prev'], 'next_text' => $t['next'], 'type' => 'list']); ?></nav><?php endif; ?>
 </div>
 <aside class="tor-blog-sidebar">
  <div class="tor-blog-sidebox"><h4><?php echo esc_html($t['popular']); ?></h4><ol><?php
   $popular = new WP_Query($popular_args);
   if ($popular->have_posts()) { while ($popular->have_posts()) : $popular->the_post(); ?><li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li><?php endwhile; wp_reset_postdata(); }
   elseif ($remote_posts) { foreach (array_slice($remote_posts, 0, 3) as $remote) { $m = tor_blog_item_remote($remote); echo '<li><a href="' . esc_url($m['link']) . '" target="_blank" rel="noopener">' . esc_html($m['title']) . '</a></li>'; } }
  ?></ol></div>
  <div class="tor-blog-cta"><h4><?php echo esc_html($t['cta_t']); ?></h4><p><?php echo esc_html($t['cta_p']); ?></p><a class="tor-blog-btn" href="<?php echo esc_url($quote_url); ?>" data-origin="blog_lateral_cotacao"><?php echo esc_html($t['cta_b']); ?> →</a></div>
 </aside>
</div></div></section>
</main>
<script>
(function(){
  var h=document.documentElement,t=0;
  function top(){t=0;h.classList.toggle('tor-blog-at-top',(window.scrollY||window.pageYOffset)<8);}
  top();window.addEventListener('scroll',function(){if(!t)t=requestAnimationFrame(top);},{passive:true});
})();
</script>
<?php get_footer(); ?>
