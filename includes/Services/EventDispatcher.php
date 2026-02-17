<?php

namespace WEHF\Services;

use WEHF\Interfaces\EventInterface;
use WEHF\Interfaces\HandlerInterface;

class EventDispatcher {
	/** @var array<string, HandlerInterface[]> */
	private $handlers = [];

	/**
	 * Register handler for event class.
	 *
	 * @param string           $event_class Event FQCN.
	 * @param HandlerInterface $handler Handler object.
	 * @return void
	 */
	public function register_handler( string $event_class, HandlerInterface $handler ) : void {
		if ( ! isset( $this->handlers[ $event_class ] ) ) {
			$this->handlers[ $event_class ] = [];
		}

		$this->handlers[ $event_class ][] = $handler;
	}

	/**
	 * Dispatch event to assigned handlers.
	 *
	 * @param EventInterface $event Event instance.
	 * @return void
	 */
	public function dispatch( EventInterface $event ) : void {
		$event_class = get_class( $event );

		if ( empty( $this->handlers[ $event_class ] ) ) {
			return;
		}

		foreach ( $this->handlers[ $event_class ] as $handler ) {
			$handler->handle( $event );
		}
	}
}
