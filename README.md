
# 🔗 URL Shortener – PHP & MySQL
A simple **URL Shortener** built with **PHP, MySQL, jQuery, and Bootstrap 5**.  
This app lets you shorten long URLs, copy them easily, and track clicks. It also includes a **User Dashboard** to manage all your shortened links.  

## 🚀 Features
- Shorten any long URL into a short 6-character code  
- One-click **copy to clipboard**  
- **Click tracking** (counts how many times each link is visited)  
- **User Dashboard** to view, manage, and delete your own links  
- Responsive **Bootstrap 5 UI**  
- Clean URLs with `.htaccess` (e.g., `https://yoursite.com/abc123`)  

## 📂 Project Structure

project-folder/
│── index.php        # Frontend (form + UI)
│── config.php       # Database connection + table setup
│── shortener.php    # Backend logic (shorten + redirect)
│── script.js        # JavaScript (AJAX + copy functionality)
│── dashboard.php    # User dashboard (manage all links)
│── .htaccess        # Pretty URL rewrite rules
│── README.md        # Documentation

## 🛠 Requirements
- PHP **7.4+** (works with PHP 8+)  
- MySQL / MariaDB  
- Apache server with **mod_rewrite enabled**  
- Modern web browser (Chrome, Firefox, Edge)  


## ⚙️ Installation
1. **Clone or download** this project into your server root:
   git clone https://github.com/yourusername/url-shortener.git

2. **Create Database**

   CREATE DATABASE shortener;

3. **Update Database Config**
   Edit `config.php` with your MySQL details:

   $host = 'localhost';
   $dbname = 'shortener';
   $username = 'root';
   $password = '';

   ✅ On first run, the script automatically creates a table named **`urls`**.

4. **Enable Apache Rewrite (Pretty URLs)**

   * Ensure `mod_rewrite` is enabled:
     a2enmod rewrite
     service apache2 restart

   * Place the provided `.htaccess` in your project root:

apache
     RewriteEngine On
     RewriteCond %{REQUEST_FILENAME} !-f
     RewriteCond %{REQUEST_FILENAME} !-d
     RewriteRule ^([A-Za-z0-9]{6})$ shortener.php?code=$1 [L]

## ▶️ Usage

1. Open the app in your browser:

   http://localhost/project-folder/index.php

2. Paste a long URL (e.g., `https://example.com/some/very/long/path`).

3. Click **Shorten URL** → You’ll get a short link like:

   http://localhost/project-folder/abc123

4. Share the short link anywhere!

   * Visiting it redirects to the original URL
   * Each visit increments the **click count**

## 📊 User Dashboard

The app includes a simple **user dashboard** (IP-based).

1. Visit:

   http://localhost/project-folder/dashboard.php
2. See all the links you’ve created (based on your IP address).
3. Dashboard shows:

   * **Short URL**
   * **Original URL**
   * **Clicks count**
   * **Created date**
   * **Delete option**

⚠️ Since there’s no login system, links are tracked **per IP address**.
If you change network / IP, your dashboard may show empty until you create new links.

## 📊 Database Schema

Table: **`urls`**

| Column       | Type        | Description                      |
| ------------ | ----------- | -------------------------------- |
| id           | INT (PK)    | Auto-increment ID                |
| original_url | TEXT        | The original long URL            |
| short_code   | VARCHAR(10) | Unique short code                |
| created_at   | TIMESTAMP   | Date when URL was created        |
| clicks       | INT         | Number of times link was clicked |
| ip_address   | VARCHAR(45) | Creator's IP address             |


## 🌐 Deployment (Shared Hosting like cPanel/Hostinger)

1. Upload all files (`index.php`, `shortener.php`, `config.php`, `script.js`, `dashboard.php`, `.htaccess`) to your hosting root (`public_html/`).
2. Create a new database from your hosting control panel.
3. Update `config.php` with your hosting database credentials.
4. Make sure `.htaccess` is uploaded — this enables pretty short URLs.
5. Visit your domain and test it!

## 🙌 Credits

* Built with ❤️ using **PHP, MySQL, Bootstrap 5, jQuery**
* Icons by **Font Awesome**

## 📹 For YouTube Subscribers

This project is created for **educational purposes**.
Follow along on my YouTube channel where I explain the code step by step.

👉 Don’t forget to **Like 👍, Comment 💬, and Subscribe 🔔**
