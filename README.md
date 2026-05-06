# SmartOS — Smart Order Management System

A PHP-based web application for managing customers, orders, and business insights, with an integrated Machine Learning dashboard powered by `php-ai/php-ml`.

---

## 🚀 Features

- **Authentication** — Secure login and signup with password hashing
- **Customer Management** — Add and manage customer records
- **Order Management** — Create and track orders per customer
- **Reports** — View order and sales summaries
- **ML Dashboard** — AI-powered insights using:
  - **K-Nearest Neighbors (KNN)** — Customer classification (Frequent / Occasional / Rare Buyer)
  - **K-Means Clustering** — Customer segmentation (High / Medium / Low Buyer)
  - **Least Squares Regression** — Reorder prediction and product recommendations
  - Staff insights based on order activity

---

## 🛠️ Tech Stack

| Layer       | Technology              |
|-------------|-------------------------|
| Backend     | PHP (PDO)               |
| Database    | MySQL                   |
| ML Library  | php-ai/php-ml ^0.10     |
| Frontend    | Bootstrap 5, Bootstrap Icons |
| Dependency Manager | Composer         |

---

## ⚙️ Installation & Setup

### Requirements
- PHP 7.4+
- MySQL
- Composer

### Steps

1. **Clone the repository**
```bash
   git clone https://github.com/your-username/smartos.git
   cd smartos
```

2. **Install dependencies**
```bash
   composer install
```

3. **Set up the database**
   - Create a MySQL database
   - Import the provided SQL file:
```bash
     mysql -u your_user -p your_database < database.sql
```

4. **Configure the database connection**
   - Open `config.php` and update with your credentials:
```php
     $host = "your_host";
     $user = "your_db_user";
     $password = "your_db_password";
     $dbname = "your_db_name";
```

5. **Run the project**
   - Deploy on a local server (e.g., XAMPP, Laragon) or a PHP-supported web host
   - Visit `http://localhost/smartos/`

---

## 🔐 Default Login

| Username | Password  |
|----------|-----------|
| admin    | admin123  |

> ⚠️ Change the default password after first login.

---

## 📁 Project Structure# smartos
