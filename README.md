# Electronic Shop eCommerce System

A PHP-based eCommerce web application for selling electronic components (Arduino, sensors, etc.). This project was developed as a final exam submission for an Internet Programming course.

## Features

* [cite_start]**User & Admin Panels:** Distinct functionality for customers and administrators[cite: 17, 19].
* [cite_start]**Product Management:** Admin dashboard to Create, Read, Update, and Delete (CRUD) items[cite: 20].
* [cite_start]**Shopping Cart:** Cookie-based shopping cart system allowing users to add items without logging in immediately[cite: 10].
* [cite_start]**Order Processing:** Users can checkout, creating orders in the database with transaction support[cite: 7].
* **Security:**
    * [cite_start]**SQL Injection Prevention:** Uses PDO prepared statements[cite: 23].
    * [cite_start]**XSS Protection:** Output escaping using `htmlspecialchars`[cite: 23].
    * [cite_start]**PRG Pattern:** Implements Post-Redirect-Get to prevent duplicate form submissions[cite: 22].
* [cite_start]**Responsive Design:** Styled with Tailwind CSS for mobile and desktop compatibility[cite: 12].

## Tech Stack

* **Backend:** PHP 8.1+
* **Database:** MySQL
* **Frontend:** HTML5, Tailwind CSS
* **Dependency Management:** Composer

## Installation & Setup

### 1. Prerequisites
* **MAMP/XAMPP** (or any PHP/MySQL environment)
* **Composer** (for installing dependencies)

### 2. Clone & Install Dependencies
Navigate to the project directory in your terminal and run:
```bash
composer install
