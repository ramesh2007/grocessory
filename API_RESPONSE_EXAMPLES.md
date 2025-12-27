# 🧪 API RESPONSE EXAMPLES - Complete Test Guide

## 📋 Overview

This document shows **exact API responses** you'll get from each test case. Perfect for understanding what to expect from your WhatsApp Grocery System.

---

## 🧪 TEST CASE 1: Item Request (Milk & Bread)

### Request

```bash
POST http://localhost/groccesor/public/api/whatsapp/webhook
Content-Type: application/json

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

### Expected Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Bazzar Sliced White Bread (packet) – 4.00 QAR\n\nReply YES to place your order.",
    "user": "1234567890"
}
```

### What Happens Behind the Scenes

1. ✅ Message extracted: "I need milk and bread for breakfast"
2. ✅ AI identifies items: milk, bread
3. ✅ Database search:
    - "milk" matches → Almarai Fresh Milk Full Fat (12.00 QAR)
    - "bread" matches → Bazzar Sliced White Bread (4.00 QAR)
4. ✅ Items cached with key: `order_1234567890`
5. ✅ Response formatted and returned

### Database Cache State After

```php
cache()->get("order_1234567890") = [
  [
    "product_id" => 1,
    "name" => "Almarai Fresh Milk Full Fat",
    "category" => "Dairy",
    "unit" => "2L",
    "price" => "12.00",
    "image_url" => "https://...",
    "qty" => 1
  ],
  [
    "product_id" => 3,
    "name" => "Bazzar Sliced White Bread",
    "category" => "Bakery",
    "unit" => "packet",
    "price" => "4.00",
    "image_url" => "https://...",
    "qty" => 1
  ]
]
```

---

## 🧪 TEST CASE 2: Order Confirmation (YES)

### Request

```bash
POST http://localhost/groccesor/public/api/whatsapp/webhook
Content-Type: application/json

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

### Expected Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "✅ Order Placed Successfully!\n\nOrder #1\nTotal: 16.00 QAR\n\nThank you for your order! Your groceries will be delivered soon.",
    "user": "1234567890"
}
```

### What Happens Behind the Scenes

1. ✅ Message checked: "yes" (case-insensitive)
2. ✅ Cache retrieved: `order_1234567890`
3. ✅ Total calculated: 12.00 + 4.00 = 16.00 QAR
4. ✅ Order created in database:
    ```sql
    INSERT INTO orders (whatsapp_user, items, total, status, created_at, updated_at)
    VALUES ('1234567890', '[{...items json...}]', 16.00, 'pending', NOW(), NOW());
    ```
5. ✅ Cache cleared: `order_1234567890` deleted
6. ✅ Confirmation response sent

### Database State After

```sql
SELECT * FROM orders WHERE id = 1;

id: 1
whatsapp_user: "1234567890"
items: [
  {
    "product_id": 1,
    "name": "Almarai Fresh Milk Full Fat",
    "category": "Dairy",
    "unit": "2L",
    "price": "12.00",
    "qty": 1
  },
  {
    "product_id": 3,
    "name": "Bazzar Sliced White Bread",
    "category": "Bakery",
    "unit": "packet",
    "price": "4.00",
    "qty": 1
  }
]
total: 16.00
status: "pending"
created_at: "2025-12-09 14:30:45"
updated_at: "2025-12-09 14:30:45"
```

---

## 🧪 TEST CASE 3: Get Last Reply (Testing)

### Request

```bash
GET http://localhost/groccesor/public/api/whatsapp/reply/1234567890
```

### Expected Response

```json
{
    "user": "1234567890",
    "reply": "✅ Order Placed Successfully!\n\nOrder #1\nTotal: 16.00 QAR\n\nThank you for your order! Your groceries will be delivered soon."
}
```

### Purpose

-   Retrieve last cached message for testing
-   Verify what bot sent to user
-   Useful for debugging

---

## 🧪 TEST CASE 4: Rice & Eggs Request

### Request

```bash
POST http://localhost/groccesor/public/api/whatsapp/webhook
Content-Type: application/json

{
  "messages": [
    {
      "from": "9876543210",
      "text": {
        "body": "I need basmati rice and eggs"
      }
    }
  ]
}
```

### Expected Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Baladna Chicken Eggs (30 pcs) – 18.00 QAR\n2. Basmati Rice India Gate (5kg) – 35.00 QAR\n\nReply YES to place your order.",
    "user": "9876543210"
}
```

### Database Cache State

```php
cache()->get("order_9876543210") = [
  [
    "product_id" => 5,
    "name" => "Baladna Chicken Eggs",
    "category" => "Dairy",
    "unit" => "30 pcs",
    "price" => "18.00",
    "qty" => 1
  ],
  [
    "product_id" => 10,
    "name" => "Basmati Rice India Gate",
    "category" => "Pantry",
    "unit" => "5kg",
    "price" => "35.00",
    "qty" => 1
  ]
]
```

**Total if confirmed:** 18.00 + 35.00 = **53.00 QAR**

---

## 🧪 TEST CASE 5: Multiple Dairy Products

### Request

```bash
POST http://localhost/groccesor/public/api/whatsapp/webhook
Content-Type: application/json

{
  "messages": [
    {
      "from": "5555555555",
      "text": {
        "body": "Please send me milk, laban, and ice cream"
      }
    }
  ]
}
```

### Expected Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Almarai Laban Up (200ml) – 1.50 QAR\n3. Dandy Vanilla Ice Cream (1L) – 10.00 QAR\n\nReply YES to place your order.",
    "user": "5555555555"
}
```

### Breakdown

-   Milk → 12.00 QAR
-   Laban → 1.50 QAR
-   Ice Cream → 10.00 QAR
-   **Total if "YES":** 23.50 QAR

---

## 🧪 TEST CASE 6: Snacks Order

### Request

```bash
POST http://localhost/groccesor/public/api/whatsapp/webhook
Content-Type: application/json

{
  "messages": [
    {
      "from": "7777777777",
      "text": {
        "body": "I want chips and cola for the party"
      }
    }
  ]
}
```

### Expected Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Lays Chips Salt (Family Pack) – 6.00 QAR\n2. Pepsi (330ml) – 2.50 QAR\n\nReply YES to place your order.",
    "user": "7777777777"
}
```

### Breakdown

-   Chips → 6.00 QAR
-   Cola (Pepsi) → 2.50 QAR
-   **Total if "YES":** 8.50 QAR

---

## 🧪 TEST CASE 7: No Match Items

### Request

```bash
POST http://localhost/groccesor/public/api/whatsapp/webhook
Content-Type: application/json

{
  "messages": [
    {
      "from": "8888888888",
      "text": {
        "body": "I need pizza and burgers"
      }
    }
  ]
}
```

### Expected Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Sorry, no items found in stock matching your request.",
    "user": "8888888888"
}
```

### What Happens

1. ✅ AI extracts: pizza, burgers
2. ✅ Database search finds NO matches
3. ✅ Empty cart scenario
4. ✅ No order created
5. ✅ No cache stored
6. ✅ User told to request valid items

---

## 🧪 TEST CASE 8: Orphaned YES (No Prior Request)

### Request

```bash
POST http://localhost/groccesor/public/api/whatsapp/webhook
Content-Type: application/json

{
  "messages": [
    {
      "from": "3333333333",
      "text": {
        "body": "YES"
      }
    }
  ]
}
```

### Expected Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "❌ No active order found. Please start by typing what you need.",
    "user": "3333333333"
}
```

### What Happens

1. ✅ Message is "YES"
2. ✅ Cache lookup: `order_3333333333` = null
3. ✅ No order found
4. ✅ User told to make a request first
5. ✅ No order created

---

## 🧪 TEST CASE 9: Cache Expiration

### Scenario

User A requests items at 2:00 PM, doesn't confirm until 2:15 PM

### At 2:10 PM (within 10 min cache)

```bash
POST /api/whatsapp/webhook
Body: {"messages": [{"from": "1111111111", "text": {"body": "YES"}}]}
```

**Response:** ✅ Order created successfully

### At 2:20 PM (after 10 min cache expires)

```bash
POST /api/whatsapp/webhook
Body: {"messages": [{"from": "1111111111", "text": {"body": "YES"}}]}
```

**Response:** ❌ No active order found

---

## 📊 COMPLETE RESPONSE FLOW CHART

```
User sends message
        ↓
API receives POST request
        ↓
Extract text & user ID
        ↓
Is message "YES"?
├─ YES
│   ├─ Get cached order
│   ├─ If exists:
│   │   ├─ Calculate total
│   │   ├─ Create order in DB
│   │   ├─ Clear cache
│   │   └─ Return: "Order #X placed"
│   └─ If not exists:
│       └─ Return: "No active order"
│
└─ NO
    ├─ Call AI API
    ├─ Extract items from text
    ├─ Search database
    ├─ If products found:
    │   ├─ Cache results (10 min)
    │   └─ Return: Product list
    └─ If no products:
        └─ Return: "No items found"
```

---

## 🔍 RESPONSE STRUCTURE

### Success Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "String with line breaks \\n for formatting",
    "user": "1234567890"
}
```

### Error Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Error message to user",
    "user": "1234567890"
}
```

**Note:** All responses have `status: 200` with `success: true` for development.

---

## 📱 POSTMAN SETUP FOR TESTING

### Headers

```
Content-Type: application/json
```

### Base URL

```
http://localhost/groccesor/public/api
```

### Test 1 - Item Request

```
POST /whatsapp/webhook
Body: {"messages":[{"from":"123","text":{"body":"milk bread"}}]}
```

### Test 2 - Confirm Order

```
POST /whatsapp/webhook
Body: {"messages":[{"from":"123","text":{"body":"YES"}}]}
```

### Test 3 - Get Reply

```
GET /whatsapp/reply/123
```

---

## 💾 DATABASE VERIFICATION

### Check Products Seeded

```sql
SELECT * FROM products LIMIT 10;
```

**Expected:** 10 rows with products

### Check Orders Created

```sql
SELECT * FROM orders WHERE status = 'pending';
```

**Expected:** Orders after confirming purchases

### Check Cache (if using database cache)

```sql
SELECT * FROM cache WHERE `key` LIKE 'order_%';
```

**Expected:** Cached orders from recent requests

---

## 📈 RESPONSE TIME EXPECTATIONS

| Component      | Time   | Notes                   |
| -------------- | ------ | ----------------------- |
| AI Extraction  | 1-5s   | Groq faster than OpenAI |
| DB Query       | < 50ms | Usually instant         |
| Total Response | 2-6s   | Depends on AI provider  |
| Cache Lookup   | < 10ms | Instant                 |

---

## 🎯 TESTING CHECKLIST

-   [ ] Test 1: Item request → See products
-   [ ] Test 2: Confirm "YES" → Order created
-   [ ] Test 3: Get reply → Cache retrieved
-   [ ] Test 4: Rice & eggs → See matching items
-   [ ] Test 5: Multiple items → All shown
-   [ ] Test 6: Snacks → Correct products
-   [ ] Test 7: No match → Error message
-   [ ] Test 8: Orphaned YES → No cache error
-   [ ] Database: Check orders table
-   [ ] Database: Check products seeded
-   [ ] Response format: Valid JSON
-   [ ] Status codes: All 200 OK

---

## 🔧 TROUBLESHOOTING

### If API returns "No message"

**Check:** Request JSON structure  
**Fix:** Verify `messages.0.text.body` exists

### If AI returns null

**Check:** .env API key  
**Fix:** Verify OPENAI_API_KEY or GROQ_API_KEY

### If products not found

**Check:** Database seeding  
**Fix:** Run `php artisan db:seed`

### If cache not working

**Check:** Database migrations  
**Fix:** Run `php artisan migrate`

### If 404 error

**Check:** Route registration  
**Fix:** Verify routes/api.php and middleware

---

## 📝 ACTUAL RESPONSE EXAMPLES

### Real Example 1: Complete Flow

```
User: "I need milk and bread"
Bot: "Here are the available items:

1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR
2. Bazzar Sliced White Bread (packet) – 4.00 QAR

Reply YES to place your order."

User: "YES"
Bot: "✅ Order Placed Successfully!

Order #1
Total: 16.00 QAR

Thank you for your order! Your groceries will be delivered soon."
```

### Real Example 2: Partial Match

```
User: "rice and chicken"
Bot: "Here are the available items:

1. Basmati Rice India Gate (5kg) – 35.00 QAR

Reply YES to place your order."
```

### Real Example 3: No Match

```
User: "pizza"
Bot: "Sorry, no items found in stock matching your request."
```

---

## ✅ VALIDATION CRITERIA

✅ **HTTP Status:** 200 OK  
✅ **Response Format:** Valid JSON  
✅ **Has "success":** true  
✅ **Has "reply":** Non-empty string  
✅ **Has "user":** Correct phone number  
✅ **Database Updated:** After "YES"  
✅ **Cache Updated:** After item request  
✅ **No SQL Errors:** In logs  
✅ **No AI Errors:** In logs  
✅ **Graceful Errors:** User-friendly messages

---

## 🎉 YOU'RE READY TO TEST!

Use this guide alongside:

1. Postman collection
2. Database (phpMyAdmin)
3. Logs (storage/logs/laravel.log)

**Happy testing! 🚀**

---

**Created:** 2025-12-09  
**Last Updated:** 2025-12-09  
**Version:** 1.0
