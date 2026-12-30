<?php
/**
 * Página "Contacto" de Howpath.
 * Se muestra con el shortcode [howpath_contact]. El formulario es el de SureForms (ID 309).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hp_email     = 'info@howpath.com.mx';
$hp_telefono  = '33 1173 8240';
$hp_tel_link  = '+523311738240';
$hp_whatsapp  = 'https://wa.me/523311738240';
$hp_facebook  = 'https://www.facebook.com/HowPath/';
$hp_instagram = 'https://www.instagram.com/how_path/';
$hp_img       = plugins_url( 'assets/img/', dirname( __DIR__ ) . '/howpath-page.php' );

$hp_faqs = array(
	array( '¿Cómo inicio un proyecto con ustedes?', 'Escríbenos o llena el formulario. Empezamos con una conversación sobre tus objetivos y tu situación actual.' ),
	array( '¿Cuánto tiempo toman los proyectos?', 'La duración varía según el proyecto, pero generalmente comenzamos con un diagnóstico que nos permite establecer un cronograma claro.' ),
	array( '¿Qué tipo de empresas trabajan con ustedes?', 'Nos enfocamos en empresas medianas y grandes que necesitan conectar su marketing con sus ventas.' ),
	array( '¿Ofrecen soporte post-implementación?', 'Sí, damos seguimiento y optimizamos lo que implementamos para mejorar los resultados de forma continua.' ),
);
?>
<div class="hp-home hp-home--bleed hp-contact">

	<!-- PORTADA -->
	<section class="hp-hero hp-grid-bg hp-contact__hero">
		<div class="hp-hero__vignette" aria-hidden="true"></div>
		<div class="hp-wrap hp-hero__layout hp-hero__layout--photo">
			<div class="hp-hero__copy">
				<p class="hp-pill hp-pill--dark">
					<span class="hp-pill__dot" aria-hidden="true"></span>
					Conecta con nosotros
				</p>
				<h1 class="hp-hero__title">
					Encontremos juntos <span class="hp-gradient-text">el camino</span>
				</h1>
				<p class="hp-hero__lead">
					Cuéntanos en qué punto estás y qué quieres lograr. Empezamos por escucharte.
				</p>
			</div>

			<figure class="hp-hero__photo">
				<picture>
					<source media="(max-width: 767px)" srcset="<?php echo esc_url( $hp_img . 'contacto-movil-800.webp' ); ?>" width="800" height="1000">
					<img
						src="<?php echo esc_url( $hp_img . 'contacto-1600.webp' ); ?>"
						srcset="<?php echo esc_url( $hp_img . 'contacto-900.webp' ); ?> 900w, <?php echo esc_url( $hp_img . 'contacto-1600.webp' ); ?> 1600w"
						sizes="(max-width: 1100px) 100vw, 58vw"
						width="1600" height="900"
						alt="Asesora explica una propuesta a un directivo que la escucha con atención frente a una laptop"
						fetchpriority="high" decoding="async">
				</picture>
			</figure>
		</div>
	</section>

	<!-- FORMULARIO Y DATOS -->
	<section class="hp-section hp-section--ink">
		<div class="hp-wrap hp-contact__layout">

			<div class="hp-contact__form">
				<div class="hp-contact__form-body">
					<?php
					$hp_form = do_shortcode( "[sureforms id='309']" );
					// El botón de envío dice "Conversemos" en lugar del texto por defecto.
					$hp_form = preg_replace( '/(srfm-submit[^>]*>(?:\s*<[^>]+>)*\s*)Enviar/u', '$1Conversemos', $hp_form, 1 );
					echo $hp_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			</div>

			<aside class="hp-contact__info">
				<h2 class="hp-contact__title">Mantente conectado</h2>

				<ul class="hp-contact__list">
					<li>
						<span class="hp-contact__icon"><?php echo howpath_icon( 'mail' ); ?></span>
						<span>
							<span class="hp-contact__label">Correo</span>
							<a href="mailto:<?php echo esc_attr( $hp_email ); ?>"><?php echo esc_html( $hp_email ); ?></a>
						</span>
					</li>
					<li>
						<span class="hp-contact__icon"><?php echo howpath_icon( 'phone' ); ?></span>
						<span>
							<span class="hp-contact__label">Teléfono</span>
							<a href="tel:<?php echo esc_attr( $hp_tel_link ); ?>"><?php echo esc_html( $hp_telefono ); ?></a>
						</span>
					</li>
				</ul>

				<a class="hp-btn hp-btn--primary hp-btn--block" href="<?php echo esc_url( $hp_whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo howpath_icon( 'chat' ); ?> Escribir por WhatsApp
				</a>

				<div class="hp-contact__social">
					<span class="hp-contact__label">Síguenos</span>
					<div class="hp-contact__social-links">
						<a href="<?php echo esc_url( $hp_facebook ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Howpath en Facebook"><?php echo howpath_icon( 'facebook' ); ?></a>
						<a href="<?php echo esc_url( $hp_instagram ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Howpath en Instagram"><?php echo howpath_icon( 'instagram' ); ?></a>
					</div>
				</div>
			</aside>

		</div>
	</section>

	<!-- PREGUNTAS FRECUENTES -->
	<section class="hp-section hp-section--card" id="preguntas-frecuentes">
		<div class="hp-wrap hp-faq">
			<header class="hp-head hp-head--center">
				<h2 class="hp-head__title">Preguntas frecuentes</h2>
				<p class="hp-head__text">Aquí respondemos las dudas más comunes sobre nuestros servicios y procesos.</p>
			</header>

			<div class="hp-faq__list">
				<?php foreach ( $hp_faqs as $i => $faq ) : ?>
					<details class="hp-faq__item"<?php echo 0 === $i ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $faq[0] ); ?> <?php echo howpath_icon( 'chevron-down' ); ?></summary>
						<p><?php echo esc_html( $faq[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

</div>
