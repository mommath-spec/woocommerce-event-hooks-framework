<?php

use PHPUnit\Framework\TestCase;
use WEHF\Services\ConditionChecker;

require_once __DIR__ . '/../includes/Services/ConditionChecker.php';

if ( ! class_exists( 'WC_Order' ) ) {
	class WC_Order {
		public function get_total() : float {
			return 0.0;
		}
	}
}

class FakeOrder {
	/** @var float */
	private $total;

	public function __construct( float $total ) {
		$this->total = $total;
	}

	public function get_total() : float {
		return $this->total;
	}
}

class ConditionCheckerTest extends TestCase {
	public function test_high_value_condition_returns_true_for_threshold_match() : void {
		$checker = new ConditionChecker();
		$order   = $this->createMock( WC_Order::class );

		$order->method( 'get_total' )->willReturn( 1200.0 );

		$this->assertTrue( $checker->is_high_value_order( $order, 1000.0 ) );
	}

	public function test_high_value_condition_returns_false_below_threshold() : void {
		$checker = new ConditionChecker();
		$order   = $this->createMock( WC_Order::class );

		$order->method( 'get_total' )->willReturn( 99.0 );

		$this->assertFalse( $checker->is_high_value_order( $order, 100.0 ) );
	}
}
