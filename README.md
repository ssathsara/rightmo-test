A web application built with Laravel, Inertia.js, and Vue 3, allowing users to manage products with search, sorting, and category filters. It also imports products from an external API.

Features

- Display a paginated list of products.
- Search products by title/category.
- Sort products by price (ascending/descending).
- Filter products by category.
- CRUD operations: view, edit, delete products.
- Import products from an external API automatically.
- Responsive and modern UI with Tailwind CSS.
- Unit tests for Vue components using Vue Test Utils and Vitest/Jest.
- JWT authentication

Installation

<!-- Clone the repository:
 - git clone <repository-url>
 - cd <project-folder> -->


Install PHP dependencies:
- composer install

Install Node dependencies:
- npm install

Copy .env.example to .env and configure your database:
- cp .env.example .env
- php artisan key:generate


Run migrations:
- php artisan migrate


Build assets:
- npm run dev
# or for production
- npm run build


Start the development server:
 -php artisan serve

Running Tests

Unit tests are available for Vue components using Vitest:
 - npx vitest run


Tests include:

Search input functionality

Sort and category filter functionality

Delete button click events

Mocked Inertia router for safe testing

Usage

Access the dashboard at: http://localhost:8000/product_dashboard.

- Use the search bar to find products.
- Use Sort by Price to order products.
- Use the Category dropdown to filter products by category.
- Click View/Edit/Delete buttons to manage products.

Tech Stack

Backend: Laravel 11
Frontend: Vue 3, Inertia.js, Tailwind CSS
HTTP Client: Laravel HTTP Client (Guzzle)
Testing: Vue Test Utils, Vitest / Jest
Database: MySQL

Notes

The product import fetches data from https://fakestoreapi.com/products.
Category and sorting filters are persisted across pagination.
The project uses Inertia.js to maintain SPA-like behavior.