# CatalogCraft 🚀

A modern, secure, and feature-rich product catalog management system built with PHP and MySQL. CatalogCraft empowers businesses to organize, manage, and showcase their products with professional-grade tools and an intuitive user interface.

---

## 📖 Project Overview

**CatalogCraft** is a comprehensive product catalog management system designed for businesses of all sizes. Built with modern web technologies and security best practices, it provides a complete solution for product management, user administration, and catalog presentation.


### Target Audience

- Small to medium businesses managing product catalogs
- E-commerce startups needing a simple catalog system
- Educational institutions for learning web development
- Developers looking for a solid PHP/MySQL foundation

---

## 🛠️ Technologies Used

### Backend Technologies
- **PHP 7.4+** - Server-side scripting and application logic
- **MySQL 5.7+** - Relational database management
- **PDO** - Database abstraction layer with prepared statements

### Frontend Technologies
- **HTML5** - Modern semantic markup
- **CSS3** - Responsive design with Grid and Flexbox
- **JavaScript** - Interactive user interface elements
- **SVG** - Scalable vector graphics for icons and logos

### Security & Performance
- **Password Hashing** - PHP's `password_hash()` with bcrypt
- **Session Management** - Secure user authentication
- **Input Sanitization** - XSS and SQL injection prevention
- **File Upload Validation** - Type and size restrictions

### Development Tools
- **Responsive Design** - Mobile-first approach
- **Modern CSS** - Gradient themes and smooth animations
- **Modular Architecture** - Organized file structure
- **Error Handling** - Comprehensive error management

---

## ✨ Key Features

### 🔐 **Authentication & Security**
- **Secure User Registration** - Email validation and password strength requirements
- **Robust Login System** - Session-based authentication with security headers
- **Password Security** - Bcrypt hashing with salt for maximum protection
- **SQL Injection Prevention** - All queries use prepared statements
- **XSS Protection** - Input sanitization and output encoding
- **Session Management** - Secure session handling with timeout protection

### 👥 **User Management**
- **User Registration** - Self-service account creation
- **Profile Management** - Update personal information
- **Admin User Promotion** - Elevate users to administrator status
- **User Activity Tracking** - Monitor user actions and login history
- **Account Security** - Password change and account protection

### 📦 **Product Management**
- **Full CRUD Operations** - Create, Read, Update, Delete products
- **Rich Product Information** - Title, description, pricing, and images
- **Image Upload System** - Support for JPG, PNG, GIF formats (max 5MB)
- **Image Optimization** - Automatic cleanup and unique filename generation
- **Product Organization** - User-specific product management
- **Bulk Operations** - Efficient management of multiple products

### 🛡️ **Administrative Tools**
- **Admin Dashboard** - Comprehensive system overview and statistics
- **User Management Panel** - Control user accounts and permissions
- **Activity Monitoring** - Track all administrative actions
- **System Statistics** - Real-time metrics and analytics
- **Audit Trail** - Complete log of administrative activities
- **User Role Management** - Grant and revoke administrative privileges

### 🎨 **User Interface**
- **Modern Design** - Clean, professional appearance
- **Responsive Layout** - Mobile-first design approach
- **Interactive Elements** - Smooth hover effects and transitions
- **Professional Branding** - Custom logo with SVG graphics
- **Social Media Integration** - Connected social media presence
- **Comprehensive Footer** - Contact information and business details

---

## 👤 User Roles

CatalogCraft implements a sophisticated role-based access control system with two primary user types:

### 🔵 **Regular Users**
**Capabilities:**
- Create and manage personal account
- Add, edit, and delete their own products
- Upload and manage product images
- View personal product catalog
- Update profile information
- Access user-specific dashboard

**Limitations:**
- Cannot access other users' products
- No administrative functions
- Cannot modify system settings
- Limited to personal catalog management

### 🔴 **Administrator Users**
**All Regular User Capabilities Plus:**
- **System Administration**
  - Access comprehensive admin dashboard
  - View system-wide statistics and metrics
  - Monitor platform performance and usage
  
- **User Management**
  - View all registered users
  - Promote users to administrator status
  - Demote administrators to regular users
  - Delete user accounts (with all associated products)
  - Monitor user activity and registration dates
  
- **Product Oversight**
  - View all products across the platform
  - Delete any product from any user
  - Filter and search through all products
  - Monitor product creation trends
  
- **Activity Monitoring**
  - Access detailed activity logs
  - Track all administrative actions
  - Monitor user behavior and system usage
  - Generate activity reports and analytics

---

## 📁 Project Structure

```
catalogcraft/
├── 📁 admin/                    # Administrative interface
│   ├── 📁 includes/
│   │   └── admin_nav.php        # Admin navigation component
│   ├── activity.php             # Admin activity logs
│   ├── dashboard.php            # Admin dashboard
│   ├── products.php             # Product management
│   └── users.php                # User management
├── 📁 config/
│   └── database.php             # Database configuration
├── 📁 css/
│   ├── admin.css                # Admin panel styles
│   └── style.css                # Main application styles
├── 📁 includes/
│   ├── footer.php               # Site footer component
│   ├── functions.php            # Core functions and utilities
│   └── header.php               # Site header component
├── 📁 js/                       # JavaScript files
├── 📁 sql/
│   ├── admin_update.sql         # Admin functionality schema
│   └── setup.sql                # Initial database schema
├── 📁 uploads/                  # Product images storage
├── 📄 add_product.php           # Add new product form
├── 📄 delete_product.php        # Product deletion handler
├── 📄 edit_product.php          # Edit product form
├── 📄 index.php                 # Main dashboard/homepage
├── 📄 login.php                 # User login page
├── 📄 logout.php                # Logout handler
├── 📄 register.php              # User registration page
├── 📄 test_connection.php       # Database connection test
└── 📄 README.md                 # Project documentation
```

---

## ⚙️ Setup Instructions

### 📋 **Prerequisites**

Before installation, ensure your server meets these requirements:

- **PHP 7.4+** with the following extensions:
  - PDO MySQL extension
  - GD extension (for image handling)
  - Session support
- **MySQL 5.7+** or **MariaDB 10.2+**
- **Web Server**: Apache or Nginx
- **Minimum 50MB** disk space

### 🚀 **Installation Steps**

1. **Clone or Download the Project**
   - Extract the project files to your web server directory
   - For local development, place the project in your web server's document root (e.g., `htdocs`, `www`, or `public_html`)
   - Example: `C:\xampp\htdocs\product-catalog-cms` or `/var/www/html/product-catalog-cms`

2. **Configure Database**
   - Open `config/database.php` and update the database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'product_catalog_cms');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```
   - Create a MySQL database named `product_catalog_cms` (or your preferred name)
   - Import the database schema from `sql/setup.sql`
   - If using admin features, also import `sql/admin_update.sql`

3. **Set Permissions**
   - Ensure the `uploads/` directory is writable by the web server
   - On Linux/Mac: `chmod 755 uploads/`
   - On Windows: Ensure the folder has write permissions for the web server user

4. **Access the Application**
   - If installed in document root: `http://localhost/product-catalog-cms/`
   - If installed in a subdirectory: `http://localhost/your-folder-name/`
   - The application automatically detects the base path and handles redirects correctly
   - **Note**: The project is configured to work with `http://localhost/project_name` (no port number)

5. **Initial Setup**
   - Register a new account or use the default admin credentials
   - The first user registered can be promoted to admin via database or by another admin

### 🔐 **Default Login Credentials**

After installation, if you've imported the default data, log in with:
- **Username:** `admin`
- **Password:** `admin123`

**Important**: Change the default password immediately after first login for security.

---

## 💻 Usage

### 👤 **For Regular Users**

#### Managing Products
1. **Adding Products:**
   - Click "Add Product" from the dashboard
   - Fill in product details (title, description, price)
   - Upload an optional product image (JPG, PNG, GIF up to 5MB)
   - Click "Add Product" to save

2. **Editing Products:**
   - Click "Edit" on any product card
   - Modify any field as needed
   - Upload a new image to replace the existing one
   - Save changes

3. **Deleting Products:**
   - Click "Delete" on any product card
   - Confirm the deletion in the popup dialog
   - The product and its image will be permanently removed

### 👑 **For Administrators**

#### User Management
1. Navigate to Admin → Users
2. View user statistics, join dates, and activity
3. Promote users to admin or delete accounts as needed

#### System Monitoring
1. Access the admin dashboard for system overview
2. Monitor user activity through detailed logs
3. Track platform growth and usage metrics

---

## 🎯 Intended Use

### 🏢 **Business Applications**

#### Small to Medium Enterprises
- **Retail Businesses**: Manage inventory catalogs for online and offline sales
- **Service Providers**: Showcase service offerings with detailed descriptions
- **Manufacturers**: Display product lines with specifications and pricing
- **Restaurants**: Create digital menus with photos and descriptions

#### E-commerce Integration
- **Catalog Foundation**: Use as a base for larger e-commerce platforms
- **Product Data Management**: Centralized product information system
- **Multi-vendor Platforms**: Support multiple sellers on one platform
- **B2B Catalogs**: Professional product presentations for business clients

### 🎓 **Educational Use**

#### Learning & Development
- **Web Development Training**: Learn PHP, MySQL, and modern web practices
- **Database Design**: Understand relational database concepts
- **Security Implementation**: Study real-world security practices
- **Project Management**: Experience complete application lifecycle

### 🔧 **Development Foundation**

#### Starter Template
- **Custom Applications**: Build upon the existing architecture
- **Feature Extension**: Add new functionality to existing modules
- **API Development**: Create REST APIs for mobile applications
- **Integration Projects**: Connect with third-party services

---

# 🔐 License
**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a Pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com). 

---