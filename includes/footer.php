<?php
/**
 * Franja de contacto que se muestra en todo el sitio, justo antes del pie de página de Astra.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function howpath_footer_band() {
	?>
	<div class="hp-footer-band">
		<div class="hp-footer-band__inner">
			<div class="hp-footer-band__brand">
				<p class="hp-footer-band__slogan">Encontramos el cómo. <span>Construimos el camino.</span></p>
				<p class="hp-footer-band__name">HowPath Growth Systems</p>
			</div>
			<div class="hp-footer-band__contact">
				<a href="mailto:informacion.howpath@gmail.com"><?php echo howpath_icon( 'mail' ); ?> informacion.howpath@gmail.com</a>
				<a href="https://wa.me/523311738240" target="_blank" rel="noopener noreferrer"><?php echo howpath_icon( 'chat' ); ?> WhatsApp 33 1173 8240</a>
				<span class="hp-footer-band__social">
					<a href="https://www.facebook.com/HowPath/" target="_blank" rel="noopener noreferrer" aria-label="HowPath en Facebook"><?php echo howpath_icon( 'facebook' ); ?></a>
					<a href="https://www.instagram.com/how_path/" target="_blank" rel="noopener noreferrer" aria-label="HowPath en Instagram"><?php echo howpath_icon( 'instagram' ); ?></a>
				</span>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'astra_footer_before', 'howpath_footer_band' );
