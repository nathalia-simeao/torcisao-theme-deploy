<?php
/**
 * Notícias da indústria do aço · 2026-12
 *
 * A página /noticias/ mostra notícias do setor do aço, atualizadas sozinhas uma vez por dia.
 * O WP-Cron lê os feeds RSS abaixo (Google Notícias, que junta matérias de vários jornais),
 * guarda as mais recentes numa opção do WordPress e a página só lê essa opção (rápida).
 *
 * Só guardamos título, fonte, data e link: a matéria completa abre no site original
 * (nada de copiar o texto, por direitos autorais).
 *
 * Para mudar os assuntos, edite torcisao_aco_news_feeds(). Para forçar uma atualização,
 * acesse o painel com ?torcisao_noticias_refresh=1 (só administradores).
 */
if (!defined('ABSPATH')) exit;

const TORCISAO_ACO_NEWS_OPTION = 'torcisao_aco_news';
const TORCISAO_ACO_NEWS_HOOK = 'torcisao_aco_news_refresh';
const TORCISAO_ACO_NEWS_MAX = 30;

function torcisao_aco_news_feeds() {
    $gn = function ($q) {
        return 'https://news.google.com/rss/search?' . http_build_query(['q' => $q, 'hl' => 'pt-BR', 'gl' => 'BR', 'ceid' => 'BR:pt-419']);
    };
    // Bing Notícias: reserva, caso o Google recuse a conexão do servidor
    $bing = function ($q) {
        return 'https://www.bing.com/news/search?' . http_build_query(['q' => $q, 'format' => 'rss', 'setlang' => 'pt-BR', 'cc' => 'BR', 'mkt' => 'pt-BR']);
    };
    return apply_filters('torcisao_aco_news_feeds', [
        $gn('siderurgia OR siderúrgica OR siderúrgicas when:7d'),
        $gn('"Aço Brasil" OR "mercado de aço" OR "preço do aço" OR "importação de aço" OR "tarifa do aço" when:7d'),
        $gn('trefilaria OR "aço trefilado" OR "arame de aço" OR vergalhão OR "fio-máquina" when:30d'),
        $bing('siderurgia'),
        $bing('"indústria do aço"'),
    ]);
}

/** Palavras que indicam que a matéria é mesmo do setor (filtra resultados soltos do Google). */
function torcisao_aco_news_is_relevant($title) {
    return (bool) preg_match('/(?<!\p{L})a[çc]os?(?!\p{L})|sider[úu]rg|trefil|vergalh|arame|fio-m[áa]quina|min[ée]rio|metal[úu]rg|usiminas|gerdau|arcelor|\bcsn\b|ternium|aperam|sinobras|simec/iu', $title);
}

/** Lê os feeds e grava as notícias. Retorna quantas foram salvas (ou 0 se falhar e manter as antigas). */
function torcisao_aco_news_refresh() {
    if (!function_exists('fetch_feed')) require_once ABSPATH . WPINC . '/feed.php';
    $short_cache = function () { return HOUR_IN_SECONDS; };
    add_filter('wp_feed_cache_transient_lifetime', $short_cache);
    $short_timeout = function ($feed) { $feed->set_timeout(6); };
    add_action('wp_feed_options', $short_timeout);

    $items = [];
    $seen = [];
    $log = [];
    foreach (torcisao_aco_news_feeds() as $url) {
        $label = (string) wp_parse_url($url, PHP_URL_HOST);
        $feed = fetch_feed($url);
        if (is_wp_error($feed)) { $log[] = $label . ': ' . $feed->get_error_message(); continue; }
        $count = 0;
        foreach ($feed->get_items(0, 40) as $item) {
            $title = html_entity_decode(wp_strip_all_tags((string) $item->get_title()), ENT_QUOTES, 'UTF-8');
            $link = html_entity_decode((string) $item->get_permalink(), ENT_QUOTES, 'UTF-8');
            if ($title === '' || !$link) continue;

            $source = '';
            $tag = $item->get_item_tags('', 'source');
            if (!empty($tag[0]['data'])) $source = trim(wp_strip_all_tags($tag[0]['data']));
            // Bing: o link é um redirecionamento com a matéria original no parâmetro "url"
            if (stripos($link, 'bing.com/news/apiclick') !== false) {
                parse_str((string) wp_parse_url($link, PHP_URL_QUERY), $qs);
                if (!empty($qs['url'])) $link = $qs['url'];
            }
            if ($source === '') {
                $host = preg_replace('/^www\./', '', (string) wp_parse_url($link, PHP_URL_HOST));
                if ($host && stripos($host, 'google.') === false && stripos($host, 'bing.') === false) $source = $host;
            }
            // Google Notícias põe a fonte no fim do título: "Título - Fonte"
            if ($source !== '' && preg_match('/\s+[-–]\s+' . preg_quote($source, '/') . '$/u', $title)) {
                $title = trim(preg_replace('/\s+[-–]\s+' . preg_quote($source, '/') . '$/u', '', $title));
            }
            if (!torcisao_aco_news_is_relevant($title)) continue;

            $key = sanitize_title(mb_substr($title, 0, 90));
            if (isset($seen[$key])) continue;
            $seen[$key] = true;

            $count++;
            $items[] = [
                'title' => $title,
                'link' => esc_url_raw($link),
                'source' => $source,
                'date' => (int) $item->get_date('U'),
            ];
        }
        $log[] = $label . ': ' . $count . ' notícias';
    }
    remove_filter('wp_feed_cache_transient_lifetime', $short_cache);
    remove_action('wp_feed_options', $short_timeout);
    update_option(TORCISAO_ACO_NEWS_OPTION . '_log', ['time' => time(), 'lines' => $log], false);

    if (!$items) return 0;   // mantém a lista anterior em vez de esvaziar a página
    usort($items, function ($a, $b) { return $b['date'] <=> $a['date']; });
    $items = array_slice($items, 0, TORCISAO_ACO_NEWS_MAX);
    update_option(TORCISAO_ACO_NEWS_OPTION, ['updated' => time(), 'items' => $items], false);
    torcisao_aco_news_clear_page_cache();
    return count($items);
}
add_action(TORCISAO_ACO_NEWS_HOOK, 'torcisao_aco_news_refresh');

/** Notícias salvas: ['updated' => timestamp, 'items' => [...]] */
function torcisao_aco_news_get() {
    $data = get_option(TORCISAO_ACO_NEWS_OPTION);
    return is_array($data) && !empty($data['items']) ? $data : ['updated' => 0, 'items' => []];
}

/* Agenda a atualização diária (06:00 de Brasília) */
add_action('init', function () {
    if (wp_next_scheduled(TORCISAO_ACO_NEWS_HOOK)) return;
    $tz = new DateTimeZone('America/Sao_Paulo');
    $next = new DateTime('today 06:00', $tz);
    if ($next->getTimestamp() <= time()) $next->modify('+1 day');
    wp_schedule_event($next->getTimestamp(), 'daily', TORCISAO_ACO_NEWS_HOOK);
});

/**
 * Atualiza na hora quando a lista está vazia ou velha (mais de 30 h), sem depender do WP-Cron,
 * que em hospedagem compartilhada pode estar desligado. Uma tentativa a cada 15 min no máximo.
 */
function torcisao_aco_news_maybe_refresh_now() {
    $data = torcisao_aco_news_get();
    if ($data['updated'] > time() - 30 * HOUR_IN_SECONDS) return false;
    if (get_transient('torcisao_aco_news_lock')) return false;
    set_transient('torcisao_aco_news_lock', 1, 15 * MINUTE_IN_SECONDS);
    return torcisao_aco_news_refresh() > 0;
}

/* Limpa o cache do WP Fastest Cache da página /noticias/ depois de atualizar */
function torcisao_aco_news_clear_page_cache() {
    $id = function_exists('torcisao_conteudos_page_id') ? torcisao_conteudos_page_id('noticias') : 0;
    if ($id && function_exists('wpfc_clear_post_cache_by_id')) wpfc_clear_post_cache_by_id($id);
    if ($id && function_exists('clean_post_cache')) clean_post_cache($id);
}

add_action('admin_init', function () {
    if (!current_user_can('manage_options') || wp_doing_ajax()) return;
    if (isset($_GET['torcisao_noticias_refresh'])) { delete_transient('torcisao_aco_news_lock'); torcisao_aco_news_refresh(); return; }
    torcisao_aco_news_maybe_refresh_now();
});
add_action(TORCISAO_ACO_NEWS_HOOK . '_now', 'torcisao_aco_news_refresh');

/* SEO da página /noticias/ (já criada antes com o texto de "novidades da fábrica"): atualiza uma vez */
add_action('admin_init', function () {
    if (!current_user_can('edit_pages') || get_option('torcisao_aco_news_seo') === '1') return;
    $id = function_exists('torcisao_conteudos_page_id') ? torcisao_conteudos_page_id('noticias') : 0;
    if (!$id) return;
    update_post_meta($id, '_yoast_wpseo_title', 'Notícias do Aço | Siderurgia e mercado de aço | Torcisão Trefilados');
    update_post_meta($id, '_yoast_wpseo_metadesc', 'Notícias da siderurgia e da indústria do aço no Brasil, atualizadas todos os dias pela Torcisão Trefilados.');
    update_option('torcisao_aco_news_seo', '1', false);
});
