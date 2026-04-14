# Run This Project
1. composer install
2. npm install
3. npm run build:css

4. Create Database (adjust in .env)
    - Create database named restapi_demo
5. php spark migrate
6. php spark serve

# API Documentation

## Authentication

- All API endpoints require a Bearer token authentication.
- To get a token, use the following endpoint:
    - POST /api/auth/login
    - Request body: { "username": "username", "password": "password" }
    - Response: { "status": "success", "token": "token" }

## Endpoints

### Electric Usage

- GET /api/electric-usage
    - Get all electric usage records
    - Response: { "status": "success", "data": [...] }

- GET /api/electric-usage/:id
    - Get electric usage record by id
    - Response: { "status": "success", "data": { ... } }

- POST /api/electric-usage
    - Create electric usage record
    - Request body: { "record_date": "YYYY-MM-DD", "reading_value": "numeric", "usage_kwh": "numeric" }
    - Response: { "status": "success", "message": "Record created", "id": "id" }

- PUT /api/electric-usage/:id
    - Update electric usage record
    - Request body: { "record_date": "YYYY-MM-DD", "reading_value": "numeric", "usage_kwh": "numeric" }
    - Response: { "status": "success", "message": "Record updated" }

- DELETE /api/electric-usage/:id
    - Delete electric usage record
    - Response: { "status": "success", "message": "Record deleted" }