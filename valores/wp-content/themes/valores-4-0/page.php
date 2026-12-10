<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main id="contenido" tabindex="-1">
<?php while ( have_posts() ) : the_post(); ?>
	<div class="<?php echo esc_attr( v4_value_classes( v4_pick_key( get_the_ID() ) ) ); ?>">
		<div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
			<h1 class="text-4xl font-black leading-tight md:text-5xl"><?php the_title(); ?></h1>
		</div>
	</div>
	<div class="mx-auto max-w-3xl px-4 py-12">
		<div class="prose prose-lg max-w-none prose-headings:font-black prose-headings:text-ink prose-a:text-solidaridad">
			<?php the_content(); ?>
		</div>
	</div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
