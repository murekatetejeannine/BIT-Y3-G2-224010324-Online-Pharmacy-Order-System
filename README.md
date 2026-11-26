# Online Pharmacy Order Management System

A complete, database-driven pharmacy ordering application built with the technologies taught in Days 1–10 of the Web Programming course: **HTML5, CSS3, vanilla JavaScript, Fetch/AJAX, JSON, Core PHP, PHP sessions/includes, PDO prepared statements, an MVC-inspired folder layout, 3NF MySQL design and transactions**.

No external framework, library, CDN, Node.js package or UI kit is used.

---

## 1. What the system does

### Customers
- Register, log in, log out and edit their profile/password.
- Browse and filter the medicine catalogue; use live Fetch-based search.
- Add medicines to a session cart, change quantities and remove items.
- Check out with a saved or new delivery address.
- View order history, itemised order details and a full status timeline.
- Upload a prescription for prescription medicines.
- Cancel an eligible order; reserved stock is restored exactly once.

### Pharmacists
- Log in to a protected dashboard with live database statistics.
- Create, read, update, deactivate and safely delete medicines.
- View all orders, filter/search them and open full order details.
- Review prescriptions (start verification, approve or reject with a reason).
- Move orders through a guarded workflow; dispatch is blocked until every required prescription is approved.
- View registered customers, their orders and saved addresses.

---

## 2. Course concept mapping

| Course day | Concepts used in this project |
|---|---|
| Day 1–2 | HTML5 structure, semantic elements, forms, CSS3, responsive layout, custom properties |
| Day 3 | DOM scripting, validation, modals, Fetch/AJAX, JSON, debounce |
| Day 4 | PHP syntax, `$_POST`/`$_GET`, sessions, includes, XSS escaping with `htmlspecialchars()` |
| Day 5–6 | MySQL, 3NF, PK/FK, indexes, PDO, prepared statements, transactions |
| Day 7 | Full CRUD, Post-Redirect-Get, flash messages, safe soft/hard delete |
| Day 8 | MVC-inspired separation: `public/`, `app/controllers`, `app/models`, `views/` |
| Day 9 | Fetch search API, CSRF-protected AJAX-capable forms, JSON responses |
| Day 10 | Testing, security review, documentation, demonstration script |

---

## 3. Folder structure

```text
online-pharmacy/
├── app/
│   ├── bootstrap.php              # shared bootstrap, session and includes
│   ├── config/database.php        # PDO singleton
│   ├── controllers/               # request handling and redirects
│   ├── helpers/                   # auth, CSRF, validation, shared functions
│   ├── middleware/RoleMiddleware.php
│   └── models/                    # all database access
├── database/
│   ├── schema.sql                 # creates the 3NF database
│   └── seed.sql                   # demo users, medicines, orders, history
├── docs/
│   ├── DATABASE.md                # schema and normalization documentation
│   └── DEMO_SCRIPT.md             # 2–3 minute demonstration script
├── public/                        # ONLY folder exposed to the web server
│   ├── assets/css/style.css
│   ├── assets/js/{main,validation,search,cart}.js
│   ├── customer/                  # protected customer dashboard
│   ├── pharmacist/                # protected pharmacist pages
│   └── *.php                      # public entry pages + POST routers
├── storage/                       # private, outside web root
│   ├── logs/app.log
│   └── prescriptions/             # uploaded documents, served by PHP only
├── tests/test_plan.md
├── index.php                   # redirects the project root to public/
├── .htaccess                   # no directory listing at the project root
├── DEVELOPMENT_CHECKLIST.md
└── README.md
```

`app/`, `database/`, `views/` and `storage/` are deliberately outside `public/` and each has an `.htaccess` denying direct HTTP access; PHP includes still work normally.

---

## 4. Installation (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP.
2. Import the files **in this order**:
   ```text
   database/schema.sql
   database/seed.sql
   ```
   In phpMyAdmin, or with MySQL CLI:
   ```powershell
   & C:\xampp\mysql\bin\mysql.exe -u root -e "SOURCE C:/xampp/htdocs/online-pharmacy/database/schema.sql; SOURCE C:/xampp/htdocs/online-pharmacy/database/seed.sql;"
   ```
3. Open the application (either URL works):
   ```text
   http://localhost/online-pharmacy/          (redirects to public/)
   http://localhost/online-pharmacy/public/
   ```
4. Links and assets use a base URL that is detected automatically from the request in `app/bootstrap.php`, so the application keeps working if the folder is moved again. In a non-standard setup you can set the `APP_BASE_URL` environment variable (for example `/online-pharmacy/public`) to override detection.

### Demo accounts

| Role | Email | Password |
|---|---|---|
| Pharmacist | `pharmacist@medicare.rw` | `pharm123` |
| Customer | `john@example.com` | `cust123` |
| Customer | `mary@example.com` | `cust123` |
| Customer | `peter@example.com` | `cust123` |
| Customer | `alice@example.com` | `cust123` |

Public registration always creates a **customer**. Pharmacist accounts are created only by the seed file.

---

## 5. Security implementation

- **Passwords:** bcrypt via `password_hash(..., PASSWORD_BCRYPT, ['cost' => 12])`, verified with `password_verify()`.
- **Session hardening:** `httponly`, `SameSite=Lax`, secure flag when HTTPS is used, and `session_regenerate_id(true)` on login.
- **CSRF:** every state-changing form includes a hidden token; POST routers call `require_csrf()`. Fetch requests can also send the token in `X-CSRF-Token`.
- **SQL injection:** all variable values go through PDO prepared statements. No user value is concatenated into SQL except validated integer placeholders counted from a fixed cart size.
- **XSS:** every dynamic value is escaped with `e()` (`htmlspecialchars` with `ENT_QUOTES`).
- **Authorization:** `require_customer()` / `require_pharmacist()` run on every protected page and action before any output. Ownership is also checked in the model layer (`findOwned`, `findForCustomer`).
- **Uploads:** PDF/JPG/PNG only, 2 MB maximum, MIME checked with `finfo`, renamed to a generated safe filename, stored in `storage/prescriptions/` outside the web root, and served only through an authorized PHP script.
- **Stock safety:** checkout is a single transaction with row locking and conditional stock updates. Cancellation/rejection restores stock only when `stock_reserved = 1`, then flips it to `0` in the same transaction.
- **Errors:** display errors are off; details are logged to `storage/logs/app.log`.

---

## 6. Testing already executed

Run the full plan in `tests/test_plan.md`.

Executed on **17 November 2026** against PHP 8.4.27, Apache (XAMPP) and MariaDB 10.1.13:

| Test activity | Result |
|---|---|
| `php -l` on every PHP file | No syntax errors |
| `schema.sql` + `seed.sql` import | 5 users, 12 medicines, 6 orders, 3 prescriptions, 18 history rows |
| Backend model smoke (CLI) | Checkout, stock deduction, transitions, prescription guard, exactly-once stock restore — all passed |
| Web integration smoke (24 HTTP checks) | All passed, including role blocking and real dashboard/catalogue/order data |
| Action smoke (18 HTTP checks) | All passed, including CSRF rejection, registration, address/profile updates, checkout, cancellation, upload/download authorization, prescription review and inventory CRUD |
| Application log after final fixes | Empty |

To repeat the smoke tests, import a clean database first and then run the scripts from `C:\Users\USER\AppData\Local\Temp\opencode\` (they are temporary working files, not part of the deliverable).

---

## 7. Quick demonstration

See `docs/DEMO_SCRIPT.md` for a timed 2–3 minute walkthrough.

---

## 8. Design decisions

- **Cart contents:** only medicine IDs and quantities live in `$_SESSION['cart']`. Names, prices and stock are always read from MySQL, so a user cannot tamper with totals.
- **Medicine deletion:** medicines referenced by `order_items` are soft-deactivated to preserve order history; unused medicines may be hard-deleted.
- **Delivery address:** saved addresses are managed separately; each order stores a one-line historical snapshot so later address edits do not change old orders.
- **Prescription workflow:** a prescription order starts as `awaiting_prescription`; it cannot become `approved` or `dispatched` until all its prescriptions are approved.
- **No payment gateway:** this is an order-management project, not a payment processor.

---

## 9. Requirements covered

- Two roles with protected dashboards and server-side authorization.
- Registration, login, logout, profile and address management.
- Medicine catalogue, live search, details, full CRUD and inventory.
- Session cart, transactional checkout and real-time stock handling.
- Order history, details, timeline and controlled cancellation.
- Prescription upload, private storage and pharmacist verification.
- Fetch/JSON live search with debounce.
- CSRF on all state-changing requests.
- Seven 3NF tables with PKs, FKs, constraints and indexes.
- Complete documentation and an executed test plan.
