# Project README – Updated with Order Status Workflow

## Overview

This project is a modular Laravel 12 API implementing:

-   Product Management
-   Product Variant Management
-   Real-time Inventory Tracking
-   Stock Movements & Audit Logs
-   Order Placement
-   Order Status Workflow (Pending → Processing → Shipped → Delivered / Cancelled)
-   CSV Import for Products & Variants
-   JWT Authentication
-   Full OpenAPI Documentation
-   Feature & Unit Tests

---

## Order Status Workflow (NEW)

| From Status  | Allowed Transitions       | Auto-Inventory Action  |
| ------------ | ------------------------- | ---------------------- |
| `pending`    | `processing`, `cancelled` | Cancel → Restore stock |
| `processing` | `shipped`, `cancelled`    | Cancel → Restore stock |
| `shipped`    | `delivered`               | —                      |
| `delivered`  | —                         | —                      |
| `cancelled`  | —                         | Stock restored earlier |

This workflow is implemented in:

-   `OrderStatusController`
-   `OrderStatusService`

### API Endpoint:

```
PUT /api/v1/orders/{id}/status
```

---

## Local Setup Instructions

### 1. Clone Repository

```bash
git clone <your-repo-url>
cd your-repo
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Set Database Credentials in `.env`

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. JWT Configuration

```
JWT_SECRET=your_secret_key
```

Generate key:

```bash
php artisan jwt:secret
```

### 6. Migrate + Seed

```bash
php artisan migrate --seed
```

---

## OpenAPI Documentation

Run generator:

```bash
php artisan l5-swagger:generate
```

Swagger UI will be available at:

```bash
{{baseURL}}/api/documentation
```

Postman Collection is available on the following path:

```bash
docs/eCom.postman_collection.json
```

---

## CSV Import Format

CSV Structure:

```bash
name,description,vendor_id,variants
Boots,Leather boots,1,"[{""sku"":""BOOT-V1"",""price"":150,""quantity"":25,""attributes"":{""size"":""42"",""color"":""Red""}}]"
...

```

CSV Sample File is available on the following path:

```bash
docs/test.csv
```

---

## API Authentication Guide

### Login

```
POST /api/v1/login
```

### Body example (raw JSON):

```
{
    "email": "admin@example.com",
    "password": "password"
}

```

---

## Testing Instructions

Run all tests (Unix):

```bash
./vendor/bin/pest
```

Run all tests (Windows):

```bash
php ./vendor/bin/pest
```

---

## Author

**Name:** Md Abdus Salam  
**Email:** masalam.dev@gmail.com  
**GitHub:** https://github.com/aurnob
