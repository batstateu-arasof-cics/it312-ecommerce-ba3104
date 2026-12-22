# Notifications

> **BA 3104 · Group 9** — Notifications module. Group 9 also owns `app/Modules/Shipping`.

## Implemented

- One shared `NotificationMail` Mailable with a Blade email template.
- `OrderPlaced` email includes order number, item names, quantities, line totals, and order total.
- `PaymentConfirmed` receipt, `OrderCancelled` confirmation, and `OrderShipped` tracking email listeners.
- `StockLow` sends an email to every user whose role is `admin`.
- Every send attempt is written to `notification_logs` with `sent` or `failed` status and error details.
- Admin notification-log page with status/template filters and resend for failed notifications.
- Feature tests use `Mail::fake()` for each event.

## Routes

| Route | Access | Purpose |
| --- | --- | --- |
| `GET /admin/notifications` | Admin | View/filter notification logs |
| `POST /admin/notifications/{notificationLog}/resend` | Admin | Retry a failed notification |

## Local email setup

The starter `.env.example` uses `MAIL_MAILER=log`. This is the recommended local setup: messages are written to `storage/logs/laravel.log` and do not reach real customers. For Mailtrap, set `MAIL_MAILER=smtp` and copy the SMTP host, port, username, password, and sender details from your Mailtrap inbox into `.env`.

After changing `.env`, run `php artisan config:clear`.

## Tests

```bash
php artisan test --filter=NotificationEmailsTest
```

## Integration note

The project integration hooks dispatch `OrderCancelled` after an order status is changed to cancelled and dispatch `StockLow` after a stock deduction commits below the configured threshold. Notifications reacts to those events; it does not own the order or inventory workflows.
