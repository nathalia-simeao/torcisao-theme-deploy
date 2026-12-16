(function(){
'use strict';
const root=document.getElementById('barra-trefilada');if(!root)return;
const $=id=>document.getElementById(id),q=(s,c=document)=>c.querySelector(s),qa=(s,c=document)=>Array.from(c.querySelectorAll(s));
const cfg=window.TORCISAO_BARRA_PAGE||{};let kind=root.dataset.initialKind||'btc',zoom=1,history=[];
const track=(event,params={})=>{window.dataLayer=window.dataLayer||[];window.dataLayer.push(Object.assign({event},params));};
const data={
 btc:{title:'Baixo Teor de Carbono · 1004 a 1020',lead:'Barra trefilada de baixo teor de carbono, em perfil redondo, com controle dimensional e acabamento obtidos por processo a frio.',image:(window.TorcisaoImg||String)('https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladabtca1.png'),facts:[['Faixa de aço','1004 a 1020'],['Bitola','2,00 a 15,88 mm'],['Perfil','Redondo'],['Tolerância','Sob consulta']],specs:[['Bitola / diâmetro','2,00 a 15,88 mm'],['Tolerância','Sob consulta'],['Acondicionamento','Feixes embalados'],['Perfil','Redondo'],['Acabamento','Trefilado ou trefilado polido']],availability:[['Faixa de aço','1004 a 1020'],['Fornecimento','Feixes embalados'],['Comprimento','Conforme especificação / consulta']],apps:['Fixadores','Autopeças','Cesto metálico','Rack metálico','Molas helicoidais','Amortecedores']},
 mtc:{title:'Médio Teor de Carbono · 1035 a 1045',lead:'Barra trefilada de médio carbono apresentada pela Torcisão para aplicações mecânicas que pedem equilíbrio entre resistência e processamento.',image:(window.TorcisaoImg||String)('https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladamtca1.png'),facts:[['Faixa de aço','1035 a 1045'],['Bitola','4,76 a 15,88 mm'],['Tolerância','h9 · h10 · h11'],['Perfil','Redondo']],specs:[['Bitola / diâmetro','4,76 a 15,88 mm'],['Tolerância','h9 · h10 · h11'],['Comprimento','Conforme especificação'],['Perfil','Redondo'],['Acabamento','Trefilado ou trefilado polido']],availability:[['Faixa de aço','1035 a 1045'],['Bitola','4,76 a 15,88 mm'],['Comprimento','Conforme especificação']],apps:['Eixos','Engrenagens','Bielas','Cubos de roda','Trilhos','Parafusos','Porcas','Pinos','Hastes de amortecedor','Sapatas de trator','Peças forjadas','Ferramentas manuais']},
 atc:{title:'Alto Teor de Carbono · 1050',lead:'Barra trefilada de alto carbono da linha Torcisão para aplicações mecânicas que exigem validação de aço, resistência, tolerância e processo.',image:(window.TorcisaoImg||String)('https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaatca1.png'),facts:[['Aço','1050'],['Bitola','4,76 a 15,88 mm'],['Tolerância','h9 · h10 · h11'],['Perfil','Redondo']],specs:[['Bitola / diâmetro','4,76 a 15,88 mm'],['Tolerância','h9 · h10 · h11'],['Comprimento','Conforme especificação'],['Perfil','Redondo'],['Acabamento','Trefilado ou trefilado polido']],availability:[['Aço','1050'],['Bitola','4,76 a 15,88 mm'],['Comprimento','Conforme especificação']],apps:['Eixos','Engrenagens','Bielas','Cubos de roda','Trilhos','Parafusos','Porcas','Pinos','Hastes de amortecedor','Sapatas de trator','Peças forjadas','Ferramentas manuais']},
 ressulfurado:{title:'Aço Ressulfurado',lead:'Barra trefilada para aplicações em que usinabilidade, precisão dimensional e acabamento são critérios importantes.',image:(window.TorcisaoImg||String)('https://torcisao.com.br/wp-content/uploads/2026/09/barratrefiladaressulfuradoa1.png'),facts:[['Linha','Aço ressulfurado'],['Bitola','4,76 a 15,88 mm'],['Perfil','Redondo'],['Tolerância','h9 · h10 · h11']],specs:[['Bitola / diâmetro','4,76 a 15,88 mm'],['Tolerância','h9 · h10 · h11'],['Perfil','Redondo'],['Acabamento','Trefilado'],['Observação','A classificação do aço deve ser confirmada na especificação comercial']],availability:[['Bitola','4,76 a 15,88 mm'],['Aplicação','Usinagem e componentes seriados'],['Fornecimento','Conforme especificação']],apps:['Setor automotivo','Pinos','Pistões','Bujões','Válvulas','Porcas','Sistemas hidráulicos','Sistemas pneumáticos']}
};
const MEDIA='https://torcisao.com.br/wp-content/uploads/2026/09/';
const galleries={
 btc:{label:'BTC',trefilada:[(window.TorcisaoImg||String)(MEDIA+'barratrefiladabtca1.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladabtca2.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladabtca3.png')],polida:[(window.TorcisaoImg||String)(MEDIA+'barrapolidabtca1.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidabtca2.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidabtca3.png')]},
 mtc:{label:'MTC',trefilada:[(window.TorcisaoImg||String)(MEDIA+'barratrefiladamtca1.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladamtca2.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladamtca3.png')],polida:[(window.TorcisaoImg||String)(MEDIA+'barrapolidamtca1.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidamtca2.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidamtca3.png')]},
 atc:{label:'ATC',trefilada:[(window.TorcisaoImg||String)(MEDIA+'barratrefiladaatca1.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladaatca2.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladaatca3.png')],polida:[(window.TorcisaoImg||String)(MEDIA+'barrapolidaatca1.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidaatca2.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidaatca3.png')]},
 ressulfurado:{label:'Ressulfurado',trefilada:[(window.TorcisaoImg||String)(MEDIA+'barratrefiladaressulfuradoa1.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladaressulfuradoa2.png'),(window.TorcisaoImg||String)(MEDIA+'barratrefiladaressulfuradoa3.png')],polida:[(window.TorcisaoImg||String)(MEDIA+'barrapolidaressulfuradoa1.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidaressulfuradoa2.png'),(window.TorcisaoImg||String)(MEDIA+'barrapolidaressulfuradoa3.png')]}
};
let finish='trefilada',angle=0;
const formVariantMap={
 btc:{barra_trefilada:'Barra Redonda - BTC - 1004 a 1020',especificacao_do_aco:'Baixo Teor de Carbono (1004 a 1020)',origin:'LP Barra | Baixo Carbono'},
 mtc:{barra_trefilada:'Barra Redonda - MTC - 1035 a 1045',especificacao_do_aco:'Médio Teor de Carbono (1035 a 1050)',origin:'LP Barra | Médio Carbono'},
 atc:{barra_trefilada:'Barra Redonda - ATC - 1050 a 1090',especificacao_do_aco:'Alto Teor de Carbono (1060 a 1090)',origin:'LP Barra | Alto Carbono'},
 ressulfurado:{barra_trefilada:'Barra Trefilada - Aço Ressulfurado - 11SMn37',especificacao_do_aco:'Aço Ressulfurado (11SMn37)',origin:'LP Barra | Aço Ressulfurado'}
};
function setHubSpotField(form,name,value){
 const fields=qa(`[name="${name}"]`,form);if(!fields.length)return false;
 let applied=false;
 fields.forEach(field=>{
  if(field.type==='radio'||field.type==='checkbox'){
   const should=field.value===value;
   if(should){field.checked=true;field.dispatchEvent(new Event('input',{bubbles:true}));field.dispatchEvent(new Event('change',{bubbles:true}));applied=true;}
   return;
  }
  if(field.value!==value)field.value=value;
  field.dispatchEvent(new Event('input',{bubbles:true}));field.dispatchEvent(new Event('change',{bubbles:true}));applied=true;
 });
 return applied;
}
function syncBarQuoteForm(formNode){
 const form=formNode||q('#bfQuoteForm form.hs-form')||q('#bfQuoteForm form');if(!form)return;
 const selected=formVariantMap[kind]||formVariantMap.btc;
 setHubSpotField(form,'barra_trefilada',selected.barra_trefilada);
 setHubSpotField(form,'especificacao_do_aco',selected.especificacao_do_aco);
 setHubSpotField(form,'pagina_de_origem_do_lead',selected.origin);
}
const image=$('bfImage'),wrap=$('bfImageWrap'),lens=$('bfLens'),stage=q('.hf-stage',root);
let lensCanvas=lens.querySelector('canvas');
if(!lensCanvas){
  lensCanvas=document.createElement('canvas');
  lensCanvas.className='hf-lens-canvas';
  lensCanvas.setAttribute('aria-hidden','true');
  lens.appendChild(lensCanvas);
}
const lensCtx=lensCanvas.getContext('2d');
function rows(items){return items.map(([a,b])=>`<div class="hf-spec-row"><small>${a}</small><strong>${b}</strong></div>`).join('')}
function ensureFinishPicker(){
 let picker=$('bfImageVariants');
 if(picker)return picker;
 picker=document.createElement('div');picker.id='bfImageVariants';picker.className='hf-image-variants';picker.setAttribute('role','group');picker.setAttribute('aria-label','Acabamento da barra');
 stage?.prepend(picker);
 return picker;
}
function ensureAnglePicker(){
 let picker=$('bfBtcAnglePicker');
 if(picker)return picker;
 picker=document.createElement('div');picker.id='bfBtcAnglePicker';picker.className='tor-btc-angle-picker';picker.setAttribute('role','group');
 stage?.appendChild(picker);
 return picker;
}
function renderGallery(){
 const g=galleries[kind]||galleries.btc;
 const urls=g[finish]||g.trefilada;
 if(angle>=urls.length)angle=0;
 const finishPicker=ensureFinishPicker();
 finishPicker.innerHTML='';
 [['trefilada','Trefilada'],['polida','Polida']].forEach(([key,label])=>{
   const btn=document.createElement('button');btn.type='button';btn.className='hf-image-variant'+(finish===key?' is-active':'');btn.textContent=label;btn.setAttribute('aria-pressed',finish===key?'true':'false');
   btn.addEventListener('click',e=>{e.preventDefault();e.stopPropagation();finish=key;angle=0;renderGallery();track('product_finish_select',{product:'barra_trefilada',variant:kind,finish:key});});
   finishPicker.appendChild(btn);
 });
 const anglePicker=ensureAnglePicker();anglePicker.setAttribute('aria-label','Ângulos da barra '+g.label);anglePicker.innerHTML='<small>Ângulos</small>';
 urls.forEach((src,index)=>{
   const btn=document.createElement('button');btn.type='button';btn.className='tor-btc-angle-btn'+(index===angle?' is-active':'');btn.setAttribute('aria-label','Ver ângulo '+(index+1));btn.setAttribute('aria-pressed',index===angle?'true':'false');
   const thumb=document.createElement('img');thumb.src=src;thumb.alt='';thumb.loading='lazy';thumb.decoding='async';thumb.width=180;thumb.height=120;btn.appendChild(thumb);
   btn.addEventListener('click',e=>{e.preventDefault();e.stopPropagation();angle=index;renderGallery();});
   anglePicker.appendChild(btn);
 });
 const src=urls[angle];
 image.src=src;
 image.removeAttribute('srcset');
 image.alt='Barra '+g.label+' '+(finish==='polida'?'polida':'trefilada')+' · ângulo '+(angle+1);
 lens.style.backgroundImage='none';
 lens.classList.remove('is-visible');
 $('bfCaptionMeta').textContent=(finish==='polida'?'Polida':'Trefilada')+' · ângulo '+(angle+1);
}
function render(){
 const l11=$('bf11smn37PageLink');if(l11)l11.style.display=kind==='ressulfurado'?'':'none';
 const d=data[kind];
 qa('[data-bf-kind]').forEach(b=>{const on=b.dataset.bfKind===kind;b.classList.toggle('is-active',on);b.setAttribute('aria-selected',on?'true':'false')});
 $('bfProductTitle').textContent=d.title;$('bfProductLead').textContent=d.lead;$('bfFacts').innerHTML=d.facts.map(([a,b])=>`<div class="hf-fact"><small>${a}</small><strong>${b}</strong></div>`).join('');
 $('bfSpecs').innerHTML=rows(d.specs);$('bfAvailability').innerHTML=`<table class="hf-availability-table"><thead><tr><th>Referência</th><th>Informação</th></tr></thead><tbody>${d.availability.map(([a,b])=>`<tr><td>${a}</td><td>${b}</td></tr>`).join('')}</tbody></table>`;
 $('bfApplications').innerHTML=d.apps.map(x=>`<li>${x}</li>`).join('');$('bfCaptionTitle').textContent=d.title;renderGallery();zoom=1;updateZoom();
}
function updateZoom(){image.style.setProperty('--hf-zoom',zoom);$('bfZoomLabel').textContent=zoom.toLocaleString('pt-BR',{minimumFractionDigits:1,maximumFractionDigits:1})+'×'}
qa('[data-bf-kind]').forEach(b=>b.addEventListener('click',()=>{kind=b.dataset.bfKind;finish='trefilada';angle=0;render();syncBarQuoteForm();track('product_variant_select',{product:'barra_trefilada',variant:kind})}));$('bfZoomIn').addEventListener('click',()=>{zoom=Math.min(2.6,zoom+.2);updateZoom()});$('bfZoomOut').addEventListener('click',()=>{zoom=Math.max(.8,zoom-.2);updateZoom()});
function hideLens(){
  wrap.style.setProperty('--tilt-x','0deg');
  wrap.style.setProperty('--tilt-y','0deg');
  lens.classList.remove('is-visible');
}
wrap.addEventListener('mousemove',e=>{
  if(innerWidth<768){hideLens();return;}
  const wr=wrap.getBoundingClientRect();
  const ir=image.getBoundingClientRect();
  const inside=e.clientX>=ir.left&&e.clientX<=ir.right&&e.clientY>=ir.top&&e.clientY<=ir.bottom;
  if(!inside){hideLens();return;}

  const wrapX=e.clientX-wr.left;
  const wrapY=e.clientY-wr.top;
  const lensW=lens.offsetWidth||150;
  const lensH=lens.offsetHeight||150;
  const factor=2.4;

  /* Zera qualquer inclinação antes de mapear o cursor para os pixels reais. */
  wrap.style.setProperty('--tilt-x','0deg');
  wrap.style.setProperty('--tilt-y','0deg');

  const stableRect=image.getBoundingClientRect();
  const px=(e.clientX-stableRect.left)/stableRect.width;
  const py=(e.clientY-stableRect.top)/stableRect.height;
  if(px<0||px>1||py<0||py>1||!image.naturalWidth||!image.naturalHeight){hideLens();return;}

  lens.style.left=wrapX+'px';
  lens.style.top=wrapY+'px';

  const dpr=Math.min(window.devicePixelRatio||1,2);
  const targetW=Math.round(lensW*dpr);
  const targetH=Math.round(lensH*dpr);
  if(lensCanvas.width!==targetW||lensCanvas.height!==targetH){
    lensCanvas.width=targetW;
    lensCanvas.height=targetH;
  }
  lensCanvas.style.width=lensW+'px';
  lensCanvas.style.height=lensH+'px';

  const sourceX=px*image.naturalWidth;
  const sourceY=py*image.naturalHeight;
  const cropW=(lensW/factor)*(image.naturalWidth/stableRect.width);
  const cropH=(lensH/factor)*(image.naturalHeight/stableRect.height);
  const sx=sourceX-cropW/2;
  const sy=sourceY-cropH/2;

  lensCtx.setTransform(dpr,0,0,dpr,0,0);
  lensCtx.clearRect(0,0,lensW,lensH);
  lensCtx.fillStyle='#fff';
  lensCtx.fillRect(0,0,lensW,lensH);

  const ix0=Math.max(0,sx);
  const iy0=Math.max(0,sy);
  const ix1=Math.min(image.naturalWidth,sx+cropW);
  const iy1=Math.min(image.naturalHeight,sy+cropH);

  if(ix1>ix0&&iy1>iy0){
    const dx=(ix0-sx)*(lensW/cropW);
    const dy=(iy0-sy)*(lensH/cropH);
    const dw=(ix1-ix0)*(lensW/cropW);
    const dh=(iy1-iy0)*(lensH/cropH);
    lensCtx.drawImage(image,ix0,iy0,ix1-ix0,iy1-iy0,dx,dy,dw,dh);
  }

  lens.classList.add('is-visible');
});
wrap.addEventListener('mouseleave',hideLens);
const light=$('bfLightbox');function openLight(){const li=$('bfLightboxImage');li.src=image.currentSrc||image.src;li.alt=image.alt;light.classList.add('is-open');light.setAttribute('aria-hidden','false');document.body.style.overflow='hidden'}function closeLight(){light.classList.remove('is-open');light.setAttribute('aria-hidden','true');document.body.style.overflow=''}wrap.addEventListener('click',openLight);q('.hf-lightbox-close',light)?.addEventListener('click',closeLight);light.addEventListener('click',e=>{if(e.target===light)closeLight()});
const assistant=$('bfAssistant'),chat=$('bfChat'),input=$('bfAssistantInput');function addMsg(role,text,loading=false){const d=document.createElement('div');d.className='hf-msg '+role+(loading?' is-loading':'');d.textContent=text;chat.appendChild(d);chat.scrollTop=chat.scrollHeight;return d}function openAssistant(){assistant.classList.add('is-open');assistant.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';setTimeout(()=>input.focus(),100)}function closeAssistant(){assistant.classList.remove('is-open');assistant.setAttribute('aria-hidden','true');document.body.style.overflow=''}$('bfAssistantOpen')?.addEventListener('click',openAssistant);$('bfAssistantOpenBottom')?.addEventListener('click',openAssistant);q('.hf-assistant-close',assistant)?.addEventListener('click',closeAssistant);assistant.addEventListener('click',e=>{if(e.target===assistant)closeAssistant()});$('bfManualAction').addEventListener('click',()=>{const k=$('bfManualSelect').value,d=data[k],res=$('bfManualResult');res.innerHTML=`<strong>${d.title}</strong><small>${d.lead}</small><div class="hf-manual-tags">${d.facts.slice(0,3).map(x=>`<span>${x[0]}: ${x[1]}</span>`).join('')}</div>`;res.classList.add('is-visible')});
async function send(){const text=input.value.trim();if(!text)return;input.value='';addMsg('user',text);history.push({role:'user',content:text});const load=addMsg('assistant','Consultando as informações Torcisão…',true);try{const r=await fetch(cfg.rest||'/wp-json/torcisao/v1/application-assistant',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify({query:text,history:history.slice(-24)})});const j=await r.json();const ans=j.answer||j.error||'Não consegui concluir essa consulta agora. Fale com um especialista da Torcisão.';load.classList.remove('is-loading');load.textContent=ans;history.push({role:'assistant',content:ans});track('theo_query',{page:'barra_trefilada',product_key:j.product_key||''})}catch(e){load.classList.remove('is-loading');load.textContent='Não consegui concluir essa consulta agora. Fale com um especialista da Torcisão.';}}$('bfAssistantSend').addEventListener('click',send);input.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();send()}});
const drawer=$('bfQuoteDrawer'),tab=$('bfQuoteTab');let formMounted=false;function label(open){const s=q('.btn-cta-mobile-label',tab);if(s)s.textContent=open?'Fechar':'Solicitar cotação';tab.setAttribute('aria-label',open?'Fechar cotação':'Solicitar cotação')}function mountForm(){if(formMounted){syncBarQuoteForm();return;}formMounted=true;const boot=()=>{if(window.hbspt?.forms){window.hbspt.forms.create({portalId:cfg.portalId||'50818463',formId:cfg.formId||'7032f62e-b2f6-486a-8db7-bd2822b5db93',region:'na1',target:'#bfQuoteForm',onFormReady:function(el){const node=el instanceof Element?el:(el&&el[0])?el[0]:q('#bfQuoteForm form.hs-form');syncBarQuoteForm(node);setTimeout(()=>syncBarQuoteForm(node),150);setTimeout(()=>syncBarQuoteForm(node),500);}});return}setTimeout(boot,100)};if(!document.querySelector('script[src*="js.hsforms.net/forms/embed/v2.js"]')){const s=document.createElement('script');s.src='https://js.hsforms.net/forms/embed/v2.js';s.charset='utf-8';s.onload=boot;document.head.appendChild(s)}else boot()}function openDrawer(origin='barra_aba_cotacao'){drawer.classList.add('is-open');drawer.setAttribute('aria-hidden','false');document.body.classList.add('torcisao-form-drawer-open');label(true);mountForm();track('quote_form_open',{origin,product:'barra_trefilada',variant:kind})}function closeDrawer(){drawer.classList.remove('is-open');drawer.setAttribute('aria-hidden','true');document.body.classList.remove('torcisao-form-drawer-open');label(false)}tab.addEventListener('click',()=>drawer.classList.contains('is-open')?closeDrawer():openDrawer(tab.dataset.analyticsOrigin));q('.hf-quote-close',drawer)?.addEventListener('click',closeDrawer);qa('.js-bf-quote').forEach(b=>b.addEventListener('click',()=>openDrawer(b.dataset.analyticsOrigin||'barra_cta')));
document.addEventListener('keydown',e=>{if(e.key==='Escape'){if(light.classList.contains('is-open'))closeLight();else if(assistant.classList.contains('is-open'))closeAssistant();else if(drawer.classList.contains('is-open'))closeDrawer()}});render();
})();
