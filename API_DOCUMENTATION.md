### Endpoints

#### 1. Get All Tasks
- **Method**: `GET`
- **URL**: `/tasks`
- **Response**: 
```json
{
  "data": [
    {
      "id": 1,
      "title": "Task Title",
      "description": "Task Description",
      "status": "pending",
      "created_at": "2025-09-03T07:59:15.000000Z",
      "updated_at": "2025-09-03T07:59:15.000000Z"
    }
  ]
}
```

#### 2. Get Task by ID
- **Method**: `GET`
- **URL**: `/tasks/{id}`
- **Response**: 
```json
{
  "data": {
    "id": 1,
    "title": "Task Title",
    "description": "Task Description",
    "status": "pending",
    "created_at": "2025-09-03T07:59:15.000000Z",
    "updated_at": "2025-09-03T07:59:15.000000Z"
  }
}
```
- **Error Response (404)**:
```json
{
  "message": "Task not found"
}
```

#### 3. Create Task
- **Method**: `POST`
- **URL**: `/tasks`
- **Request Body**:
```json
{
  "title": "Task Title",
  "description": "Task Description",
  "status": "pending"
}
```
- **Response**: 
```json
{
  "data": {
    "id": 1,
    "title": "Task Title",
    "description": "Task Description",
    "status": "pending",
    "created_at": "2025-09-03T07:59:15.000000Z",
    "updated_at": "2025-09-03T07:59:15.000000Z"
  }
}
```

#### 4. Update Task
- **Method**: `PUT`
- **URL**: `/tasks/{id}`
- **Request Body** (all fields optional):
```json
{
  "title": "Updated Task Title",
  "description": "Updated Description",
  "status": "completed"
}
```
- **Response**: 
```json
{
  "data": {
    "id": 1,
    "title": "Updated Task Title",
    "description": "Updated Description",
    "status": "completed",
    "created_at": "2025-09-03T07:59:15.000000Z",
    "updated_at": "2025-09-03T07:59:15.000000Z"
  }
}
```
- **Error Response (404)**:
```json
{
  "message": "Task not found"
}
```

#### 5. Delete Task
- **Method**: `DELETE`
- **URL**: `/tasks/{id}`
- **Response**: 
```json
{
  "message": "Task deleted successfully"
}
```
- **Error Response (404)**:
```json
{
  "message": "Task not found"
}
```

## Status Values

Tasks can have one of the following status values:
- `pending`
- `in_progress`
- `completed`

## Validation Rules

### Create Task
- `title`: required, string, max 255 characters
- `description`: optional, string
- `status`: optional, must be one of: pending, in_progress, completed

### Update Task
- `title`: optional, string, max 255 characters
- `description`: optional, string
- `status`: optional, must be one of: pending, in_progress, completed

## Example Usage

### Create a task
```bash
curl -X POST http://localhost:8000/api/v1/tasks \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Learn Laravel",
    "description": "Complete Laravel tutorial",
    "status": "pending"
  }'
```

### Get all tasks
```bash
curl -X GET http://localhost:8000/api/v1/tasks
```

### Get a specific task
```bash
curl -X GET http://localhost:8000/api/v1/tasks/1
```

### Update a task
```bash
curl -X PUT http://localhost:8000/api/v1/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{
    "status": "completed"
  }'
```

### Delete a task
```bash
curl -X DELETE http://localhost:8000/api/v1/tasks/1
```

## Setup Instructions

1. Install dependencies:
```bash
composer install
```

2. Run migrations:
```bash
php artisan migrate
```

3. Start the development server:
```bash
php artisan serve
```

The API will be available at `http://localhost:8000/api/v1`
