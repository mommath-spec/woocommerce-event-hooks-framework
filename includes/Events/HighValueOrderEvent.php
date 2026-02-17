<?php

namespace WEHF\Events;

class HighValueOrderEvent extends OrderPlacedEvent {
	public function get_name() : string {
		return 'high_value_order';
	}
}
