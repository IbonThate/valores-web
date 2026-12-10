<?php
defined( 'ABSPATH' ) || exit;

$zeuk = array(
	'source'   => 'https://www.euskadi.eus/zeukesan/',
	'credit'   => v4_t( 'gallery_zeuk_credit' ),
	'height'   => 1980,
	'contacts' => array( array( 'Zeuk Esan', '116 111' ) ),
);
$posters = array(
	array_merge( $zeuk, array(
		'file'  => 'zeuk-esan-es.jpg',
		'title' => v4_t( 'gallery_zeuk_es' ),
		'alt'   => v4_t( 'gallery_zeuk_es_alt' ),
	) ),
	array_merge( $zeuk, array(
		'file'  => 'zeuk-esan-eu.jpg',
		'title' => v4_t( 'gallery_zeuk_eu' ),
		'alt'   => v4_t( 'gallery_zeuk_eu_alt' ),
	) ),
	array(
		'file'     => 'ayuda-violencia-machista.jpg',
		'title'    => v4_t( 'gallery_bizkaia_title' ),
		'source'   => 'https://www.bizkaia.eus/es/web/comunicacion/noticias/-/news/detailView/diputacion-distribuye-carteles-con-informacion-sobre-servicios-de-atencion-en-casos-de-violencia-machista',
		'credit'   => v4_t( 'gallery_bizkaia_credit' ),
		'alt'      => v4_t( 'gallery_bizkaia_alt' ),
		'height'   => 1963,
		'contacts' => array(
			array( 'Argituz', '900 840 977' ),
			array( 'Ate Morea', '688 881 353' ),
			array( 'SATEVI', '900 840 111' ),
		),
	),
);
?>
<section class="v4-gallery-section py-16" aria-labelledby="h-gallery">
	<div class="v4-gallery-shell mx-auto px-4" data-poster-carousel>
		<h2 id="h-gallery" class="text-3xl font-black md:text-4xl"><?php echo esc_html( v4_t( 'gallery_title' ) ); ?></h2>
		<p class="v4-gallery-status" role="status" aria-atomic="true" data-poster-status hidden></p>
		<div class="v4-gallery-stack" hidden>
			<?php foreach ( $posters as $poster ) : ?>
				<a href="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $poster['file'] ) ); ?>"
					data-poster-preview
					data-select-label="<?php echo esc_attr( sprintf( v4_t( 'gallery_select' ), $poster['title'] ) ); ?>"
					data-view-label="<?php echo esc_attr( sprintf( v4_t( 'gallery_view' ), $poster['title'] ) ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $poster['file'] ) ); ?>" alt="<?php echo esc_attr( $poster['alt'] ); ?>" width="1400" height="<?php echo (int) $poster['height']; ?>" loading="lazy" decoding="async">
				</a>
			<?php endforeach; ?>
		</div>
		<div class="v4-home-gallery" id="v4-poster-slides">
			<?php foreach ( $posters as $poster ) : ?>
				<?php $image = get_theme_file_uri( 'assets/img/' . $poster['file'] ); ?>
				<figure data-poster-slide>
					<a class="v4-gallery-image" href="<?php echo esc_url( $image ); ?>" aria-label="<?php echo esc_attr( sprintf( v4_t( 'gallery_view' ), $poster['title'] ) ); ?>">
						<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $poster['alt'] ); ?>" width="1400" height="<?php echo (int) $poster['height']; ?>" loading="lazy" decoding="async">
					</a>
					<figcaption class="v4-gallery-content">
						<h3><?php echo esc_html( $poster['title'] ); ?></h3>
						<p><?php echo esc_html( $poster['alt'] ); ?></p>
						<ul class="v4-gallery-contacts">
							<?php foreach ( $poster['contacts'] as list( $service, $number ) ) : ?>
									<li><a href="<?php echo esc_url( 'tel:' . str_replace( ' ', '', $number ), array( 'tel' ) ); ?>"><span><?php echo esc_html( $service ); ?></span> <span><?php echo esc_html( $number ); ?></span></a></li>
							<?php endforeach; ?>
						</ul>
						<p class="v4-gallery-credit">
							<a href="<?php echo esc_url( $poster['source'] ); ?>"><?php echo esc_html( $poster['credit'] ); ?></a>
							<span><?php echo esc_html( v4_t( 'gallery_license' ) ); ?></span>
						</p>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
