<?php

namespace WEHF\Events;

use WEHF\Interfaces\EventInterface;

class OrderPlacedEvent implements EventInterface {
	/** @var \WC_Order */
	protected $order;

	/**
	 * @param \WC_Order $order Woo order.
	 */
	public function __construct( \WC_Order $order ) {
		$this->order = $order;
	}

	public static function from_order_id( int $order_id ) {
		$order = wc_get_order( $order_id );

		if ( ! $order instanceof \WC_Order ) {
			return null;
		}

		return new static( $order );
	}

	public function get_name() : string {
		return 'order_placed';
	}

	public function get_order_id() : int {
		return (int) $this->order->get_id();
	}

	public function to_array() : array {
		return [
			'event'       => $this->get_name(),
			'order_id'    => $this->get_order_id(),
			'order_total' => (float) $this->order->get_total(),
			'currency'    => (string) $this->order->get_currency(),
			'customer_id' => (int) $this->order->get_customer_id(),
			'items_count' => (int) $this->order->get_item_count(),
			'email'       => (string) $this->order->get_billing_email(),
			'status'      => (string) $this->order->get_status(),
		];
	}
}
