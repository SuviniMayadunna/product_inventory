# Product Inventory Management System

A beautiful, secure, and fully functional CRUD application for managing product inventory with a modern responsive design, built with PHP OOP, MySQL, and Bootstrap 5.

![Product Inventory](https://img.shields.io/badge/version-1.0.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-8.0+-purple.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange.svg)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-blue.svg)

---

## 📑 Table of Contents
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Installation](#-installation)
- [Login Credentials](#-login-credentials)
- [Database Schema (ER Diagram)](#-database-schema-er-diagram)
- [API Endpoints](#-api-endpoints)
- [Screenshots](#-screenshots)
- [Project Structure](#-project-structure)
- [Security Features](#-security-features)

---

## ✨ Features

### Core Features
- ✅ **User Authentication** - Secure login/register with password hashing
- ✅ **Dashboard** - Statistics cards with Chart.js visualizations
- ✅ **Product Management** - Full CRUD operations
- ✅ **Multiple Images** - Upload and manage multiple product images
- ✅ **Search & Filter** - Advanced filtering by category, status, search
- ✅ **Pagination** - Efficient data loading with pagination
- ✅ **Responsive Design** - 100% mobile-first Bootstrap layout
- ✅ **Form Validation** - Client and server-side validation
- ✅ **User Profile** - Update profile and change password

### Bonus Features
- 🌙 **Dark Mode Toggle** - Persistent theme switching
- 📊 **Dashboard Charts** - Category distribution and stock status charts
- 📥 **CSV Export** - Export products to CSV
- 🖼️ **Image Carousel** - Beautiful image display with thumbnails
- 🔐 **Role System** - Admin and user roles
- 💾 **Remember Me** - Persistent login option
- 🎨 **Beautiful UI** - Modern card-based design with animations

## 📋 Tech Stack

### Backend
- **PHP 8.0+** - OOP with classes
- **MySQL 8.0+** - Database
- **PDO** - Database abstraction layer

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Custom styles with CSS variables
- **JavaScript (ES6+)** - Modern vanilla JS
- **Bootstrap 5.3** - Responsive framework
- **Bootstrap Icons** - Icon library
- **Chart.js** - Data visualization

## 📁 Project Structure

```
product_inventory/
├── api/                    # API endpoints
│   ├── products.php       # Product CRUD operations
│   └── users.php          # User authentication
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css     # Custom styles
│   ├── js/
│   │   └── main.js       # Main JavaScript
│   └── images/
│       └── no-image.png  # Placeholder image
├── classes/               # PHP classes
│   ├── Database.php      # Database connection (Singleton)
│   ├── User.php          # User management
│   ├── Product.php       # Product management
│   └── FileUpload.php    # File handling
├── config/
│   └── config.php        # Configuration settings
├── database/
│   └── database.sql      # Database schema
├── includes/             # Shared templates
│   ├── header.php       # Common header
│   └── footer.php       # Common footer
├── uploads/             # User uploaded files
│   ├── products/       # Product images
│   └── profiles/       # Profile pictures
├── index.php           # Landing page
├── login.php           # Login page
├── register.php        # Registration page
├── dashboard.php       # Dashboard with stats
├── products.php        # Product list
├── add_product.php     # Add new product
├── edit_product.php    # Edit product
├── view_product.php    # View product details
├── profile.php         # User profile
└── README.md           # This file
```

## 🛠️ Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Web server (Apache/Nginx) or PHP built-in server
- Composer (optional)

### Step 1: Clone or Download
```bash
cd C:\xampp\htdocs  # or your web root
git clone <your-repo> product_inventory
cd product_inventory
```

### Step 2: Database Setup
1. Create a MySQL database:
```sql
CREATE DATABASE product_inventory;
```

2. Import the database schema:
```bash
mysql -u root -p product_inventory < database/database.sql
```

Or import via phpMyAdmin:
- Open phpMyAdmin
- Create database `product_inventory`
- Import `database/database.sql`

### Step 3: Configure Database
Edit `config/config.php` and update database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'product_inventory');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Step 4: Set Permissions
Ensure upload directories are writable:
```bash
chmod 755 uploads/
chmod 755 uploads/products/
chmod 755 uploads/profiles/
```

Windows (PowerShell):
```powershell
icacls uploads /grant Users:(OI)(CI)M
```

### Step 5: Run the Application
Using PHP built-in server:
```bash
php -S localhost:8000
```

Or access via your web server:
```
http://localhost/product_inventory/
```

## 🔑 Login Credentials

### Admin Account (Full Access)
- **Email:** `admin@shop.com`
- **Password:** `admin123`
- **Access:** View all products, manage all products, full system statistics

### Normal User Account (Limited Access)
- **Email:** `user@shop.com`
- **Password:** `user123`
- **Access:** View only their own products, manage only their own products

> **Note:** Change these credentials immediately after first login for security.

## 📖 Usage Guide

### Dashboard
- View total products, total value, low stock, and out of stock items
- Visualize category distribution with doughnut chart
- View stock status with bar chart
- See recent products

### Products Management
1. **Add Product**: Click "Add New" → Fill form → Upload images → Submit
2. **Edit Product**: Click edit icon → Modify details → Update
3. **Delete Product**: Click delete icon → Confirm deletion
4. **View Details**: Click view icon → See full product information

### Search & Filter
- Search by name, description, or category
- Filter by category
- Filter by status (Active/Inactive/Out of Stock)
- Sort by name, price, stock, or date
- Reset all filters with one click

### Profile Management
- Update name and email
- Change password
- Upload profile picture

### Dark Mode
- Toggle dark mode with moon/sun icon in navbar
- Theme preference is saved in localStorage

### Export Data
- Click "Export CSV" on dashboard to download all products

## 🔒 Security Features

- ✅ Password hashing with `password_hash()`
- ✅ Prepared statements (PDO) to prevent SQL injection
- ✅ CSRF protection with session tokens
- ✅ File upload validation
- ✅ XSS protection with `htmlspecialchars()`
- ✅ Session timeout
- ✅ Role-based access control

## 🎨 Design Features

- **Responsive Grid**: Bootstrap 5 responsive grid system
- **Cards**: Modern card-based UI
- **Badges**: Status indicators
- **Modals**: Confirmation dialogs
- **Toasts**: Non-intrusive notifications
- **Animations**: Smooth transitions and fade-in effects
- **Icons**: Bootstrap Icons throughout
- **Forms**: Validated forms with feedback
- **Tables**: Responsive, hoverable tables

## 📱 Mobile Responsive

The application is fully responsive and works perfectly on:
- 📱 Mobile phones (320px+)
- 📱 Tablets (768px+)
- 💻 Laptops (1024px+)
- 🖥️ Desktops (1200px+)

## 📡 API Endpoints

### Products API (`/api/products.php`)

| Method | Endpoint | Parameters | Description |
|--------|----------|------------|-------------|
| GET | `?action=list` | `limit`, `offset`, `search`, `category`, `status`, `sort_by`, `sort_order` | Get paginated product list with filters |
| GET | `?action=get` | `id` | Get single product details with images |
| POST | `?action=create` | `name`, `price`, `stock`, `category`, `description`, `status`, `images[]` | Create new product with multiple images |
| POST | `?action=update` | `id`, `name`, `price`, `stock`, `category`, `description`, `status`, `images[]` | Update product details |
| POST | `?action=delete` | `id` | Delete product and associated images |
| POST | `?action=delete_image` | `id` | Delete single product image |
| GET | `?action=categories` | - | Get list of all product categories |
| GET | `?action=stats` | - | Get dashboard statistics (total products, value, low stock, etc.) |
| GET | `?action=export_csv` | - | Export all products to CSV file |

### Users API (`/api/users.php`)

| Method | Endpoint | Parameters | Description |
|--------|----------|------------|-------------|
## 📊 Database Schema (ER Diagram)

### Database Structure

```
┌─────────────────────────────────────────────────────────────────┐
│                           USERS TABLE                            │
├──────────────┬──────────────────────────────────────────────────┤
│ PK  id       │ INT AUTO_INCREMENT                                │
│     name     │ VARCHAR(100) NOT NULL                             │
│     email    │ VARCHAR(100) NOT NULL UNIQUE                      │
│     password │ VARCHAR(255) NOT NULL (bcrypt hashed)             │
│     profile_picture │ VARCHAR(255) NULL                          │
│     role     │ ENUM('admin', 'user') DEFAULT 'user'              │
│     created_at │ TIMESTAMP DEFAULT CURRENT_TIMESTAMP             │
│     updated_at │ TIMESTAMP ON UPDATE CURRENT_TIMESTAMP           │
└──────────────┴──────────────────────────────────────────────────┘
                               │
                               │ 1
                               │
                               │ has many
                               │
                               │ N
                               ▼
┌─────────────────────────────────────────────────────────────────┐
│                         PRODUCTS TABLE                           │
├──────────────┬──────────────────────────────────────────────────┤
│ PK  id       │ INT AUTO_INCREMENT                                │
│     name     │ VARCHAR(200) NOT NULL                             │
│     price    │ DECIMAL(10,2) NOT NULL                            │
│     stock    │ INT NOT NULL DEFAULT 0                            │
│     category │ VARCHAR(100) NOT NULL                             │
│     description │ TEXT NULL                                      │
│ FK  user_id  │ INT NOT NULL → users.id (CASCADE DELETE)          │
│     status   │ ENUM('active','inactive','out_of_stock')          │
│     created_at │ TIMESTAMP DEFAULT CURRENT_TIMESTAMP             │
│     updated_at │ TIMESTAMP ON UPDATE CURRENT_TIMESTAMP           │
└──────────────┴──────────────────────────────────────────────────┘
                               │
                               │ 1
                               │
                               │ has many
                               │
                               │ N
                               ▼
┌─────────────────────────────────────────────────────────────────┐
│                      PRODUCT_IMAGES TABLE                        │
├──────────────┬──────────────────────────────────────────────────┤
│ PK  id       │ INT AUTO_INCREMENT                                │
│ FK  product_id │ INT NOT NULL → products.id (CASCADE DELETE)     │
│     image_path │ VARCHAR(255) NOT NULL                           │
│     is_primary │ BOOLEAN DEFAULT FALSE                           │
│     sort_order │ INT DEFAULT 0                                   │
│     created_at │ TIMESTAMP DEFAULT CURRENT_TIMESTAMP             │
└──────────────┴──────────────────────────────────────────────────┘
```

### Relationships
- **Users (1) → Products (N):** One user can have many products
- **Products (1) → Product Images (N):** One product can have multiple images
- **Foreign Key Constraints:** CASCADE DELETE on both relationships

### Indexes
- `users.email` (UNIQUE, for login)
- `users.role` (for role-based queries)
- `products.category` (for filtering)
- `products.status` (for status filtering)
- `products.user_id` (for user-product lookup)
- `product_images.product_id` (for image lookup)
- `product_images.is_primary` (for primary image selection)

---

## 📸 Screenshots

### Desktop View

#### 1. Login Page
![Login Page](screenshots/desktop_login.png)
*Centered login card with form validation and "Remember Me" option*

#### 2. Dashboard (Dark Mode)
![Dashboard](screenshots/desktop_darkmode_dashboard.png)
*Statistics cards, Chart.js visualizations, and recent products table in dark theme*

#### 3. Products List
![Products List](screenshots/desktop_productList.png)
*Responsive table with search, filter, sort, and pagination*

#### 4. Add Product
![Add Product](screenshots/desktop_addProduct.png)
*Form with multiple image upload and drag & drop support*

#### 5. Edit Product
![Edit Product](screenshots/desktop_editProduct.png)
*Pre-filled form showing existing images with delete option*

#### 6. View Product Details
![View Product](screenshots/desktop_viewProduct.png)
*Beautiful detail page with image carousel and badges*

#### 7. Delete Product Confirmation
![Delete Product](screenshots/desktop_deleteProduct.png)
*Modal confirmation dialog for product deletion*

#### 8. User Profile
![Profile Page](screenshots/desktop_myprofileChange.png)
*Profile management with picture upload and password change*

### Mobile View

#### 9. Mobile Dashboard
![Mobile Dashboard](screenshots/mobile_dashboard.png)
*Fully responsive mobile-first design with stacked cards*

#### 10. Mobile Profile
![Mobile Profile](screenshots/mobile_myProfile.png)
*Touch-optimized profile page on mobile devices*

---

## 🐛 Troubleshooting

### Images not uploading
- Check upload directory permissions
- Verify `MAX_FILE_SIZE` in config
- Check PHP `upload_max_filesize` and `post_max_size`

### Database connection error
- Verify database credentials in `config/config.php`
- Ensure MySQL service is running
- Check database exists and tables are created

### Session issues
- Clear browser cookies
- Check PHP session configuration
- Verify session directory is writable
```json
{
  "success": true,
  "data": [...],
  "total": 25,
  "message": "Products retrieved successfully"
}
```

## 🐛 Troubleshooting

### Images not uploading
- Check upload directory permissions
- Verify `MAX_FILE_SIZE` in config
- Check PHP `upload_max_filesize` and `post_max_size`

### Database connection error
- Verify database credentials in `config/config.php`
- Ensure MySQL service is running
- Check database exists

### Session issues
- Clear browser cookies
- Check PHP session configuration
- Verify session directory is writable

## 🚀 Future Enhancements

- [ ] PDF export with product images
- [ ] Drag & drop image reordering
- [ ] Advanced reporting
- [ ] Email notifications
- [ ] Product categories with hierarchy
- [ ] Barcode/QR code generation
- [ ] Multi-language support
- [ ] RESTful API with JWT authentication

## 📄 License

This project is open-source and available under the MIT License.

## 👨‍💻 Developer

Suvini Mayadunna

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## ⭐ Show your support

Give a ⭐️ if this project helped you!

---

**Note**: This is a demonstration project. For production use, implement additional security measures, testing, and optimization.
