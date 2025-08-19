<?php 
require get_theme_file_path('/inc/form-submit.php');
require get_theme_file_path('/inc/new-lead-plugin.php');
function register_scripts () {
    wp_enqueue_style('main-style', get_theme_file_uri( '/build/index.css'), [], null);
    wp_enqueue_script('main-script', get_theme_file_uri('/src/index.js'), ['jquery'], false, ['in_footer' => true]);

    wp_localize_script('main-script', 'jsData', [
        'root_url' => get_site_url(),
        'nonce' => wp_create_nonce('wp_rest'),
    ]);
}

function smtp_phpmailer_init( $phpmailer ){
	$phpmailer->IsSMTP();

	$phpmailer->CharSet    = 'UTF-8';

	$phpmailer->Host       = 'sandbox.smtp.mailtrap.io';
	$phpmailer->Username   = '26b52b7221551c';
	$phpmailer->Password   = '17c8fc736da34a';
	$phpmailer->SMTPAuth   = true;

	$phpmailer->Port       = 2525;

	$phpmailer->isHTML( true );
}

add_action('wp_enqueue_scripts', 'register_scripts');
add_action( 'phpmailer_init', 'smtp_phpmailer_init' );
