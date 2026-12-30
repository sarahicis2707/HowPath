<?php
/**
 * Página de inicio de Howpath.
 * Se muestra con el shortcode [howpath_home]. El encabezado y el pie de página son los de Astra.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hp_contacto  = home_url( '/contact/' );
$hp_servicios = home_url( '/services/' );
?>
<div class="hp-home hp-home--bleed">

	<!-- PORTADA -->
	<section class="hp-hero hp-grid-bg">
		<div class="hp-hero__vignette" aria-hidden="true"></div>
		<div class="hp-wrap hp-hero__layout">

			<div class="hp-hero__copy">
				<p class="hp-pill hp-pill--dark">
					<span class="hp-pill__dot" aria-hidden="true"></span>
					We find the how. We build the path.
				</p>

				<h1 class="hp-hero__title">
					Tu aliado para <span class="hp-gradient-text">evolucionar en MarTech</span>
				</h1>

				<p class="hp-hero__lead">
					Conocemos tu negocio a fondo y te ayudamos a conocer realmente a tus clientes. Unimos estrategia, tecnología, datos y creatividad para crear mejores experiencias.
				</p>

				<div class="hp-actions">
					<a class="hp-btn hp-btn--primary" href="<?php echo esc_url( $hp_contacto ); ?>">
						Conversemos <?php echo howpath_icon( 'arrow-right' ); ?>
					</a>
					<a class="hp-btn hp-btn--ghost" href="<?php echo esc_url( $hp_servicios ); ?>">Ver servicios</a>
				</div>
			</div>

			<div class="hp-hero__visual hp-hero__visual--arrow" aria-hidden="true">
				<svg class="hp-chart__svg" viewBox="0 0 520 220" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
					<defs>
					<linearGradient id="hpOrangeArea" x1="0" y1="0" x2="0" y2="1">
					<stop offset="0%" stop-color="#FF5B2E" stop-opacity="0.30"></stop>
					<stop offset="60%" stop-color="#FF5B2E" stop-opacity="0.07"></stop>
					<stop offset="100%" stop-color="#FF5B2E" stop-opacity="0"></stop>
					</linearGradient>
					</defs>
					<line x1="20" y1="90" x2="500" y2="90" stroke="#2a3d5c" stroke-width="1.5" stroke-dasharray="4 6"></line>
					<path class="hp-chart__area" d="M 25 185 L 85 155 L 135 175 L 185 125 L 235 145 L 280 100 L 320 115 L 475 35 L 475 210 L 25 210 Z" fill="url(#hpOrangeArea)"></path>
					<path class="hp-chart__line" pathLength="1" d="M 25 185 L 85 155 L 135 175 L 185 125 L 235 145 L 280 100 L 320 115 L 475 35" stroke="#FF5B2E" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"></path>
					<circle class="hp-chart__dot hp-chart__dot--1" cx="85" cy="155" r="3.5" fill="#0A0E1A" stroke="#FF5B2E" stroke-width="2"></circle>
					<circle class="hp-chart__dot hp-chart__dot--2" cx="185" cy="125" r="3.5" fill="#0A0E1A" stroke="#FF5B2E" stroke-width="2"></circle>
					<circle class="hp-chart__dot hp-chart__dot--3" cx="280" cy="100" r="3.5" fill="#0A0E1A" stroke="#FF5B2E" stroke-width="2"></circle>
					<g class="hp-chart__peak">
					<path d="M 463.3 29.8 L 483.9 30.4 L 472.5 47.6" fill="none" stroke="#FF5B2E" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"></path>
					<circle class="hp-chart__pulse" cx="475" cy="35" r="9" fill="#FF5B2E" opacity="0.35"></circle>
					<circle cx="475" cy="35" r="3.5" fill="#F5EFDF"></circle>
					</g>
				</svg>
			</div>

		</div>
	</section>

	<!-- QUÉ HACEMOS -->
	<section class="hp-section hp-section--ink hp-what">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Qué hacemos</p>
				<h2 class="hp-head__title">De la estrategia a la puesta en marcha</h2>
				<p class="hp-head__text">Te acompañamos en todo el camino: definimos la estrategia, organizamos el plan, implementamos la tecnología y medimos lo que funciona. Partimos de lo que ya tienes y de lo que tu negocio necesita.</p>
			</header>
		</div>
	</section>

	<!-- CÓMO TRABAJAMOS -->
	<section class="hp-section hp-section--card" id="como-trabajamos">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Cómo trabajamos</p>
				<h2 class="hp-head__title">Primero entendemos. Después construimos.</h2>
			</header>

			<ol class="hp-process hp-cycle">
				<li class="hp-process__item">
					<span class="hp-process__num">1</span>
					<h3>Conocemos</h3>
					<p>Tu negocio, tu equipo, tu tecnología y a tus clientes.</p>
				</li>

				<li class="hp-process__item">
					<span class="hp-process__num">2</span>
					<h3>Definimos</h3>
					<p>La estrategia, las prioridades y el plan.</p>
				</li>

				<li class="hp-process__item">
					<span class="hp-process__num">3</span>
					<h3>Construimos</h3>
					<p>Conectamos plataformas, datos, contenido e IA, y los ponemos en marcha.</p>
				</li>

				<li class="hp-process__item">
					<span class="hp-process__num">4</span>
					<h3>Evolucionamos</h3>
					<p>Medimos, aprendemos y mejoramos contigo.</p>
				</li>
			</ol>

			<div class="hp-cycle__return" aria-hidden="true">
				<svg viewBox="0 0 1000 60" preserveAspectRatio="none" focusable="false">
					<path d="M 880 4 V 30 Q 880 48 862 48 H 138 Q 120 48 120 30 V 10"></path>
					<path class="hp-cycle__head" d="M 112 18 L 120 6 L 128 18"></path>
				</svg>
				<span>Lo que medimos regresa a la estrategia</span>
			</div>
		</div>
	</section>

	<!-- SERVICIOS -->
	<section class="hp-section hp-section--ink" id="servicios">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Servicios</p>
				<h2 class="hp-head__title">Cinco capacidades. Un solo sistema.</h2>
				<p class="hp-head__text">Puedes empezar por una. Juntas se potencian: lo que aprendemos en cada una mejora a las demás.</p>
			</header>

			<div class="hp-services hp-services--five">
				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#strategy' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">1</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'route' ); ?></span>
					</div>
					<h3 class="hp-card__title">Strategy</h3>
					<p class="hp-card__text">Una dirección clara para tu negocio, tu equipo y tu tecnología.</p>
					<span class="hp-card__more">Conocer más <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#stack' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">2</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'layers' ); ?></span>
					</div>
					<h3 class="hp-card__title">Stack</h3>
					<p class="hp-card__text">La tecnología y los datos conectados para aprovechar toda su capacidad.</p>
					<span class="hp-card__more">Conocer más <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#growth' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">3</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'chart-line' ); ?></span>
					</div>
					<h3 class="hp-card__title">Growth</h3>
					<p class="hp-card__text">Campañas y relaciones que acompañan a tus clientes en cada etapa.</p>
					<span class="hp-card__more">Conocer más <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#intelligence' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">4</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'pie' ); ?></span>
					</div>
					<h3 class="hp-card__title">Intelligence</h3>
					<p class="hp-card__text">Datos que te ayudan a conocer a tus clientes y a decidir mejor.</p>
					<span class="hp-card__more">Conocer más <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#studio' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">5</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'sparkles' ); ?></span>
					</div>
					<h3 class="hp-card__title">Studio</h3>
					<p class="hp-card__text">Identidad, contenido y diseño para cada punto de contacto digital.</p>
					<span class="hp-card__more">Conocer más <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>
			</div>
		</div>
	</section>

	<!-- LLAMADO FINAL -->
	<section class="hp-cta" id="contacto">
		<div class="hp-cta__glow hp-cta__glow--orange" aria-hidden="true"></div>
		<div class="hp-cta__glow hp-cta__glow--slate" aria-hidden="true"></div>
		<div class="hp-wrap hp-cta__inner">
			<p class="hp-pill">Siguiente paso</p>
			<h2 class="hp-cta__title">¿En qué punto está <span class="hp-gradient-text">tu empresa?</span></h2>
			<p class="hp-cta__text">Cuéntanos qué quieres lograr y encontremos juntos el camino.</p>
			<div class="hp-actions hp-actions--center">
				<a class="hp-btn hp-btn--primary hp-btn--lg" href="<?php echo esc_url( $hp_contacto ); ?>">
					Conversemos <?php echo howpath_icon( 'arrow-right' ); ?>
				</a>
			</div>
		</div>
	</section>

</div>
