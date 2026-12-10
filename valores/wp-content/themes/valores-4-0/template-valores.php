<?php
/* Template Name: Valores (con tarjetas) */
defined( 'ABSPATH' ) || exit;
get_header(); ?>
<main id="contenido" tabindex="-1">
<?php while ( have_posts() ) : the_post(); ?>
	<div class="bg-iniciativa text-ink">
		<div class="mx-auto max-w-6xl px-4 py-12 md:py-16"><h1 class="text-4xl font-black leading-tight md:text-5xl"><?php the_title(); ?></h1></div>
	</div>
	<div class="mx-auto max-w-3xl px-4 py-12">
		<div class="prose prose-lg max-w-none prose-headings:font-black prose-headings:text-ink prose-a:text-solidaridad"><?php the_content(); ?></div>
	</div>
<?php endwhile; ?>
	<section class="mx-auto max-w-6xl px-4">
		<h2 class="mb-6 text-3xl font-black md:text-4xl"><?php echo esc_html( v4_t( 'values_title' ) ); ?></h2>
		<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
			<?php
			$q = v4_values_query();
			while ( $q->have_posts() ) { $q->the_post(); get_template_part( 'template-parts/valor-card' ); }
			wp_reset_postdata();
			?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
