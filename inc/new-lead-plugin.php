<?php function email_settings_init() {
	register_setting( 'email', 'email_options' );

	add_settings_section(
		'email_section_developers',
		__( 'Email addresses', 'email' ), 'email_section_developers_callback',
		'email'
	);

	add_settings_field(
		'email_field',
		__( 'Email', 'email' ),
		'email_field_cb',
		'email',
		'email_section_developers',
		array(
			'label_for'         => 'email_field',
			'class'             => 'email_row',
			'email_custom_data' => 'custom',
		)
	);
}

add_action( 'admin_init', 'email_settings_init' );


function email_section_developers_callback( $args ) {
	?>
	<p id="<?php echo esc_attr( $args['id'] ); ?>"><?php esc_html_e( 'Enter emails', 'email' ); ?></p>
	<?php
}

function email_field_cb( $args ) {
	$options = get_option( 'email_options' );
	$value = isset( $options[ $args['label_for'] ] ) ? $options[ $args['label_for'] ] : '';

	?>
	<textarea
		id="<?php echo esc_attr( $args['label_for'] ); ?>"
		data-custom="<?php echo esc_attr( $args['email_custom_data'] ); ?>"
		name="email_options[<?php echo esc_attr( $args['label_for'] ); ?>]"
		rows="5"
		cols="50"
		class="email-textarea"><?php echo esc_textarea( $value ); ?></textarea>
	<p class="description">
		<?php esc_html_e( 'Enter email addresses separated by commas. For example: example1@mail.com, example2@mail.com', 'email' ); ?>
	</p>
	<p id="email-validation-message" style="color: red; display: none;">
		<?php esc_html_e( 'One or more email addresses are invalid.', 'email' ); ?>
	</p>
	<?php
}

function add_email_validation_script() {
	?>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const textarea = document.querySelector('.email-textarea');
			const validationMessage = document.getElementById('email-validation-message');
			
			if (textarea) {
				textarea.addEventListener('input', function () {
					const emails = textarea.value.split(',').map(email => email.trim());
					const isValid = emails.every(email => email === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email));
					validationMessage.style.display = isValid ? 'none' : 'block';
				});
			}
		});
	</script>
	<?php
}
add_action('admin_footer', 'add_email_validation_script');

function email_options_page() {
	add_menu_page(
		'Email',
		'Email Options',
		'manage_options',
		'email',
		'email_options_page_html'
	);
}

add_action( 'admin_menu', 'email_options_page' );

function email_options_page_html() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['settings-updated'] ) ) {
		add_settings_error( 'email_messages', 'email_message', __( 'Settings Saved', 'email' ), 'updated' );
	}

	settings_errors( 'email_messages' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'email' );
			do_settings_sections( 'email' );
			submit_button( 'Save Settings' );
			?>
		</form>
	</div>
	<?php
}