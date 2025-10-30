# API Documentation

Complete API reference for the Car Lease Management System.

## Base URL

```
http://localhost:8000/api
```

## Authentication

All endpoints except registration and login require authentication using Laravel Sanctum.

### Headers

```http
Content-Type: application/json
Accept: application/json
Authorization: Bearer {your-token}
```

---

## Authentication Endpoints

### Register

Create a new user account.

```http
POST /api/auth/register
```

**Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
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
    },
    "token": "1|abc123..."
  }
}
```

---

### Login

Authenticate and receive an API token.

```http
POST /api/auth/login
```

**Body:**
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
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
    },
    "token": "2|xyz789..."
  }
}
```

**Error (401):**
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

---

### Get Current User

Get authenticated user information.

```http
GET /api/user
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com",
  }
}
```

---

### Logout

Revoke the current access token.

```http
POST /api/auth/logout
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

## Vehicle Endpoints

### List All Vehicles

Get a paginated list of all vehicles.

```http
GET /api/vehicles
Authorization: Bearer {token}
```

**Query Parameters:**
- `page` (optional): Page number (default: 1)
- `per_page` (optional): Items per page (default: 15)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "make": "Toyota",
        "model": "Camry",
        "year": 2024,
        "vin": "1HGBH41JXMN109186",
        "type": "sedan",
        "status": "available",
        "purchase_price": 28000.00,
        "current_value": 28000.00,
      }
    ],
    "per_page": 15,
    "total": 15
  }
}
```

---

### Get Single Vehicle

Get details of a specific vehicle.

```http
GET /api/vehicles/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "make": "Toyota",
    "model": "Camry",
    "year": 2024,
    "vin": "1HGBH41JXMN109186",
    "type": "sedan",
    "status": "available",
    "purchase_price": 28000.00,
    "current_value": 28000.00,
    "lease_offers": [
      {
        "id": 1,
        "monthly_rate": 450.00,
        "term_months": 36
      }
    ]
  }
}
```

**Error (404):**
```json
{
  "success": false,
  "message": "Vehicle not found"
}
```

---

### Create Vehicle

Create a new vehicle. **Admin only**.

```http
POST /api/vehicles
Authorization: Bearer {token}
```

**Body:**
```json
{
  "make": "Honda",
  "model": "Accord",
  "year": 2024,
  "vin": "1HGBH41JXMN109187",
  "type": "sedan",
  "status": "available",
  "purchase_price": 30000.00,
  "current_value": 30000.00
}
```

**Valid types**: `sedan`, `suv`, `truck`, `coupe`, `hatchback`
**Valid statuses**: `available`, `leased`, `maintenance`, `sold`

**Response (201):**
```json
{
  "success": true,
  "message": "Vehicle created successfully",
  "data": {
    "id": 16,
    "make": "Honda",
    "model": "Accord",
    "year": 2024,
    "vin": "1HGBH41JXMN109187"
  }
}
```

---

### Update Vehicle

Update an existing vehicle. **Admin only**.

```http
PUT /api/vehicles/{id}
Authorization: Bearer {token}
```

**Body:**
```json
{
  "status": "leased",
  "current_value": 27500.00
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Vehicle updated successfully",
  "data": {
    "id": 1,
    "status": "leased",
    "current_value": 27500.00
  }
}
```

---

### Delete Vehicle

Delete a vehicle. **Admin only**.

```http
DELETE /api/vehicles/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Vehicle deleted successfully"
}
```

---

## Lease Offer Endpoints

### List All Lease Offers

Get all available lease offers.

```http
GET /api/lease-offers
Authorization: Bearer {token}
```

**Query Parameters:**
- `page` (optional): Page number
- `vehicle_id` (optional): Filter by vehicle

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "vehicle_id": 1,
        "monthly_rate": 450.00,
        "term_months": 36,
        "down_payment": 3000.00,
        "annual_mileage_limit": 12000,
        "excess_mileage_charge": 0.25,
        "status": "active",
        "vehicle": {
          "id": 1,
          "make": "Toyota",
          "model": "Camry",
          "year": 2024
        }
      }
    ]
  }
}
```

---

### Get Single Lease Offer

Get details of a specific lease offer.

```http
GET /api/lease-offers/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "vehicle_id": 1,
    "monthly_rate": 450.00,
    "term_months": 36,
    "down_payment": 3000.00,
    "annual_mileage_limit": 12000,
    "excess_mileage_charge": 0.25,
    "status": "active",
    "created_by": 2,
    "vehicle": {
      "id": 1,
      "make": "Toyota",
      "model": "Camry",
      "year": 2024,
      "type": "sedan"
    },
    "created_by_user": {
      "id": 2,
      "name": "Sales Representative",
      "email": "sales@example.com"
    }
  }
}
```

---

### Create Lease Offer

Create a new lease offer. **Admin/Sales only**.

```http
POST /api/lease-offers
Authorization: Bearer {token}
```

**Body:**
```json
{
  "vehicle_id": 1,
  "monthly_rate": 500.00,
  "term_months": 48,
  "down_payment": 5000.00,
  "annual_mileage_limit": 15000,
  "excess_mileage_charge": 0.30,
  "status": "active"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Lease offer created successfully",
  "data": {
    "id": 31,
    "vehicle_id": 1,
    "monthly_rate": 500.00,
    "term_months": 48
  }
}
```

---

## Lease Quote Endpoints (Customer)

### List My Quotes

Get all quotes for the authenticated customer.

```http
GET /api/lease-quotes
Authorization: Bearer {token}
```

**Role**: Customer only

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "lease_offer_id": 1,
      "customer_id": 5,
      "status": "pending",
      "monthly_payment": 450.00,
      "total_cost": 16200.00,
      "down_payment": 3000.00,
      "lease_offer": {
        "id": 1,
        "vehicle": {
          "make": "Toyota",
          "model": "Camry",
          "year": 2024
        }
      },
    }
  ]
}
```

---

### Get Single Quote

Get details of a specific quote.

```http
GET /api/lease-quotes/{id}
Authorization: Bearer {token}
```

**Role**: Customer only (own quotes)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "lease_offer_id": 1,
    "customer_id": 5,
    "status": "pending",
    "monthly_payment": 450.00,
    "total_cost": 16200.00,
    "down_payment": 3000.00,
    "notes": "Looking for a reliable sedan",
    "lease_offer": {
      "id": 1,
      "term_months": 36,
      "vehicle": {
        "make": "Toyota",
        "model": "Camry"
      }
    }
  }
}
```

---

### Create Quote

Create a quote request for a lease offer.

```http
POST /api/lease-quotes/offers/{offerId}
Authorization: Bearer {token}
```

**Role**: Customer only

**Body (optional):**
```json
{
  "notes": "I'm interested in this lease. Can we negotiate the down payment?"
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Quote created successfully",
  "data": {
    "id": 15,
    "lease_offer_id": 1,
    "customer_id": 5,
    "status": "pending",
    "monthly_payment": 450.00,
    "total_cost": 16200.00,
    "down_payment": 3000.00
  }
}
```

---

## Admin/Sales Quote Management

### List All Quotes

Get all quotes in the system. **Admin/Sales only**.

```http
GET /api/admin/lease-quotes
Authorization: Bearer {token}
```

**Query Parameters:**
- `status` (optional): Filter by status (`pending`, `approved`, `rejected`)
- `customer_id` (optional): Filter by customer

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "customer": {
        "id": 5,
        "name": "Customer Name",
        "email": "customer@example.com"
      },
      "lease_offer": {
        "id": 1,
        "vehicle": {
          "make": "Toyota",
          "model": "Camry"
        }
      },
      "status": "pending",
      "monthly_payment": 450.00,
    }
  ]
}
```

---

### Get Single Quote (Admin)

Get detailed quote information. **Admin/Sales only**.

```http
GET /api/admin/lease-quotes/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "customer": {
      "id": 5,
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "555-1234"
    },
    "lease_offer": {
      "id": 1,
      "vehicle": {
        "make": "Toyota",
        "model": "Camry",
        "year": 2024
      },
      "term_months": 36,
      "monthly_rate": 450.00
    },
    "status": "pending",
    "notes": "Customer notes here",
  }
}
```

---

### Update Quote Status

Approve or reject a quote. **Admin/Sales only**.

```http
PUT /api/admin/lease-quotes/{id}/status
Authorization: Bearer {token}
```

**Body:**
```json
{
  "status": "approved",
  "admin_notes": "Quote approved after credit check"
}
```

**Valid statuses**: `pending`, `approved`, `rejected`

**Response (200):**
```json
{
  "success": true,
  "message": "Quote status updated successfully",
  "data": {
    "id": 1,
    "status": "approved",
    "admin_notes": "Quote approved after credit check"
  }
}
```

---

## Contract Management (Admin/Sales)

### List All Contracts

Get all lease contracts. **Admin/Sales only**.

```http
GET /api/admin/contracts
Authorization: Bearer {token}
```

**Query Parameters:**
- `status` (optional): Filter by status (`active`, `completed`, `terminated`)
- `customer_id` (optional): Filter by customer

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "lease_quote_id": 1,
      "customer": {
        "id": 5,
        "name": "John Doe",
        "email": "john@example.com"
      },
      "vehicle": {
        "make": "Toyota",
        "model": "Camry",
        "year": 2024
      },
      "status": "active",
      "start_date": "2025-11-01",
      "end_date": "2028-10-31",
      "monthly_payment": 450.00
    }
  ]
}
```

---

### Get Single Contract

Get detailed contract information. **Admin/Sales only**.

```http
GET /api/admin/contracts/{id}
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "lease_quote_id": 1,
    "customer_id": 5,
    "vehicle_id": 1,
    "status": "active",
    "start_date": "2025-11-01",
    "end_date": "2028-10-31",
    "monthly_payment": 450.00,
    "down_payment": 3000.00,
    "total_amount": 16200.00,
    "customer": {
      "id": 5,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "vehicle": {
      "id": 1,
      "make": "Toyota",
      "model": "Camry",
      "year": 2024,
      "vin": "1HGBH41JXMN109186"
    },
    "lease_quote": {
      "id": 1,
    }
  }
}
```

---

## Error Responses

### Validation Error (422)

```json
{
  "success": false,
  "message": "The given data was invalid",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### Unauthorized (401)

```json
{
  "success": false,
  "message": "Unauthenticated"
}
```

### Forbidden (403)

```json
{
  "success": false,
  "message": "You do not have permission to perform this action"
}
```

### Not Found (404)

```json
{
  "success": false,
  "message": "Resource not found"
}
```

### Server Error (500)

```json
{
  "success": false,
  "message": "An error occurred while processing your request"
}
```

---

## Status Codes

- `200` - OK (successful GET, PUT, DELETE)
- `201` - Created (successful POST)
- `400` - Bad Request
- `401` - Unauthorized (authentication required)
- `403` - Forbidden (insufficient permissions)
- `404` - Not Found
- `422` - Unprocessable Entity (validation errors)
- `500` - Internal Server Error

---

## Rate Limiting

API requests are rate limited to prevent abuse:

- **Authenticated requests**: 60 requests per minute
- **Login attempts**: 5 requests per minute

Rate limit headers are included in responses:
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
```

---

## Testing with cURL

### Login Example

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

### Authenticated Request Example

```bash
curl -X GET http://localhost:8000/api/vehicles \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

---

## Postman Collection

Import the following environment variables in Postman:

- `base_url`: `http://localhost:8000`
- `token`: (set after login)

Use `{{base_url}}/api/auth/login` and save the token to `{{token}}` variable.

---

For more information, see [README.md](README.md).
