<?php

namespace WEHF\Events;

use WEHF\Interfaces\EventInterface;

/**
 * Skeleton event for future cart-abandonment detection strategies.
 */
class CartAbandonedEvent implements EventInterface {
	/** @var int */
	private $customer_id;

	/** @var array<string,mixed> */
	private $cart_payload;

	/**
	 * @param int                 $customer_id Customer ID.
	 * @param array<string,mixed> $cart_payload Cart snapshot.
	 */
	public function __construct( int $customer_id, array $cart_payload = [] ) {
		$this->customer_id  = $customer_id;
		$this->cart_payload = $cart_payload;
	}

	public static function from_order_id( int $order_id ) {
		return null;
	}

	public function get_name() : string {
		return 'cart_abandoned';
	}

	public function get_order_id() : int {
		return 0;
	}

	public function to_array() : array {
		return [
			'event'       => $this->get_name(),
			'customer_id' => $this->customer_id,
			'cart'        => $this->cart_payload,
		];
	}
}
