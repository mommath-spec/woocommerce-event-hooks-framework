<?php

namespace WEHF\Interfaces;

interface EventInterface {
	/**
	 * Build event instance from WooCommerce order ID.
	 *
	 * @param int $order_id Order ID.
	 * @return self|null
	 */
	public static function from_order_id( int $order_id );

	/**
	 * Event machine-readable name.
	 *
	 * @return string
	 */
	public function get_name() : string;

	/**
	 * Order ID linked to event.
	 *
	 * @return int
	 */
	public function get_order_id() : int;

	/**
	 * Event payload.
	 *
	 * @return array<string,mixed>
	 */
	public function to_array() : array;
}
