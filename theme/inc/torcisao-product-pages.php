<?php
/**
 * Subpáginas de produto 2026-12 · conteúdo, criação, schema e links.
 *
 * Páginas filhas de /arame-trefilado/ e /haste-de-aterramento/ no mesmo padrão das
 * páginas de aplicação (template-aplicacao.php). Template: template-produto.php.
 * Nos textos, [[palavras|/caminho/]] vira link interno.
 */
if (!defined('ABSPATH')) exit;

const TORCISAO_PROD_PAGES_VERSION = '2026.12.16.1';

function torcisao_prod_pages() {
    $media = 'https://torcisao.com.br/wp-content/uploads/2026/09/';
    return [
        'arame-btc' => [
            'line' => 'arame', 'parent' => 1621, 'slug' => 'baixo-carbono-btc',
            'title' => 'Arame trefilado BTC',
            'h1' => 'Arame trefilado BTC de baixo teor de carbono',
            'seo_title' => 'Arame trefilado BTC (SAE 1004 a 1020) direto da fábrica | Torcisão',
            'meta' => 'Arame trefilado de baixo teor de carbono BTC, SAE 1004 a 1020, de 2,00 a 15,88 mm, em rolo ou spider. Lote a partir de 150 kg, venda direta da Torcisão Trefilados.',
            'focuskw' => 'arame trefilado BTC',
            'intro' => 'A Torcisão Trefilados fabrica arame trefilado BTC (baixo teor de carbono, SAE 1004 a 1020) em perfil redondo, de 2,00 a 15,88 mm, fornecido em rolo ou spider. A venda é direta da fábrica para indústrias, distribuidores e atacadistas em todo o Brasil, com lote a partir de 1 rolo de 150 kg para bitolas em estoque.',
            'quote_fields' => 'faixa de aço, bitola, quantidade, aplicação e forma de fornecimento',
            'preselect' => ['especificacao_do_aco__arame' => 'Baixo Teor de Carbono (1004 a 1020)'],
            'sections' => [
                ['h2' => 'Especificações',
                    'table' => [['Item', 'Arame BTC Torcisão'], [
                        ['Faixa de aço', 'SAE 1004 a 1020'],
                        ['Bitola', '2,00 a 15,88 mm'],
                        ['Perfil', 'Redondo'],
                        ['Acabamento', 'Trefilado'],
                        ['Fornecimento', 'Rolo ou spider'],
                        ['Tolerância', 'Confirmada na cotação, conforme o desenho'],
                    ]],
                    'image' => [$media . 'arametrefiladorolo-768x768.png', 'Arame trefilado BTC em rolo']],
                ['h2' => 'Para que serve o arame BTC',
                    'text' => 'O arame de baixo teor de carbono é escolhido quando a peça precisa ser dobrada, conformada ou soldada com facilidade. As aplicações mais comuns são displays aramados, utilidades domésticas, linha branca, racks, gradis, telas leves e alma de eletrodo. Para molas, cabos de aço e peças que exigem mais resistência, veja o [[arame MTC ou ATC|/arame-trefilado/]].'],
                ['h2' => 'Lote mínimo e prazo',
                    'table' => [['Situação', 'Lote mínimo'], [
                        ['Bitola padrão em estoque', '1 rolo (150 kg), retirada na fábrica, faturamento em vencimento único'],
                        ['Produção em linha monobloco', '500 kg'],
                        ['Bitola fora de estoque', '2.000 kg'],
                    ]],
                    'after' => 'O prazo é confirmado em cada proposta. Material em estoque sai mais rápido. Para pedido urgente, informe a data necessária na cotação.'],
                ['h2' => 'Por que comprar direto da fábrica',
                    'list' => [
                        'Atendimento comercial direto, sem intermediário.',
                        'Lote flexível, a partir de 150 kg.',
                        'Controle dimensional do processo de trefilação a frio.',
                        'Arame, barra e haste no mesmo fornecedor.',
                    ]],
            ],
            'faq' => [
                ['O que significa BTC?', 'Baixo teor de carbono. Na Torcisão, a faixa BTC vai do SAE 1004 ao SAE 1020.'],
                ['Qual a diferença entre arame BTC e arame recozido?', 'O arame BTC da Torcisão é trefilado e fornecido no estado trefilado. A Torcisão não trabalha com arame recozido, galvanizado ou preto.'],
                ['Qual o menor pedido de arame BTC?', 'Um rolo de 150 kg, para bitola padrão em estoque.'],
                ['Como pedir cotação?', 'Informe faixa de aço, bitola, quantidade, aplicação e forma de fornecimento (rolo ou spider).'],
            ],
            'cta' => 'Solicite sua cotação de arame trefilado BTC com a equipe Torcisão.',
            'related' => [],
            'schema' => ['name' => 'Arame trefilado BTC', 'material' => 'Aço SAE 1004 a 1020', 'image' => [$media . 'arametrefiladorolo.png', $media . 'arametrefiladospider-768x768.png']],
        ],
        'haste-conectores' => [
            'line' => 'haste', 'parent' => 1623, 'slug' => 'conectores',
            'title' => 'Conectores para haste de aterramento',
            'h1' => 'Conectores para haste de aterramento (ABNT NBR 5370)',
            'seo_title' => 'Conectores para haste de aterramento NBR 5370: olhal e grampo U | Torcisão',
            'meta' => 'Conectores olhal e grampo U, simples e reforçados, com referência ABNT NBR 5370, para SPDA, energia e telecom. Venda avulsa ou junto com as hastes, direto da Torcisão Trefilados.',
            'focuskw' => 'conector haste de aterramento',
            'intro' => 'A Torcisão Trefilados fornece conectores para haste de aterramento nos modelos Olhal Simples, Olhal Reforçado, Grampo U Simples e Grampo U Reforçado, em latão ou bronze, com referência na ABNT NBR 5370. Os conectores são vendidos avulsos ou no mesmo pedido das hastes de 20 µm ou 254 µm, direto da fábrica.',
            'quote_fields' => 'haste (camada, bitola e comprimento), cabo, modelo de conector, quantidade e aplicação',
            'preselect' => ['o_que_deseja_cotar' => 'Conectores'],
            'sections' => [
                ['h2' => 'Modelos',
                    'table' => [['Modelo', 'Família', 'Versão'], [
                        ['Olhal Simples', 'Olhal', 'Simples'],
                        ['Olhal Reforçado', 'Olhal', 'Reforçada'],
                        ['Grampo U Simples', 'Grampo', 'Simples'],
                        ['Grampo U Reforçado', 'Grampo', 'Reforçada'],
                    ]],
                    'row_images' => [$media . 'olhalsimples.png', $media . 'olhalreforcado.png', $media . 'formatoUsimples.png', $media . 'formatoUreforcado.png'],
                    'after' => 'Material: latão ou bronze, confirmado na cotação conforme o projeto.'],
                ['h2' => 'Onde são usados',
                    'list' => [
                        'Sistemas de proteção contra descargas atmosféricas (SPDA)',
                        'Redes de distribuição de energia',
                        'Redes de telecomunicações',
                        'Aterramento de residências, prédios e indústrias',
                    ]],
                ['h2' => 'Haste e conector no mesmo pedido',
                    'text' => 'Comprar haste e conector do mesmo fabricante simplifica a especificação, a conferência no recebimento e a logística. Os conectores podem ser comprados avulsos ou no mesmo pedido das hastes de alta camada (254 µm, a partir de 30 peças) e de baixa camada (20 µm, a partir de 100 peças).'],
                ['h2' => 'Como escolher',
                    'text' => 'O formato sozinho não define o conector. Confira a medida da haste, o tipo e a seção do cabo e o que o memorial do projeto pede. Para cotar, informe: haste (camada, bitola e comprimento), cabo, modelo de conector, quantidade e aplicação.'],
                ['h2' => 'Normas de referência',
                    'list' => [
                        'ABNT NBR 5370: conectores de cobre para condutores elétricos (referência publicada dos conectores Torcisão)',
                        'ABNT NBR 13571: haste de aterramento aço-cobreada',
                        'ABNT NBR 5419: proteção contra descargas atmosféricas',
                    ],
                    'after' => 'O responsável técnico do projeto define os requisitos aplicáveis.'],
            ],
            'faq' => [
                ['A Torcisão vende conector separado da haste?', 'Sim. Os conectores podem ser comprados avulsos ou no mesmo pedido das hastes.'],
                ['Qual a diferença entre conector simples e reforçado?', 'São versões do mesmo modelo. A escolha segue a especificação do projeto; a palavra "reforçado" sozinha não define capacidade elétrica.'],
                ['Os conectores servem para haste de 5/8"?', 'Informe a bitola da haste e a seção do cabo na cotação para a equipe confirmar o conector compatível.'],
            ],
            'cta' => 'Solicite sua cotação de conectores com a equipe Torcisão.',
            'related' => [
                ['Haste de aterramento para SPDA', '/haste-de-aterramento/para-spda/'],
                ['Conectores Torcisão para haste de aterramento: tipos, aplicações e o que avaliar', '/2026/11/25/conectores-haste-aterramento-tipos-aplicacoes/'],
            ],
            'schema' => ['name' => 'Conectores para haste de aterramento', 'material' => '', 'image' => [$media . 'olhalsimples.png', $media . 'olhalreforcado.png', $media . 'formatoUsimples.png', $media . 'formatoUreforcado.png']],
        ],
    ];
}

/** Texto com [[palavras|/caminho/]] → HTML seguro com link interno. */
function torcisao_prod_text($text) {
    return preg_replace_callback('/\[\[([^|\]]+)\|([^\]]+)\]\]/', function ($m) {
        return '<a href="' . esc_url(home_url($m[2])) . '">' . $m[1] . '</a>';
    }, esc_html($text));
}

function torcisao_prod_current_key() {
    if (!is_page()) return '';
    $key = (string) get_post_meta(get_queried_object_id(), '_torcisao_prod', true);
    return isset(torcisao_prod_pages()[$key]) ? $key : '';
}

/** Endereço da subpágina, só quando publicada. */
function torcisao_prod_page_url($key) {
    $id = (int) (get_option('torcisao_prod_page_ids', [])[$key] ?? 0);
    return $id && get_post_status($id) === 'publish' ? get_permalink($id) : '';
}

/* Cria as páginas já publicadas, uma vez (se forem apagadas de propósito, não recria). */
add_action('admin_init', function () {
    if (wp_doing_ajax() || !current_user_can('publish_pages') || get_option('torcisao_prod_pages_version') === TORCISAO_PROD_PAGES_VERSION) return;
    $ids = (array) get_option('torcisao_prod_page_ids', []);
    foreach (torcisao_prod_pages() as $key => $p) {
        if (array_key_exists($key, $ids) || get_post_type($p['parent']) !== 'page') continue;
        if (get_page_by_path(get_page_uri($p['parent']) . '/' . $p['slug'])) continue;
        $id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $p['title'],
            'post_name' => $p['slug'],
            'post_parent' => $p['parent'],
            'post_content' => '',
            'meta_input' => [
                '_wp_page_template' => 'template-produto.php',
                '_torcisao_prod' => $key,
                '_yoast_wpseo_title' => $p['seo_title'],
                '_yoast_wpseo_metadesc' => $p['meta'],
                '_yoast_wpseo_focuskw' => $p['focuskw'],
            ],
        ], true);
        if (is_wp_error($id)) continue;
        if (function_exists('pll_set_post_language')) pll_set_post_language($id, 'pt');
        $ids[$key] = (int) $id;
    }
    update_option('torcisao_prod_page_ids', $ids, false);
    update_option('torcisao_prod_pages_version', TORCISAO_PROD_PAGES_VERSION, false);
});

/* Dados estruturados: Product + FAQPage (o BreadcrumbList já sai no grafo do Yoast). */
add_action('wp_head', function () {
    $key = torcisao_prod_current_key();
    if (!$key) return;
    $p = torcisao_prod_pages()[$key];
    $url = get_permalink();
    $product = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        '@id' => $url . '#produto',
        'url' => $url,
        'name' => $p['schema']['name'],
        'description' => $p['intro'],
        'image' => $p['schema']['image'],
        'brand' => ['@type' => 'Brand', 'name' => 'Torcisão Trefilados'],
        'manufacturer' => ['@id' => 'https://torcisao.com.br/#organization'],
    ];
    if ($p['schema']['material']) $product['material'] = $p['schema']['material'];
    $faq = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        '@id' => $url . '#faq',
        'url' => $url,
        'inLanguage' => 'pt-BR',
        'mainEntity' => array_map(function ($f) { return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]]; }, $p['faq']),
    ];
    foreach (['torcisao-product-schema' => $product, 'torcisao-faq-schema' => $faq] as $id => $schema) {
        echo "\n<script type=\"application/ld+json\" id=\"" . $id . '">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}, 30);
