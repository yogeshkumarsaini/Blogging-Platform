# PHP Blogging Platform

A complete Blogging Platform built with PHP, MySQL, Bootstrap 5, and SEO-Friendly URLs.

---

# 🚀 Features

## 👤 Authentication
- User Registration
- User Login
- Logout System
- Password Hashing
- Session Management

## 📝 Blog Management
- Add Blog Posts
- Edit Blog Posts
- Delete Blog Posts
- Upload Featured Images

## 📂 Categories
- Add Categories
- Manage Categories
- Category-wise Posts

## 💬 Comments System
- Add Comments
- View Comments
- Admin Comment Management

## 🔍 SEO Features
- SEO Friendly URLs
- Slug Generation
- Clean URL Structure

## 🎨 UI
- Bootstrap 5 Design
- Responsive Layout
- Modern Admin Dashboard

---

# 📁 Project Structure

```txt
blog-platform/
│
├── admin/
│   ├── dashboard.php
│   ├── add-post.php
│   ├── edit-post.php
│   ├── delete-post.php
│   ├── posts.php
│   ├── categories.php
│   ├── comments.php
│   └── logout.php
│
├── includes/
│   ├── db.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
│
├── uploads/
├── assets/
│   └── style.css
│
├── index.php
├── post.php
├── category.php
├── login.php
├── register.php
├── logout.php
└── database.sql
```
---

# ⚙️ Installation Guide
Step 1: Download Project

Download or clone the project folder.

Step 2: Move Project

Copy project folder into:
```
xampp/htdocs/
```
Example:
```
xampp/htdocs/blog-platform
```
Step 3: Start XAMPP

Start:

Apache
MySQL
Step 4: Create Database

Open phpMyAdmin:
```
http://localhost/phpmyadmin
```
Create database:
```
CREATE DATABASE blog_platform;
```
Step 5: Import Database

Import the database.sql file.
---

# 🗄️ Database Tables
## users
```
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
## categories
```
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    slug VARCHAR(100) UNIQUE
);
```
## posts
```
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    category_id INT,
    title VARCHAR(255),
    slug VARCHAR(255) UNIQUE,
    content TEXT,
    image VARCHAR(255),
    status ENUM('draft','published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
## comments
```
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT,
    user_name VARCHAR(100),
    comment TEXT,
    status ENUM('pending','approved') DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
---
# 🔧 Database Configuration

Open:
```
includes/db.php
```
Update credentials:
```
<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "blog_platform"
);

if(!$conn){
    die("Database Connection Failed");
}
?>
```
---
# ▶️ Run Project

Open browser:
```
http://localhost/blog-platform/
```
---
# 🔐 Admin Login

First register a user:
```
http://localhost/blog-platform/register.php
```
Then login:
```
http://localhost/blog-platform/login.php
```
---

# 🔍 SEO Friendly URLs

Example URL:
```
http://localhost/blog-platform/blog/php-tutorial
```
