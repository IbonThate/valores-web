<?php
defined( 'ABSPATH' ) || exit;

add_shortcode( 'v4_contact_form', 'v4_contact_form' );
add_action( 'admin_post_nopriv_v4_contact', 'v4_contact_handle' );
add_action( 'admin_post_v4_contact', 'v4_contact_handle' );

function v4_contact_form() {
	$st = isset( $_GET['contacto'] ) ? sanitize_key( wp_unslash( $_GET['contacto'] ) ) : '';
	ob_start(); ?>
	<section id="contacto" class="not-prose rounded-[2rem] bg-iniciativa/25 p-6 md:p-8">
		<?php if ( 'ok' === $st ) : ?>
			<p role="status" class="mb-6 rounded-2xl bg-interdependencia p-4 font-bold text-white"><?php echo esc_html( v4_t( 'f_ok' ) ); ?></p>
		<?php elseif ( 'error' === $st ) : ?>
			<p role="alert" class="mb-6 rounded-2xl bg-inclusion p-4 font-bold text-white"><?php echo esc_html( v4_t( 'f_err' ) ); ?></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="grid gap-5">
			<input type="hidden" name="action" value="v4_contact">
			<?php wp_nonce_field( 'v4_contact' ); ?>
			<div class="hidden" aria-hidden="true"><label>Web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
			<p><?php echo esc_html( v4_t( 'f_req' ) ); ?></p>
			<div>
				<label for="c-nombre" class="mb-1 block font-bold"><?php echo esc_html( v4_t( 'f_name' ) ); ?></label>
				<input id="c-nombre" name="nombre" type="text" class="field" required autocomplete="name">
			</div>
			<div>
				<label for="c-email" class="mb-1 block font-bold"><?php echo esc_html( v4_t( 'f_email' ) ); ?></label>
				<input id="c-email" name="email" type="email" class="field" required autocomplete="email">
			</div>
			<div>
				<label for="c-asunto" class="mb-1 block font-bold"><?php echo esc_html( v4_t( 'f_subject' ) ); ?></label>
				<input id="c-asunto" name="asunto" type="text" class="field" required>
			</div>
			<div>
				<label for="c-mensaje" class="mb-1 block font-bold"><?php echo esc_html( v4_t( 'f_message' ) ); ?></label>
				<textarea id="c-mensaje" name="mensaje" rows="6" class="field" required></textarea>
			</div>
			<div class="flex items-start gap-3">
				<input id="c-ok" name="consentimiento" type="checkbox" value="1" class="mt-1 h-6 w-6 shrink-0 accent-pink" required>
				<label for="c-ok"><?php echo esc_html( v4_t( 'f_consent' ) ); ?></label>
			</div>
			<div><button type="submit" class="btn btn-pink"><?php echo esc_html( v4_t( 'f_send' ) ); ?></button></div>
		</form>
	</section>
	<?php
	return ob_get_clean();
}

function v4_contact_handle() {
	$back = remove_query_arg( 'contacto', wp_get_referer() ?: home_url( '/' ) );
	$go   = function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'contacto', $status, $back ) . '#contacto' );
		exit;
	};

	if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( $_POST['_wpnonce'], 'v4_contact' ) ) { $go( 'error' ); }
	if ( ! empty( $_POST['website'] ) ) { $go( 'ok' ); } // trampa anti-bots: se ignora en silencio

	$name    = sanitize_text_field( wp_unslash( $_POST['nombre'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$subject = sanitize_text_field( wp_unslash( $_POST['asunto'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ?? '' ) );
	if ( ! $name || ! is_email( $email ) || ! $subject || ! $message || empty( $_POST['consentimiento'] ) ) { $go( 'error' ); }

	$key = 'v4c_' . md5( $_SERVER['REMOTE_ADDR'] ?? '' );
	if ( get_transient( $key ) ) { $go( 'error' ); }
	set_transient( $key, 1, 30 );

	$id = wp_insert_post( wp_slash( array(
		'post_type' => 'mensaje', 'post_status' => 'publish',
		'post_title' => "$subject ($name)", 'post_content' => "De: $name <$email>\n\n$message",
	) ) );
	if ( ! $id || is_wp_error( $id ) ) { $go( 'error' ); }
	// Aviso por correo (opcional: en local no suele haber servidor de correo, el mensaje queda en «Mensajes»).
	@wp_mail( get_option( 'admin_email' ), '[Web] ' . $subject, "Nombre: $name\nCorreo: $email\n\n$message", array( "Reply-To: $name <$email>" ) ); // phpcs:ignore
	$go( 'ok' );
}
