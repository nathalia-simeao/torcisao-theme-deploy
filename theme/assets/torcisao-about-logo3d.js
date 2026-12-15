/* Torcisão — Quem Somos: logo em peça 3D.
 * Quando a seção aparece, um fio laranja entra pela esquerda e desenha o
 * contorno da logo (como na assinatura de e-mail). O desenho se preenche,
 * ganha espessura e a bola laranja vira uma esfera de verdade. A peça para
 * de frente e fica parada: não gira. Com o mouse em cima da peça ela
 * vira seguindo o cursor e volta para a frente quando o mouse sai, e de tempos em tempos um brilho
 * passa pela frente da peça. Pausa fora da tela; com "reduzir movimento" a
 * peça já aparece pronta, sem animação. A animação recomeça a cada 15 s.
 * Ajustes: ESPESSURA, POSE_*, INCLINA_*, CORES_*, tempos em T.
 */
(function(){
  'use strict';
  if(window.__torcisaoAboutLogo3d)return;
  window.__torcisaoAboutLogo3d=true;
  /* Contorno da logo (818 x 1000), desenhado a partir do favicon. */
  var LW=818,LH=1000;
  var CORPO=[408,2,412,392,431,388,451,385,470,383,490,382,509,382,529,384,548,386,568,389,587,394,606,399,624,406,642,413,660,422,677,431,694,441,710,452,725,464,740,478,754,491,767,506,780,521,792,537,802,553,812,570,805,575,791,559,776,544,759,531,741,520,722,510,702,502,681,496,660,492,638,490,617,490,596,493,575,497,554,503,534,512,515,522,498,534,481,548,466,563,452,579,440,597,430,616,422,636,415,656,411,677,408,698,408,720,410,741,414,762,420,783,428,803,437,822,449,840,462,857,477,873,493,887,511,899,529,910,549,919,569,926,590,930,611,933,633,934,654,933,675,929,696,924,716,916,736,907,754,896,742,923,722,939,701,954,680,967,657,979,633,988,609,996,584,1002,558,1005,533,1007,507,1007,482,1004,457,1000,432,994,408,986,384,975,362,964,340,950,320,935,300,918,283,899,266,880,252,859,239,837,228,814,218,790,211,766,205,741,202,716,200,690,198,440,186,414,8,386];
  var BOLA={x:630,y:712,r:188};
  var ESPESSURA=130;            /* espessura da peça */
  var POSE_YAW=-0.16,POSE_PITCH=0.07; /* pose final: de frente, levemente inclinada para mostrar o volume */
  var GIRO_Y=0.38,GIRO_P=0.10;  /* meia volta de apresentação enquanto ganha volume, e volta para a frente */
  var CICLO=15,SAI=0.7;          /* a animação recomeça a cada 15 s (SAI = segundos do esmaecer) */
  var INCLINA_X=0.95,INCLINA_Y=0.50;  /* quanto a peça vira seguindo o mouse em cima dela */
  var T={fio:0.55,traco:1.7,preenche:0.6,volume:1.2,brilhoCada:8};
  var CORES_CLARO={frente:['#4a4643','#262422','#131211'],lado:[74,70,66],aro:'rgba(255,255,255,.16)',sombra:'rgba(27,26,25,.28)'};
  var CORES_ESCURO={frente:['#f4f1ee','#c9c3bd','#9d958e'],lado:[170,162,154],aro:'rgba(255,255,255,.35)',sombra:'rgba(0,0,0,.45)'};
  var LARANJA='#F46F34',NEON='#ff8c50';
  function cores(){return document.documentElement.getAttribute('data-bs-theme')==='dark'?CORES_ESCURO:CORES_CLARO;}
  function ease(x){x=Math.max(0,Math.min(1,x));return 1-Math.pow(1-x,3);}
  function easeIO(x){x=Math.max(0,Math.min(1,x));return x<.5?4*x*x*x:1-Math.pow(-2*x+2,3)/2;}
  function easeBack(x){x=Math.max(0,Math.min(1,x));var c=1.4;return 1+(c+1)*Math.pow(x-1,3)+c*Math.pow(x-1,2);}

  /* pontos centrados, área (para saber o lado de fora de cada parede) */
  var N=CORPO.length/2,U=[],V=[],area=0;
  for(var i=0;i<N;i++){U.push(CORPO[2*i]-LW/2);V.push(CORPO[2*i+1]-LH/2);}
  for(i=0;i<N;i++){var j=(i+1)%N;area+=U[i]*V[j]-U[j]*V[i];}
  var sentido=area>0?1:-1;
  var PAR=[];/* paredes: normal para fora */
  for(i=0;i<N;i++){j=(i+1)%N;var du=U[j]-U[i],dv=V[j]-V[i],l=Math.hypot(du,dv)||1;PAR.push({i:i,j:j,nx:sentido*dv/l,ny:-sentido*du/l});}
  /* comprimentos para o traço do fio */
  var ACUM=[0];for(i=1;i<=N;i++){var a=(i-1),b=i%N;ACUM.push(ACUM[i-1]+Math.hypot(U[b]-U[a],V[b]-V[a]));}
  var PERIM=ACUM[N];
  var BU=BOLA.x-LW/2,BV=BOLA.y-LH/2;
  /* luz vindo de cima, à esquerda e da frente */
  var LUZ=(function(){var x=-0.45,y=-0.65,z=-0.62,l=Math.hypot(x,y,z);return[x/l,y/l,z/l];})();

  document.querySelectorAll('.tz-particulas:not([data-ok])').forEach(function(box){
    box.setAttribute('data-ok','1');
    var cv=box.querySelector('canvas');if(!cv)return;var cx=cv.getContext('2d');
    function alturaBox(){var w=window.innerWidth||1200;return w<=760?290:(w<=1050?340:420);}
    box.style.position='relative';box.style.width='100%';box.style.maxWidth='600px';box.style.margin='0 auto';box.style.overflow='visible';
    box.style.height=alturaBox()+'px';
    cv.style.position='absolute';cv.style.top='-60px';cv.style.display='block';cv.style.pointerEvents='none';cv.style.zIndex='5';cv.style.maxWidth='none';
    var area=box.closest('section')||box;
    var calmo=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
    var FOLGA=60,W=0,H=0,CW=0,CH=0,CX=0,CY=0,BL=0,S=1,dpr=1,dorme=-1;
    var vis=false,raf=0,ult=-1,t=calmo?99:0,comecou=calmo;
    var yaw=POSE_YAW,pitch=POSE_PITCH,mouse={x:0,y:0,on:false},brilho=-1,proxBrilho=0;

    function medir(){
      box.style.height=alturaBox()+'px';
      var b=box.getBoundingClientRect(),vw=document.documentElement.clientWidth||window.innerWidth;
      W=b.width;H=Math.min(b.height,600);dpr=Math.min(window.devicePixelRatio||1,2);
      CW=vw;CH=H+2*FOLGA;
      cv.style.left=(-b.left)+'px';cv.style.width=CW+'px';cv.style.height=CH+'px';
      cv.width=Math.round(CW*dpr);cv.height=Math.round(CH*dpr);cx.setTransform(dpr,0,0,dpr,0,0);
      S=Math.min(H*0.80/LH,W*0.80/(LW+ESPESSURA));
      CX=b.left+W/2;CY=FOLGA+H/2-6;BL=b.left;
      /* o fio nasce na mesma linha vertical onde começa o título "Torcisão Trefilados"
       * (quando o texto está ao lado da logo); no celular, na borda da coluna da logo */
      var tit=area.querySelector('.tor-about-copy h2')||area.querySelector('.tor-about-copy');
      if(tit){var tr=tit.getBoundingClientRect();if(tr.width&&tr.left<b.left-40)BL=tr.left;}
    }

    /* projeção com perspectiva; z negativo = mais perto de quem olha */
    var co=1,si=0,ci=1,sp=0,F=2000;
    function rot(a,p){co=Math.cos(a);si=Math.sin(a);ci=Math.cos(p);sp=Math.sin(p);}
    function proj(u,v,z,o){
      var x1=u*co+z*si,z1=-u*si+z*co,y2=v*ci-z1*sp,z2=v*sp+z1*ci,k=F/(F+z2);
      o.x=CX+x1*S*k;o.y=CY+y2*S*k;o.z=z2;o.k=k;return o;
    }
    function girarN(nx,ny,nz){
      var x1=nx*co+nz*si,z1=-nx*si+nz*co,y2=ny*ci-z1*sp,z2=ny*sp+z1*ci;return[x1,y2,z2];
    }
    var FR=[],TR=[];for(i=0;i<N;i++){FR.push({});TR.push({});}
    var bc={},tmp={};

    function caminhoFrente(){cx.beginPath();cx.moveTo(FR[0].x,FR[0].y);for(var i=1;i<N;i++)cx.lineTo(FR[i].x,FR[i].y);cx.closePath();}

    function desenhar(dt){
      var C=cores();
      cx.clearRect(0,0,CW,CH);
      /* fases */
      var tf=t-T.fio,tt=tf/T.traco;                      /* traço do contorno */
      var pre=ease((t-T.fio-T.traco*0.8)/T.preenche);      /* preenchimento */
      var vol=easeBack((t-T.fio-T.traco*0.85)/T.volume);   /* espessura e giro até a pose */
      var volS=ease((t-T.fio-T.traco*0.85)/T.volume);
      var D=ESPESSURA*Math.max(0,vol)/2;
      /* pose: de frente; meia volta enquanto ganha volume; segue o mouse em cima da peça */
      var arco=Math.sin(Math.PI*volS);
      var alvoY=POSE_YAW+GIRO_Y*arco+(mouse.on&&volS>=1?mouse.x*INCLINA_X:0);
      var alvoP=POSE_PITCH+GIRO_P*arco+(mouse.on&&volS>=1?mouse.y*INCLINA_Y:0);
      if(volS<1||calmo){yaw=alvoY;pitch=alvoP;}
      else{yaw+=(alvoY-yaw)*Math.min(1,dt*4);pitch+=(alvoP-pitch)*Math.min(1,dt*4);}
      rot(yaw,pitch);
      for(var i=0;i<N;i++){proj(U[i],V[i],-D,FR[i]);proj(U[i],V[i],D,TR[i]);}

      /* sombra no chão */
      if(volS>0){
        proj(0,LH/2+40,0,tmp);
        var rx=LW*0.42*S,ry=LW*0.07*S;
        cx.save();cx.globalAlpha=volS;cx.translate(tmp.x,tmp.y);cx.scale(1,ry/rx);
        var gs=cx.createRadialGradient(0,0,0,0,0,rx);gs.addColorStop(0,C.sombra);gs.addColorStop(1,'rgba(0,0,0,0)');
        cx.fillStyle=gs;cx.beginPath();cx.arc(0,0,rx,0,Math.PI*2);cx.fill();cx.restore();
      }

      /* brilho laranja atrás da peça quando ela ganha volume */
      var pulso=Math.max(0,1-Math.abs((t-T.fio-T.traco-0.2)/0.7));
      if(pulso>0&&!calmo){
        proj(0,0,0,tmp);var rg=LH*0.62*S;
        var gp=cx.createRadialGradient(tmp.x,tmp.y,0,tmp.x,tmp.y,rg);
        gp.addColorStop(0,'rgba(244,111,52,'+(0.22*pulso)+')');gp.addColorStop(1,'rgba(244,111,52,0)');
        cx.fillStyle=gp;cx.fillRect(tmp.x-rg,tmp.y-rg,rg*2,rg*2);
      }

      /* paredes laterais (só as viradas para quem olha, das mais longe para as mais perto) */
      if(D>0.5){
        var vis=[];
        for(i=0;i<N;i++){var p=PAR[i],n=girarN(p.nx,p.ny,0);if(n[2]>=0)continue;
          var lam=Math.max(0,n[0]*LUZ[0]+n[1]*LUZ[1]+n[2]*LUZ[2]);
          vis.push({p:p,z:FR[p.i].z+FR[p.j].z+TR[p.i].z+TR[p.j].z,lam:lam});}
        vis.sort(function(a,b){return b.z-a.z;});
        cx.lineJoin='round';cx.lineWidth=0.8;
        for(i=0;i<vis.length;i++){var w=vis[i],q=w.p,f=0.42+0.85*w.lam;
          var cor='rgb('+Math.min(255,Math.round(C.lado[0]*f))+','+Math.min(255,Math.round(C.lado[1]*f))+','+Math.min(255,Math.round(C.lado[2]*f))+')';
          cx.fillStyle=cor;cx.strokeStyle=cor;cx.beginPath();
          cx.moveTo(FR[q.i].x,FR[q.i].y);cx.lineTo(FR[q.j].x,FR[q.j].y);cx.lineTo(TR[q.j].x,TR[q.j].y);cx.lineTo(TR[q.i].x,TR[q.i].y);cx.closePath();cx.fill();cx.stroke();}
      }

      /* frente da peça */
      if(pre>0){
        proj(-LW/2,-LH/2,-D,tmp);var ax=tmp.x,ay=tmp.y;proj(LW/2,LH/2,-D,tmp);
        var gf=cx.createLinearGradient(ax,ay,tmp.x,tmp.y);
        gf.addColorStop(0,C.frente[0]);gf.addColorStop(0.55,C.frente[1]);gf.addColorStop(1,C.frente[2]);
        cx.globalAlpha=pre;cx.fillStyle=gf;caminhoFrente();cx.fill();
        /* aro de luz na quina da frente */
        cx.strokeStyle=C.aro;cx.lineWidth=1.2;cx.stroke();
        /* brilho que passa pela frente */
        if(brilho>=0){
          cx.save();caminhoFrente();cx.clip();
          var bx=ax+(tmp.x-ax)*(brilho*1.6-0.3),by=ay+(tmp.y-ay)*(brilho*1.6-0.3),lb=(tmp.x-ax)*0.18;
          var gb=cx.createLinearGradient(bx-lb,by-lb*0.3,bx+lb,by+lb*0.3);
          gb.addColorStop(0,'rgba(255,255,255,0)');gb.addColorStop(0.5,'rgba(255,255,255,.16)');gb.addColorStop(1,'rgba(255,255,255,0)');
          cx.fillStyle=gb;cx.fillRect(0,0,CW,CH);cx.restore();
        }
        cx.globalAlpha=1;
      }

      /* bola laranja: disco plano no desenho, esfera de verdade com volume */
      /* a esfera fica no plano da frente, para o vão branco da logo continuar aparecendo */
      proj(BU,BV,-D,bc);
      var rb=BOLA.r*S*bc.k;
      if(pre>0){
        cx.globalAlpha=pre;
        var hx=bc.x-rb*0.38,hy=bc.y-rb*0.42;
        var ge=cx.createRadialGradient(hx,hy,rb*0.05,bc.x,bc.y,rb);
        ge.addColorStop(0,'#ffc49c');ge.addColorStop(0.25,'#ff8a4f');ge.addColorStop(0.7,LARANJA);ge.addColorStop(1,'#a8441a');
        cx.fillStyle=ge;cx.beginPath();cx.arc(bc.x,bc.y,rb,0,Math.PI*2);cx.fill();
        var plano=1-volS;
        if(plano>0){cx.globalAlpha=pre*plano;cx.fillStyle=LARANJA;cx.fill();}
        if(volS>0){cx.globalAlpha=pre*volS*0.85;var gw=cx.createRadialGradient(hx,hy,0,hx,hy,rb*0.22);
          gw.addColorStop(0,'rgba(255,255,255,.9)');gw.addColorStop(1,'rgba(255,255,255,0)');cx.fillStyle=gw;cx.beginPath();cx.arc(hx,hy,rb*0.22,0,Math.PI*2);cx.fill();}
        cx.globalAlpha=1;
      }

      /* fio laranja: entra pela esquerda e desenha o contorno */
      if(!calmo&&t<T.fio+T.traco+T.preenche+0.4){
        var some=1-ease((t-T.fio-T.traco)/(T.preenche+0.4));
        cx.save();cx.lineCap='round';cx.lineJoin='round';cx.strokeStyle=NEON;cx.shadowColor=LARANJA;cx.shadowBlur=14;
        cx.lineWidth=2.2;cx.globalAlpha=some;
        var cab=null;
        /* entrada: da borda esquerda até a ponta da bandeira */
        /* o fio nasce onde começa o título (BL, calculado em medir) */
        var ini=FR[N-1],fe=easeIO(t/T.fio),x0=Math.min(BL,ini.x-40);
        if(t<T.fio+0.35){
          var cauda=Math.max(0,(t-T.fio)/0.35);
          cx.beginPath();cx.moveTo(x0+(ini.x-x0)*cauda,ini.y);cx.lineTo(x0+(ini.x-x0)*fe,ini.y);cx.stroke();
          if(t<T.fio)cab={x:x0+(ini.x-x0)*fe,y:ini.y};
        }
        if(tf>0){
          var s=easeIO(tt)*PERIM;
          cx.beginPath();cx.moveTo(FR[N-1].x,FR[N-1].y);
          for(i=0;i<N&&ACUM[i+1]<=s;i++)cx.lineTo(FR[i].x,FR[i].y);
          /* ponto exato da cabeça */
          var k=0;while(k<N&&ACUM[k+1]<=s)k++;
          if(k<N){var pa=k===0?FR[N-1]:FR[k-1],pb=FR[k],seg=(ACUM[k+1]-ACUM[k])||1,fr=(s-ACUM[k])/seg;
            var hxp=pa.x+(pb.x-pa.x)*fr,hyp=pa.y+(pb.y-pa.y)*fr;cx.lineTo(hxp,hyp);if(tt<1)cab={x:hxp,y:hyp};}
          cx.stroke();
          /* círculo da bola, ao mesmo tempo, no sentido contrário */
          var sc=easeIO((tt-0.25)/0.75);
          if(sc>0){cx.beginPath();cx.arc(bc.x,bc.y,rb,-Math.PI*0.75,-Math.PI*0.75-sc*Math.PI*2,true);cx.stroke();}
        }
        if(cab){cx.shadowBlur=22;cx.fillStyle='#fff3ea';cx.beginPath();cx.arc(cab.x,cab.y,3.2,0,Math.PI*2);cx.fill();}
        cx.restore();
      }
    }

    function quadro(now){
      raf=0;
      var dt=ult>=0?Math.min(now-ult,50)/1000:0;ult=now;
      if(comecou)t+=dt;
      /* recomeça a cada CICLO segundos: esmaece e desenha de novo */
      if(t>=CICLO){t=0;brilho=-1;proxBrilho=0;}
      cv.style.opacity=t>CICLO-SAI?String(Math.max(0,(CICLO-t)/SAI)):'1';
      var fim=T.fio+T.traco*0.85+T.volume;
      if(brilho>=0){brilho+=dt/1.3;if(brilho>1)brilho=-1;}
      else if(t>fim+0.3&&t>proxBrilho&&t<CICLO-SAI-1.3){brilho=0;proxBrilho=t+T.brilhoCada;}
      desenhar(dt);
      var mexendo=Math.abs(yaw-(POSE_YAW+(mouse.on?mouse.x*INCLINA_X:0)))>0.002||Math.abs(pitch-(POSE_PITCH+(mouse.on?mouse.y*INCLINA_Y:0)))>0.002;
      var ativo=t<fim+1||brilho>=0||mexendo||t>CICLO-SAI;
      if(vis&&ativo)raf=requestAnimationFrame(quadro);
      else{ult=-1;if(vis){dorme=performance.now();agendar();}}
    }
    var tb=0;
    /* parada, a peça não gasta processamento: só acorda para o brilho e para recomeçar */
    function agendar(){clearTimeout(tb);var prox=Math.min(proxBrilho>t?proxBrilho:CICLO,CICLO-SAI);tb=setTimeout(function(){ligar();},Math.max(200,(prox-t)*1000));}
    /* o tempo parado também conta, para o ciclo de 15 s ficar certo mesmo com o mouse */
    function ligar(){if(!raf){if(dorme>=0){t+=(performance.now()-dorme)/1000;dorme=-1;}ult=-1;raf=requestAnimationFrame(quadro);}}
    function mover(e){
      /* só vira com o mouse em cima da peça */
      var b=box.getBoundingClientRect(),bx=b.left+b.width/2,by=b.top+b.height/2;
      var mx=(LW/2+ESPESSURA)*S,my=(LH/2+30)*S;
      if(Math.abs(e.clientX-bx)>mx||Math.abs(e.clientY-by)>my){if(mouse.on){mouse.on=false;ligar();}return;}
      mouse.x=Math.max(-1,Math.min(1,(e.clientX-bx)/mx));
      mouse.y=Math.max(-1,Math.min(1,(e.clientY-by)/my));
      mouse.on=true;if(vis&&!calmo)ligar();
    }
    if(!calmo){
      window.addEventListener('pointermove',mover,{passive:true});
      document.addEventListener('pointerleave',function(){mouse.on=false;ligar();});
      window.addEventListener('blur',function(){mouse.on=false;});
    }
    medir();
    var ultW='';
    var redim=function(){var w=Math.round(box.getBoundingClientRect().width)+'x'+(window.innerWidth||0);if(w===ultW)return;ultW=w;medir();if(calmo)desenhar(0);else if(vis)ligar();};
    if('ResizeObserver' in window){new ResizeObserver(redim).observe(box);}
    window.addEventListener('resize',redim);
    /* troca de tema claro/escuro redesenha */
    if('MutationObserver' in window)new MutationObserver(function(){if(calmo)desenhar(0);else ligar();}).observe(document.documentElement,{attributes:true,attributeFilter:['data-bs-theme']});
    if(calmo){desenhar(0);return;}
    if('IntersectionObserver' in window){
      new IntersectionObserver(function(es){vis=es[0].isIntersecting;if(vis){comecou=true;clearTimeout(tb);ligar();}else{clearTimeout(tb);dorme=-1;}},{threshold:0.35}).observe(box);
    }else{vis=true;comecou=true;ligar();}
  });
})();
