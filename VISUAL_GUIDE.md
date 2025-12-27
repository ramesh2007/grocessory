# 📸 WhatsApp Grocery System - Visual Guide

## 🎯 System Architecture

```
┌──────────────────────────────────────────────────────────────────┐
│                         WHATSAPP USER                            │
│                  (Sends message via WhatsApp)                    │
└────────────────────────────┬─────────────────────────────────────┘
                             │
                 ┌───────────▼──────────────┐
                 │  Meta WhatsApp Cloud API │
                 │   (In Production)        │
                 └───────────┬──────────────┘
                             │
                 ┌───────────▼────────────────────┐
                 │   Laravel Webhook Endpoint     │
                 │  POST /api/whatsapp/webhook   │
                 │  WhatsAppController::receive()│
                 └───────────┬────────────────────┘
                             │
        ┌────────────────────┴──────────────────────┐
        │                                           │
        ▼                                           ▼
   ┌─────────────┐                          ┌──────────────┐
   │ Is message  │                          │  Extract &   │
   │   "YES"?    │                          │  Match Items │
   └─┬───────┬───┘                          └──────┬───────┘
     │       │                                     │
    YES     NO                                     │
     │       │                                     ▼
     │       │                          ┌─────────────────────┐
     │       │                          │  AI Processing      │
     │       │                          │  OpenAI or Groq     │
     │       │                          └────┬────────────────┘
     │       │                               │
     │       │                               ▼
     │       │                    ┌────────────────────────┐
     │       │                    │  Search Products Table │
     │       │                    │  By name or keywords   │
     │       │                    └────┬───────────────────┘
     │       │                         │
     │       │                         ▼
     │       │                ┌────────────────────────┐
     │       │                │ Cache Order (10 mins)  │
     │       │                └────┬───────────────────┘
     │       │                     │
     │       └─────────────────────┼────────────────┐
     │                             │                │
     ▼                             ▼                ▼
┌──────────────────┐   ┌────────────────────────┐
│ Get cached items │   │ Build product list     │
│ Create order     │   │ Send to WhatsApp/user  │
│ Calculate total  │   └───────────────────────┘
│ Clear cache      │
└────────┬─────────┘
         │
         ▼
    ┌─────────────┐
    │ Order #X    │
    │ Total: Y QAR│
    │ Created ✓   │
    └─────────────┘
```

---

## 📱 User Flow

```
START
  ↓
User sends message
  │
  ├─ "I need milk and bread" → AI extracts items
  │  ├─ Search database
  │  ├─ Find products
  │  └─ Cache order
  │      ↓
  │  Bot: "Here are items: 1. Milk 2. Bread. Say YES to confirm"
  │
  └─ "YES" → Order confirmed
     ├─ Retrieve cached items
     ├─ Create order record
     ├─ Clear cache
     └─ Bot: "Order #1 placed. Total: 16 QAR"
```

---

## 🗄️ Database Schema

```
PRODUCTS TABLE                          ORDERS TABLE
┌──────────────────┐                    ┌──────────────────┐
│ id: INT (PK)     │◄──────┐            │ id: INT (PK)     │
│ name: VARCHAR    │       │            │ whatsapp_user    │
│ category: VARCHAR│       │            │ items: JSON ────┐│
│ price: DECIMAL   │       │  Contains  │ total: DECIMAL ││
│ unit: VARCHAR    │       │  Multiple  │ status: VARCHAR││
│ image_url: VARCHAR│      │  items     │ created_at      ││
│ keywords: TEXT   │       │            │ updated_at      ││
│ created_at       │       │            └──────────────────┘│
│ updated_at       │       │                                │
└──────────────────┘       │                                │
        ▲                  │                                │
        └──────────────────┴────────────────────────────────┘
        Each order references multiple products
```

---

## 🔄 Request/Response Cycle

### Request to Postman

```
POST /api/whatsapp/webhook

HEADERS:
Content-Type: application/json

BODY:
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

### Response from Laravel

```
{
  "success": true,
  "message": "Message processed",
  "reply": "Here are the available items:\n\n
            1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n
            2. Bazzar Sliced White Bread (packet) – 4.00 QAR\n\n
            Reply YES to place your order.",
  "user": "1234567890"
}
```

### Second Request (Confirmation)

```
POST /api/whatsapp/webhook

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

### Response (Order Placed)

```
{
  "success": true,
  "message": "Message processed",
  "reply": "✅ Order Placed Successfully!\n\n
            Order #1\n
            Total: 16.00 QAR\n\n
            Thank you for your order!
            Your groceries will be delivered soon.",
  "user": "1234567890"
}
```

---

## 🧠 AI Processing Flow

```
User Message: "I need milk and bread for breakfast"
        │
        ▼
┌─────────────────────────────────────────────────────┐
│ AI EXTRACTION PROMPT                                │
├─────────────────────────────────────────────────────┤
│ "User message: I need milk and bread for breakfast  │
│                                                     │
│ Extract only grocery items in JSON format:          │
│ [                                                   │
│   {"name": "milk", "qty": 1},                       │
│   {"name": "bread", "qty": 1}                       │
│ ]"                                                  │
└────────────┬────────────────────────────────────────┘
             │
    ┌────────┴────────┐
    │                 │
    ▼                 ▼
OpenAI API         Groq API
gpt-3.5-turbo      mixtral-8x7b
Speed: ~3-5s       Speed: ~1s
Cost: $0.001/req   Cost: Free tier
    │                 │
    └────────┬────────┘
             │
             ▼
    ┌─────────────────────┐
    │ EXTRACTED ITEMS:    │
    │ [                   │
    │   {                 │
    │     "name": "milk", │
    │     "qty": 1        │
    │   },                │
    │   {                 │
    │     "name": "bread",│
    │     "qty": 1        │
    │   }                 │
    │ ]                   │
    └────────┬────────────┘
             │
             ▼
    ┌──────────────────────────────┐
    │ DATABASE SEARCH              │
    ├──────────────────────────────┤
    │ SELECT * FROM products       │
    │ WHERE name LIKE '%milk%'     │
    │ OR keywords LIKE '%milk%'    │
    │                              │
    │ SELECT * FROM products       │
    │ WHERE name LIKE '%bread%'    │
    │ OR keywords LIKE '%bread%'   │
    └────────┬─────────────────────┘
             │
             ▼
    ┌──────────────────────────────────┐
    │ MATCHED PRODUCTS:                │
    ├──────────────────────────────────┤
    │ {                                │
    │   "product_id": 1,               │
    │   "name": "Almarai Fresh Milk.." │
    │   "category": "Dairy",           │
    │   "unit": "2L",                  │
    │   "price": 12.00                 │
    │ },                               │
    │ {                                │
    │   "product_id": 3,               │
    │   "name": "Bazzar Sliced Bread.."│
    │   "category": "Bakery",          │
    │   "unit": "packet",              │
    │   "price": 4.00                  │
    │ }                                │
    └──────────────────────────────────┘
```

---

## 📊 Product Categories

```
┌────────────────────────────────────────────────┐
│              PRODUCT INVENTORY                 │
├────────────────────────────────────────────────┤
│                                                │
│ 🥛 DAIRY (4 products)                         │
│  ├─ Almarai Fresh Milk - 12 QAR               │
│  ├─ Almarai Laban - 1.50 QAR                  │
│  ├─ Baladna Eggs - 18 QAR                     │
│  └─ Dandy Ice Cream - 10 QAR                  │
│                                                │
│ 🍞 BAKERY (1 product)                         │
│  └─ Bazzar White Bread - 4 QAR                │
│                                                │
│ 🏪 PANTRY (3 products)                        │
│  ├─ QFM Flour - 5 QAR                         │
│  ├─ Majboos Spice - 8.50 QAR                  │
│  └─ Basmati Rice - 35 QAR                     │
│                                                │
│ 🍿 SNACKS (1 product)                         │
│  └─ Lays Chips - 6 QAR                        │
│                                                │
│ 🥤 BEVERAGES (1 product)                      │
│  └─ Pepsi - 2.50 QAR                          │
│                                                │
└────────────────────────────────────────────────┘
```

---

## ⚙️ Configuration Overview

```
┌──────────────────────────────────────────────────┐
│              ENVIRONMENT (.env)                  │
├──────────────────────────────────────────────────┤
│                                                  │
│ DATABASE:                                        │
│  DB_CONNECTION=mysql                            │
│  DB_DATABASE=grocessor                          │
│                                                  │
│ CACHE:                                           │
│  CACHE_STORE=database                           │
│                                                  │
│ AI PROVIDER (Choose ONE):                        │
│                                                  │
│  Option A: OPENAI                               │
│  ├─ AI_PROVIDER=openai                          │
│  └─ OPENAI_API_KEY=sk-...                       │
│                                                  │
│  Option B: GROQ (Recommended)                   │
│  ├─ AI_PROVIDER=groq                            │
│  └─ GROQ_API_KEY=gsk_...                        │
│                                                  │
│ WHATSAPP (Production):                           │
│  ├─ WHATSAPP_TOKEN=...                          │
│  └─ WHATSAPP_PHONE_ID=...                       │
│                                                  │
└──────────────────────────────────────────────────┘
```

---

## 🔀 Controller Method Flow Chart

```
WhatsAppController::receive()
│
├─── Extract message & user
│
├─── Is message "YES"?
│    ├─ YES → confirmOrder()
│    │        ├─ Get cached items
│    │        ├─ Calculate total
│    │        ├─ Create Order in DB
│    │        ├─ Clear cache
│    │        └─ Return confirmation
│    │
│    └─ NO → Continue
│            │
│            ├─ extractItemsWithAI()
│            │  ├─ Check AI_PROVIDER env
│            │  ├─ If openai: extractWithOpenAI()
│            │  └─ If groq: extractWithGroq()
│            │
│            ├─ matchProducts()
│            │  ├─ Loop through items
│            │  ├─ Search DB by name
│            │  ├─ Search DB by keywords
│            │  └─ Return matched products
│            │
│            ├─ Cache order items
│            │
│            ├─ Build reply text
│            │
│            └─ sendWhatsApp()
│               ├─ Dev: Cache reply + JSON response
│               └─ Prod: HTTP to Meta API
│
└─── Return response
```

---

## 📈 Data Flow Diagram

```
USER INPUT
    │
    ▼
REQUEST DATA
    │
    ├─ "from": "1234567890"
    ├─ "body": "I need milk and bread"
    │
    ▼
WHATSAPP CONTROLLER
    │
    ├─ Extract text
    ├─ Extract sender
    │
    ▼
AI PROCESSOR
    │
    ├─ OpenAI/Groq API call
    ├─ Parse JSON
    │
    ▼
DATABASE SEARCH
    │
    ├─ Query products table
    ├─ Match by name
    ├─ Match by keywords
    │
    ▼
MATCHED RESULTS
    │
    ├─ Product ID
    ├─ Product Name
    ├─ Category
    ├─ Price
    ├─ Unit
    │
    ▼
CACHE STORAGE
    │
    ├─ Store in Redis/Database
    ├─ 10 minute TTL
    │
    ▼
MESSAGE REPLY
    │
    ├─ Format response
    ├─ Add product list
    ├─ Ask for confirmation
    │
    ▼
DELIVERY
    │
    ├─ Dev: JSON response
    ├─ Prod: WhatsApp API
    │
    ▼
USER RECEIVES MESSAGE
```

---

## 📞 Support Matrix

```
┌─────────────┬───────────────────────┬──────────────┐
│   Issue     │   Where to Check      │  Resolution  │
├─────────────┼───────────────────────┼──────────────┤
│ No AI key   │ .env file             │ Add key      │
│ AI null     │ logs/laravel.log      │ Verify key   │
│ No products │ Database via Postman  │ Run seeder   │
│ No cache    │ Cache table in DB     │ Run migrate  │
│ 404 error   │ routes/api.php        │ Check URL    │
│ Wrong items │ matchProducts method  │ Check DB     │
│ Order not   │ orders table in DB    │ Check DB con │
│   created   │ logs/laravel.log      │              │
└─────────────┴───────────────────────┴──────────────┘
```

---

## 🚀 Deployment Timeline

```
DEVELOPMENT PHASE
│
├─ Week 1: Setup & Testing
│  ├─ Migrations
│  ├─ Models
│  ├─ Controller
│  └─ Postman tests
│
└─ Week 2: Optimization
   ├─ Performance tuning
   ├─ Error handling
   ├─ Logging setup
   └─ Documentation

PRODUCTION PHASE
│
├─ Week 3: Integration
│  ├─ Get WhatsApp token
│  ├─ Set webhook URL
│  ├─ Enable live messages
│  └─ Monitor logs
│
└─ Week 4+: Enhancement
   ├─ Payment gateway
   ├─ Order tracking
   ├─ Multi-language
   └─ Advanced features
```

---

## ✅ Checklist for Success

```
SETUP:
☐ php artisan migrate
☐ php artisan db:seed
☐ Configure .env (AI keys)
☐ Verify database connection

TESTING:
☐ Import Postman collection
☐ Test: Item request
☐ Test: Order confirmation
☐ Test: Edge cases
☐ Check database records

VALIDATION:
☐ 10 products seeded
☐ AI extraction works
☐ Product matching works
☐ Order created in DB
☐ Cache functioning
☐ No errors in logs
☐ Postman responses 200 OK

READY FOR PRODUCTION:
☐ All tests passing
☐ Performance acceptable
☐ Error handling robust
☐ Logging comprehensive
☐ Documentation complete
```

---

This visual guide helps understand the system architecture, data flow, and implementation details!

---

**Created:** 2025-12-09  
**Version:** 1.0
