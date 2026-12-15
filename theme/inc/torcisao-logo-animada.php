<?php
/**
 * Logo do cabeçalho animada · 2026-12
 *
 * Igual à assinatura de e-mail: um fio laranja entra pela esquerda e desenha o
 * contorno do símbolo, o símbolo se preenche e o nome TORCISÃO / TREFILADOS
 * aparece da esquerda para a direita.
 *
 * - Toca uma vez por visita (na primeira página aberta) e de novo quando o mouse
 *   passa por cima da logo. Para tocar em toda página, troque UMA_VEZ_POR_VISITA
 *   para false no script de header.php.
 * - Fora da animação a logo é exatamente a de antes (as mesmas imagens 1.png e
 *   2.png, no mesmo tamanho e lugar), clara ou escura conforme o tema.
 * - Com "reduzir movimento" ligado no sistema, a logo fica parada.
 * - O contorno (viewBox 1000 x 250) foi tirado da própria imagem da logo.
 */
if (!defined('ABSPATH')) exit;

function torcisao_logo_animada_css() {
    ?>
<style id="torcisao-logo-animada">
html .tor-header .tor-logo.tor-logo--animada{position:relative!important}
.tor-logo-anim{position:absolute;inset:0;display:none;pointer-events:none}
html .tor-header .tor-logo.tor-logo--animada.is-tocando{background-image:none!important}
.tor-logo--animada.is-tocando .tor-logo-anim{display:block}
.tor-logo-anim>span,.tor-logo-anim>svg{position:absolute;inset:0;width:100%;height:100%}
.tor-logo-anim>span{background:url('https://torcisao.com.br/wp-content/uploads/2026/08/1.png') left center/contain no-repeat}
html[data-bs-theme="dark"] .tor-logo-anim>span{background-image:url('https://torcisao.com.br/wp-content/uploads/2026/08/2.png')}
.tor-logo-anim svg{overflow:visible;filter:drop-shadow(0 0 2px rgba(245,123,56,.95)) drop-shadow(0 0 6px rgba(245,123,56,.55))}
.tor-logo-fio{fill:none;stroke:#F57B38;stroke-width:8;stroke-linejoin:round;stroke-linecap:round;stroke-dasharray:1 1;stroke-dashoffset:1}
.tor-logo-simbolo{clip-path:inset(0 70% 0 0);opacity:0}
.tor-logo-nome{clip-path:inset(0 70.5% 0 29.5%);opacity:0}
.is-tocando .tor-logo-fio{animation:torLogoFio 1.15s cubic-bezier(.45,.05,.35,1) forwards,torLogoSome .35s ease 1.15s forwards}
.is-tocando .tor-logo-simbolo{animation:torLogoSimbolo .45s ease-out 1s forwards}
.is-tocando .tor-logo-nome{animation:torLogoNome .9s cubic-bezier(.3,.7,.3,1) 1.3s forwards}
@keyframes torLogoFio{to{stroke-dashoffset:0}}
@keyframes torLogoSome{to{opacity:0}}
@keyframes torLogoSimbolo{0%{opacity:0;transform:scale(.96);transform-origin:12% 50%}100%{opacity:1;transform:none;transform-origin:12% 50%}}
@keyframes torLogoNome{0%{opacity:.2;clip-path:inset(0 70.5% 0 29.5%);filter:blur(3px)}35%{opacity:1}100%{opacity:1;clip-path:inset(0 0 0 29.5%);filter:blur(0)}}
@media (prefers-reduced-motion:reduce){
  html .tor-header .tor-logo.tor-logo--animada.is-tocando{background-image:url('https://torcisao.com.br/wp-content/uploads/2026/08/1.png')!important}
  html[data-bs-theme="dark"] .tor-header .tor-logo.tor-logo--animada.is-tocando{background-image:url('https://torcisao.com.br/wp-content/uploads/2026/08/2.png')!important}
  .tor-logo--animada.is-tocando .tor-logo-anim{display:none}
}
</style>
    <?php
}
add_action('wp_head', 'torcisao_logo_animada_css', 120);
