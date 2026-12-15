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

/**
 * Fontes. As do Bing Notícias vêm primeiro porque o link já leva direto à matéria original.
 * O Google Notícias só entra se o Bing trouxer poucas notícias: o link dele passa por um
 * redirecionamento do Google, que é lento.
 */
function torcisao_aco_news_feeds() {
    $bing = function ($q) {
        return 'https://www.bing.com/news/search?' . http_build_query(['q' => $q, 'format' => 'rss', 'setlang' => 'pt-BR', 'cc' => 'BR', 'mkt' => 'pt-BR']);
    };
    $gn = function ($q) {
        return 'https://news.google.com/rss/search?' . http_build_query(['q' => $q, 'hl' => 'pt-BR', 'gl' => 'BR', 'ceid' => 'BR:pt-419']);
    };
    return apply_filters('torcisao_aco_news_feeds', [
        // Economia e mercado do setor: preços, produção, demanda, investimentos, comércio exterior
        'direct' => [
            $bing('"produção de aço" Brasil'),
            $bing('"preço do aço"'),
            $bing('"mercado de aço"'),
            $bing('"Aço Brasil" produção OR vendas OR consumo'),
            $bing('siderurgia investimento OR expansão OR demanda'),
            $bing('aço importação OR exportação OR tarifa OR antidumping'),
            $bing('vergalhão OR "fio-máquina" OR trefilado preço OR demanda'),
        ],
        'fallback' => [
            $gn('"produção de aço" OR "preço do aço" OR "mercado de aço" when:7d'),
            $gn('siderurgia investimento OR demanda OR exportação OR tarifa when:7d'),
        ],
    ]);
}

/** Fonte da notícia no feed (Google: <source>; Bing: <News:Source>, com namespace variável). */
function torcisao_aco_news_item_source($item) {
    $tag = $item->get_item_tags('', 'source');
    if (!empty($tag[0]['data'])) return trim(wp_strip_all_tags($tag[0]['data']));
    foreach ((array) ($item->data['child'] ?? []) as $tags) {
        if (!empty($tags['Source'][0]['data'])) return trim(wp_strip_all_tags($tags['Source'][0]['data']));
    }
    return '';
}

/**
 * Notícias que não ajudam numa negociação: processos, dívidas, crises de empresa, acidentes,
 * crimes, demissões e papo de Bolsa. Ficam de fora mesmo que sejam do setor.
 */
function torcisao_aco_news_is_negative($title) {
    return (bool) preg_match('/process(o|a|ad)|justi[çc]a|judicial|tribunal|\\bstf\\b|\\bstj\\b|minist[ée]rio p[úu]blico|\\bmpf?\\b|den[úu]ncia|investiga|pol[íi]cia|(?<!\p{L})pres[oa]s?(?!\p{L})|pris[ãa]o|furto|roubo|crime|criminos|fraude|golpe|corrup|propina|esc[âa]ndalo|multa|autua|condena|indeniza|trabalho escravo|an[áa]log[oa] [àa] escravid|ditadura|viola[çc]|direitos humanos|acidente|explos|inc[êe]ndio|(?<!\p{L})mort[eoa]s?(?!\p{L})|(?<!\p{L})morr[eia]|(?<!\p{L})ferid|v[íi]tima|trag[ée]dia|vazamento|polui|desastre|d[íi]vida|endivid|credor|recupera[çc][ãa]o judicial|fal[êe]ncia|calote|inadimpl|reestrutura|preju[íi]zo|demiss|demit|demite|layoff|lay-off|cortes? de (vagas|empregos|funcion)|greve|paralisa|fechamento|fecha (f[áa]brica|unidade|usina)|desativ|crise|rombo|despenc|derrocada|colapso|(?<!\p{L})risco|alerta|amea[çc]a|\\ba[çc][õo]es\\b|(?<!\p{L})bolsa(?!\p{L})|ibovespa|dividend|\\b[a-z]{4}3\\b|\\b[a-z]{4}4\\b|\\b[a-z]{4}5\\b|vale a pena investir|recomenda[çc][ãa]o de compra|pre[çc]o-alvo|(?<!\p{L})vagas?(?!\p{L})|emprego|contrata[çcrn]|contratando|admiss[õo]es|mutir[ãa]o|feir[ãa]o|sele[çc][ãa]o|curr[íi]culo|trainee|est[áa]gi[áa]ri|programa de est[áa]gio|jovem aprendiz|oportunidades? de (trabalho|emprego|carreira)|inscri[çc][õo]es abertas|recruta/iu', $title);
}

/** Palavras que indicam que a matéria é mesmo do setor (filtra resultados soltos do Google). */
function torcisao_aco_news_is_relevant($title) {
    if (torcisao_aco_news_is_negative($title)) return false;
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
    $groups = torcisao_aco_news_feeds();
    $urls = isset($groups['direct']) ? (array) $groups['direct'] : (array) $groups;
    $fallback = isset($groups['fallback']) ? (array) $groups['fallback'] : [];
    $read = function ($url) use (&$items, &$seen, &$log) {
        $label = (string) wp_parse_url($url, PHP_URL_HOST);
        $feed = fetch_feed($url);
        if (is_wp_error($feed)) { $log[] = $label . ': ' . $feed->get_error_message(); return; }
        $count = 0;
        foreach ($feed->get_items(0, 40) as $item) {
            $title = html_entity_decode(wp_strip_all_tags((string) $item->get_title()), ENT_QUOTES, 'UTF-8');
            $link = html_entity_decode((string) $item->get_permalink(), ENT_QUOTES, 'UTF-8');
            if ($title === '' || !$link) continue;

            $source = torcisao_aco_news_item_source($item);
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
    };
    foreach ($urls as $url) $read($url);
    // Bing trouxe pouco: completa com o Google Notícias (link mais lento, mas melhor que página vazia)
    if (count($items) < 12) foreach ($fallback as $url) $read($url);
    remove_filter('wp_feed_cache_transient_lifetime', $short_cache);
    remove_action('wp_feed_options', $short_timeout);
    update_option(TORCISAO_ACO_NEWS_OPTION . '_log', ['time' => time(), 'lines' => $log], false);

    if (!$items) return 0;   // mantém a lista anterior em vez de esvaziar a página
    usort($items, function ($a, $b) { return $b['date'] <=> $a['date']; });
    $items = array_slice($items, 0, TORCISAO_ACO_NEWS_MAX);
    update_option(TORCISAO_ACO_NEWS_OPTION, ['updated' => time(), 'items' => $items], false);
    update_option('torcisao_aco_news_format', '4', false);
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
    // Lista salva por uma versão anterior das regras (links lentos ou sem o filtro de notícias negativas): refaz já
    $old_format = get_option('torcisao_aco_news_format') !== '4';
    if ($data['updated'] > time() - 30 * HOUR_IN_SECONDS && !$old_format) return false;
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
