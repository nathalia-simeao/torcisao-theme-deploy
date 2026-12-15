<?php
/**
 * Mapa do rodapé sob demanda · 2026-12
 *
 * O footer.php traz um botão (.tor-footer-map-facade) no lugar do iframe do Google Maps.
 * O iframe é criado quando o mapa está quase na tela (IntersectionObserver), ou no clique,
 * e só depois que o rodapé tem largura de verdade, o que evita o mapa cortado numa faixa.
 */
if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    echo '<style id="torcisao-footer-map">'
        . '.tor-footer-map{position:relative}'
        . '.tor-footer-map-facade{position:absolute;inset:0;width:100%;height:100%;display:grid;place-content:center;justify-items:center;gap:12px;padding:0;border:0;cursor:pointer;color:#2b2d31;'
        . 'background-color:#ebe7e1;background-image:linear-gradient(rgba(255,255,255,.55) 2px,transparent 2px),linear-gradient(90deg,rgba(255,255,255,.55) 2px,transparent 2px),linear-gradient(32deg,transparent 46%,rgba(255,255,255,.9) 46%,rgba(255,255,255,.9) 54%,transparent 54%);background-size:44px 44px,44px 44px,100% 100%}'
        . '.tor-footer-map-pin{width:46px;height:46px;display:grid;place-items:center;border-radius:50%;background:#ef7b30;color:#fff;font-size:1.25rem;box-shadow:0 10px 24px rgba(239,123,48,.35)}'
        . '.tor-footer-map-cta{padding:8px 14px;border-radius:999px;background:#fff;font:700 .78rem/1 Montserrat,sans-serif;box-shadow:0 4px 14px rgba(0,0,0,.12)}'
        . '.tor-footer-map-facade:hover .tor-footer-map-cta,.tor-footer-map-facade:focus-visible .tor-footer-map-cta{background:#ef7b30;color:#fff}'
        . '.tor-footer-map-facade:focus-visible{outline:3px solid #ef7b30;outline-offset:-3px}'
        . '.tor-footer-map.is-loading .tor-footer-map-cta:after{content:"…"}'
        . '.tor-footer-map iframe{position:absolute;inset:0;width:100%!important;height:100%!important}'
        . "</style>\n";
}, 40);

add_action('wp_footer', function () {
    ?>
<script>(function(){
var f=document.querySelector('.tor-footer-map-facade');if(!f)return;
var box=f.parentNode,done=false;
function load(){
  if(done)return;
  if(box.getBoundingClientRect().width<120){setTimeout(load,250);return;}
  done=true;box.classList.add('is-loading');
  var i=document.createElement('iframe');
  i.title='Localização da Torcisão Trefilados';i.src=f.getAttribute('data-map-src');
  i.referrerPolicy='no-referrer-when-downgrade';i.allowFullscreen=true;
  i.addEventListener('load',function(){box.classList.remove('is-loading');f.remove();});
  box.insertBefore(i,f);
}
f.addEventListener('click',load);
if('IntersectionObserver' in window){
  var io=new IntersectionObserver(function(es){if(es.some(function(e){return e.isIntersecting;})){io.disconnect();setTimeout(load,150);}},{rootMargin:'200px 0px'});
  io.observe(box);
}
})();</script>
    <?php
}, 40);
