# WooCommerce Event Hooks Framework

Mini event-driven framework plugin for WooCommerce. It adds a clean event + handler layer on top of native Woo hooks so you can build automations and audit flows without tightly coupling business logic.

## Features

- Event abstraction over WooCommerce order lifecycle hooks.
- Built-in events:
  - `OrderPlacedEvent` (`woocommerce_thankyou`)
  - `OrderPaidEvent` (`woocommerce_order_status_completed`)
  - `HighValueOrderEvent` (when order total reaches threshold)
- Built-in handlers:
  - `EmailHandler` (notify admin)
  - `WebhookHandler` (POST JSON for integrations)
- Settings page under WooCommerce -> Events & Automation.
- Extensible architecture via interfaces and dispatcher.

## Repository structure

- `woocommerce-event-hooks-framework.php` - plugin bootstrap.
- `includes/class-wehf-plugin.php` - main hook wiring.
- `includes/Interfaces/*` - `EventInterface`, `HandlerInterface`.
- `includes/Events/*` - core event classes.
- `includes/Handlers/*` - email + webhook handlers.
- `includes/Services/*` - dispatcher + conditions.
- `admin/*` - settings and view.
- `tests/*` - dispatcher/condition logic tests.

## Installation

1. Copy folder into `wp-content/plugins/woocommerce-event-hooks-framework`.
2. Run `composer install` (optional but recommended for tooling).
3. Activate plugin in WordPress admin.
4. Configure in WooCommerce -> Events & Automation.

## Configuration

Main options:

- High value threshold
- Webhook URL + secret
- Notify admin on high value order (email)
- Send webhook on every completed order

## Extending with custom handler

```php
use WEHF\Interfaces\EventInterface;
use WEHF\Interfaces\HandlerInterface;

class SlackHandler implements HandlerInterface {
    public function handle( EventInterface $event ) : void {
        // Send to Slack API or internal notification bus.
    }
}
```

Then register with dispatcher for a selected event class.

## Use cases

- Send high-value order alerts to account managers.
- Push completed orders to external CRM/BI/Laravel API via webhook.
- Build audit trails and compliance automations.

## Development

```bash
composer install
composer lint
composer test
```

## License

GPL-2.0-or-later
