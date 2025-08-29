# Authentication API Documentation

This document describes the authentication endpoints for the woodapp_be API.

## Base URL
```
http://your-domain.com/api
```

## Authentication Endpoints

### 1. Register User
**POST** `/auth/register`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "address": "123 Main St",
    "phone": "+1234567890"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "address": "123 Main St",
            "phone": "+1234567890",
            "email_verified_at": null,
            "created_at": "2025-08-28T10:00:00.000000Z",
            "updated_at": "2025-08-28T10:00:00.000000Z"
        },
        "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz...",
        "token_type": "Bearer"
    }
}
```

### 2. Login User
**POST** `/auth/login`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "address": "123 Main St",
            "phone": "+1234567890",
            "email_verified_at": null,
            "created_at": "2025-08-28T10:00:00.000000Z",
            "updated_at": "2025-08-28T10:00:00.000000Z"
        },
        "token": "2|AbCdEfGhIjKlMnOpQrStUvWxYz...",
        "token_type": "Bearer"
    }
}
```

### 3. Get Current User
**GET** `/auth/me`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "address": "123 Main St",
            "phone": "+1234567890",
            "email_verified_at": null,
            "created_at": "2025-08-28T10:00:00.000000Z",
            "updated_at": "2025-08-28T10:00:00.000000Z"
        }
    }
}
```

### 4. Logout User
**POST** `/auth/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Logout successful"
}
```

### 5. Refresh Token
**POST** `/auth/refresh`

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Token refreshed successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "address": "123 Main St",
            "phone": "+1234567890",
            "email_verified_at": null,
            "created_at": "2025-08-28T10:00:00.000000Z",
            "updated_at": "2025-08-28T10:00:00.000000Z"
        },
        "token": "3|AbCdEfGhIjKlMnOpQrStUvWxYz...",
        "token_type": "Bearer"
    }
}
```

## Error Responses

### Validation Error (422)
```json
{
    "success": false,
    "message": "Login failed",
    "errors": {
        "email": ["The provided credentials are incorrect."]
    }
}
```

### Server Error (500)
```json
{
    "success": false,
    "message": "Registration failed",
    "error": "Database connection failed"
}
```

### Unauthorized (401)
```json
{
    "message": "Unauthenticated."
}
```

## Usage Notes

1. **Token Usage**: Include the token in the Authorization header as `Bearer {token}` for protected routes.

2. **Token Expiration**: Tokens don't expire by default in Laravel Sanctum, but you can configure expiration in the `sanctum.php` config file.

3. **CORS**: Make sure to configure CORS settings if your frontend is on a different domain.

4. **Rate Limiting**: Consider adding rate limiting to prevent brute force attacks on login endpoints.

5. **Password Requirements**: Passwords must be at least 8 characters and include confirmation.

## Testing with cURL

### Register
```bash
curl -X POST http://your-domain.com/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Login
```bash
curl -X POST http://your-domain.com/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Get User (with token)
```bash
curl -X GET http://your-domain.com/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```
