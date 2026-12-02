<?php
/**
 * Página "Acerca de" de HowPath.
 * Se muestra con el shortcode [howpath_about]. Usa los mismos estilos base que el inicio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hp_contacto = home_url( '/contact/' );
?>
<div class="hp-home hp-home--bleed hp-about">

	<!-- PORTADA -->
	<section class="hp-hero hp-grid-bg">
		<div class="hp-hero__vignette" aria-hidden="true"></div>
		<div class="hp-wrap hp-hero__layout">

			<div class="hp-hero__copy">
				<p class="hp-pill hp-pill--dark">
					<span class="hp-pill__dot" aria-hidden="true"></span>
					Acerca de HowPath
				</p>

				<h1 class="hp-hero__title">
					Ordenamos tu operación digital para que <span class="hp-gradient-text">cada peso cuente.</span>
				</h1>

				<p class="hp-hero__lead">
					Acompañamos a equipos directivos en México diseñando, integrando y operando el sistema que une marketing, CRM y ventas.
				</p>

				<div class="hp-actions">
					<a class="hp-btn hp-btn--primary" href="<?php echo esc_url( $hp_contacto ); ?>">
						Contáctanos <?php echo howpath_icon( 'arrow-right' ); ?>
					</a>
					<a class="hp-btn hp-btn--ghost" href="#para-quien">¿Es para tu empresa?</a>
				</div>
			</div>

			<div class="hp-hero__visual">
				<div class="hp-hero__glow" aria-hidden="true"></div>
				<div class="hp-panel hp-sys">
					<div class="hp-sys__art" aria-hidden="true">
						<svg class="hp-sys__svg" viewBox="0 0 560 300" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
							<defs>
								<pattern id="hpSysGrid" width="28" height="28" patternUnits="userSpaceOnUse">
									<path d="M 28 0 L 0 0 0 28" fill="none" stroke="rgba(27, 46, 79, 0.55)" stroke-width="1"></path>
								</pattern>
								<radialGradient id="hpSysHalo" cx="50%" cy="50%" r="50%">
									<stop offset="0%" stop-color="#FF5B2E" stop-opacity="0.35"></stop>
									<stop offset="100%" stop-color="#FF5B2E" stop-opacity="0"></stop>
								</radialGradient>
							</defs>
							<rect width="560" height="300" fill="url(#hpSysGrid)"></rect>
							<circle cx="280" cy="150" r="120" fill="url(#hpSysHalo)"></circle>

							<!-- Conexiones -->
							<g class="hp-sys__links">
								<path d="M 96 70 C 180 70 200 150 252 150"></path>
								<path d="M 96 150 L 252 150"></path>
								<path d="M 96 230 C 180 230 200 150 252 150"></path>
								<path d="M 308 150 C 360 150 380 70 464 70"></path>
								<path d="M 308 150 L 464 150"></path>
								<path d="M 308 150 C 360 150 380 230 464 230"></path>
							</g>
							<g class="hp-sys__flow">
								<path d="M 96 70 C 180 70 200 150 252 150"></path>
								<path d="M 96 230 C 180 230 200 150 252 150"></path>
								<path d="M 308 150 C 360 150 380 70 464 70"></path>
								<path d="M 308 150 L 464 150"></path>
							</g>

							<!-- Nodos de entrada -->
							<g class="hp-sys__node"><rect x="20" y="52" width="76" height="36" rx="9"></rect><text x="58" y="75">Pauta</text></g>
							<g class="hp-sys__node"><rect x="20" y="132" width="76" height="36" rx="9"></rect><text x="58" y="155">Sitio web</text></g>
							<g class="hp-sys__node"><rect x="20" y="212" width="76" height="36" rx="9"></rect><text x="58" y="235">Contenido</text></g>

							<!-- Núcleo -->
							<g class="hp-sys__core">
								<rect x="244" y="114" width="72" height="72" rx="18"></rect>
								<path d="M 266 132 V 168 M 294 132 V 168" class="hp-sys__h"></path>
								<path d="M 266 152 C 274 146 286 146 294 152" class="hp-sys__h-curve"></path>
							</g>

							<!-- Nodos de salida -->
							<g class="hp-sys__node"><rect x="464" y="52" width="76" height="36" rx="9"></rect><text x="502" y="75">CRM</text></g>
							<g class="hp-sys__node hp-sys__node--accent"><rect x="464" y="132" width="76" height="36" rx="9"></rect><text x="502" y="155">Ventas</text></g>
							<g class="hp-sys__node"><rect x="464" y="212" width="76" height="36" rx="9"></rect><text x="502" y="235">Analítica</text></g>
						</svg>
					</div>

					<ol class="hp-sys__steps">
						<li><span>Paso 01</span>Diagnóstico</li>
						<li><span>Paso 02</span>Integración</li>
						<li><span>Paso 03</span>Medición</li>
					</ol>
				</div>
			</div>

		</div>
	</section>

	<!-- EL PROBLEMA QUE RESOLVEMOS -->
	<section class="hp-section hp-section--card" id="problema">
		<div class="hp-wrap hp-problem">

			<figure class="hp-problem__figure">
				<div class="hp-problem__art" aria-hidden="true">
					<svg class="hp-iso" viewBox="185 -25 290 270" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
						<defs>
							<linearGradient id="hpIsoStroke" x1="0" y1="0" x2="1" y2="1">
								<stop offset="0%" stop-color="#FF8863"></stop>
								<stop offset="100%" stop-color="#FF5B2E"></stop>
							</linearGradient>
						</defs>
						<g class="hp-iso__box"><path class="hp-iso__side" d="M334.3 122.2L357.2 135.4L357.2 47.4L334.3 34.2Z"/><path class="hp-iso__side hp-iso__side--r" d="M380.0 122.2L357.2 135.4L357.2 47.4L380.0 34.2Z"/><path class="hp-iso__top" d="M357.2 21.0L380.0 34.2L357.2 47.4L334.3 34.2Z"/></g>
						<g class="hp-iso__box"><path class="hp-iso__side" d="M261.9 208.0L284.8 221.2L284.8 194.8L261.9 181.6Z"/><path class="hp-iso__side hp-iso__side--r" d="M456.2 122.2L284.8 221.2L284.8 194.8L456.2 95.8Z"/><path class="hp-iso__top" d="M433.4 82.6L456.2 95.8L284.8 194.8L261.9 181.6Z"/></g>
						<g class="hp-iso__box"><path class="hp-iso__side" d="M277.1 133.2L429.6 221.2L429.6 194.8L277.1 106.8Z"/><path class="hp-iso__side hp-iso__side--r" d="M452.4 208.0L429.6 221.2L429.6 194.8L452.4 181.6Z"/><path class="hp-iso__top" d="M300.0 93.6L452.4 181.6L429.6 194.8L277.1 106.8Z"/></g>
						<g class="hp-iso__box"><path class="hp-iso__side" d="M200.9 128.8L296.2 183.8L296.2 157.4L200.9 102.4Z"/><path class="hp-iso__side hp-iso__side--r" d="M319.1 170.6L296.2 183.8L296.2 157.4L319.1 144.2Z"/><path class="hp-iso__top" d="M223.8 89.2L319.1 144.2L296.2 157.4L200.9 102.4Z"/></g>
						<g class="hp-iso__box"><path class="hp-iso__side" d="M242.8 87.0L265.7 100.2L265.7 73.8L242.8 60.6Z"/><path class="hp-iso__side hp-iso__side--r" d="M380.0 34.2L265.7 100.2L265.7 73.8L380.0 7.8Z"/><path class="hp-iso__top" d="M357.2 -5.4L380.0 7.8L265.7 73.8L242.8 60.6Z"/></g>
						<g class="hp-iso__box"><path class="hp-iso__side" d="M334.3 210.2L357.2 223.4L357.2 91.4L334.3 78.2Z"/><path class="hp-iso__side hp-iso__side--r" d="M380.0 210.2L357.2 223.4L357.2 91.4L380.0 78.2Z"/><path class="hp-iso__top" d="M357.2 65.0L380.0 78.2L357.2 91.4L334.3 78.2Z"/></g>
						<g class="hp-iso__box"><path class="hp-iso__side" d="M334.3 78.2L410.5 122.2L410.5 95.8L334.3 51.8Z"/><path class="hp-iso__side hp-iso__side--r" d="M433.4 109.0L410.5 122.2L410.5 95.8L433.4 82.6Z"/><path class="hp-iso__top" d="M357.2 38.6L433.4 82.6L410.5 95.8L334.3 51.8Z"/></g>
					</svg>
				</div>
				<figcaption class="hp-problem__caption">
					<span class="hp-problem__label">HOW + PATH</span>
					Estrategia basada en datos (HOW) ejecutada sobre infraestructura real hasta generar ventas (PATH).
				</figcaption>
			</figure>

			<div class="hp-problem__copy">
				<header class="hp-head">
					<p class="hp-pill">El problema que resolvemos</p>
					<h2 class="hp-head__title">Cuando marketing y ventas operan por separado, el crecimiento se frena.</h2>
				</header>

				<div class="hp-problem__grid">
					<article class="hp-mini-card">
						<h3>Sin silos</h3>
						<p>Conectamos pauta, CRM y seguimiento comercial en un solo flujo.</p>
					</article>
					<article class="hp-mini-card">
						<h3>Sin reportes ciegos</h3>
						<p>Medimos prospectos calificados y retorno, no métricas de vanidad.</p>
					</article>
					<article class="hp-mini-card">
						<h3>Infraestructura primero</h3>
						<p>Ordenamos la casa antes de acelerar la inversión publicitaria.</p>
					</article>
					<article class="hp-mini-card">
						<h3>Acompañamiento continuo</h3>
						<p>Operamos y optimizamos el sistema de forma continua contigo.</p>
					</article>
				</div>
			</div>

		</div>
	</section>

	<!-- PARA QUIÉN -->
	<section class="hp-section hp-section--ink" id="para-quien">
		<div class="hp-wrap">
			<header class="hp-head">
				<p class="hp-pill">Para quién trabajamos</p>
				<h2 class="hp-head__title">Diseñado para los equipos que deciden el crecimiento</h2>
			</header>

			<div class="hp-aud">
				<input class="hp-aud__radio" type="radio" name="hp-aud" id="hp-aud-1" checked>
				<input class="hp-aud__radio" type="radio" name="hp-aud" id="hp-aud-2">
				<input class="hp-aud__radio" type="radio" name="hp-aud" id="hp-aud-3">

				<div class="hp-aud__tabs">
					<label class="hp-aud__tab hp-aud__tab--1" for="hp-aud-1">CEO y Dirección General <?php echo howpath_icon( 'arrow-right' ); ?></label>
					<label class="hp-aud__tab hp-aud__tab--2" for="hp-aud-2">Dirección Comercial <?php echo howpath_icon( 'arrow-right' ); ?></label>
					<label class="hp-aud__tab hp-aud__tab--3" for="hp-aud-3">Dirección de Marketing y TI <?php echo howpath_icon( 'arrow-right' ); ?></label>
				</div>

				<div class="hp-aud__cards">
					<article class="hp-aud__card hp-aud__card--1">
						<p class="hp-aud__kicker">Visibilidad de negocio</p>
						<h3>Claridad sobre retorno e ingresos reales</h3>
						<p>Si inviertes en canales digitales pero nadie puede explicarte qué porcentaje se convierte en ventas cerradas, construimos los tableros y la trazabilidad que tu dirección necesita.</p>
					</article>
					<article class="hp-aud__card hp-aud__card--2">
						<p class="hp-aud__kicker">Velocidad comercial</p>
						<h3>Prospectos calificados y seguimiento puntual</h3>
						<p>Eliminamos las fugas entre marketing y ventas automatizando la asignación, calificación y recordatorios en tu CRM para que tu equipo cierre más.</p>
					</article>
					<article class="hp-aud__card hp-aud__card--3">
						<p class="hp-aud__kicker">Arquitectura integrada</p>
						<h3>Herramientas conectadas sin fricción</h3>
						<p>Integramos pauta, sitio web, CRM y analítica en un ecosistema limpio y escalable que crece al ritmo real de tu empresa.</p>
					</article>
				</div>
			</div>
		</div>
	</section>

	<!-- LLAMADO FINAL -->
	<section class="hp-cta" id="contacto">
		<div class="hp-cta__glow hp-cta__glow--orange" aria-hidden="true"></div>
		<div class="hp-cta__glow hp-cta__glow--slate" aria-hidden="true"></div>
		<div class="hp-wrap hp-cta__inner">
			<p class="hp-pill">Siguiente paso</p>
			<h2 class="hp-cta__title">
				Hablemos de tu <span class="hp-gradient-text">operación digital</span>
			</h2>
			<p class="hp-cta__text">Revisamos tu situación actual y te decimos exactamente por dónde empezar.</p>
			<div class="hp-actions hp-actions--center">
				<a class="hp-btn hp-btn--primary hp-btn--lg" href="<?php echo esc_url( $hp_contacto ); ?>">
					Contáctanos <?php echo howpath_icon( 'arrow-right' ); ?>
				</a>
			</div>
		</div>
	</section>

</div>
