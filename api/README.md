# Alibaba.com Clone - Complete E-commerce Website

A complete Alibaba.com clone built with PHP, featuring a modern frontend, backend API, and admin panel.

## Features

### Frontend
- **Homepage**: Product listings with search and filtering
- **Product Details**: Comprehensive product pages with images, descriptions, and reviews
- **User Authentication**: Login and registration system
- **Shopping Cart**: Add/remove products with quantity management
- **Wishlist**: Save favorite products
- **Responsive Design**: Mobile-friendly interface

### Backend
- **RESTful API**: Cart and wishlist management
- **Database Integration**: MySQL database with proper relationships
- **Security Features**: CSRF protection, input sanitization, password hashing
- **File Upload**: Product image management

### Admin Panel
- **Dashboard**: Statistics and recent activity
- **Product Management**: Add, edit, delete products
- **User Management**: View and manage users
- **Category Management**: Organize products
- **Order Management**: Process orders
- **Review Management**: Moderate customer reviews

### Security Features
- Disable right-click context menu
- Disable copy/paste/cut operations
- Disable text selection
- Disable drag operations
- Disable keyboard shortcuts (F12, Ctrl+Shift+I, etc.)
- CSRF token protection
- Input sanitization
- Password hashing
- SQL injection prevention

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd e_com
   ```

2. **Database Setup**
   - Create a MySQL database named `alibaba_clone`
   - Import the `database.sql` file
   - Update database credentials in `config/database.php`

3. **Web Server Configuration**
   - Place the project in your web server directory (e.g., `htdocs` for XAMPP)
   - Ensure PHP 7.4+ is installed
   - Enable PDO MySQL extension

4. **File Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 assets/
   ```

5. **Access the Website**
   - Frontend: `http://localhost/e_com`
   - Admin Panel: `http://localhost/e_com/admin`
   - Default admin credentials: `admin` / `password`

## Database Schema

The database includes the following main tables:
- `users` - User accounts and profiles
- `products` - Product information
- `categories` - Product categories
- `product_images` - Product images
- `orders` - Order management
- `cart` - Shopping cart
- `wishlist` - User wishlists
- `reviews` - Product reviews
- `admin_users` - Admin accounts

## File Structure

```
e_com/
├── config/
│   ├── config.php          # Main configuration
│   └── database.php        # Database connection
├── admin/
│   ├── index.php           # Admin dashboard
│   ├── login.php           # Admin login
│   ├── products.php        # Product management
│   └── ...
├── api/
│   ├── cart.php            # Cart API
│   └── wishlist.php        # Wishlist API
├── assets/
│   ├── css/
│   │   ├── style.css       # Frontend styles
│   │   └── admin.css       # Admin panel styles
│   └── images/
│       └── placeholder.jpg # Default product image
├── uploads/                # File uploads directory
├── index.php               # Homepage
├── product.php             # Product details page
├── login.php               # User login
├── register.php            # User registration
├── logout.php              # Logout handler
├── database.sql            # Database schema
└── README.md               # This file
```

## Usage

### For Users
1. **Browse Products**: Visit the homepage to see featured products
2. **Search**: Use the search bar to find specific products
3. **Filter**: Use sidebar filters to narrow down results
4. **View Details**: Click on products to see detailed information
5. **Add to Cart**: Add products to your shopping cart
6. **Create Account**: Register to save cart and wishlist items

### For Admins
1. **Login**: Access admin panel at `/admin`
2. **Dashboard**: View statistics and recent activity
3. **Manage Products**: Add, edit, or delete products
4. **Manage Users**: View and manage user accounts
5. **Process Orders**: Handle customer orders
6. **Moderate Reviews**: Approve or reject product reviews

## API Endpoints

### Cart API (`/api/cart.php`)
- `POST` - Add item to cart
- `GET` - Get cart items
- `PUT` - Update cart item quantity
- `DELETE` - Remove item from cart

### Wishlist API (`/api/wishlist.php`)
- `POST` - Add item to wishlist
- `GET` - Get wishlist items
- `DELETE` - Remove item from wishlist

## Customization

### Adding New Features
1. **Database**: Add new tables to `database.sql`
2. **Backend**: Create new API endpoints in `/api/`
3. **Frontend**: Add new pages and update navigation
4. **Admin**: Add management pages in `/admin/`

### Styling
- Modify `assets/css/style.css` for frontend styling
- Modify `assets/css/admin.css` for admin panel styling
- Colors and branding can be customized in CSS variables

### Security
- All security features are implemented by default
- CSRF tokens are automatically generated
- Input sanitization is handled in `config/config.php`
- Password hashing uses PHP's `password_hash()` function

## Requirements

- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Web Server**: Apache/Nginx
- **Extensions**: PDO, PDO_MySQL, GD (for image handling)

## Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is for educational purposes. Please respect Alibaba.com's intellectual property rights.

## Support

For support and questions, please create an issue in the repository.

## Changelog

### Version 1.0.0
- Initial release
- Complete frontend with Alibaba.com styling
- Backend API for cart and wishlist
- Admin panel with product management
- Security features implementation
- Responsive design
- Database schema and sample data
