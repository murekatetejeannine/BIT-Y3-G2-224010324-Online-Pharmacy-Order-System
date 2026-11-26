# Test Plan and Results — Online Pharmacy

## Environment

| Item | Value |
|---|---|
| Date executed | 17 November 2026 |
| Web server | Apache (XAMPP) |
| PHP | 8.4.27 |
| Database | MariaDB 10.1.13, database `online_pharmacy` |
| Application URL | `http://localhost/online-pharmacy/public/` |
| Method | PHP lint, CLI model smoke, HTTP integration requests with cookie sessions and multipart upload |

A clean database was imported with `database/schema.sql` and `database/seed.sql` before the HTTP test runs.

---

## Test cases

| # | Area | Steps | Expected result | Actual result |
|---|---|---|---|---|
| 1 | Syntax | Run `php -l` on every `.php` file | No syntax errors | **Passed** — 73 files checked, no syntax errors |
| 2 | Database | Import `schema.sql` then `seed.sql` | 5 users, 12 medicines, 6 orders, 3 prescriptions, 18 history rows | **Passed** — exact counts verified in MySQL |
| 3 | Public home | GET `index.php` | HTTP 200 and hero text present | **Passed** |
| 4 | Catalogue | GET `medicines.php` | Real medicine names loaded from MySQL | **Passed** — `Paracetamol 500mg` displayed |
| 5 | Medicine details | GET `medicine.php?id=2` | Amoxicillin details and add-to-cart form | **Passed** |
| 6 | AJAX search | GET `search.php?q=para` | Valid JSON containing Paracetamol | **Passed** |
| 7 | Registration | POST `auth-action.php` with `action=register` and valid data | Account created; only `customer` role allowed | **Passed** — new customer row created |
| 8 | Customer login | POST valid `john@example.com` / `cust123` | Redirect to customer dashboard | **Passed** |
| 9 | Pharmacist login | POST valid `pharmacist@medicare.rw` / `pharm123` | Redirect to pharmacist dashboard | **Passed** |
| 10 | CSRF | POST `cart-action.php` without a token | HTTP 403, no cart change | **Passed** |
| 11 | Role protection | Customer GET `pharmacist/dashboard.php` | HTTP 403 access denied | **Passed** |
| 12 | Customer dashboard | GET `customer/dashboard.php` | Real order counts and spend from SQL | **Passed** |
| 13 | Order history | GET `orders.php` | Existing customer orders listed | **Passed** |
| 14 | Order details | GET `order.php?id=1` | Items, delivery address and status timeline | **Passed** |
| 15 | Address book | GET `addresses.php` | Saved address displayed | **Passed** |
| 16 | Profile | GET `profile.php` | Account details displayed | **Passed** |
| 17 | Add to cart | POST `cart-action.php` with medicine ID and quantity | Medicine appears in cart | **Passed** |
| 18 | Checkout page | GET `checkout.php` | Cart summary and saved address select shown | **Passed** |
| 19 | Checkout | POST `order-action.php` with `action=checkout` | New order created, stock deducted, cart cleared | **Passed** — order #7 created and cart empty afterwards |
| 20 | Cancellation | POST `order-action.php` with `action=cancel` and reason | Status `cancelled`, stock restored once | **Passed** — stock returned to 200 and `stock_reserved = 0` |
| 21 | Address create | POST `address-action.php` with valid fields | New address stored for customer | **Passed** |
| 22 | Profile update | POST `profile-action.php` with unchanged valid details | Profile updated successfully | **Passed** |
| 23 | Prescription upload | Customer Mary uploads a valid PDF to order #2 | Success message; new prescription row created | **Passed** |
| 24 | Prescription download | Owner GET `prescription-file.php?id=<new>` | HTTP 200 with PDF bytes | **Passed** |
| 25 | Download authorization | Different customer GET same prescription URL | HTTP 403 | **Passed** |
| 26 | Prescription review | Pharmacist approves both prescriptions on order #2 | Rows marked `approved` | **Passed** |
| 27 | Status workflow | Pharmacist moves order #2 to under verification then approved | Both transitions succeed | **Passed** |
| 28 | Dispatch guard | Move a prescription order forward with unapproved documents | Blocked with explanation | **Passed** in CLI model smoke |
| 29 | Pharmacist dashboard | GET `pharmacist/dashboard.php` | Real SQL-derived statistics displayed | **Passed** |
| 30 | Pharmacist orders | GET `pharmacist/orders.php` and `pharmacist/order.php?id=2` | Filter list and full order detail with audit trail | **Passed** |
| 31 | Prescription queue | GET `pharmacist/prescriptions.php` | Pending/review records displayed without warnings | **Passed** |
| 32 | Inventory CRUD | Pharmacist creates, edits and hard-deletes an unused medicine | All three operations succeed | **Passed** |
| 33 | Inventory safety | Call `Medicine::deleteIfUnused(1)` where medicine #1 is referenced by past order items | Hard delete refused so the controller can soft-deactivate | **Passed** — returned `PROTECTED` |
| 34 | Error logging | Check `storage/logs/app.log` after final test run | Empty log | **Passed** |

---

## Regression review (26 November 2026)

| # | Area | Steps | Expected result | Actual result |
|---|---|---|---|---|
| 35 | Catalogue filters | GET `medicines.php?search=mutuelle+de+sante&requires_prescription=1&availability=out_of_stock` | HTTP 200, "0 medicines found", no server error | **Passed** after fixing duplicate named PDO placeholders in `Medicine::all()` (previously HTTP 500) |
| 36 | Catalogue filter combinations | GET `medicines.php` with `search`, `requires_prescription` and `availability` individually and combined | HTTP 200 and correct result counts | **Passed** |
| 37 | Pharmacist search | GET `pharmacist/customers.php?search=john` and `pharmacist/orders.php?search=john` | HTTP 200 with matching rows | **Passed** after applying the same fix in `User::allCustomers()` and `Order::all()` |
| 38 | Live search API | GET `search.php?q=am` | Valid JSON with matching medicines | **Passed** |

---

## Notes on coverage

- Every state-changing form in the application includes a CSRF field, and every POST router calls the matching controller, which calls `require_csrf()`.
- XSS protection is implemented centrally through `e()` in `app/helpers/functions.php` and is used for all output in views.
- All dashboard numbers come from `Order::stats()`, `Order::customerStats()` and the inventory model counts; there are no hardcoded statistics.
- The temporary smoke-test scripts were kept outside the project directory. The tables above report only checks that were actually executed.
