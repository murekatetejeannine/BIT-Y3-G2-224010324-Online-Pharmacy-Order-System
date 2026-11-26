-- ============================================================
-- ONLINE PHARMACY ORDER MANAGEMENT SYSTEM
-- database/schema.sql
-- Purpose: create the database and all normalized (3NF) tables.
-- Run this file FIRST in phpMyAdmin, then run seed.sql.
-- ============================================================

CREATE DATABASE IF NOT EXISTS online_pharmacy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE online_pharmacy;

-- Drop children before parents so foreign keys never block a rebuild.
DROP TABLE IF EXISTS order_status_history;
DROP TABLE IF EXISTS prescriptions;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS customer_addresses;
DROP TABLE IF EXISTS medicines;
DROP TABLE IF EXISTS users;

-- ------------------------------------------------------------
-- TABLE 1: users
-- Purpose: accounts for both roles. Public registration can only
-- create 'customer' rows; pharmacist accounts are seeded securely.
-- ------------------------------------------------------------
CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(80)  NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('customer', 'pharmacist') NOT NULL DEFAULT 'customer',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- TABLE 2: medicines
-- Purpose: medicine catalogue and current inventory.
-- is_active allows soft deletion so old orders keep their history.
-- ------------------------------------------------------------
CREATE TABLE medicines (
  medicine_id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name                  VARCHAR(150) NOT NULL,
  description           TEXT NOT NULL,
  price                 DECIMAL(10,2) NOT NULL,
  stock                 INT UNSIGNED NOT NULL DEFAULT 0,
  requires_prescription TINYINT(1) NOT NULL DEFAULT 0,
  is_active             TINYINT(1) NOT NULL DEFAULT 1,
  created_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (medicine_id),
  KEY idx_medicines_name (name),
  KEY idx_medicines_active (is_active),
  CONSTRAINT chk_medicines_price CHECK (price >= 0),
  CONSTRAINT chk_medicines_stock CHECK (stock >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- TABLE 3: orders
-- Purpose: one order header per checkout.
-- stock_reserved = 1 means stock was deducted and not yet restored.
-- It is switched to 0 exactly once when stock is restored.
-- ------------------------------------------------------------
CREATE TABLE orders (
  order_id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id          INT UNSIGNED NOT NULL,
  order_date           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status               ENUM('pending','awaiting_prescription','under_verification',
                            'approved','rejected','processing','dispatched',
                            'delivered','cancelled') NOT NULL DEFAULT 'pending',
  total                DECIMAL(10,2) NOT NULL,
  prescription_required TINYINT(1) NOT NULL DEFAULT 0,
  stock_reserved       TINYINT(1) NOT NULL DEFAULT 1,
  delivery_address     TEXT NULL,
  cancel_reason        TEXT NULL,
  updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (order_id),
  KEY idx_orders_status (status),
  KEY idx_orders_customer (customer_id),
  KEY idx_orders_date (order_date),
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id)
    REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_orders_total CHECK (total >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- TABLE 4: order_items
-- Purpose: each medicine line in an order; unit_price is a snapshot
-- of the price at checkout so history never changes later.
-- ------------------------------------------------------------
CREATE TABLE order_items (
  item_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id    INT UNSIGNED NOT NULL,
  medicine_id INT UNSIGNED NOT NULL,
  quantity    INT UNSIGNED NOT NULL,
  unit_price  DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (item_id),
  KEY idx_order_items_order (order_id),
  KEY idx_order_items_medicine (medicine_id),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id)
    REFERENCES orders(order_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_items_medicine FOREIGN KEY (medicine_id)
    REFERENCES medicines(medicine_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_items_quantity CHECK (quantity > 0),
  CONSTRAINT chk_items_price CHECK (unit_price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- TABLE 5: prescriptions
-- Purpose: one submitted document per review requirement of an order.
-- file_path stores only a safe generated filename, never a full path.
-- ------------------------------------------------------------
CREATE TABLE prescriptions (
  prescription_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id           INT UNSIGNED NOT NULL,
  customer_id        INT UNSIGNED NOT NULL,
  file_path          VARCHAR(255) NOT NULL,
  original_name      VARCHAR(255) NOT NULL,
  file_type          VARCHAR(100) NOT NULL,
  verification_status ENUM('pending','under_verification','approved','rejected')
                      NOT NULL DEFAULT 'pending',
  pharmacist_id      INT UNSIGNED NULL,
  verification_date  DATETIME NULL,
  rejection_reason   TEXT NULL,
  uploaded_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (prescription_id),
  KEY idx_rx_order (order_id),
  KEY idx_rx_status (verification_status),
  CONSTRAINT fk_rx_order FOREIGN KEY (order_id)
    REFERENCES orders(order_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_rx_customer FOREIGN KEY (customer_id)
    REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rx_pharmacist FOREIGN KEY (pharmacist_id)
    REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- TABLE 6: order_status_history
-- Purpose: immutable audit trail of every order status change.
-- ------------------------------------------------------------
CREATE TABLE order_status_history (
  history_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id     INT UNSIGNED NOT NULL,
  changed_by   INT UNSIGNED NULL,
  old_status   VARCHAR(40) NULL,
  new_status   VARCHAR(40) NOT NULL,
  change_reason VARCHAR(255) NULL,
  changed_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (history_id),
  KEY idx_history_order (order_id),
  CONSTRAINT fk_history_order FOREIGN KEY (order_id)
    REFERENCES orders(order_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_history_user FOREIGN KEY (changed_by)
    REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- TABLE 7: customer_addresses
-- Purpose: reusable delivery details for a customer (3NF: no address
-- columns duplicated into the orders table).
-- ------------------------------------------------------------
CREATE TABLE customer_addresses (
  address_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id      INT UNSIGNED NOT NULL,
  recipient_name   VARCHAR(120) NOT NULL,
  phone            VARCHAR(30)  NOT NULL,
  province         VARCHAR(80)  NOT NULL,
  district         VARCHAR(80)  NOT NULL,
  sector           VARCHAR(80)  NOT NULL,
  street_or_address VARCHAR(255) NOT NULL,
  is_default       TINYINT(1) NOT NULL DEFAULT 0,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (address_id),
  KEY idx_address_customer (customer_id),
  CONSTRAINT fk_address_customer FOREIGN KEY (customer_id)
    REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
