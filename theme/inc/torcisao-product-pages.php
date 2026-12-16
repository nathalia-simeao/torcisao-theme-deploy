<?php
/**
 * Subpáginas de produto 2026-12 · conteúdo, criação, schema e links.
 *
 * Páginas filhas de /arame-trefilado/ e /haste-de-aterramento/ no mesmo padrão das
 * páginas de aplicação (template-aplicacao.php); também /barra-trefilada/ e /en/grounding-rod/. Template: template-produto.php.
 * Nos textos, [[palavras|/caminho/]] vira link interno.
 */
if (!defined('ABSPATH')) exit;

const TORCISAO_PROD_PAGES_VERSION = '2026.12.16.2';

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
        'barra-11smn37' => [
            'line' => 'barra', 'parent' => 1622, 'slug' => '11smn37-pronta-entrega',
            'title' => 'Barra trefilada 11SMn37 com pronta entrega',
            'h1' => 'Barra trefilada 11SMn37 com pronta entrega',
            'seo_title' => 'Barra trefilada 11SMn37 com pronta entrega | Torcisão',
            'meta' => 'Barra redonda trefilada em aço ressulfurado 11SMn37, de 4,76 a 15,88 mm, direto da fábrica em São Paulo. Bitolas em estoque com pronta entrega. Lote mínimo de 500 kg por bitola.',
            'focuskw' => 'barra 11SMn37 pronta entrega',
            'og' => $media . 'barratrefiladaressulfuradoa1.png',
            'intro' => 'A Torcisão Trefilados fabrica barra redonda trefilada em aço ressulfurado 11SMn37, de 4,76 a 15,88 mm, direto da fábrica em São Paulo. As bitolas em estoque, no acabamento trefilado comum, têm pronta entrega. O lote mínimo é de 500 kg por bitola, e várias bitolas e comprimentos podem entrar na mesma proposta.',
            'quote_fields' => 'bitola, comprimento, quantidade de cada medida, acabamento e data necessária',
            'preselect' => ['barra_trefilada' => 'Barra Trefilada - Aço Ressulfurado - 11SMn37'],
            'sections' => [
                ['h2' => 'Especificações',
                    'table' => [['Item', 'Barra 11SMn37 Torcisão'], [
                        ['Aço', '11SMn37 (ressulfurado, usinabilidade melhorada)'],
                        ['Bitola', '4,76 a 15,88 mm'],
                        ['Perfil', 'Redondo'],
                        ['Acabamento', 'Trefilado comum ou reendireitado e polido'],
                        ['Comprimento', 'Conforme especificação / consulta'],
                        ['Acondicionamento', 'Feixes embalados'],
                        ['Tolerância', 'Sob consulta, conforme o desenho'],
                        ['Lote mínimo', '500 kg por bitola'],
                    ]],
                    'image' => [$media . 'barratrefiladaressulfuradoa1.png', 'Barra redonda trefilada em aço ressulfurado 11SMn37']],
                ['h2' => 'Como funciona a pronta entrega',
                    'text' => 'A pronta entrega vale para as bitolas que estão em estoque, no acabamento trefilado comum. Para saber se a sua bitola está disponível, envie na cotação:',
                    'list' => [
                        'a bitola e o comprimento;',
                        'a quantidade de cada medida (mínimo de 500 kg por bitola);',
                        'o acabamento;',
                        'a data em que o material precisa chegar.',
                    ],
                    'after' => 'A equipe confere o estoque e responde se dá para atender na data. As bitolas fora de estoque e o acabamento reendireitado e polido seguem a programação da linha, e o prazo é confirmado na proposta.'],
                ['h2' => 'Por que o 11SMn37 na usinagem',
                    'text' => 'O 11SMn37 é um aço ressulfurado. O enxofre controlado forma inclusões de sulfeto de manganês, que ajudam o cavaco a quebrar durante o corte. Em usinagem seriada e em tornos automáticos, isso contribui para um processo mais estável e mais peças por turno. O resultado também depende da ferramenta, da lubrificação e dos parâmetros de corte.',
                    'after' => '[[Leia o artigo completo sobre 11SMn37 na usinagem|/2026/11/05/aco-11smn37-usinagem-quebra-cavaco/]]'],
                ['h2' => 'Onde é usada',
                    'list' => [
                        'Pinos, buchas e conexões usinadas',
                        'Componentes de válvulas e sistemas hidráulicos',
                        'Autopeças usinadas',
                        'Peças seriadas de torno automático',
                    ]],
            ],
            'faq' => [
                ['A Torcisão tem barra 11SMn37 a pronta entrega?', 'Sim, para as bitolas em estoque no acabamento trefilado comum. Informe a bitola, a quantidade e a data necessária na cotação para a equipe confirmar.'],
                ['Qual o lote mínimo de barra 11SMn37?', '500 kg por bitola. O pedido pode reunir várias bitolas e comprimentos, respeitando os 500 kg de cada uma.'],
                ['Quais bitolas de 11SMn37 a Torcisão fabrica?', 'Barra redonda de 4,76 a 15,88 mm.'],
                ['A barra 11SMn37 pode vir reendireitada e polida?', 'Sim. Esse acabamento passa por etapas adicionais, então o prazo é confirmado na proposta.'],
                ['Como escolher um fornecedor de 11SMn37?', 'Confira bitola e tolerância conforme o desenho, acabamento, certificado da matéria-prima (o lote vem informado nele) e se a bitola está em estoque. [[Veja os 7 critérios para escolher o fabricante|/2026/09/15/7-criterios-para-escolher-fabricante-de-barras-trefiladas-em-aco-11smn37/]].'],
            ],
            'cta' => 'Solicite sua cotação de barra 11SMn37 com a equipe Torcisão.',
            'related' => [],
            'schema' => ['name' => 'Barra trefilada 11SMn37', 'material' => 'Aço ressulfurado 11SMn37', 'image' => [$media . 'barratrefiladaressulfuradoa1.png']],
        ],
        'haste-conectores-en' => [
            'line' => 'haste', 'lang' => 'en', 'translation_of' => 'haste-conectores', 'parent' => 1627, 'slug' => 'connectors',
            'title' => 'Grounding rod connectors',
            'h1' => 'Grounding rod connectors (ABNT NBR 5370)',
            'seo_title' => 'Grounding rod connectors (ABNT NBR 5370): eye and U-clamp | Torcisão',
            'meta' => 'Eye and U-clamp grounding rod connectors, standard and heavy-duty, referenced to ABNT NBR 5370, for lightning protection, power and telecom. Sold individually or with rods, direct from Torcisão Trefilados.',
            'focuskw' => 'grounding rod connectors',
            'og' => $media . 'olhalsimples.png',
            'quote_url' => '/en/contact/',
            'intro' => 'Torcisão Trefilados supplies grounding rod connectors in four models: Standard Eye, Heavy-Duty Eye, Standard U-Clamp and Heavy-Duty U-Clamp, in brass or bronze, referenced to the Brazilian standard ABNT NBR 5370. Connectors are sold individually or in the same order as our 20 µm and 254 µm copper-bonded grounding rods, direct from our factory in São Paulo, Brazil.',
            'sections' => [
                ['h2' => 'Models',
                    'table' => [['Model', 'Family', 'Version'], [
                        ['Standard Eye', 'Eye', 'Standard'],
                        ['Heavy-Duty Eye', 'Eye', 'Heavy-duty'],
                        ['Standard U-Clamp', 'U-clamp', 'Standard'],
                        ['Heavy-Duty U-Clamp', 'U-clamp', 'Heavy-duty'],
                    ]],
                    'row_images' => [$media . 'olhalsimples.png', $media . 'olhalreforcado.png', $media . 'formatoUsimples.png', $media . 'formatoUreforcado.png'],
                    'after' => 'Material: brass or bronze, confirmed in the quote according to the project.'],
                ['h2' => 'Applications',
                    'list' => [
                        'Lightning protection systems (LPS)',
                        'Power distribution networks',
                        'Telecommunication networks',
                        'Grounding for homes, buildings and industrial plants',
                    ]],
                ['h2' => 'Rods and connectors in one order',
                    'text' => 'Buying rods and connectors from the same manufacturer simplifies specification, receiving inspection and logistics. Connectors can be bought individually or together with high-layer rods (254 µm, minimum 30 pieces) and low-layer rods (20 µm, minimum 100 pieces).'],
                ['h2' => 'How to choose',
                    'text' => 'The shape alone does not define the connector. Check the rod diameter, the cable type and cross-section, and the project requirements. To request a quote, send: rod (copper layer, diameter and length), cable, connector model, quantity and application.'],
                ['h2' => 'Reference standards',
                    'list' => [
                        'ABNT NBR 5370: copper connectors for electrical conductors (published reference for Torcisão connectors)',
                        'ABNT NBR 13571: copper-bonded steel grounding rods',
                        'ABNT NBR 5419: lightning protection',
                    ],
                    'after' => 'The project engineer defines the applicable requirements.'],
            ],
            'faq' => [
                ['Can I buy connectors without the rods?', 'Yes. Connectors can be bought individually or in the same order as the rods.'],
                ['What is the difference between standard and heavy-duty connectors?', 'They are versions of the same model. The choice follows the project specification; "heavy-duty" alone does not define electrical capacity.'],
                ['Do the connectors fit a 5/8" rod?', 'Send the rod diameter and cable cross-section with your quote so our team can confirm the compatible connector.'],
            ],
            'cta' => 'Request a quote for grounding rod connectors from the Torcisão team.',
            'related' => [],
            'schema' => ['name' => 'Grounding rod connectors', 'material' => '', 'image' => [$media . 'olhalsimples.png', $media . 'olhalreforcado.png', $media . 'formatoUsimples.png', $media . 'formatoUreforcado.png']],
        ],
    ];
}

/** Texto com [[palavras|/caminho/]] → HTML seguro com link interno. */
function torcisao_prod_text($text) {
    return preg_replace_callback('/\[\[([^|\]]+)\|([^\]]+)\]\]/', function ($m) {
        return '<a href="' . esc_url(home_url($m[2])) . '">' . $m[1] . '</a>';
    }, esc_html($text));
}

/** O mesmo texto sem a marcação de link (dados estruturados). */
function torcisao_prod_plain($text) {
    return preg_replace('/\[\[([^|\]]+)\|[^\]]+\]\]/', '$1', $text);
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
        if (function_exists('pll_set_post_language')) pll_set_post_language($id, $p['lang'] ?? 'pt');
        $ids[$key] = (int) $id;
        $pt = (int) ($ids[$p['translation_of'] ?? ''] ?? 0);
        if ($pt && function_exists('pll_save_post_translations')) pll_save_post_translations(['pt' => $pt, $p['lang'] => (int) $id]);
    }
    update_option('torcisao_prod_page_ids', $ids, false);
    update_option('torcisao_prod_pages_version', TORCISAO_PROD_PAGES_VERSION, false);
});

/* Conectores PT/EN: hreflang pt-BR (o Polylang imprime só "pt"). */
add_filter('pll_rel_hreflang_attributes', function ($links) {
    if (!is_array($links) || !isset($links['pt'], $links['en']) || !in_array(torcisao_prod_current_key(), ['haste-conectores', 'haste-conectores-en'], true)) return $links;
    $out = [];
    foreach ($links as $lang => $url) $out[$lang === 'pt' ? 'pt-BR' : $lang] = $url;
    return $out;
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
        'inLanguage' => $p['lang'] ?? 'pt-BR',
        'mainEntity' => array_map(function ($f) { return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => torcisao_prod_plain($f[1])]]; }, $p['faq']),
    ];
    foreach (['torcisao-product-schema' => $product, 'torcisao-faq-schema' => $faq] as $id => $schema) {
        echo "\n<script type=\"application/ld+json\" id=\"" . $id . '">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}, 30);
