# Database Documentation — `online_pharmacy`

## 1. Overview

The database uses **InnoDB**, `utf8mb4` and `utf8mb4_unicode_ci`. It contains seven tables designed to **Third Normal Form (3NF)**:

1. `users`
2. `medicines`
3. `orders`
4. `order_items`
5. `prescriptions`
6. `order_status_history`
7. `customer_addresses`

Run `database/schema.sql` first, then `database/seed.sql`.

---

## 2. Entity relationship summary

```text
users (1) ────< orders (many)                [fk_orders_customer]
orders (1) ───< order_items (many)            [fk_items_order]
medicines (1) ─< order_items (many)           [fk_items_medicine]
orders (1) ────< prescriptions (many)         [fk_rx_order]
users (1) ─────< prescriptions (many)         [fk_rx_customer / fk_rx_pharmacist]
orders (1) ────< order_status_history (many)  [fk_history_order]
users (1) ─────< order_status_history (many)  [fk_history_user]
users (1) ─────< customer_addresses (many)    [fk_address_customer]
```

No address columns are duplicated into `orders`; a short historical `delivery_address` snapshot is stored as a single text value so later address edits do not rewrite order history.

---

## 3. Table details

### 3.1 `users`

| Column | Type | Null | Key | Purpose |
|---|---|---|---|---|
| `user_id` | INT UNSIGNED AI | No | PK | Unique account ID |
| `username` | VARCHAR(80) | No | | Display name |
| `email` | VARCHAR(150) | No | UNIQUE | Login identity |
| `password_hash` | VARCHAR(255) | No | | bcrypt hash, never plain text |
| `role` | ENUM('customer','pharmacist') | No | | Authorization role |
| `created_at` | DATETIME | No | | Registration timestamp |

Role is an enum so a public registration cannot create an arbitrary role. The model hardcodes `customer` for self-registration.

---

### 3.2 `medicines`

| Column | Type | Null | Key | Purpose |
|---|---|---|---|---|
| `medicine_id` | INT UNSIGNED AI | No | PK | Catalogue ID |
| `name` | VARCHAR(150) | No | IDX | Searchable medicine name |
| `description` | TEXT | No | | Product information |
| `price` | DECIMAL(10,2) | No | CHECK >= 0 | Current unit price |
| `stock` | INT UNSIGNED | No | CHECK >= 0 | Current inventory |
| `requires_prescription` | TINYINT(1) | No | | Drives prescription workflow |
| `is_active` | TINYINT(1) | No | IDX | Soft-delete flag |
| `created_at` | DATETIME | No | | Created timestamp |
| `updated_at` | DATETIME | No | ON UPDATE | Last change timestamp |

Indexes: `idx_medicines_name`, `idx_medicines_active`.

---

### 3.3 `orders`

| Column | Type | Null | Key | Purpose |
|---|---|---|---|---|
| `order_id` | INT UNSIGNED AI | No | PK | Order header ID |
| `customer_id` | INT UNSIGNED | No | FK, IDX | Ordering user |
| `order_date` | DATETIME | No | IDX | Placement time |
| `status` | ENUM (9 values) | No | IDX | Workflow state |
| `total` | DECIMAL(10,2) | No | CHECK >= 0 | Recalculated at checkout |
| `prescription_required` | TINYINT(1) | No | | Snapshot flag |
| `stock_reserved` | TINYINT(1) | No | | 1 = stock deducted, 0 = restored |
| `delivery_address` | TEXT | Yes | | Historical delivery snapshot |
| `cancel_reason` | TEXT | Yes | | Reason for cancel/reject |
| `updated_at` | DATETIME | No | ON UPDATE | Last change |

Statuses: `pending`, `awaiting_prescription`, `under_verification`, `approved`, `rejected`, `processing`, `dispatched`, `delivered`, `cancelled`.

Indexes: `idx_orders_status`, `idx_orders_customer`, `idx_orders_date`.

---

### 3.4 `order_items`

| Column | Type | Null | Key | Purpose |
|---|---|---|---|---|
| `item_id` | INT UNSIGNED AI | No | PK | Line ID |
| `order_id` | INT UNSIGNED | No | FK, IDX | Parent order |
| `medicine_id` | INT UNSIGNED | No | FK, IDX | Ordered medicine |
| `quantity` | INT UNSIGNED | No | CHECK > 0 | Units ordered |
| `unit_price` | DECIMAL(10,2) | No | CHECK >= 0 | Price snapshot at checkout |

`unit_price` is a snapshot, so changing the catalogue price later never changes old order totals.

---

### 3.5 `prescriptions`

| Column | Type | Null | Key | Purpose |
|---|---|---|---|---|
| `prescription_id` | INT UNSIGNED AI | No | PK | Document ID |
| `order_id` | INT UNSIGNED | No | FK, IDX | Related order |
| `customer_id` | INT UNSIGNED | No | FK | Uploader |
| `file_path` | VARCHAR(255) | No | | Safe generated filename only |
| `original_name` | VARCHAR(255) | No | | Display name |
| `file_type` | VARCHAR(100) | No | | Detected MIME type |
| `verification_status` | ENUM (4 values) | No | IDX | Review state |
| `pharmacist_id` | INT UNSIGNED | Yes | FK SET NULL | Reviewing pharmacist |
| `verification_date` | DATETIME | Yes | | Decision time |
| `rejection_reason` | TEXT | Yes | | Required when rejected |
| `uploaded_at` | DATETIME | No | | Upload time |

Verification statuses: `pending`, `under_verification`, `approved`, `rejected`.

`file_path` never contains an absolute path or user-controlled directory. `Prescription::safePath()` applies `basename()` and an allow-list pattern before serving a file.

---

### 3.6 `order_status_history`

| Column | Type | Null | Key | Purpose |
|---|---|---|---|---|
| `history_id` | INT UNSIGNED AI | No | PK | Audit row ID |
| `order_id` | INT UNSIGNED | No | FK, IDX | Related order |
| `changed_by` | INT UNSIGNED | Yes | FK SET NULL | Actor (customer/pharmacist) |
| `old_status` | VARCHAR(40) | Yes | | Previous status |
| `new_status` | VARCHAR(40) | No | | New status |
| `change_reason` | VARCHAR(255) | Yes | | Optional explanation |
| `changed_at` | DATETIME | No | | Event time |

Rows are never updated or deleted by the application; this is an immutable audit trail.

---

### 3.7 `customer_addresses`

| Column | Type | Null | Key | Purpose |
|---|---|---|---|---|
| `address_id` | INT UNSIGNED AI | No | PK | Address ID |
| `customer_id` | INT UNSIGNED | No | FK, IDX | Owner |
| `recipient_name` | VARCHAR(120) | No | | Recipient |
| `phone` | VARCHAR(30) | No | | Contact number |
| `province`, `district`, `sector` | VARCHAR(80) | No | | Location hierarchy |
| `street_or_address` | VARCHAR(255) | No | | Street details |
| `is_default` | TINYINT(1) | No | | Default flag |
| `created_at` | DATETIME | No | | Created timestamp |

`CustomerAddress::clearDefaults()` guarantees at most one default address per customer.

---

## 4. Normalization notes

- **1NF:** every column is atomic; repeating groups are separate rows.
- **2NF:** every non-key column depends on the whole primary key. Composite-like data was avoided by using single surrogate PKs.
- **3NF:** no transitive dependencies. Customer details stay in `users`, delivery details in `customer_addresses`, medicine details in `medicines`, and order snapshots in `order_items`.
- The `orders.delivery_address` text column is an intentional historical snapshot, not a repeating address attribute.

---

## 5. Transaction rules

### Checkout (`Order::checkout`)
1. Begin a transaction.
2. Lock selected medicine rows with `FOR UPDATE`.
3. Re-read prices, validate stock and compute the total.
4. Insert the order and its items.
5. Deduct stock using `stock = stock - qty WHERE stock >= qty`.
6. Write the initial history entry.
7. Commit, or roll back on any error.

### Cancellation / rejection (`Order::updateStatus`)
1. Lock the order row.
2. Validate the allowed transition.
3. If the new status is `cancelled` or `rejected` and `stock_reserved = 1`, restore each item's stock, set `stock_reserved = 0`, and record the reason.
4. Update the status and write the history entry.
5. Commit, or roll back on any error.

Because `stock_reserved` is flipped in the same transaction, stock can never be restored twice.

---

## 6. Indexes and constraints

- Every table has a primary key.
- All parent-child links have foreign keys with explicit `ON DELETE` / `ON UPDATE` behaviour.
- Email is unique; status, customer, date, medicine name, active flag and prescription status are indexed for the filters used by the application.
- `CHECK` constraints document integer/non-negative rules. MariaDB 10.1 parses but does not fully enforce `CHECK`, so the PHP validation layer is authoritative.

---

## 7. Seed data

The seed creates:

- 1 pharmacist and 4 customers (all bcrypt hashes).
- 12 medicines, including low-stock and out-of-stock examples.
- 4 addresses.
- 6 orders with matching line items.
- 3 prescriptions.
- 18 status-history events.

Demo password for all customers: `cust123`. Pharmacist password: `pharm123`.
