# Demonstration Script (2–3 minutes)

Use a clean imported database and open:

```text
http://localhost/online-pharmacy/public/
```

Have both accounts ready:

- Customer: `john@example.com` / `cust123`
- Pharmacist: `pharmacist@medicare.rw` / `pharm123`

---

## 0:00–0:20 — Home and live search

1. Show the home page and explain that only `public/` is web-accessible.
2. Type **para** in the live search box.
3. Point out that suggestions come from `search.php` using Fetch + JSON and a 250 ms debounce.

**Say:** “The catalogue, totals and dashboards are all read from MySQL; nothing is hardcoded.”

---

## 0:20–0:45 — Customer catalogue and cart

1. Click **Medicines**.
2. Filter by **Prescription = Required** to show `Amoxicillin`.
3. Open `Vitamin C 1000mg`, set quantity to **2**, click **Add to cart**.
4. On the cart page, show that the line total updates as the quantity changes.

**Say:** “The cart stores only IDs and quantities in the session. Prices are read from the database again at checkout.”

---

## 0:45–1:15 — Checkout and real order creation

1. Click **Proceed to checkout**.
2. Choose John’s saved address and click **Place order**.
3. Show the success message and the new order detail page with its items, delivery snapshot and status timeline.

**Say:** “Checkout is one PDO transaction: stock rows are locked, totals are recalculated, stock is deducted and the audit trail is written together.”

---

## 1:15–1:40 — Customer order management

1. Open **Orders** and show the new order in the history table.
2. Cancel the new order with a short reason.
3. Refresh the order detail page and point out the cancelled status and restored stock flag.

**Say:** “Cancellation restores stock exactly once because `stock_reserved` changes from 1 to 0 in the same transaction.”

---

## 1:40–2:10 — Prescription upload (customer Mary)

1. Log out and log in as **mary@example.com / cust123**.
2. Open order **#2** (`awaiting_prescription`).
3. Upload the demo PDF from `storage/prescriptions/demo-prescription.pdf`.
4. Show the uploaded row and the **Download** button.

**Say:** “The file is renamed, validated by MIME type and stored outside the web root. It can only be downloaded by its owner or a pharmacist.”

---

## 2:10–2:40 — Pharmacist dashboard and verification

1. Log out and log in as the pharmacist.
2. Show the dashboard statistics and explain they are SQL aggregates, not hardcoded numbers.
3. Open **Prescription review**, approve the uploaded prescription and the older pending one for order #2.
4. Open order **#2**, change status to **Under Verification**, then **Approved**.
5. Try to move an order with an unapproved prescription to **Dispatched** and show the blocking error.

**Say:** “The workflow is enforced on the server: a prescription order cannot move forward until every document is approved.”

---

## 2:40–3:00 — Inventory CRUD and wrap-up

1. Open **Inventory**, add a test medicine, edit it, then delete it.
2. Explain that medicines used by past orders are deactivated instead of hard-deleted.
3. Show that CSRF tokens are present in forms, passwords are hashed and every protected page checks the role on the server.

**Closing line:** “All concepts come from Days 1–10: HTML/CSS/JS, PHP sessions, PDO prepared statements, normalized MySQL, transactions and testing.”
