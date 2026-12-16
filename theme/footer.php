<?php
if (!defined('ABSPATH')) exit;

$footer_lang = 'pt';
if (function_exists('pll_current_language') && pll_current_language('slug')) {
    $footer_lang = pll_current_language('slug');
} else {
    $locale = get_locale();
    if (strpos($locale, 'en') === 0) $footer_lang = 'en';
    elseif (strpos($locale, 'es') === 0) $footer_lang = 'es';
}

$footer_copy = [
    'pt' => [
        'institutional'=>'Institucional','contacts'=>'Contatos','payments'=>'Formas de Pagamento','where'=>'Onde Estamos',
        'quality'=>'Política de Qualidade','privacy'=>'Política de Privacidade','cookies'=>'Política de Cookies','home'=>'Início','products'=>'Produtos','blog'=>'Blog',
        'hours'=>'Horário de atendimento','work'=>'Trabalhe conosco','language'=>'Português (BR)','group'=>'Grupo Torcisão',
        'current_company'=>'Torcisão Trefilados','industrial'=>'Torcisão Industrial','current_site'=>'Você está neste site','industrial_note'=>'A Torcisão Trefilados fabrica barras, arames trefilados e hastes de aterramento. Procurando escoras e acessórios para construção? Acesse a Torcisão Industrial.','industrial_site'=>'Acesse o site da empresa',
        'associated'=>'Somos associados da','copyright'=>'Torcisão Copyright 2026 - Todos os direitos reservados',
        'work_kicker'=>'TRABALHE CONOSCO','work_title'=>'Faça parte da nossa equipe','work_intro'=>'Envie seu currículo diretamente para o RH ou fale com a equipe pelo WhatsApp.',
        'name'=>'Nome completo','email'=>'E-mail','phone'=>'Telefone / WhatsApp','message'=>'Mensagem para o RH (opcional)','resume'=>'Currículo','resume_help'=>'PDF, DOC ou DOCX · até 5 MB','send'=>'Enviar currículo para o RH','whatsapp'=>'Falar com o RH no WhatsApp',
        'consent'=>'Autorizo o envio dos meus dados e currículo para análise de oportunidades pela Torcisão, conforme a Política de Privacidade.',
        'a11y_kicker'=>'ACESSIBILIDADE','a11y_title'=>'Assistente de acessibilidade','a11y_intro'=>'Ajuste a leitura do site. As preferências ficam salvas neste navegador.',
        'font_up'=>'Aumentar texto','font_down'=>'Diminuir texto','contrast'=>'Mais contraste','links'=>'Destacar links','readable'=>'Fonte legível','motion'=>'Reduzir movimento','reset'=>'Restaurar configurações'
    ],
    'en' => [
        'institutional'=>'Institutional','contacts'=>'Contacts','payments'=>'Payment Methods','where'=>'Where We Are',
        'quality'=>'Quality Policy','privacy'=>'Privacy Policy','cookies'=>'Cookie Policy','home'=>'Home','products'=>'Products','blog'=>'Blog',
        'hours'=>'Business hours','work'=>'Work with us','language'=>'English','group'=>'Torcisão Group',
        'current_company'=>'Torcisão Trefilados','industrial'=>'Torcisão Industrial','current_site'=>'You are on this website','industrial_note'=>'Torcisão Trefilados manufactures cold-drawn bars, drawn wire and grounding rods. Looking for shoring props and construction accessories? Visit Torcisão Industrial.','industrial_site'=>'Visit company website',
        'associated'=>'We are members of','copyright'=>'Torcisão Copyright 2026 - All rights reserved',
        'work_kicker'=>'WORK WITH US','work_title'=>'Join our team','work_intro'=>'Send your resume directly to HR or contact the team on WhatsApp.',
        'name'=>'Full name','email'=>'Email','phone'=>'Phone / WhatsApp','message'=>'Message to HR (optional)','resume'=>'Resume','resume_help'=>'PDF, DOC or DOCX · up to 5 MB','send'=>'Send resume to HR','whatsapp'=>'Chat with HR on WhatsApp',
        'consent'=>'I authorize sending my data and resume for Torcisão recruitment analysis, according to the Privacy Policy.',
        'a11y_kicker'=>'ACCESSIBILITY','a11y_title'=>'Accessibility assistant','a11y_intro'=>'Adjust website reading. Preferences are saved in this browser.',
        'font_up'=>'Increase text','font_down'=>'Decrease text','contrast'=>'More contrast','links'=>'Highlight links','readable'=>'Readable font','motion'=>'Reduce motion','reset'=>'Reset settings'
    ],
    'es' => [
        'institutional'=>'Institucional','contacts'=>'Contactos','payments'=>'Formas de Pago','where'=>'Dónde Estamos',
        'quality'=>'Política de Calidad','privacy'=>'Política de Privacidad','cookies'=>'Política de Cookies','home'=>'Inicio','products'=>'Productos','blog'=>'Blog',
        'hours'=>'Horario de atención','work'=>'Trabaja con nosotros','language'=>'Español','group'=>'Grupo Torcisão',
        'current_company'=>'Torcisão Trefilados','industrial'=>'Torcisão Industrial','current_site'=>'Estás en este sitio','industrial_note'=>'Torcisão Trefilados fabrica barras, alambres trefilados y varillas de puesta a tierra. ¿Busca puntales y accesorios para construcción? Acceda a Torcisão Industrial.','industrial_site'=>'Accede al sitio de la empresa',
        'associated'=>'Somos miembros de','copyright'=>'Torcisão Copyright 2026 - Todos los derechos reservados',
        'work_kicker'=>'TRABAJA CON NOSOTROS','work_title'=>'Sé parte de nuestro equipo','work_intro'=>'Envía tu currículum directamente a RR.HH. o habla con el equipo por WhatsApp.',
        'name'=>'Nombre completo','email'=>'E-mail','phone'=>'Teléfono / WhatsApp','message'=>'Mensaje para RR.HH. (opcional)','resume'=>'Currículum','resume_help'=>'PDF, DOC o DOCX · hasta 5 MB','send'=>'Enviar currículum a RR.HH.','whatsapp'=>'Hablar con RR.HH. por WhatsApp',
        'consent'=>'Autorizo el envío de mis datos y currículum para análisis de oportunidades por Torcisão, según la Política de Privacidad.',
        'a11y_kicker'=>'ACCESIBILIDAD','a11y_title'=>'Asistente de accesibilidad','a11y_intro'=>'Ajusta la lectura del sitio. Las preferencias se guardan en este navegador.',
        'font_up'=>'Aumentar texto','font_down'=>'Disminuir texto','contrast'=>'Más contraste','links'=>'Destacar enlaces','readable'=>'Fuente legible','motion'=>'Reducir movimiento','reset'=>'Restaurar configuración'
    ]
];
$t = $footer_copy[$footer_lang] ?? $footer_copy['pt'];
?>

<footer class="site-footer tor-footer-v2" id="rodape">
  <div class="tor-footer-main">
    <div class="tor-footer-wrap">
      <div class="tor-footer-data">
        <section aria-labelledby="torFooterInstitutional">
          <h2 class="tor-footer-title" id="torFooterInstitutional"><?php echo esc_html($t['institutional']); ?></h2>
          <nav class="tor-footer-links" aria-label="<?php echo esc_attr($t['institutional']); ?>">
            <a href="<?php echo esc_url(home_url('/politicadequalidade/')); ?>"><?php echo esc_html($t['quality']); ?></a>
            <a href="<?php echo esc_url(home_url('/politicadeprivacidade/')); ?>"><?php echo esc_html($t['privacy']); ?></a>
            <a href="<?php echo esc_url(home_url('/politicadecookies/')); ?>"><?php echo esc_html($t['cookies']); ?></a>
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html($t['home']); ?></a>
            <a href="<?php echo esc_url(home_url('/#produtos')); ?>"><?php echo esc_html($t['products']); ?></a>
            <a href="<?php echo esc_url(home_url('/blog/')); ?>"><?php echo esc_html($t['blog']); ?></a>
            <?php
            $footer_contact_url = $footer_lang === 'pt' ? home_url('/contato/') : (function_exists('torcisao_contact_url') ? torcisao_contact_url($footer_lang) : '');
            $footer_contact_label = ['pt' => 'Contato', 'en' => 'Contact', 'es' => 'Contacto'][$footer_lang] ?? 'Contato';
            if ($footer_contact_url) : ?>
            <a href="<?php echo esc_url($footer_contact_url); ?>"><?php echo esc_html($footer_contact_label); ?></a>
            <?php endif; ?>
          </nav>
        </section>

        <section aria-labelledby="torFooterContacts">
          <h2 class="tor-footer-title" id="torFooterContacts"><?php echo esc_html($t['contacts']); ?></h2>
          <div class="tor-footer-contact-list">
            <a class="tor-footer-contact-link" href="tel:+551123349989"><span class="tor-footer-iconbox"><i class="bi bi-telephone"></i></span><span>(11) 2334-9989</span></a>
            <a class="tor-footer-contact-link" href="mailto:contatotrefilados@torcisao.com.br"><span class="tor-footer-iconbox"><i class="bi bi-envelope"></i></span><span>contatotrefilados@torcisao.com.br</span></a>
            <?php if (!empty($footer_contact_url)) : ?>
            <a class="tor-footer-contact-link" href="<?php echo esc_url($footer_contact_url); ?>"><span class="tor-footer-iconbox"><i class="bi bi-chat-dots"></i></span><span><?php echo esc_html(['pt' => 'Página de contato e cotação', 'en' => 'Contact and quote page', 'es' => 'Página de contacto y cotización'][$footer_lang] ?? 'Página de contato e cotação'); ?></span></a>
            <?php endif; ?>
          </div>
          <div class="tor-footer-social" role="group" aria-label="Redes sociais Torcisão">
            <a href="https://www.instagram.com/torcisaotrefilados/" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="https://www.linkedin.com/company/torcisaotrefilados/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
            <a href="https://www.facebook.com/torcisaotrefilados/" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="https://www.youtube.com/@TorcisaoTrefilados" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          </div>
          <div class="tor-footer-hours">
            <strong><i class="bi bi-clock"></i><?php echo esc_html($t['hours']); ?></strong>
            <p>Seg. a qui. 08:00–17:50<br>Sex. 08:00–17:40</p>
          </div>
        </section>

        <section aria-labelledby="torFooterPayments">
          <h2 class="tor-footer-title" id="torFooterPayments"><?php echo esc_html($t['payments']); ?></h2>
          <div class="tor-footer-payments" role="group" aria-label="Formas de pagamento aceitas">
            <span class="tor-pay tor-pay-logo tor-pay--visa" role="img" aria-label="Visa" title="Visa"><svg viewBox="0 0 256 83" width="48" height="24" aria-hidden="true" focusable="false"><defs><linearGradient id="torPayVisaGrad" x1="45.974%" x2="54.877%" y1="-2.006%" y2="100%"><stop offset="0%" stop-color="#222357"/><stop offset="100%" stop-color="#254aa5"/></linearGradient></defs><path fill="url(#torPayVisaGrad)" d="M132.397 56.24c-.146-11.516 10.263-17.942 18.104-21.763c8.056-3.92 10.762-6.434 10.73-9.94c-.06-5.365-6.426-7.733-12.383-7.825c-10.393-.161-16.436 2.806-21.24 5.05l-3.744-17.519c4.82-2.221 13.745-4.158 23-4.243c21.725 0 35.938 10.724 36.015 27.351c.085 21.102-29.188 22.27-28.988 31.702c.069 2.86 2.798 5.912 8.778 6.688c2.96.392 11.131.692 20.395-3.574l3.636 16.95c-4.982 1.814-11.385 3.551-19.357 3.551c-20.448 0-34.83-10.87-34.946-26.428m89.241 24.968c-3.967 0-7.31-2.314-8.802-5.865L181.803 1.245h21.709l4.32 11.939h26.528l2.506-11.939H256l-16.697 79.963zm3.037-21.601l6.265-30.027h-17.158zm-118.599 21.6L88.964 1.246h20.687l17.104 79.963zm-30.603 0L53.941 26.782l-8.71 46.277c-1.022 5.166-5.058 8.149-9.54 8.149H.493L0 78.886c7.226-1.568 15.436-4.097 20.41-6.803c3.044-1.653 3.912-3.098 4.912-7.026L41.819 1.245H63.68l33.516 79.963z" transform="matrix(1 0 0 -1 0 82.668)"/></svg></span>
            <span class="tor-pay tor-pay-logo tor-pay--mastercard" role="img" aria-label="Mastercard" title="Mastercard"><svg viewBox="0 0 58 36" width="48" height="24" aria-hidden="true" focusable="false"><circle cx="21" cy="18" r="15" fill="#eb001b"/><circle cx="37" cy="18" r="15" fill="#f79e1b"/><path d="M29 5.3a15 15 0 0 1 0 25.4 15 15 0 0 1 0-25.4Z" fill="#ff5f00"/></svg></span>
            <span class="tor-pay tor-pay-logo tor-pay--elo" role="img" aria-label="Elo" title="Elo"><svg viewBox="0 0 512 197" width="48" height="24" aria-hidden="true" focusable="false"><path fill="#fc0" d="M79.817 43.344A57.6 57.6 0 0 1 98.12 40.39c27.918 0 51.227 19.83 56.566 46.188l39.576-8.073C185.179 33.711 145.594 0 98.12 0a98 98 0 0 0-31.106 5.04z"/><path fill="#00a0de" d="m33.111 171.604l26.763-30.258c-11.946-10.584-19.484-26.03-19.484-43.239c0-17.196 7.527-32.635 19.466-43.206L33.091 24.64C12.802 42.614 0 68.869 0 98.107c0 29.256 12.807 55.519 33.111 73.497"/><path fill="#ec3413" d="M154.676 109.69c-5.362 26.345-28.646 46.137-56.556 46.137c-6.405 0-12.572-1.033-18.32-2.965l-12.821 38.32c9.779 3.264 20.25 5.032 31.141 5.032c47.428 0 87.009-33.655 96.126-78.408z"/><path d="M228.87 142.622c-1.297-2.1-3.06-5.46-4.12-7.932c-6.267-14.55-6.567-29.607-1.274-44.061c5.819-15.852 16.935-27.988 31.298-34.167c18.057-7.771 38.028-6.239 55.334 4.03c10.994 6.307 18.788 16.045 24.706 29.813l.549 1.339l1.024 2.66q.247.645.489 1.246zm36.065-62.803c-12.823 5.511-19.433 17.54-18.075 31.644l54.32-23.378c-9.341-10.979-21.499-14.617-36.245-8.266m64.014 64.904l-20.996-14.038l-.03.031l-1.125-.758c-3.24 5.26-8.299 9.52-14.68 12.287c-12.142 5.28-23.394 3.923-31.474-3.164l-.743 1.13c-.008-.013-.01-.023-.024-.023l-13.78 20.617a59 59 0 0 0 10.952 6c15.223 6.323 30.798 6.03 46.142-.643c11.099-4.81 19.807-12.144 25.758-21.44m45.678-118.624v114.62l17.82 7.222l-10.126 23.627l-19.67-8.191c-4.416-1.911-7.42-4.838-9.696-8.14c-2.175-3.366-3.802-7.986-3.802-14.206V26.099zm46.165 85.42c.01-9.76 4.32-18.513 11.14-24.462L413.649 66.67c-12.4 10.96-20.21 26.976-20.224 44.82c-.02 17.85 7.778 33.882 20.165 44.871l18.262-20.406c-6.787-5.972-11.068-14.699-11.06-24.437m32.484 32.533c-3.6-.01-7.067-.605-10.3-1.681l-8.731 25.96a59.9 59.9 0 0 0 19.002 3.106c28.949.028 53.121-20.512 58.722-47.817l-26.837-5.48c-3.052 14.8-16.157 25.922-31.856 25.912m.08-92.389a59.8 59.8 0 0 0-18.985 3.056l8.655 25.984a32.8 32.8 0 0 1 10.304-1.662c15.736.015 28.85 11.203 31.83 26.045L512 99.642c-5.524-27.345-29.673-47.961-58.645-47.979"/></svg></span>
            <span class="tor-pay tor-pay-logo tor-pay--boleto" role="img" aria-label="Boleto" title="Boleto"><svg viewBox="0 0 66 24" width="48" height="24" aria-hidden="true" focusable="false"><g fill="#1d1d1f"><rect x="0" y="3" width="2" height="18"/><rect x="3.5" y="3" width="1" height="18"/><rect x="6" y="3" width="3" height="18"/><rect x="10.5" y="3" width="1" height="18"/><rect x="13" y="3" width="2" height="18"/><rect x="16.5" y="3" width="1" height="18"/></g><text x="22" y="16.5" font-family="Montserrat,Arial,sans-serif" font-size="12.5" font-weight="800" fill="#1d1d1f" textLength="44" lengthAdjust="spacingAndGlyphs">boleto</text></svg></span>
            <span class="tor-pay tor-pay-logo tor-pay--pix" role="img" aria-label="Pix" title="Pix"><svg viewBox="0 0 60 24" width="48" height="24" aria-hidden="true" focusable="false"><g transform="translate(0 1) scale(.92)"><path fill="#32BCAD" d="M5.283 18.36a3.5 3.5 0 0 0 2.493-1.032l3.6-3.6a.684.684 0 0 1 .946 0l3.613 3.613a3.5 3.5 0 0 0 2.493 1.032h.71l-4.56 4.56a3.647 3.647 0 0 1-5.156 0L4.85 18.36ZM18.428 5.627a3.5 3.5 0 0 0-2.493 1.032l-3.613 3.614a.67.67 0 0 1-.946 0l-3.6-3.6A3.5 3.5 0 0 0 5.283 5.64h-.434l4.573-4.572a3.646 3.646 0 0 1 5.156 0l4.559 4.559ZM1.068 9.422L3.79 6.699h1.492a2.48 2.48 0 0 1 1.744.722l3.6 3.6a1.73 1.73 0 0 0 2.443 0l3.614-3.613a2.48 2.48 0 0 1 1.744-.723h1.767l2.737 2.737a3.646 3.646 0 0 1 0 5.156l-2.736 2.736h-1.768a2.48 2.48 0 0 1-1.744-.722l-3.613-3.613a1.77 1.77 0 0 0-2.444 0l-3.6 3.6a2.48 2.48 0 0 1-1.744.722H3.791l-2.723-2.723a3.646 3.646 0 0 1 0-5.156"/></g><text x="27" y="17.5" font-family="Montserrat,Arial,sans-serif" font-size="16" font-weight="800" fill="#32BCAD" textLength="31" lengthAdjust="spacingAndGlyphs">pix</text></svg></span>
            <span class="tor-pay tor-pay-logo tor-pay--bndes" role="img" aria-label="BNDES" title="BNDES"><svg viewBox="0 0 64 24" width="48" height="24" aria-hidden="true" focusable="false"><text x="32" y="17" text-anchor="middle" font-family="Montserrat,Arial,sans-serif" font-size="15" font-weight="900" fill="#0a5ca8" textLength="62" lengthAdjust="spacingAndGlyphs">BNDES</text></svg></span>
          </div>
          <div class="tor-footer-action-stack">
            <button type="button" class="tor-footer-pill" data-work-open><i class="bi bi-person-workspace"></i><?php echo esc_html($t['work']); ?></button>
            <button type="button" class="tor-footer-pill" data-footer-language-open><i class="bi bi-globe2"></i><?php echo esc_html($t['language']); ?></button>
          </div>
        </section>

        <section aria-labelledby="torFooterWhere">
          <h2 class="tor-footer-title" id="torFooterWhere"><?php echo esc_html($t['where']); ?></h2>
          <a class="tor-footer-address" href="https://www.google.com/maps/search/?api=1&query=Rua+Francisco+Pedroso+de+Toledo,+138,+Vila+Livieiro,+Sao+Paulo,+SP" target="_blank" rel="noopener">
            Rua Francisco Pedroso de Toledo, 138/166<br>Vila Liviero - São Paulo/SP<br>CEP: 04185-150
          </a>
          <div class="tor-footer-map" aria-label="Mapa interativo da Torcisão Trefilados">
            <?php /* Mapa sob demanda: o iframe do Google só entra quando o rodapé aparece na tela
                     (ou no clique). Antes ele carregava junto com a página, deixava tudo lento e,
                     montado com o rodapé ainda sem largura final, aparecia cortado numa faixa. */ ?>
            <button type="button" class="tor-footer-map-facade" data-map-src="https://www.google.com/maps?q=Rua%20Francisco%20Pedroso%20de%20Toledo%20138%2C%20Vila%20Livieiro%2C%20S%C3%A3o%20Paulo%20SP%2004185-150&amp;z=16&amp;output=embed" aria-label="Carregar mapa da Torcisão Trefilados">
              <span class="tor-footer-map-pin" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></span>
              <span class="tor-footer-map-cta">Ver no mapa</span>
            </button>
          </div>
          <div class="tor-footer-map-hint"><i class="bi bi-arrows-move"></i> Arraste o mapa e use os controles para ampliar ou reduzir.</div>
        </section>
      </div>
    </div>
  </div>

  <section class="tor-footer-group" aria-labelledby="torGroupTitle">
    <div class="tor-footer-wrap">
      <div class="tor-footer-group-shell">
        <p class="tor-footer-group-label" id="torGroupTitle"><?php echo esc_html($t['group']); ?></p>
        <div class="tor-footer-group-companies">
        <p class="tor-footer-group-note"><?php echo esc_html($t['industrial_note']); ?></p>
        <div class="tor-footer-company-grid">
          <div class="tor-footer-company" aria-label="Torcisão Trefilados">
            <div class="tor-footer-company-brand"><img src="<?php echo torcisao_asset('assets/lgcabecalhoclara220.png'); ?>" alt="Torcisão Trefilados" width="220" height="110"></div>
            <div class="tor-footer-company-copy"><strong><?php echo esc_html($t['current_company']); ?></strong><span>CNPJ 62.147.178/0001-17<br><?php echo esc_html($t['current_site']); ?></span></div>
            <span class="tor-footer-company-arrow" aria-hidden="true">•</span>
          </div>
          <a class="tor-footer-company" href="https://torcisao.ind.br/" target="_blank" rel="noopener nofollow" aria-label="Acessar o site da Torcisão Industrial">
            <div class="tor-footer-company-brand">
              <span class="tor-industrial-logo" aria-hidden="true"><span class="tor-industrial-mark"></span><span class="tor-industrial-word"><strong>TORCISÃO</strong><small>INDUSTRIAL</small></span></span>
            </div>
            <div class="tor-footer-company-copy"><strong><?php echo esc_html($t['industrial']); ?></strong><span>CNPJ 07.733.015/0001-08<br><?php echo esc_html($t['industrial_site']); ?></span></div>
            <span class="tor-footer-company-arrow" aria-hidden="true">↗</span>
          </a>
        </div>
        </div>
      </div>
    </div>
  </section>

  <div class="tor-footer-bottom">
    <div class="tor-footer-wrap tor-footer-bottom-row">
      <div class="tor-footer-ciesp"><span><?php echo esc_html($t['associated']); ?></span><span class="tor-ciesp-logo" aria-label="CIESP">CIESP</span></div>
      <div class="tor-footer-copy"><?php echo esc_html($t['copyright']); ?></div>
      <button type="button" class="tor-accessibility-open" data-a11y-open aria-label="Abrir assistente de acessibilidade" title="Acessibilidade (Alt+A)"><i class="bi bi-universal-access-circle"></i></button>
    </div>
  </div>
</footer>

<div class="tor-work-overlay" id="torWorkOverlay" aria-hidden="true">
  <section class="tor-work-dialog" role="dialog" aria-modal="true" aria-labelledby="torWorkTitle">
    <div class="tor-work-head">
      <button type="button" class="tor-modal-x" data-work-close aria-label="Fechar">×</button>
      <small><?php echo esc_html($t['work_kicker']); ?></small>
      <h2 id="torWorkTitle"><?php echo esc_html($t['work_title']); ?></h2>
      <p><?php echo esc_html($t['work_intro']); ?></p>
    </div>
    <div class="tor-work-body">
      <div class="tor-work-channels">
        <a class="tor-work-channel" href="mailto:rh@torcisao.com.br"><i class="bi bi-envelope-at"></i><span><strong>E-mail</strong>rh@torcisao.com.br</span></a>
        <a class="tor-work-channel" href="https://wa.me/5511940301592" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i><span><strong>WhatsApp</strong>(11) 94030-1592</span></a>
      </div>

      <form class="tor-work-form" id="torWorkForm" enctype="multipart/form-data" data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
        <input type="hidden" name="nonce" value="<?php echo esc_attr(wp_create_nonce('torcisao_resume')); ?>">
        <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0">
        <div class="tor-work-form-grid">
          <div class="tor-work-field"><label for="torResumeName"><?php echo esc_html($t['name']); ?></label><input id="torResumeName" name="name" type="text" required autocomplete="name"></div>
          <div class="tor-work-field"><label for="torResumeEmail"><?php echo esc_html($t['email']); ?></label><input id="torResumeEmail" name="email" type="email" required autocomplete="email"></div>
        </div>
        <div class="tor-work-form-grid">
          <div class="tor-work-field"><label for="torResumePhone"><?php echo esc_html($t['phone']); ?></label><input id="torResumePhone" name="phone" type="tel" autocomplete="tel"></div>
          <div class="tor-work-field"><label for="torResumeMessage"><?php echo esc_html($t['message']); ?></label><textarea id="torResumeMessage" name="message"></textarea></div>
        </div>
        <div class="tor-work-field">
          <label><?php echo esc_html($t['resume']); ?></label>
          <label class="tor-file-drop" for="torResumeFile"><input id="torResumeFile" name="resume" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required><span><i class="bi bi-cloud-arrow-up"></i><strong>Selecionar currículo</strong><small data-resume-name><?php echo esc_html($t['resume_help']); ?></small></span></label>
        </div>
        <label class="tor-work-consent"><input type="checkbox" name="consent" value="1" required><span><?php echo esc_html($t['consent']); ?> <a href="<?php echo esc_url(home_url('/politicadeprivacidade/')); ?>" target="_blank" rel="noopener">Política de Privacidade</a>.</span></label>
        <div class="tor-work-submit-row">
          <button class="tor-work-submit" type="submit" data-work-submit><i class="bi bi-send"></i><?php echo esc_html($t['send']); ?></button>
          <a class="tor-work-whatsapp" href="https://wa.me/5511940301592" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i><?php echo esc_html($t['whatsapp']); ?></a>
        </div>
        <p class="tor-work-status" data-work-status aria-live="polite"></p>
      </form>
    </div>
  </section>
</div>

<div class="tor-a11y-overlay" id="torA11yOverlay" aria-hidden="true">
  <section class="tor-a11y-dialog" role="dialog" aria-modal="true" aria-labelledby="torA11yTitle">
    <button type="button" class="tor-modal-x" data-a11y-close aria-label="Fechar">×</button>
    <div class="tor-a11y-head"><small><?php echo esc_html($t['a11y_kicker']); ?></small><h2 id="torA11yTitle"><?php echo esc_html($t['a11y_title']); ?></h2><p><?php echo esc_html($t['a11y_intro']); ?></p></div>
    <div class="tor-a11y-grid">
      <button type="button" class="tor-a11y-action" data-a11y-font-plus><i class="bi bi-fonts"></i><strong><?php echo esc_html($t['font_up']); ?></strong><small data-a11y-font-label>Padrão</small></button>
      <button type="button" class="tor-a11y-action" data-a11y-font-minus><i class="bi bi-dash-circle"></i><strong><?php echo esc_html($t['font_down']); ?></strong><small>Reduz um nível por clique</small></button>
      <button type="button" class="tor-a11y-action" data-a11y-toggle="contrast" aria-pressed="false"><i class="bi bi-circle-half"></i><strong><?php echo esc_html($t['contrast']); ?></strong><small>Reforça a separação visual</small></button>
      <button type="button" class="tor-a11y-action" data-a11y-toggle="links" aria-pressed="false"><i class="bi bi-link-45deg"></i><strong><?php echo esc_html($t['links']); ?></strong><small>Sublinha links e ações</small></button>
      <button type="button" class="tor-a11y-action" data-a11y-toggle="readable" aria-pressed="false"><i class="bi bi-type"></i><strong><?php echo esc_html($t['readable']); ?></strong><small>Troca para uma fonte simples</small></button>
      <button type="button" class="tor-a11y-action" data-a11y-toggle="motion" aria-pressed="false"><i class="bi bi-pause-circle"></i><strong><?php echo esc_html($t['motion']); ?></strong><small>Desativa animações e transições</small></button>
    </div>
    <button type="button" class="tor-a11y-reset" data-a11y-reset><?php echo esc_html($t['reset']); ?></button>
  </section>
</div>

<?php wp_footer(); ?>
</body>
</html>
