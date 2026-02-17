<?php

namespace WEHF\Handlers;

use WEHF\Interfaces\EventInterface;
use WEHF\Interfaces\HandlerInterface;

class WebhookHandler implements HandlerInterface {
	/** @var string */
	private $webhook_url;

	/** @var string */
	private $secret;

	/**
	 * @param string $webhook_url Endpoint URL.
	 * @param string $secret Shared secret.
	 */
	public function __construct( string $webhook_url, string $secret = '' ) {
		$this->webhook_url = $webhook_url;
		$this->secret      = $secret;
	}

	public function handle( EventInterface $event ) : void {
		if ( empty( $this->webhook_url ) ) {
			return;
		}

		$body = wp_json_encode( $event->to_array() );
		$args = [
			'timeout' => 8,
			'headers' => [
				'Content-Type' => 'application/json',
				'X-WEHF-Secret' => $this->secret,
			],
			'body' => $body,
		];

		$response = wp_remote_post( $this->webhook_url, $args );

		if ( is_wp_error( $response ) ) {
			$this->log_error( 'Webhook failed: ' . $response->get_error_message() );
			$this->retry_once( $args );
		}
	}

	/**
	 * @param array<string,mixed> $args Request args.
	 * @return void
	 */
	private function retry_once( array $args ) : void {
		$response = wp_remote_post( $this->webhook_url, $args );

		if ( is_wp_error( $response ) ) {
			$this->log_error( 'Webhook retry failed: ' . $response->get_error_message() );
		}
	}

	/**
	 * @param string $message Error message.
	 * @return void
	 */
	private function log_error( string $message ) : void {
		if ( function_exists( 'wc_get_logger' ) ) {
			$logger = wc_get_logger();
			$logger->error( $message, [ 'source' => 'wehf' ] );
			return;
		}

		error_log( $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
	}
}
