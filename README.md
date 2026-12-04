# 📚 BookNest - Second Hand Book Store

## 🚀 Setup Guide (VS Code + PHP)

### Requirements
- PHP 8.0+
- MySQL 5.7+
- VS Code with PHP Server extension (or XAMPP)

---

## Step 1: Setup Database

1. Open phpMyAdmin or MySQL Workbench
2. Create new database: `bookstore`
3. Import the file: `bookstore.sql`

```sql
-- Or run directly:
mysql -u root -p < bookstore.sql
```

---

## Step 2: Configure Settings

Open `includes/db.php` and update:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password
define('SITE_URL', 'http://localhost/bookstore');  // Your local URL

// Get free test keys from razorpay.com/dashboard
define('RAZORPAY_KEY', 'rzp_test_XXXXXXXXXXXXXXXX');
define('RAZORPAY_SECRET', 'XXXXXXXXXXXXXXXXXXXXXXXX');

// Get from console.anthropic.com
define('CLAUDE_API_KEY', 'sk-ant-XXXXXXXXXXXXXXXXXX');
```

---

## Step 3: Run the Project

### Option A: VS Code PHP Server
1. Install "PHP Server" extension in VS Code
2. Right-click `index.php` → "PHP Server: Serve Project"

### Option B: XAMPP
1. Copy `bookstore/` folder to `C:/xampp/htdocs/`
2. Start Apache + MySQL in XAMPP
3. Visit: `http://localhost/bookstore`

### Option C: PHP Built-in Server
```bash
cd bookstore
php -S localhost:8000
```
Then visit: `http://localhost:8000`

---

## Step 4: Get API Keys (Free)

### Razorpay (Payment)
1. Go to: https://razorpay.com
2. Sign up → Dashboard → Settings → API Keys
3. Generate Test Key (free for development)

### Claude AI (Chatbot)
1. Go to: https://console.anthropic.com
2. Sign up → API Keys → Create Key
3. Free tier available

---

## 🔐 Default Login

| Role  | Email                  | Password  |
|-------|------------------------|-----------|
| Admin | admin@booknest.com     | admin123  |

---

## 📁 File Structure

```
bookstore/
├── index.php          → Home page
├── books.php          → Browse books
├── book-detail.php    → Book detail
├── sell.php           → Sell a book
├── cart.php           → Shopping cart
├── checkout.php       → Payment (Razorpay)
├── login.php          → Login
├── register.php       → Register
├── my-orders.php      → Order history
├── my-listings.php    → Seller's books
├── logout.php         → Logout
├── bookstore.sql      → Database schema
├── includes/
│   ├── db.php         → DB connection + config
│   ├── header.php     → Nav + head
│   └── footer.php     → Footer + AI chatbot
├── api/
│   └── chatbot.php    → Claude AI API
├── assets/
│   ├── css/style.css  → Stylesheet
│   └── js/main.js     → JavaScript
├── admin/
│   ├── dashboard.php  → Admin home
│   └── orders.php     → Manage orders
└── uploads/           → Book images (auto-created)
```

---

## ✨ Features

- ✅ User Registration & Login (Buyer/Seller/Admin)
- ✅ Browse & Search Books with Filters
- ✅ Upload & List Books for Sale
- ✅ Add to Cart & Wishlist
- ✅ Razorpay Payment Integration
- ✅ Order Management & Tracking
- ✅ AI Chatbot (BookBot) powered by Claude
- ✅ Admin Dashboard with Stats
- ✅ Fully Responsive Design

---

## 🎯 College Submission Tips

1. **Demo Video**: Record a 3-5 min walkthrough
2. **Highlight AI feature**: Show the chatbot live
3. **Show payment flow**: Use Razorpay test mode
4. **Responsive**: Show on mobile screen too
5. **Admin panel**: Show dashboard stats

Good luck! 🚀
