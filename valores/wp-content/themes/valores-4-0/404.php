<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<main id="contenido" tabindex="-1" class="mx-auto max-w-3xl px-4 py-24 text-center">
	<p class="text-8xl font-black text-pink" aria-hidden="true">404</p>
	<h1 class="mt-4 text-3xl font-black">Lorem ipsum dolor sit amet</h1>
	<p class="mt-6"><a class="btn btn-ink" href="<?php echo esc_url( v4_home_url() ); ?>"><?php bloginfo( 'name' ); ?></a></p>
</main>
<?php get_footer(); ?>
