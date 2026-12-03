<?php
/**
 * Página "Servicios" de HowPath.
 * Se muestra con el shortcode [howpath_services]. Usa los mismos estilos base que el inicio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hp_contacto = home_url( '/contact/' );

$hp_servicios = array(
	array(
		'id'       => 'strategy',
		'name'     => 'Strategy',
		'kicker'   => 'Estrategia y dirección de crecimiento',
		'problem'  => 'Inversión sin rumbo claro ni prioridades.',
		'text'     => 'Analizamos tu operación digital y definimos qué hacer, por qué y en qué orden, antes de invertir.',
		'includes' => array( 'Diagnóstico y auditoría de canales', 'Objetivos comerciales y KPIs', 'Perfil de cliente ideal y customer journey', 'Roadmap de implementación' ),
		'outcome'  => 'Un plan de crecimiento con prioridades claras.',
	),
	array(
		'id'       => 'stack',
		'name'     => 'Stack',
		'kicker'   => 'Tecnología e integración',
		'problem'  => 'Herramientas desconectadas y procesos manuales.',
		'text'     => 'Implementamos y conectamos CRM, automatizaciones y medición para que la información fluya sin trabajo manual.',
		'includes' => array( 'Implementación y configuración de CRM', 'Integración de pauta, sitio web y WhatsApp Business', 'Automatización del seguimiento de prospectos', 'Píxeles, eventos de conversión y tracking' ),
		'outcome'  => 'Una infraestructura conectada que sostiene el crecimiento.',
	),
	array(
		'id'       => 'growth',
		'name'     => 'Growth',
		'kicker'   => 'Captación y optimización',
		'problem'  => 'Campañas que generan volumen, pero no ventas.',
		'text'     => 'Ejecutamos campañas en Meta Ads y Google Ads enfocadas en prospectos calificados, no solo en clics.',
		'includes' => array( 'Estrategia y gestión de paid media', 'Embudos y landing pages optimizados', 'Remarketing y pruebas A/B', 'Evaluación de la calidad de los prospectos' ),
		'outcome'  => 'Oportunidades comerciales medidas por calidad y costo.',
	),
	array(
		'id'       => 'intelligence',
		'name'     => 'Intelligence',
		'kicker'   => 'Medición y datos',
		'problem'  => 'Reportes que no explican el impacto comercial.',
		'text'     => 'Convertimos los datos de marketing y ventas en tableros claros para decidir dónde invertir.',
		'includes' => array( 'Dashboards ejecutivos', 'Medición del embudo y del recorrido del cliente', 'Atribución por canal y campaña', 'Seguimiento de CPL, CAC y ROAS' ),
		'outcome'  => 'Información confiable para que la dirección decida.',
	),
	array(
		'id'       => 'studio',
		'name'     => 'Studio',
		'kicker'   => 'Creatividad orientada a resultados',
		'problem'  => 'Anuncios atractivos que no generan acción.',
		'text'     => 'Creamos piezas pensadas para tu público, su etapa en el embudo y el objetivo de cada campaña.',
		'includes' => array( 'Creativos estáticos y carruseles', 'Video y animación publicitaria', 'Copies y conceptos creativos', 'Diseño de landing pages' ),
		'outcome'  => 'Comunicación alineada con tu estrategia comercial.',
	),
);
?>
<div class="hp-home hp-home--bleed hp-svcs">

	<!-- PORTADA -->
	<section class="hp-hero hp-grid-bg hp-svcs__hero">
		<div class="hp-hero__vignette" aria-hidden="true"></div>
		<div class="hp-wrap hp-svcs__intro">
			<p class="hp-pill hp-pill--dark">
				<span class="hp-pill__dot" aria-hidden="true"></span>
				Servicios
			</p>
			<h1 class="hp-hero__title">
				Cinco áreas, <span class="hp-gradient-text">un solo sistema de crecimiento.</span>
			</h1>
			<p class="hp-hero__lead">
				Puedes empezar por un área o integrarlas todas. Cada una resuelve una parte del crecimiento y se conecta con las demás.
			</p>

			<nav class="hp-svcs__index" aria-label="Áreas de servicio">
				<?php foreach ( $hp_servicios as $i => $svc ) : ?>
					<a href="#<?php echo esc_attr( $svc['id'] ); ?>">
						<span><?php echo (int) ( $i + 1 ); ?></span>
						<?php echo esc_html( $svc['name'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		</div>
	</section>

	<!-- SERVICIOS -->
	<section class="hp-section hp-section--ink hp-svc-list">
		<div class="hp-wrap">
			<?php foreach ( $hp_servicios as $i => $svc ) : ?>
				<article class="hp-svc" id="<?php echo esc_attr( $svc['id'] ); ?>">

					<div class="hp-svc__copy">
						<p class="hp-svc__num"><?php echo (int) ( $i + 1 ); ?></p>
						<h2 class="hp-svc__name"><?php echo esc_html( $svc['name'] ); ?></h2>
						<p class="hp-svc__kicker"><?php echo esc_html( $svc['kicker'] ); ?></p>
						<p class="hp-svc__problem"><span>Resuelve:</span> <?php echo esc_html( $svc['problem'] ); ?></p>
						<p class="hp-svc__text"><?php echo esc_html( $svc['text'] ); ?></p>
					</div>

					<div class="hp-svc__details">
						<p class="hp-svc__label">Incluye</p>
						<ul class="hp-svc__list">
							<?php foreach ( $svc['includes'] as $item ) : ?>
								<li><?php echo howpath_icon( 'check-circle' ); ?> <?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
						<p class="hp-svc__outcome"><span>Lo que obtienes</span><?php echo esc_html( $svc['outcome'] ); ?></p>
					</div>

				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- LLAMADO FINAL -->
	<section class="hp-cta" id="contacto">
		<div class="hp-cta__glow hp-cta__glow--orange" aria-hidden="true"></div>
		<div class="hp-cta__glow hp-cta__glow--slate" aria-hidden="true"></div>
		<div class="hp-wrap hp-cta__inner">
			<p class="hp-pill">Siguiente paso</p>
			<h2 class="hp-cta__title">¿No sabes <span class="hp-gradient-text">por dónde empezar?</span></h2>
			<p class="hp-cta__text">Un diagnóstico define qué áreas necesita tu empresa y en qué orden.</p>
			<div class="hp-actions hp-actions--center">
				<a class="hp-btn hp-btn--primary hp-btn--lg" href="<?php echo esc_url( $hp_contacto ); ?>">
					Contáctanos <?php echo howpath_icon( 'arrow-right' ); ?>
				</a>
			</div>
		</div>
	</section>

</div>
