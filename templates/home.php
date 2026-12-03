<?php
/**
 * Página de inicio de HowPath.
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
					Sistemas de crecimiento B2B
				</p>

				<h1 class="hp-hero__title">
					Impulsa tu <span class="hp-gradient-text">crecimiento digital</span>
				</h1>

				<p class="hp-hero__lead">
					Diseñamos y ejecutamos sistemas que conectan estrategia, tecnología, marketing y datos para convertir los retos de tu empresa en resultados medibles.
				</p>

				<div class="hp-actions">
					<a class="hp-btn hp-btn--primary" href="<?php echo esc_url( $hp_contacto ); ?>">
						Contáctanos <?php echo howpath_icon( 'arrow-right' ); ?>
					</a>
					<a class="hp-btn hp-btn--ghost" href="#servicios">Explorar servicios</a>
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

	<!-- SERVICIOS -->
	<section class="hp-section hp-section--ink" id="servicios">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Nuestros servicios</p>
				<h2 class="hp-head__title">Un sistema conectado para escalar</h2>
				<p class="hp-head__text">Conectamos marketing, ventas y tecnología a través de cinco áreas que trabajan como un solo sistema de crecimiento.</p>
			</header>

			<div class="hp-services">

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#strategy' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">1</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'route' ); ?></span>
					</div>
					<h3 class="hp-card__title">Strategy</h3>
					<p class="hp-card__kicker">Estrategia y dirección de crecimiento</p>
					<p class="hp-card__text">Definimos qué hacer, por qué y en qué orden antes de invertir.</p>
					<span class="hp-card__more">Ver detalle <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#stack' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">2</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'layers' ); ?></span>
					</div>
					<h3 class="hp-card__title">Stack</h3>
					<p class="hp-card__kicker">Tecnología e integración</p>
					<p class="hp-card__text">Conectamos CRM, automatización y medición para que ningún prospecto se pierda.</p>
					<span class="hp-card__more">Ver detalle <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#growth' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">3</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'chart-line' ); ?></span>
					</div>
					<h3 class="hp-card__title">Growth</h3>
					<p class="hp-card__kicker">Captación y optimización</p>
					<p class="hp-card__text">Campañas en Meta Ads y Google Ads enfocadas en prospectos calificados.</p>
					<span class="hp-card__more">Ver detalle <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#intelligence' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">4</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'pie' ); ?></span>
					</div>
					<h3 class="hp-card__title">Intelligence</h3>
					<p class="hp-card__kicker">Medición y datos</p>
					<p class="hp-card__text">Tableros ejecutivos para saber qué funciona y dónde invertir.</p>
					<span class="hp-card__more">Ver detalle <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="hp-card hp-card--link" href="<?php echo esc_url( $hp_servicios . '#studio' ); ?>">
					<div class="hp-card__top">
						<span class="hp-card__num">5</span>
						<span class="hp-card__icon"><?php echo howpath_icon( 'sparkles' ); ?></span>
					</div>
					<h3 class="hp-card__title">Studio</h3>
					<p class="hp-card__kicker">Creatividad orientada a resultados</p>
					<p class="hp-card__text">Anuncios, video y landing pages pensados para generar acción.</p>
					<span class="hp-card__more">Ver detalle <?php echo howpath_icon( 'arrow-right' ); ?></span>
				</a>

				<article class="hp-card hp-card--cta">
					<span class="hp-card__bg-icon" aria-hidden="true"><?php echo howpath_icon( 'trend-up' ); ?></span>
					<span class="hp-card__icon hp-card__icon--accent"><?php echo howpath_icon( 'arrow-up-right' ); ?></span>
					<h3 class="hp-card__title">Conoce el detalle de cada área</h3>
					<p class="hp-card__text">Qué incluye cada servicio y qué obtiene tu empresa con él.</p>
					<a class="hp-btn hp-btn--primary hp-btn--block" href="<?php echo esc_url( $hp_servicios ); ?>">
						Ver servicios <?php echo howpath_icon( 'arrow-right' ); ?>
					</a>
				</article>

			</div>
		</div>
	</section>

	<!-- PROSPECTOS -->
	<section class="hp-section hp-section--card" id="metodologia">
		<div class="hp-wrap">
			<div class="hp-box">
				<div class="hp-box__glow" aria-hidden="true"></div>

				<header class="hp-head">
					<p class="hp-pill">Trazabilidad completa</p>
					<h2 class="hp-head__title">¿Qué pasa con los prospectos que generan tus campañas?</h2>
					<p class="hp-head__text">Conectamos tus campañas con el seguimiento de ventas para que tu equipo sepa de dónde llegó cada oportunidad, quién la atendió y qué resultado generó.</p>
				</header>

				<div class="hp-steps">
					<div class="hp-steps__line" aria-hidden="true"></div>

					<div class="hp-step">
						<span class="hp-step__num">1</span>
						<h3 class="hp-step__title">Captación</h3>
						<p class="hp-step__text">Un prospecto ve tu anuncio o contenido y solicita información o una reunión.</p>
						<p class="hp-step__tech"><?php echo howpath_icon( 'tag' ); ?> UTM y eventos de conversión</p>
					</div>

					<div class="hp-step hp-step--featured">
						<span class="hp-step__badge">Automatizado</span>
						<span class="hp-step__num hp-step__num--accent">2</span>
						<h3 class="hp-step__title">Seguimiento</h3>
						<p class="hp-step__text">La solicitud entra al CRM al instante, se asigna al asesor indicado y activa los mensajes de seguimiento.</p>
						<p class="hp-step__tech"><?php echo howpath_icon( 'split' ); ?> Asignación de prospectos y WhatsApp</p>
					</div>

					<div class="hp-step">
						<span class="hp-step__num hp-step__num--slate">3</span>
						<h3 class="hp-step__title">Medición y cierre</h3>
						<p class="hp-step__text">Cuando se cierra la venta, esa información regresa a las campañas para atraer prospectos con el mismo perfil.</p>
						<p class="hp-step__tech"><?php echo howpath_icon( 'chart-bar' ); ?> Atribución de ingresos</p>
					</div>
				</div>

				<div class="hp-box__foot">
					<p><?php echo howpath_icon( 'check-circle' ); ?> Menos prospectos perdidos por falta de seguimiento.</p>
					<a class="hp-link" href="<?php echo esc_url( $hp_contacto ); ?>">Conectar tu embudo comercial <?php echo howpath_icon( 'arrow-right' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<!-- CÓMO TRABAJAMOS -->
	<section class="hp-section hp-section--card" id="como-trabajamos">
		<div class="hp-wrap">
			<header class="hp-head hp-head--center">
				<p class="hp-pill">Cómo trabajamos</p>
				<h2 class="hp-head__title">Pensamos, construimos y ejecutamos</h2>
				<p class="hp-head__text">Cada proyecto avanza por cuatro etapas conectadas. El punto de partida depende de la situación y la madurez digital de tu empresa.</p>
			</header>

			<ol class="hp-process">
				<li class="hp-process__item">
					<span class="hp-process__num">1</span>
					<h3>Diagnóstico y estrategia</h3>
					<p>Entendemos tu negocio, identificamos dónde se pierde crecimiento y definimos objetivos e indicadores.</p>
					<span class="hp-process__unit">Strategy</span>
				</li>
				<li class="hp-process__item">
					<span class="hp-process__num">2</span>
					<h3>Infraestructura</h3>
					<p>Conectamos las herramientas, los datos y los procesos que sostienen el crecimiento.</p>
					<span class="hp-process__unit">Stack</span>
				</li>
				<li class="hp-process__item">
					<span class="hp-process__num">3</span>
					<h3>Ejecución</h3>
					<p>Lanzamos campañas y piezas creativas alineadas con tu proceso comercial.</p>
					<span class="hp-process__unit">Growth + Studio</span>
				</li>
				<li class="hp-process__item">
					<span class="hp-process__num">4</span>
					<h3>Medición y mejora</h3>
					<p>Medimos el impacto comercial y lo usamos para ajustar la estrategia, la tecnología y las campañas.</p>
					<span class="hp-process__unit">Intelligence</span>
				</li>
			</ol>
		</div>
	</section>

	<!-- LLAMADO FINAL -->
	<section class="hp-cta" id="contacto">
		<div class="hp-cta__glow hp-cta__glow--orange" aria-hidden="true"></div>
		<div class="hp-cta__glow hp-cta__glow--slate" aria-hidden="true"></div>
		<div class="hp-wrap hp-cta__inner">
			<p class="hp-pill">Encontramos el cómo. Construimos el camino.</p>
			<h2 class="hp-cta__title">
				Conversemos sobre tu<br>
				<span class="hp-gradient-text">próximo proyecto digital</span>
			</h2>
			<p class="hp-cta__text">Ayudamos a empresas medianas y grandes en México a convertir su marketing digital en un sistema de crecimiento medible.</p>
			<div class="hp-actions hp-actions--center">
				<a class="hp-btn hp-btn--primary hp-btn--lg" href="<?php echo esc_url( $hp_contacto ); ?>">
					Contáctanos <?php echo howpath_icon( 'arrow-right' ); ?>
				</a>
				<a class="hp-btn hp-btn--ghost hp-btn--lg" href="#servicios">Ver servicios</a>
			</div>
		</div>
	</section>

</div>
