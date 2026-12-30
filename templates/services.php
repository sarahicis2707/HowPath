<?php
/**
 * Página "Servicios" de Howpath.
 * Se muestra con el shortcode [howpath_services]. Usa los mismos estilos base que el inicio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hp_contacto = home_url( '/contact/' );

$hp_servicios = array(
	array(
		'id'   => 'strategy',
		'name' => 'Strategy',
		'text' => 'Conocemos tu negocio y a tus clientes para construir una estrategia a tu medida. La convertimos en un plan que tu organización puede ejecutar y medir.',
		'tags' => array( 'Diagnóstico', 'Customer journey', 'Estrategia MarTech', 'Organización', 'Roadmap' ),
	),
	array(
		'id'   => 'stack',
		'name' => 'Stack',
		'text' => 'Implementamos y conectamos las soluciones que tu estrategia necesita, desde plataformas de engagement hasta arquitectura de datos, nube e inteligencia artificial. Empezamos por aprovechar lo que ya tienes.',
		'tags' => array( 'Engagement digital', 'CRM', 'CDP', 'Datos y nube', 'Integraciones', 'IA' ),
	),
	array(
		'id'   => 'growth',
		'name' => 'Growth',
		'text' => 'Ponemos la estrategia en marcha en medios y canales propios. Acompañamos la relación con tus clientes desde el primer contacto hasta la lealtad.',
		'tags' => array( 'Paid media', 'Funnels', 'Automatización', 'Retención', 'Experimentación' ),
	),
	array(
		'id'   => 'intelligence',
		'name' => 'Intelligence',
		'text' => 'Convertimos tus datos en conocimiento: quiénes son tus clientes, qué necesitan y qué está funcionando. Así cada decisión tiene una razón.',
		'tags' => array( 'Segmentación', 'Modelos predictivos', 'Dashboards', 'Atribución' ),
	),
	array(
		'id'   => 'studio',
		'name' => 'Studio',
		'text' => 'Si aún no tienes una identidad, la creamos; si ya la tienes, la hacemos evolucionar. Después la llevamos a tus redes, sitio, campañas y experiencias digitales.',
		'tags' => array( 'Identidad', 'Contenido', 'Redes sociales', 'Sitios web', 'Experiencias digitales' ),
	),
);
?>?>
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
				Cinco capacidades que <span class="hp-gradient-text">se potencian entre sí.</span>
			</h1>
			<p class="hp-hero__lead">
				Cada una resuelve una parte del camino. Puedes empezar por la que tu negocio necesita hoy.
			</p>

			<nav class="hp-svcs__index" aria-label="Servicios">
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
				<article class="hp-svc hp-svc--simple" id="<?php echo esc_attr( $svc['id'] ); ?>">
					<div class="hp-svc__copy">
						<p class="hp-svc__num"><?php echo (int) ( $i + 1 ); ?></p>
						<h2 class="hp-svc__name"><?php echo esc_html( $svc['name'] ); ?></h2>
					</div>
					<div class="hp-svc__body">
						<p class="hp-svc__text"><?php echo esc_html( $svc['text'] ); ?></p>
						<div class="hp-svc__tags">
							<?php foreach ( $svc['tags'] as $tag ) : ?>
								<span><?php echo esc_html( $tag ); ?></span>
							<?php endforeach; ?>
						</div>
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
			<h2 class="hp-cta__title">¿Qué área necesita <span class="hp-gradient-text">tu empresa primero?</span></h2>
			<p class="hp-cta__text">Escríbenos y te ayudamos a definir el punto de partida.</p>
			<div class="hp-actions hp-actions--center">
				<a class="hp-btn hp-btn--primary hp-btn--lg" href="<?php echo esc_url( $hp_contacto ); ?>">
					Conversemos <?php echo howpath_icon( 'arrow-right' ); ?>
				</a>
			</div>
		</div>
	</section>

</div>
