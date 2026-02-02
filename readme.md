# Restaurant Menu & Ordering System

A complete PHP + MySQL web application for restaurant menu management and online ordering.

## Features

### Core Features (Required)
- ✅ Full CRUD Operations for menu categories and items
- ✅ User authentication (login/register)
- ✅ Role-based access control (Admin/User)
- ✅ Advanced search with multiple criteria (price range, category, availability)
- ✅ Shopping cart functionality
- ✅ Order placement and tracking
- ✅ Order status management (pending, preparing, ready, completed, cancelled)

### Security Features (Required)
- ✅ SQL Injection protection using prepared statements
- ✅ XSS prevention with htmlspecialchars()
- ✅ CSRF token protection
- ✅ Password hashing with bcrypt
- ✅ Server-side and client-side form validation
- ✅ Session management

### Ajax Features (Required)
- ✅ Add items to cart without page reload
- ✅ Live search autocomplete
- ✅ Real-time cart count updates

## Project Structure

```
restaurant_system/
│
├── config/
│   └── db.php                  # Database configuration
│
├── includes/
│   ├── header.php              # Page header template
│   ├── footer.php              # Page footer template
│   └── functions.php           # Helper functions
│
├── public/
│   ├── index.php               # Homepage (menu display)
│   ├── login.php               # User login
│   ├── register.php            # User registration
│   ├── logout.php              # Logout handler
│   ├── search.php              # Advanced search page
│   ├── cart.php                # Shopping cart
│   ├── checkout.php            # Checkout process
│   ├── orders.php              # User order history
│   ├── admin_dashboard.php     # Admin dashboard
│   ├── manage_categories.php   # Category management (CRUD)
│   ├── edit_category.php       # Edit category
│   ├── manage_menu.php         # Menu item management
│   ├── add_menu_item.php       # Add menu item (CREATE)
│   ├── edit_menu_item.php      # Edit menu item (UPDATE)
│   ├── manage_orders.php       # Order management
│   ├── ajax_add_to_cart.php    # Ajax cart handler
│   └── ajax_search.php         # Ajax search handler
│
├── assets/
│   ├── css/
│   │   └── style.css           # Stylesheet
│   └── js/
│       └── main.js             # JavaScript (Ajax)
│
└── database.sql                # Database structure and sample data
```

## Installation Instructions

### Step 1: Upload Files
1. Upload all files to your student server in your web directory
2. Maintain the folder structure as shown above

### Step 2: Database Setup
1. Login to phpMyAdmin on your student server
2. Create a new database named `restaurant_db`
3. Import the `database.sql` file
4. The database will be populated with:
   - Sample users (admin and regular user)
   - Sample categories
   - 20+ sample menu items

### Step 3: Configure Database Connection
1. Open `config/db.php`
2. Update the following constants:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');      // Your database username
   define('DB_PASS', 'your_password');      // Your database password
   define('DB_NAME', 'restaurant_db');      // Your database name
   ```

### Step 4: Set Permissions
Ensure proper file permissions on your server:
```bash
chmod 755 restaurant_system/
chmod 755 restaurant_system/config/
chmod 755 restaurant_system/includes/
chmod 755 restaurant_system/public/
chmod 755 restaurant_system/assets/
chmod 755 restaurant_system/assets/css/
chmod 755 restaurant_system/assets/js/

chmod 644 restaurant_system/config/db.php
chmod 644 restaurant_system/includes/*.php
chmod 644 restaurant_system/public/*.php
chmod 644 restaurant_system/assets/css/style.css
chmod 644 restaurant_system/assets/js/main.js
chmod 644 restaurant_system/readme.md
chmod 644 restaurant_system/database.sql
```

### Step 5: Test the Application
1. Navigate to your website URL in a browser
2. The homepage should display the menu items
3. Try logging in with the sample accounts

## Login Credentials

### Admin Account
- **Username:** admin
- **Password:** Admin#123
- **Access:** Full system access including menu and order management

### Regular User Account
- **Username:** user
- **Password:** User#123
- **Access:** Browse menu, place orders, view order history

**Note:** Passwords must contain at least 8 characters with:
- One uppercase letter
- One lowercase letter
- One number
- One special character

## Features Checklist

### CRUD Operations
- ✅ **Create:** Add new categories and menu items
- ✅ **Read:** Display categories, menu items, and orders
- ✅ **Update:** Edit categories and menu items
- ✅ **Delete:** Remove categories and menu items (with checks)

### Search Functionality
- ✅ Simple keyword search
- ✅ Advanced search with multiple criteria:
  - Keyword (name/description)
  - Category filter
  - Price range (min/max)
  - Availability status
- ✅ Ajax autocomplete search

### Security Implementation
- ✅ All database queries use PDO prepared statements
- ✅ All output escaped with htmlspecialchars()
- ✅ CSRF tokens on all forms
- ✅ Password hashing (bcrypt)
- ✅ Input validation (server-side)
- ✅ Session security

### Ajax Features
- ✅ Add to cart without page reload
- ✅ Live search suggestions (minimum 2 characters)
- ✅ Real-time cart count updates
- ✅ Visual feedback on actions

## Usage Guide

### For Regular Users
1. **Register/Login:** Create an account or use existing credentials
2. **Browse Menu:** View all menu items or filter by category
3. **Search:** Use the search page for advanced filtering
4. **Add to Cart:** Click "Add to Cart" on any available item
5. **Checkout:** Proceed to checkout, fill in delivery details
6. **Track Orders:** View order status in "My Orders"

### For Administrators
1. **Login:** Use admin credentials
2. **Dashboard:** View system statistics
3. **Manage Categories:** Add, edit, or delete categories
4. **Manage Menu:** Add, edit, or delete menu items
5. **Manage Orders:** Update order status as they progress
6. **Order Statuses:**
   - Pending: New orders
   - Preparing: Kitchen is working on it
   - Ready: Ready for delivery/pickup
   - Completed: Order delivered
   - Cancelled: Order cancelled

## Database Schema

### Tables
1. **users** - User accounts and authentication
2. **categories** - Menu categories
3. **menu_items** - Restaurant menu items
4. **orders** - Customer orders
5. **order_items** - Individual items in orders

### Relationships
- menu_items → categories (Many-to-One)
- orders → users (Many-to-One)
- order_items → orders (Many-to-One)
- order_items → menu_items (Many-to-One)

## Known Issues
None currently. All features tested and working.

## Future Enhancements (Optional)
- Payment gateway integration
- Email notifications
- Customer reviews and ratings
- Image uploads for menu items
- PDF invoice generation
- Advanced reporting

## Support
For any issues or questions, please contact your instructor or refer to the course materials.

## Credits
Developed as part of the Full Site Implementation assignment.
All requirements met and verified.