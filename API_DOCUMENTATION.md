# Activities Report Management API Documentation

## Overview
This API provides endpoints for managing student activities, user authentication, and administrative functions for the Activities Report Management System.

## Base URL
```
http://localhost:8000/api
```

## Authentication
Most endpoints require authentication using Laravel Sanctum tokens. Include the token in the Authorization header:
```
Authorization: Bearer {your-token}
```

## Endpoints

### Authentication

#### POST /api/login
Authenticate a user and receive an access token.

**Request Body:**
```json
{
    "email": "user@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "role": "student"
    },
    "token": "1|abc123..."
}
```

#### POST /api/register
Register a new user account.

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "student"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Registration successful",
    "user": {
        "name": "John Doe",
        "email": "user@example.com",
        "role": "student"
    },
    "token": "1|abc123..."
}
```

### Student Endpoints

#### GET /api/student/activities
Get list of available activities for students.

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "activities": [
        {
            "id": 1,
            "admin_name": "Admin User",
            "activity_name": "Science Fair",
            "activity_date": "2024-01-15",
            "number_of_participants": 50,
            "current_participants": 25,
            "description": "Annual science fair showcasing student projects",
            "status": "upcoming"
        }
    ]
}
```

#### GET /api/student/profile
Get student profile information and achievements.

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "role": "student"
    },
    "achievements": [
        {
            "id": 1,
            "achieved_at": "2024-01-10T10:00:00Z",
            "activity": {
                "id": 1,
                "activity_name": "Science Fair",
                "admin": {
                    "name": "Admin User"
                }
            }
        }
    ]
}
```

#### POST /api/student/join-activity/{id}
Join an activity as a student.

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Successfully joined activity"
}
```

**Error Response (Activity Full):**
```json
{
    "success": false,
    "message": "Activity is full"
}
```

#### GET /api/student/achievements
Get student achievements.

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "achievements": [
        {
            "id": 1,
            "achieved_at": "2024-01-10T10:00:00Z",
            "activity": {
                "id": 1,
                "activity_name": "Science Fair",
                "admin": {
                    "name": "Admin User"
                }
            }
        }
    ]
}
```

### Admin Endpoints

#### GET /api/admin/activities
Get all activities (admin only).

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "data": [
        {
            "id": 1,
            "admin_name": "Admin User",
            "activity_name": "Science Fair",
            "activity_date": "2024-01-15",
            "number_of_participants": 50,
            "current_participants": 25,
            "description": "Annual science fair showcasing student projects",
            "status": "upcoming"
        }
    ]
}
```

#### POST /api/admin/activities
Create a new activity (admin only).

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "admin_name": "Admin User",
    "activity_name": "Science Fair",
    "activity_date": "2024-01-15",
    "number_of_participants": 50,
    "description": "Annual science fair showcasing student projects"
}
```

**Response:**
```json
{
    "data": {
        "id": 1,
        "admin_name": "Admin User",
        "activity_name": "Science Fair",
        "activity_date": "2024-01-15",
        "number_of_participants": 50,
        "current_participants": 0,
        "description": "Annual science fair showcasing student projects",
        "status": "upcoming"
    }
}
```

#### GET /api/admin/activities/{id}
Get a specific activity (admin only).

#### PUT /api/admin/activities/{id}
Update an activity (admin only).

#### DELETE /api/admin/activities/{id}
Delete an activity (admin only).

#### GET /api/admin/activities/{id}/participants
Get participants for a specific activity (admin only).

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "activity": {
        "id": 1,
        "activity_name": "Science Fair"
    },
    "participants": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "pivot": {
                "status": "pending"
            }
        }
    ]
}
```

#### POST /api/admin/activities/{id}/complete
Mark an activity as completed (admin only).

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Activity 'Science Fair' marked as completed!"
}
```

#### GET /api/admin/dashboard-stats
Get dashboard statistics (admin only).

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "stats": {
        "total_activities": 10,
        "upcoming_activities": 5,
        "completed_activities": 3,
        "total_participants": 150
    }
}
```

## Error Responses

### 401 Unauthorized
```json
{
    "success": false,
    "message": "Invalid credentials"
}
```

### 404 Not Found
```json
{
    "success": false,
    "message": "Activity not found"
}
```

### 422 Validation Error
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password field is required."]
    }
}
```

### 500 Server Error
```json
{
    "success": false,
    "message": "Error message here"
}
```

## Rate Limiting
API requests are rate limited to prevent abuse. The current limits are:
- 60 requests per minute for authenticated users
- 30 requests per minute for unauthenticated users

## Testing the API

### Using cURL
```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'

# Get activities (with token)
curl -X GET http://localhost:8000/api/student/activities \
  -H "Authorization: Bearer {your-token}"
```

### Using Postman
1. Import the API endpoints
2. Set the base URL to `http://localhost:8000/api`
3. For authenticated requests, add the Authorization header with your token

## Web Documentation
Visit `/docs` in your browser to see the interactive API documentation interface. 