# Salon Management System (SaaS)

A comprehensive, multi-tenant SaaS application for managing hair salons, beauty parlors, and spa centers. Built with a modern, high-performance tech stack including **Laravel**, **Livewire**, and **Flux**, this platform provides complete data isolation for each salon through domain-based multi-tenancy.

## 🚀 Features

- **Multi-Tenant Architecture**: Complete data isolation with separate databases for each tenant using `stancl/tenancy`.
- **Domain-Based Routing**: Each salon gets its own dedicated domain or subdomain.
- **Appointment & Customer Management**: Seamless scheduling and client tracking.
- **Service & Staff Management**: Organize salon services, employee schedules, and commissions.
- **Financial & Transaction Tracking**: Integrated point-of-sale capabilities and transaction logging.
- **Modern Tech Stack**: Fast and reactive frontend built with **Livewire Volt & Flux**.

## 🛠️ Technology Stack

- **Backend**: Laravel 12.0, PHP 8.2+
- **Frontend**: Livewire Volt & Flux, Tailwind CSS
- **Multi-Tenancy**: Tenancy for Laravel (`stancl/tenancy`)
- **Infrastructure**: Docker & Nginx, Laravel Sail

## ⚙️ Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- Docker (optional but recommended)

### Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/naif-saleh/salon-management-system.git
   cd salon-management-system
   ```

2. **Install PHP and Node dependencies:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configure your database settings in the `.env` file, and set `CENTRAL_DOMAIN=localhost`.*

4. **Run Central Migrations:**
   ```bash
   php artisan migrate
   ```

5. **Start the Development Server:**
   ```bash
   composer dev
   ```

### Tenant Setup

Create a new tenant with an isolated database and map it to a domain:
```bash
php artisan tenant:create acme-salon acme-salon.localhost
```
*Note: Make sure to map `acme-salon.localhost` to `127.0.0.1` in your local hosts file.*

Run migrations for your tenants:
```bash
php artisan tenants:migrate
```
For more detailed information on tenancy setup, see [TENANCY_SETUP.md](./TENANCY_SETUP.md).

## 📄 License
This project is licensed under the [MIT License](LICENSE).
