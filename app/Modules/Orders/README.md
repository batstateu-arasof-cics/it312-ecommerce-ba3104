# Checkout & Orders

> [!IMPORTANT]
> **BA 3104 · Group 6** owns this module.

## Team — Group 6
| | |
| --- | --- |
| Group GitHub account | _not set yet: add it in your first PR_ |
| Members | 4 (names are in the class tracker) |

## Scope
Checkout, order creation from the cart, customer order history and detail, cancellation, and admin order management. **This is the hub module: six teams depend on it.** Keep `OrderServiceInterface` and the order events stable.

## Progress
**Difficulty:** Hard · starter about 40% done

> [!NOTE]
> **Already done in the starter: do not rebuild these.** Read this code first; your work builds on it.
>
> - [x] `Order` and `OrderItem` models, status constants and the allowed `TRANSITIONS` map with `canTransitionTo()`
> - [x] Checkout page and `createFromCart()` (totals, items, clears cart, fires `OrderPlaced`)
> - [x] Customer order history (`/orders`)
> - [x] `hasPurchased()` (used by Reviews team)
> - [x] Listeners `MarkOrderPaid` and `MarkOrderShipped`

**Your work: Must items (graded)**
- [x] 1. Order detail page (`/orders/{order}`): items, totals, address, payment status, tracking from `ShippingServiceInterface`; owner only
- [x] 2. Cancel a pending order (`POST /orders/{order}/cancel`); `updateStatus()` enforces `canTransitionTo()` and fires `OrderCancelled`
- [x] 3. Admin order list with a status dropdown that calls `updateStatus()` (`/admin/orders`)
- [x] 4. Re-check stock for every item before placing the order + feature tests (totals, empty cart, cancel, invalid transition)

**Your work: Stretch items (bonus, after all Musts)**
- [ ] Address picker at checkout (after Users team's address book)
- [ ] Admin order filters by status and date, admin order detail page

## Interface provided — `App\Contracts\OrderServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `createFromCart` | `int $userId, array $checkout` (address_id, voucher_code, payment_method) | `Order` | Done |
| `find` | `int $orderId` | `?Order` with items | Done |
| `updateStatus` | `int $orderId, string $status` | `Order` | Done (throws `InvalidArgumentException` for a change not in `Order::TRANSITIONS`; fires `OrderCancelled` on cancel) |
| `hasPurchased` | `int $userId, int $productId` | `bool` | Done |

## Events
- Fires: `OrderPlaced` (done), `OrderCancelled` (done, from `updateStatus()`)
- Listens to: `PaymentConfirmed` → `MarkOrderPaid` (done), `OrderShipped` → `MarkOrderShipped` (done)

## Dependencies used
| Module | Interface / method | Why |
| --- | --- | --- |
| Users team | `UserServiceInterface::getDefaultAddress` | Shipping address |
| Cart team | `CartServiceInterface::getItems`, `getSubtotal`, `clear` | Build the order |
| Vouchers (unassigned) | `VoucherServiceInterface::apply` | Discount |
| Payments team | `PaymentServiceInterface::createPayment` | Payment record / online checkout |
| Shipping team | `ShippingServiceInterface::getShippingFee` | Shipping fee |
| Catalog team | `CatalogServiceInterface::isAvailable` | Re-check stock for every item before placing the order |
| Shipping team | `ShippingServiceInterface::getTracking` | Tracking on the order detail page |
| Payments team | `Payment` model (read only) | Payment status on the order detail page |

## Database
| Table | Columns | Migration file |
| --- | --- | --- |
| `orders` (core) | user_id, status, subtotal, discount, shipping_fee, total, voucher_code, payment_method, address_id, shipping_address | `database/migrations/2026_01_01_000200_create_orders_tables.php` |
| `order_items` (core) | order_id, product_id, product_name, quantity, unit_price | same file |

## Routes
| Method | URI | Controller@action | Middleware |
| --- | --- | --- | --- |
| GET | `/checkout` | `CheckoutController@show` | auth |
| POST | `/checkout` | `CheckoutController@store` | auth |
| GET | `/orders` | `OrderController@index` | auth |
| GET | `/orders/{order}` | `OrderController@show` (owner only, 403 for others) | auth |
| POST | `/orders/{order}/cancel` | `OrderController@cancel` (owner only, pending orders only) | auth |
| GET | `/admin/orders` | `AdminOrderController@index` | auth, admin |
| PATCH | `/admin/orders/{order}/status` | `AdminOrderController@updateStatus` | auth, admin |

## Setup and testing
- Manual test: add items to the cart, check out with COD, see the order in `/orders` and the stock go down on the product page
- Manual test: open `/orders`, click an order number, see its items, totals, address and payment status
- Manual test: on a pending order click "Cancel order": the status becomes cancelled and the button disappears
- Manual test: log in as `admin@shop.test`, open `/admin/orders`, pick a new status in the dropdown and click Save
- Manual test: put 3 of Sagada Coffee 500g (stock 3) in the cart, lower its stock to 2 from `/admin/inventory` or the database, then place the order: you go back to the cart with "Not enough stock"
- Automated tests: `php artisan test tests/Feature/Orders` (`OrderDetailTest`, `CancelOrderTest`, `AdminOrdersTest`, `CheckoutTest`)

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| | Starter code from instructor | — | Instructor |
| 2026-11-29 | Order detail page `/orders/{order}`, owner only (Must 1) | | Margie M. De Leon |
| 2026-11-29 | Cancel a pending order; `updateStatus()` enforces transitions and fires `OrderCancelled` (Must 2) | | Margie M. De Leon |
| 2026-11-29 | Admin order list `/admin/orders` with a status dropdown (Must 3) | | Margie M. De Leon |
| 2026-11-29 | Re-check stock before placing the order + checkout feature tests (Must 4) | | Margie M. De Leon |
