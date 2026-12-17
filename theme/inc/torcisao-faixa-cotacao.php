<?php
/**
 * Faixa de cotação acima do cabeçalho · 2026-12
 *
 * Uma faixa fina no topo de todas as páginas, antes do cabeçalho:
 *   [ícones] Centenas de empresas já escolheram a Torcisão Trefilados este ano | ● Dê o próximo passo e faça sua cotação agora mesmo      Fazer cotação ›
 *
 * - A faixa fica no fluxo da página: ao rolar ela sobe e some, e o cabeçalho fixo
 *   sobe junto até encostar no topo (igual ao exemplo de referência).
 * - O botão abre o formulário de cotação da home (HubSpot). Em páginas com uma
 *   seção #cotacao, rola até ela. Nas demais, leva para a home e abre o formulário.
 * - Textos em português, inglês e espanhol, conforme o idioma da página.
 * - Para desligar, troque TORCISAO_FAIXA_COTACAO_ATIVA para false.
 */
if (!defined('ABSPATH')) exit;

if (!defined('TORCISAO_FAIXA_COTACAO_ATIVA')) define('TORCISAO_FAIXA_COTACAO_ATIVA', true);

function torcisao_faixa_cotacao_ativa() {
    if (!TORCISAO_FAIXA_COTACAO_ATIVA || is_admin()) return false;
    return (bool) apply_filters('torcisao_faixa_cotacao_ativa', true);
}

function torcisao_faixa_cotacao_textos($lang) {
    $t = [
        'pt' => [
            'prova'  => 'Centenas de empresas já escolheram a <strong>Torcisão Trefilados</strong> este ano',
            'chamada'=> 'Dê o próximo passo e faça sua cotação <strong>agora mesmo</strong>',
            'curta'  => 'Faça sua cotação <strong>agora mesmo</strong>',
            'botao'  => 'Fazer cotação',
            'aria'   => 'Faixa de cotação',
        ],
        'en' => [
            'prova'  => 'Hundreds of companies chose <strong>Torcisão Trefilados</strong> this year',
            'chamada'=> 'Take the next step and request your quote <strong>right now</strong>',
            'curta'  => 'Request your quote <strong>right now</strong>',
            'botao'  => 'Request a quote',
            'aria'   => 'Quote bar',
        ],
        'es' => [
            'prova'  => 'Cientos de empresas ya eligieron <strong>Torcisão Trefilados</strong> este año',
            'chamada'=> 'Da el próximo paso y solicita tu cotización <strong>ahora mismo</strong>',
            'curta'  => 'Solicita tu cotización <strong>ahora mismo</strong>',
            'botao'  => 'Solicitar cotización',
            'aria'   => 'Barra de cotización',
        ],
    ];
    return $t[$lang] ?? $t['pt'];
}

add_action('wp_head', function () {
    if (!torcisao_faixa_cotacao_ativa()) return;
    ?>
<style id="torcisao-faixa-cotacao">
:root{--tfc-h:44px}
@media (max-width:991.98px){:root{--tfc-h:40px}}
/* A faixa empurra a página pelo <html>, somando-se ao recuo que cada página já tinha
   (home 18px, blog e páginas internas a altura do cabeçalho). Antes, trocar o padding
   do body por um valor fixo fazia o cabeçalho cobrir o começo das páginas internas. */
html.tfc-html,html:has(> body.tfc-on){padding-top:var(--tfc-h)}
body.tfc-on .tor-header{top:var(--tfc-top,var(--tfc-h))!important}
.tfc{position:absolute;z-index:1036;top:0;left:0;right:0;height:var(--tfc-h);overflow:hidden;color:#fff;font-family:'Montserrat',sans-serif;
  background:linear-gradient(90deg,#141518 0%,#24262b 38%,#a6481a 78%,#ef7b30 100%)}
/* Logada no WordPress: a barra preta de administração fica por cima. A faixa começa logo abaixo dela. */
body.admin-bar .tfc{top:32px}
@media (max-width:782px){body.admin-bar .tfc{top:46px}}
.tfc::after{content:"";position:absolute;inset:0;pointer-events:none;background:linear-gradient(90deg,transparent 55%,rgba(255,255,255,.10));}
.tfc-in{position:relative;z-index:1;height:100%;display:flex;align-items:center;gap:22px;max-width:1440px;margin:0 auto;padding:0 clamp(16px,4vw,72px)}
.tfc-prova{display:flex;align-items:center;gap:12px;min-width:0;white-space:nowrap}
.tfc-icones{display:flex;flex:0 0 auto}
.tfc-icones span{width:28px;height:28px;display:grid;place-items:center;border-radius:50%;border:2px solid #1c1d21;background:#fff;color:#ef7b30;font-size:.8rem;line-height:1}
.tfc-icones svg{width:14px;height:14px;display:block}
.tfc-icones span+span{margin-left:-9px}
.tfc-icones span:nth-child(2){background:#ef7b30;color:#fff}
.tfc-icones span:nth-child(3){background:#2f3137;color:#fff}
.tfc-txt{font-size:.78rem;font-weight:500;letter-spacing:.005em;overflow:hidden;text-overflow:ellipsis}
.tfc-txt strong{font-weight:800}
.tfc-sep{width:1px;height:24px;flex:0 0 1px;background:rgba(255,255,255,.35)}
.tfc-chamada{display:flex;align-items:center;gap:9px;min-width:0;white-space:nowrap}
.tfc-vivo{position:relative;width:9px;height:9px;flex:0 0 9px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 0 rgba(34,197,94,.7);animation:tfcPulso 1.8s ease-out infinite}
@keyframes tfcPulso{0%{box-shadow:0 0 0 0 rgba(34,197,94,.65)}70%{box-shadow:0 0 0 8px rgba(34,197,94,0)}100%{box-shadow:0 0 0 0 rgba(34,197,94,0)}}
.tfc-curta{display:none}
.tfc-botao{margin-left:auto;flex:0 0 auto;display:inline-flex;align-items:center;gap:8px;height:30px;padding:0 6px 0 14px;border:1px solid rgba(255,255,255,.55);border-radius:999px;background:rgba(255,255,255,.08);color:#fff!important;font:800 .76rem/1 'Montserrat',sans-serif;text-decoration:none!important;white-space:nowrap;cursor:pointer;transition:background .18s ease,color .18s ease,border-color .18s ease}
.tfc-botao i{width:20px;height:20px;display:grid;place-items:center;border-radius:50%;background:#fff;color:#ef7b30;font-size:.7rem;font-style:normal;transition:transform .18s ease}
.tfc-botao:hover,.tfc-botao:focus-visible{background:#fff;color:#c9611e!important;border-color:#fff}
.tfc-botao:hover i,.tfc-botao:focus-visible i{transform:translateX(2px);background:#ef7b30;color:#fff}
.tfc-botao:focus-visible{outline:2px solid #fff;outline-offset:2px}
@media (max-width:1180px){.tfc-prova .tfc-txt{max-width:34vw}}
@media (max-width:991.98px){
  .tfc-in{gap:10px;padding:0 12px}
  .tfc-prova,.tfc-sep{display:none}
  .tfc-chamada .tfc-longa{display:none}
  .tfc-curta{display:inline}
  .tfc-txt{font-size:.72rem}
  .tfc-botao{height:28px;padding:0 4px 0 11px;font-size:.7rem}
  .tfc-botao i{width:19px;height:19px}
}
@media (max-width:380px){.tfc-chamada .tfc-txt{font-size:.66rem}.tfc-botao span{display:none}.tfc-botao{padding:0 4px}}
@media (prefers-reduced-motion:reduce){.tfc-vivo{animation:none}}
@media print{.tfc{display:none}html.tfc-html,html:has(> body.tfc-on){padding-top:0}}
</style>
    <?php
}, 20);

add_filter('body_class', function ($classes) {
    if (torcisao_faixa_cotacao_ativa()) $classes[] = 'tfc-on';
    return $classes;
});

add_action('wp_body_open', function () {
    if (!torcisao_faixa_cotacao_ativa()) return;
    $lang = function_exists('torcisao_request_language') ? torcisao_request_language() : 'pt';
    $t = torcisao_faixa_cotacao_textos($lang);
    $home = $lang === 'pt' ? home_url('/') : home_url('/' . $lang . '/');
    $destino = add_query_arg('cotacao', '1', $home);
    $permitidas = ['strong' => []];
    ?>
<div class="tfc" id="torFaixaCotacao" role="region" aria-label="<?php echo esc_attr($t['aria']); ?>">
  <div class="tfc-in">
    <div class="tfc-prova">
      <span class="tfc-icones" aria-hidden="true"><span><svg viewBox="0 0 24 24"><path fill="currentColor" d="M13 2 4 14h6l-1 8 9-12h-6z"/></svg></span><span><svg viewBox="0 0 24 24"><path fill="currentColor" d="M4 21V5l8-3v6l8 3v10h-6v-4h-4v4zM7 8v2h2V8zm0 4v2h2v-2zm8 2v2h2v-2z"/></svg></span><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="12" r="3.2"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3M5.3 5.3l2.1 2.1M16.6 16.6l2.1 2.1M5.3 18.7l2.1-2.1M16.6 7.4l2.1-2.1" stroke-linecap="round"/></svg></span></span>
      <span class="tfc-txt"><?php echo wp_kses($t['prova'], $permitidas); ?></span>
    </div>
    <span class="tfc-sep" aria-hidden="true"></span>
    <div class="tfc-chamada">
      <span class="tfc-vivo" aria-hidden="true"></span>
      <span class="tfc-txt"><span class="tfc-longa"><?php echo wp_kses($t['chamada'], $permitidas); ?></span><span class="tfc-curta"><?php echo wp_kses($t['curta'], $permitidas); ?></span></span>
    </div>
    <a class="tfc-botao" id="torFaixaCotacaoBotao" href="<?php echo esc_url($destino); ?>" data-origin="faixa_topo_cotacao"><span><?php echo esc_html($t['botao']); ?></span><i aria-hidden="true">›</i></a>
  </div>
</div>
<script>/* Faixa de cotação (inc/torcisao-faixa-cotacao.php) */
(function(){var f=document.getElementById('torFaixaCotacao');if(!f)return;var r=document.documentElement,raf=0;r.classList.add('tfc-html');
/* O cabeçalho encosta no fim da faixa (ou da barra de administração, se a pessoa estiver logada) */
function fim(el){return el?Math.max(0,el.getBoundingClientRect().bottom):0}
function pos(){raf=0;r.style.setProperty('--tfc-top',Math.round(Math.max(fim(f),fim(document.getElementById('wpadminbar'))))+'px')}
function agendar(){if(!raf)raf=requestAnimationFrame(pos)}
pos();window.addEventListener('scroll',agendar,{passive:true});window.addEventListener('resize',agendar);
function track(){window.dataLayer=window.dataLayer||[];window.dataLayer.push({event:'quote_bar_click',origin:'faixa_topo_cotacao'})}
function abrir(){var aba=document.getElementById('homeQuoteTab');if(aba&&document.getElementById('homeQuoteDrawer')){var d=document.getElementById('homeQuoteDrawer');if(!d.classList.contains('is-open'))aba.click();return true}
var sec=document.getElementById('cotacao');if(sec){sec.scrollIntoView({behavior:'smooth',block:'start'});return true}return false}
document.getElementById('torFaixaCotacaoBotao').addEventListener('click',function(e){track();if(abrir())e.preventDefault()});
/* Chegou pela faixa de outra página (?cotacao=1): abre o formulário da home quando ele estiver pronto */
try{var q=new URLSearchParams(location.search);if(q.get('cotacao')==='1'){var n=0,limpar=function(){try{q.delete('cotacao');var s=q.toString();history.replaceState(null,'',location.pathname+(s?'?'+s:'')+location.hash)}catch(e){}};
var t=function(){var d=document.getElementById('homeQuoteDrawer');if(d&&d.classList.contains('is-open')){limpar();return}if(!d&&abrir()){limpar();return}if(d)abrir();if(++n<20)setTimeout(t,250);else limpar()};
if(document.readyState==='complete')t();else window.addEventListener('load',t)}}catch(e){}
})();
</script>
    <?php
}, 2);
