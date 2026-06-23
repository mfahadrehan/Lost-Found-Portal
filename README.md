# 🔍 Lost & Found Portal

> A campus web portal where students can report lost items and post found items to help reunite belongings with their owners.

## ✨ Features
- User authentication — signup, login with secure password hashing (`password_hash` / `password_verify`)
- Report a lost item with description and details
- Post a found item to help others recover their belongings
- Browse listings of lost and found items
- Help/FAQ page for new users
- Prepared SQL statements throughout — protected against SQL injection

## 🛠️ Tech Stack
- **Backend:** PHP, MySQLi (prepared statements)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Auth:** Session-based login with hashed passwords

## 📁 Project Structure
```
Lost-Found-Portal/
├── Index.html              # Landing page
├── Login.html / Login.php  # Login page + handler
├── Signup.html / signup.php# Registration page + handler
├── ReportItem.html         # Report a lost item
├── FoundItem.html          # Post a found item
├── Help.html                # FAQ / help page
├── db_connection.php        # MySQL connection config
├── hash.php / hash_password.php
└── Assets/
    ├── CSS/                 # Stylesheets per page
    ├── JS/                  # Login.js, index.js, Common.js
    └── Images/               # UI images and icons
```

## ⚙️ Setup & Run

1. Install [XAMPP](https://www.apachefriends.org/) or any local PHP + MySQL server
2. Clone this repo into your `htdocs` folder:
   ```bash
   git clone https://github.com/mfahadrehan/Lost-Found-Portal.git
   ```
3. Create a MySQL database named `lost_found`
4. Update `db_connection.php` with your local database credentials
5. Import the `users_info` table structure (email, roll_no, password, first_name)
6. Start Apache & MySQL in XAMPP, then visit:
   ```
   http://localhost/Lost-Found-Portal/Index.html
   ```

## 🔐 Security
- Passwords are hashed using PHP's `password_hash()` before storage
- Login uses `password_verify()` for safe comparison
- All database queries use prepared statements with parameter binding

## 💡 How It Works
1. User signs up with their email/roll number and a password
2. On login, credentials are verified against the hashed password in the database
3. Once logged in, users can report lost items or browse found item listings
4. Items are matched manually by browsing the listings

## 🧩 Future Improvements
- Image upload for lost/found items
- Search and filter by category/location
- Email notifications on item match