# Computer Parts Sales and Inventory System

[![PHP Version](https://img.shields.io/badge/PHP-8.2-blue.svg)](https://www.php.net)
[![Web Server](https://img.shields.io/badge/Apache-2.4-red.svg)](https://httpd.apache.org/)
[![Database](https://img.shields.io/badge/Database-Aiven%20Cloud%20MySQL-orange.svg)](https://aiven.io)
[![Cloud Platform](https://img.shields.io/badge/Deploy-Render-success.svg)](https://render.com)

A web-based **Sales and Inventory Management System** built with PHP and MySQL, modernized for **PHP 8.2**, containerized with **Docker**, and pre-configured for instant deployment on **Render** with **Aiven Cloud MySQL**.

---

## 🚀 Live Deployment & Links

- **Repository**: [https://github.com/abadhbiharisd-98/Computer-Parts-Sales-and-Inventory-System](https://github.com/abadhbiharisd-98/Computer-Parts-Sales-and-Inventory-System)
- **Live Render App URL**: `https://<your-render-service-name>.onrender.com`
- **1-Click Database Setup Tool**: `https://<your-render-service-name>.onrender.com/db_setup.php`
- **Login Page**: `https://<your-render-service-name>.onrender.com/pages/login.php`

---

## 🔑 Default Login Credentials

| Role | Username | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin` | Full Dashboard, Products, Inventory, Reports, Users |
| **Staff / Cashier** | `test` | `test` | Point of Sale (POS) & Transactions |

---

## 🗄️ Aiven Cloud MySQL Environment Variables

Configure these environment variables in your **Render Web Service Settings** (`Environment` tab):

| Variable | Example Value | Description |
| :--- | :--- | :--- |
| `DB_SERVER` | `mysql-xxxx-project.aivencloud.com` | Aiven Cloud MySQL Hostname |
| `DB_PORT` | `26284` | Aiven 5-digit custom MySQL port |
| `DB_NAME` | `defaultdb` *(or `prince`)* | Database Name |
| `DB_USERNAME` | `avnadmin` | Database User |
| `DB_PASSWORD` | `YOUR_AIVEN_PASSWORD` | Database Password |
| `DB_SSL` | `true` | Enforces SSL encryption (required by Aiven) |
| `BASE_URL` | `https://your-service.onrender.com` | *(Optional)* Custom base URL |

> **Note:** If you have an Aiven connection URI (`mysql://avnadmin:pass@host:port/defaultdb?ssl-mode=REQUIRED`), you can also provide it via the `DATABASE_URL` environment variable.

---

## ⚡ Step-by-Step Render Deployment Guide

### 1. Create Web Service on Render
1. Log in to [Render Dashboard](https://dashboard.render.com).
2. Click **New +** &rarr; **Web Service**.
3. Select **Build and deploy from a Git repository**.
4. Connect this GitHub repository: `abadhbiharisd-98/Computer-Parts-Sales-and-Inventory-System`.
5. Configuration:
   - **Name**: `computer-parts-inventory` (or your choice)
   - **Region**: Oregon (US West) or your preferred region
   - **Branch**: `main`
   - **Runtime**: **Docker** (Render automatically picks up `Dockerfile`)
   - **Plan**: Free

### 2. Add Environment Variables
In the **Environment Variables** section on Render, add:
- `DB_SERVER` = *(Your Aiven Host)*
- `DB_PORT` = *(Your Aiven Port, e.g. 26284)*
- `DB_NAME` = `defaultdb`
- `DB_USERNAME` = `avnadmin`
- `DB_PASSWORD` = *(Your Aiven Password)*
- `DB_SSL` = `true`

### 3. Deploy & Run 1-Click Database Installer
1. Click **Create Web Service**.
2. Wait for the Docker build and deployment to finish (Render logs will show `Starting Apache in foreground on port 10000`).
3. Open your live app setup wizard in the browser:
   ```
   https://<your-app>.onrender.com/db_setup.php
   ```
4. Click the green **"1-Click Import Database"** button. This will:
   - Verify connection with Aiven MySQL over SSL.
   - Cleanly import all tables and initial dataset from `prince.sql` (`SET FOREIGN_KEY_CHECKS=0`).
   - Confirm table creation and admin credentials.
5. Click **"Go to Login Page"** or navigate to `https://<your-app>.onrender.com/`.
6. Log in with `admin` / `admin`!

---

## 🛠️ Architecture & Compatibility Upgrades

### 1. PHP 8.2 Compatibility
- Replaced legacy static class assignments with constructor initialization (`__construct`).
- Disabled fatal `mysqli_sql_exception` triggers via `mysqli_report(MYSQLI_REPORT_OFF)` to keep queries backward compatible.
- Implemented robust `instanceof mysqli_result` and null checks across queries to prevent 500 fatal errors when tables are empty.

### 2. Aiven Cloud SSL & Custom Ports
- Upgraded `includes/connection.php` with `mysqli_init()`, `MYSQLI_CLIENT_SSL`, and automatic SSL detection.
- Full support for 5-digit custom ports (e.g. 26284).

### 3. Render Reverse Proxy & Port 10000 Loop Fixes
- Added `start.sh` to dynamically adapt Apache to Render's `$PORT`.
- Configured Apache:
  - `ServerName localhost`
  - `UseCanonicalName Off`
  - `UseCanonicalPhysicalPort Off`
  - `AllowOverride All`
- Configured `.htaccess` with smart trailing slash and HTTPS rewriting to prevent internal port leakage (`:10000`).
- Implemented direct file routing (`pages/login.php`, `pages/index.php`) at root `index.php`.

---

## 📂 Project Structure

```text
├── Dockerfile                   # Docker image recipe (PHP 8.2 + Apache + Extensions)
├── start.sh                     # Dynamic port binding & Apache reverse proxy fixes
├── render.yaml                  # Render Blueprint definition
├── .htaccess                    # Reverse proxy & trailing slash handling
├── db_setup.php                 # 1-Click Aiven Cloud MySQL Web Installer
├── prince.sql                   # MySQL database dump
├── index.php                    # Direct root router
├── includes/                    # Layout templates & upgraded connection.php
│   ├── connection.php           # Aiven SSL & PHP 8.2 compatible DB connector
│   ├── connection.php.original  # Original file backup
│   ├── sidebar.php
│   ├── topbar.php
│   └── footer.php
├── pages/                       # Application pages & POS
│   ├── login.php                # Authentication page
│   ├── processlogin.php         # Safe login processor
│   ├── index.php                # Admin dashboard
│   ├── pos.php                  # Point of sale interface
│   ├── customer.php             # Customer management
│   ├── employee.php             # Employee management
│   ├── product.php              # Product catalog & stock
│   ├── supplier.php             # Supplier records
│   └── transaction.php          # Sales transactions
└── vendor/, css/, js/, img/     # SB Admin 2 assets & plugins
```

---

## 🔒 Safe Backup Notice
As per engineering standards, all modified original files have safe `.original` backups preserved in place.
