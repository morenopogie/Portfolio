# 📁 Portfolio Website — Final Examination

> HTML · CSS · PHP · MySQL | Multi-page portfolio with 12 activities

---

## 🗂️ Project Structure

```
portfolio/
├── index.php                    ← Home page (activity grid)
├── login.php                    ← Activity 12: Login form
├── logout.php                   ← Session destroy
├── members.php                  ← Activity 12: Protected page
├── config.php                   ← DB connection (edit credentials here)
├── setup_admin.php              ← Run ONCE to create admin user, then delete
│
├── html/
│   ├── activity1.php            ← HTML Basics
│   ├── activity2.php            ← Text Exercises
│   ├── activity3.php            ← Text Formatting
│   ├── activity4.php            ← Link Exercises
│   └── activity5.php            ← Image Exercises
│
├── css-activities/
│   ├── activity6.php            ← CSS Margin
│   ├── activity7.php            ← CSS Padding Left
│   ├── activity8.php            ← CSS Outline
│   ├── activity9.php            ← CSS Table Styling
│   └── activity10.php           ← CSS Dimensions
│
├── php/
│   └── activity11.php           ← MySQL CRUD (Student List)
│
├── includes/
│   ├── header.php               ← <head> + CSS link
│   ├── navbar.php               ← Navigation menu (all 12 links)
│   └── footer.php               ← Footer + JS helpers
│
├── assets/
│   ├── css/style.css            ← Main stylesheet
│   └── images/                  ← Put your images here
│
└── sql/
    └── portfolio_db.sql         ← Database setup script
```

---

## ⚡ Quick Start (XAMPP Local)

### 1. Set up XAMPP
- Install [XAMPP](https://www.apachefriends.org/) and start **Apache** + **MySQL**
- Copy the entire `portfolio/` folder to `C:\xampp\htdocs\portfolio\`

### 2. Create the Database
1. Open **phpMyAdmin** → http://localhost/phpmyadmin
2. Click **New** → create database named `portfolio_db`
3. Select `portfolio_db` → click **Import** → upload `sql/portfolio_db.sql`

### 3. Create Admin User
1. Open http://localhost/portfolio/setup_admin.php
2. Note the credentials shown
3. **Delete `setup_admin.php`** immediately after!

### 4. Visit the site
- Home: http://localhost/portfolio/
- Login: http://localhost/portfolio/login.php

---

## 🌐 Deployment to Hostinger

1. **Create MySQL DB** in Hostinger cPanel (note host, user, pass, db name)
2. Update `config.php`:
   ```php
   define('DB_HOST', 'your_hostinger_host');
   define('DB_USER', 'your_db_user');
   define('DB_PASS', 'your_db_password');
   define('DB_NAME', 'your_db_name');
   ```
3. Import `sql/portfolio_db.sql` via phpMyAdmin in Hostinger
4. Upload all files to `public_html/` via File Manager or FTP
5. Run `setup_admin.php` on the live server to create your login, then **delete it**
6. Test: Live URL → Login → Members Only → MySQL CRUD

---

## 🔑 Default Login (after running setup_admin.php)
| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `Admin@1234` |

> Change these in `setup_admin.php` before running!

---

## 📋 Plugging In Your Own Activity Code

Each activity page has clearly marked sections:
```
<!-- ▼▼▼  REPLACE THIS SECTION WITH YOUR ACTIVITY X CONTENT  ▼▼▼ -->
...demo content...
<!-- ▲▲▲  END OF YOUR ACTIVITY X CONTENT  ▲▲▲ -->
```

Also update the **View Source** code block (`source-code-block` div) with your actual HTML/CSS code.

---

## ✅ Presentation Checklist

- [ ] Show folder structure on hosting server
- [ ] Demo Activity 11: Add/edit a student record live
- [ ] Demo Activity 12: Log in → show protected page → log out → show redirect to login
- [ ] All 12 activities accessible from navigation menu
- [ ] Live URL working
- [ ] GitHub repo / ZIP submitted
