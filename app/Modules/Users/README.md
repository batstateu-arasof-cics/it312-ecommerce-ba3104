# Users & Auth

> [!IMPORTANT]
> **BA 3104 · Group 1** owns this module.

## Team — Group 1
| | |
| --- | --- |
| Group GitHub account | @judielsusel5 |
| Members | 4 (names are in the class tracker) |

## Scope
Registration, login/logout, password reset, roles (customer/admin), profile, and saved addresses. Every other module depends on this one.

## Progress
**Difficulty:** Medium · starter about 25% done

> [!NOTE]
> **Already done in the starter: do not rebuild these.** Read this code first; your work builds on it.
>
> - [x] Login, register, logout
> - [x] `admin` middleware
> - [x] `addresses` table and `Address` model
> - [x] `UserService::find()` and `currentUser()`

**Your work: Must items (graded)**
- [x] 1. Forgot password and reset password pages (table `password_reset_tokens` exists; mail goes to the log)
- [x] 2. Profile page: edit name, email and password
- [x] 3. Address book: list, add, edit, delete, set one default
- [ ] 4. `UserService::getDefaultAddress()` (Orders team and Shipping team need this) + feature tests for login, register and addresses

**Your work: Stretch items (bonus, after all Musts)**
- [ ] Email verification
- [ ] Admin user list with role change

## Interface provided — `App\Contracts\UserServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `find` | `int $id` | `?User` | Done |
| `currentUser` | — | `?User` | Done |
| `getDefaultAddress` | `int $userId` | `?Address` | **To do** (returns null) |

## Events
- Fires: none
- Listens to: none

## Dependencies used
None.

## Database
| Table | Columns | Migration file |
| --- | --- | --- |
| `users` (core) | id, name, email, password, role | `database/migrations/0001_01_01_000000_create_users_table.php` |
| `addresses` | user_id, recipient, phone, street, barangay, city, province, region, postal_code, is_default | `database/migrations/2026_01_02_000100_create_addresses_table.php` |

## Routes
| Method | URI | Controller@action | Middleware |
| --- | --- | --- | --- |
| GET/POST | `/login` | `AuthController@showLogin` / `login` | guest |
| GET/POST | `/register` | `AuthController@showRegister` / `register` | guest |
| POST | `/logout` | `AuthController@logout` | auth |
| GET/POST | `/forgot-password` | `PasswordResetController@showLinkRequestForm` / `sendResetLinkEmail` | guest |
| GET/POST | `/reset-password/{token}` / `/reset-password` | `PasswordResetController@showResetForm` / `reset` | guest |
| GET/PUT | `/account` | `ProfileController@edit` / `update` | auth |
| PUT | `/account/password` | `ProfileController@updatePassword` | auth |
| GET/POST | `/account/addresses` | `AddressController@index` / `store` | auth |
| GET | `/account/addresses/create` | `AddressController@create` | auth |
| GET/PUT/DELETE | `/account/addresses/{address}` (`edit`) | `AddressController@edit` / `update` / `destroy` | auth |
| POST | `/account/addresses/{address}/default` | `AddressController@setDefault` | auth |

## Setup and testing
- Seeded accounts: `admin@shop.test` / `password`, `customer@shop.test` / `password`
- Manual test: register a new account, log out, log in again, open `/admin` as the customer (expect 403)
- Automated tests: `tests/Feature/Users/PasswordResetTest.php`, `tests/Feature/Users/ProfileTest.php`, `tests/Feature/Users/AddressTest.php`

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| | Starter code from instructor | — | Instructor |
| 2026-12-12 | Add forgot password and reset password flow with feature tests | — | @judielsusel5 |
| 2026-12-12 | Add profile page to edit name, email, and password with feature tests | — | @judielsusel5 |
| 2026-12-12 | Add address book CRUD and default address selection with feature tests | — | @judielsusel5 |
