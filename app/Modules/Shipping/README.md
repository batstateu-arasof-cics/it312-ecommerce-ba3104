# Shipping & Tracking

> **BA 3104 · Group 9** — Shipping & Tracking module. Group 9 also owns `app/Modules/Notifications`.

## Implemented

- Shipping fee lookup by exact province, then region, then the ₱150 default.
- `ShippingRateSeeder` includes Batangas, Cavite, Laguna, Rizal, Quezon, and Metro Manila plus region fallback rates.
- `OrderPlaced` creates one `preparing` shipment per order (safe if the event is delivered twice).
- Admin shipment page at `/admin/shipments` accepts courier and tracking number, marks the shipment shipped, and dispatches `OrderShipped`.
- Existing Orders listener updates the order status to `shipped`; Notifications listener emails the customer.
- Customer tracking page at `/orders/{order}/tracking`, restricted to the order owner.
- Admin can mark a shipped parcel as delivered; the order becomes `completed`.
- Feature tests cover rate priority, shipment creation, ownership, admin authorization, and shipping transition.

## Routes

| Route | Access | Purpose |
| --- | --- | --- |
| `GET /orders/{order}/tracking` | Signed-in owner | View shipment status and tracking number |
| `GET /admin/shipments` | Admin | List shipments and mark parcels shipped/delivered |
| `PATCH /admin/shipments/{shipment}/ship` | Admin | Save courier/tracking and fire `OrderShipped` |
| `PATCH /admin/shipments/{shipment}/deliver` | Admin | Mark shipment delivered and order completed |

## Setup

Run migrations and seed demo data:

```bash
php artisan migrate:fresh --seed
```

To seed rates without resetting the database:

```bash
php artisan db:seed --class=ShippingRateSeeder
```

## Tests

```bash
php artisan test --filter=ShippingFlowTest
```
