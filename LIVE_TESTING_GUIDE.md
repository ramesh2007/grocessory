# 🚀 LIVE TESTING GUIDE - WhatsApp Grocery API

## ✅ Status: Ready to Test!

**Database:** ✅ Migrated  
**Products:** ✅ Seeded (10 items)  
**Demo Mode:** ✅ Enabled (no API key needed)  
**Code:** ✅ Production-ready

---

## 🎯 QUICK START - 3 STEPS

### Step 1: Start the Server

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/groccesor
php artisan serve --port=8000
```

**Output you'll see:**

```
INFO  Server running on [http://127.0.0.1:8000].
```

### Step 2: Open Postman & Import Collection

```
Import: WhatsApp_Grocery_API.postman_collection.json
```

### Step 3: Run Tests in Order

Test 1 → 2 → 3 → ... → 8

---

## 📝 FULL TESTING SCENARIOS

### TEST 1️⃣: Request Milk & Bread

**Postman Setup:**

-   Method: `POST`
-   URL: `http://localhost:8000/api/whatsapp/webhook`
-   Headers: `Content-Type: application/json`

**Request:**

```json
{
    "messages": [
        {
            "from": "1234567890",
            "text": {
                "body": "I need milk and bread"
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

**What You'll See:**

```
Here are the available items:

1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR
2. Bazzar Sliced White Bread (packet) – 4.00 QAR

Reply YES to place your order.
```

**Database State After:**

-   ✅ Cache created: `order_1234567890` (expires in 10 min)
-   ❌ No order created yet
-   ✅ Products matched: 2/2

---

### TEST 2️⃣: Confirm Order with YES

**Same User (1234567890)** - sends YES within 10 minutes

**Postman Setup:**

-   Method: `POST`
-   URL: `http://localhost:8000/api/whatsapp/webhook`
-   Headers: `Content-Type: application/json`

**Request:**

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

**What You'll See:**

```
✅ Order Placed Successfully!

Order #1
Total: 16.00 QAR

Thank you for your order! Your groceries will be delivered soon.
```

**Database State After:**

-   ✅ Order #1 created in orders table
-   ✅ items: [{milk}, {bread}]
-   ✅ total: 16.00
-   ✅ status: pending
-   ❌ Cache cleared

---

### TEST 3️⃣: Retrieve Cached Reply

**Postman Setup:**

-   Method: `GET`
-   URL: `http://localhost:8000/api/whatsapp/reply/1234567890`
-   Headers: None needed

**Expected Response (if within 30 minutes):**

```json
{
    "user": "1234567890",
    "reply": "✅ Order Placed Successfully!\n\nOrder #1\nTotal: 16.00 QAR\n\nThank you for your order! Your groceries will be delivered soon."
}
```

**Expected Response (if > 30 minutes old):**

```json
{
    "message": "No reply found"
}
```

---

### TEST 4️⃣: Request Items (Different User)

**New User (9876543210)** - requests different items

**Postman Setup:**

-   Method: `POST`
-   URL: `http://localhost:8000/api/whatsapp/webhook`

**Request:**

```json
{
    "messages": [
        {
            "from": "9876543210",
            "text": {
                "body": "I need eggs, rice, and pepsi"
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
    "reply": "Here are the available items:\n\n1. Baladna Chicken Eggs (30 pcs) – 18.00 QAR\n2. Basmati Rice India Gate (5kg) – 35.00 QAR\n3. Pepsi Cola (1.5L) – 2.50 QAR\n\nReply YES to place your order.",
    "user": "9876543210"
}
```

**Total if Confirmed:**

```
18.00 + 35.00 + 2.50 = 55.50 QAR (Order #2)
```

---

### TEST 5️⃣: No Items Found

**User (5555555555)** - requests unavailable items

**Postman Setup:**

-   Method: `POST`
-   URL: `http://localhost:8000/api/whatsapp/webhook`

**Request:**

```json
{
    "messages": [
        {
            "from": "5555555555",
            "text": {
                "body": "I need pizza and burgers"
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
    "reply": "Sorry, no items found in stock matching your request.",
    "user": "5555555555"
}
```

**Database State:**

-   ❌ No cache created
-   ❌ No order created
-   ✅ Graceful error message

---

### TEST 6️⃣: Orphaned YES (No Prior Request)

**New User (3333333333)** - sends YES without prior item request

**Postman Setup:**

-   Method: `POST`
-   URL: `http://localhost:8000/api/whatsapp/webhook`

**Request:**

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

**Expected Response:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "❌ No active order found. Please start by typing what you need.",
    "user": "3333333333"
}
```

**Database State:**

-   ❌ No order created
-   ✅ Error handled gracefully

---

### TEST 7️⃣: Partial Match

**User (7777777777)** - requests some items available, some not

**Postman Setup:**

-   Method: `POST`
-   URL: `http://localhost:8000/api/whatsapp/webhook`

**Request:**

```json
{
    "messages": [
        {
            "from": "7777777777",
            "text": {
                "body": "I need rice, ice cream, and chicken"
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
    "reply": "Here are the available items:\n\n1. Dandy Vanilla Ice Cream (1L) – 10.00 QAR\n2. Basmati Rice India Gate (5kg) – 35.00 QAR\n\nReply YES to place your order.",
    "user": "7777777777"
}
```

**Note:** Chicken not found, but ice cream & rice shown anyway

---

### TEST 8️⃣: Multiple Items Request

**User (8888888888)** - requests multiple available items

**Postman Setup:**

-   Method: `POST`
-   URL: `http://localhost:8000/api/whatsapp/webhook`

**Request:**

```json
{
    "messages": [
        {
            "from": "8888888888",
            "text": {
                "body": "milk, laban, ice cream, eggs, rice"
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
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Almarai Laban Up (200ml) – 1.50 QAR\n3. Dandy Vanilla Ice Cream (1L) – 10.00 QAR\n4. Baladna Chicken Eggs (30 pcs) – 18.00 QAR\n5. Basmati Rice India Gate (5kg) – 35.00 QAR\n\nReply YES to place your order.",
    "user": "8888888888"
}
```

**Total if Confirmed:**

```
12.00 + 1.50 + 10.00 + 18.00 + 35.00 = 76.50 QAR (Order #3)
```

---

## 📊 ALL 10 SEEDED PRODUCTS

| ID  | Name                             | Category  | Price QAR | Unit   | Keywords                    |
| --- | -------------------------------- | --------- | --------- | ------ | --------------------------- |
| 1   | Almarai Fresh Milk Full Fat (2L) | Dairy     | 12.00     | 2L     | milk, laban, dairy, almarai |
| 2   | Almarai Laban Up (200ml)         | Dairy     | 1.50      | 200ml  | laban, yogurt, dairy        |
| 3   | Bazzar Sliced White Bread        | Bakery    | 4.00      | packet | bread, bakery, bazzar       |
| 4   | Dubai Mills Flour (5kg)          | Pantry    | 5.00      | 5kg    | flour, powder, wheat        |
| 5   | Baladna Chicken Eggs (30 pcs)    | Dairy     | 18.00     | 30 pcs | eggs, poultry, protein      |
| 6   | Dandy Vanilla Ice Cream (1L)     | Snacks    | 10.00     | 1L     | ice cream, frozen, dandy    |
| 7   | Lay's Classic Chips (170g)       | Snacks    | 6.00      | 170g   | chips, snacks, lays         |
| 8   | Pepsi Cola (1.5L)                | Beverages | 2.50      | 1.5L   | pepsi, cola, coke, beverage |
| 9   | Ras Al Khaimah Spice Mix (500g)  | Pantry    | 8.50      | 500g   | spice, mix, seasoning       |
| 10  | Basmati Rice India Gate (5kg)    | Pantry    | 35.00     | 5kg    | rice, basmati, india gate   |

---

## 🔄 EXPECTED BEHAVIOR FLOW

```
┌─ User sends message
│
├─ Demo AI extracts items
│  ├─ milk → Almarai Milk found ✅
│  └─ bread → Bazzar Bread found ✅
│
├─ Match products in database
│  ├─ Check by name: "milk" in "Almarai Fresh Milk" ✅
│  └─ Check by keywords: "bread" in product keywords ✅
│
├─ If items found:
│  ├─ Cache order for 10 minutes
│  ├─ Display products with prices
│  └─ Ask for YES confirmation
│
└─ If user says YES:
   ├─ Retrieve cache
   ├─ Calculate total
   ├─ Create order in database
   ├─ Clear cache
   └─ Send confirmation
```

---

## 🧪 DEMO MODE EXPLAINED

**What is Demo Mode?**

Instead of calling expensive AI APIs (OpenAI, Groq), Demo Mode simulates AI by:

-   Matching keywords in user message
-   Returning appropriate products
-   **No API key required** ✅
-   **Fast responses** ✅
-   **Perfect for testing** ✅

**How It Works:**

```
User: "I need milk and bread"
  ↓
Demo AI looks for keywords:
  - "milk" → matches dairy products
  - "bread" → matches bakery products
  ↓
Returns: [milk, bread]
  ↓
Database search finds:
  - Almarai Fresh Milk
  - Bazzar White Bread
  ↓
Shows both to user
```

**Enable Different Modes:**

```env
# .env file
AI_PROVIDER=demo       # No API needed (current)
AI_PROVIDER=openai     # Needs OPENAI_API_KEY
AI_PROVIDER=groq       # Needs GROQ_API_KEY
```

---

## ✅ VERIFICATION CHECKLIST

After each test, verify:

-   [ ] HTTP Status is 200
-   [ ] Response has `success: true`
-   [ ] `reply` field contains bot message
-   [ ] `user` field matches request user ID
-   [ ] No error messages (unless expected)

**For Orders:**

-   [ ] Order ID increments (Order #1, #2, #3...)
-   [ ] Total price is correct
-   [ ] Items match what user requested

**For Cache:**

-   [ ] GET endpoint returns recent reply
-   [ ] Old replies (>30 min) return 404

---

## 🐛 DEBUGGING

### Server Won't Start?

```bash
# Check if port is in use
lsof -i :8000

# Kill it
kill -9 <PID>

# Try different port
php artisan serve --port=8001
```

### Getting "No message" Response?

-   Check request JSON format
-   Verify `messages.0.text.body` exists
-   Ensure body is non-empty string

### No Items Matching?

-   Check product keywords in database
-   Verify seeder ran: `php artisan db:seed --class=ProductSeeder`
-   Try exact product names: "milk", "bread", "eggs"

### Order Not Creating?

-   Verify user sent "YES" same session
-   Within 10 minutes of item request
-   Check database: `SELECT * FROM orders;`

---

## 📊 LIVE TESTING RESULTS

After running all tests, your database should have:

```sql
-- Orders Table
SELECT * FROM orders;

-- Expected:
-- Order #1: 1234567890, [milk, bread], 16.00, pending
-- Order #2: 9876543210, [eggs, rice, pepsi], 55.50, pending
-- Order #3: 8888888888, [milk, laban, ice cream, eggs, rice], 76.50, pending

-- Products Table
SELECT COUNT(*) FROM products;
-- Expected: 10 products
```

---

## 🎉 YOU'RE READY!

All systems are:

-   ✅ Database migrated
-   ✅ Products seeded (10 items)
-   ✅ Demo AI mode enabled
-   ✅ Code tested and ready
-   ✅ Routes configured
-   ✅ Cache system ready

**Next Steps:**

1. Start server: `php artisan serve --port=8000`
2. Open Postman
3. Import collection
4. Run tests 1-8
5. Compare to this guide
6. Verify database

**Troubleshooting? Check:**

-   API_RESPONSE_EXAMPLES.md
-   API_RESPONSE_MAP.md
-   TESTING_STEP_BY_STEP.md
-   storage/logs/laravel.log

---

**Happy Testing! 🚀**

Created: 2025-12-09  
Version: 2.0 (Live Testing Ready)
