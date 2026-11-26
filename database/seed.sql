-- ============================================================
-- ONLINE PHARMACY ORDER MANAGEMENT SYSTEM
-- database/seed.sql
-- Purpose: realistic demonstration data. Import AFTER schema.sql.
-- All passwords below are bcrypt hashes, never plain text.
--   pharmacist : pharm123
--   customers  : cust123
-- ============================================================

USE online_pharmacy;

-- ------------------------------------------------------------
-- Accounts
-- ------------------------------------------------------------
INSERT INTO users (user_id, username, email, password_hash, role, created_at) VALUES
(1, 'pharmacist', 'pharmacist@medicare.rw',
 '$2y$12$K4erL3j2b1nlWesGt3MsbOegUgD3JyNUmE/C1b48UbSMWJygwF2Zu',
 'pharmacist', '2026-09-01 08:00:00'),
(2, 'johnm', 'john@example.com',
 '$2y$12$hQeSQbZDZWmwLgiAYsWlc.OiiHP4zHuHzlUkgsd5tV4x/VZocReKa',
 'customer', '2026-09-02 09:15:00'),
(3, 'maryn', 'mary@example.com',
 '$2y$12$hQeSQbZDZWmwLgiAYsWlc.OiiHP4zHuHzlUkgsd5tV4x/VZocReKa',
 'customer', '2026-09-03 10:30:00'),
(4, 'peter s', 'peter@example.com',
 '$2y$12$hQeSQbZDZWmwLgiAYsWlc.OiiHP4zHuHzlUkgsd5tV4x/VZocReKa',
 'customer', '2026-09-04 11:45:00'),
(5, 'alicea', 'alice@example.com',
 '$2y$12$hQeSQbZDZWmwLgiAYsWlc.OiiHP4zHuHzlUkgsd5tV4x/VZocReKa',
 'customer', '2026-09-05 14:20:00');

-- ------------------------------------------------------------
-- Medicine catalogue (stock values are the CURRENT stock after
-- the demonstration orders below were placed).
-- ------------------------------------------------------------
INSERT INTO medicines (medicine_id, name, description, price, stock, requires_prescription, is_active) VALUES
(1,  'Paracetamol 500mg',      'Pain relief and reduction of fever. 20-tablet pack.',        5.00,  120, 0, 1),
(2,  'Amoxicillin 500mg',      'Antibiotic capsules for bacterial infections. 21 capsules.',12.50,  45, 1, 1),
(3,  'Vitamin C 1000mg',       'Immune support, effervescent tablets. 30 tablets.',          8.00,  80, 0, 1),
(4,  'Ibuprofen 400mg',        'Anti-inflammatory pain relief. 20 tablets.',                 7.50,   6, 0, 1),
(5,  'Cetirizine 10mg',        'Antihistamine for allergy symptoms. 30 tablets.',            4.50,   0, 0, 1),
(6,  'Omeprazole 20mg',        'Reduces stomach acid. 14 capsules.',                        15.00,  30, 1, 1),
(7,  'Metformin 500mg',        'Blood glucose control for type 2 diabetes. 60 tablets.',     9.75,  55, 1, 1),
(8,  'Aspirin 100mg',          'Low-dose cardiovascular protection. 28 tablets.',            3.25, 200, 0, 1),
(9,  'Loratadine 10mg',        'Non-drowsy allergy relief. 10 tablets.',                     6.00,   4, 0, 1),
(10, 'Insulin Glargine 100 IU','Long-acting insulin injection, 5 pens.',                    45.00,  12, 1, 1),
(11, 'Zinc Supplement 15mg',   'Daily zinc supplement. 60 tablets.',                        11.00,  65, 0, 1),
(12, 'Erythromycin 250mg',     'Antibiotic for respiratory infections. 20 tablets.',        18.00,  20, 1, 1);

-- ------------------------------------------------------------
-- Delivery addresses
-- ------------------------------------------------------------
INSERT INTO customer_addresses (address_id, customer_id, recipient_name, phone, province, district, sector, street_or_address, is_default) VALUES
(1, 2, 'John Mukasa',  '+256700111002', 'Kigali City', 'Gasabo', 'Remera',   'KG 123 St, House 45', 1),
(2, 3, 'Mary Nakato',  '+256700111003', 'Kigali City', 'Nyarugenge', 'Kiyovu', 'Plot 12, Kiyovu Road', 1),
(3, 4, 'Peter Ssemakula','+256700111004','Central',    'Kampala',   'Central', '12 Market Lane', 1),
(4, 5, 'Alice Auma',   '+256700111005', 'Northern',    'Gulu',      'Layibi',  'Main Road, Room 3', 1);

-- ------------------------------------------------------------
-- Orders (totals match the order_items below)
-- ------------------------------------------------------------
INSERT INTO orders (order_id, customer_id, order_date, status, total, prescription_required, stock_reserved, delivery_address, cancel_reason) VALUES
(1, 2, '2026-10-02 09:20:00', 'delivered',            31.00, 0, 0, 'John Mukasa | +256700111002 | KG 123 St, House 45, Remera, Gasabo, Kigali City', NULL),
(2, 3, '2026-10-03 11:05:00', 'awaiting_prescription',12.50, 1, 1, 'Mary Nakato | +256700111003 | Plot 12, Kiyovu Road, Kiyovu, Nyarugenge, Kigali City', NULL),
(3, 2, '2026-10-05 15:40:00', 'dispatched',           25.75, 0, 1, 'John Mukasa | +256700111002 | KG 123 St, House 45, Remera, Gasabo, Kigali City', NULL),
(4, 4, '2026-10-06 08:10:00', 'under_verification',   30.00, 1, 1, 'Peter Ssemakula | +256700111004 | 12 Market Lane, Central, Kampala, Central', NULL),
(5, 5, '2026-10-07 13:25:00', 'approved',              6.00, 0, 1, 'Alice Auma | +256700111005 | Main Road, Room 3, Layibi, Gulu, Northern', NULL),
(6, 3, '2026-10-08 16:55:00', 'cancelled',            45.00, 1, 0, 'Mary Nakato | +256700111003 | Plot 12, Kiyovu Road, Kiyovu, Nyarugenge, Kigali City', 'Customer changed mind before dispatch');

INSERT INTO order_items (item_id, order_id, medicine_id, quantity, unit_price) VALUES
(1, 1, 1, 3,  5.00),
(2, 1, 8, 2,  3.25),
(3, 2, 2, 1, 12.50),
(4, 3, 3, 2,  8.00),
(5, 3, 7, 1,  9.75),
(6, 4, 6, 2, 15.00),
(7, 5, 9, 1,  6.00),
(8, 6, 10,1, 45.00);

-- ------------------------------------------------------------
-- Prescriptions. The file is a small demonstration document kept
-- in storage/prescriptions/ OUTSIDE the public web root.
-- ------------------------------------------------------------
INSERT INTO prescriptions (prescription_id, order_id, customer_id, file_path, original_name, file_type,
                           verification_status, pharmacist_id, verification_date, rejection_reason, uploaded_at) VALUES
(1, 2, 3, 'demo-prescription.pdf', 'prescription-mary.pdf', 'application/pdf',
 'pending', NULL, NULL, NULL, '2026-10-03 11:06:00'),
(2, 4, 4, 'demo-prescription.pdf', 'prescription-peter.pdf', 'application/pdf',
 'under_verification', 1, NULL, NULL, '2026-10-06 08:12:00'),
(3, 6, 3, 'demo-prescription.pdf', 'prescription-mary-old.pdf', 'application/pdf',
 'rejected', 1, '2026-10-08 17:10:00', 'Document was unreadable (demonstration record).', '2026-10-08 16:57:00');

-- ------------------------------------------------------------
-- Status history (audit trail)
-- ------------------------------------------------------------
INSERT INTO order_status_history (history_id, order_id, changed_by, old_status, new_status, change_reason, changed_at) VALUES
(1, 1, 2, NULL, 'pending',    'Order placed',              '2026-10-02 09:20:00'),
(2, 1, 1, 'pending', 'approved', 'Prescription not required','2026-10-02 09:35:00'),
(3, 1, 1, 'approved','processing','Preparation started',   '2026-10-02 10:00:00'),
(4, 1, 1, 'processing','dispatched','Handed to courier',   '2026-10-02 14:00:00'),
(5, 1, 1, 'dispatched','delivered','Delivery confirmed',   '2026-10-03 09:00:00'),
(6, 2, 3, NULL, 'awaiting_prescription', 'Order placed; prescription required', '2026-10-03 11:05:00'),
(7, 3, 2, NULL, 'pending',    'Order placed',              '2026-10-05 15:40:00'),
(8, 3, 1, 'pending','approved','Stock and details verified','2026-10-05 16:00:00'),
(9, 3, 1, 'approved','processing','Preparation started',   '2026-10-06 08:00:00'),
(10,3, 1, 'processing','dispatched','Handed to courier',   '2026-10-06 12:00:00'),
(11,4, 4, NULL, 'awaiting_prescription', 'Order placed; prescription required', '2026-10-06 08:10:00'),
(12,4, 1, 'awaiting_prescription','under_verification','Prescription received', '2026-10-06 08:12:00'),
(13,5, 5, NULL, 'pending',    'Order placed',              '2026-10-07 13:25:00'),
(14,5, 1, 'pending','approved','Verified by pharmacist',   '2026-10-07 14:00:00'),
(15,6, 3, NULL, 'awaiting_prescription', 'Order placed; prescription required', '2026-10-08 16:55:00'),
(16,6, 1, 'awaiting_prescription','under_verification','Prescription received', '2026-10-08 16:57:00'),
(17,6, 1, 'under_verification','rejected','Prescription unreadable', '2026-10-08 17:10:00'),
(18,6, 3, 'rejected','cancelled','Customer cancelled; stock restored', '2026-10-08 17:30:00');
