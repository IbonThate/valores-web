<?php
defined( 'ABSPATH' ) || exit;
$key = get_post_meta( get_the_ID(), 'valor_key', true ) ?: 'solidaridad';
?>
<article class="relative flex flex-col rounded-[2rem] p-6 <?php echo esc_attr( v4_value_classes( $key ) ); ?>">
	<span class="mb-4 block h-14 w-14"><?php echo v4_icon( $key ); // phpcs:ignore ?></span>
	<h3 class="text-2xl font-black"><a class="underline-offset-4 hover:underline after:absolute after:inset-0" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p class="mt-2"><?php echo esc_html( get_the_excerpt() ); ?></p>
</article>
