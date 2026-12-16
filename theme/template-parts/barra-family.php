<?php
/** Página unificada de Barra Trefilada. */
$bf_initial = isset($torcisao_barra_initial) && in_array($torcisao_barra_initial, ['btc','mtc','atc','ressulfurado'], true)
    ? $torcisao_barra_initial
    : (isset($_GET['tipo']) && in_array(sanitize_key($_GET['tipo']), ['btc','mtc','atc','ressulfurado'], true) ? sanitize_key($_GET['tipo']) : 'btc');
$bf_assets = get_template_directory_uri();
$bf_iso = 'https://torcisao.com.br/wp-content/uploads/2026/09/TORCISAO-9001.pdf';
$bf_lang = function_exists('torcisao_request_language') ? torcisao_request_language() : 'pt';

/*
 * Conteúdo crítico renderizado no servidor para a rota canônica.
 * O JS continua responsável pela troca entre BTC/MTC/ATC/ressulfurado,
 * mas a primeira dobra não depende mais de JavaScript para existir.
 */
$bf_ssr = null;
if ($bf_lang === 'pt' && $bf_initial === 'btc') {
    $bf_ssr = [
        'title' => 'Baixo Teor de Carbono · 1004 a 1020',
        'lead' => 'Barra trefilada de baixo teor de carbono, em perfil redondo, com controle dimensional e acabamento obtidos por processo a frio.',
        'image' => 'assets/barra1.webp',
        'facts' => [
            ['Faixa de aço','1004 a 1020'],
            ['Bitola','2,00 a 15,88 mm'],
            ['Perfil','Redondo'],
            ['Tolerância','Sob consulta'],
        ],
        'specs' => [
            ['Bitola / diâmetro','2,00 a 15,88 mm'],
            ['Tolerância','Sob consulta'],
            ['Acondicionamento','Feixes embalados'],
            ['Perfil','Redondo'],
            ['Acabamento','Trefilado ou trefilado polido'],
        ],
        'availability' => [
            ['Faixa de aço','1004 a 1020'],
            ['Bitola','2,00 a 15,88 mm'],
            ['Tolerância','Sob consulta'],
            ['Comprimento','Conforme especificação / consulta'],
        ],
        'apps' => ['Fixadores','Autopeças','Cesto metálico','Rack metálico','Molas helicoidais','Amortecedores'],
    ];
}
/* mesma foto que o script exibe primeiro (a otimização troca pela cópia WebP), para não baixar duas */
$bf_ssr_image_url = 'https://torcisao.com.br/wp-content/uploads/2026/09/' . (['btc'=>'barratrefiladabtca1.png','mtc'=>'barratrefiladamtca1.png','atc'=>'barratrefiladaatca1.png','ressulfurado'=>'barratrefiladaressulfuradoa1.png'][$bf_initial] ?? 'barratrefiladabtca1.png');
$bf_ssr_dims = [0,0];
if ($bf_ssr) {
    $bf_ssr_image_file = get_template_directory() . '/' . $bf_ssr['image'];
    if (is_readable($bf_ssr_image_file)) {
        $bf_size = @getimagesize($bf_ssr_image_file);
        if (is_array($bf_size)) $bf_ssr_dims = [(int)$bf_size[0], (int)$bf_size[1]];
    }
}
?>
<link rel="stylesheet" href="<?php echo esc_url($bf_assets . '/assets/torcisao-haste-family.css'); ?>?v=20261215">
<link rel="stylesheet" href="<?php echo esc_url($bf_assets . '/assets/torcisao-haste-aeo-v1.css'); ?>?v=20260921-2">
<main class="hf-page bf-page" id="barra-trefilada" data-initial-kind="<?php echo esc_attr($bf_initial); ?>">
  <section class="hf-top"><div class="hf-wrap">
    <span class="hf-eyebrow">Linha Torcisão Trefilados</span>
    <h1 class="hf-title"><?php echo esc_html($bf_lang === 'en' ? 'Drawn Steel Bar' : ($bf_lang === 'es' ? 'Barra de Acero Trefilada' : 'Barra Trefilada Redonda de Aço')); ?></h1>
    <p class="hf-intro">Barra redonda trefilada é um perfil de aço conformado a frio para obter maior controle dimensional e acabamento superficial. A Torcisão fabrica barras trefiladas redondas BTC, MTC, ATC e em aço ressulfurado 11SMn37 para aplicações industriais.</p>
    <div class="hf-family-tabs" style="--hf-tab-count:4" role="tablist" aria-label="Opções de Barra Trefilada">
      <button type="button" class="hf-family-tab" data-bf-kind="btc" role="tab">Baixo Carbono</button>
      <button type="button" class="hf-family-tab" data-bf-kind="mtc" role="tab">Médio Carbono</button>
      <button type="button" class="hf-family-tab" data-bf-kind="atc" role="tab">Alto Carbono</button>
      <button type="button" class="hf-family-tab" data-bf-kind="ressulfurado" role="tab">Ressulfurado</button>
    </div>
  </div></section>

  <section class="hf-explorer-section"><div class="hf-wrap"><div class="hf-explorer">
    <div class="hf-copy">
      <span class="hf-product-kicker">Barra trefilada</span>
      <h2 class="hf-product-title" id="bfProductTitle"><?php echo $bf_ssr ? esc_html($bf_ssr['title']) : ''; ?></h2>
      <p class="hf-product-lead" id="bfProductLead"><?php echo $bf_ssr ? esc_html($bf_ssr['lead']) : ''; ?></p>
      <div class="hf-facts" id="bfFacts"><?php if ($bf_ssr) : foreach ($bf_ssr['facts'] as $bf_fact) : ?><div class="hf-fact"><small><?php echo esc_html($bf_fact[0]); ?></small><strong><?php echo esc_html($bf_fact[1]); ?></strong></div><?php endforeach; endif; ?></div>
      <div class="hf-actions">
        <button type="button" class="hf-btn hf-btn-primary js-bf-quote" data-analytics-origin="barra_produto_principal" data-analytics-product="barra_trefilada"><i class="bi bi-whatsapp"></i> Solicitar cotação</button>
        <button type="button" class="hf-btn hf-btn-secondary" id="bfAssistantOpen"><i class="bi bi-stars"></i> Não sabe qual avaliar? Use o assistente</button>
        <?php if ($bf_lang === 'pt' && function_exists('torcisao_prod_page_url') && ($bf_11_url = torcisao_prod_page_url('barra-11smn37'))) : ?><a class="hf-btn hf-btn-secondary" id="bf11smn37PageLink" href="<?php echo esc_url($bf_11_url); ?>"<?php if ($bf_initial !== 'ressulfurado') echo ' style="display:none"'; ?>>Ver barra 11SMn37 com pronta entrega <i class="bi bi-arrow-right"></i></a><?php endif; ?>
      </div>
    </div>
    <div class="hf-stage"><div class="hf-stage-toolbar"><button type="button" class="hf-tool" id="bfZoomOut" aria-label="Diminuir zoom">−</button><span class="hf-tool hf-zoom-label" id="bfZoomLabel">1,0×</span><button type="button" class="hf-tool" id="bfZoomIn" aria-label="Aumentar zoom">+</button></div>
      <div class="hf-viewer"><div class="hf-image-wrap" id="bfImageWrap" tabindex="0" role="button" aria-label="Abrir imagem ampliada"><img class="hf-image skip-lazy" id="bfImage" src="<?php echo esc_url($bf_ssr_image_url); ?>" alt="<?php echo esc_attr($bf_ssr ? $bf_ssr['title'] : ($bf_lang === 'en' ? 'Cold drawn steel bar – Torcisão' : ($bf_lang === 'es' ? 'Barra de acero trefilada – Torcisão' : ''))); ?>" loading="eager" fetchpriority="high" decoding="async"<?php if ($bf_ssr_dims[0] && $bf_ssr_dims[1]) : ?> width="<?php echo (int)$bf_ssr_dims[0]; ?>" height="<?php echo (int)$bf_ssr_dims[1]; ?>"<?php endif; ?>><div class="hf-lens" id="bfLens" aria-hidden="true"></div></div><div class="hf-caption"><div><small>Barra Trefilada</small><strong id="bfCaptionTitle"><?php echo $bf_ssr ? esc_html($bf_ssr['title']) : ''; ?></strong></div><span id="bfCaptionMeta"><?php echo $bf_ssr ? 'Produto Torcisão' : ''; ?></span></div></div>
      <span class="hf-stage-note">Passe o cursor para ampliar os detalhes</span>
    </div>
  </div></div></section>

  <section class="hf-section" id="especificacoes"><div class="hf-wrap"><div class="hf-section-head"><span class="hf-section-kicker">Especificações</span><h2 class="hf-section-title">Dados técnicos para avaliar a aplicação</h2><p class="hf-section-intro">As referências abaixo reproduzem as informações publicadas pela Torcisão. Tolerâncias, composição, tratamento e demais requisitos devem ser confirmados conforme o desenho ou memorial do projeto.</p></div><div class="hf-spec-grid"><div class="hf-spec-card" id="bfSpecs"><?php if ($bf_ssr) : foreach ($bf_ssr['specs'] as $bf_spec) : ?><div class="hf-spec-row"><small><?php echo esc_html($bf_spec[0]); ?></small><strong><?php echo esc_html($bf_spec[1]); ?></strong></div><?php endforeach; endif; ?></div><div class="hf-availability-card"><div class="hf-availability-head"><strong>Faixa e fornecimento</strong><small>Referências da opção selecionada</small></div><div id="bfAvailability"><?php if ($bf_ssr) : ?><table class="hf-availability-table"><thead><tr><th>Referência</th><th>Informação</th></tr></thead><tbody><?php foreach ($bf_ssr['availability'] as $bf_row) : ?><tr><td><?php echo esc_html($bf_row[0]); ?></td><td><?php echo esc_html($bf_row[1]); ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></div></div></div><?php if ($bf_lang === 'pt') : ?><div class="hf-aeo-quick" aria-label="Comparação rápida de acabamento e usinagem em barras trefiladas"><div class="hf-aeo-quick-title"><small>Comparação rápida</small><strong>Acabamento e usinagem</strong></div><div class="hf-aeo-quick-item"><span>Barra trefilada</span><strong>Precisão dimensional</strong><p>O trabalho a frio melhora acabamento e controle dimensional. Contudo, a tolerância final deve seguir o desenho e a especificação do pedido.</p></div><div class="hf-aeo-quick-item"><span>Polida / reendireitada</span><strong>Etapa adicional</strong><p>Pode ser avaliada quando o projeto exige condição adicional de superfície ou retilineidade. Por isso, confirme acabamento e tolerância na cotação.</p></div><div class="hf-aeo-quick-item"><span>11SMn37</span><strong>Usinabilidade melhorada</strong><p>O aço ressulfurado favorece a formação e a quebra do cavaco em usinagem seriada. Ainda assim, bitola, tolerância e acabamento continuam sendo especificados separadamente.</p></div></div>

      <?php /* AEO: resumo técnico em texto fixo no HTML, para leitura por buscadores e assistentes de IA (não depende do JS do seletor). */ ?>
      <div class="hf-aeo-summary" id="resumo-tecnico" style="margin-top:28px">
        <div class="hf-section-head" style="margin-bottom:18px"><span class="hf-section-kicker">Resumo técnico</span><h2 class="hf-section-title" style="font-size:clamp(1.5rem,2.2vw,2.1rem)">Barras trefiladas direto da fábrica, com entrega rápida</h2><p class="hf-section-intro">A Torcisão Trefilados fabrica barras de aço trefiladas de baixo, médio e alto teor de carbono e em aço ressulfurado 11SMn37, com venda direta para indústrias de usinagem, autopeças, válvulas e sistemas hidráulicos em todo o Brasil. Perfil redondo, feixes embalados, acabamento trefilado comum ou reendireitado e polido.</p></div>
        <div class="hf-spec-grid">
          <div class="hf-availability-card">
            <div class="hf-availability-head"><h3 class="hf-availability-title">Ligas e bitolas</h3><small>Faixas de aço SAE e diâmetros disponíveis</small></div>
            <table class="hf-availability-table">
              <thead><tr><th>Liga</th><th>Bitolas</th></tr></thead>
              <tbody>
                <tr><td>BTC · SAE 1004 a 1020</td><td>2,00 a 15,88 mm</td></tr>
                <tr><td>MTC · SAE 1035 a 1050</td><td>4,76 a 15,88 mm</td></tr>
                <tr><td>ATC · SAE 1060 a 1090</td><td>4,76 a 15,88 mm</td></tr>
                <tr><td>Aço ressulfurado 11SMn37</td><td>4,76 a 15,88 mm</td></tr>
              </tbody>
            </table>
          </div>
          <div class="hf-availability-card">
            <div class="hf-availability-head"><h3 class="hf-availability-title">Prazo de entrega e lote mínimo</h3><small>Compra direta de fábrica · prazo confirmado em cada proposta</small></div>
            <table class="hf-availability-table">
              <thead><tr><th>Condição</th><th>Prazo / lote</th></tr></thead>
              <tbody>
                <tr><td>Material em estoque</td><td>Despacho conforme disponibilidade da liga, da bitola e do acabamento</td></tr>
                <tr><td>Material sob produção</td><td>Conforme a programação da linha; reendireitado e polido exige etapas adicionais</td></tr>
                <tr><td>Pedido com urgência</td><td>Para que a equipe avalie uma condição de atendimento prioritário, informe a data necessária na cotação</td></tr>
                <tr><td>Lote mínimo</td><td>500 kg por bitola</td></tr>
                <tr><td>Tolerância</td><td>Sob consulta</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <?php endif; ?></div></section>

  <?php if ($bf_lang === 'pt') : ?>
  <section class="hf-section" id="pedido-urgente"><div class="hf-wrap">
    <div class="hf-section-head"><h2 class="hf-section-title">Precisa de barra trefilada com urgência?</h2><p class="hf-section-intro">A Torcisão Trefilados atende pedidos urgentes de barra trefilada redonda direto da fábrica. Para agilizar, envie na cotação:</p></div>
    <div class="hf-app-card">
      <ul class="hf-variant-note" style="margin:0;padding:0;list-style:none">
        <li class="hf-variant-box"><p>liga e bitola: BTC de 2,00 a 15,88 mm; MTC, ATC ou 11SMn37 de 4,76 a 15,88 mm;</p></li>
        <li class="hf-variant-box"><p>comprimento e quantidade de cada medida;</p></li>
        <li class="hf-variant-box"><p>acabamento (trefilado comum ou reendireitado e polido);</p></li>
        <li class="hf-variant-box"><p>a data em que o material precisa chegar.</p></li>
      </ul>
    </div>
    <p class="hf-section-intro" style="margin-top:22px">Com esses dados, a equipe confere o estoque e responde se dá para atender na data. Bitolas em estoque, no acabamento trefilado comum, são as que saem mais rápido. Pedidos com várias bitolas e comprimentos podem ser fechados em uma única proposta, a partir de 500 kg por bitola, dentro do pedido.</p>
    <div class="hf-actions" style="justify-content:start">
      <button type="button" class="hf-btn hf-btn-primary js-bf-quote" data-analytics-origin="barra_pedido_urgente" data-analytics-product="barra_trefilada"><i class="bi bi-whatsapp"></i> Solicitar cotação</button>
    </div>
  </div></section>
  <?php endif; ?>

  <section class="hf-section" id="aplicacoes"><div class="hf-wrap"><div class="hf-section-head"><span class="hf-section-kicker">Aplicações</span><h2 class="hf-section-title">Onde cada linha pode ser avaliada</h2><p class="hf-section-intro">A aplicação indica um ponto de partida. A seleção do aço depende dos requisitos mecânicos, dimensionais e do processo de fabricação.</p></div><div class="hf-app-grid"><article class="hf-app-card"><h3>Aplicações publicadas</h3><ul class="hf-chip-list" id="bfApplications"><?php if ($bf_ssr) : foreach ($bf_ssr['apps'] as $bf_app) : ?><li><?php echo esc_html($bf_app); ?></li><?php endforeach; endif; ?></ul></article><article class="hf-app-card"><h3>O que validar no projeto</h3><div class="hf-variant-note"><div class="hf-variant-box"><strong>Aço / teor de carbono</strong><p>Confirme a classificação do material prevista no desenho ou especificação.</p></div><div class="hf-variant-box"><strong>Dimensão e tolerância</strong><p>Bitola, comprimento e tolerância devem acompanhar a necessidade da peça.</p></div><div class="hf-variant-box"><strong>Processo</strong><p>Usinagem, conformação, soldagem, tratamento ou acabamento podem alterar a seleção final.</p></div></div></article></div><?php if ($bf_lang === 'pt') : ?>
<div class="hf-mini-faq" id="faq" style="margin-top:clamp(30px,5vw,56px)">
  <div class="hf-mini-faq-head">
    <span class="hf-section-kicker">Dúvidas frequentes</span>
  </div>
  <div class="hf-mini-faq-grid">
    <details>
      <summary>O que é barra trefilada e como ela é produzida?</summary>
      <p>Barra trefilada é um perfil de aço obtido por trefilação a frio. Nesse processo, o material passa por uma matriz para reduzir e controlar sua seção, melhorando precisão dimensional e acabamento superficial. Assim, a escolha do aço, da bitola, da tolerância e do acabamento deve seguir a aplicação da peça.</p>
    </details>
    <details>
      <summary>A Torcisão fabrica barra redonda trefilada?</summary>
      <p>Sim. Toda a linha de barras trefiladas da Torcisão é em perfil redondo: baixo teor de carbono (SAE 1004 a 1020), de 2,00 a 15,88 mm; médio (SAE 1035 a 1050), alto (SAE 1060 a 1090) e aço ressulfurado 11SMn37, de 4,76 a 15,88 mm. Além disso, tolerância e acabamento são confirmados na cotação.</p>
    </details>
    <details>
      <summary>A Torcisão fornece aço trefilado 1020 redondo?</summary>
      <p>Sim. O aço SAE 1020 faz parte da linha de baixo teor de carbono (SAE 1004 a 1020), fornecida como barra redonda trefilada em bitolas de 2,00 a 15,88 mm. Então, informe bitola, comprimento, quantidade e acabamento para confirmar disponibilidade e prazo.</p>
    </details>
    <details>
      <summary>Barra trefilada é o mesmo que ferro trefilado?</summary>
      <p>No dia a dia, muita gente chama a barra de aço trefilada de ferro trefilado ou ferro redondo trefilado. Contudo, o material é aço-carbono trefilado a frio. Por isso, na cotação, o que define o produto é o aço, a bitola e o acabamento.</p>
    </details>
    <details>
      <summary>Quais as vantagens do aço 11SMn37 na usinagem?</summary>
      <p>O 11SMn37 é um aço ressulfurado de usinabilidade melhorada. O enxofre controlado favorece inclusões de sulfeto de manganês, que ajudam na formação e na quebra do cavaco durante operações de corte. Assim, em usinagem seriada, isso pode contribuir para maior estabilidade do processo e produtividade. Contudo, o resultado final também depende da peça, ferramenta, lubrificação, parâmetros de usinagem e condição de fornecimento.</p>
    </details>
    <details>
      <summary>Qual a diferença entre barra trefilada, polida e reendireitada?</summary>
      <p>A barra trefilada passa por trabalho a frio para melhorar controle dimensional e condição superficial. Quando o projeto exige requisitos adicionais de retilineidade ou superfície, podem ser avaliadas etapas de reendireitamento e polimento. Em todo o caso, diâmetro, ovalização, retilineidade, rugosidade, comprimento e tolerância devem seguir o desenho e a especificação do pedido.</p>
    </details>
    <details>
      <summary>Como escolher entre barras BTC, MTC e ATC?</summary>
      <p>O teor de carbono é um dos fatores de seleção. Aços de baixo teor de carbono costumam ser avaliados quando conformabilidade, ductilidade ou soldabilidade têm maior peso. Por outro lado, faixas intermediárias podem equilibrar resistência e processamento. Aços de maior teor de carbono entram em aplicações que exigem maior dureza, resistência ao desgaste ou resposta a tratamento térmico. Além disso, para peças críticas, considere fadiga, usinagem, acabamento e propriedades finais.</p>
    </details>
    <details>
      <summary>O que enviar para uma cotação técnica de barras trefiladas?</summary>
      <p>Informe grau ou especificação do aço, perfil, bitola, comprimento, quantidade, tolerâncias, acabamento, aplicação e requisitos de documentação ou ensaio. Para aço ressulfurado, consulte também o <a href="<?php echo esc_url(home_url('/2026/09/15/7-criterios-para-escolher-fabricante-de-barras-trefiladas-em-aco-11smn37/')); ?>">guia de compra de barras 11SMn37</a>.</p>
    </details>
    <details>
      <summary>A Torcisão entrega barra trefilada com urgência?</summary>
      <p>Sim, quando a bitola e a liga estão em estoque. Informe a data necessária na cotação para que a equipe confirme o prazo. Itens reendireitados e polidos passam por etapas adicionais e levam mais tempo.</p>
    </details>
    <details>
      <summary>Dá para pedir várias bitolas e comprimentos no mesmo pedido?</summary>
      <p>Sim. A Torcisão fabrica barras redondas BTC, MTC, ATC e 11SMn37 em várias bitolas, e o pedido pode reunir medidas diferentes, com lote mínimo de 500 kg por bitola.</p>
    </details>
    <details>
      <summary>Onde comprar barra trefilada 11SMn37 no Brasil?</summary>
      <p>A Torcisão fabrica e fornece barras trefiladas em aço ressulfurado 11SMn37 para clientes industriais. A empresa está localizada em São Paulo e atende demandas B2B em diferentes regiões. Na linha 11SMn37, trabalha com perfil redondo e bitolas de 4,76 mm a 15,88 mm. Por fim, tolerância, acabamento, quantidade, disponibilidade e prazo são confirmados em cada cotação.</p>
    </details>
    <details>
      <summary>Existe barra 11SMn37 a pronta entrega?</summary>
      <p>Estoque industrial é dinâmico. Por isso, a Torcisão verifica a disponibilidade real da bitola, acabamento e quantidade no momento da consulta. Sempre que o prazo for crítico, informe isso já na cotação.</p>
    </details>
    <details>
      <summary>Qual o prazo de entrega de barras trefiladas para pedidos urgentes?</summary>
      <p>O prazo é confirmado em cada proposta e depende da disponibilidade em estoque, do acabamento e da programação da linha; barras reendireitadas e polidas passam por etapas adicionais. Para pedidos urgentes, informe bitola, aço, acabamento, quantidade e a data necessária: a equipe verifica o estoque e avalia uma condição de atendimento prioritário.</p>
    </details>
    <details>
      <summary>Qual o lote mínimo para comprar barra trefilada direto da fábrica?</summary>
      <p>O lote mínimo é de 500 kg por bitola.</p>
    </details>
    <details>
      <summary>Quais aplicações usam barras trefiladas?</summary>
      <p>Barras trefiladas podem ser avaliadas para pinos, pistões, bujões, válvulas, porcas, componentes automotivos e itens de sistemas hidráulicos e pneumáticos. De todo modo, o aço e a condição de fornecimento devem acompanhar os requisitos mecânicos, de usinagem e acabamento da peça.</p>
    </details>
    <details>
      <summary>Como comparar custo-benefício entre fabricantes?</summary>
      <p>Além do preço por quilograma, compare tolerância, repetibilidade dimensional, acabamento, usinabilidade, prazo, logística, suporte e risco de retrabalho. Em contratos recorrentes, estabilidade de fornecimento pode ter impacto maior no custo total do que uma pequena diferença no preço unitário.</p>
    </details>
    <details>
      <summary>Como solicitar uma cotação rápida de barras trefiladas?</summary>
      <p>Informe aço, perfil, bitola, comprimento, quantidade, tolerância, acabamento, aplicação e local de entrega. Se houver laudo, ensaio ou tratamento específico, inclua o requisito desde o início.</p>
    </details>
    <details>
      <summary>Fornecedor direto ou distribuidor: o que avaliar?</summary>
      <p>Na compra direta de fabricante, confirme capacidade de atender à especificação, estabilidade do processo, documentação, prazo e suporte pós-venda. Para fornecimentos recorrentes, considere também continuidade, logística e tratamento de não conformidades.</p>
    </details>
  </div>
</div><?php endif; ?></div></section>

  <?php if (function_exists('torcisao_seo_application_links')) torcisao_seo_application_links('barra'); ?>
  <?php if (function_exists('torcisao_seo_related_posts')) torcisao_seo_related_posts('barra'); ?>
  <section class="hf-section hf-quality-section"><div class="hf-wrap"><div class="hf-quality-card"><div class="hf-quality-copy"><div class="hf-quality-icon"><i class="bi bi-patch-check-fill"></i></div><div><h3>Qualidade Torcisão</h3><p>Consulte o certificado de qualidade e valide com nossa equipe qualquer requisito específico do seu projeto.</p></div></div><div class="hf-quality-actions"><a class="hf-btn hf-btn-secondary" href="<?php echo esc_url($bf_iso); ?>" target="_blank" rel="noopener">Ver certificado ISO</a></div></div></div></section>

  <section class="hf-cta"><div class="hf-wrap"><div class="hf-cta-box"><div class="hf-cta-copy"><span class="hf-section-kicker">Suporte técnico e comercial</span><h2>Precisa confirmar qual barra deve entrar na avaliação?</h2><p>Use o Theo para organizar a necessidade ou fale diretamente com a equipe Torcisão para validar especificação e cotação.</p></div><div class="hf-cta-side"><div class="hf-theo-card"><img class="hf-theo-avatar" src="https://torcisao.com.br/wp-content/uploads/2026/09/Perfil_Theo_Torcisao.png" alt="Theo, assistente da Torcisão" width="410" height="420"><div class="hf-theo-copy"><small>Assistente Torcisão</small><strong>Theo</strong><span>Aplicação, produto e próximos passos</span></div></div><div class="hf-cta-actions"><button type="button" class="hf-btn hf-btn-primary" id="bfAssistantOpenBottom"><i class="bi bi-stars"></i> Consultar o Theo</button><button type="button" class="hf-btn hf-btn-secondary js-bf-quote" data-analytics-origin="barra_cta_final" data-analytics-product="barra_trefilada">Solicitar cotação</button></div></div></div></div></section>
</main>

<div class="hf-lightbox" id="bfLightbox" aria-hidden="true"><button type="button" class="hf-lightbox-close" aria-label="Fechar">×</button><img id="bfLightboxImage" alt=""></div>
<div class="hf-assistant" id="bfAssistant" aria-hidden="true"><div class="hf-assistant-dialog" role="dialog" aria-modal="true" aria-labelledby="bfAssistantTitle"><div class="hf-assistant-head"><div class="hf-assistant-identity"><img class="hf-assistant-avatar" src="https://torcisao.com.br/wp-content/uploads/2026/09/Perfil_Theo_Torcisao.png" alt="Theo" width="410" height="420"><div><small>Assistente de aplicação</small><h3 id="bfAssistantTitle">Theo</h3><p>Use a escolha rápida ou descreva a peça e o processo para organizar as opções Torcisão.</p></div></div><button type="button" class="hf-assistant-close" aria-label="Fechar">×</button></div><div class="hf-assistant-body"><div class="hf-manual-block"><div class="hf-manual-head"><strong>Prefere escolher manualmente?</strong><small>Selecione uma opção para ver os principais dados antes de falar com a equipe.</small></div><div class="hf-manual-controls"><select class="hf-manual-select" id="bfManualSelect"><option value="btc">Baixo Carbono · 1004 a 1020</option><option value="mtc">Médio Carbono · 1035 a 1045</option><option value="atc">Alto Carbono · 1050</option><option value="ressulfurado">Aço Ressulfurado</option></select><button type="button" class="hf-manual-action" id="bfManualAction">Ver opção</button></div><div class="hf-manual-result" id="bfManualResult"></div></div><div class="hf-assistant-divider">ou descreva a aplicação</div><div class="hf-theo-chat-title"><img src="https://torcisao.com.br/wp-content/uploads/2026/09/Perfil_Theo_Torcisao.png" alt="" width="410" height="420"><div><strong>Converse com o Theo</strong><small>Respostas baseadas nas informações Torcisão</small></div></div><div class="hf-chat" id="bfChat" aria-live="polite"><div class="hf-msg assistant">Descreva a peça, aplicação, bitola, quantidade ou requisito que você precisa avaliar. Eu organizo as opções Torcisão sem inventar especificações.</div></div></div><div class="hf-assistant-compose"><input class="hf-assistant-input" id="bfAssistantInput" type="text" maxlength="600" placeholder="Ex.: preciso fabricar pinos de..." aria-label="Mensagem para o Theo"><button type="button" class="hf-assistant-send" id="bfAssistantSend" aria-label="Enviar"><i class="bi bi-arrow-up"></i></button></div></div></div>

<button type="button" class="btn-cta-mobile" id="bfQuoteTab" data-analytics-origin="barra_aba_cotacao" data-analytics-product="barra_trefilada" aria-label="Solicitar cotação"><i class="bi bi-chat-dots-fill"></i><span class="btn-cta-mobile-label">Solicitar cotação</span></button>
<div class="hf-quote-drawer" id="bfQuoteDrawer" aria-hidden="true"><div class="hf-quote-panel"><div class="hf-quote-head"><div><small>COTAÇÃO</small><h3>Solicite seu orçamento</h3></div><button type="button" class="hf-quote-close" aria-label="Fechar">×</button></div><div id="bfQuoteForm" data-analytics-origin="barra_aba_cotacao" data-analytics-product="barra_trefilada"></div></div></div>
<script>window.TORCISAO_BARRA_PAGE=<?php echo wp_json_encode(['rest'=>esc_url_raw(rest_url('torcisao/v1/application-assistant')),'formId'=>'7032f62e-b2f6-486a-8db7-bd2822b5db93','portalId'=>'50818463']); ?>;</script>
<script defer src="<?php echo esc_url($bf_assets . '/assets/torcisao-barra-family.js'); ?>?v=20261216-1"></script>
