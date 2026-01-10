# Task Management Application

A full-stack Task Management System built with Laravel 12 (Backend REST API) and Vue.js 3 (Frontend) using Composition API.

## Features

### Core Features
- ✅ Complete CRUD operations for tasks
- ✅ RESTful API with Laravel
- ✅ Vue.js 3 frontend with Composition API
- ✅ Form validation on both frontend and backend
- ✅ Responsive and modern UI design

### Bonus Features
- ✅ **Task Filtering** by status (pending, in_progress, completed)
- ✅ **Pagination** (10 tasks per page)
- ✅ **Soft Deletes** - Deleted tasks are preserved in database
- ✅ **Docker Setup** - Complete containerized environment

### Code Quality
- ✅ PSR-12 coding standards
- ✅ SOLID principles implementation
- ✅ Form Request classes for validation
- ✅ API Resources for response formatting
- ✅ Comprehensive error handling
- ✅ 12 comprehensive feature tests

## Technology Stack

- **Backend:** Laravel 12, PHP 8.2
- **Frontend:** Vue.js 3 (Composition API), Vite
- **Database:** MySQL 8.0
- **Containerization:** Docker & Docker Compose
- **Testing:** PHPUnit with SQLite in-memory database

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Installation](#installation)
3. [Running the Application](#running-the-application)
4. [Running Tests](#running-tests)
5. [API Documentation](#api-documentation)
6. [Project Structure](#project-structure)
7. [Bonus Features](#bonus-features-implemented)

---

## Prerequisites

### Without Docker
- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 8.0

### With Docker
- Docker
- Docker Compose

---

## Installation

### Option 1: Using Docker

1. **Clone the repository:**
```bash
git clone git@github.com:arunavaghsh84/task-app-arunava-ghosh.git
cd task-app-arunava-ghosh
```

2. **Start Docker containers:**
```bash
docker-compose up -d
```

3. **Install PHP dependencies:**
```bash
docker-compose exec app composer install
```

4. **Install Node dependencies:**
```bash
docker-compose exec node npm install
```

5. **Set up environment:**
```bash
docker-compose exec app cp .env.example .env
docker-compose exec app php artisan key:generate
```

6. **Run migrations and seeders:**
```bash
docker-compose exec app php artisan migrate --seed
```

7. **Build frontend assets:**
```bash
docker-compose exec node npm run build
```

### Option 2: Local Installation

1. **Clone the repository:**
```bash
git clone git@github.com:arunavaghsh84/task-app-arunava-ghosh.git
cd task-app-arunava-ghosh
```

2. **Install PHP dependencies:**
```bash
composer install
```

3. **Install Node dependencies:**
```bash
npm install
```

4. **Set up environment:**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure database in `.env`:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_app_arunava_ghosh
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. **Create database (Optional):**
```bash
mysql -u root -p
CREATE DATABASE task_app_arunava_ghosh;
exit;
```

7. **Run migrations and seeders:**
```bash
php artisan migrate --seed
```

8. **Build frontend assets:**
```bash
npm run build
```

---

## Running the Application

### With Docker

The application will be available at:
- **Frontend/API:** http://localhost:8000
- **MySQL:** localhost:3307

To start the development server:
```bash
docker-compose exec node npm run dev
```

### Without Docker

1. **Start Laravel development server:**
```bash
php artisan serve
```

2. **Start Vite development server (in another terminal):**
```bash
npm run dev
```

3. **Access the application:**
- Frontend: http://localhost:8000
- API Endpoints: http://localhost:8000/api

---

## Running Tests

### Run specific test file:
```bash
php artisan test tests/Feature/TaskApiTest.php
```

### Test Suite Includes:
- ✅ Create task successfully (201 status)
- ✅ Create task validation failure (422 status)
- ✅ List all tasks with pagination
- ✅ Update task successfully
- ✅ Delete task (soft delete)
- ✅ Filter tasks by status
- ✅ Pagination functionality
- ✅ Soft deleted tasks not shown

---

## API Documentation

Base URL: `http://localhost:8000/api`

### 1. List All Tasks

**Endpoint:** `GET /api/tasks`

**Query Parameters:**
- `page` (optional) - Page number for pagination (default: 1)
- `status` (optional) - Filter by status: `pending`, `in_progress`, `completed`

**Example Request:**
```bash
curl -X GET "http://localhost:8000/api/tasks?page=1&status=pending"
```

**Success Response (200 OK):**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Complete project documentation",
      "description": "Write comprehensive API documentation",
      "status": "pending",
      "due_date": "2026-01-15",
      "created_at": "2026-01-09T12:00:00.000000Z",
      "updated_at": "2026-01-09T12:00:00.000000Z"
    }
  ],
  "meta": {
    "total": 25,
    "count": 10,
    "per_page": 10,
    "current_page": 1,
    "total_pages": 3
  }
}
```

---

### 2. Create New Task

**Endpoint:** `POST /api/tasks`

**Request Body:**
```json
{
  "title": "Complete project documentation",
  "description": "Write comprehensive API documentation",
  "status": "pending",
  "due_date": "2026-01-15"
}
```

**Field Validations:**
- `title` - Required, string, max 255 characters
- `description` - Optional, string
- `status` - Required, enum: `pending`, `in_progress`, `completed`
- `due_date` - Optional, date, must be today or future date

**Example Request:**
```bash
curl -X POST "http://localhost:8000/api/tasks" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Complete project documentation",
    "description": "Write comprehensive API documentation",
    "status": "pending",
    "due_date": "2026-01-15"
  }'
```

**Success Response (201 Created):**
```json
{
  "data": {
    "id": 1,
    "title": "Complete project documentation",
    "description": "Write comprehensive API documentation",
    "status": "pending",
    "due_date": "2026-01-15",
    "created_at": "2026-01-09T12:00:00.000000Z",
    "updated_at": "2026-01-09T12:00:00.000000Z"
  }
}
```

**Validation Error Response (422 Unprocessable Entity):**
```json
{
  "message": "The title field is required. (and 1 more error)",
  "errors": {
    "title": ["The title field is required."],
    "status": ["The status field is required."]
  }
}
```

---

### 3. Update Task

**Endpoint:** `PUT /api/tasks/{id}`

**Request Body:** (All fields optional)
```json
{
  "title": "Updated task title",
  "description": "Updated description",
  "status": "in_progress",
  "due_date": "2026-01-20"
}
```

**Example Request:**
```bash
curl -X PUT "http://localhost:8000/api/tasks/1" \
  -H "Content-Type: application/json" \
  -d '{
    "status": "in_progress"
  }'
```

**Success Response (200 OK):**
```json
{
  "data": {
    "id": 1,
    "title": "Complete project documentation",
    "description": "Write comprehensive API documentation",
    "status": "in_progress",
    "due_date": "2026-01-15",
    "created_at": "2026-01-09T12:00:00.000000Z",
    "updated_at": "2026-01-09T12:30:00.000000Z"
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "message": "Task not found."
}
```

---

### 4. Delete Task

**Endpoint:** `DELETE /api/tasks/{id}`

**Example Request:**
```bash
curl -X DELETE "http://localhost:8000/api/tasks/1"
```

**Success Response (204 No Content):**
```
(Empty response body)
```

**Error Response (404 Not Found):**
```json
{
  "message": "Task not found."
}
```

---

## Project Structure

```
task-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── TaskController.php
│   │   ├── Requests/
│   │   │   ├── StoreTaskRequest.php
│   │   │   └── UpdateTaskRequest.php
│   │   └── Resources/
│   │       ├── TaskResource.php
│   │       └── TaskCollection.php
│   └── Models/
│       └── Task.php
├── database/
│   ├── factories/
│   │   └── TaskFactory.php
│   ├── migrations/
│   │   └── xxxx_create_tasks_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── TaskSeeder.php
├── resources/
│   ├── js/
│   │   ├── components/
│   │   │   ├── TaskForm.vue
│   │   │   ├── TaskItem.vue
│   │   │   └── TaskList.vue
│   │   ├── composables/
│   │   │   └── useTaskApi.js
│   │   ├── App.vue
│   │   └── app.js
│   └── views/
│       └── app.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
│   └── Feature/
│       └── TaskApiTest.php
├── docker-compose.yml
├── Dockerfile
└── README.md
```

---

## Bonus Features Implemented

### 1. Task Filtering by Status
Filter tasks by status using query parameter:
```bash
GET /api/tasks?status=pending
GET /api/tasks?status=in_progress
GET /api/tasks?status=completed
```

### 2. Pagination
- Automatic pagination with 10 items per page
- Navigate through pages using `?page=N` parameter
- Pagination metadata in response (total, current_page, total_pages)

### 3. Soft Deletes
- Deleted tasks are soft-deleted (preserved in database with `deleted_at` timestamp)
- Soft-deleted tasks don't appear in normal queries
- Can be recovered if needed using Laravel's soft delete features

### 4. Docker Setup
- Complete Docker Compose configuration
- Services: PHP-FPM, Nginx, MySQL, Node.js
- One-command setup: `docker-compose up -d`
- Isolated development environment

---

## Code Quality & Best Practices

### PSR-12 Compliance
- Proper indentation and formatting
- Consistent naming conventions
- Complete DocBlocks for all classes and methods

### SOLID Principles
- **Single Responsibility:** Each class has one clear purpose
- **Open/Closed:** Extensible through inheritance
- **Dependency Injection:** Dependencies injected through constructors
- **Proper Separation:** Controllers, Models, Requests, Resources are separate

### Error Handling
- Try-catch blocks for all database operations
- Appropriate HTTP status codes (200, 201, 204, 404, 422, 500)
- User-friendly error messages
- Logging for debugging

### Testing
- 8 comprehensive feature tests
- Database transactions for test isolation
- Factory-based test data generation
- All core functionality and edge cases covered
