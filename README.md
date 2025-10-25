# Project Management App

A Laravel-based web application for managing projects efficiently. Users can create, update, and delete projects with detailed metadata.

---

## Features

- Add new projects with:
  - Title
  - Description
  - Status (Active, Completed, Archived)
  - Manager name
  - Start date
  - End date
- Edit existing projects
- Delete projects
- Project status tracking

---

## Tech Stack

- Laravel 12.0
- PHP
- MySQL
- Vite (for frontend asset bundling)
- Blade templates

---

## Installation

Clone the repository and install dependencies:

git clone https://github.com/lapcevicmarko/Laravel-Project-Management-App.git
cd Laravel-Project-Management-App
composer install
npm install

Copy the example environment file and generate the app key:

cp .env.example .env
php artisan key:generate

Configure your .env file with database credentials:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=project_management_app
DB_USERNAME=root
DB_PASSWORD=

Run migrations and optionally seed the database:

php artisan migrate
php artisan db:seed

Start the development server:

php artisan serve

Visit http://127.0.0.1:8000 to view the app.

---

## Testing

Run unit and feature tests using PHPUnit:

php artisan test

---

## Project Structure

- routes/web.php – Application routes
- app/Models/Task.php – Task model
- app/Http/Controllers/TaskController.php – CRUD logic
- resources/views/ – Blade templates

--- 

## License

This project is open-source and available under the MIT License.

---

## Author

Developed by Marko Lapčević.