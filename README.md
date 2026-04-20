# 🔥 Eato — Online Food Delivery Management System

Eato is a web-based food delivery platform that connects customers with local restaurants. Built with PHP, MySQL, and Bootstrap 5.

---

## 📸 Features

### 👤 Customer Panel
- Register & login
- Browse and search restaurants by name or city
- View restaurant menus with item details and prices
- Add items to cart, update quantities, remove items
- Place orders with Cash on Delivery
- View order history with real-time status tracking
- Cancel pending orders
- Submit star ratings and reviews after delivery

### 🍽️ Restaurant Panel
- Register restaurant (pending admin approval)
- Manage menu — add, edit, delete, hide/show items
- View and manage incoming orders (Accept / Reject)
- Mark accepted orders as Delivered
- Sales reports with date range filter, daily breakdown, revenue stats, and top-selling items

### 🛡️ Admin Panel
- Dashboard with stats — total customers, active restaurants, total orders, pending approvals
- Approve or reject restaurant registrations
- Deactivate / re-activate restaurants
- Manage customer accounts — activate / deactivate
- View recent orders and top-selling items

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, Vanilla JS |
| Backend | PHP 8+ |
| Database | MySQL (via phpMyAdmin) |
| Server | XAMPP (Apache + MySQL) |
| Fonts | Syne, DM Sans (Google Fonts) |

---

## 🚀 Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed (Apache + MySQL)

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/Rabia-Sadiq/-Eato-Online-Food-Delivery-Management-System.git
```
Or download the ZIP and extract it.

**2. Move to XAMPP htdocs**
```
C:\xampp\htdocs\eato\
```

**3. Start XAMPP**
- Open XAMPP Control Panel
- Start **Apache**
- Start **MySQL**

**4. Create the database**
- Go to `http://localhost/phpmyadmin`
- Create a new database named `eato`
- Select the `eato` database
- Go to **Import** tab → select `database.sql` → click **Go**

**5. Configure database connection**

Open `config.php` and verify:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'eato');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**6. Create admin account**

In phpMyAdmin, select the `eato` database, go to the **SQL** tab and run:
```sql
INSERT INTO users (name, email, phone, password_hash, role, status)
VALUES ('Admin', 'admin@eato.com', '0300-0000000',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');
```
This sets the admin password to `password`.

**7. Open in browser**
```
http://localhost/eato
```

---

## 🔑 Default Login

| Role | URL | Email | Password |
|------|-----|-------|----------|
| Admin | `/admin_login.php` | admin@eato.com | password |
| Restaurant | `/restaurant_login.php` | Register first, then admin approves | — |
| Customer | `/customer_login.php` | Register to create account | — |

---

## 📁 Project Structure

```
eato/
├── index.php                  # Landing page
├── config.php                 # DB configuration
├── init.php                   # Session, helpers, PDO setup
├── logout.php
├── database.sql               # Full DB schema
│
├── partials/
│   ├── header.php             # Global navbar + CSS
│   └── footer.php             # Global footer + JS
│
├── customer_login.php
├── customer_register.php
├── customer_dashboard.php     # Browse restaurants
├── restaurant_menu.php        # View menu + add to cart
├── cart.php
├── checkout.php
├── customer_orders.php
├── customer_review.php        # Star rating UI
│
├── restaurant_login.php
├── restaurant_register.php
├── restaurant_dashboard.php   # Order management + stats
├── restaurant_menu_manage.php # Add/edit/delete/toggle items
├── restaurant_reports.php     # Sales reports with date filter
│
├── admin_login.php
├── admin_dashboard.php        # Metrics + recent orders
├── admin_restaurants.php      # Approve/reject/manage restaurants
└── admin_customers.php        # Manage customer accounts
```

---





## 📜 License

This project was developed as part of the CS619 final project requirement at Virtual University of Pakistan. For academic use only.
