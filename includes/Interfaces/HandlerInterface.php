<?php

namespace WEHF\Interfaces;

interface HandlerInterface {
	/**
	 * Handle event.
	 *
	 * @param EventInterface $event Event object.
	 * @return void
	 */
	public function handle( EventInterface $event ) : void;
}
