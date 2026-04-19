ONLINE GROCERY SYSTEM – README.txt

Project Title: Online Grocery System
Course: AMIT1014 Web Programming
Program & Tutorial Group: Diploma in Information Technology_Group3

Team Members:

* Tan Jia Yii
* Lim Jun Yong
* Lim Wei Jay
* Yap Xuan Yuan
* Yap Chun Hong

---

## PROJECT DESCRIPTION

This project is a web-based online grocery shopping system that allows users to browse products, manage their shopping cart, and place orders. Administrators can manage products, users, and orders through an admin panel.

---

1. SYSTEM LOGIN CREDENTIALS

---

Admin Account:
Email   : [admin@gmail.com](mailto:admin@gmail.com)
Password: password123

Member Account:

* Users must register a new account.
* Members can log in using their registered email and password.

Note: The admin account is pre-inserted into the database.

---

2. SYSTEM SETUP INSTRUCTIONS

---

1. Copy the "online-grocery" folder into:
   C:\xampp\htdocs\online-grocery

2. Start Apache and MySQL using XAMPP Control Panel.

3. Open phpMyAdmin:
   http://localhost/phpmyadmin

   * Create a database named: grocery
   * Import the file: Online Grocery System - Database.sql

4. Open the system in browser:
   http://localhost/online-grocery/

5. Login using the admin credentials to manage the system.

---

3. IMPLEMENTED FEATURES (CLO2)

---

* User authentication (Admin & Member) with password hashing
* Product listing, search, and detail view
* Shopping cart (add/remove/update quantity)
* Checkout process (order creation and stock reduction)
* Order history and details (Member)
* Order management (Admin)
* Member management (Admin)
* User profile update and password change
* Product management (Admin) – CRUD with photo upload
* Server-side validation with error messages
* Web security using authorization and prepared statements

---

4. ADDITIONAL FEATURES (CLO3)

---

Wishlist:

* Members can save and manage favorite products.

E-Receipt:

* Generates printable receipt after checkout.
* Receipt is sent via email using PHPMailer.

Discount Voucher:

* Admin can create vouchers.
* Members can apply voucher codes during checkout.

Low Stock Alert:

* Displays warning when stock is low.

Order Cancellation:

* Members can cancel pending orders.
* Stock is automatically restored.

---

5. TECHNOLOGIES USED

---

* PHP 8 (Object-Oriented Programming)
* MySQL (PDO)
* HTML5 / CSS3
* JavaScript / jQuery
* PHPMailer (Email)
* SimpleImage (Optional)

---

6. SYSTEM REQUIREMENTS

---

* XAMPP (Apache and MySQL)
* Web Browser (Chrome, Edge, etc.)
* PHP 8 or above

---

7. ADDITIONAL NOTES

---

* No frameworks or templates were used.
* Code is organized into modules (product, order, user, admin).
* Helper functions are stored in _base.php.
* Database includes sample data.
* PHPMailer must be placed in the /lib/ folder for email feature.

---

8. FILE SUBMISSION

---

README File   : Online Grocery System - README.txt
System Zip    : AMIT1014 Full System - Online Grocery System.zip
Database File : Online Grocery System - Database.sql
Slides (PDF)  : AMIT1014 Final Slide - Online Grocery System.pdf

---

Prepared by: Team 1
Date: April 2026
================
