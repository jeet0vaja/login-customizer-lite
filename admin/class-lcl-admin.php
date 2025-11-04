<?php
/**
 * Admin Class for Login Customizer Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class LCL_Admin {

	private $option_name = 'lcl_settings';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
	}

	/**
	 * Add plugin settings page
	 */
	public function add_menu_page() {
		add_menu_page(
			__( 'Login Customizer Lite', 'login-customizer-lite' ),
			__( 'Login Customizer', 'login-customizer-lite' ),
			'manage_options',
			'login-customizer-lite',
			array( $this, 'settings_page' ),
			'dashicons-admin-customizer',
			81
		);
	}

	/**
	 * Register plugin settings with sanitization
	 */
	public function register_settings() {
		register_setting(
			'lcl_settings_group',
			$this->option_name,
			array(
				'sanitize_callback' => array( $this, 'sanitize_settings' )
			)
		);
	}

	/**
	 * Sanitize each field before saving
	 */
	public function sanitize_settings( $settings ) {

		$sanitized = array();

		if ( isset( $settings['logo'] ) ) {
			$sanitized['logo'] = esc_url_raw( $settings['logo'] );
		}

		if ( isset( $settings['bg_color'] ) ) {
			$sanitized['bg_color'] = sanitize_hex_color( $settings['bg_color'] );
		}

		if ( isset( $settings['btn_color'] ) ) {
			$sanitized['btn_color'] = sanitize_hex_color( $settings['btn_color'] );
		}

		if ( isset( $settings['bg_image'] ) ) {
			$sanitized['bg_image'] = esc_url_raw( $settings['bg_image'] );
		}

		if ( isset( $settings['form_bg_color'] ) ) {
			$sanitized['form_bg_color'] = sanitize_hex_color( $settings['form_bg_color'] );
		}

		if ( isset( $settings['form_text_color'] ) ) {
			$sanitized['form_text_color'] = sanitize_hex_color( $settings['form_text_color'] );
		}

		$sanitized['hide_remember_me'] = ! empty( $settings['hide_remember_me'] ) ? 1 : 0;
		$sanitized['hide_lost_password'] = ! empty( $settings['hide_lost_password'] ) ? 1 : 0;

		return $sanitized;
	}

	/**
	 * Enqueue admin scripts & styles
	 */
	public function admin_assets( $hook ) {
		if ( $hook !== 'toplevel_page_login-customizer-lite' ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'lcl-admin-css', plugin_dir_url( __FILE__ ) . '../assets/css/lcl-admin.css', array(), '1.0.0' );

		wp_enqueue_media();
		wp_enqueue_script(
			'lcl-admin-js',
			plugin_dir_url( __FILE__ ) . '../assets/js/lcl-admin.js',
			array( 'jquery', 'wp-color-picker' ),
			'1.0.0',
			true
		);
	}

	/**
	 * Render the admin settings page
	 */
	public function settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = get_option( $this->option_name, array() );
		include 'views/settings-page.php';
	}
}
