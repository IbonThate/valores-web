<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="mt-16 bg-ink text-white">
	<div class="flex h-1.5" aria-hidden="true"><span class="flex-1 bg-solidaridad"></span><span class="flex-1 bg-iniciativa"></span><span class="flex-1 bg-inclusion"></span><span class="flex-1 bg-interdependencia"></span></div>
	<div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-10 md:flex-row md:items-center md:justify-between">
		<div>
			<p class="text-xl font-black"><?php bloginfo( 'name' ); ?></p>
			<p class="mt-1 text-white/80"><?php bloginfo( 'description' ); ?></p>
		</div>
		<p class="text-sm text-white/80">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php echo esc_html( v4_t( 'footer' ) ); ?>.</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
