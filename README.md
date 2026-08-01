# Task Management System API

A RESTful Task Management System built with Laravel 11, Sanctum auth, projects, tasks, dashboard reporting, soft deletes, and queued overdue notifications.

## Installation Steps

1. Clone the repository:

   ```bash
   git clone https://github.com/MoEmad2000/TMS.git tmsMohamedEmad
   cd tms
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Copy environment file and generate app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure database credentials in ".env".

5. Run database migrations and seeders:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. Start the application:

   ```bash
   php artisan serve
   ```

## Environment Setup

Required environment variables in ".env":

```env
APP_NAME="Task Management System"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306


QUEUE_CONNECTION=database
MAIL_MAILER=log
```

### Queue Setup

If using queued notifications, configure queue worker:

```bash
php artisan queue:work --tries=1
```

## API Documentation

All API routes are prefixed with "/api" and protected by Laravel Sanctum where required.

### Authentication

- `POST /api/register`
  - Payload: `name`, `email`, `password`, `password_confirmation`, optional `device_name`
  - Returns: authenticated `user` and `token`

- `POST /api/login`
  - Payload: `email`, `password`, optional `device_name`
  - Returns: authenticated `user` and `token`

- `POST /api/logout`
  - Requires: `Authorization: Bearer <token>`
  - Returns: logout confirmation message

### Projects

- `GET /api/projects`
  - List projects for authenticated user

- `POST /api/projects`
  - Payload: `name`, `description`, `status`
  - Creates a project

- `GET /api/projects/{project}`
  - Returns a single project owned by the authenticated user

- `PUT/PATCH /api/projects/{project}`
  - Payload: `name`, `description`, `status`
  - Updates the project

- `DELETE /api/projects/{project}`
  - Soft deletes the project

### Tasks

- `GET /api/tasks`
  - List tasks with optional query filters:
    - `project_id`
    - `status` (`todo`, `in_progress`, `done`)
    - `priority` (`low`, `medium`, `high`)
    - `search` (title partial match)
    - `per_page` for pagination

- `POST /api/projects/{project}/tasks`
  - Payload: `title`, `description`, `priority`, `status`, `due_date`
  - Creates a task within the specified project

- `GET /api/tasks/{task}`
  - Returns task details for authenticated user

- `PUT/PATCH /api/tasks/{task}`
  - Updates task fields

- `DELETE /api/tasks/{task}`
  - Soft deletes the task

### Dashboard

- `GET /api/dashboard`
  - Returns statistics for authenticated user:
    - `total_projects`
    - `active_projects`
    - `total_tasks`
    - `completed_tasks`
    - `pending_tasks`
    - `overdue_tasks`

## Testing

Run feature tests with:

```bash
php artisan test --testsuite=Feature
```

## Notes

- Authentication is handled with Laravel Sanctum.
- Resources use Laravel API resource classes.
- Soft deletes are enabled for both projects and tasks.
- Overdue task notifications are intended for queued handling.
