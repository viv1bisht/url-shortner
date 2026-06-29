# URL Shortener

## Overview

This project is a Role-Based URL Shortener application developed using Laravel 12. It supports multiple companies, role-based authentication, and URL shortening with access control.

---

# Features

* User Authentication (Laravel Breeze)
* Role-Based Authorization
* Company Management
* Admin Management
* Sales & Manager Management
* URL Shortener
* URL Redirect
* Click Counter
* Edit/Delete Short URLs

---

# Roles

### SuperAdmin

* Manage Companies
* Invite/Create Admin

### Admin

* Invite/Create Sales
* Invite/Create Manager
* Manage URLs for their company

### Sales

* Create Short URLs
* View, Edit and Delete their own URLs

### Manager

* Create Short URLs
* View, Edit and Delete their own URLs

---

# Installation

Clone the repository

```bash
git clone <repository-url>
```

Go to project directory

```bash
cd url-shortener
```

Install dependencies

```bash
composer install
```

Copy environment file

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Configure your database in the `.env` file.

Run migrations and seeders

```bash
php artisan migrate --seed
```

Run the project

```bash
php artisan serve
```

---

# Default Login

### SuperAdmin

Email

```
superadmin@example.com
```

Password

```
password
```

---

# Technologies

* Laravel 12
* PHP
* MySQL
* Laravel Breeze

---

# AI Usage

AI was used only for Laravel syntax clarification and debugging during development.

All application logic, role-based authorization, database design, controllers, routes, and project implementation were completed and verified manually.

---

# Author

Vivek Bisht
