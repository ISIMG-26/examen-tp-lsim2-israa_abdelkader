<<<<<<< HEAD
# 📚 Bookstore E-Commerce Platform

A complete vanilla e-commerce web application built with **HTML, CSS, JavaScript, and PHP with MySQL**. No frameworks, no libraries—just pure web technologies.

## 🎯 Features

- **User Authentication**: Registration and login with password hashing
- **Product Catalog**: Browse books across multiple categories
- **Shopping Cart**: Add products, update quantities, remove items
- **Live Search**: Real-time product search without page reload
- **Email Validation**: Check email availability during registration
- **Responsive Design**: Mobile-first CSS Grid and Flexbox layout
- **Form Validation**: Client-side and server-side validation
- **Security**: Prepared statements to prevent SQL injection, password hashing with bcrypt

## 📁 Project Structure

```
bookstore-project/
├── index.php                 # Home page with featured products
├── README.md                 # This file
├── css/
│   └── style.css            # Complete responsive styling
├── js/
│   └── main.js              # All JavaScript functionality
├── html/
│   ├── auth.php             # Login & Register page
│   ├── products.php         # Products listing & search
│   └── cart.php             # Shopping cart
├── back/
│   ├── db.php               # Database connection
│   ├── register.php         # Registration handler
│   ├── login.php            # Login handler
│   ├── logout.php           # Logout handler
│   ├── search_products.php  # AJAX product search
│   ├── check_email.php      # AJAX email availability check
│   ├── add_to_cart.php      # Add to cart handler
│   └── update_cart.php      # Update/delete cart items
└── database/
    └── script.sql           # Database schema & sample data
```

## 🚀 Getting Started

### Prerequisites

- PHP 7.4+ with MySQLi extension
- MySQL 5.7+
- Web server (Apache, Nginx, or PHP built-in server)

### Installation

1. **Create MySQL Database**
   ```bash
   mysql -u root -p < database/script.sql
   ```
   This creates:
   - `bookstore` database
   - `users` table (for registration/login)
   - `products` table (with 11 sample books)
   - `cart` table (for shopping carts)

2. **Configure Database Connection** (if needed)
   Edit `back/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Your MySQL password
   define('DB_NAME', 'bookstore');
   ```

3. **Start Web Server**
   
   **Option A: Built-in PHP Server**
   ```bash
   php -S localhost:8000
   ```
   Then visit: `http://localhost:8000`

   **Option B: Apache/Nginx**
   - Copy project to your web root
   - Access via your configured domain

## 📋 Pages Overview

### 1. **Home Page** (`index.php`)
- Welcome banner
- 6 randomly featured products
- Statistics section
- Features section
- Navigation to products and authentication

### 2. **Authentication** (`html/auth.php`)
- Two-tab interface: Login & Register
- Form validation with error messages
- Email availability check (AJAX)
- Password requirements display
- Smooth tab switching

### 3. **Products** (`html/products.php`)
- Grid layout with all products
- **Live Search**: Type to find books in real-time
- **Filters**: By category and price range
- Product cards with image, price, stock status
- "Add to Cart" functionality (requires login)

### 4. **Shopping Cart** (`html/cart.php`)
- Table with all cart items
- Update quantities on-the-fly
- Remove items with confirmation
- Automatic total calculation (with 10% tax)
- "Proceed to Checkout" button

## 🛠️ Technologies Used

### Frontend
- **HTML5**: Semantic tags (`<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`)
- **CSS3**: 
  - Responsive Grid and Flexbox layouts
  - Mobile-first design
  - Hover effects and animations
  - Custom color palette (dark blue #1a3a52, orange #ff9f43)
- **JavaScript (Vanilla)**:
  - DOM manipulation with `getElementById`, `querySelector`
  - Event listeners (click, input, submit, blur)
  - AJAX with `fetch()` API
  - Form validation with regex patterns
  - Real-time UI updates

### Backend
- **PHP 7.4+**:
  - Session-based authentication
  - POST/GET request handling
  - JSON response formatting
  - MySQLi prepared statements
- **MySQL**:
  - Relational database design
  - Foreign key constraints
  - Automatic timestamps

## 🔐 Security Features

### Authentication & Authorization
- Passwords hashed with `password_hash(PASSWORD_BCRYPT)`
- Password verification with `password_verify()`
- Session-based user tracking
- Protected endpoints check `$_SESSION['user_id']`

### SQL Injection Prevention
All queries use **prepared statements** with parameter binding:
```php
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
```

### Input Validation
- **Client-side**: Real-time validation with error messages
- **Server-side**: Redundant validation on all endpoints
- Email format checked with regex: `/^[^\s@]+@[^\s@]+\.[^\s@]+$/`
- Password requirements: 8+ chars with at least 1 number

## 📝 Form Validation

### Registration Form
- **Name**: Required, non-empty
- **Email**: Required, valid format, must not exist in database
- **Password**: 8+ characters, contains at least one number
- **Confirm Password**: Must match password field
- Inline error messages display below invalid fields
- Submit blocked until all fields are valid

### Login Form
- **Email**: Required
- **Password**: Required
- Server validates credentials against hashed passwords

## 🔄 AJAX Features

### 1. Live Product Search (`search_products.php`)
- Triggers on input in search bar
- Debounced 300ms for performance
- Returns JSON with matching products
- Updates grid dynamically without page reload
- Searches product name and description

### 2. Email Availability Check (`check_email.php`)
- Triggers on email field blur (loss of focus)
- Returns JSON: `{available: true/false, message: "..."}`
- Shows instant feedback to user
- Prevents duplicate email registration

### 3. Add to Cart (`add_to_cart.php`)
- Sends product ID and quantity
- Checks stock availability
- Inserts or updates cart entry
- Returns success message

### 4. Update Cart (`update_cart.php`)
- Updates quantity or deletes items
- Validates user ownership of cart item
- Recalculates totals

## 📊 Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Products Table
```sql
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    category VARCHAR(50) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Cart Table
```sql
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

### Sample Data
- **11 Products** across 3 categories:
  - Fiction: 4 books (The Great Gatsby, 1984, To Kill a Mockingbird, Pride and Prejudice)
  - Science: 3 books (A Brief History of Time, The Selfish Gene, Cosmos)
  - History: 4 books (The Silk Road, A History of Ancient Egypt, The Fall of the Roman Empire, Churchill: A Biography)

## 🎨 UI/UX Design

### Color Palette
- **Primary**: Dark Blue `#1a3a52`
- **Accent**: Orange `#ff9f43`
- **Background**: Light Gray `#f5f7fa`
- **Text**: Dark Gray `#333`
- **Error**: Red `#ff6b6b`
- **Success**: Green `#51cf66`

### Responsive Breakpoints
- **Desktop**: Full layout (1200px+)
- **Tablet**: 2-column layouts (768px - 1199px)
- **Mobile**: Single column (below 768px)

### Interactive Elements
- **Buttons**: Hover effect with color change and slight lift
- **Product Cards**: Hover shadow and vertical translation
- **Form Fields**: Focus state with colored border and shadow
- **Tabs**: Smooth slide-in animation on content change
- **Messages**: Fixed toast notifications for feedback

## 🧪 Testing

### Manual Testing Steps

1. **Registration**
   - Visit `localhost:8000/html/auth.php`
   - Switch to Register tab
   - Fill in form with invalid data (test validation)
   - Submit valid form → redirects to home

2. **Login**
   - Visit auth page
   - Use registered credentials
   - Verify session is created

3. **Product Search**
   - Go to Products page
   - Type in search bar
   - See results update in real-time

4. **Shopping Cart**
   - Click "Add to Cart" on products
   - Update quantities
   - Remove items
   - Verify total calculations

5. **Email Check**
   - Try registering with existing email
   - See error on blur event
   - Verify AJAX is working

## 🔧 API Endpoints

### POST Endpoints
- `/back/register.php` - User registration
- `/back/login.php` - User login
- `/back/logout.php` - User logout
- `/back/add_to_cart.php` - Add product to cart
- `/back/update_cart.php` - Update/delete cart item

### GET Endpoints
- `/back/search_products.php?query=string` - Search products
- `/back/check_email.php?email=user@example.com` - Check email availability

All endpoints return JSON responses with appropriate HTTP status codes:
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `405` - Method Not Allowed
- `500` - Server Error

## 📱 Responsive Design Features

- **CSS Grid** for product layout (auto-fit, minmax)
- **Flexbox** for navigation and headers
- **Mobile Menu** (nav collapses on small screens)
- **Touch-friendly** button sizes (min 44px)
- **Readable fonts** with proper line heights
- **Media queries** for 3 breakpoints: 768px and 480px

## 🚀 Performance Optimizations

- **Prepared Statements**: Prevent SQL injection and optimize queries
- **Debounced Search**: Reduces server requests while typing
- **AJAX**: No full page reloads for search/cart operations
- **CSS Over JS**: Animations use CSS for better performance
- **Lazy Images**: Placeholder images from service

## 📚 Code Comments

All code includes comments in English explaining:
- Function purposes
- Complex logic
- Security considerations
- AJAX operations

## ⚙️ Configuration

### MySQL Connection
File: `back/db.php`
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Edit if MySQL has password
define('DB_NAME', 'bookstore');
```

### Tax Rate
File: `back/add_to_cart.php` and `html/cart.php`
Default: 10% (modify the multiplier to change)

## 🐛 Troubleshooting

### "Connection failed" Error
- Ensure MySQL server is running
- Check database name and credentials in `back/db.php`
- Verify database was created: `mysql -u root bookstore`

### "Table doesn't exist" Error
- Run the database script: `mysql -u root -p < database/script.sql`

### Session Issues
- Ensure PHP session.save_path is writable
- Check that `session_start()` is called at page top

### AJAX Not Working
- Open browser developer console (F12)
- Check Network tab for failed requests
- Verify correct file paths in fetch() calls

## 📄 License

This project is open source and available for educational purposes.

## 👨‍💻 Author

Built as a complete vanilla web development example demonstrating:
- Frontend: HTML5, CSS3, JavaScript ES6+
- Backend: Native PHP with MySQLi
- Database: MySQL with relational design
- Security: Password hashing, prepared statements, input validation
- UX/UI: Responsive design, form validation, AJAX interactions

---

**Happy coding! 📚✨**
=======
# examen-tp-lsim2-israa_abdelkader
>>>>>>> 9bd589183e088180c1e1a52215ddea80a362fd54
