<?php

namespace WEHF;

use WEHF\Admin\Admin_Settings;
use WEHF\Events\HighValueOrderEvent;
use WEHF\Events\OrderPaidEvent;
use WEHF\Events\OrderPlacedEvent;
use WEHF\Handlers\EmailHandler;
use WEHF\Handlers\WebhookHandler;
use WEHF\Services\ConditionChecker;
use WEHF\Services\EventDispatcher;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Plugin {
	/** @var Plugin|null */
	private static $instance = null;

	/** @var ConditionChecker */
	private $conditions;

	/**
	 * @return Plugin
	 */
	public static function instance() : Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		$this->conditions = new ConditionChecker();
		$this->define_constants();
		$this->load_dependencies();
		$this->register_hooks();
	}

	private function define_constants() : void {
		$plugin_file = dirname( __DIR__ ) . '/woocommerce-event-hooks-framework.php';

		define( 'WEHF_VERSION', '0.1.0' );
		define( 'WEHF_TEXT_DOMAIN', 'woocommerce-event-hooks-framework' );
		define( 'WEHF_PLUGIN_FILE', $plugin_file );
	}

	private function load_dependencies() : void {
		require_once __DIR__ . '/Interfaces/EventInterface.php';
		require_once __DIR__ . '/Interfaces/HandlerInterface.php';
		require_once __DIR__ . '/Events/OrderPlacedEvent.php';
		require_once __DIR__ . '/Events/OrderPaidEvent.php';
		require_once __DIR__ . '/Events/HighValueOrderEvent.php';
		require_once __DIR__ . '/Handlers/EmailHandler.php';
		require_once __DIR__ . '/Handlers/WebhookHandler.php';
		require_once __DIR__ . '/Services/EventDispatcher.php';
		require_once __DIR__ . '/Services/ConditionChecker.php';
		require_once dirname( __DIR__ ) . '/admin/class-wehf-admin-settings.php';
	}

	private function register_hooks() : void {
		add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
		add_action( 'woocommerce_thankyou', [ $this, 'on_order_placed' ] );
		add_action( 'woocommerce_order_status_completed', [ $this, 'on_order_completed' ] );

		if ( is_admin() ) {
			( new Admin_Settings() )->register();
		}
	}

	public function load_textdomain() : void {
		load_plugin_textdomain( WEHF_TEXT_DOMAIN, false, dirname( plugin_basename( WEHF_PLUGIN_FILE ) ) . '/languages' );
	}

	/**
	 * @param int $order_id Woo order ID.
	 * @return void
	 */
	public function on_order_placed( int $order_id ) : void {
		$event = OrderPlacedEvent::from_order_id( $order_id );
		if ( ! $event ) {
			return;
		}

		$dispatcher = $this->build_dispatcher();
		$dispatcher->dispatch( $event );
	}

	/**
	 * @param int $order_id Woo order ID.
	 * @return void
	 */
	public function on_order_completed( int $order_id ) : void {
		$dispatcher = $this->build_dispatcher();

		$paid_event = OrderPaidEvent::from_order_id( $order_id );
		if ( $paid_event ) {
			$dispatcher->dispatch( $paid_event );
		}

		$high_value_event = HighValueOrderEvent::from_order_id( $order_id );
		if ( ! $high_value_event ) {
			return;
		}

		$settings = $this->get_settings();
		$order    = wc_get_order( $order_id );

		if ( ! $order instanceof \WC_Order ) {
			return;
		}

		$threshold = (float) $settings['high_value_threshold'];
		if ( $this->conditions->is_high_value_order( $order, $threshold ) ) {
			$dispatcher->dispatch( $high_value_event );
		}
	}

	/**
	 * @return EventDispatcher
	 */
	private function build_dispatcher() : EventDispatcher {
		$settings   = $this->get_settings();
		$dispatcher = new EventDispatcher();

		if ( ! empty( $settings['email_high_value'] ) ) {
			$dispatcher->register_handler( HighValueOrderEvent::class, new EmailHandler( get_option( 'admin_email' ) ) );
		}

		if ( ! empty( $settings['webhook_completed'] ) ) {
			$dispatcher->register_handler(
				OrderPaidEvent::class,
				new WebhookHandler( (string) $settings['webhook_url'], (string) $settings['webhook_secret'] )
			);
		}

		return $dispatcher;
	}

	/**
	 * @return array<string,mixed>
	 */
	private function get_settings() : array {
		$defaults = [
			'high_value_threshold' => 1000,
			'webhook_url'          => '',
			'webhook_secret'       => '',
			'email_high_value'     => true,
			'webhook_completed'    => false,
		];

		$saved = get_option( 'wehf_settings', [] );
		return wp_parse_args( is_array( $saved ) ? $saved : [], $defaults );
	}
}
