<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main id="contenido" tabindex="-1">
<?php
while ( have_posts() ) :
	the_post();
	$key = 'valor' === get_post_type() ? ( get_post_meta( get_the_ID(), 'valor_key', true ) ?: 'solidaridad' ) : v4_pick_key( get_the_ID() );
	?>
	<div class="<?php echo esc_attr( v4_value_classes( $key ) ); ?>">
		<div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
			<?php if ( 'post' === get_post_type() ) : ?><p class="mb-2 font-bold"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p><?php endif; ?>
			<h1 class="text-4xl font-black leading-tight md:text-5xl"><?php the_title(); ?></h1>
		</div>
	</div>
	<article class="mx-auto max-w-3xl px-4 py-12">
		<div class="prose prose-lg max-w-none prose-headings:font-black prose-headings:text-ink prose-a:text-solidaridad"><?php the_content(); ?></div>
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="mt-10"><a class="btn btn-ink" href="<?php echo esc_url( v4_page_url( 'noticias' ) ); ?>"><?php echo esc_html( v4_t( 'back_news' ) ); ?></a></p>
		<?php endif; ?>
	</article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
