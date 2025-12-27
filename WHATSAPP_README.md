# WhatsApp AI Grocery Ordering System

## 🎯 Quick Start (5 minutes)

### Step 1: Run Migrations

```bash
php artisan migrate
```

### Step 2: Seed Products

```bash
php artisan db:seed
```

### Step 3: Configure AI in `.env`

Choose ONE API:

```env
# Option A: OpenAI (recommended for accuracy)
AI_PROVIDER=openai
OPENAI_API_KEY=sk-your-key-here

# Option B: Groq (recommended for speed/cost)
AI_PROVIDER=groq
GROQ_API_KEY=gsk_your-key-here
```

### Step 4: Test with Postman

1. Download `WhatsApp_Grocery_API.postman_collection.json`
2. Import into Postman
3. Run the requests in order:
    - **Test 1:** Send "I need milk and bread"
    - **Test 2:** Reply "YES" to confirm order

## 📱 How It Works

### Flow Diagram

```
User Message (WhatsApp)
         ↓
   POST /api/whatsapp/webhook
         ↓
   Extract Items (AI)
         ↓
   Search Products DB
         ↓
   Show Available Items
         ↓
   User Says "YES"
         ↓
   Create Order
         ↓
   Order Confirmation
```

### Example Conversation

**User:** "I need milk and bread for breakfast"

**Bot:**

```
Here are the available items:

1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR
2. Bazzar Sliced White Bread (packet) – 4.00 QAR

Reply YES to place your order.
```

**User:** "YES"

**Bot:**

```
✅ Order Placed Successfully!

Order #1
Total: 16.00 QAR

Thank you for your order! Your groceries will be delivered soon.
```

## 📊 Available Products

| #   | Product                     | Category  | Price     | Unit        |
| --- | --------------------------- | --------- | --------- | ----------- |
| 1   | Almarai Fresh Milk Full Fat | Dairy     | 12.00 QAR | 2L          |
| 2   | Almarai Laban Up            | Dairy     | 1.50 QAR  | 200ml       |
| 3   | Bazzar Sliced White Bread   | Bakery    | 4.00 QAR  | packet      |
| 4   | QFM Flour No. 1             | Pantry    | 5.00 QAR  | 1kg         |
| 5   | Baladna Chicken Eggs        | Dairy     | 18.00 QAR | 30 pcs      |
| 6   | Dandy Vanilla Ice Cream     | Frozen    | 10.00 QAR | 1L          |
| 7   | Lays Chips Salt             | Snacks    | 6.00 QAR  | Family Pack |
| 8   | Pepsi                       | Beverages | 2.50 QAR  | 330ml       |
| 9   | Majboos Spice Mix           | Pantry    | 8.50 QAR  | 200g        |
| 10  | Basmati Rice India Gate     | Pantry    | 35.00 QAR | 5kg         |

## 🔗 API Endpoints

### POST /api/whatsapp/webhook

Process WhatsApp message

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

**Response:**

```json
{
    "success": true,
    "message": "Message processed",
    "reply": "Here are the available items:\n\n1. Almarai Fresh Milk Full Fat (2L) – 12.00 QAR\n...",
    "user": "1234567890"
}
```

### GET /api/whatsapp/reply/{whatsapp_user}

Get last reply sent to user

**Example:** `/api/whatsapp/reply/1234567890`

## 🤖 AI Integration

### Supported Providers

#### OpenAI

-   **Models:** gpt-3.5-turbo, gpt-4, gpt-4-turbo
-   **Cost:** ~$0.001 per request
-   **Speed:** Medium
-   **Accuracy:** High
-   **Setup:** Get key at https://platform.openai.com/api-keys

#### Groq (Recommended for Cost)

-   **Model:** mixtral-8x7b-32768
-   **Cost:** Free tier available
-   **Speed:** Very Fast (< 1 second)
-   **Accuracy:** High
-   **Setup:** Get key at https://console.groq.com/keys

**Switch Provider in `.env`:**

```env
AI_PROVIDER=groq  # or openai
```

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   └── WhatsAppController.php    # Main logic
├── Models/
│   ├── Product.php               # Product model
│   └── Order.php                 # Order model
routes/
├── api.php                        # API routes
database/
├── migrations/
│   ├── ..._create_products_table.php
│   └── ..._create_orders_table.php
└── seeders/
    └── ProductSeeder.php          # Sample data
```

## 🧪 Testing Scenarios

### Scenario 1: Valid Request

```json
{ "messages": [{ "from": "123", "text": { "body": "milk and bread" } }] }
```

✅ Shows matching products

### Scenario 2: Partial Match

```json
{ "messages": [{ "from": "123", "text": { "body": "rice and chicken" } }] }
```

✅ Shows rice (found), no chicken response

### Scenario 3: No Match

```json
{ "messages": [{ "from": "123", "text": { "body": "pizza and burgers" } }] }
```

⚠️ "Sorry, no items found in stock matching your request."

### Scenario 4: Confirm Order

```json
{ "messages": [{ "from": "123", "text": { "body": "YES" } }] }
```

✅ Creates order, shows confirmation

## ⚙️ Configuration

### Cache Duration

**File:** `app/Http/Controllers/WhatsAppController.php` (line ~125)

Change timeout (in minutes):

```php
Cache::put("order_$from", $matched, now()->addMinutes(10)); // Default: 10 minutes
```

### AI Temperature

**File:** `app/Http/Controllers/WhatsAppController.php`

Adjust AI creativity (0 = consistent, 1 = creative):

```php
"temperature" => 0.3, // Lower = more consistent results
```

### Product Search

**File:** `app/Http/Controllers/WhatsAppController.php` (line ~147)

Currently searches by:

-   Product name
-   Keywords field

To customize, modify `matchProducts()` method.

## 🔧 Troubleshooting

| Issue              | Solution                     |
| ------------------ | ---------------------------- |
| "No message"       | Check request JSON structure |
| AI returns null    | Verify API key in `.env`     |
| Products not found | Run `php artisan db:seed`    |
| Cache errors       | Run `php artisan migrate`    |
| Order not created  | Check database connection    |

**View Logs:**

```bash
tail -f storage/logs/laravel.log
```

## 🚀 Production Setup

When ready to connect real WhatsApp:

### 1. Get WhatsApp Business Account

-   Register at https://developers.facebook.com
-   Create business account
-   Generate access token

### 2. Update `.env`

```env
WHATSAPP_TOKEN=your_token_here
WHATSAPP_PHONE_ID=your_phone_id_here
```

### 3. Configure Webhook

-   Set webhook URL: `https://yourdomain.com/api/whatsapp/webhook`
-   Verify token (update in `whatsAppController.php` if needed)

### 4. Uncomment in Controller

**File:** `app/Http/Controllers/WhatsAppController.php` (line ~156)

Uncomment the actual WhatsApp API call:

```php
Http::withToken(env('WHATSAPP_TOKEN'))
    ->post("https://graph.facebook.com/v18.0/" . env('WHATSAPP_PHONE_ID') . "/messages", [...]);
```

## 📈 Future Enhancements

-   [ ] Multi-language support (Arabic/English)
-   [ ] Cart functionality
-   [ ] Payment integration
-   [ ] Order tracking
-   [ ] Rating system
-   [ ] Delivery scheduling
-   [ ] Promo codes
-   [ ] User preferences

## 📞 Support

-   Check logs: `storage/logs/laravel.log`
-   Review Postman collection for request format
-   Verify `.env` configuration

## 📄 License

MIT License - Free for use and modification

---

**Created:** 2025-12-09  
**Version:** 1.0
