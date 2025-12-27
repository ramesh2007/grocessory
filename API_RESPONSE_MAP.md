# 📊 API RESPONSES REFERENCE - Complete Map

## 🎯 Quick Reference - All Possible Responses

This document shows **every possible API response** your system can return.

---

## 📡 RESPONSE STRUCTURE (All Responses)

### Format

```json
{
  "success": true|false,
  "message": "Status message",
  "reply": "Bot response text",
  "user": "Phone number"
}
```

### HTTP Status

```
✅ 200 OK - All responses (including errors handled gracefully)
❌ 404 Not Found - Wrong URL
❌ 500 Server Error - Unhandled exceptions
```

---

## ✅ SCENARIO 1: Successful Item Request

### When It Happens

User sends message like "I need milk and bread"

### Request

```json
{
    "messages": [
        {
            "from": "1234567890",
            "text": { "body": "I need milk and bread" }
        }
    ]
}
```

### Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Bazzar Sliced White Bread (packet) – 4.00 QAR\n\nReply YES to place your order.",
    "user": "1234567890"
}
```

### Visual Display

```
Here are the available items:

1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR
2. Bazzar Sliced White Bread (packet) – 4.00 QAR

Reply YES to place your order.
```

### Database State

-   **Cache:** `order_1234567890` = [milk, bread items]
-   **Orders:** No insert yet
-   **Duration:** 10 minutes

---

## ✅ SCENARIO 2: Successful Order Confirmation

### When It Happens

User sends "YES" within 10 minutes of getting product list

### Request

```json
{
    "messages": [
        {
            "from": "1234567890",
            "text": { "body": "YES" }
        }
    ]
}
```

### Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "✅ Order Placed Successfully!\n\nOrder #1\nTotal: 16.00 QAR\n\nThank you for your order! Your groceries will be delivered soon.",
    "user": "1234567890"
}
```

### Visual Display

```
✅ Order Placed Successfully!

Order #1
Total: 16.00 QAR

Thank you for your order! Your groceries will be delivered soon.
```

### Database State

-   **Orders Table:** New row inserted
    ```
    id: 1
    whatsapp_user: 1234567890
    items: [{product_id: 1, name: "Milk", price: 12.00}, ...]
    total: 16.00
    status: pending
    ```
-   **Cache:** Cleared for `order_1234567890`

---

## ❌ SCENARIO 3: No Items Found

### When It Happens

User requests items not in database (e.g., "pizza and burgers")

### Request

```json
{
    "messages": [
        {
            "from": "8888888888",
            "text": { "body": "I need pizza and burgers" }
        }
    ]
}
```

### Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Sorry, no items found in stock matching your request.",
    "user": "8888888888"
}
```

### Visual Display

```
Sorry, no items found in stock matching your request.
```

### Database State

-   **Cache:** Empty (no order stored)
-   **Orders:** No insert
-   **Action:** User should try different items

---

## ❌ SCENARIO 4: Orphaned YES (No Cache)

### When It Happens

User says "YES" without prior product request or after 10 min expires

### Request

```json
{
    "messages": [
        {
            "from": "3333333333",
            "text": { "body": "YES" }
        }
    ]
}
```

### Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "❌ No active order found. Please start by typing what you need.",
    "user": "3333333333"
}
```

### Visual Display

```
❌ No active order found. Please start by typing what you need.
```

### Database State

-   **Cache:** Null (no cache exists)
-   **Orders:** No insert
-   **Action:** User must request items first

---

## ❌ SCENARIO 5: AI Extraction Fails

### When It Happens

AI API is down or returns invalid response

### Request

```json
{
    "messages": [
        {
            "from": "1111111111",
            "text": { "body": "xyz@#$%" }
        }
    ]
}
```

### Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Sorry, I couldn't understand the items. Please type again.",
    "user": "1111111111"
}
```

### Visual Display

```
Sorry, I couldn't understand the items. Please type again.
```

### What Happened

1. AI API called
2. No valid items extracted
3. Graceful error returned
4. No order cached
5. User prompted to retry

---

## ✅ SCENARIO 6: Partial Match

### When It Happens

Some items found, some not

### Request

```json
{
    "messages": [
        {
            "from": "2222222222",
            "text": { "body": "I need rice and chicken" }
        }
    ]
}
```

### Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Basmati Rice India Gate (5kg) – 35.00 QAR\n\nReply YES to place your order.",
    "user": "2222222222"
}
```

### Visual Display

```
Here are the available items:

1. Basmati Rice India Gate (5kg) – 35.00 QAR

Reply YES to place your order.
```

### What Happened

-   ✅ Rice found in database
-   ❌ Chicken not in database
-   Shows what's available
-   Still allows order confirmation

---

## ✅ SCENARIO 7: Multiple Items Match

### When It Happens

User requests 3+ items and all are found

### Request

```json
{
    "messages": [
        {
            "from": "5555555555",
            "text": { "body": "milk, laban, ice cream, eggs" }
        }
    ]
}
```

### Response

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Almarai Laban Up (200ml) – 1.50 QAR\n3. Dandy Vanilla Ice Cream (1L) – 10.00 QAR\n4. Baladna Chicken Eggs (30 pcs) – 18.00 QAR\n\nReply YES to place your order.",
    "user": "5555555555"
}
```

### Visual Display

```
Here are the available items:

1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR
2. Almarai Laban Up (200ml) – 1.50 QAR
3. Dandy Vanilla Ice Cream (1L) – 10.00 QAR
4. Baladna Chicken Eggs (30 pcs) – 18.00 QAR

Reply YES to place your order.
```

### Total if Confirmed

```
12.00 + 1.50 + 10.00 + 18.00 = 41.50 QAR
```

---

## ✅ SCENARIO 8: Get Cached Reply

### When It Happens

User calls GET endpoint after recent message

### Request

```
GET /api/whatsapp/reply/1234567890
```

### Response (If Cache Exists)

```json
{
    "user": "1234567890",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n2. Bazzar Sliced White Bread (packet) – 4.00 QAR\n\nReply YES to place your order."
}
```

### Response (If Cache Expired)

```json
{
    "message": "No reply found"
}
```

---

## 📊 RESPONSE TYPES SUMMARY

| Scenario        | Response Type             | HTTP Status |
| --------------- | ------------------------- | ----------- |
| Items found     | Success + products list   | 200         |
| Order confirmed | Success + order created   | 200         |
| No items found  | Success + error message   | 200         |
| Orphaned YES    | Success + error message   | 200         |
| AI failed       | Success + error message   | 200         |
| Partial match   | Success + available items | 200         |
| Multiple items  | Success + product list    | 200         |
| Cache hit       | Reply object              | 200         |
| Cache miss      | No reply message          | 404         |
| Wrong URL       | Not found                 | 404         |
| Wrong method    | Method not allowed        | 405         |
| Server error    | Exception                 | 500         |

---

## 🔄 COMPLETE RESPONSE FLOW MAP

```
┌──────────────────────────────────┐
│ User sends message               │
│ POST /api/whatsapp/webhook       │
└──────────────┬───────────────────┘
               │
        ┌──────▼──────┐
        │ Is "YES"?   │
        └──────┬──────┘
         YES   │   NO
              │
    ┌─────────┴─────────┐
    │                   │
    ▼                   ▼
CHECK CACHE       EXTRACT WITH AI
    │                   │
    ├─ Found          ├─ Success → ┌─────────────┐
    │  └─ Create        │           │ Search DB   │
    │     Order         │           └──────┬──────┘
    │  └─ Confirm       │                  │
    │                   │          ┌───────┴────────┐
    │                   │          │                │
    │                   │    Products Found   No Products
    │                   │          │                │
    │                   │          ▼                ▼
    │                   │   Cache Items     Return Error
    │                   │   Return List     Message
    │                   │
    ├─ Not Found
    │  └─ Return Error
    │     Message
    │
    └─ All paths lead to 200 OK JSON response
```

---

## 📋 RESPONSE BODY REFERENCE

### Common Fields

```json
{
    "success": true, // Always true in dev (errors handled)
    "message": "string", // Status description
    "reply": "string", // Actual message to show user
    "user": "string" // Phone number from request
}
```

### Special Fields

```json
{
    "reply": "string\n\nstring" // \n = line break in JSON
}
```

### No Response Fields

```json
{
    "message": "No reply found"
}
```

---

## 🎯 TESTING ALL RESPONSES

### Test 1: Item Found Response

```bash
Request: milk and bread
Expected: Products listed with prices
Status: 200
```

### Test 2: Order Confirmation Response

```bash
Request: YES (same user, same session)
Expected: Order #X created message
Status: 200
```

### Test 3: No Match Response

```bash
Request: pizza and burgers
Expected: No items found message
Status: 200
```

### Test 4: Orphaned YES Response

```bash
Request: YES (new user, no prior request)
Expected: No active order message
Status: 200
```

### Test 5: Multiple Items Response

```bash
Request: milk, eggs, rice, chips
Expected: All 4 items listed
Status: 200
```

### Test 6: Cache Hit Response

```bash
Request: GET /api/whatsapp/reply/{user_id}
Expected: Last reply message
Status: 200
```

### Test 7: Cache Miss Response

```bash
Request: GET /api/whatsapp/reply/{unknown_user}
Expected: No reply found
Status: 404
```

---

## 💡 RESPONSE PARSING TIPS

### In Postman

-   Click "Response" tab
-   See formatted JSON
-   Click "Pretty" for readability
-   Copy `reply` field to see formatted message

### In Browser Console (JavaScript)

```javascript
// Parse and display
const response = JSON.parse(xhr.responseText);
console.log(response.reply);

// Format line breaks
alert(response.reply);
```

### In Terminal (curl)

```bash
curl -X POST http://localhost/groccesor/public/api/whatsapp/webhook \
  -H "Content-Type: application/json" \
  -d '{"messages":[{"from":"123","text":{"body":"milk"}}]}'
```

---

## ✅ VALIDATION CHECKLIST

For each response:

-   [ ] HTTP Status is 200
-   [ ] Response is valid JSON
-   [ ] Has "success" field
-   [ ] Has "reply" field
-   [ ] Has "user" field
-   [ ] Reply text is non-empty
-   [ ] No error messages in reply (unless expected)
-   [ ] Database matches (check orders after YES)

---

## 🎊 YOU CAN NOW:

✅ Understand what each response means  
✅ Know what to expect from each test  
✅ Verify responses are correct  
✅ Debug if something's wrong  
✅ Test with confidence

---

## 📞 QUICK REFERENCE TABLE

| Scenario    | Reply Shows  | Order Created | Cache Stored |
| ----------- | ------------ | ------------- | ------------ |
| Item found  | Product list | ❌            | ✅ 10 min    |
| YES valid   | Confirmation | ✅            | ❌           |
| YES invalid | Error        | ❌            | ❌           |
| No match    | Error        | ❌            | ❌           |
| AI failed   | Error        | ❌            | ❌           |
| Multiple    | All items    | ❌            | ✅ 10 min    |

---

**Ready to test? Use this guide with Postman!** 🧪

**Created:** 2025-12-09  
**Version:** 1.0
