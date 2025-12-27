# WhatsApp AI Grocery Ordering System - Testing Guide

## 📋 Overview

This system allows users to order groceries via WhatsApp by:

1. Sending a message with items they need (e.g., "I need milk and bread")
2. AI extracts items and matches them to your products database
3. System replies with available products and prices
4. User confirms with "YES" to place the order

## 🚀 Setup Instructions

### 1. Run Migrations

```bash
php artisan migrate
```

### 2. Seed Products

```bash
php artisan db:seed
```

### 3. Configure AI Provider in `.env`

Choose ONE:

#### Option A: OpenAI (GPT-3.5/4)

```env
AI_PROVIDER=openai
OPENAI_API_KEY=sk-your-api-key-here
```

Get key: https://platform.openai.com/api-keys

#### Option B: Groq (Faster & Cheaper - Recommended)

```env
AI_PROVIDER=groq
GROQ_API_KEY=gsk_your-api-key-here
```

Get key: https://console.groq.com/keys

### 4. WhatsApp Integration (Optional)

When ready to connect real WhatsApp:

```env
WHATSAPP_TOKEN=your_whatsapp_business_account_token
WHATSAPP_PHONE_ID=your_phone_number_id
```

## 🧪 Testing with Postman

### Test 1: Send Item Request

**Endpoint:** `POST /api/whatsapp/webhook`

**Request Body:**

```json
{
    "messages": [
        {
            "from": "1234567890",
            "text": {
                "body": "I need milk and bread for breakfast"
            }
        }
    ]
}
```

**Expected Response:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Bazzar Sliced White Bread (packet) – 4.00 QAR\n\nReply YES to place your order.",
    "user": "1234567890"
}
```

### Test 2: Confirm Order (User says YES)

**Endpoint:** `POST /api/whatsapp/webhook`

**Request Body:**

```json
{
    "messages": [
        {
            "from": "1234567890",
            "text": {
                "body": "YES"
            }
        }
    ]
}
```

**Expected Response:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "✅ Order Placed Successfully!\n\nOrder #1\nTotal: 16.00 QAR\n\nThank you for your order! Your groceries will be delivered soon.",
    "user": "1234567890"
}
```

### Test 3: Get Last Reply (Optional)

**Endpoint:** `GET /api/whatsapp/reply/1234567890`

**Response:**

```json
{
    "user": "1234567890",
    "reply": "Your last message reply"
}
```

## 📊 Database Structure

### Products Table

| Column    | Type    | Example                     |
| --------- | ------- | --------------------------- |
| id        | INT     | 1                           |
| name      | VARCHAR | Almarai Fresh Milk Full Fat |
| category  | VARCHAR | Dairy                       |
| price     | DECIMAL | 12.00                       |
| unit      | VARCHAR | 2L                          |
| image_url | VARCHAR | https://...                 |
| keywords  | TEXT    | milk, laban, dairy, fresh   |

### Orders Table

| Column        | Type      | Example                              |
| ------------- | --------- | ------------------------------------ |
| id            | INT       | 1                                    |
| whatsapp_user | VARCHAR   | 1234567890                           |
| items         | JSON      | [{product_id: 1, name: "Milk", ...}] |
| total         | DECIMAL   | 16.00                                |
| status        | VARCHAR   | pending                              |
| created_at    | TIMESTAMP | 2025-12-09 12:00:00                  |

## 🔍 Testing Scenarios

### Scenario 1: Valid Items

**Input:** "I need milk and bread"
**Expected:** Shows matching products from DB

### Scenario 2: Partial Match

**Input:** "I need rice and chicken"
**Expected:** Shows only rice (found in DB), chicken not in stock

### Scenario 3: No Match

**Input:** "I need pizza and burgers"
**Expected:** "Sorry, no items found in stock matching your request."

### Scenario 4: Order Confirmation

**Input:** "YES" (after seeing products)
**Expected:** Creates order in DB, shows order ID and total

### Scenario 5: Orphaned YES

**Input:** "YES" (without prior request)
**Expected:** "No active order found. Please start by typing what you need."

## 🛠️ Architecture

```
WhatsApp Message
      ↓
POST /api/whatsapp/webhook
      ↓
WhatsAppController::receive()
      ↓
1. Check if message is "YES"
   ├─ YES → confirmOrder() → Create Order → Reply with Order ID
   └─ NO → Continue
      ↓
2. extractItemsWithAI() → Parse items using AI
      ↓
3. matchProducts() → Search database for products
      ↓
4. Cache order data (10 min timeout)
      ↓
5. sendWhatsApp() → Reply with product options
      ↓
Response JSON (for testing)
```

## 📝 Code Files Created

-   `app/Http/Controllers/WhatsAppController.php` - Main logic
-   `app/Models/Product.php` - Product model
-   `app/Models/Order.php` - Order model
-   `routes/api.php` - API routes
-   `database/migrations/2025_12_09_000000_create_products_table.php` - Products table
-   `database/migrations/2025_12_09_000001_create_orders_table.php` - Orders table
-   `database/seeders/ProductSeeder.php` - Sample products

## 🔧 Configuration Options

### AI Extraction Tuning

Edit `WhatsAppController.php` line ~95:

-   Change `temperature` (0-1): Lower = more consistent, Higher = more creative
-   Change `model`: Use different AI models

### Cache Duration

Edit `WhatsAppController.php` line ~125:

```php
Cache::put("order_$from", $matched, now()->addMinutes(10)); // Change 10
```

### Product Search

Edit `WhatsAppController.php` line ~147:

```php
// Currently searches by: name OR keywords
// Modify to add category search, fuzzy matching, etc.
```

## ⚠️ Common Issues

### Issue: "No message" response

-   Check request format matches the expected JSON structure
-   Verify `messages.0.text.body` path in request

### Issue: AI extraction returns null

-   Verify API key in `.env`
-   Check network connection
-   See logs: `storage/logs/laravel.log`

### Issue: Products not found

-   Check products are seeded: `php artisan db:seed`
-   Verify keywords in products match search terms
-   Check database connection in `.env`

### Issue: Cache not working

-   Verify `CACHE_STORE=database` in `.env`
-   Run migrations: `php artisan migrate`
-   Clear cache: `php artisan cache:clear`

## 🚀 Future Enhancements

-   [ ] Real WhatsApp API integration
-   [ ] Multi-language support (Arabic/English)
-   [ ] Cart functionality (add more items)
-   [ ] Payment integration (Stripe/Telr)
-   [ ] Order tracking
-   [ ] Brand preferences
-   [ ] Special offers/discounts
-   [ ] Delivery scheduling
-   [ ] Rating system

## 📞 Support

For issues or questions, check:

1. Laravel logs: `storage/logs/laravel.log`
2. API response details in Postman
3. Database contents in phpMyAdmin

---

**Version:** 1.0
**Last Updated:** 2025-12-09
