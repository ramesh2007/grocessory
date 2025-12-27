# 🧪 COMPLETE TESTING GUIDE - API Responses Explained

## 📋 Step-by-Step Testing Instructions

This guide shows you **exactly what to expect** when testing each endpoint.

---

## 🚀 BEFORE YOU START

### Prerequisites

1. ✅ Run migrations: `php artisan migrate`
2. ✅ Seed products: `php artisan db:seed`
3. ✅ Configure .env with AI key
4. ✅ Import Postman collection
5. ✅ Server running

---

## 🧪 TEST 1: Basic Item Request

### What You'll Do

Send a message asking for 2 products

### Postman Setup

```
Method: POST
URL: http://localhost/groccesor/public/api/whatsapp/webhook
Header: Content-Type: application/json
```

### Request Body (Copy-Paste This)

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

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Bazzar Sliced White Bread (packet) – 4.00 QAR\n\nReply YES to place your order.",
    "user": "1234567890"
}
```

### What Happened Behind Scenes

```
✅ 1. Extracted message: "I need milk and bread for breakfast"
✅ 2. AI identified items: ["milk", "bread"]
✅ 3. Database search found:
     - Product #1: Almarai Fresh Milk (12.00 QAR)
     - Product #3: Bazzar Bread (4.00 QAR)
✅ 4. Cached order for user 1234567890 (10 min timeout)
✅ 5. Formatted response with product list
✅ 6. Returned JSON response
```

### To Verify in Database

```bash
# Open phpMyAdmin or use:
# Check if products table has data
SELECT COUNT(*) FROM products;
# Should return: 10
```

---

## 🧪 TEST 2: Confirm Order with YES

### Important

Do this **immediately after Test 1** (within 10 minutes) to test order confirmation

### Postman Setup

```
Method: POST
URL: http://localhost/groccesor/public/api/whatsapp/webhook
Header: Content-Type: application/json
```

### Request Body (Same User ID - Important!)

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

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "✅ Order Placed Successfully!\n\nOrder #1\nTotal: 16.00 QAR\n\nThank you for your order! Your groceries will be delivered soon.",
    "user": "1234567890"
}
```

### What Happened Behind Scenes

```
✅ 1. Detected message: "YES"
✅ 2. Retrieved cached order for user 1234567890
✅ 3. Calculated total: 12.00 + 4.00 = 16.00 QAR
✅ 4. Created order in database:
     - Order ID: 1
     - User: 1234567890
     - Items: [Milk, Bread]
     - Total: 16.00
     - Status: pending
✅ 5. Cleared cache for this user
✅ 6. Returned confirmation response
```

### To Verify in Database

```bash
# In phpMyAdmin, check orders table:
SELECT * FROM orders WHERE id = 1;

# You should see:
# id: 1
# whatsapp_user: 1234567890
# items: (JSON array with milk & bread)
# total: 16.00
# status: pending
```

---

## 🧪 TEST 3: Get Cached Reply

### Purpose

Retrieve the last message bot sent (useful for testing cache)

### Postman Setup

```
Method: GET
URL: http://localhost/groccesor/public/api/whatsapp/reply/1234567890
```

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "user": "1234567890",
    "reply": "✅ Order Placed Successfully!\n\nOrder #1\nTotal: 16.00 QAR\n\nThank you for your order! Your groceries will be delivered soon."
}
```

**OR if no cache found:**

```json
{
    "message": "No reply found"
}
```

---

## 🧪 TEST 4: Different User - Rice & Eggs

### Purpose

Test with different user to show system handles multiple users

### Postman Setup

```
Method: POST
URL: http://localhost/groccesor/public/api/whatsapp/webhook
```

### Request Body (New User ID!)

```json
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

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Baladna Chicken Eggs (30 pcs) – 18.00 QAR\n2. Basmati Rice India Gate (5kg) – 35.00 QAR\n\nReply YES to place your order.",
    "user": "9876543210"
}
```

### What's Different

-   Different user ID: 9876543210
-   Different products: Eggs + Rice
-   Different cache: `order_9876543210`
-   **Total if confirmed:** 53.00 QAR

### Quick Confirm Test

```json
{
    "messages": [
        {
            "from": "9876543210",
            "text": {
                "body": "YES"
            }
        }
    ]
}
```

**Response:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "✅ Order Placed Successfully!\n\nOrder #2\nTotal: 53.00 QAR\n\nThank you for your order! Your groceries will be delivered soon.",
    "user": "9876543210"
}
```

**Note:** Order ID is now #2 (auto-increment)

---

## 🧪 TEST 5: Multiple Items at Once

### Postman Setup

```
Method: POST
URL: http://localhost/groccesor/public/api/whatsapp/webhook
```

### Request Body

```json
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

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Almarai Laban Up (200ml) – 1.50 QAR\n3. Dandy Vanilla Ice Cream (1L) – 10.00 QAR\n\nReply YES to place your order.",
    "user": "5555555555"
}
```

### Price Breakdown

```
Milk:       12.00 QAR
Laban:      1.50 QAR
Ice Cream:  10.00 QAR
          ─────────────
Total:      23.50 QAR (if confirmed)
```

---

## 🧪 TEST 6: Snacks & Beverages

### Postman Setup

```
Method: POST
URL: http://localhost/groccesor/public/api/whatsapp/webhook
```

### Request Body

```json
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

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Lays Chips Salt (Family Pack) – 6.00 QAR\n2. Pepsi (330ml) – 2.50 QAR\n\nReply YES to place your order.",
    "user": "7777777777"
}
```

### Price Breakdown

```
Chips (Lays):  6.00 QAR
Cola (Pepsi):  2.50 QAR
            ──────────────
Total:         8.50 QAR (if confirmed)
```

---

## 🧪 TEST 7: No Match Items (Error Test)

### Purpose

Test error handling when items don't exist

### Postman Setup

```
Method: POST
URL: http://localhost/groccesor/public/api/whatsapp/webhook
```

### Request Body

```json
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

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Sorry, no items found in stock matching your request.",
    "user": "8888888888"
}
```

### What's Different

-   ✅ Still has `"success": true` (no server error)
-   ✅ User gets helpful message
-   ✅ No order cached
-   ✅ No database insert

**Note:** This is graceful error handling!

---

## 🧪 TEST 8: Orphaned YES (No Prior Cart)

### Purpose

Test confirming order without prior request

### Postman Setup

```
Method: POST
URL: http://localhost/groccesor/public/api/whatsapp/webhook
```

### Request Body (No prior product request)

```json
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

### Click Send → You'll See

**In Postman Response Tab:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "❌ No active order found. Please start by typing what you need.",
    "user": "3333333333"
}
```

### What Happens

-   ✅ Cache lookup returns null
-   ✅ No order created
-   ✅ User told to make request first
-   ✅ Graceful error handling

---

## 📊 DATABASE VERIFICATION CHECKLIST

### After Test 1 & 2 (Order Created)

**Check Products Table:**

```bash
# phpMyAdmin SQL Query:
SELECT * FROM products LIMIT 10;

# Should show 10 products:
# 1. Almarai Fresh Milk Full Fat | Dairy | 12.00
# 2. Almarai Laban Up | Dairy | 1.50
# ... (8 more products)
```

**Check Orders Table:**

```bash
# phpMyAdmin SQL Query:
SELECT * FROM orders;

# Should show orders created:
# id=1, whatsapp_user=1234567890, total=16.00, status=pending
# id=2, whatsapp_user=9876543210, total=53.00, status=pending
```

**Check Cache:**

```bash
# If using database cache:
SELECT * FROM cache WHERE `key` LIKE 'order_%';

# Shows active cached orders
```

---

## 🎯 EXPECTED HTTP STATUS CODES

All responses should have:

| Code | Meaning                           |
| ---- | --------------------------------- |
| 200  | ✅ Request successful             |
| 404  | ❌ Endpoint not found (check URL) |
| 405  | ❌ Wrong HTTP method              |
| 500  | ❌ Server error (check logs)      |

**Most common:** 200 with JSON response

---

## 📈 RESPONSE TIME MEASUREMENTS

**Test each and note timing:**

| Test               | Expected Time |
| ------------------ | ------------- |
| Item extraction    | 2-6 seconds   |
| Database query     | < 50ms        |
| Cache retrieval    | < 10ms        |
| Order confirmation | 1-2 seconds   |

**Total response time:** 2-6 seconds usually

---

## 🔍 HOW TO DEBUG IF SOMETHING GOES WRONG

### If you get 404 error:

```bash
# Check that server is running:
php artisan serve

# Or check nginx/Apache logs
# Check URL is correct: http://localhost/groccesor/public/api/...
```

### If AI returns null:

```bash
# Check .env has API key:
cat .env | grep OPENAI_API_KEY

# Test API key works:
# Call OpenAI API directly with your key
```

### If products not shown:

```bash
# Check products were seeded:
php artisan db:seed

# Verify in database:
# SELECT COUNT(*) FROM products;
# Should return: 10
```

### If cache not working:

```bash
# Check migrations ran:
php artisan migrate

# Check cache table exists:
# SELECT * FROM cache LIMIT 1;
```

### Check application logs:

```bash
# In real-time:
tail -f storage/logs/laravel.log

# Look for errors like:
# [ERROR] AI extraction failed
# [ERROR] Database connection
```

---

## ✅ COMPLETE TEST CHECKLIST

-   [ ] **Test 1:** Item request → Shows 2 products
-   [ ] **Test 2:** YES confirmation → Order created
-   [ ] **Test 3:** Get reply → Returns cached message
-   [ ] **Test 4:** Different user → Works independently
-   [ ] **Test 5:** Multiple items → All listed
-   [ ] **Test 6:** Snacks → Correct items shown
-   [ ] **Test 7:** No match → Error message
-   [ ] **Test 8:** Orphaned YES → No cache error
-   [ ] **Database:** Products table has 10 items
-   [ ] **Database:** Orders table has new orders
-   [ ] **Status codes:** All 200 OK
-   [ ] **JSON format:** Valid in all responses
-   [ ] **No errors:** Check logs/console
-   [ ] **Prices correct:** Total calculation accurate

---

## 🎊 SUCCESS INDICATORS

You're good to go if:

-   ✅ All 8 tests return 200 OK
-   ✅ Responses are valid JSON
-   ✅ Products display with prices
-   ✅ Orders created in database
-   ✅ Totals calculated correctly
-   ✅ No errors in logs
-   ✅ Cache working (confirms within 10 min)
-   ✅ Different users handled separately

---

## 📱 POSTMAN COLLECTION QUICK REFERENCE

**Already have 7 tests pre-built:**

1. Send Item Request
2. Confirm Order (YES)
3. Get Last Reply
4. Test Rice & Eggs
5. Test Multiple Dairy
6. Test Snacks
7. Test No Match Items

**Just click "Send" on each!**

---

## 🚀 YOU'RE READY!

1. ✅ Open Postman
2. ✅ Import collection
3. ✅ Run Test 1
4. ✅ See products in response
5. ✅ Run Test 2
6. ✅ See order confirmed
7. ✅ Check database
8. ✅ Success! 🎉

---

## 💡 PRO TIPS

-   Test within 10 minutes for cache
-   Use different user IDs for each test
-   Check database after each order
-   Look at logs if something fails
-   All responses are JSON (copy to online validator if needed)

---

**Ready to test? Start with Test 1!** 🧪

**Created:** 2025-12-09  
**Version:** 1.0
