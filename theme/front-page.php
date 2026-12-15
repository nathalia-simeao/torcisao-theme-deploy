<?php
/**
 * Home Torcisão Trefilados
 * Separada das páginas de produto. Haste aparece aqui apenas como uma das linhas do portfólio.
 */
get_header();
$home_lang = function_exists('torcisao_request_language') ? torcisao_request_language() : (function_exists('pll_current_language') ? pll_current_language('slug') : 'pt');
if (!in_array($home_lang, ['pt','en','es'], true)) $home_lang = 'pt';
$home_blog_url = function_exists('torcisao_page_url') ? torcisao_page_url('blog', $home_lang) : home_url('/blog/');
$home_assets = get_template_directory_uri();
?>
<main class="th-home" id="home">
  <?php
  $hero_img = $home_assets . '/assets/hero/';
  $hero_url = function ($key, $fallback) use ($home_lang) {
    return function_exists('torcisao_page_url') ? torcisao_page_url($key, $home_lang) : home_url($fallback);
  };
  $hero_t = [
    'pt' => ['eyebrow'=>'O aço que move o seu projeto','quote'=>'Faça uma cotação','nav'=>'Linhas de produto','slides'=>[
      ['key'=>'barra','url'=>'/barra-trefilada/','img'=>'barra-polida','w'=>900,'h'=>731,'t1'=>'Barras','t2'=>'trefiladas','p'=>'Precisão dimensional para usinagem, eixos e peças técnicas, em aço baixo, médio e alto carbono.','cta'=>'Conhecer as barras','tab'=>'Barras','tabs'=>'Trefiladas','c1'=>['Linhas','BTC · MTC · ATC'],'c2'=>['Tolerância','h9 · h10 · h11']],
      ['key'=>'haste','url'=>'/haste-de-aterramento/','img'=>'haste-feixe','w'=>900,'h'=>605,'t1'=>'Hastes de','t2'=>'aterramento','p'=>'Hastes para sistemas de aterramento elétrico, com opções de alta e baixa camada e conectores.','cta'=>'Conhecer as hastes','tab'=>'Hastes','tabs'=>'Aterramento','c1'=>['Camada','Alta e baixa'],'c2'=>['Linha completa','Hastes e conectores']],
      ['key'=>'arame','url'=>'/arame-trefilado/','img'=>'arame-spider','w'=>650,'h'=>900,'t1'=>'Arames','t2'=>'trefilados','p'=>'Arames em aço baixo, médio e alto carbono, fornecidos em rolo ou em spider.','cta'=>'Conhecer os arames','tab'=>'Arames','tabs'=>'Trefilados','c1'=>['Linhas','BTC · MTC · ATC'],'c2'=>['Formato','Rolo e spider']],
    ]],
    'en' => ['eyebrow'=>'The steel that moves your project','quote'=>'Request a quote','nav'=>'Product lines','slides'=>[
      ['key'=>'barra','url'=>'/barra-trefilada/','img'=>'barra-polida','w'=>900,'h'=>731,'t1'=>'Cold drawn','t2'=>'bars','p'=>'Dimensional precision for machining, shafts and technical parts, in low, medium and high carbon steel.','cta'=>'See the bars','tab'=>'Bars','tabs'=>'Cold drawn','c1'=>['Lines','BTC · MTC · ATC'],'c2'=>['Tolerance','h9 · h10 · h11']],
      ['key'=>'haste','url'=>'/haste-de-aterramento/','img'=>'haste-feixe','w'=>900,'h'=>605,'t1'=>'Grounding','t2'=>'rods','p'=>'Rods for electrical grounding systems, with high and low coating options and connectors.','cta'=>'See the rods','tab'=>'Rods','tabs'=>'Grounding','c1'=>['Coating','High and low'],'c2'=>['Full line','Rods and connectors']],
      ['key'=>'arame','url'=>'/arame-trefilado/','img'=>'arame-spider','w'=>650,'h'=>900,'t1'=>'Drawn','t2'=>'wire','p'=>'Low, medium and high carbon steel wire, supplied in coils or on spiders.','cta'=>'See the wire','tab'=>'Wire','tabs'=>'Drawn','c1'=>['Lines','BTC · MTC · ATC'],'c2'=>['Format','Coil and spider']],
    ]],
    'es' => ['eyebrow'=>'El acero que mueve su proyecto','quote'=>'Solicitar cotización','nav'=>'Líneas de producto','slides'=>[
      ['key'=>'barra','url'=>'/barra-trefilada/','img'=>'barra-polida','w'=>900,'h'=>731,'t1'=>'Barras','t2'=>'trefiladas','p'=>'Precisión dimensional para mecanizado, ejes y piezas técnicas, en acero de bajo, medio y alto carbono.','cta'=>'Ver las barras','tab'=>'Barras','tabs'=>'Trefiladas','c1'=>['Líneas','BTC · MTC · ATC'],'c2'=>['Tolerancia','h9 · h10 · h11']],
      ['key'=>'haste','url'=>'/haste-de-aterramento/','img'=>'haste-feixe','w'=>900,'h'=>605,'t1'=>'Varillas de','t2'=>'puesta a tierra','p'=>'Varillas para sistemas de puesta a tierra, con opciones de alta y baja capa y conectores.','cta'=>'Ver las varillas','tab'=>'Varillas','tabs'=>'Puesta a tierra','c1'=>['Capa','Alta y baja'],'c2'=>['Línea completa','Varillas y conectores']],
      ['key'=>'arame','url'=>'/arame-trefilado/','img'=>'arame-spider','w'=>650,'h'=>900,'t1'=>'Alambres','t2'=>'trefilados','p'=>'Alambres de acero de bajo, medio y alto carbono, en rollo o en spider.','cta'=>'Ver los alambres','tab'=>'Alambres','tabs'=>'Trefilados','c1'=>['Líneas','BTC · MTC · ATC'],'c2'=>['Formato','Rollo y spider']],
    ]],
  ][$home_lang];
  ?>
  <style id="torcisao-hero-vitrine">
  .tvh{--o:var(--th-orange,#ef7b30);--tvh-ink:#17191c;--tvh-muted:#5d6267;--tvh-line:rgba(23,25,28,.06);--tvh-glass:rgba(255,255,255,.86);--tvh-glass-b:rgba(23,25,28,.10);--tvh-tab:rgba(255,255,255,.7);--tvh-tab-h:#fff;--tvh-btn-l:rgba(23,25,28,.3);--tvh-shadow:rgba(60,30,10,.28);--tvh-dash:rgba(23,25,28,.14);position:relative;color:var(--tvh-ink);font-family:'Montserrat',sans-serif;--tvh-paint:radial-gradient(circle at 72% 46%,rgba(239,123,48,.22),rgba(239,123,48,0) 36%),linear-gradient(120deg,#f4f2ef,#ece8e3 60%,#f2f0ee);background:transparent}
  html[data-bs-theme="dark"] .tvh{--tvh-ink:#fff;--tvh-muted:#b8bcc0;--tvh-line:rgba(255,255,255,.035);--tvh-glass:rgba(20,21,23,.82);--tvh-glass-b:rgba(255,255,255,.14);--tvh-tab:rgba(255,255,255,.05);--tvh-tab-h:rgba(255,255,255,.09);--tvh-btn-l:rgba(255,255,255,.32);--tvh-shadow:rgba(0,0,0,.6);--tvh-dash:rgba(255,255,255,.12);--tvh-paint:radial-gradient(circle at 72% 46%,rgba(239,123,48,.30),rgba(239,123,48,0) 36%),linear-gradient(120deg,#0f1011,#1c1d1f 60%,#141516)}
  /* O conteúdo da home começa 180px abaixo do topo (124px no celular) para não ficar sob o cabeçalho fixo,
     que é mais baixo que isso. O fundo do banner sobe até atrás do cabeçalho para não sobrar faixa vazia. */
  body.home .th-home>.tvh{margin-top:-180px;padding-top:180px}
  @media(max-width:991.98px){body.home .th-home>.tvh{margin-top:-124px;padding-top:124px}}
  /* Fundo do banner (brilho laranja + quadradinhos): sobe por trás do cabeçalho e desce um pouco sobre a seção
     seguinte, sumindo aos poucos, para não haver corte seco entre o banner e o resto da página */
  .tvh-bg{position:absolute;left:0;right:0;top:0;bottom:-180px;pointer-events:none;background:var(--tvh-paint);-webkit-mask-image:linear-gradient(180deg,#000 0,#000 calc(100% - 420px),rgba(0,0,0,.45) calc(100% - 200px),transparent 100%);mask-image:linear-gradient(180deg,#000 0,#000 calc(100% - 420px),rgba(0,0,0,.45) calc(100% - 200px),transparent 100%)}
  html body.home .th-home>.tvh~.th-tools{position:relative;z-index:1;border-top:0!important}
  /* Cabeçalho transparente enquanto a página está no topo; ao rolar, volta o fundo normal */
  html.tvh-at-top body.home .tor-header:not(.is-compact),html.tvh-at-top[data-bs-theme="dark"] body.home .tor-header:not(.is-compact){background:transparent!important;border-bottom-color:transparent!important;box-shadow:none!important;-webkit-backdrop-filter:none!important;backdrop-filter:none!important}
  body.home .tor-header{transition:height .32s cubic-bezier(.22,.61,.36,1),background-color .3s ease,border-color .3s ease,box-shadow .3s ease!important}
  .tvh-grid{position:absolute;inset:0;pointer-events:none;background-image:linear-gradient(var(--tvh-line) 1px,transparent 1px),linear-gradient(90deg,var(--tvh-line) 1px,transparent 1px);background-size:64px 64px;-webkit-mask-image:linear-gradient(90deg,transparent,#000 55%);mask-image:linear-gradient(90deg,transparent,#000 55%)}
  .tvh-slides{position:relative;display:grid}
  .tvh-slide{grid-area:1/1;max-width:1240px;width:100%;margin:0 auto;padding:0 40px;min-height:clamp(470px,40vw,560px);display:grid;grid-template-columns:1fr 1.05fr;align-items:center;gap:20px;opacity:0;visibility:hidden;transition:opacity .7s ease,visibility 0s linear .7s}
  .tvh-slide.is-active{opacity:1;visibility:visible;transition:opacity .7s ease}
  .tvh-copy{padding:30px 0 100px}
  .tvh-eb{display:flex;gap:12px;align-items:center;color:var(--o);font-weight:700;font-size:13px;letter-spacing:.16em;text-transform:uppercase}.tvh-eb:before{content:"";width:28px;height:2px;background:var(--o)}
  .tvh h1,.tvh h2{margin:18px 0;font-size:clamp(2.5rem,4.6vw,4.2rem);line-height:1;font-weight:800;letter-spacing:-.04em;color:var(--tvh-ink)}
  .tvh h1 span,.tvh h2 span{display:block;color:var(--o)}
  .tvh-copy p{margin:0;max-width:470px;color:var(--tvh-muted);font-size:clamp(1rem,1.2vw,1.08rem);line-height:1.6}
  .tvh-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:28px}
  .tvh-btn{display:inline-flex;align-items:center;gap:8px;padding:15px 26px;border-radius:999px;font:700 14px/1 'Montserrat',sans-serif;text-decoration:none;cursor:pointer;transition:transform .2s ease,background .2s ease,border-color .2s ease}
  .tvh-btn:hover{transform:translateY(-2px)}
  .tvh-btn-o{background:var(--o);color:#fff;border:1.5px solid var(--o)}.tvh-btn-o:hover{background:var(--th-orange-dark,#c9611e);border-color:var(--th-orange-dark,#c9611e);color:#fff}
  .tvh-btn-l{background:transparent;color:var(--tvh-ink);border:1.5px solid var(--tvh-btn-l)}.tvh-btn-l:hover{border-color:var(--tvh-ink);color:var(--tvh-ink)}
  .tvh-stage{position:relative;align-self:stretch;min-height:420px}
  /* Círculos: o laranja gira devagar com um trecho mais forte (um "cometa"); o pontilhado gira ao contrário com um ponto laranja em órbita */
  .tvh-ring{position:absolute;left:50%;top:46%;width:min(440px,80%);aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;border:2px solid rgba(239,123,48,.38);animation:tvhSpin 26s linear infinite}
  .tvh-ring:after{content:"";position:absolute;inset:-2px;border-radius:50%;border:2px solid transparent;border-top-color:var(--o);border-right-color:rgba(239,123,48,.7);filter:drop-shadow(0 0 6px rgba(239,123,48,.55))}
  .tvh-ring+.tvh-ring{width:min(530px,96%);border:1px dashed var(--tvh-dash);animation:tvhSpinBack 60s linear infinite}
  .tvh-ring+.tvh-ring:after{inset:auto;left:50%;top:-5px;width:9px;height:9px;margin-left:-4.5px;border:0;background:var(--o);box-shadow:0 0 0 4px rgba(239,123,48,.18),0 0 14px rgba(239,123,48,.7);filter:none}
  @keyframes tvhSpin{from{transform:translate(-50%,-50%) rotate(0)}to{transform:translate(-50%,-50%) rotate(360deg)}}
  @keyframes tvhSpinBack{from{transform:translate(-50%,-50%) rotate(0)}to{transform:translate(-50%,-50%) rotate(-360deg)}}
  .tvh-stage:before{content:"";position:absolute;left:50%;top:46%;width:min(380px,70%);aspect-ratio:1;transform:translate(-50%,-50%);border-radius:50%;background:radial-gradient(circle,rgba(239,123,48,.22),rgba(239,123,48,0) 68%);animation:tvhGlow 6s ease-in-out infinite;pointer-events:none}
  @keyframes tvhGlow{0%,100%{opacity:.55;transform:translate(-50%,-50%) scale(.92)}50%{opacity:1;transform:translate(-50%,-50%) scale(1.06)}}
  /* Produto: entra com leve zoom e, com o mouse por cima, inclina em 3D com sombra e brilho que acompanham o cursor */
  .tvh-prod{--rx:0deg;--ry:0deg;--tx:0px;--ty:0px;--sx:0px;--sy:36px;--lx:50%;--ly:30%;--sheen:0;position:absolute;left:50%;top:46%;transform:translate(-50%,-50%) scale(.94);transition:transform 1.2s ease;filter:drop-shadow(var(--sx) var(--sy) 36px var(--tvh-shadow))}
  .tvh-slide.is-active .tvh-prod{transform:translate(-50%,-50%) scale(1)}
  .tvh-prod-in{position:relative;display:block;transform:perspective(1100px) rotateX(var(--rx)) rotateY(var(--ry)) translate3d(var(--tx),var(--ty),0);transform-style:preserve-3d;transition:transform .5s cubic-bezier(.22,.61,.36,1)}
  .tvh-prod.is-tilting .tvh-prod-in{transition:transform .12s ease-out}
  .tvh-prod img{display:block;width:100%;height:auto}
  .tvh-prod-in:after{content:"";position:absolute;inset:0;pointer-events:none;opacity:var(--sheen);transition:opacity .3s ease;background:radial-gradient(circle at var(--lx) var(--ly),rgba(255,255,255,.55),rgba(255,255,255,0) 42%);mix-blend-mode:soft-light;-webkit-mask:var(--tvh-mask) center/100% 100% no-repeat;mask:var(--tvh-mask) center/100% 100% no-repeat}
  .tvh-chip{transition:transform .5s cubic-bezier(.22,.61,.36,1)}
  .tvh-stage.is-tilting .tvh-chip{transition-duration:.15s}
  .tvh-prod-barra{width:min(560px,100%)}.tvh-prod-haste{width:min(520px,96%)}.tvh-prod-arame{width:min(300px,56%)}
  .tvh-chip{position:absolute;z-index:2;background:var(--tvh-glass);border:1px solid var(--tvh-glass-b);box-shadow:0 10px 30px rgba(0,0,0,.08);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);padding:10px 16px;border-radius:12px;font-size:13px;font-weight:600;color:var(--tvh-ink)}
  .tvh-chip small{display:block;color:var(--o);font-size:10px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;margin-bottom:3px}
  .tvh-chip-1{left:2%;top:16%}.tvh-chip-2{right:0;bottom:26%}
  .tvh-tabs{position:absolute;z-index:3;left:50%;bottom:24px;transform:translateX(-50%);display:flex;gap:10px}
  .tvh-tab{position:relative;overflow:hidden;display:flex;align-items:center;gap:10px;width:210px;padding:9px 12px;border-radius:14px;background:var(--tvh-tab);border:1px solid var(--tvh-glass-b);color:var(--tvh-ink);font:700 14px/1.2 'Montserrat',sans-serif;text-align:left;cursor:pointer;transition:background .2s ease,border-color .2s ease}
  .tvh-tab:hover{background:var(--tvh-tab-h)}
  .tvh-tab img{width:40px;height:34px;object-fit:contain;flex:none}
  .tvh-tab small{display:block;color:var(--tvh-muted);font-weight:500;font-size:11px}
  .tvh-tab.is-active{background:rgba(239,123,48,.14);border-color:var(--o)}
  .tvh-tab i{position:absolute;left:0;bottom:0;height:3px;width:0;background:var(--o)}
  .tvh-tab.is-active i{animation:tvhBar var(--tvh-ms,6500ms) linear forwards}
  .tvh.is-paused .tvh-tab.is-active i{animation-play-state:paused}
  @keyframes tvhBar{to{width:100%}}
  @media(max-width:991.98px){
    .tvh-slide{grid-template-columns:1fr;min-height:0;padding:0 22px;text-align:center;gap:0}
    .tvh-copy{padding:34px 0 0}.tvh-eb{justify-content:center}.tvh-copy p{margin:0 auto}.tvh-actions{justify-content:center}
    .tvh-stage{min-height:0;aspect-ratio:1/.8;max-width:520px;width:100%;margin:0 auto 104px}
    .tvh-tabs{width:calc(100% - 28px);justify-content:center}.tvh-tab{width:auto;flex:1;max-width:210px}
  }
  @media(max-width:575.98px){
    .tvh h1,.tvh h2{font-size:clamp(2.1rem,10vw,2.6rem)}.tvh-eb{font-size:11px}
    .tvh-btn{padding:13px 18px;font-size:13px}
    .tvh-stage{aspect-ratio:1/.92;margin-bottom:84px}
    .tvh-chip{font-size:11px;padding:8px 11px}.tvh-chip small{font-size:9px}.tvh-chip-1{top:4%}.tvh-chip-2{bottom:6%}
    .tvh-tab{flex-direction:column;gap:4px;padding:8px 6px;text-align:center;font-size:12px}.tvh-tab small{display:none}.tvh-tab img{width:34px;height:28px}
  }
  @media(prefers-reduced-motion:reduce){.tvh-slide,.tvh-prod,.tvh-prod-in,.tvh-chip,.tvh-btn{transition:none}.tvh-ring,.tvh-ring+.tvh-ring,.tvh-stage:before{animation:none}.tvh-tab.is-active i{animation:none;width:100%}}
  </style>
  <section class="tvh" id="thHeroVitrine" aria-roledescription="carousel" aria-label="Torcisão Trefilados">
    <div class="tvh-bg" aria-hidden="true"><div class="tvh-grid"></div></div>
    <div class="tvh-slides">
      <?php foreach ($hero_t['slides'] as $i => $s): $href = $hero_url($s['key'], $s['url']); $src = $hero_img . $s['img']; $tag = $i === 0 ? 'h1' : 'h2'; ?>
      <article class="tvh-slide<?php echo $i === 0 ? ' is-active' : ''; ?>" data-tvh-slide aria-roledescription="slide"<?php echo $i === 0 ? '' : ' aria-hidden="true"'; ?>>
        <div class="tvh-copy">
          <div class="tvh-eb"><?php echo esc_html($hero_t['eyebrow']); ?></div>
          <<?php echo $tag; ?>><?php echo esc_html($s['t1']); ?> <span><?php echo esc_html($s['t2']); ?></span></<?php echo $tag; ?>>
          <p><?php echo esc_html($s['p']); ?></p>
          <div class="tvh-actions">
            <a class="tvh-btn tvh-btn-o" href="<?php echo esc_url($href); ?>"><?php echo esc_html($s['cta']); ?> <span aria-hidden="true">→</span></a>
            <button type="button" class="tvh-btn tvh-btn-l js-home-quote" data-origin="home_hero_<?php echo esc_attr($s['key']); ?>"><?php echo esc_html($hero_t['quote']); ?></button>
          </div>
        </div>
        <div class="tvh-stage">
          <div class="tvh-ring" aria-hidden="true"></div><div class="tvh-ring" aria-hidden="true"></div>
          <a class="tvh-prod tvh-prod-<?php echo esc_attr($s['key']); ?>" href="<?php echo esc_url($href); ?>" tabindex="-1" style="--tvh-mask:url('<?php echo esc_url($src . '-480.webp'); ?>')"><span class="tvh-prod-in"><img src="<?php echo esc_url($src . '.webp'); ?>" srcset="<?php echo esc_url($src . '-480.webp'); ?> 480w, <?php echo esc_url($src . '.webp'); ?> <?php echo (int) $s['w']; ?>w" sizes="(max-width:991px) 80vw, 560px" width="<?php echo (int) $s['w']; ?>" height="<?php echo (int) $s['h']; ?>" alt="<?php echo esc_attr($s['t1'] . ' ' . $s['t2'] . ' Torcisão'); ?>" <?php echo $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async"></span></a>
          <div class="tvh-chip tvh-chip-1"><small><?php echo esc_html($s['c1'][0]); ?></small><?php echo esc_html($s['c1'][1]); ?></div>
          <div class="tvh-chip tvh-chip-2"><small><?php echo esc_html($s['c2'][0]); ?></small><?php echo esc_html($s['c2'][1]); ?></div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="tvh-tabs" role="group" aria-label="<?php echo esc_attr($hero_t['nav']); ?>">
      <?php foreach ($hero_t['slides'] as $i => $s): ?>
      <button type="button" class="tvh-tab<?php echo $i === 0 ? ' is-active' : ''; ?>" data-tvh-tab="<?php echo (int) $i; ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><img src="<?php echo esc_url($hero_img . $s['img'] . '-thumb.webp'); ?>" alt="" width="40" height="34" decoding="async"><span><?php echo esc_html($s['tab']); ?><small><?php echo esc_html($s['tabs']); ?></small></span><i aria-hidden="true"></i></button>
      <?php endforeach; ?>
    </div>
  </section>
  <script>
  (function(){
    var h=document.documentElement,t=0;
    function top(){t=0;h.classList.toggle('tvh-at-top',(window.scrollY||window.pageYOffset)<8);}
    top();window.addEventListener('scroll',function(){if(!t)t=requestAnimationFrame(top);},{passive:true});
  })();
  (function(){
    var root=document.getElementById('thHeroVitrine');if(!root)return;
    var slides=root.querySelectorAll('[data-tvh-slide]'),tabs=root.querySelectorAll('[data-tvh-tab]'),ms=6500,cur=0,timer=null;
    var still=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    root.style.setProperty('--tvh-ms',ms+'ms');
    function show(i){cur=(i+slides.length)%slides.length;
      slides.forEach(function(s,n){var on=n===cur;s.classList.toggle('is-active',on);if(on)s.removeAttribute('aria-hidden');else s.setAttribute('aria-hidden','true');s.querySelectorAll('a,button').forEach(function(el){if(on)el.removeAttribute('tabindex');else el.setAttribute('tabindex','-1');});});
      tabs.forEach(function(t,n){var on=n===cur;t.setAttribute('aria-pressed',on?'true':'false');t.classList.remove('is-active');if(on){void t.offsetWidth;t.classList.add('is-active');}});}
    function play(){clearInterval(timer);if(!still)timer=setInterval(function(){if(!root.classList.contains('is-paused'))show(cur+1);},ms);}
    tabs.forEach(function(t,n){t.addEventListener('click',function(){show(n);play();});});
    root.addEventListener('mouseenter',function(){root.classList.add('is-paused');});
    root.addEventListener('mouseleave',function(){root.classList.remove('is-paused');});
    root.addEventListener('focusin',function(){root.classList.add('is-paused');});
    root.addEventListener('focusout',function(){root.classList.remove('is-paused');});
    /* Efeito 3D do produto: só com mouse (não no toque) e sem "reduzir movimento" */
    var fine=window.matchMedia&&window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if(fine&&!still){root.querySelectorAll('.tvh-stage').forEach(function(stage){
      var prod=stage.querySelector('.tvh-prod'),chips=stage.querySelectorAll('.tvh-chip'),raf=0,px=0,py=0;
      if(!prod)return;
      function paint(){raf=0;var x=px,y=py;
        prod.style.setProperty('--ry',(x*14).toFixed(2)+'deg');prod.style.setProperty('--rx',(-y*10).toFixed(2)+'deg');
        prod.style.setProperty('--tx',(x*10).toFixed(1)+'px');prod.style.setProperty('--ty',(y*8).toFixed(1)+'px');
        prod.style.setProperty('--sx',(-x*22).toFixed(1)+'px');prod.style.setProperty('--sy',(36-y*14).toFixed(1)+'px');
        prod.style.setProperty('--lx',(50+x*50).toFixed(1)+'%');prod.style.setProperty('--ly',(50+y*50).toFixed(1)+'%');
        chips.forEach(function(c,i){var k=i?-1:1;c.style.transform='translate3d('+(-x*12*k).toFixed(1)+'px,'+(-y*10).toFixed(1)+'px,0)';});}
      stage.addEventListener('pointermove',function(e){if(e.pointerType!=='mouse')return;var r=stage.getBoundingClientRect();
        px=Math.max(-1,Math.min(1,(e.clientX-r.left)/r.width*2-1));py=Math.max(-1,Math.min(1,(e.clientY-r.top)/r.height*2-1));
        prod.classList.add('is-tilting');stage.classList.add('is-tilting');prod.style.setProperty('--sheen','1');if(!raf)raf=requestAnimationFrame(paint);});
      stage.addEventListener('pointerleave',function(){px=0;py=0;prod.classList.remove('is-tilting');stage.classList.remove('is-tilting');prod.style.setProperty('--sheen','0');if(!raf)raf=requestAnimationFrame(paint);});
    });}
    show(0);play();
  })();
  </script>

  <section class="th-section th-tools" id="ferramentas-tecnicas">
    <div class="th-container">
      <h2 class="th-sr-only">Ferramentas técnicas</h2>
      <div class="th-tools-label"><span class="th-kicker">Ferramentas Técnicas</span></div>
      <div class="th-tools-grid">
        <article class="th-tool-card">
          <div class="th-tool-icon"><i class="bi bi-rulers"></i></div>
          <span class="th-tool-number">01</span>
          <h3>Consulta de Tolerância Dimensional</h3>
          <p>Consulte referências h9, h10 e h11 para barras trefiladas de perfil redondo</p>
          <button type="button" class="th-text-link" id="thToleranceOpen">Consultar tolerância <span>→</span></button>
        </article>
        <article class="th-tool-card th-tool-card-theo">
          <div class="th-theo-mini"><img class="skip-lazy no-lazyload" data-no-lazy="1" loading="eager" decoding="async" src="https://torcisao.com.br/wp-content/uploads/2026/09/Perfil_Theo_Torcisao.png" width="410" height="420" alt="Theo, assistente Torcisão"><span><small>Assistente de Aplicação</small><strong>Theo</strong></span></div>
          <span class="th-tool-number">02</span>
          <h3>Não sabe qual linha avaliar?</h3>
          <p>Escolha manualmente uma linha ou descreva a aplicação para o Theo organizar as opções Torcisão e direcionar ao próximo passo</p>
          <button type="button" class="th-text-link" id="thAssistantOpen">Abrir assistente <span>→</span></button>
        </article>
      </div>
    </div>
  </section>

  <section class="th-section th-products" id="produtos">
    <div class="th-container">
      <h2 class="th-sr-only">Explorador de produtos Torcisão</h2>
      <div class="tpe-head"><span class="th-kicker">Explorador de Produtos</span></div>
      <div class="tpe-line-menu" role="tablist" aria-label="Selecione a linha Torcisão">
        <button type="button" class="tpe-line-tab is-active" data-tpe-line="arame" role="tab" aria-selected="true">Arame</button>
        <button type="button" class="tpe-line-tab" data-tpe-line="barra" role="tab" aria-selected="false">Barra</button>
        <button type="button" class="tpe-line-tab" data-tpe-line="haste" role="tab" aria-selected="false">Haste</button>
        <button type="button" class="tpe-line-tab" data-tpe-line="conectores" role="tab" aria-selected="false">Conectores</button>
      </div>
      <div class="tpe-shell" id="tpeShell">
        <aside class="tpe-options" aria-label="Opções da linha selecionada">
          <div class="tpe-options-head"><small>OPÇÕES</small><strong id="tpeOptionsTitle">Arame</strong></div>
          <div id="tpeOptionGroups">
            <div class="tpe-option-group"><small>Linha</small><div class="tpe-option-list">
              <button type="button" class="tpe-option is-active" data-tpe-key="variant" data-tpe-value="btc">BTC · Baixo Carbono</button>
              <button type="button" class="tpe-option" data-tpe-key="variant" data-tpe-value="mtc">MTC · Médio Carbono</button>
              <button type="button" class="tpe-option" data-tpe-key="variant" data-tpe-value="atc">ATC · Alto Carbono</button>
            </div></div>
            <div class="tpe-option-group"><small>Visualização</small><div class="tpe-option-list">
              <button type="button" class="tpe-option" data-tpe-key="view" data-tpe-value="rolo">Rolo</button>
              <button type="button" class="tpe-option is-active" data-tpe-key="view" data-tpe-value="spider">Spider</button>
            </div></div>
          </div>
        </aside>
        <div class="tpe-stage" id="tpeStage" data-line="arame">
          <div class="tpe-stage-toolbar">
            <span><i class="bi bi-search"></i> Passe o cursor para ampliar</span>
            <div>
              <button type="button" id="tpeZoomOut" aria-label="Diminuir zoom">−</button>
              <span id="tpeZoomLabel">1,0×</span>
              <button type="button" id="tpeZoomIn" aria-label="Aumentar zoom">+</button>
              <button type="button" id="tpeReset" aria-label="Redefinir"><i class="bi bi-arrow-counterclockwise"></i></button>
            </div>
          </div>
          <div class="tpe-image-wrap" id="tpeImageWrap" tabindex="0" role="button" aria-label="Abrir imagem ampliada">
            <img id="tpeImage"
                 src="https://torcisao.com.br/wp-content/uploads/2026/09/arametrefiladospider-300x300.png"
                 srcset="https://torcisao.com.br/wp-content/uploads/2026/09/arametrefiladospider-300x300.png 300w, https://torcisao.com.br/wp-content/uploads/2026/09/arametrefiladospider-768x768.png 768w"
                 sizes="(max-width: 767px) 300px, 768px"
                 width="768" height="768"
                 alt="Arame Trefilado · Baixo Carbono"
                 loading="eager" decoding="async">
            <div class="tpe-lens" id="tpeLens" aria-hidden="true" data-zoom="2,3×"></div>
          </div>
          <div class="tpe-caption"><small id="tpeCaptionKicker">ARAME TREFILADO</small><strong id="tpeCaptionTitle">Arame Trefilado · Baixo Carbono</strong></div>
        </div>
        <aside class="tpe-info">
          <span class="tpe-info-kicker" id="tpeInfoKicker">ARAME TREFILADO</span>
          <h3 id="tpeInfoTitle">Arame Trefilado · Baixo Carbono</h3>
          <p id="tpeInfoLead">Arame trefilado para aplicações industriais em que uniformidade dimensional, bitola e condição de fornecimento precisam ser avaliadas.</p>
          <div class="tpe-specs" id="tpeSpecs">
            <div><small>Faixa de aço</small><strong>1004 a 1020</strong></div>
            <div><small>Bitola</small><strong>2,00 a 15,88 mm</strong></div>
            <div><small>Perfil</small><strong>Redondo</strong></div>
            <div><small>Acondicionamento</small><strong>Rolos ou spiders</strong></div>
            <div><small>Tolerância</small><strong>Sob consulta</strong></div>
          </div>
          <div class="tpe-actions">
            <button type="button" class="tpe-btn tpe-btn-primary" id="tpeQuote"><i class="bi bi-whatsapp"></i> Solicitar cotação</button>
            <button type="button" class="tpe-btn tpe-btn-secondary" id="tpeAssistant"><i class="bi bi-stars"></i> Não sabe qual avaliar? Use o assistente</button>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="th-section th-quality" id="qualidade">
    <div class="th-container"><div class="th-quality-card"><div><span class="th-kicker">Qualidade</span><h2>Certificação disponível para consulta</h2><p>Acesse o certificado de qualidade da Torcisão e consulte a equipe quando o projeto tiver requisitos específicos</p></div><a class="th-pill th-pill-primary" href="https://torcisao.com.br/wp-content/uploads/2026/09/TORCISAO-9001.pdf" target="_blank" rel="noopener">Ver certificado ISO</a></div></div>
  </section>

  <section class="th-section th-numbers" id="numeros">
    <div class="th-container"><div class="th-section-head"><span class="th-kicker">Resultados que falam por si</span><h2>A Torcisão está no seu dia a dia</h2></div><div class="th-number-grid"><article><strong>1968</strong><span>Início da trajetória Torcisão</span></article><article><strong>+11 mil</strong><span>Clientes atendidos</span></article><article><strong>95%</strong><span>Nível de satisfação apresentado no material institucional</span></article></div></div>
  </section>

  <?php if ($home_lang === 'pt') : ?>
  <section class="th-section th-differentials" id="fornecimento-b2b">
    <div class="th-container">
      <div class="th-section-head th-section-head-split">
        <div><span class="th-kicker">Fornecimento B2B</span><h2>Fabricante de barras e arames trefilados com atendimento comercial direto</h2></div>
        <p>A Torcisão atende compras industriais de <a class="th-context-link" href="<?php echo esc_url(torcisao_page_url('barra')); ?>">barra redonda trefilada</a> e arames trefilados. Em geral, é a especificação do material que orienta a análise de disponibilidade, prazo e condição comercial.</p>
      </div>
      <div class="th-diff-grid">
        <article>
          <i class="bi bi-building-check"></i>
          <h3>Venda direta para empresas</h3>
          <p>Como fabricante, a Torcisão fornece barras e arames trefilados direto para clientes B2B. Além disso, a equipe comercial valida produto, bitola, quantidade, aplicação e requisitos do pedido antes da proposta.</p>
        </article>
        <article>
          <i class="bi bi-lightning-charge"></i>
          <h3>Como agilizar uma cotação</h3>
          <p>Informe aço, perfil ou bitola, quantidade, acabamento, aplicação e local de entrega. Sempre que houver tolerância, propriedade mecânica, laudo ou outro requisito, envie a informação já no primeiro contato.</p>
        </article>
        <article>
          <i class="bi bi-clipboard-check"></i>
          <h3>Contratos e fornecimento recorrente</h3>
          <p>Para compras de longo prazo, compare principalmente qualidade, repetibilidade dimensional, rastreabilidade, capacidade produtiva, histórico de entrega, contingência, suporte e custo total. Afinal, o menor preço isolado não resume o risco do fornecimento.</p>
        </article>
      </div>
    </div>
  </section>
  <?php endif; ?>


  <section class="th-section th-differentials" id="diferenciais">
    <div class="th-container">
      <div class="th-section-head th-section-head-split"><div><span class="th-kicker">Diferenciais</span><h2>Processo e informação técnica no mesmo caminho</h2></div><p>As páginas de produto concentram as especificações. Enquanto isso, a Home organiza a jornada e aproxima o cliente da consulta certa</p></div>
      <div class="th-diff-grid">
        <article><i class="bi bi-bounding-box-circles"></i><h3>Precisão dimensional</h3><p>O processo de trefilação está associado a controle dimensional e, além disso, à melhoria do acabamento superficial</p></article>
        <article><i class="bi bi-layers"></i><h3>Portfólio organizado</h3><p>Arames, barras e hastes têm páginas próprias, de modo que as especificações não se misturam e a navegação fica mais fácil</p></article>
        <article><i class="bi bi-chat-square-text"></i><h3>Suporte consultivo</h3><p>Ferramentas, Theo e equipe comercial ajudam a organizar a necessidade antes que a especificação seja validada</p></article>
      </div>
    </div>
  </section>


  <section class="th-section th-about" id="quem-somos">
    <div class="th-container th-about-grid">
      <div class="th-about-copy"><span class="th-kicker">Quem Somos</span><h2>Mais do que fornecer aço, a Torcisão entrega valorização para o projeto</h2><p>Com uma trajetória iniciada em 1968, a Torcisão atua com arames trefilados, barras trefiladas e hastes de aterramento para diferentes cadeias industriais</p><p>Além disso, conhecimento de processo, relacionamento comercial e evolução contínua fazem parte da forma como a empresa atende seus clientes</p></div>
      <figure class="th-about-image"><?php echo wp_get_attachment_image(wp_attachment_is_image(2067) ? 2067 : 54, 'medium_large', false, ['alt'=>'Ambiente industrial Torcisão','loading'=>'lazy','decoding'=>'async','sizes'=>'(max-width: 767px) 100vw, 50vw']); ?></figure>
    </div>
    <div class="th-container th-timeline-wrap"><div class="th-timeline-head"><div><strong>Nosso crescimento conta a nossa história</strong><span>Uma trajetória construída ao longo de décadas</span></div></div><div class="th-timeline" aria-label="Linha do tempo Torcisão"><span class="is-highlight">1968</span><span>1975</span><span>1978</span><span>1999</span><span>2005</span><span>2006</span><span>2011</span><span>2013</span><span>2014</span><span>2015</span><span>2016</span><span>2017</span><span>2019</span><span>2022</span><span>2024</span></div></div>
  </section>

  <section class="th-section th-blog" id="blog">
    <div class="th-container">
      <div class="th-section-head th-section-head-split"><div><span class="th-kicker">Conteúdo Técnico</span><h2>Informação para continuar a conversa</h2></div><a class="th-text-link th-blog-all" href="<?php echo esc_url($home_blog_url); ?>">Ver blog <span>→</span></a></div>
      <div class="th-blog-grid">
        <?php $home_posts = get_posts(['numberposts'=>3,'post_status'=>'publish','lang'=>$home_lang]); if ($home_posts) : foreach ($home_posts as $post) : setup_postdata($post); ?>
          <article class="th-blog-card"><small><?php echo esc_html(get_the_date('d.m.Y')); ?></small><h3><?php the_title(); ?></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p><a href="<?php the_permalink(); ?>">Ler conteúdo <span>→</span></a></article>
        <?php endforeach; wp_reset_postdata(); else: ?>
          <article class="th-blog-card th-blog-empty"><small>Blog Torcisão</small><h3>Conteúdos técnicos em atualização</h3><p>Use o Blog no menu para acessar os conteúdos publicados pela Torcisão</p><a href="<?php echo esc_url($home_blog_url); ?>">Ir para o blog <span>→</span></a></article>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="th-final-cta">
    <div class="th-container th-final-cta-inner"><div><span class="th-kicker">Próximo passo</span><h2>Já sabe o que precisa ou quer organizar a aplicação?</h2><p>Abra a cotação ou use o Theo. No entanto, as especificações completas continuam dentro da página de cada produto</p></div><div class="th-final-actions"><button type="button" class="th-pill th-pill-primary js-home-quote" data-origin="home_cta_final">Faça uma cotação</button><button type="button" class="th-pill th-pill-dark" id="thAssistantOpenBottom">Consultar o Theo</button></div></div>
  </section>
</main>

<div class="th-modal-backdrop" id="thToleranceModal" aria-hidden="true">
  <section class="th-modal th-modal-medium th-tool-modal" role="dialog" aria-modal="true" aria-labelledby="thToleranceTitle">
    <div class="th-modal-head"><div><small>FERRAMENTA TÉCNICA</small><h2 id="thToleranceTitle">Consulta de Tolerância Dimensional</h2><p>Barra trefilada · perfil redondo · processo trefilado</p></div><button type="button" class="th-modal-close" data-th-tolerance-close aria-label="Fechar">×</button></div>
    <div class="th-modal-body">
      <div class="th-tool-context"><span class="th-tool-context-icon"><i class="bi bi-rulers"></i></span><div><small>PROCESSO</small><strong>Trefilado</strong><p>Informe a bitola para consultar h9, h10 e h11</p></div></div>
      <div class="th-tolerance-input-block"><label for="thToleranceDiameter">Bitola</label><div class="th-premium-input"><input id="thToleranceDiameter" type="number" inputmode="decimal" min="1" max="250" step="0.01" placeholder="Ex.: 12,70"><span>mm</span></div></div>
      <button type="button" class="th-modal-primary" id="thToleranceRun">Consultar tolerância <i class="bi bi-arrow-right"></i></button>
      <div class="th-tolerance-result" id="thToleranceResult" aria-live="polite"><div class="th-empty-result"><span>h9 · h10 · h11</span><p>O resultado aparece aqui depois da consulta</p></div></div>
      <p class="th-modal-note"><i class="bi bi-info-circle"></i> Para acabamento polido, consulte nosso consultor</p>
    </div>
  </section>
</div>

<div class="th-modal-backdrop" id="thAssistantModal" aria-hidden="true">
  <section class="th-modal th-modal-assistant" role="dialog" aria-modal="true" aria-labelledby="thAssistantTitle">
    <div class="th-modal-head th-assistant-head">
      <div class="th-assistant-identity"><img src="https://torcisao.com.br/wp-content/uploads/2026/09/Perfil_Theo_Torcisao.png" width="410" height="420" alt="Theo"><div><small>ASSISTENTE DE APLICAÇÃO</small><h2 id="thAssistantTitle">Theo</h2><p>Escolha manualmente ou descreva a aplicação para organizar as opções Torcisão</p></div></div>
      <button type="button" class="th-modal-close" data-th-assistant-close aria-label="Fechar">×</button>
    </div>
    <div class="th-modal-body th-assistant-body">
      <div class="th-manual-card">
        <div class="th-manual-card-head"><div><strong>Prefere escolher manualmente?</strong><p>Selecione uma linha para seguir direto à página correspondente</p></div><span>01</span></div>
        <div class="th-manual-product-choices" id="thManualProductChoices">
          <button type="button" class="is-active" data-manual-product="arame"><i class="bi bi-circle"></i><span><small>Arame</small><strong>Arame Trefilado</strong></span></button>
          <button type="button" data-manual-product="barra"><i class="bi bi-dash-lg"></i><span><small>Barra</small><strong>Barra Trefilada</strong></span></button>
          <button type="button" data-manual-product="haste"><i class="bi bi-signpost-split"></i><span><small>Aterramento</small><strong>Haste de Aterramento</strong></span></button>
        </div>
        <button type="button" class="th-manual-action" id="thManualProductRun">Ver opção selecionada <i class="bi bi-arrow-right"></i></button>
        <div class="th-manual-result" id="thManualProductResult"></div>
      </div>
      <div class="th-assistant-divider"><span>ou descreva a aplicação</span></div>
      <div class="th-theo-chat-title"><img src="https://torcisao.com.br/wp-content/uploads/2026/09/Perfil_Theo_Torcisao.png" width="410" height="420" alt=""><div><strong>Converse com o Theo</strong><small>Respostas baseadas nas informações Torcisão</small></div></div>
      <div class="th-chat" id="thHomeChat" aria-live="polite"><div class="th-msg assistant">Olá! Conte o material, bitola, quantidade, aplicação ou requisito que você precisa avaliar. Eu organizo as opções Torcisão e indico o próximo passo</div></div>
    </div>
    <div class="th-assistant-compose"><input id="thAssistantInput" type="text" maxlength="600" placeholder="Ex.: preciso de material para fabricar pinos..." aria-label="Mensagem para o Theo"><button type="button" id="thAssistantSend" aria-label="Enviar"><i class="bi bi-arrow-up"></i></button></div>
  </section>
</div>

<?php get_template_part('template-parts/home-conversion'); ?>
<script>window.TORCISAO_HOME=<?php echo wp_json_encode(['rest'=>esc_url_raw(rest_url('torcisao/v1/application-assistant')),'urls'=>['arame'=>esc_url_raw(function_exists('torcisao_page_url')?torcisao_page_url('arame',$home_lang):home_url('/arame-trefilado/')),'barra'=>esc_url_raw(function_exists('torcisao_page_url')?torcisao_page_url('barra',$home_lang):home_url('/barra-trefilada/')),'haste'=>esc_url_raw(function_exists('torcisao_page_url')?torcisao_page_url('haste',$home_lang):home_url('/haste-de-aterramento/'))]]); ?>;</script>
<script defer src="<?php echo esc_url($home_assets . '/assets/torcisao-home.js'); ?>?v=20261104-2"></script>
<?php get_footer(); ?>