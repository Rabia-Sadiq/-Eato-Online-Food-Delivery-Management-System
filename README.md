Eato - Food Delivery Web App
================================

This is a simple PHP/MySQL web application implementing the **Eato** project:
- Customer panel
- Restaurant owner panel
- Admin panel

### 1. Requirements

- XAMPP (Apache, PHP, MySQL)
- PHP 7.4+ (or any modern version supported by XAMPP)
- MySQL (via phpMyAdmin)

### 2. Installation

1. Copy the project folder `eato` into your XAMPP `htdocs` directory.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open `phpMyAdmin` and:
   - Create a database named `eato_db`.
   - Import the file `database.sql` from this project into `eato_db`.
4. Update the database credentials in `config.php` if needed.

### 3. Application URLs (default)

- Customer:
  - Registration: `http://localhost/eato/customer_register.php`
  - Login: `http://localhost/eato/customer_login.php`
  - Dashboard / Browse Restaurants: `http://localhost/eato/customer_dashboard.php`
- Restaurant Owner:
  - Registration: `http://localhost/eato/restaurant_register.php`
  - Login: `http://localhost/eato/restaurant_login.php`
- Admin:
  - Login: `http://localhost/eato/admin_login.php`

You can change these routes as you wish, but the provided structure covers all required test cases from your design document.

### 4. Default Admin User

After importing `database.sql`, you will have one default admin user:

- Email: `admin@eato.local`
- Password: `admin123`

You can change this later from the database.

### 5. Structure (high level)

- `config.php` – database connection and basic config.
- `init.php` – session start and common includes.
- `partials/` – shared header, footer, and navigation.
- Customer:
  - `customer_register.php`
  - `customer_login.php`
  - `customer_dashboard.php` (browse restaurants by location)
  - `restaurant_menu.php` (view menu, add to cart)
  - `cart.php` (view/update/remove items)
  - `checkout.php` (place order – Cash on Delivery)
  - `customer_orders.php` (order history, cancel pending orders)
  - `customer_review.php` (submit reviews)
- Restaurant owner:
  - `restaurant_register.php`
  - `restaurant_login.php`
  - `restaurant_dashboard.php` (view new orders, accept/reject/mark delivered)
  - `restaurant_menu_manage.php` (add/edit/delete menu items)
  - `restaurant_reports.php` (sales reports)
- Admin:
  - `admin_login.php`
  - `admin_dashboard.php`
  - `admin_restaurants.php` (approve/reject/deactivate restaurants)
  - `admin_customers.php` (deactivate customers)

### 6. Styling

All pages use **Bootstrap 5** from CDN (no extra installation needed). You can customize the look-and-feel later.

