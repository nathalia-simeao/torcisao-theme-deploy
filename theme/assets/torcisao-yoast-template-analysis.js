/**
 * Torcisão · Yoast analisa o texto real das páginas montadas pelo tema.
 *
 * Busca a página publicada, pega o <main> (ou o corpo sem cabeçalho e rodapé),
 * tira o que não é texto editorial (menus, botões, selos, formulários, chat do Theo,
 * cards de outros artigos) e entrega ao Yoast pelo filtro "yoast.analysis.data".
 * As perguntas do FAQ (<summary>) entram como subtítulos, que é o papel delas na página.
 */
( function () {
	var cfg = window.torcisaoYoastTemplate || {};
	if ( !cfg.url || !window.wp || !wp.hooks || !wp.data ) return;

	var LOCK = 'torcisao-yoast-template';
	var renderedHtml = null;
	var lockSave = function ( on ) {
		var editor = wp.data.dispatch( 'core/editor' );
		if ( !editor ) return;
		if ( on && editor.lockPostSaving ) editor.lockPostSaving( LOCK );
		if ( !on && editor.unlockPostSaving ) editor.unlockPostSaving( LOCK );
	};

	var NOT_CONTENT = [
		'script', 'style', 'noscript', 'svg', 'template', 'iframe', 'form', 'button', 'nav',
		'[hidden]', '[aria-hidden="true"]', '#wpadminbar',
		'[class*="kicker"]', '[class*="eyebrow"]', '.hf-btn', '.tc-btn', '.th-btn',
		'.ta-crumbs', '.ta-hero-actions', '.ta-trust', '.ta-product-link', '.ta-theo', '.ta-form-card',
		'.ts-related', '.tor-blog-card', '.tor-blog-sidebar', '.hf-cta-side', '.tpe-stage-toolbar', '.tpe-caption', '.tpe-options-head'
	].join( ',' );

	var extract = function ( html ) {
		var doc = new DOMParser().parseFromString( html, 'text/html' );
		var root = doc.querySelector( 'main' );
		if ( !root ) {
			root = doc.body;
			root.querySelectorAll( '#wpadminbar, header, footer, #rodape' ).forEach( function ( el ) { el.remove(); } );
		}
		root.querySelectorAll( NOT_CONTENT ).forEach( function ( el ) { el.remove(); } );
		root.querySelectorAll( 'summary' ).forEach( function ( el ) {
			var h = doc.createElement( 'h3' );
			h.innerHTML = el.innerHTML;
			el.replaceWith( h );
		} );
		root.querySelectorAll( 'img[data-src]' ).forEach( function ( img ) {
			if ( !img.getAttribute( 'src' ) || img.getAttribute( 'src' ).indexOf( 'data:' ) === 0 ) img.setAttribute( 'src', img.getAttribute( 'data-src' ) );
		} );
		return root.innerHTML.replace( /\n\s*\n+/g, '\n' );
	};

	wp.hooks.addFilter( 'yoast.analysis.data', 'torcisao/template-analysis', function ( data ) {
		if ( renderedHtml ) {
			data.text = renderedHtml;
			data.wpBlocks = [];
		}
		return data;
	} );

	var rerun = function () {
		var yoast = wp.data.dispatch( 'yoast-seo/editor' );
		if ( yoast && yoast.runAnalysis ) yoast.runAnalysis();
	};

	lockSave( true );
	fetch( cfg.url, { credentials: 'same-origin', cache: 'no-store' } )
		.then( function ( r ) { return r.ok ? r.text() : Promise.reject( r.status ); } )
		.then( function ( html ) {
			renderedHtml = extract( html );
			rerun();
			/* dá tempo ao Yoast de terminar a análise antes de liberar o salvar */
			setTimeout( rerun, 1500 );
			setTimeout( function () { lockSave( false ); }, 3500 );
		} )
		.catch( function ( err ) {
			if ( window.console ) console.warn( '[Torcisão] Não consegui ler a página publicada para o Yoast:', err );
			lockSave( false );
		} );
} )();
