# Laravel Tenancy Setup - SaaS Multi-Tenancy

This application is now configured as a SaaS (Software as a Service) application with domain-based multi-tenancy using [stancl/tenancy](https://tenancyforlaravel.com/).

## Architecture

- **Central Database**: Stores tenant information and domains
- **Tenant Databases**: Each tenant has its own isolated database
- **Domain-Based Routing**: Each tenant is accessed via their own domain

## Setup Instructions

### 1. Environment Configuration

Add to your `.env` file:

```env
# Central domain (your main domain)
CENTRAL_DOMAIN=localhost

# Tenant database configuration (optional, defaults to main DB config)
TENANT_DB_DRIVER=mysql
TENANT_DB_HOST=127.0.0.1
TENANT_DB_PORT=3306
TENANT_DB_USERNAME=root
TENANT_DB_PASSWORD=
```

### 2. Run Central Migrations

```bash
php artisan migrate
```

This creates the `tenants` and `domains` tables in your central database.

### 3. Create a Tenant

```bash
php artisan tenant:create {tenant-id} {domain}
```

Example:
```bash
php artisan tenant:create acme-salon acme-salon.localhost
```

### 4. Run Tenant Migrations

After creating a tenant, run migrations for that tenant:

```bash
php artisan tenants:migrate --tenants={tenant-id}
```

Or migrate all tenants:
```bash
php artisan tenants:migrate
```

### 5. Configure DNS / Hosts File

For local development, add tenant domains to your `/etc/hosts` file (Linux/Mac) or `C:\Windows\System32\drivers\etc\hosts` (Windows):

```
127.0.0.1 acme-salon.localhost
127.0.0.1 another-salon.localhost
```

For production, configure DNS records to point tenant domains to your server.

## Tenant Management Commands

### Create Tenant
```bash
php artisan tenant:create {id} {domain}
```

### Delete Tenant
```bash
php artisan tenant:delete {id}
```

### List Tenants
```bash
php artisan tenants:list
```

### Run Migrations for Specific Tenant
```bash
php artisan tenants:migrate --tenants={tenant-id}
```

### Run Migrations for All Tenants
```bash
php artisan tenants:migrate
```

### Seed Tenant Database
```bash
php artisan tenants:seed --tenants={tenant-id}
```

## How It Works

1. **Domain Detection**: When a request comes in, the `InitializeTenancyByDomain` middleware checks the domain
2. **Tenant Resolution**: The system looks up the tenant associated with that domain
3. **Database Switching**: The application switches to the tenant's database
4. **Isolation**: Each tenant's data is completely isolated in their own database

## Tenant Database Structure

Each tenant database contains:
- Users
- Customers
- Services
- Employees
- Transactions
- Transaction Items

All tenant-specific data is stored in separate databases, ensuring complete data isolation.

## Central Database Structure

The central database contains:
- `tenants` table: Stores tenant information
- `domains` table: Maps domains to tenants
- `users` table: Central admin users (if needed)

## Notes

- Each tenant has complete data isolation
- Tenant databases are created automatically when a tenant is created
- All existing migrations have been copied to `database/migrations/tenant/` for tenant databases
- The central domain (configured in `CENTRAL_DOMAIN`) is excluded from tenancy

