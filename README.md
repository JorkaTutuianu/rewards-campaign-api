Start the Environment

Ensure Docker Desktop is running, then:

./vendor/bin/sail up -d

Run Migrations and Seeders
./vendor/bin/sail artisan migrate --seed


This creates:

A test user:
Email: test@example.com
Password: password

Test merchants, products, and a campaign with daily quotas.

🔐 Authentication

Login using the /api/auth/login endpoint to receive a Sanctum token.

Example Request:

POST /api/auth/login
Content-Type: application/json

{
"email": "test@example.com",
"password": "password"
}


Example Response:

{
    "success": true,
    "data": {
    "token": "1|exampletoken123",
    "user": {
        "id": 1,
        "name": "Test User",
        "email": "test@example.com"
        }
    }
}


Use this token in the Authorization header for all subsequent requests:

Authorization: Bearer <your-token>
Accept: application/json

💳 Endpoints
🔸 1. Create Transaction (Play)

URL: POST /api/transactions
Description: Simulates a user transaction. If eligible, grants a cashback reward.

Body Example:

{
"merchant_id": 1,
"product_id": 1,
"amount": 59.99,
"currency": "EUR",
"lang": "en"
}


Success Response:

{
    "success": true,
    "data": {
        "status": "granted",
        "reward": {
        "amount": 10,
        "merchant": {
                "id": 1,
                "name": "Merchant EN"
            },
        "granted_at": "2025-11-12T20:10:03Z"
        }
    }
}

🔸 2. Check Reward Status

URL: GET /api/transactions/status?lang=en
Description: Returns today's reward if already claimed.

Response Example:

{
    "success": true,
    "data": {
    "status": "already_won",
    "reward": {
    "amount": 10,
    "merchant": {
            "id": 1,
            "name": "Merchant EN"
        },
        "granted_at": "2025-11-12T20:10:03Z"
        }
    }
}
