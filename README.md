<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/laravel-mark.svg" width="60" alt="Laravel Logo"></a></p>

<h1 align="center">Product Management System</h1>
<p align="center">A simple, user-friendly CRUD application built with Laravel</p>

---

## Project Overview

This is a complete Product Management System built with Laravel, featuring Categories and Products with full CRUD functionality. The system is designed to be intuitive and accessible for anyone to use—no technical knowledge required.

### Features
- ✅ Create, Read, Update, Delete Categories
- ✅ Create, Read, Update, Delete Products
- ✅ View Products by Category
- ✅ Real-time inventory tracking
- ✅ Clean, minimal dark theme UI
- ✅ Mobile-responsive design
- ✅ Form validation with error handling

---

## Evaluation Rubric

| Category | Criteria | Score |
|----------|----------|-------|
| **Functionality (20)** | Create | ____ /5 |
| | Read | ____ /5 |
| | Update | ____ /5 |
| | Delete | ____ /5 |
| **Laravel Implementation (15)** | Routing | ____ /4 |
| | Controller | ____ /4 |
| | Model | ____ /4 |
| | Blade | ____ /3 |
| **UI/CSS (10)** | Layout | ____ /3 |
| | Styling | ____ /4 |
| | Consistency | ____ /3 |

---

## Getting Started

### Requirements
- PHP 8.2+
- Laravel 12+
- Composer
- SQLite

### Installation

1. Clone or navigate to the project:
   ```bash
   cd c:\xampp\htdocs\Laravel\IPT-PROJECT
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Set up environment file:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Run migrations:
   ```bash
   php artisan migrate
   ```

5. Seed sample data:
   ```bash
   php artisan db:seed
   ```

6. Start the development server:
   ```bash
   php artisan serve
   ```

7. Open in browser: `http://127.0.0.1:8000`

---

## Project Structure

```
app/
├── Http/Controllers/
│   ├── CategoryController.php
│   └── ProductController.php
├── Models/
│   ├── Category.php
│   └── Product.php
│
database/
├── migrations/
│   ├── *_create_categories_table.php
│   └── *_create_products_table.php
├── seeders/
│   ├── CategorySeeder.php
│   └── ProductSeeder.php
│
resources/views/
├── layouts/app.blade.php
├── dashboard.blade.php
├── categories/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── products/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
│
routes/web.php
```

---

## How to Use

### Dashboard
- Navigate to the home page to see statistics
- View total categories and products at a glance

### Categories
1. Click **Categories** in the navigation
2. Click **+ Add Category** to create a new category
3. Click **View Products** to see products in that category
4. Click **Edit** to modify category details
5. Click **Delete** to remove a category

### Products
1. Click **Products** in the navigation
2. Click **+ Add Product** to create a new product
3. Assign a category from the dropdown
4. Enter price and stock quantity
5. Click **Edit** to update product details
6. Click **Delete** to remove a product

---

## Technical Stack

- **Framework**: Laravel 12
- **Database**: SQLite (configurable to MySQL)
- **Frontend**: Blade templating with custom CSS
- **Styling**: Dark theme with accent colors
- **Design Pattern**: MVC (Model-View-Controller)

---

## Database Schema

### Categories Table
```
id (Primary Key)
name (String, Required)
description (Text, Nullable)
timestamps (created_at, updated_at)
```

### Products Table
```
id (Primary Key)
name (String, Required)
description (Text, Nullable)
price (Decimal, Required)
stock (Integer, Required)
category_id (Foreign Key to Categories)
timestamps (created_at, updated_at)
```

---

## Sample Data

The application comes with 15 pre-populated categories and 20 sample products:

**Categories:**
Shoes, Dress, T-Shirt, Shirt, Pants, Bags, Makeup, Appliances, Toys, Electronics, Books, Jewelry, Sports, Home & Garden, Health & Beauty

**Products:**
Nike Air Max 270, Adidas Ultraboost 22, Summer Floral Dress, Evening Cocktail Dress, Cotton Crew Neck T-Shirt, Graphic Print T-Shirt, Button-Down Oxford Shirt, Polo Shirt, Blue Jeans, Chinos, Leather Handbag, Backpack, Foundation, Lipstick Set, Blender, Coffee Maker, Building Blocks Set, Stuffed Teddy Bear, and more...

---

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/` | Dashboard |
| GET | `/categories` | List all categories |
| GET | `/categories/create` | Show create form |
| POST | `/categories` | Store new category |
| GET | `/categories/{id}` | View products in category |
| GET | `/categories/{id}/edit` | Show edit form |
| PUT | `/categories/{id}` | Update category |
| DELETE | `/categories/{id}` | Delete category |
| GET | `/products` | List all products |
| GET | `/products/create` | Show create form |
| POST | `/products` | Store new product |
| GET | `/products/{id}/edit` | Show edit form |
| PUT | `/products/{id}` | Update product |
| DELETE | `/products/{id}` | Delete product |

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
