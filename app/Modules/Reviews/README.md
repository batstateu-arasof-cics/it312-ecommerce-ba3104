# Reviews & Ratings

> [!IMPORTANT]
> **BA 3104 · Group 10** owns this module.

## Team — Group 10
| | |
| --- | --- |
| Group GitHub account | @lang371 |
| Members | 3 (names are in the class tracker) |
| 1 | Kappina Kaluhath Joshua Christian Faith De Abrew Rajapaksa
| 2 | Niño Esguerra |
| 3 | Dale Denver Morales |

## Scope
Star ratings and written reviews on the product page. Only customers who bought the product can review it, once per product. Admins can hide reviews.

## Progress
**Difficulty:** Easy · starter about 25% done

> [!NOTE]
> **Already done in the starter: do not rebuild these.** Read this code first; your work builds on it.
>
> - [x] `reviews` table and `Review` model
> - [x] `getAverageRating()` and the reviews section on the product page
> - [x] Seeded sample reviews; `OrderServiceInterface::hasPurchased()` is ready to use

**Your work: Must items (graded)**
- [x] 1. Review form and `POST /products/{product}/reviews` with validation (rating 1–5)
- [x] 2. Only buyers can review (`hasPurchased`), one review per product
- [x] 3. Admin review list with hide/show (`/admin/reviews`)
- [x] 4. Move the queries out of the partial into the service + feature tests (non-buyer 403, duplicate rejected)

**Your work: Stretch items (bonus, after all Musts)**
- [ ] Edit or delete your own review
- [ ] Star breakdown (how many 5-star, 4-star, ...)

## Interface provided — `App\Contracts\ReviewServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `getAverageRating` | `int $productId` | `?float` | Done |

### Additional service methods (`ReviewService`)
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `getProductSectionData` | `int $productId, ?int $userId` | `array` | Done |
| `hasReviewed` | `int $userId, int $productId` | `bool` | Done |
| `createReview` | `int $userId, int $productId, array $data` | `Review` | Done |
| `getModerationReviews` | none | `Collection<int, Review>` | Done |
| `toggleApproval` | `Review $review` | `Review` | Done |

## Events
- Fires: none
- Listens to: none

## Dependencies used
| Module | Interface / method | Why |
| --- | --- | --- |
| Users team | `auth`, `admin` | Who may post and moderate |
| Catalog team | product page includes the partial | Where reviews show |
| Orders team | `OrderServiceInterface::hasPurchased` | Buyers only |

## Database
| Table | Columns | Migration file |
| --- | --- | --- |
| `reviews` | product_id, user_id, rating, comment, is_approved | `database/migrations/2026_01_02_001200_create_reviews_table.php` |

## Routes
| Method | URI | Action | Middleware | Name |
| --- | --- | --- | --- | --- |
| `POST` | `/products/{product}/reviews` | `ReviewController@store` | `auth` | `reviews.store` |
| `GET` | `/admin/reviews` | `AdminReviewController@index` | `auth`, `admin` | `admin.reviews.index` |
| `PATCH` | `/admin/reviews/{review}/toggle` | `AdminReviewController@toggle` | `auth`, `admin` | `admin.reviews.toggle` |

## Setup and testing
- Manual test: open any seeded product and check the Reviews section
- Automated tests: `php artisan test tests/Feature/Reviews/ReviewTest.php`

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| — | Starter code from instructor | — | Instructor |
| 2026-12 | Review form, `POST /products/{product}/reviews`, and rating/comment validation (Must 1) | #53 | @lang371 |
| 2026-12 | Buyer-only check (`hasPurchased`) and block duplicate reviews per product (Must 2) | #54 | @lang371 |
| 2026-12 | Admin review moderation list with hide/show toggle (Must 3) | #56 | @lang371 |
| 2026-12 | Move review queries into `ReviewService`, add feature tests, update README (Must 4) | #57 | @lang371 |
