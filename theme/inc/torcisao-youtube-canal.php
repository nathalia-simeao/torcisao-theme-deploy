<?php
/**
 * Vídeos do canal do YouTube na página Instruções técnicas, sem precisar mexer no tema.
 *
 * O site lê o feed público do canal (os 15 envios mais recentes) de hora em hora e junta com a
 * lista de torcisao_instrucoes_videos():
 *  - vídeo ou short novo no canal aparece sozinho na página, no topo;
 *  - o tipo (vídeo ou short) vem do próprio link do YouTube;
 *  - o tema é adivinhado pelas palavras do título (arame, barra, haste, rolo, spider, lote...).
 *    Se nada bater, o vídeo aparece só em "Todos os temas";
 *  - o que estiver escrito à mão em torcisao_instrucoes_videos() para o mesmo vídeo (título,
 *    texto, temas, duração) vale mais que o que veio do YouTube.
 *
 * Para forçar a leitura na hora: entre no painel com ?torcisao_youtube_refresh=1 na URL.
 */
if (!defined('ABSPATH')) exit;

const TORCISAO_YT_CHANNEL_ID = 'UCoXZG7C3n1hiljLtG9d4oFw';
const TORCISAO_YT_HOOK = 'torcisao_youtube_canal_refresh';
const TORCISAO_YT_MAX_AGE = 3 * HOUR_IN_SECONDS;

/** Lista salva da última leitura: ['updated' => timestamp, 'items' => [...]] */
function torcisao_yt_get() {
    $data = get_option('torcisao_yt_feed', []);
    return [
        'updated' => (int) ($data['updated'] ?? 0),
        'items' => is_array($data['items'] ?? null) ? $data['items'] : [],
    ];
}

/** Tira o "| Torcisão Trefilados" do fim do título. */
function torcisao_yt_clean_title($t) {
    $t = trim(preg_replace('/\s*[|\-–—]\s*Torcis[aã]o( Trefilados)?\s*$/iu', '', (string) $t));
    return $t;
}

/** Primeiro parágrafo da descrição, sem links nem hashtags, com até ~280 caracteres. */
function torcisao_yt_clean_text($desc) {
    $desc = str_replace("\r", '', (string) $desc);
    $first = trim(preg_split("/\n\s*\n/", $desc)[0] ?? '');
    $first = preg_replace('~https?://\S+~', '', $first);
    $first = preg_replace('/(^|\s)#\S+/u', ' ', $first);
    $first = trim(preg_replace('/\s+/u', ' ', $first));
    if (mb_strlen($first) > 280) {
        $cut = mb_substr($first, 0, 280);
        $dot = max(mb_strrpos($cut, '. '), mb_strrpos($cut, '? '), mb_strrpos($cut, '! '));
        $first = $dot > 120 ? mb_substr($cut, 0, $dot + 1) : rtrim(mb_substr($cut, 0, mb_strrpos($cut, ' '))) . '…';
    }
    return $first;
}

/** Temas pelo título (chaves de torcisao_instrucoes_topics()). */
function torcisao_yt_guess_topics($title) {
    $t = ' ' . strtolower(remove_accents((string) $title)) . ' ';
    $rules = [
        'arame-trefilado' => ['arame'],
        'barra-trefilada' => ['barra'],
        'haste-de-aterramento' => ['haste', 'aterramento'],
        'compra-e-embalagem' => ['lote', 'spider', 'rolo', 'cotacao', 'compra', 'embalagem', 'pedido', 'frete', 'entrega'],
        'manuseio' => ['desbobin', 'manuseio', 'armazen', 'ponta', 'instala', 'como usar', 'uso '],
        'fabricacao' => ['fabricacao', 'fabricamos', 'producao', 'processo', 'por dentro da fabrica'],
    ];
    $out = [];
    foreach ($rules as $key => $words) {
        foreach ($words as $w) { if (strpos($t, $w) !== false) { $out[] = $key; break; } }
    }
    $known = function_exists('torcisao_instrucoes_topics') ? torcisao_instrucoes_topics() : [];
    return array_values(array_filter($out, function ($k) use ($known) { return isset($known[$k]); }));
}

/** Produto principal (etiqueta laranja) a partir dos temas. */
function torcisao_yt_product($topics) {
    $map = [
        'arame-trefilado' => ['label' => 'Arame trefilado', 'url' => '/arame-trefilado/'],
        'barra-trefilada' => ['label' => 'Barra trefilada', 'url' => '/barra-trefilada/'],
        'haste-de-aterramento' => ['label' => 'Haste de aterramento', 'url' => '/haste-de-aterramento/'],
    ];
    foreach ($topics as $t) if (isset($map[$t])) return $map[$t];
    return null;
}

/** Lê o feed do canal. Devolve a lista ou null se falhar (a lista anterior é mantida). */
function torcisao_yt_fetch() {
    $res = wp_remote_get('https://www.youtube.com/feeds/videos.xml?channel_id=' . TORCISAO_YT_CHANNEL_ID, [
        'timeout' => 12,
        'headers' => ['Accept-Language' => 'pt-BR,pt;q=0.9'],
    ]);
    if (is_wp_error($res) || (int) wp_remote_retrieve_response_code($res) !== 200) return null;
    $body = wp_remote_retrieve_body($res);
    if (!$body || !function_exists('simplexml_load_string')) return null;
    $prev = libxml_use_internal_errors(true);
    $xml = simplexml_load_string($body);
    libxml_use_internal_errors($prev);
    if (!$xml) return null;

    $items = [];
    foreach ($xml->entry as $e) {
        $yt = $e->children('http://www.youtube.com/xml/schemas/2015');
        $media = $e->children('http://search.yahoo.com/mrss/');
        $id = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $yt->videoId);
        if ($id === '') continue;
        $link = '';
        foreach ($e->link as $l) { $link = (string) $l['href']; break; }
        $desc = $media->group ? (string) $media->group->children('http://search.yahoo.com/mrss/')->description : '';
        $title = torcisao_yt_clean_title((string) $e->title);
        $topics = torcisao_yt_guess_topics($title);
        $items[] = [
            'id' => $id,
            'type' => strpos($link, '/shorts/') !== false ? 'short' : 'video',
            'title' => $title,
            'text' => torcisao_yt_clean_text($desc),
            'topics' => $topics,
            'product' => torcisao_yt_product($topics),
            'published' => (string) $e->published,
        ];
    }
    return $items;
}

/** Atualiza a lista salva. Devolve quantos itens vieram (0 se falhou). */
function torcisao_yt_refresh() {
    $items = torcisao_yt_fetch();
    if ($items === null) return 0;
    $old = torcisao_yt_get();
    update_option('torcisao_yt_feed', ['updated' => time(), 'items' => $items], false);
    if (wp_list_pluck($old['items'], 'id') !== wp_list_pluck($items, 'id') || wp_list_pluck($old['items'], 'title') !== wp_list_pluck($items, 'title')) {
        torcisao_yt_clear_page_cache();
    }
    return count($items);
}

/* Limpa o cache do WP Fastest Cache da página de instruções quando chega vídeo novo */
function torcisao_yt_clear_page_cache() {
    $id = function_exists('torcisao_conteudos_page_id') ? torcisao_conteudos_page_id('instrucoes') : 0;
    if ($id && function_exists('wpfc_clear_post_cache_by_id')) wpfc_clear_post_cache_by_id($id);
    if ($id && function_exists('clean_post_cache')) clean_post_cache($id);
}

/* De hora em hora pelo WP-Cron */
add_action(TORCISAO_YT_HOOK, 'torcisao_yt_refresh');
add_action('init', function () {
    if (!wp_next_scheduled(TORCISAO_YT_HOOK)) wp_schedule_event(time() + 60, 'hourly', TORCISAO_YT_HOOK);
});

/**
 * Sem depender do WP-Cron (que pode estar desligado na hospedagem): se a lista tiver mais de
 * 3 horas, atualiza numa visita ao painel ou à própria página. Uma tentativa a cada 15 min.
 */
function torcisao_yt_maybe_refresh_now() {
    if (torcisao_yt_get()['updated'] > time() - TORCISAO_YT_MAX_AGE) return;
    if (get_transient('torcisao_yt_lock')) return;
    set_transient('torcisao_yt_lock', 1, 15 * MINUTE_IN_SECONDS);
    torcisao_yt_refresh();
}
add_action('admin_init', function () {
    if (!current_user_can('edit_pages') || wp_doing_ajax()) return;
    if (isset($_GET['torcisao_youtube_refresh'])) { delete_transient('torcisao_yt_lock'); torcisao_yt_refresh(); return; }
    torcisao_yt_maybe_refresh_now();
});
add_action('template_redirect', function () {
    if (is_page_template('page-instrucoes-tecnicas.php')) torcisao_yt_maybe_refresh_now();
});

/**
 * Junta o canal com a lista escrita à mão: ordem do canal (mais novo primeiro), o que estiver
 * escrito à mão vale mais, e o que só existe na lista à mão (vídeo antigo que saiu do feed) vai no fim.
 */
add_filter('torcisao_instrucoes_videos', function ($manual) {
    $feed = torcisao_yt_get()['items'];
    if (!$feed) return $manual;
    $by_id = [];
    foreach ((array) $manual as $m) if (!empty($m['id'])) $by_id[$m['id']] = $m;
    $out = [];
    $seen = [];
    foreach ($feed as $f) {
        $v = isset($by_id[$f['id']]) ? array_merge($f, array_filter($by_id[$f['id']], function ($x) { return $x !== '' && $x !== null && $x !== []; })) : $f;
        $out[] = $v;
        $seen[$f['id']] = true;
    }
    foreach ((array) $manual as $m) if (!empty($m['id']) && empty($seen[$m['id']])) $out[] = $m;
    return $out;
}, 5);
