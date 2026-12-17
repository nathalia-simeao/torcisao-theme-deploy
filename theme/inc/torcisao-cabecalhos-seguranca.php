<?php
/**
 * Cabeçalhos de segurança · 2026-12
 *
 * Resolve o aviso "Nem todos os cabeçalhos de segurança essenciais estão instalados"
 * da Saúde do Site (verificação do Really Simple Security), sem acesso ao servidor.
 *
 * O site é servido de dois jeitos, e os dois precisam dos cabeçalhos:
 *  1. Páginas geradas pelo PHP (sem cache, logado, wp-admin): o hook send_headers abaixo.
 *  2. Páginas em cache do WP Fastest Cache: são arquivos .html entregues direto pelo
 *     Apache, sem passar pelo PHP. Para elas o tema grava um bloco próprio no .htaccess,
 *     com a mesma sintaxe (<IfModule mod_headers.c> + Header set) que o WP Fastest Cache
 *     já usa nesse arquivo e que funciona nesta hospedagem.
 *
 * Valores escolhidos para não quebrar nada:
 *  - X-Frame-Options SAMEORIGIN: o site continua podendo aparecer em iframes dele mesmo
 *    (pré-visualização do Elementor e do personalizador).
 *  - Permissions-Policy só bloqueia câmera, microfone, localização, pagamento, USB, MIDI e
 *    magnetômetro. Autoplay, tela cheia, encrypted-media, picture-in-picture, giroscópio,
 *    acelerômetro, clipboard e web-share (usados pelos vídeos do YouTube) ficam liberados.
 *  - Content-Security-Policy só com upgrade-insecure-requests e frame-ancestors 'self' (o mesmo
 *    que o WordPress já manda na tela de login): não bloqueia nenhum script, vídeo, calculadora,
 *    HubSpot ou WhatsApp; apenas troca http:// por https:// nos recursos.
 *  - HSTS de 1 ano sem includeSubDomains, para não afetar subdomínios (e-mail etc.).
 *
 * O bloco do .htaccess sai sozinho se o tema for trocado (switch_theme).
 */
if (!defined('ABSPATH')) exit;

const TORCISAO_SEC_HEADERS_VERSION = '2026.12.17.1';
const TORCISAO_SEC_HEADERS_MARKER  = 'Torcisao Cabecalhos de Seguranca';

function torcisao_sec_headers_list() {
    return [
        'Strict-Transport-Security' => 'max-age=31536000',
        'X-Content-Type-Options'    => 'nosniff',
        'X-Frame-Options'           => 'SAMEORIGIN',
        'Referrer-Policy'           => 'strict-origin-when-cross-origin',
        'Permissions-Policy'        => 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), midi=(), magnetometer=()',
        'X-XSS-Protection'          => '0',
        'Content-Security-Policy'   => "upgrade-insecure-requests; frame-ancestors 'self'",
    ];
}

/* 1. Páginas geradas pelo PHP: envia só o que ainda não foi enviado por outro plugin. */
add_action('send_headers', function () {
    if (headers_sent()) return;
    $sent = [];
    foreach (headers_list() as $line) {
        $name = strtolower(trim(strtok($line, ':')));
        if ($name !== '') $sent[$name] = true;
    }
    foreach (torcisao_sec_headers_list() as $name => $value) {
        if ($name === 'Strict-Transport-Security' && !is_ssl()) continue;
        if (isset($sent[strtolower($name)])) continue;
        header($name . ': ' . $value);
    }
}, 9999);

/* 2. Páginas em cache: bloco próprio no .htaccess da raiz. */
function torcisao_sec_headers_htaccess_lines() {
    $lines = ['<IfModule mod_headers.c>'];
    foreach (torcisao_sec_headers_list() as $name => $value) {
        $lines[] = 'Header set ' . $name . ' "' . $value . '"';
    }
    $lines[] = '</IfModule>';
    return $lines;
}

function torcisao_sec_headers_htaccess_path() {
    if (!function_exists('get_home_path')) require_once ABSPATH . 'wp-admin/includes/file.php';
    if (!function_exists('insert_with_markers')) require_once ABSPATH . 'wp-admin/includes/misc.php';
    $path = get_home_path() . '.htaccess';
    // Só mexe num .htaccess que já existe e pode ser gravado (o WP Fastest Cache já usa este arquivo).
    if (!file_exists($path) || !is_writable($path)) return '';
    return $path;
}

add_action('admin_init', function () {
    if (!current_user_can('manage_options')) return;
    if (wp_doing_ajax()) return;
    if (get_option('torcisao_sec_headers_htaccess') === TORCISAO_SEC_HEADERS_VERSION) return;

    global $is_apache; // Apache ou LiteSpeed: os únicos que leem .htaccess.
    if (empty($is_apache)) return;

    $path = torcisao_sec_headers_htaccess_path();
    if ($path === '') return;

    if (insert_with_markers($path, TORCISAO_SEC_HEADERS_MARKER, torcisao_sec_headers_htaccess_lines())) {
        update_option('torcisao_sec_headers_htaccess', TORCISAO_SEC_HEADERS_VERSION, false);
        // Faz a Saúde do Site conferir os cabeçalhos de novo (o Really Simple Security guarda o resultado por 1 semana).
        delete_transient('rsssl_can_use_curl_headers_check');
    }
});

add_action('switch_theme', function () {
    $path = torcisao_sec_headers_htaccess_path();
    if ($path !== '') insert_with_markers($path, TORCISAO_SEC_HEADERS_MARKER, []);
    delete_option('torcisao_sec_headers_htaccess');
    delete_transient('rsssl_can_use_curl_headers_check');
});
