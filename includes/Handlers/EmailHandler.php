<?php

namespace WEHF\Handlers;

use WEHF\Interfaces\EventInterface;
use WEHF\Interfaces\HandlerInterface;

class EmailHandler implements HandlerInterface {
	/** @var string */
	private $target_email;

	/**
	 * @param string $target_email Recipient email.
	 */
	public function __construct( string $target_email ) {
		$this->target_email = $target_email;
	}

	public function handle( EventInterface $event ) : void {
		$payload = $event->to_array();
		$subject = sprintf( '[WEHF] %s (%d)', strtoupper( $event->get_name() ), $event->get_order_id() );
		$message = wp_json_encode( $payload, JSON_PRETTY_PRINT );

		wp_mail( $this->target_email, $subject, (string) $message );
	}
}
