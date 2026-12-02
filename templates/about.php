<?php
/**
 * Página "Acerca de" de HowPath.
 * Se muestra con el shortcode [howpath_about]. Usa los mismos estilos base que el inicio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hp_contacto  = home_url( '/contact/' );
$hp_servicios = home_url( '/services/' );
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
					Conectamos marketing, ventas y tecnología en <span class="hp-gradient-text">un solo sistema de crecimiento.</span>
				</h1>

				<p class="hp-hero__lead">
					HowPath Growth Systems diseña, implementa y opera sistemas de crecimiento digital para empresas medianas y grandes en México: estrategia, CRM y automatización, campañas, medición y creatividad.
				</p>

				<div class="hp-actions">
					<a class="hp-btn hp-btn--primary" href="<?php echo esc_url( $hp_contacto ); ?>">
						Contáctanos <?php echo howpath_icon( 'arrow-right' ); ?>
					</a>
					<a class="hp-btn hp-btn--ghost" href="<?php echo esc_url( $hp_servicios ); ?>">Ver servicios</a>
				</div>
			</div>

			<div class="hp-hero__visual" aria-hidden="true">
				<div class="hp-hero__glow"></div>
				<div class="hp-panel hp-route">
					<div class="hp-panel__bar">
						<span class="hp-panel__dots"><i></i><i></i><i></i></span>
						<span class="hp-panel__name">howpath · cómo trabajamos</span>
					</div>

					<div class="hp-route__stop">
						<span class="hp-route__label">1 · Diagnóstico</span>
						<span class="hp-route__text">Analizamos canales, herramientas, procesos e indicadores.</span>
					</div>

					<div class="hp-route__path"><span class="hp-route__line"></span></div>

					<div class="hp-route__stop">
						<span class="hp-route__label">2 · Implementación</span>
						<span class="hp-route__text">Conectamos CRM, automatización, campañas y medición.</span>
					</div>

					<div class="hp-route__path"><span class="hp-route__line"></span></div>

					<div class="hp-route__stop hp-route__stop--end">
						<span class="hp-route__label">3 · Medición</span>
						<span class="hp-route__text">Reportamos resultados con indicadores de negocio.</span>
					</div>
				</div>
			</div>

		</div>
	</section>

	<!-- EL NOMBRE -->
	<section class="hp-section hp-section--ink" id="nombre">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Nuestro nombre</p>
				<h2 class="hp-head__title">Qué significa HowPath</h2>
			</header>

			<div class="hp-name hp-name--compact">
				<article class="hp-name__card">
					<span class="hp-name__word">HOW</span>
					<h3 class="hp-name__title">Estrategia y método</h3>
					<p>Definimos qué debe hacer tu empresa, por qué y en qué orden.</p>
				</article>

				<article class="hp-name__card hp-name__card--accent">
					<span class="hp-name__word">PATH</span>
					<h3 class="hp-name__title">Implementación y ejecución</h3>
					<p>Construimos el sistema y lo operamos hasta que genera resultados.</p>
				</article>
			</div>

			<p class="hp-name__claim">Cada recomendación se basa en datos y termina en un <strong>plan de implementación.</strong></p>
		</div>
	</section>

	<!-- EL PROBLEMA QUE RESOLVEMOS -->
	<section class="hp-section hp-section--card" id="problema">
		<div class="hp-wrap hp-why">
			<div class="hp-why__copy">
				<header class="hp-head">
					<p class="hp-pill">El problema que resolvemos</p>
					<h2 class="hp-head__title">Muchas empresas invierten en marketing sin un sistema que conecte esa inversión con sus ventas.</h2>
					<p class="hp-head__text">Campañas, herramientas y reportes funcionan por separado. Marketing genera prospectos, ventas no siempre los atiende a tiempo y dirección no ve con claridad qué inversión produce ingresos.</p>
				</header>

				<ul class="hp-why__list">
					<li><?php echo howpath_icon( 'arrow-right' ); ?> Inversión en marketing sin claridad sobre su retorno.</li>
					<li><?php echo howpath_icon( 'arrow-right' ); ?> Prospectos que se pierden por falta de seguimiento.</li>
					<li><?php echo howpath_icon( 'arrow-right' ); ?> Herramientas que no se comunican entre sí.</li>
					<li><?php echo howpath_icon( 'arrow-right' ); ?> Reportes que no explican el impacto en las ventas.</li>
				</ul>
			</div>

			<div class="hp-matrix hp-fit">
				<div class="hp-matrix__bar">
					<span><i class="hp-matrix__dot" aria-hidden="true"></i> Nuestro enfoque</span>
				</div>
				<ul class="hp-fit__list">
					<li><?php echo howpath_icon( 'check-circle' ); ?> Diagnóstico de tu operación antes de proponer acciones.</li>
					<li><?php echo howpath_icon( 'check-circle' ); ?> Implementación de la tecnología necesaria: CRM, automatización y medición.</li>
					<li><?php echo howpath_icon( 'check-circle' ); ?> Campañas y creatividad alineadas con tu proceso comercial.</li>
					<li><?php echo howpath_icon( 'check-circle' ); ?> Reportes ejecutivos con indicadores de negocio, no solo de alcance.</li>
				</ul>
			</div>
		</div>
	</section>

	<!-- PRINCIPIOS -->
	<section class="hp-section hp-section--ink" id="principios">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Cómo trabajamos</p>
				<h2 class="hp-head__title">Principios de trabajo</h2>
			</header>

			<ol class="hp-process hp-principles">
				<li class="hp-process__item">
					<span class="hp-process__num">1</span>
					<h3>Diagnóstico primero</h3>
					<p>Analizamos canales, herramientas, procesos e indicadores antes de recomendar cualquier acción.</p>
				</li>
				<li class="hp-process__item">
					<span class="hp-process__num">2</span>
					<h3>Infraestructura antes de escalar</h3>
					<p>Conectamos CRM, seguimiento y medición antes de aumentar la inversión publicitaria.</p>
				</li>
				<li class="hp-process__item">
					<span class="hp-process__num">3</span>
					<h3>Decisiones con datos</h3>
					<p>Evaluamos cada acción por su impacto en prospectos calificados, ventas y rentabilidad.</p>
				</li>
			</ol>
		</div>
	</section>

	<!-- QUÉ RECIBES -->
	<section class="hp-section hp-section--card" id="entregables">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Entregables</p>
				<h2 class="hp-head__title">Qué recibes al trabajar con nosotros</h2>
				<p class="hp-head__text">Según el alcance de cada proyecto.</p>
			</header>

			<div class="hp-traits">
				<article class="hp-trait">
					<span class="hp-trait__icon"><?php echo howpath_icon( 'route' ); ?></span>
					<h3>Diagnóstico y plan</h3>
					<p>Análisis de tu situación actual y un plan de crecimiento con prioridades.</p>
				</article>
				<article class="hp-trait">
					<span class="hp-trait__icon"><?php echo howpath_icon( 'layers' ); ?></span>
					<h3>Implementación técnica</h3>
					<p>CRM, automatizaciones, integraciones y tracking configurados.</p>
				</article>
				<article class="hp-trait">
					<span class="hp-trait__icon"><?php echo howpath_icon( 'chart-line' ); ?></span>
					<h3>Campañas y creatividad</h3>
					<p>Gestión de pauta y producción de anuncios, copies y landing pages.</p>
				</article>
				<article class="hp-trait">
					<span class="hp-trait__icon"><?php echo howpath_icon( 'pie' ); ?></span>
					<h3>Tableros para dirección</h3>
					<p>Indicadores comerciales e informes ejecutivos para tomar decisiones.</p>
				</article>
				<article class="hp-trait">
					<span class="hp-trait__icon"><?php echo howpath_icon( 'refresh' ); ?></span>
					<h3>Optimización continua</h3>
					<p>Seguimiento de resultados y ajustes a campañas, procesos y tecnología.</p>
				</article>
			</div>
		</div>
	</section>

	<!-- PARA QUIÉN -->
	<section class="hp-section hp-section--ink" id="para-quien">
		<div class="hp-wrap hp-values">
			<div class="hp-values__copy">
				<header class="hp-head">
					<p class="hp-pill">Para quién trabajamos</p>
					<h2 class="hp-head__title">Empresas medianas y grandes que necesitan ordenar y escalar su crecimiento digital</h2>
					<p class="hp-head__text">Trabajamos con los equipos directivos que toman las decisiones de crecimiento.</p>
				</header>

				<div class="hp-roles">
					<span>CEO y dirección general</span>
					<span>Dirección comercial</span>
					<span>Dirección de marketing</span>
					<span>Dirección de tecnología</span>
					<span>Transformación digital</span>
				</div>

				<a class="hp-link hp-about__services-link" href="<?php echo esc_url( $hp_servicios ); ?>">Conoce nuestras cinco áreas de servicio <?php echo howpath_icon( 'arrow-right' ); ?></a>
			</div>

			<div class="hp-matrix hp-fit">
				<div class="hp-matrix__bar">
					<span><i class="hp-matrix__dot" aria-hidden="true"></i> HowPath es para ti si…</span>
				</div>
				<ul class="hp-fit__list">
					<li><?php echo howpath_icon( 'check-circle' ); ?> Inviertes en marketing, pero no sabes con claridad qué canal genera ventas.</li>
					<li><?php echo howpath_icon( 'check-circle' ); ?> Generas prospectos que tu equipo comercial no alcanza a atender o dar seguimiento.</li>
					<li><?php echo howpath_icon( 'check-circle' ); ?> Tus herramientas de marketing, ventas y datos no están conectadas.</li>
					<li><?php echo howpath_icon( 'check-circle' ); ?> Tu empresa creció, pero tu infraestructura digital no lo hizo al mismo ritmo.</li>
					<li><?php echo howpath_icon( 'check-circle' ); ?> Necesitas información confiable para tomar decisiones comerciales.</li>
				</ul>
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
				Hablemos de tu<br>
				<span class="hp-gradient-text">operación digital</span>
			</h2>
			<p class="hp-cta__text">Revisamos tu situación actual y te decimos por dónde empezar.</p>
			<div class="hp-actions hp-actions--center">
				<a class="hp-btn hp-btn--primary hp-btn--lg" href="<?php echo esc_url( $hp_contacto ); ?>">
					Contáctanos <?php echo howpath_icon( 'arrow-right' ); ?>
				</a>
				<a class="hp-btn hp-btn--ghost hp-btn--lg" href="<?php echo esc_url( $hp_servicios ); ?>">Ver servicios</a>
			</div>
		</div>
	</section>

</div>
