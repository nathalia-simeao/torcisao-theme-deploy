(function(){
'use strict';
const root=document.getElementById('haste-aterramento');if(!root)return;
const $=id=>document.getElementById(id),q=(s,c=document)=>c.querySelector(s),qa=(s,c=document)=>Array.from(c.querySelectorAll(s));
const cfg=window.TORCISAO_HASTE_PAGE||{};
const track=(event,params={})=>{window.dataLayer=window.dataLayer||[];window.dataLayer.push(Object.assign({event},params));};
const base=location.origin;
const commonApps=['Sistemas de aterramento','SPDA','Geração e transmissão de energia','Distribuição de energia','Redes de telecomunicações','Aterramento de equipamentos','Energias renováveis','Construção industrial'];
const connectorImages={
 'olhal-simples':'https://torcisao.com.br/wp-content/uploads/2026/09/olhalsimples.png',
 'olhal-reforcado':'https://torcisao.com.br/wp-content/uploads/2026/09/olhalreforcado.png',
 'grampo-simples':'https://torcisao.com.br/wp-content/uploads/2026/09/formatoUsimples.png',
 'grampo-reforcado':'https://torcisao.com.br/wp-content/uploads/2026/09/formatoUreforcado.png'
};
const connectorData={
 'olhal-simples':{name:'Olhal Simples',lead:'Conector Torcisão para união entre haste e cabo em sistemas de aterramento.',weight:'2 kg / 100 peças',material:'Latão ou bronze'},
 'olhal-reforcado':{name:'Olhal Reforçado',lead:'Modelo reforçado para conexão entre haste e cabo em sistemas de aterramento.',weight:'4 kg / 100 peças',material:'Latão ou bronze'},
 'grampo-simples':{name:'Grampo U Simples',lead:'Conector em formato U para união entre haste e cabo.',weight:'8,5 kg / 100 peças',material:'Latão ou bronze'},
 'grampo-reforcado':{name:'Grampo U Reforçado',lead:'Modelo reforçado em formato U para conexão entre haste e cabo.',weight:'15 kg / 100 peças',material:'Latão ou bronze'}
};
const data={
 baixa:{
   kicker:'Haste de aterramento',
   title:'Baixa Camada · 20 µm',
   lead:'Núcleo sólido de aço-carbono SAE 1010/1020 com revestimento de cobre de 20 µm. Consulte as combinações disponíveis de diâmetro e comprimento para a sua especificação.',
   image:(window.TorcisaoImg||String)('https://torcisao.com.br/wp-content/uploads/2026/09/baixacamada.png'),
   facts:[['Camada','20 µm'],['Material','SAE 1010/1020'],['Perfil','Redondo'],['Acabamento','Trefilado / cobre']],
   specs:[['Revestimento','Cobre · 20 µm'],['Núcleo','Aço-carbono SAE 1010/1020'],['Perfil','Redondo'],['Acabamento','Trefilado / cobre']],
   availability:[
     ['9,00 mm','1.000 · 1.200 · 1.500 · 2.000 · 2.400 mm'],
     ['10,00 mm','1.000 · 1.200 · 1.500 · 2.000 · 2.400 mm'],
     ['11,00 mm','1.200 · 1.500 · 2.000 · 2.400 · 3.000 mm'],
     ['12,30 mm','1.200 · 1.500 · 2.000 · 2.400 · 3.000 mm'],
     ['12,70 mm','2.000 · 2.400 mm'],
     ['15,40 mm','1.200 · 1.500 · 2.000 · 2.400 · 3.000 mm']
   ],
   apps:commonApps
 },
 alta:{
   kicker:'Haste de aterramento',
   title:'Alta Camada · 254 µm',
   lead:'Núcleo de aço-carbono SAE 1010/1020 com revestimento eletrolítico de cobre, pureza ≥ 99,9% e camada de 254 µm, conforme ABNT NBR 13571.',
   image:(window.TorcisaoImg||String)('https://torcisao.com.br/wp-content/uploads/2026/09/altacamada.png'),
   facts:[['Camada','254 µm'],['Material','SAE 1010/1020'],['Cobre','Pureza ≥ 99,9%'],['Norma','ABNT NBR 13571']],
   specs:[['Revestimento','Cobre eletrolítico · 254 µm'],['Pureza do cobre','≥ 99,9%'],['Núcleo','Aço-carbono SAE 1010/1020'],['Norma','ABNT NBR 13571'],['Tolerância','Sob consulta'],['Perfil','Redondo'],['Acabamento','Trefilado / cobre']],
   availability:[
     ['1/2”','2.400 · 3.000 mm'],
     ['5/8”','2.400 · 3.000 mm'],
     ['3/4”','2.400 · 3.000 mm'],
     ['2.000 mm','Sob consulta']
   ],
   apps:commonApps
 },
 conectores:{kicker:'Conectores para haste',title:'Olhal Simples',lead:connectorData['olhal-simples'].lead,image:connectorImages['olhal-simples'],facts:[['Norma','ABNT NBR 5370'],['Material','Latão ou bronze'],['Referência','2 kg / 100 peças'],['Aplicação','Haste + cabo']],specs:[['Norma','ABNT NBR 5370'],['Modelos','Olhal simples / reforçado · Grampo U simples / reforçado'],['Materiais','Latão ou bronze'],['Aplicação','Conexão entre haste e cabo']],availability:[['Olhal','Simples · Reforçado'],['Grampo U','Simples · Reforçado']],apps:['Sistemas de aterramento','Ambientes residenciais','Instalações prediais','Instalações industriais','Distribuição de energia','Telecomunicações']}
};
let kind=root.dataset.initialKind||'baixa',connector='olhal-simples',zoom=1;
const image=$('hfImage'),wrap=$('hfImageWrap'),lens=$('hfLens');
function themeAsset(path){if(path.startsWith('http'))return path;const themeLink=qa('link[href*="torcisao-haste-family.css"]')[0]?.href||'';const themeScript=qa('script[src*="torcisao-haste-family.js"]')[0]?.src||'';const baseTheme=(themeLink||themeScript).split('/assets/')[0]||'/wp-content/themes/theme';return path.startsWith('assets/')?baseTheme+'/'+path:path;}
function facts(items){$('hfFacts').innerHTML=items.map(([a,b])=>`<div class="hf-fact"><small>${a}</small><strong>${b}</strong></div>`).join('')}
function specs(items){$('hfSpecs').innerHTML=items.map(([a,b])=>`<div class="hf-spec-row"><small>${a}</small><strong>${b}</strong></div>`).join('')}
function availability(items){$('hfAvailability').innerHTML=`<table class="hf-availability-table"><thead><tr><th>Medida / referência</th><th>Disponibilidade / condição</th></tr></thead><tbody>${items.map(([a,b])=>`<tr><td>${a}</td><td>${b}</td></tr>`).join('')}</tbody></table><p class="hf-confidential-note">Tolerâncias, combinações e condições específicas devem ser confirmadas com a equipe Torcisão.</p>`}
function render(){
 const conLink=$('hfConnectorsPageLink');if(conLink)conLink.style.display=kind==='conectores'?'':'none';
 let d=data[kind];if(kind==='conectores'){const c=connectorData[connector];d=Object.assign({},d,{title:c.name,lead:c.lead,image:connectorImages[connector],facts:[['Norma','ABNT NBR 5370'],['Material',c.material],['Referência',c.weight],['Aplicação','Haste + cabo']]});}
 qa('.hf-family-tab').forEach(b=>{const on=b.dataset.hfKind===kind;b.classList.toggle('is-active',on);b.setAttribute('aria-selected',on?'true':'false')});
 $('hfKicker').textContent=d.kicker;$('hfProductTitle').textContent=d.title;$('hfProductLead').textContent=d.lead;facts(d.facts);specs(d.specs);availability(d.availability);$('hfApplications').innerHTML=d.apps.map(x=>`<li>${x}</li>`).join('');
 $('hfConnectorPicker').classList.toggle('is-visible',kind==='conectores');qa('.hf-connector-btn').forEach(b=>b.classList.toggle('is-active',b.dataset.hfConnector===connector));
 image.classList.toggle('is-connector',kind==='conectores');image.src=themeAsset(d.image);image.alt=d.title;$('hfCaptionKicker').textContent=d.kicker;$('hfCaptionTitle').textContent=d.title;$('hfCaptionMeta').textContent=kind==='conectores'?'Conector para haste':'Produto Torcisão';zoom=1;updateZoom();
}
function updateZoom(){image.style.setProperty('--hf-zoom',zoom);$('hfZoomLabel').textContent=zoom.toLocaleString('pt-BR',{minimumFractionDigits:1,maximumFractionDigits:1})+'×'}
qa('.hf-family-tab').forEach(b=>b.addEventListener('click',()=>{kind=b.dataset.hfKind;render();if(typeof refreshQuoteForm==='function')refreshQuoteForm();track('product_variant_select',{product:'haste_aterramento',variant:kind})}));qa('.hf-connector-btn').forEach(b=>b.addEventListener('click',()=>{connector=b.dataset.hfConnector;render();track('connector_model_select',{model:connector})}));$('hfZoomIn').addEventListener('click',()=>{zoom=Math.min(2.6,zoom+.2);updateZoom()});$('hfZoomOut').addEventListener('click',()=>{zoom=Math.max(.8,zoom-.2);updateZoom()});
wrap.addEventListener('mousemove',e=>{if(innerWidth<768)return;const r=wrap.getBoundingClientRect(),x=e.clientX-r.left,y=e.clientY-r.top;wrap.style.setProperty('--tilt-y',((x/r.width-.5)*5)+'deg');wrap.style.setProperty('--tilt-x',((.5-y/r.height)*5)+'deg');lens.style.left=x+'px';lens.style.top=y+'px';lens.style.backgroundImage=`url("${image.currentSrc||image.src}")`;lens.style.backgroundSize=`${image.clientWidth*2.3}px ${image.clientHeight*2.3}px`;lens.style.backgroundPosition=`${-(x-r.width/2)*2.0 + lens.clientWidth/2}px ${-(y-r.height/2)*2.0 + lens.clientHeight/2}px`;lens.classList.add('is-visible')});wrap.addEventListener('mouseleave',()=>{wrap.style.setProperty('--tilt-x','0deg');wrap.style.setProperty('--tilt-y','0deg');lens.classList.remove('is-visible')});
const light=$('hfLightbox');function openLight(){const li=$('hfLightboxImage');li.src=image.currentSrc||image.src;li.alt=image.alt;light.classList.add('is-open');light.setAttribute('aria-hidden','false');document.body.style.overflow='hidden'}function closeLight(){light.classList.remove('is-open');light.setAttribute('aria-hidden','true');document.body.style.overflow=''}wrap.addEventListener('click',openLight);wrap.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' ')openLight()});q('.hf-lightbox-close',light)?.addEventListener('click',closeLight);light.addEventListener('click',e=>{if(e.target===light)closeLight()});

const assistant=$('hfAssistant'),chat=$('hfChat'),input=$('hfAssistantInput');let history=[];function addMsg(role,text,loading=false){const d=document.createElement('div');d.className='hf-msg '+role+(loading?' is-loading':'');d.textContent=text;chat.appendChild(d);chat.scrollTop=chat.scrollHeight;return d}function openAssistant(){assistant.classList.add('is-open');assistant.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';setTimeout(()=>input.focus(),100)}function closeAssistant(){assistant.classList.remove('is-open');assistant.setAttribute('aria-hidden','true');document.body.style.overflow=''}$('hfAssistantOpen')?.addEventListener('click',openAssistant);$('hfAssistantOpenBottom')?.addEventListener('click',openAssistant);q('.hf-assistant-close',assistant)?.addEventListener('click',closeAssistant);assistant.addEventListener('click',e=>{if(e.target===assistant)closeAssistant()});
$('hfManualAction').addEventListener('click',()=>{const k=$('hfManualSelect').value,d=data[k],res=$('hfManualResult');res.innerHTML=`<strong>${d.title}</strong><small>${d.lead}</small><div class="hf-manual-tags">${d.facts.slice(0,3).map(x=>`<span>${x[0]}: ${x[1]}</span>`).join('')}</div>`;res.classList.add('is-visible')});
async function send(){const text=input.value.trim();if(!text)return;input.value='';addMsg('user',text);history.push({role:'user',content:text});const load=addMsg('assistant','Consultando as informações Torcisão…',true);try{const r=await fetch(cfg.rest||'/wp-json/torcisao/v1/application-assistant',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify({query:text,history:history.slice(-24)})});const j=await r.json();const ans=j.answer||j.error||'Não consegui concluir essa consulta agora. Fale com um especialista da Torcisão.';load.classList.remove('is-loading');load.textContent=ans;history.push({role:'assistant',content:ans});track('theo_query',{page:'haste_aterramento',product_key:j.product_key||''})}catch(e){load.classList.remove('is-loading');load.textContent='Não consegui concluir essa consulta agora. Fale com um especialista da Torcisão.';}}$('hfAssistantSend').addEventListener('click',send);input.addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();send()}});

function hfPageLanguage(){const htmlLang=(document.documentElement.lang||'').toLowerCase(),path=location.pathname.toLowerCase();if(htmlLang.startsWith('en')||path.startsWith('/en/'))return'en';if(htmlLang.startsWith('es')||path.startsWith('/es/'))return'es';return'pt';}
const hfFormTranslations={
 en:[
  ['Nome','Name'],['Empresa','Company'],['E-mail Corporativo','Corporate Email'],['E-mail','Email'],['Contato / WhatsApp','Phone / WhatsApp'],['O que deseja cotar?','What would you like to quote?'],
  ['Baixa Camada','Low Coating'],['Alta Camada','High Coating'],['Conectores','Connectors'],
  ['Diâmetro - Haste Baixa Camada','Diameter - Low Coating Rod'],['Comprimento - Haste Baixa Camada','Length - Low Coating Rod'],['Quantidade de Peças - Baixa Camada','Quantity - Low Coating Rod'],
  ['Diâmetro - Haste Alta Camada','Diameter - High Coating Rod'],['Comprimento - Haste Alta Camada','Length - High Coating Rod'],['Quantidade de Peças - Alta Camada','Quantity - High Coating Rod'],
  ['Modelo do Conector','Connector Model'],['Quantidade de Peças - Conectores','Quantity - Connectors'],['Sob Consulta','Upon Request'],
  ['Ao marcar as caixas abaixo, você concorda em receber comunicações da Torcisão Trefilados. Você pode cancelar a inscrição a qualquer momento.','By checking the boxes below, you agree to receive communications from Torcisão Trefilados. You can unsubscribe at any time.'],
  ['Ao marcar as caixas abaixo, você concorda em receber comunicações da Torcisão Trefilados.','By checking the boxes below, you agree to receive communications from Torcisão Trefilados.'],['Você pode cancelar a inscrição a qualquer momento.','You can unsubscribe at any time.'],
  ['Para podermos responder à sua solicitação e enviar seu orçamento, precisamos do seu consentimento para armazenar e processar seus dados, de acordo com a nossa','To respond to your request and send your quote, we need your consent to store and process your data in accordance with our'],
  ['Eu li e concordo com a','I have read and agree to the'],['da Torcisão Trefilados e autorizo o processamento dos meus dados.','of Torcisão Trefilados and authorize the processing of my data.'],
  ['Política de Cookies','Cookie Policy'],['Política de Privacidade','Privacy Policy'],['Enviar','Submit'],
  ['Preencha este campo obrigatório.','Please complete this required field.'],['Selecione pelo menos uma opção.','Please select at least one option.'],['Insira um endereço de e-mail válido.','Please enter a valid email address.'],['Insira um número de telefone válido.','Please enter a valid phone number.']
 ],
 es:[
  ['Nome','Nombre'],['Empresa','Empresa'],['E-mail Corporativo','Correo electrónico corporativo'],['E-mail','Correo electrónico'],['Contato / WhatsApp','Teléfono / WhatsApp'],['O que deseja cotar?','¿Qué desea cotizar?'],
  ['Baixa Camada','Baja Capa'],['Alta Camada','Alta Capa'],['Conectores','Conectores'],
  ['Diâmetro - Haste Baixa Camada','Diámetro - Varilla de Baja Capa'],['Comprimento - Haste Baixa Camada','Longitud - Varilla de Baja Capa'],['Quantidade de Peças - Baixa Camada','Cantidad de piezas - Baja Capa'],
  ['Diâmetro - Haste Alta Camada','Diámetro - Varilla de Alta Capa'],['Comprimento - Haste Alta Camada','Longitud - Varilla de Alta Capa'],['Quantidade de Peças - Alta Camada','Cantidad de piezas - Alta Capa'],
  ['Modelo do Conector','Modelo del conector'],['Quantidade de Peças - Conectores','Cantidad de piezas - Conectores'],['Sob Consulta','Bajo consulta'],
  ['Ao marcar as caixas abaixo, você concorda em receber comunicações da Torcisão Trefilados. Você pode cancelar a inscrição a qualquer momento.','Al marcar las casillas a continuación, acepta recibir comunicaciones de Torcisão Trefilados. Puede darse de baja en cualquier momento.'],
  ['Ao marcar as caixas abaixo, você concorda em receber comunicações da Torcisão Trefilados.','Al marcar las casillas a continuación, acepta recibir comunicaciones de Torcisão Trefilados.'],['Você pode cancelar a inscrição a qualquer momento.','Puede darse de baja en cualquier momento.'],
  ['Para podermos responder à sua solicitação e enviar seu orçamento, precisamos do seu consentimento para armazenar e processar seus dados, de acordo com a nossa','Para responder a su solicitud y enviarle su cotización, necesitamos su consentimiento para almacenar y procesar sus datos de acuerdo con nuestra'],
  ['Eu li e concordo com a','He leído y acepto la'],['da Torcisão Trefilados e autorizo o processamento dos meus dados.','de Torcisão Trefilados y autorizo el tratamiento de mis datos.'],
  ['Política de Cookies','Política de Cookies'],['Política de Privacidade','Política de Privacidad'],['Enviar','Enviar'],
  ['Preencha este campo obrigatório.','Complete este campo obligatorio.'],['Selecione pelo menos uma opção.','Seleccione al menos una opción.'],['Insira um endereço de e-mail válido.','Introduzca una dirección de correo electrónico válida.'],['Insira um número de telefone válido.','Introduzca un número de teléfono válido.']
 ]
};
function hfHubSpotI18n(){
 const lang=hfPageLanguage();
 if(lang==='en')return{locale:'en',submitText:'Submit',translations:{en:{fieldLabels:{firstname:'Name',company:'Company',email:'Email',phone:'Phone / WhatsApp',o_que_deseja_cotar:'What would you like to quote?',diametro__haste_baixa_camada:'Diameter - Low Coating Rod',comprimento___haste_baixa_camada:'Length - Low Coating Rod',quantidade_de_pecas:'Quantity - Low Coating Rod',diametro__haste_alta_camada:'Diameter - High Coating Rod',comprimento__haste_alta_camada:'Length - High Coating Rod',quantidade_de_pecas__alta_camada:'Quantity - High Coating Rod',modelo_do_conector:'Connector Model',quantidade_de_pecas__conectores:'Quantity - Connectors'},submitText:'Submit'}}};
 if(lang==='es')return{locale:'es',submitText:'Enviar',translations:{es:{fieldLabels:{firstname:'Nombre',company:'Empresa',email:'Correo electrónico',phone:'Teléfono / WhatsApp',o_que_deseja_cotar:'¿Qué desea cotizar?',diametro__haste_baixa_camada:'Diámetro - Varilla de Baja Capa',comprimento___haste_baixa_camada:'Longitud - Varilla de Baja Capa',quantidade_de_pecas:'Cantidad de piezas - Baja Capa',diametro__haste_alta_camada:'Diámetro - Varilla de Alta Capa',comprimento__haste_alta_camada:'Longitud - Varilla de Alta Capa',quantidade_de_pecas__alta_camada:'Cantidad de piezas - Alta Capa',modelo_do_conector:'Modelo del conector',quantidade_de_pecas__conectores:'Cantidad de piezas - Conectores'},submitText:'Enviar'}}};
 return{locale:'pt-br',submitText:'Enviar'};
}
function translateHubSpotForm(node){const lang=hfPageLanguage();if(lang==='pt'||!node)return;const pairs=hfFormTranslations[lang]||[];const walker=document.createTreeWalker(node,NodeFilter.SHOW_TEXT);let textNode;while((textNode=walker.nextNode())){const raw=textNode.nodeValue||'',trimmed=raw.trim();if(!trimmed)continue;let next=trimmed;for(const [from,to] of pairs){if(next===from){next=to;break}if(from.length>18&&next.includes(from))next=next.split(from).join(to);}if(next!==trimmed){const lead=(raw.match(/^\s*/)||[''])[0],trail=(raw.match(/\s*$/)||[''])[0];textNode.nodeValue=lead+next+trail;}}}
function watchHubSpotForm(node){translateHubSpotForm(node);let scheduled=false;const observer=new MutationObserver(()=>{if(scheduled)return;scheduled=true;requestAnimationFrame(()=>{scheduled=false;translateHubSpotForm(node);});});observer.observe(node,{childList:true,subtree:true,characterData:true});setTimeout(()=>translateHubSpotForm(node),150);setTimeout(()=>translateHubSpotForm(node),600);}

const drawer=$('hfQuoteDrawer'),tab=$('hfQuoteTab'),form=$('hfQuoteForm');let mountedFormId='';function label(open){const s=q('.btn-cta-mobile-label',tab);if(s)s.textContent=open?'Fechar':'Solicitar cotação';tab.setAttribute('aria-label',open?'Fechar cotação':'Solicitar cotação')}function currentFormId(){return cfg.formIds?.[kind]||cfg.formIds?.baixa||'8fdff701-c5a7-4684-9358-d557a70425a5'}function currentOrigin(){return kind==='alta'?'LP Haste AC':kind==='conectores'?'LP Haste | Conectores':'LP Haste BC'}function mountForm(force=false){const wanted=currentFormId();if(!force&&mountedFormId===wanted&&form.querySelector('form,iframe'))return;mountedFormId=wanted;form.innerHTML='<div class="hf-form-loading">Preparando formulário…</div>';const boot=()=>{if(window.hbspt?.forms){form.innerHTML='';const i18n=hfHubSpotI18n();window.hbspt.forms.create(Object.assign({portalId:cfg.portalId||'50818463',formId:wanted,region:'na1',target:'#hfQuoteForm',onFormReady:function(el){const node=el instanceof Element?el:(el&&el[0])?el[0]:form.querySelector('form.hs-form');const input=node?.querySelector('input[name="pagina_de_origem_do_lead"]');if(input){input.value=currentOrigin();input.dispatchEvent(new Event('input',{bubbles:true}));input.dispatchEvent(new Event('change',{bubbles:true}));}if(node)watchHubSpotForm(node);},onFormSubmitted:function(){track('generate_lead',{origin:'haste_quote_drawer',product:'haste_aterramento',variant:kind})}},i18n));return}setTimeout(boot,100)};if(!document.querySelector('script[src*="js.hsforms.net/forms/embed/v2.js"]')){const s=document.createElement('script');s.src='https://js.hsforms.net/forms/embed/v2.js';s.charset='utf-8';s.onload=boot;document.head.appendChild(s)}else boot()}function refreshQuoteForm(){if(drawer.classList.contains('is-open'))mountForm(true)}function openDrawer(origin='haste_aba_cotacao'){drawer.classList.add('is-open');drawer.setAttribute('aria-hidden','false');document.body.classList.add('torcisao-form-drawer-open');label(true);mountForm();track('quote_form_open',{origin,product:'haste_aterramento',variant:kind})}function closeDrawer(){drawer.classList.remove('is-open');drawer.setAttribute('aria-hidden','true');document.body.classList.remove('torcisao-form-drawer-open');label(false)}tab.addEventListener('click',()=>drawer.classList.contains('is-open')?closeDrawer():openDrawer(tab.dataset.analyticsOrigin));q('.hf-quote-close',drawer)?.addEventListener('click',closeDrawer);qa('.js-hf-quote').forEach(b=>b.addEventListener('click',()=>openDrawer(b.dataset.analyticsOrigin||'haste_cta')));

document.addEventListener('keydown',e=>{if(e.key==='Escape'){if(light.classList.contains('is-open'))closeLight();else if(assistant.classList.contains('is-open'))closeAssistant();else if(drawer.classList.contains('is-open'))closeDrawer()}});render();
})();
