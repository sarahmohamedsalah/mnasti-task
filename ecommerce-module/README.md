## iam using Laravel 12

Design Decisions

Service Layer (CartService) used to separate business logic.
DB Transactions ensure atomic checkout & refund.
Session-based cart for simplicity.
OrderItem table supports scalable multi-product orders.
Status-based refund logic prevents double refund.

---

Assumptions

Cash on Delivery only.
No partial refunds.
No concurrency locking (simplified).
No authentication implemented.
No payment gateway integration.

---

Trade-offs

Session cart (not persistent).
No stock locking mechanism.
No multi-user handling.

---

API FLOW EXAMPLE

GET /products
POST /cart/add
GET /cart
POST /checkout
POST /admin/orders/1/refund

---

Setup instructions

composer install
cp .env.example .env
php artisan key:generate
configure database
php artisan migrate --seed
php artisan serve
