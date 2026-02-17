<?php

namespace WEHF\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Admin_Settings {
	const OPTION_GROUP = 'wehf_settings_group';
	const OPTION_NAME  = 'wehf_settings';

	public function register() : void {
		add_action( 'admin_menu', [ $this, 'add_menu' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
	}

	public function add_menu() : void {
		add_submenu_page(
			'woocommerce',
			__( 'Events & Automation', 'woocommerce-event-hooks-framework' ),
			__( 'Events & Automation', 'woocommerce-event-hooks-framework' ),
			'manage_woocommerce',
			'wehf-settings',
			[ $this, 'render_page' ]
		);
	}

	public function register_settings() : void {
		register_setting( self::OPTION_GROUP, self::OPTION_NAME, [ $this, 'sanitize' ] );
	}

	/**
	 * @param array<string,mixed> $input Input values.
	 * @return array<string,mixed>
	 */
	public function sanitize( array $input ) : array {
		$current = $this->get_settings();

		$current['high_value_threshold'] = max( 0, (float) ( $input['high_value_threshold'] ?? 1000 ) );
		$current['webhook_url']          = esc_url_raw( (string) ( $input['webhook_url'] ?? '' ) );
		$current['webhook_secret']       = sanitize_text_field( (string) ( $input['webhook_secret'] ?? '' ) );
		$current['email_high_value']     = ! empty( $input['email_high_value'] );
		$current['webhook_completed']    = ! empty( $input['webhook_completed'] );

		return $current;
	}

	/**
	 * @return array<string,mixed>
	 */
	public function get_settings() : array {
		$defaults = [
			'high_value_threshold' => 1000,
			'webhook_url'          => '',
			'webhook_secret'       => '',
			'email_high_value'     => true,
			'webhook_completed'    => false,
		];

		$saved = get_option( self::OPTION_NAME, [] );
		return wp_parse_args( is_array( $saved ) ? $saved : [], $defaults );
	}

	public function render_page() : void {
		$settings = $this->get_settings();
		require __DIR__ . '/views/settings-page.php';
	}
}
