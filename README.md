TaskList – Laravel CRUD Application

A simple and clean Task Management (CRUD) application built with Laravel
as part of a Udemy course project.
The application allows users to create, edit, update and delete tasks
using a modern Laravel workflow.

------------------------------------------------------------------------

🚀 Features

-   Create, Read, Update and Delete tasks (CRUD)
-   Form validation using Form Request
-   Clean Blade templates with reusable layouts
-   Laravel MVC architecture
-   Database migrations and seeders
-   Tailwind CSS for basic styling

------------------------------------------------------------------------

🛠️ Built With

-   Laravel
-   PHP
-   Blade Templates
-   MySQL
-   Tailwind CSS
-   Laragon (local development)

------------------------------------------------------------------------

📂 Project Structure

-   app/Models – Eloquent models
-   app/Http/Controllers – Application logic
-   app/Http/Requests – Form validation
-   resources/views – Blade views
-   routes/web.php – Web routes
-   database/migrations – Database schema

------------------------------------------------------------------------

⚙️ Installation

git clone https://github.com/Kostas-Kara08/udemy-tasklist-laravel.git
cd udemy-tasklist-laravel
composer install
npm install

Create environment file:

cp .env.example .env

Generate application key:

php artisan key:generate

Configure your database credentials in .env, then run:

php artisan migrate –seed

Run the development server:

php artisan serve

------------------------------------------------------------------------

🧪 Testing

php artisan test

------------------------------------------------------------------------

🎓 Purpose

This project was created as part of a Udemy Laravel course to
practice: - Laravel fundamentals - MVC pattern - CRUD operations -
Validation and database migrations
