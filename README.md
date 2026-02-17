# WooCommerce Event Hooks Framework

Event-driven hooks and handlers framework for WooCommerce orders.  
Provides a clean way to react to events like *order placed*, *order paid* or *high value order* with pluggable handlers (email, webhooks, custom logic).

## Features

- Event classes for common WooCommerce order events (placed, paid, high value).
- Central EventDispatcher to route events to multiple handlers.
- Built-in handlers:
  - EmailHandler (notify admin or staff).
  - WebhookHandler (forward events to external services).
- Simple admin settings to configure thresholds and endpoints.
- Extensible: register your own events and handlers.

## Example use cases

- Notify sales team when an order above a certain value is created.
- Send webhooks to a Laravel backend or CRM when orders are completed.
- Trigger custom automations on specific product/category purchases.

## Planned structure

- `woocommerce-event-hooks-framework.php` – main plugin file.
- `includes/Plugin.php` – bootstrap and hook registration.
- `includes/Events/OrderPlacedEvent.php`
- `includes/Events/OrderPaidEvent.php`
- `includes/Events/HighValueOrderEvent.php`
- `includes/Handlers/EmailHandler.php`
- `includes/Handlers/WebhookHandler.php`
- `includes/Services/EventDispatcher.php`
- `includes/Interfaces/EventInterface.php`
- `includes/Interfaces/HandlerInterface.php`
- `admin/class-wehf-admin-settings.php`
- `admin/views/settings-page.php`

## Roadmap

- [ ] Implement core events (placed, paid, high value).
- [ ] Implement EmailHandler with configurable templates.
- [ ] Implement WebhookHandler with secret and retry.
- [ ] Add basic admin settings page.
- [ ] Add unit tests for EventDispatcher and conditions.

## License

GPL-2.0-or-later
