<?php

namespace WEHF\Events;

class OrderPaidEvent extends OrderPlacedEvent {
	public function get_name() : string {
		return 'order_paid';
	}
}
