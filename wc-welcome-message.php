<?php
/*
Plugin Name: WC Welcome Message
Description: Adds custom WooCommerce welcome messages based on URL query parameters
Version: 1.0.0
Author: Silvano Emanuel Roqués
Author URI: http://lode.uno
Text Domain: wc-welcome-message
Domain Path: /languages
License: GPLv2 or later
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function wcwm_load_textdomain() {
    load_plugin_textdomain(
        'wc-welcome-message',
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages'
    );
}
add_action( 'plugins_loaded', 'wcwm_load_textdomain' );

function wcwm_show_welcome_message() {
	if(!empty($_GET)) {
		if(isset( $_GET['new_user'])){
			$message = sprintf(
					__('¡Bienvenido! Ya puede comenzar a comprar en <span style="font-weight:bold;">%s</span>', 
						'wc-welcome-message' ), 
					esc_html(get_bloginfo('name'))
			);
			wc_add_notice(
				wp_kses_post(
					apply_filters('wcwm_new_user_message', $message)
				)
			);
		} elseif(isset($_GET['welcome'])){
			$user = wp_get_current_user();
			if($user->exists()) {
				$message = sprintf(
					__('¡Nos alegra verte de nuevo, <span style="font-weight:bold;">%s</span>!', 
						'wc-welcome-message'),
					esc_html($user->get("first_name"))
				);
				wc_add_notice(
					wp_kses_post(
						apply_filters('wcwm_returning_user_message', $message)
					), 
					'success'
				);
			}
		}
	}
}

add_action('wp_loaded', 'wcwm_show_welcome_message');
