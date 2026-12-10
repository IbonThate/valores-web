<?php
defined( 'ABSPATH' ) || exit;

$video = get_theme_mod( 'v4_video_url' );
$embed = $video ? wp_oembed_get( $video ) : false;
?>
<section class="mx-auto max-w-4xl px-4 py-16" aria-labelledby="h-video">
	<h2 id="h-video" class="text-3xl font-black md:text-4xl"><?php echo esc_html( v4_t( 'video_title' ) ); ?></h2>
	<?php if ( $embed ) : ?>
		<div class="mt-8 aspect-video overflow-hidden rounded-[2rem] bg-ink [&_iframe]:h-full [&_iframe]:w-full"><?php echo $embed; ?></div>
	<?php else : ?>
		<div lang="es">
			<video class="mx-auto mt-8 block h-auto w-full max-w-[60vh] rounded-[2rem] bg-ink" width="1080" height="1350" poster="<?php echo esc_url( get_theme_file_uri( 'assets/video/jornada-bienestar-emocional-poster.jpg' ) ); ?>" controls playsinline preload="metadata" aria-labelledby="v4-jornada-title">
				<source src="<?php echo esc_url( get_theme_file_uri( 'assets/video/jornada-bienestar-emocional-ajustado.mp4' ) ); ?>" type="video/mp4">
			</video>
			<p id="v4-jornada-title" class="mt-3 text-center text-sm font-bold">I Jornada de Bienestar Emocional</p>
		</div>
	<?php endif; ?>
</section>
