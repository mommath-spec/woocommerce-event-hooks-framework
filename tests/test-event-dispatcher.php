<?php

use PHPUnit\Framework\TestCase;
use WEHF\Interfaces\EventInterface;
use WEHF\Interfaces\HandlerInterface;
use WEHF\Services\EventDispatcher;

require_once __DIR__ . '/../includes/Interfaces/EventInterface.php';
require_once __DIR__ . '/../includes/Interfaces/HandlerInterface.php';
require_once __DIR__ . '/../includes/Services/EventDispatcher.php';

class DummyEvent implements EventInterface {
	public static function from_order_id( int $order_id ) {
		return null;
	}

	public function get_name() : string {
		return 'dummy';
	}

	public function get_order_id() : int {
		return 1;
	}

	public function to_array() : array {
		return [];
	}
}

class SpyHandler implements HandlerInterface {
	/** @var int */
	public $called = 0;

	public function handle( EventInterface $event ) : void {
		$this->called++;
	}
}

class EventDispatcherTest extends TestCase {
	public function test_dispatch_calls_registered_handler() : void {
		$dispatcher = new EventDispatcher();
		$handler    = new SpyHandler();

		$dispatcher->register_handler( DummyEvent::class, $handler );
		$dispatcher->dispatch( new DummyEvent() );

		$this->assertSame( 1, $handler->called );
	}
}
