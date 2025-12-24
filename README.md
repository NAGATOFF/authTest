# authTest

## Description
**authTest** is a Laravel project focused on user authentication. It includes **registration, login, logout**, and basic user management features. This project demonstrates clean code practices, secure authentication, and integration with a MySQL database.

---

## Features
- User registration with validation
- Login and logout functionality
- Password encryption with Laravel's built-in hashing
- User profile management
- Secure routes using middleware
- Responsive UI using Blade templates
- Example CRUD functionality (optional)

---

## Technologies Used
- **Backend:** Laravel (PHP)  
- **Frontend:** HTML, CSS, JavaScript, Blade templates  
- **Database:** MySQL  
- **Tools:** Git, GitHub, XAMPP/Localhost, VS Code, Postman  

---

## Installation
Follow these steps to run the project locally:

```bash
# 1. Clone the repository
git clone https://github.com/NAGATOFF/authTest.git

# 2. Navigate into the project folder
cd authTest

# 3. Install dependencies
composer install

# 4. Copy the example environment file and generate app key
cp .env.example .env
php artisan key:generate

# 5. Configure your database in the .env file

# 6. Run migrations
php artisan migrate

# 7. Start the local development server
php artisan serve
