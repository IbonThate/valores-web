<?php
defined( 'ABSPATH' ) || exit;
$key = v4_pick_key( get_the_ID() );
?>
<article class="relative overflow-hidden rounded-[2rem] border-2 border-ink/15 bg-white">
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'medium_large', array( 'class' => 'h-44 w-full object-cover', 'alt' => '' ) ); ?>
	<?php else : ?>
		<div class="flex h-44 items-center justify-center <?php echo esc_attr( v4_value_classes( $key ) ); ?>"><span class="block h-16 w-16"><?php echo v4_icon( $key ); // phpcs:ignore ?></span></div>
	<?php endif; ?>
	<div class="p-6">
		<p class="text-sm font-bold"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<h3 class="mt-1 text-xl font-black"><a class="hover:underline after:absolute after:inset-0" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="mt-2"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
