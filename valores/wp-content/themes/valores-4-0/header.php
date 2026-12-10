<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.1.0/jquery.min.js"></script>
<script src="js/main.js"></script>
</head>
<body <?php body_class( 'bg-white font-sans text-ink antialiased' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido"><?php echo esc_html( v4_t( 'skip' ) ); ?></a>

<div class="bg-ink text-sm text-white">
	<div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2">
		<div role="group" aria-label="<?php echo esc_attr( v4_t( 'a11y' ) ); ?>" class="flex flex-wrap gap-2">
			<button type="button" class="a11y-btn" data-a11y="smaller"><span aria-hidden="true">A-</span><span class="sr-only"><?php echo esc_html( v4_t( 'smaller' ) ); ?></span></button>
			<button type="button" class="a11y-btn" data-a11y="bigger"><span aria-hidden="true">A+</span><span class="sr-only"><?php echo esc_html( v4_t( 'bigger' ) ); ?></span></button>
			<button type="button" class="a11y-btn" data-a11y="contrast" aria-pressed="false"><?php echo esc_html( v4_t( 'contrast' ) ); ?></button>
			<button type="button" class="a11y-btn" data-a11y="reset"><?php echo esc_html( v4_t( 'reset' ) ); ?></button>
		</div>
		<?php v4_lang_switcher(); ?>
	</div>
</div>

<header class="bg-white">
	<div class="flex h-1.5" aria-hidden="true"><span class="flex-1 bg-solidaridad"></span><span class="flex-1 bg-iniciativa"></span><span class="flex-1 bg-inclusion"></span><span class="flex-1 bg-interdependencia"></span></div>
	<div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
		<a href="<?php echo esc_url( v4_home_url() ); ?>" class="flex items-center gap-3 text-xl font-black">
			<span class="grid grid-cols-2 gap-0.5" aria-hidden="true">
				<span class="h-3 w-3 rounded-full bg-solidaridad"></span><span class="h-3 w-3 rounded-full bg-iniciativa"></span>
				<span class="h-3 w-3 rounded-full bg-inclusion"></span><span class="h-3 w-3 rounded-full bg-interdependencia"></span>
			</span>
			<?php bloginfo( 'name' ); ?>
		</a>
		<button id="nav-toggle" type="button" class="btn btn-ink md:hidden" aria-expanded="false" aria-controls="primary-nav"><?php echo esc_html( v4_t( 'menu' ) ); ?></button>
		<nav id="primary-nav" class="hidden w-full md:block md:w-auto" aria-label="<?php echo esc_attr( v4_t( 'main_nav' ) ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary', 'container' => false, 'fallback_cb' => false,
				'menu_class'     => 'main-nav flex flex-col gap-1 md:flex-row md:flex-wrap md:items-center',
			) );
			?>
		</nav>
	</div>
</header>
