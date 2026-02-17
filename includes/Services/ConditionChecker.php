<?php

namespace WEHF\Services;

class ConditionChecker {
	/**
	 * Check if order total reaches configured threshold.
	 *
	 * @param \WC_Order $order Woo order.
	 * @param float      $threshold Minimum total.
	 * @return bool
	 */
	public function is_high_value_order( \WC_Order $order, float $threshold ) : bool {
		return (float) $order->get_total() >= $threshold;
	}
}
