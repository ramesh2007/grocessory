# WhatsApp Grocery System - Quick Reference Card

## 🚀 3-Minute Setup

```bash
# 1. Run migrations
php artisan migrate

# 2. Seed products
php artisan db:seed

# 3. Configure AI in .env
# Choose one:
# AI_PROVIDER=openai
# OPENAI_API_KEY=sk-...
# OR
# AI_PROVIDER=groq
# GROQ_API_KEY=gsk_...
```

## 📱 Postman Test URLs

**Base URL:** `http://localhost/groccesor/public/api`

| Test          | Method | URL                   | Body                                                         |
| ------------- | ------ | --------------------- | ------------------------------------------------------------ |
| Request Items | POST   | `/whatsapp/webhook`   | `{"messages":[{"from":"123","text":{"body":"milk bread"}}]}` |
| Confirm Order | POST   | `/whatsapp/webhook`   | `{"messages":[{"from":"123","text":{"body":"YES"}}]}`        |
| Get Reply     | GET    | `/whatsapp/reply/123` | -                                                            |

## 💾 Database Tables

### products

```sql
id | name | category | price | unit | image_url | keywords
```

### orders

```sql
id | whatsapp_user | items (JSON) | total | status
```

## 📁 File Locations

```
app/Http/Controllers/WhatsAppController.php  ← Main logic
app/Models/Product.php                       ← Product model
app/Models/Order.php                         ← Order model
routes/api.php                               ← API routes
database/migrations/...create_products_table.php
database/migrations/...create_orders_table.php
database/seeders/ProductSeeder.php           ← Sample data
.env                                         ← Configuration
```

## 🧪 Test Scenarios

### Scenario 1: Find Items

```
Input:  "I need milk and bread"
Output: Shows matching products with prices
```

### Scenario 2: Place Order

```
Input:  "YES"
Output: Order #X created, total: Y QAR
```

### Scenario 3: No Match

```
Input:  "I need pizza"
Output: "Sorry, no items found in stock"
```

## 🔑 Environment Variables

```env
# Required - Choose ONE
AI_PROVIDER=openai              # Or 'groq'
OPENAI_API_KEY=sk-...           # If using OpenAI
GROQ_API_KEY=gsk_...            # If using Groq

# Optional - For real WhatsApp
WHATSAPP_TOKEN=...
WHATSAPP_PHONE_ID=...
```

## 🎯 API Response Format

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Bot response text",
    "user": "1234567890"
}
```

## 🔍 Product Search

Searches by:

-   **Name:** "milk" matches "Almarai Fresh Milk Full Fat"
-   **Keywords:** "laban" matches product with "laban" in keywords

## ⏰ Cache Duration

Order cached for **10 minutes** after matching products.

After 10 minutes, user must request items again.

Edit in `WhatsAppController.php` line ~125:

```php
now()->addMinutes(10)  // Change 10 to desired minutes
```

## 🛠️ Troubleshooting

| Problem           | Solution                  |
| ----------------- | ------------------------- |
| 404 error         | Check URL and middleware  |
| AI returns null   | Verify API key in `.env`  |
| No products found | Run `php artisan db:seed` |
| Cache not working | Run `php artisan migrate` |
| Order not created | Check database connection |

## 📊 Available Products

1. Milk - 12 QAR
2. Yogurt - 1.50 QAR
3. Bread - 4 QAR
4. Flour - 5 QAR
5. Eggs - 18 QAR
6. Ice Cream - 10 QAR
7. Chips - 6 QAR
8. Cola - 2.50 QAR
9. Spices - 8.50 QAR
10. Rice - 35 QAR

## 🚀 Production Setup

When ready for real WhatsApp:

1. Get WhatsApp credentials from Meta
2. Update `.env` with tokens
3. Uncomment HTTP call in `WhatsAppController.php` line ~156
4. Set webhook URL in WhatsApp settings
5. Deploy to production domain

## 📞 Support Resources

-   `WHATSAPP_README.md` - Full guide
-   `WHATSAPP_TESTING_GUIDE.md` - Detailed tests
-   `WhatsApp_Grocery_API.postman_collection.json` - Postman collection
-   `IMPLEMENTATION_SUMMARY.md` - Technical overview

## 🎨 Customization

**Change AI provider:**

-   Edit `.env`: `AI_PROVIDER=groq` or `openai`

**Change cache time:**

-   Edit `WhatsAppController.php` line 125

**Change AI creativity:**

-   Edit `WhatsAppController.php` line 103, change `temperature`

**Add product search fields:**

-   Edit `matchProducts()` in `WhatsAppController.php`

## ✨ Key Features

✅ AI-powered item extraction  
✅ Database product matching  
✅ Order creation  
✅ Postman testable  
✅ OpenAI & Groq support  
✅ Caching system  
✅ Production-ready

## 🎯 Next Goals

-   [ ] Connect real WhatsApp API
-   [ ] Add payment gateway
-   [ ] Add order tracking
-   [ ] Multi-language support
-   [ ] User ratings
-   [ ] Delivery scheduling

---

**Last Updated:** 2025-12-09  
**Status:** ✅ Ready to Test
