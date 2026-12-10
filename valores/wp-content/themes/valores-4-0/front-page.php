<?php
defined( 'ABSPATH' ) || exit;
get_header();
$tiles = array(
	array( 'solidaridad', 'rounded-tr-[45%] rounded-bl-[45%]', '' ),
	array( 'iniciativa', 'rounded-tl-[45%] rounded-br-[45%]', 'md:translate-y-8' ),
	array( 'inclusion', 'rounded-tl-[45%] rounded-br-[45%]', '' ),
	array( 'interdependencia', 'rounded-tr-[45%] rounded-bl-[45%]', 'md:translate-y-8' ),
);
$areas = array(
	array( 'proyectos', 'border-morado' ),
	array( 'accesibilidad', 'border-solidaridad' ),
	array( 'excelencia', 'border-inclusion' ),
	array( 'orientacion', 'border-interdependencia' ),
);
?>
<main id="contenido" tabindex="-1">

	<?php while ( have_posts() ) : the_post(); ?>
	<section class="relative overflow-hidden bg-iniciativa">
		<div aria-hidden="true" class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/50"></div>
		<div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 md:grid-cols-2 md:py-24">
			<div>
				<h1 class="text-4xl font-black leading-tight tracking-tight sm:text-5xl lg:text-6xl"><?php the_title(); ?></h1>
				<div class="mt-6 max-w-prose text-lg"><?php the_content(); ?></div>
				<div class="mt-8 flex flex-wrap gap-3">
					<a class="btn btn-pink boton-valores" href="#h-valores"><?php echo esc_html( v4_t( 'cta_values' ) ); ?></a>
					<script>
						$('.boton-valores').on('click', function(){
							console.log('hoola');
							confetti({
								particleCount: 100,           // muchos trocitos
								spread: 200,                  // disparo muy abierto
								origin: { x: 0, y: 0.8, },   // sale desde abajo
								angle: 30,
								scalar: 1.4
							});

							confetti({
								particleCount: 100,           // muchos trocitos
								spread: 200,                  // disparo muy abierto
								origin: { x: 1, y: 0.8, },   // sale desde abajo
								angle: 130,
								scalar: 1.4
							});

						});
					</script>
					<a class="btn btn-ink" href="<?php echo esc_url( v4_page_url( 'contacto' ) ); ?>"><?php echo esc_html( v4_t( 'cta_contact' ) ); ?></a>
				</div>
			</div>
			<div aria-hidden="true" class="mx-auto grid w-full max-w-sm grid-cols-2 gap-4 pb-8">
				<?php foreach ( $tiles as $t ) : ?>
					<div class="flex aspect-square items-center justify-center p-[22%] <?php echo esc_attr( v4_value_classes( $t[0] ) . ' ' . $t[1] . ' ' . $t[2] ); ?>"><?php echo v4_icon( $t[0] ); // phpcs:ignore ?></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endwhile; ?>

	<section class="mx-auto max-w-6xl px-4 py-16" aria-labelledby="h-valores">
		<h2 id="h-valores" class="text-3xl font-black md:text-4xl"><?php echo esc_html( v4_t( 'values_title' ) ); ?></h2>
		<div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
			<?php
			$q = v4_values_query();
			while ( $q->have_posts() ) { $q->the_post(); get_template_part( 'template-parts/valor-card' ); }
			wp_reset_postdata();
			?>
		</div>
	</section>

	<section class="bg-solidaridad/10 py-16" aria-labelledby="h-areas">
		<div class="mx-auto max-w-6xl px-4">
			<h2 id="h-areas" class="text-3xl font-black md:text-4xl"><?php echo esc_html( v4_t( 'areas_title' ) ); ?></h2>
			<div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $areas as $a ) : $id = v4_page_id( $a[0] ); if ( ! $id ) { continue; } ?>
					<article class="relative rounded-[2rem] border-4 bg-white p-6 <?php echo esc_attr( $a[1] ); ?>">
						<h3 class="text-xl font-black"><a class="after:absolute after:inset-0" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h3>
						<p class="mt-3"><?php echo esc_html( get_the_excerpt( $id ) ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/home-gallery' ); ?>

	<?php get_template_part( 'template-parts/home-video' ); ?>

	<section class="bg-interdependencia/10 py-16" aria-labelledby="h-news">
		<div class="mx-auto max-w-6xl px-4">
			<h2 id="h-news" class="text-3xl font-black md:text-4xl"><?php echo esc_html( v4_t( 'news_title' ) ); ?></h2>
			<div class="mt-8 grid gap-6 md:grid-cols-3">
				<?php
				$n = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'lang' => v4_lang() ) );
				if ( $n->have_posts() ) {
					while ( $n->have_posts() ) { $n->the_post(); get_template_part( 'template-parts/post-card' ); }
				} else {
					echo '<p>' . esc_html( v4_t( 'news_none' ) ) . '</p>';
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>

	<section class="mx-auto mt-16 max-w-6xl px-4">
		<div class="rounded-[2rem] bg-pink p-8 text-white md:p-12">
			<h2 class="text-3xl font-black md:text-4xl"><?php echo esc_html( v4_t( 'cta_title' ) ); ?></h2>
			<p class="mt-3 max-w-prose text-lg"><?php echo esc_html( v4_t( 'cta_text' ) ); ?></p>
			<a class="btn btn-white mt-6" href="<?php echo esc_url( v4_page_url( 'contacto' ) ); ?>"><?php echo esc_html( v4_t( 'cta_contact' ) ); ?></a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
