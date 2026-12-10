<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main id="contenido" tabindex="-1">
	<div class="bg-solidaridad text-white">
		<div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
			<h1 class="text-4xl font-black md:text-5xl"><?php echo esc_html( is_home() && ! is_front_page() ? single_post_title( '', false ) : v4_t( 'news_title' ) ); ?></h1>
		</div>
	</div>
	<div class="mx-auto max-w-6xl px-4 py-12">
		<?php if ( have_posts() ) : ?>
			<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php while ( have_posts() ) { the_post(); get_template_part( 'template-parts/post-card' ); } ?>
			</div>
			<div class="mt-10"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
		<?php else : ?>
			<p><?php echo esc_html( v4_t( 'news_none' ) ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
