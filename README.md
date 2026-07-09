# User Management REST API with JWT Authentication

A production-ready Laravel REST API for user management with secure JWT authentication, built following clean architecture principles, SOLID design, and Laravel best practices.

## 🚀 Technology Stack

| Component       | Technology                           |
|-----------------|--------------------------------------|
| Framework       | Laravel 12                           |
| Language        | PHP 8.2+                             |
| Database        | MySQL                                |
| Authentication  | JWT (php-open-source-saver/jwt-auth) |
| Architecture    | MVC + Service Layer                  |
| Coding Standard | PSR-12, SOLID, DRY                   |

## 📋 Requirements

- PHP >= 8.2
- Composer >= 2.x
- MySQL >= 5.7 / MariaDB >= 10.3
- PHP Extensions: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath

## 🛠️ Installation Guide

### 1. Clone the Repository

```bash
git clone <repository-url> UserManagementAPI
cd UserManagementAPI
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

```bash
cp .env.example .env
```

Edit `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=user_management_api
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Install & Configure JWT

```bash
# Install JWT package (if not already installed)
composer require php-open-source-saver/jwt-auth

# Publish JWT configuration
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"

# Generate JWT secret key
php artisan jwt:secret
```

### 6. Create Database

```sql
CREATE DATABASE user_management_api;
```

### 7. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

This will create the database tables and seed:
- 1 admin user: `admin@example.com` / `password`
- 10 random test users

### 8. Start the Development Server

```bash
php artisan serve
```

The API will be available at: `http://localhost:8000/api`

---

## 📡 API Documentation

### Base URL

```
http://localhost:8000/api
```

### Authentication

All endpoints (except login) require a JWT token in the `Authorization` header:

```
Authorization: Bearer <your_jwt_token>
```

---

### 🔐 Authentication Endpoints

#### POST `/api/login`

Authenticate a user and receive a JWT token.

**Request:**
```json
{
    "email": "admin@example.com",
    "password": "password"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Login successful.",
    "data": {
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
        "token_type": "bearer",
        "expires_in": 3600,
        "user": {
            "id": 1,
            "name": "Administrator",
            "email": "admin@example.com",
            "created_at": "2024-01-01T00:00:00+00:00",
            "updated_at": "2024-01-01T00:00:00+00:00"
        }
    }
}
```

#### POST `/api/logout`

Invalidate the current JWT token.

**Headers:** `Authorization: Bearer <token>`

**Response (200):**
```json
{
    "success": true,
    "message": "Successfully logged out."
}
```

#### POST `/api/refresh`

Refresh the current JWT token.

**Headers:** `Authorization: Bearer <token>`

**Response (200):**
```json
{
    "success": true,
    "message": "Login successful.",
    "data": {
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
        "token_type": "bearer",
        "expires_in": 3600,
        "user": { ... }
    }
}
```

#### GET `/api/me`

Get the authenticated user's profile.

**Headers:** `Authorization: Bearer <token>`

**Response (200):**
```json
{
    "success": true,
    "message": "Authenticated user retrieved successfully.",
    "data": {
        "id": 1,
        "name": "Administrator",
        "email": "admin@example.com",
        "created_at": "2024-01-01T00:00:00+00:00",
        "updated_at": "2024-01-01T00:00:00+00:00"
    }
}
```

---

### 👥 User Management Endpoints

#### GET `/api/users`

List all users with pagination, search, sort, and filter.

**Query Parameters:**

| Parameter    | Type   | Description                                    |
|-------------|--------|------------------------------------------------|
| `search`    | string | Search by name or email                        |
| `name`      | string | Filter by name (partial match)                 |
| `email`     | string | Filter by email (partial match)                |
| `sort_by`   | string | Sort by: id, name, email, created_at, updated_at |
| `sort_order`| string | Sort direction: asc, desc (default: desc)      |
| `per_page`  | int    | Items per page (default: 15, max: 100)         |
| `page`      | int    | Page number                                    |

**Example:** `GET /api/users?search=john&sort_by=name&sort_order=asc&per_page=10`

**Response (200):**
```json
{
    "success": true,
    "message": "Users retrieved successfully.",
    "data": [
        {
            "id": 1,
            "name": "Administrator",
            "email": "admin@example.com",
            "created_at": "2024-01-01T00:00:00+00:00",
            "updated_at": "2024-01-01T00:00:00+00:00"
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 2,
        "per_page": 15,
        "total": 11,
        "from": 1,
        "to": 15
    },
    "links": {
        "first": "http://localhost:8000/api/users?page=1",
        "last": "http://localhost:8000/api/users?page=2",
        "prev": null,
        "next": "http://localhost:8000/api/users?page=2"
    }
}
```

#### GET `/api/users/{id}`

Get a specific user by ID.

**Response (200):**
```json
{
    "success": true,
    "message": "User retrieved successfully.",
    "data": {
        "id": 1,
        "name": "Administrator",
        "email": "admin@example.com",
        "created_at": "2024-01-01T00:00:00+00:00",
        "updated_at": "2024-01-01T00:00:00+00:00"
    }
}
```

#### POST `/api/users`

Create a new user.

**Request:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "User created successfully.",
    "data": {
        "id": 12,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2024-01-01T00:00:00+00:00",
        "updated_at": "2024-01-01T00:00:00+00:00"
    }
}
```

#### PUT `/api/users/{id}`

Update an existing user.

**Request:**
```json
{
    "name": "John Updated",
    "email": "john.updated@example.com"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "User updated successfully.",
    "data": {
        "id": 12,
        "name": "John Updated",
        "email": "john.updated@example.com",
        "created_at": "2024-01-01T00:00:00+00:00",
        "updated_at": "2024-01-01T00:00:00+00:00"
    }
}
```

#### DELETE `/api/users/{id}`

Soft delete a user.

**Response (200):**
```json
{
    "success": true,
    "message": "User deleted successfully."
}
```

---

### 🗑️ Soft Delete Endpoints

#### GET `/api/users/trashed`

List all soft-deleted users.

**Response (200):**
```json
{
    "success": true,
    "message": "Trashed users retrieved successfully.",
    "data": [
        {
            "id": 12,
            "name": "John Doe",
            "email": "john@example.com",
            "created_at": "2024-01-01T00:00:00+00:00",
            "updated_at": "2024-01-01T00:00:00+00:00",
            "deleted_at": "2024-01-02T00:00:00+00:00"
        }
    ]
}
```

#### POST `/api/users/{id}/restore`

Restore a soft-deleted user.

**Response (200):**
```json
{
    "success": true,
    "message": "User restored successfully.",
    "data": {
        "id": 12,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2024-01-01T00:00:00+00:00",
        "updated_at": "2024-01-01T00:00:00+00:00"
    }
}
```

---

### ❌ Error Responses

#### Validation Error (422)
```json
{
    "success": false,
    "message": "Validation failed.",
    "errors": {
        "email": ["This email address is already registered."],
        "password": ["Password must be at least 8 characters."]
    }
}
```

#### Unauthorized (401)
```json
{
    "success": false,
    "message": "Unauthorized. Please provide a valid token."
}
```

#### Not Found (404)
```json
{
    "success": false,
    "message": "User not found."
}
```

#### Method Not Allowed (405)
```json
{
    "success": false,
    "message": "The HTTP method is not allowed for this endpoint."
}
```

#### Server Error (500)
```json
{
    "success": false,
    "message": "Internal Server Error."
}
```

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php       # JWT Authentication
│   │   └── UserController.php       # User CRUD Operations
│   ├── Requests/
│   │   ├── LoginRequest.php         # Login Validation
│   │   ├── StoreUserRequest.php     # Create User Validation
│   │   └── UpdateUserRequest.php    # Update User Validation
│   └── Resources/
│       └── UserResource.php         # User API Transformer
├── Models/
│   └── User.php                     # User Model (JWTSubject)
├── Services/
│   └── UserService.php              # User Business Logic
└── Traits/
    └── ApiResponse.php              # Standardized JSON Responses

bootstrap/
└── app.php                          # Exception Handling & Route Config

config/
├── auth.php                         # JWT Guard Configuration
└── jwt.php                          # JWT Settings

database/
├── factories/
│   └── UserFactory.php              # User Factory
├── migrations/
│   └── create_users_table.php       # Users Table (with Soft Deletes)
└── seeders/
    ├── DatabaseSeeder.php           # Main Seeder
    └── UserSeeder.php               # User Seeder (Admin + 10 Users)

routes/
└── api.php                          # API Route Definitions
```

## 🔒 Security Features

- ✅ Password hashing (bcrypt via Laravel casts)
- ✅ Mass assignment protection (`$fillable`)
- ✅ Input validation (Form Requests)
- ✅ JWT token authentication
- ✅ Hidden sensitive fields (`password`, `remember_token`)
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ Consistent error responses (no internal detail leakage in production)

## 🔧 Troubleshooting

### JWT Token Not Working
```bash
php artisan jwt:secret --force
php artisan config:clear
```

### Migration Issues
```bash
php artisan migrate:fresh --seed
```

### Route Cache Issues
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### CORS Issues
Install and configure Laravel CORS:
```bash
php artisan config:publish cors
```

## 📝 Useful Commands

```bash
# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Fresh migration with seeding
php artisan migrate:fresh --seed

# List all routes
php artisan route:list

# Clear all caches
php artisan optimize:clear

# Run tests
php artisan test
```

## 📜 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
