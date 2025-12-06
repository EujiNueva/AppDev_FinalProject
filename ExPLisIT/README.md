# ExPLisIT - Boarding House Expense Management System

ExPLisIT is a web-based application built with Laravel for managing expenses and transactions in boarding houses. It provides a streamlined way for boarding house administrators to track expenses, manage boarders, and generate reports, while allowing boarders to view their transactions and balances.

## Features

### For Administrators
- **Group Management**: Create and manage boarding house groups
- **Boarder Approval**: Review and approve boarder registration requests
- **Expense Tracking**: Add, edit, and manage shared expenses
- **Transaction Management**: View all transactions, mark as complete or cancel
- **Reports**: Generate financial reports for the boarding house
- **Dashboard**: Overview of pending approvals, recent transactions, and expenses

### For Boarders
- **Registration**: Apply to join a boarding house group
- **Dashboard**: View personal transactions, balances, and group expenses
- **Transaction History**: Track all financial activities

### General Features
- **Role-based Access**: Separate interfaces for admins and boarders
- **Responsive Design**: Mobile-friendly interface built with Tailwind CSS
- **Real-time Updates**: Live notifications and status updates
- **Secure Authentication**: Laravel's built-in authentication system

## Prerequisites

Before running this application, ensure you have the following installed:

- **PHP 8.2 or higher**
- **Composer** (PHP dependency manager)
- **Node.js and npm** (for frontend assets)
- **SQLite** (database, included with PHP)

## Installation

1. **Clone the repository** (if applicable) or navigate to the project directory:
   ```bash
   cd ExPLisIT
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Set up environment file**:
   ```bash
   cp .env.example .env
   ```
   Configure your `.env` file with appropriate database settings (SQLite is configured by default).

4. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

5. **Run database migrations**:
   ```bash
   php artisan migrate
   ```

6. **Install Node.js dependencies**:
   ```bash
   npm install
   ```

7. **Build frontend assets**:
   ```bash
   npm run build
   ```

## Running the Application

### Development Mode
To run the application in development mode with hot reloading:
```bash
composer run dev
```
This command will start:
- Laravel development server (typically on http://localhost:8000)
- Queue worker for background jobs
- Log tailing
- Vite development server for frontend assets

### Production Mode
For production deployment:
1. Build optimized assets:
   ```bash
   npm run build
   ```
2. Start the Laravel server:
   ```bash
   php artisan serve
   ```

## Usage

### Getting Started
1. **Access the application** at `http://localhost:8000` (or your configured URL)
2. **Register a Group**: Administrators start by registering a boarding house group
3. **Boarder Registration**: Boarders apply to join existing groups
4. **Admin Approval**: Administrators review and approve boarder applications

### User Roles
- **Admin**: Full access to manage groups, expenses, transactions, and reports
- **Boarder**: Limited access to view personal transactions and group expenses

### Key Workflows
1. **Expense Management**: Admins can create expenses that are shared among boarders
2. **Transaction Processing**: System handles payment tracking and completion
3. **Reporting**: Generate financial summaries and transaction histories

## Database Schema

The application uses the following main models:
- **Users**: Authentication and role management
- **Groups**: Boarding house entities
- **Boarders**: Users associated with groups
- **Expenses**: Shared costs within groups
- **Transactions**: Payment records and balances

## Technologies Used

- **Backend**: Laravel 12 (PHP framework)
- **Frontend**: Blade templates with Tailwind CSS
- **Database**: SQLite
- **Build Tool**: Vite
- **Authentication**: Laravel Sanctum/Breeze

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests: `composer run test`
5. Submit a pull request

