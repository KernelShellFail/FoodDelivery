# 🍔 Food Delivery Management System

A comprehensive, multi-role web application for managing food ordering and delivery. This system connects Customers, Restaurant Owners, Delivery Partners, and Administrators in a seamless ecosystem.

## ✨ Features

### 👤 Customer
- **Browse Restaurants**: View a list of available restaurants with images and descriptions.
- **View Menu**: Explore menus with detailed item descriptions and prices.
- **Cart Management**: Add items to cart, manage quantities, and clear cart.
- **Order Placement**: Secure checkout process with delivery address input.
- **Order History**: Track current order status (Pending, Confirmed, Preparing, Out for Delivery, Delivered) and view past orders.

### 👨‍🍳 Restaurant Owner
- **Dashboard**: Overview of restaurant profile and quick actions.
- **Menu Management**: Add, edit, and delete menu items with prices and images.
- **Order Management**: Receive incoming orders, confirm/reject them, and update status (Preparing, Ready for Delivery).

### 🛵 Delivery Partner
- **Dashboard**: View personal delivery stats.
- **Available Orders**: See orders ready for pickup and claim them.
- **Active Deliveries**: Manage current deliveries and mark them as delivered.

### 🛡️ Admin
- **System Overview**: View total users, restaurants, orders, and revenue stats.
- **User Management**: Monitor new registrations and user roles.
- **Order Monitoring**: View recent orders across the platform.

## 🛠️ Technologies Used
- **Frontend**: HTML5, CSS3, [Tailwind CSS](https://tailwindcss.com/) (CDN), Alpine.js
- **Backend**: PHP (Vanilla, Front Controller Pattern)
- **Database**: MySQL
- **Security**: CSRF protection (basic), Password Hashing (Bcrypt), PDO Prepared Statements

## 📂 Project Structure
```
/
├── assets/          # CSS, JS, and Images
├── config/          # Database configuration
├── includes/        # Header, Footer, Functions
├── pages/           # View Controllers (Auth, Customer, Restaurant, etc.)
├── sql/             # Database Schema
├── index.php        # Main Router
└── setup_db.php     # Helper script for DB setup
```
