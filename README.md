# Voucher Seat Assignment

A Laravel-based application for managing voucher seat assignments.

## Prerequisites

Before you begin, ensure you have the following installed on your system:

- **PHP 8.3 or higher** - The backend is built with Laravel and requires PHP 8.3+
- **Composer** - PHP dependency manager
- **Node.js** (version 16 or higher recommended) - For frontend build tools and development server
- **npm** - Node.js package manager (comes with Node.js)

## Installation

1. **Clone the repository** (if not already done):
   ```bash
   git clone <repository-url>
   cd voucher-seat-assignment
   ```

2. **Install backend dependencies**:
   ```bash
   cd backend
   composer install
   ```

3. **Install frontend dependencies**:
   ```bash
   cd ../frontend
   npm install
   ```

## Configuration

1. **Set up environment variables**:
   ```bash
   cd backend
   cp .env.example .env
   ```

   Edit the `.env` file to configure your database and other settings as needed.

2. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

## Database Setup

Run the database migrations to set up the required tables:

```bash
php artisan migrate
```

## Running the Application

### Backend (Laravel API Server)

Start the Laravel development server:

```bash
php artisan serve
```

The backend will be available at `http://localhost:8000`.

### Frontend (React Development Server)

In a separate terminal, start the frontend development server:

```bash
cd frontend
npm run dev
```

The frontend will be available at `http://localhost:5173` (or the port shown in the terminal).

### Running Both Simultaneously

You can use the convenience script from the backend directory:

```bash
cd backend
composer run dev
```

This will start the Laravel server, queue worker, and frontend dev server concurrently.