# 📊 تحلیل جامع پروژه بر اساس تحلیل پایگاه داده SQL

<div dir="rtl">

## 🎯 خلاصه اجرایی

این پروژه یک **پلتفرم جامع فروشگاه چند فروشنده‌ای (Multi-Vendor Marketplace)** با قابلیت‌های پیشرفته B2B و B2C است که با استفاده از **Laravel** و **Filament v4** توسعه می‌یابد.

---

## 📋 فهرست مطالب

1. [معماری کلی سیستم](#معماری-کلی-سیستم)
2. [ماژول‌های اصلی](#ماژول‌های-اصلی)
3. [تحلیل عمیق هر بخش](#تحلیل-عمیق-هر-بخش)
4. [نقاط قوت پروژه](#نقاط-قوت-پروژه)
5. [چالش‌های فنی](#چالش‌های-فنی)
6. [پیشنهادات بهبود](#پیشنهادات-بهبود)
7. [نتیجه‌گیری](#نتیجه‌گیری)

---

## 🏗️ معماری کلی سیستم

### **مدل کسب‌وکار:**
┌─────────────────────────────────────────────────┐
│          پلتفرم مارکت‌پلیس چند فروشنده          │
├─────────────────────────────────────────────────┤
│  • B2C: فروش به مشتریان عادی                   │
│  • B2B: فروش عمده و قرارداد سازمانی             │
│  • مدل کمیسیون: درصدی از فروش هر فروشنده       │
│  • پرداخت اقساطی: تسهیلات خرید برای مشتریان    │
└─────────────────────────────────────────────────┘


### **ذینفعان اصلی:**
1. 👥 **مشتریان نهایی** (B2C)
2. 🏢 **خریداران سازمانی** (B2B - Ava Business)
3. 🏪 **فروشندگان** (Vendors)
4. 👨‍💼 **مدیران پلتفرم** (Admins)
5. 🎧 **تیم پشتیبانی** (Support Team)
6. 📦 **پشتیبانان انبار** (Warehouse Staff)

---

## 📦 ماژول‌های اصلی

بر اساس تحلیل دیتابیس، پروژه شامل **۱۸ ماژول اصلی** است:

| # | ماژول | تعداد جداول | اولویت | پیچیدگی |
|---|-------|-------------|---------|---------|
| 1️⃣ | **مدیریت کاربران و احراز هویت** | 8 | 🔴 بالا | متوسط |
| 2️⃣ | **مدیریت فروشندگان** | 4 | 🔴 بالا | بالا |
| 3️⃣ | **مدیریت محصولات** | 11 | 🔴 بالا | بالا |
| 4️⃣ | **مدیریت سفارشات** | 4 | 🔴 بالا | متوسط |
| 5️⃣ | **سیستم اقساط** | 3 | 🟡 متوسط | بالا |
| 6️⃣ | **مدیریت مالی** | 5 | 🔴 بالا | بالا |
| 7️⃣ | **تخفیفات و کوپن** | 3 | 🟡 متوسط | متوسط |
| 8️⃣ | **مدیریت انبار** | 4 | 🟡 متوسط | متوسط |
| 9️⃣ | **حمل و نقل و مکان** | 5 | 🟡 متوسط | متوسط |
| 🔟 | **مدیریت محتوا (CMS)** | 5 | 🟢 پایین | پایین |
| 1️⃣1️⃣ | **نظرات و دیدگاه‌ها** | 3 | 🟡 متوسط | پایین |
| 1️⃣2️⃣ | **باشگاه مشتریان** | 3 | 🟢 پایین | متوسط |
| 1️⃣3️⃣ | **تیکت و پشتیبانی** | 3 | 🟡 متوسط | پایین |
| 1️⃣4️⃣ | **تم و ظاهر** | 2 | 🟢 پایین | پایین |
| 1️⃣5️⃣ | **سئو و بازاریابی** | 3 | 🟡 متوسط | متوسط |
| 1️⃣6️⃣ | **تنظیمات سیستم** | 6 | 🟡 متوسط | پایین |
| 1️⃣7️⃣ | **سبد و لیست علاقه‌مندی** | 3 | 🔴 بالا | پایین |
| 1️⃣8️⃣ | **یکپارچه‌سازی‌ها** | 4 | 🟢 پایین | متوسط |

**جمع کل:** **۷۲ جدول** 🗄️

---

## 🔍 تحلیل عمیق هر بخش

### 1️⃣ **مدیریت کاربران و احراز هویت**

#### **جداول اصلی:**
```sql
users (کاربران اصلی)
├── user_profiles (پروفایل‌های تکمیلی)
├── user_addresses (آدرس‌ها)
├── user_groups (گروه‌های کاربری)
├── provinces (استان‌ها)
├── cities (شهرها)
├── roles (نقش‌ها)
└── permissions (دسترسی‌ها)
```

#### **قابلیت‌های کلیدی:**

✅ **احراز هویت چندلایه:**
- شماره موبایل (الزامی)
- ایمیل (اختیاری)
- کد ملی (برای B2B)
- تایید دو مرحله‌ای (OTP Sms Code)
- ورود با Google (Social Login)

✅ **تایید شاهکار:**
```sql
shahkar_verified BOOLEAN DEFAULT FALSE
shahkar_verification_date TIMESTAMP
```
این ویژگی برای **احراز هویت بانکی** و **مقررات KYC** ضروری است.

✅ **سیستم نقش‌ها و دسترسی‌ها (RBAC):**
- مدیر سیستم (Super Admin)
- مدیر فروشنده (Vendor Admin)
- پشتیبان
- مشتری عادی
- خریدار سازمانی

✅ **گروه‌های کاربری با امتیازات ویژه:**
```sql
credit_limit: حد اعتبار
discount_percentage: درصد تخفیف
max_installments: حداکثر تعداد اقساط
```

#### **نکات مهم:**

🔒 **امنیت:**
- رمز عبور Hash شده
- IP Tracking برای تشخیص فعالیت‌های مشکوک
- Soft Delete برای حفظ سوابق

📊 **داده‌های تحلیلی:**
```sql
last_login_at: آخرین ورود
last_login_ip: IP آخرین ورود
email_verified_at: تایید ایمیل
mobile_verified_at: تایید موبایل
```

---

### 2️⃣ **مدیریت فروشندگان (Vendor Management)**

#### **جداول اصلی:**
```sql
vendors (فروشندگان)
├── vendor_working_places (محل‌های کاری)
├── vendor_finances (مالی فروشندگان)
└── vendor_ratings (امتیازدهی)
```

#### **قابلیت‌های کلیدی:**

✅ **ثبت‌نام و تایید فروشنده:**
```sql
status: 'pending', 'approved', 'rejected', 'suspended', 'blocked'
approval_date: تاریخ تایید
approved_by: تایید شده توسط (مدیر)
```

✅ **احراز هویت قانونی:**
```sql
legal_name: نام قانونی شرکت
registration_number: شماره ثبت شرکت
economic_code: کد اقتصادی
national_id: شناسه ملی (10 رقم)
shahkar_verified: تایید شاهکار برای فروشندگان
```

✅ **مدیریت فروشگاه:**
```sql
shop_name: نام فروشگاه
shop_slug: آدرس یکتا (مثلاً: digikala.com/seller/shop-slug)
shop_logo: لوگوی فروشگاه
shop_banner: بنر فروشگاه
working_hours: ساعات کاری (JSONB)
```

**مثال JSONB برای ساعات کاری:**
```json
{
  "saturday": {"open": "09:00", "close": "18:00"},
  "sunday": {"open": "09:00", "close": "18:00"},
  "monday": {"open": "09:00", "close": "18:00"},
  "friday": {"open": "10:00", "close": "14:00"}
}
```

✅ **سیستم کمیسیون:**
```sql
commission_rate: نرخ کمیسیون (درصد)
total_sales: کل فروش
total_orders: تعداد کل سفارشات
```

✅ **محل‌های کاری متعدد:**
هر فروشنده می‌تواند چندین انبار/نمایندگی داشته باشد:
```sql
vendor_working_places:
  - is_main: آیا محل اصلی است
  - province_id, city_id: موقعیت جغرافیایی
  - latitude, longitude: مختصات GPS
```

✅ **مدیریت مالی فروشنده:**
```sql
vendor_finances:
  transaction_type: 'sale', 'commission', 'refund', 'withdrawal', 'penalty'
  balance: موجودی فعلی
  reference_type: 'order', 'refund', 'adjustment'
```

**فرآیند تسویه حساب:**
فروش محصول → کسر کمیسیون → واریز به کیف پول فروشنده → درخواست برداشت


✅ **امتیازدهی به فروشنده:**
```sql
vendor_ratings:
  shipping_rating: امتیاز ارسال (1-5)
  sales_rating: امتیاز فروش (1-5)
  overall_rating: امتیاز کلی (1-5)
  comment: نظر مشتری
```


### 3️⃣ **مدیریت محصولات (Product Management)**

#### **جداول اصلی:**
```sql
products (محصولات)
├── brands (برندها)
├── product_categories (دسته‌بندی‌ها - درختی)
├── product_attributes (ویژگی‌ها)
├── product_labels (برچسب‌ها)
├── product_variants (تنوع‌های محصول)
├── product_images (تصاویر)
├── product_attribute_values (مقادیر ویژگی‌ها)
├── category_product (رابطه محصول-دسته)
├── product_label_product (رابطه محصول-برچسب)
├── price_histories (تاریخچه قیمت)
└── stock_histories (تاریخچه موجودی)
```

#### **قابلیت‌های کلیدی:**

✅ **انواع محصول:**
```sql
product_type: 'simple', 'variable', 'digital', 'subscription'
```

- **Simple:** محصول ساده بدون تنوع (مثل کتاب)
- **Variable:** محصول با تنوع (مثل لباس با سایزهای مختلف)
- **Digital:** محصول دیجیتال (مثل نرم‌افزار)
- **Subscription:** اشتراک (مثل Netflix)

✅ **مدیریت قیمت:**
```sql
price: قیمت فروش
compare_price: قیمت قبل از تخفیف (برای نمایش تخفیف)
cost_price: قیمت تمام‌شده (برای محاسبه سود)
```

**نمایش تخفیف:**
قیمت اصلی: 1,000,000 تومان (compare_price)
قیمت فروش: 800,000 تومان (price)
میزان تخفیف: 20% (محاسبه شده)


✅ **موجودی و انبار:**
```sql
stock_quantity: موجودی فعلی
low_stock_threshold: آستانه موجودی کم
stock_status: 'in_stock', 'out_of_stock', 'backorder'
```

✅ **تنوع‌های محصول (Product Variants):**
```sql
product_variants:
  sku: کد منحصر به فرد
  price: قیمت این تنوع
  stock_quantity: موجودی این تنوع
  attribute_values: {color: 'red', size: 'XL'}
  is_default: آیا تنوع پیش‌فرض است
```

✅ **ویژگی‌های محصول (Attributes):**
```sql
product_attributes:
  type: 'color', 'size', 'material', 'weight', 'custom'
  is_filterable: قابل فیلتر در لیست محصولات
  is_variation: ایجاد تنوع محصول
```


✅ **برچسب‌های محصول (Labels):**
```sql
product_labels:
  - 'bestseller': پرفروش‌ترین
  - 'new': جدید
  - 'discount': تخفیف‌دار
  - 'featured': ویژه
```

✅ **تاریخچه قیمت:**
```sql
price_histories:
  old_price → new_price
  changed_by: کاربر تغییر دهنده
  change_reason: دلیل تغییر
```

این برای **پیگیری قیمت‌ها** و **تحلیل روند قیمت‌گذاری** استفاده می‌شود.

✅ **هوش مصنوعی:**
```sql
ai_comment_summary: خلاصه نظرات با AI
```
این فیلد برای **ساخت خلاصه خودکار** از نظرات کاربران با GPT استفاده می‌شود.

✅ **SEO و بهینه‌سازی:**
```sql
meta_title: عنوان متا
meta_description: توضیحات متا
meta_keywords: کلمات کلیدی
seo_schema: JSON-LD Schema (JSONB)
canonical_url: آدرس اصلی
noindex: عدم نمایه‌سازی توسط گوگل
```



#### **نکات ویژه:**

🎯 **معماری انعطاف‌پذیر:**
- پشتیبانی از محصولات **ساده** و **پیچیده**
- قابلیت افزودن **ویژگی‌های دلخواه**
- سیستم **تگ‌گذاری چندگانه**

📊 **تحلیل و گزارش:**
```sql
views_count: تعداد بازدید
sales_count: تعداد فروش
rating_average: میانگین امتیاز
rating_count: تعداد امتیازها
```

⚠️ **چالش‌ها:**
- **پیچیدگی Query** برای فیلترهای چندگانه
- **حجم بالای داده** برای تصاویر
- نیاز به **Elasticsearch** برای جستجوی پیشرفته

---

### 4️⃣ **مدیریت سفارشات (Order Management)**

#### **جداول اصلی:**
```sql
orders (سفارشات)
├── order_items (آیتم‌های سفارش)
├── order_status_histories (تاریخچه وضعیت)
└── order_returns (مرجوعی‌ها)
    └── order_return_items (آیتم‌های مرجوعی)
```

#### **قابلیت‌های کلیدی:**

✅ **شماره سفارش یکتا:**
```sql
order_number: VARCHAR(50) UNIQUE
-- مثال: ORD-2025-10-09-12345
```

✅ **روش‌های پرداخت:**
```sql
payment_method: 'online', 'cash', 'installment', 'wallet'
```

✅ **وضعیت پرداخت:**
```sql
payment_status: 'pending', 'paid', 'failed', 'refunded', 'partial'
```

✅ **وضعیت سفارش:**
```sql
order_status: 
  - 'pending': در انتظار تایید
  - 'processing': در حال پردازش
  - 'shipped': ارسال شده
  - 'delivered': تحویل داده شده
  - 'cancelled': لغو شده
  - 'returned': مرجوع شده
```

✅ **محاسبه قیمت:**
```sql
subtotal: جمع فرعی (قیمت محصولات)
discount_amount: مبلغ تخفیف
tax_amount: مبلغ مالیات (9%)
shipping_cost: هزینه ارسال
total_amount: جمع کل نهایی
```

**فرمول:**
total_amount = subtotal - discount_amount + tax_amount + shipping_cost


✅ **آدرس‌های سفارش:**
```sql
shipping_address_id: آدرس ارسال
billing_address_id: آدرس صورتحساب
```

✅ **پیگیری ارسال:**
```sql
tracking_number: شماره پیگیری مرسوله
postal_barcode: بارکد پستی
shipped_at: تاریخ ارسال
delivered_at: تاریخ تحویل
```

✅ **تاریخچه وضعیت:**
```sql
order_status_histories:
  old_status → new_status
  changed_by: کاربر تغییر دهنده
  notes: یادداشت تغییر
```

**مثال:**
1. pending → processing (توسط فروشنده)
2. processing → shipped (توسط پست)
3. shipped → delivered (توسط سیستم خودکار)


✅ **مرجوعی کالا:**
```sql
order_returns:
  return_number: شماره مرجوعی (RET-20251009-001)
  reason: دلیل مرجوعی
  status: 'pending', 'approved', 'rejected', 'completed'
  refund_amount: مبلغ بازگشتی
  refund_method: 'original', 'wallet', 'cash'
```

✅ **ثبت فعالیت کاربر:**
```sql
ip_address: آدرس IP سفارش
user_agent: اطلاعات مرورگر
```

برای **جلوگیری از تقلب** و **تشخیص الگوی خرید**.

#### **نکات ویژه:**

🎯 **تقسیم سفارش چند فروشنده:**
```sql
vendor_id در orders: فروشنده مربوط به سفارش
vendor_id در order_items: فروشنده هر آیتم
```

اگر مشتری از ۳ فروشنده مختلف خرید کند:
سفارش اصلی (ID: 1000)
├── آیتم 1: فروشنده A
├── آیتم 2: فروشنده B
└── آیتم 3: فروشنده C


⚠️ **چالش‌ها:**
- **هماهنگی چند فروشنده** برای ارسال
- **محاسبه پیچیده هزینه ارسال**
- **مدیریت مرجوعی جزئی**

---

### 5️⃣ **سیستم اقساط (Installment System)**

#### **جداول اصلی:**
```sql
installment_plans (طرح‌های اقساط)
├── installment_orders (سفارشات اقساطی)
└── installment_payments (پرداخت‌های اقساط)
```

#### **قابلیت‌های کلیدی:**

✅ **طرح‌های اقساط:**
```sql
installment_plans:
  duration_months: 3, 6, 9, 12, 18, 24 ماه
  interest_rate: نرخ سود (درصد)
  down_payment_percentage: درصد پیش‌پرداخت (10%-50%)
  late_fee_percentage: درصد جریمه دیرکرد
  early_settlement_discount: تخفیف تسویه زودهنگام
  min_purchase_amount: حداقل مبلغ خرید
```

**مثال طرح:**
طرح 6 ماهه:
- مدت: 6 ماه
- سود: 15%
- پیش‌پرداخت: 20%
- حداقل خرید: 5,000,000 تومان


✅ **محاسبه اقساط:**
```sql
installment_orders:
  total_amount: مبلغ کل سفارش
  down_payment: پیش‌پرداخت
  interest_amount: مبلغ سود
  installment_amount: مبلغ هر قسط
  remaining_amount: باقیمانده بدهی
```

**فرمول محاسبه:**
```python
total = 10,000,000 تومان
down_payment = total × 20% = 2,000,000 تومان
remaining = total - down_payment = 8,000,000 تومان
interest = remaining × 15% = 1,200,000 تومان
total_with_interest = remaining + interest = 9,200,000 تومان
monthly_installment = total_with_interest / 6 = 1,533,333 تومان
```

✅ **پرداخت اقساط:**
```sql
installment_payments:
  installment_number: شماره قسط (1 تا 6)
  due_date: سررسید
  amount: مبلغ قسط
  paid_amount: مبلغ پرداخت شده
  late_fee: جریمه دیرکرد
  payment_status: 'pending', 'paid', 'overdue', 'failed'
```

✅ **مدیریت دیرکرد:**
```sql
late_fee_applied: آیا جریمه اعمال شده
days_overdue: تعداد روزهای تاخیر
```

**مثال:**
سررسید: 1404/07/01
پرداخت: 1404/07/10 (9 روز تاخیر)
جریمه: 1,533,333 × 2% = 30,666 تومان


✅ **یادآوری خودکار:**
سیستم باید:
- **3 روز قبل** از سررسید: SMS/Email
- **روز سررسید**: اعلان
- **بعد از سررسید**: اخطار + اعمال جریمه

#### **نکات ویژه:**

🎯 **مدل کسب‌وکار:**
- **درآمد پلتفرم:** کمیسیون + سود اقساط
- **ریسک:** پلتفرم باید به فروشنده پول کامل بدهد ولی از مشتری قسطی دریافت می‌کند

⚠️ **چالش‌های قانونی:**
- نیاز به **مجوز از بانک مرکزی**
- رعایت قوانین **ربا**
- **بیمه ریسک** عدم پرداخت

🔒 **امنیت:**
- بررسی **اعتبار مشتری**
- محدودیت **تعداد اقساط همزمان**
- **بلاک لیست** بدهکاران

---

### 6️⃣ **مدیریت مالی (Financial Management)**

#### **جداول اصلی:**
```sql
transactions (تراکنش‌ها)
├── wallets (کیف پول کاربران)
├── wallet_transactions (تراکنش‌های کیف پول)
├── vendor_settlements (تسویه حساب فروشندگان)
└── invoices (فاکتورها)
```

#### **قابلیت‌های کلیدی:**

✅ **سیستم کیف پول:**
```sql
wallets:
  balance: موجودی فعلی
  pending_balance: موجودی در انتظار تایید
  total_deposits: کل واریزها
  total_withdrawals: کل برداشت‌ها
```

**کاربردها:**
- پرداخت سفارش از کیف پول
- برگشت وجه مرجوعی به کیف پول
- شارژ کیف پول

✅ **تراکنش‌های کیف پول:**
```sql
wallet_transactions:
  transaction_type: 
    - 'deposit': واریز
    - 'withdrawal': برداشت
    - 'purchase': خرید
    - 'refund': بازگشت وجه
    - 'bonus': جایزه
    - 'commission': کمیسیون
  status: 'pending', 'completed', 'failed', 'cancelled'
```

✅ **تسویه حساب فروشندگان:**
```sql
vendor_settlements:
  settlement_period_start: شروع دوره
  settlement_period_end: پایان دوره
  total_sales: کل فروش
  commission_amount: مبلغ کمیسیون
  net_amount: مبلغ خالص (بعد از کمیسیون)
  settlement_status: 'pending', 'processing', 'completed', 'rejected'
```

**فرآیند تسویه:**
1. محاسبه فروش دوره (مثلاً هفتگی)
2. کسر کمیسیون پلتفرم
3. کسر هزینه‌های مرجوعی
4. واریز به حساب فروشنده


**مثال:**
فروش هفته: 50,000,000 تومان
کمیسیون 10%: -5,000,000 تومان
مرجوعی‌ها: -2,000,000 تومان
──────────────────────────
خالص قابل پرداخت: 43,000,000 تومان


✅ **فاکتورها:**
```sql
invoices:
  invoice_type: 'purchase', 'refund', 'settlement'
  invoice_number: شماره فاکتور
  tax_amount: مبلغ مالیات (9%)
  discount_amount: مبلغ تخفیف
  total_amount: مبلغ کل
```

✅ **تراکنش‌های عمومی:**
```sql
transactions:
  gateway: 'zarinpal', 'mellat', 'parsian', 'sadad'
  ref_number: شماره مرجع بانکی
  tracking_code: کد پیگیری
  card_number: شماره کارت (4 رقم آخر)
```

#### **نکات ویژه:**

🎯 **یکپارچگی با درگاه‌های پرداخت:**
پشتیبانی از درگاه‌های محبوب ایرانی:
- زرین‌پال
- بانک ملت
- پارسیان
- سداد
- پاسارگاد

⚠️ **چالش‌های مالی:**
1. **مدیریت نقدینگی**: پول مشتری باید به فروشنده برسد
2. **تشخیص تقلب**: تراکنش‌های مشکوک
3. **حسابداری دقیق**: هر تومان باید قابل پیگیری باشد

🔒 **امنیت مالی:**
- **رمزنگاری** اطلاعات بانکی
- **Audit Log** برای تمام تراکنش‌ها
- **حد مجاز برداشت** روزانه/هفتگی

---

### 7️⃣ **تخفیفات و کوپن (Discounts & Coupons)**

#### **جداول اصلی:**
```sql
coupons (کوپن‌ها)
├── coupon_usages (استفاده از کوپن)
└── bulk_discounts (تخفیفات عمده B2B)
```

#### **قابلیت‌های کلیدی:**

✅ **انواع تخفیف:**
```sql
discount_type:
  - 'percentage': درصدی (مثلاً 20%)
  - 'fixed': مبلغ ثابت (مثلاً 50,000 تومان)
  - 'free_shipping': ارسال رایگان
```

✅ **محدودیت‌های کوپن:**
```sql
coupons:
  code: کد کوپن (مثلاً: SUMMER20)
  min_purchase_amount: حداقل خرید
  max_discount_amount: حداکثر تخفیف
  usage_limit: محدودیت تعداد استفاده
  usage_limit_per_user: محدودیت هر کاربر
  valid_from: تاریخ شروع
  valid_until: تاریخ پایان
```

**مثال:**
کد: NEWYEAR30
تخفیف: 30%
حداقل خرید: 1,000,000 تومان
حداکثر تخفیف: 200,000 تومان
تعداد: 1000 بار
هر کاربر: 1 بار
اعتبار: 1404/01/01 تا 1404/01/15


✅ **محدوده اعمال:**
```sql
applicable_categories: دسته‌های مجاز (JSONB)
applicable_products: محصولات مجاز (JSONB)
applicable_vendors: فروشندگان مجاز (JSONB)
excluded_products: محصولات مستثنی (JSONB)
```

**مثال:**
```json
{
  "categories": [1, 5, 10],
  "vendors": [2, 7],
  "exclude_products": [100, 200]
}
```

✅ **تخفیفات عمده (B2B):**
```sql
bulk_discounts:
  min_quantity: حداقل تعداد
  max_quantity: حداکثر تعداد
  discount_percentage: درصد تخفیف
```

**جدول پلکانی:**
10-50 عدد: 5% تخفیف
51-100 عدد: 10% تخفیف
101-500 عدد: 15% تخفیف
500+ عدد: 20% تخفیف


✅ **ردیابی استفاده:**
```sql
coupon_usages:
  user_id: کاربر استفاده کننده
  order_id: سفارش مرتبط
  discount_amount: مبلغ تخفیف اعمال شده
```

#### **نکات ویژه:**

🎯 **استراتژی بازاریابی:**
- **کوپن‌های فصلی**: عید، نوروز، بلک فرایدی
- **کوپن‌های ویژه کاربران جدید**
- **کوپن‌های وفاداری**: برای خریداران VIP
- **کوپن‌های ارجاعی**: معرفی دوست

⚠️ **جلوگیری از سوء استفاده:**
- محدودیت **IP**
- محدودیت **شماره موبایل**
- **Captcha** هنگام استفاده
- **بلاک لیست** کاربران سوء استفاده کننده

---

### 8️⃣ **مدیریت انبار (Warehouse Management)**

#### **جداول اصلی:**
```sql
warehouses (انبارها)
├── warehouse_assignments (تخصیص محصول به انبار)
├── warehouse_transfers (انتقال بین انبار)
└── warehouse_receipts (رسیدهای انبار)
```

#### **قابلیت‌های کلیدی:**

✅ **انبارهای چندگانه:**
```sql
warehouses:
  name: نام انبار
  type: 'main', 'branch', 'vendor', 'dropship'
  province_id, city_id: موقعیت جغرافیایی
  is_active: وضعیت فعال
```

**انواع انبار:**
- **Main**: انبار مرکزی پلتفرم
- **Branch**: شعبه
- **Vendor**: انبار فروشنده
- **Dropship**: ارسال مستقیم از تولیدکننده

✅ **تخصیص محصول:**
```sql
warehouse_assignments:
  warehouse_id: شناسه انبار
  product_id: شناسه محصول
  quantity: موجودی این محصول در این انبار
  reserved_quantity: موجودی رزرو شده
  available_quantity: موجودی قابل فروش
```

**فرمول:**
available = quantity - reserved


✅ **انتقال بین انبار:**
```sql
warehouse_transfers:
  from_warehouse_id: از انبار
  to_warehouse_id: به انبار
  transfer_status: 'pending', 'in_transit', 'completed', 'cancelled'
  shipped_at: تاریخ ارسال
  received_at: تاریخ دریافت
```

**فرآیند:**
1. ایجاد درخواست انتقال
2. تایید توسط مدیر
3. ارسال (کسر از انبار مبدا)
4. دریافت (افزایش به انبار مقصد)


✅ **رسیدهای انبار:**
```sql
warehouse_receipts:
  receipt_type: 'purchase', 'return', 'transfer', 'adjustment'
  reference_type: 'order', 'transfer', 'manual'
  notes: یادداشت
```

برای **حسابداری انبار** و **پیگیری موجودی**.

#### **نکات ویژه:**

🎯 **بهینه‌سازی ارسال:**
سیستم باید **نزدیک‌ترین انبار** را برای ارسال انتخاب کند:
مشتری در تهران
├── انبار تهران (100 کیلومتر) ✅
├── انبار کرج (150 کیلومتر)
└── انبار اصفهان (500 کیلومتر)


⚠️ **چالش‌ها:**
- **هماهنگی بین انبارها**
- **محاسبه دقیق موجودی**
- **مدیریت موجودی رزرو شده**

---

### 9️⃣ **حمل و نقل و مکان (Shipping & Location)**

#### **جداول اصلی:**
```sql
shipping_methods (روش‌های ارسال)
├── shipping_method_categories (رابطه با دسته‌ها)
├── shipping_method_user_groups (رابطه با گروه‌های کاربری)
└── shipping_zones (مناطق ارسال)
    └── shipping_zone_provinces (رابطه با استان‌ها)
```

#### **قابلیت‌های کلیدی:**

✅ **روش‌های ارسال:**
```sql
shipping_methods:
  name: نام (مثلاً پست پیشتاز)
  type: 'standard', 'express', 'same_day', 'vendor_pickup'
  base_cost: هزینه پایه
  cost_per_kg: هزینه هر کیلوگرم
  free_shipping_threshold: آستانه ارسال رایگان
  estimated_days_min: حداقل زمان تحویل
  estimated_days_max: حداکثر زمان تحویل
```

**مثال:**
پست پیشتاز:
- هزینه پایه: 30,000 تومان
- هزینه هر کیلو: 5,000 تومان
- ارسال رایگان: خریدهای بالای 500,000 تومان
- زمان تحویل: 2-3 روز کاری


✅ **محاسبه هزینه ارسال:**
```python
def calculate_shipping_cost(weight, total_amount, method):
    if total_amount >= method.free_shipping_threshold:
        return 0
    
    cost = method.base_cost + (weight * method.cost_per_kg)
    return cost

# مثال:
وزن سفارش: 2.5 کیلوگرم
مبلغ سفارش: 300,000 تومان
─────────────────────────
هزینه ارسال: 30,000 + (2.5 × 5,000) = 42,500 تومان
```

✅ **مناطق ارسال:**
```sql
shipping_zones:
  name: نام منطقه (مثلاً: تهران و حومه)
  type: 'city', 'province', 'region', 'custom'
  additional_cost: هزینه اضافی
  additional_days: روز اضافی تحویل
```

**مثال:**
منطقه 1: تهران (هزینه پایه)
منطقه 2: کرج (+10,000 تومان، +1 روز)
منطقه 3: شهرستان‌های تهران (+20,000 تومان، +2 روز)
منطقه 4: سایر استان‌ها (+50,000 تومان، +5 روز)


✅ **محدودیت‌های ارسال:**
```sql
shipping_method_categories: محدودیت به دسته خاص
shipping_method_user_groups: محدودیت به گروه کاربری خاص
```

**مثال:**
ارسال فوری:
- فقط برای دسته "کالای دیجیتال"
- فقط برای گروه "کاربران VIP"


#### **نکات ویژه:**

🎯 **بهینه‌سازی هزینه:**
- **ارسال یکجا** چند محصول از یک فروشنده
- **ترکیب سفارشات** هم‌مسیر
- **تخفیف ارسال** برای خریدهای بالا

⚠️ **چالش‌ها:**
- محاسبه **وزن حجمی**: `(L × W × H) / 5000`
- مدیریت **سفارشات چند فروشنده‌ای**
- **هماهنگی با شرکت‌های پست**

---

### 🔟 **مدیریت محتوا - CMS (Content Management)**

#### **جداول اصلی:**
```sql
pages (صفحات)
posts (مقالات)
├── post_categories (دسته‌بندی مقالات)
├── post_tags (برچسب‌های مقالات)
├── category_post (رابطه مقاله-دسته)
└── post_tag (رابطه مقاله-برچسب)
```

#### **قابلیت‌های کلیدی:**

✅ **صفحات استاتیک:**
```sql
pages:
  title: عنوان (مثلاً: درباره ما)
  slug: آدرس (about-us)
  content: محتوا (HTML/Markdown)
  template: قالب نمایش
  status: 'draft', 'published', 'scheduled'
  published_at: تاریخ انتشار
```

**کاربردها:**
- درباره ما
- تماس با ما
- قوانین و مقررات
- سوالات متداول (FAQ)
- راهنمای خرید

✅ **سیستم وبلاگ:**
```sql
posts:
  title: عنوان مقاله
  slug: آدرس یکتا
  excerpt: خلاصه مقاله
  content: محتوای کامل
  featured_image: تصویر شاخص
  author_id: نویسنده
  views_count: تعداد بازدید
  reading_time: زمان خواندن (دقیقه)
```

✅ **دسته‌بندی و برچسب‌گذاری:**
```sql
post_categories: دسته‌های مقالات (درختی)
post_tags: برچسب‌های مقالات
```

**مثال:**
مقاله: "بهترین گوشی‌های 2025"
├── دسته: تکنولوژی > موبایل
└── برچسب‌ها: [گوشی, سامسونگ, اپل, بررسی]


✅ **SEO و بازاریابی محتوا:**
```sql
meta_title: عنوان سئو
meta_description: توضیحات سئو
meta_keywords: کلمات کلیدی
canonical_url: آدرس اصلی
noindex: عدم نمایه‌سازی
```

✅ **زمان‌بندی انتشار:**
```sql
status: 'draft', 'published', 'scheduled'
published_at: تاریخ انتشار
```

**مثال:**
مقاله: "راهنمای خرید عید"
وضعیت: برنامه‌ریزی شده
تاریخ انتشار: 1404/12/20 (10 روز قبل از عید)


#### **نکات ویژه:**

🎯 **استراتژی محتوا:**
- **بلاگ آموزشی**: جذب ترافیک ارگانیک
- **راهنمای خرید**: افزایش تبدیل
- **معرفی محصولات**: لینک به محصولات فروشگاه

📊 **تحلیل محتوا:**
```sql
views_count: تعداد بازدید
reading_time: زمان مطالعه
```

این داده‌ها برای **بهینه‌سازی محتوا** استفاده می‌شوند.

---

### 1️⃣1️⃣ **نظرات و دیدگاه‌ها (Reviews & Comments)**

#### **جداول اصلی:**
```sql
reviews (نظرات محصول)
comments (دیدگاه‌ها - Polymorphic)
product_questions (سوالات محصول)
```

#### **قابلیت‌های کلیدی:**

✅ **نظرات محصول:**
```sql
reviews:
  user_id: کاربر نظر دهنده
  product_id: محصول
  order_id: سفارش مرتبط
  rating: امتیاز (1-5)
  title: عنوان نظر
  comment: متن نظر
  pros: نکات مثبت (JSONB)
  cons: نکات منفی (JSONB)
  images: تصاویر (JSONB)
  is_verified_purchase: خرید تایید شده
  vendor_reply: پاسخ فروشنده
  status: 'pending', 'approved', 'rejected'
```

**مثال نظر:**
```json
{
  "rating": 4,
  "title": "محصول خوبی است",
  "pros": ["کیفیت عالی", "ارسال سریع", "بسته‌بندی مناسب"],
  "cons": ["قیمت بالا", "دفترچه راهنما ناقص"],
  "images": ["image1.jpg", "image2.jpg"]
}
```

✅ **پاسخ فروشنده:**
```sql
vendor_reply: پاسخ فروشنده به نظر
vendor_reply_at: تاریخ پاسخ
```

این باعث **افزایش اعتماد** و **تعامل** می‌شود.

✅ **خرید تایید شده:**
```sql
is_verified_purchase: آیا این کاربر واقعاً محصول را خریده
```

نظرات با **خرید تایید شده** اعتبار بیشتری دارند.

✅ **دیدگاه‌های Polymorphic:**
```sql
comments:
  commentable_type: 'Product', 'Post', 'Page'
  commentable_id: شناسه مورد نظر
  parent_id: دیدگاه والد (برای ریپلای)
```

**ساختار درختی:**
دیدگاه 1 (پدر)
├── دیدگاه 2 (پاسخ)
│   └── دیدگاه 3 (پاسخ به پاسخ)
└── دیدگاه 4 (پاسخ)


✅ **سوالات محصول:**
```sql
product_questions:
  question: سوال کاربر
  answer: پاسخ
  answered_by: پاسخ دهنده
  answered_at: تاریخ پاسخ
  is_helpful: آیا مفید بود
```

**مثال:**
سوال: آیا این محصول گارانتی دارد؟
پاسخ: بله، 18 ماه گارانتی شرکتی
پاسخ توسط: فروشنده


✅ **مدیریت نظرات:**
```sql
status: 'pending', 'approved', 'rejected', 'spam'
```

نظرات باید توسط **مدیر یا AI** بررسی شوند.

#### **نکات ویژه:**

🎯 **اهمیت نظرات:**
- **افزایش اعتماد** خریداران
- **بازخورد به فروشندگان**
- **بهبود SEO** (محتوای تولید شده توسط کاربر)

🤖 **تشخیص نظرات جعلی:**
- بررسی **IP** و **User Agent**
- تشخیص **الگوهای تکراری**
- استفاده از **AI** برای تشخیص اسپم

📊 **تحلیل احساسات:**
استفاده از AI برای:
- **دسته‌بندی نظرات**: مثبت/منفی/خنثی
- **استخراج نکات کلیدی**
- **ایجاد خلاصه خودکار** (فیلد `ai_comment_summary` در جدول products)

---

### 1️⃣2️⃣ **باشگاه مشتریان (Customer Club & Loyalty)**

#### **جداول اصلی:**
```sql
customer_club_scores (امتیازات باشگاه)
point_transactions (تراکنش‌های امتیاز)
point_rules (قوانین امتیاز)
```

#### **قابلیت‌های کلیدی:**

✅ **سیستم امتیازدهی:**
```sql
customer_club_scores:
  user_id: کاربر
  total_points: کل امتیازات
  used_points: امتیازات استفاده شده
  available_points: امتیازات قابل استفاده
  lifetime_points: امتیازات کل دریافتی
  tier_level: سطح عضویت
```

**سطوح عضویت:**
برنز: 0-1,000 امتیاز
نقره: 1,001-5,000 امتیاز
طلا: 5,001-10,000 امتیاز
پلاتین: 10,000+ امتیاز


✅ **تراکنش‌های امتیاز:**
```sql
point_transactions:
  transaction_type:
    - 'earn': کسب امتیاز
    - 'redeem': استفاده امتیاز
    - 'expire': انقضای امتیاز
    - 'adjustment': تعدیل
  points: تعداد امتیاز
  reference_type: 'Order', 'Review', 'Referral'
  expires_at: تاریخ انقضا
```

**منابع کسب امتیاز:**
خرید: 1 امتیاز به ازای هر 10,000 تومان
نظر: 10 امتیاز
معرفی دوست: 50 امتیاز
تولد: 100 امتیاز


✅ **قوانین امتیاز:**
```sql
point_rules:
  rule_type: 'purchase', 'review', 'referral', 'birthday'
  points_per_unit: امتیاز هر واحد
  min_purchase_amount: حداقل خرید
  max_points_per_transaction: حداکثر امتیاز هر تراکنش
```

**مثال:**
قانون خرید:
- نوع: purchase
- امتیاز: 1 به ازای هر 10,000 تومان
- حداقل خرید: 50,000 تومان
- حداکثر امتیاز: 500 امتیاز در هر خرید


✅ **انقضای امتیازات:**
```sql
expires_at: تاریخ انقضا (مثلاً 1 سال)
```

این باعث **ترغیب به خرید مجدد** می‌شود.

✅ **استفاده از امتیازات:**
```python
# تبدیل امتیاز به تومان
100 امتیاز = 10,000 تومان تخفیف

# مثال:
امتیاز کاربر: 500 امتیاز
قابل استفاده: 500 × 100 = 50,000 تومان تخفیف
```

#### **نکات ویژه:**

🎯 **استراتژی وفاداری:**
- **تشویق خرید مکرر**
- **افزایش ارزش طول عمر مشتری (CLV)**
- **بازاریابی دهان به دهان**

📊 **گیمیفیکیشن:**
- **سطوح عضویت**: برنز، نقره، طلا
- **نشان‌های افتخار**: خریدار VIP، نظردهنده فعال
- **رقابت**: جدول امتیازات

⚠️ **چالش‌ها:**
- **مدیریت هزینه امتیازات**
- **جلوگیری از سوء استفاده**
- **محاسبه دقیق ارزش امتیاز**

---

### 1️⃣3️⃣ **تیکت و پشتیبانی (Ticket & Support)**

#### **جداول اصلی:**
```sql
tickets (تیکت‌ها)
├── ticket_messages (پیام‌های تیکت)
└── ticket_attachments (فایل‌های پیوست)
```

#### **قابلیت‌های کلیدی:**

✅ **سیستم تیکتینگ:**
```sql
tickets:
  ticket_number: شماره تیکت (TCK-20251009-001)
  user_id: کاربر
  vendor_id: فروشنده (اختیاری)
  assigned_to: کارشناس تخصیص یافته
  category: دسته‌بندی
  priority: 'low', 'medium', 'high', 'urgent'
  status: 'open', 'in_progress', 'waiting_user', 'resolved', 'closed'
  subject: موضوع
```

**دسته‌بندی تیکت‌ها:**
- سفارش و پرداخت
- مشکل فنی
- شکایت از فروشنده
- درخواست مرجوعی
- پیشنهاد و انتقاد


✅ **اولویت‌بندی:**
```sql
priority:
  - 'low': کم (پاسخ در 48 ساعت)
  - 'medium': متوسط (پاسخ در 24 ساعت)
  - 'high': بالا (پاسخ در 6 ساعت)
  - 'urgent': فوری (پاسخ در 1 ساعت)
```

✅ **پیام‌های تیکت:**
```sql
ticket_messages:
  ticket_id: شناسه تیکت
  user_id: فرستنده
  message: متن پیام
  is_internal: پیام داخلی (فقط برای تیم)
```

**مثال گفتگو:**
مشتری: سفارشم هنوز نرسیده
پشتیبان (internal): بررسی شد، سفارش در انبار مانده
پشتیبان: سفارش شما الان ارسال می‌شود
مشتری: ممنون


✅ **پیوست فایل:**
```sql
ticket_attachments:
  file_path: مسیر فایل
  file_size: حجم فایل
  mime_type: نوع فایل
```

کاربردها:
- **اسکرین‌شات** مشکل
- **فاکتور** خرید
- **عکس** محصول معیوب

✅ **ردیابی زمان:**
```sql
first_response_at: اولین پاسخ
resolved_at: تاریخ حل شدن
closed_at: تاریخ بسته شدن
```

برای **محاسبه SLA** (Service Level Agreement).

#### **نکات ویژه:**

🎯 **شاخص‌های کلیدی (KPI):**
- زمان پاسخ اول (First Response Time)
- زمان حل مشکل (Resolution Time)
- رضایت مشتری (CSAT)
- تعداد تیکت‌های باز


🤖 **خودکارسازی:**
- **پاسخ خودکار** به سوالات متداول
- **تخصیص خودکار** به کارشناس
- **اولویت‌بندی خودکار** با AI

📊 **داشبورد پشتیبانی:**
تیکت‌های باز: 45
در انتظار پاسخ: 12
حل شده امروز: 28
میانگین زمان پاسخ: 2 ساعت


---

### 1️⃣4️⃣ **تم و ظاهر (Theme & CMS)**

#### **جداول اصلی:**
```sql
banners (بنرها)
menus (منوها)
```

#### **قابلیت‌های کلیدی:**

✅ **مدیریت بنرها:**
```sql
banners:
  title: عنوان بنر
  image: تصویر
  link: لینک هدف
  position: 'home_slider', 'sidebar', 'category_top'
  order: ترتیب نمایش
  start_date: تاریخ شروع
  end_date: تاریخ پایان
  click_count: تعداد کلیک
  impression_count: تعداد نمایش
```

**موقعیت‌های بنر:**
- اسلایدر صفحه اصلی
- سایدبار
- بالای دسته‌بندی
- بین محصولات
- پاپ‌آپ


✅ **سیستم منو:**
```sql
menus:
  title: عنوان منو
  menu_type: 'header', 'footer', 'sidebar'
  items: آیتم‌های منو (JSONB)
```

**مثال JSONB:**
```json
{
  "items": [
    {
      "title": "دسته‌بندی",
      "url": "#",
      "children": [
        {"title": "موبایل", "url": "/category/mobile"},
        {"title": "لپ‌تاپ", "url": "/category/laptop"}
      ]
    },
    {
      "title": "تماس با ما",
      "url": "/contact"
    }
  ]
}
```

✅ **ردیابی عملکرد:**
```sql
click_count: تعداد کلیک روی بنر
impression_count: تعداد نمایش بنر
```

**محاسبه CTR:**
CTR = (click_count / impression_count) × 100%


#### **نکات ویژه:**

🎯 **A/B Testing:**
- آزمایش **چند ورژن بنر**
- انتخاب **بهترین بنر** بر اساس CTR

📊 **تحلیل کلیک:**
- کدام بنرها **بیشترین کلیک** را دارند
- **بهینه‌سازی موقعیت** بنرها

---

### 1️⃣5️⃣ **سئو و بازاریابی (SEO & Marketing)**

#### **جداول اصلی:**
```sql
redirects (ریدایرکت‌ها)
seo_metas (متاهای سئو - Polymorphic)
sitemaps (نقشه سایت)
```

#### **قابلیت‌های کلیدی:**

✅ **مدیریت ریدایرکت:**
```sql
redirects:
  from_url: آدرس قدیمی
  to_url: آدرس جدید
  redirect_type: '301', '302', '307'
  is_active: فعال بودن
```

**کاربردها:**
- تغییر URL محصولات
- حذف صفحات قدیمی
- جلوگیری از 404

✅ **متاهای سئو:**
```sql
seo_metas:
  seoable_type: 'Product', 'Category', 'Post'
  seoable_id: شناسه
  meta_title: عنوان متا
  meta_description: توضیحات متا
  meta_keywords: کلمات کلیدی
  og_title: عنوان Open Graph
  og_description: توضیحات Open Graph
  og_image: تصویر Open Graph
```

**Open Graph** برای اشتراک‌گذاری در **شبکه‌های اجتماعی** استفاده می‌شود.

✅ **نقشه سایت (Sitemap):**
```sql
sitemaps:
  url: آدرس صفحه
  priority: اولویت (0.0-1.0)
  changefreq: 'daily', 'weekly', 'monthly'
  last_modified: آخرین تغییر
```

**مثال:**
```xml
<url>
  <loc>https://shop.com/product/iphone-15</loc>
  <lastmod>2025-10-09</lastmod>
  <changefreq>weekly</changefreq>
  <priority>0.8</priority>
</url>
```

#### **نکات ویژه:**

🎯 **بهینه‌سازی برای موتورهای جستجو:**
- **ساختار URL** تمیز و معنادار
- **متاهای منحصر به فرد**
- **Schema Markup** (JSON-LD)
- **صفحات AMP** (Accelerated Mobile Pages)

📊 **پیگیری رتبه:**
- **رتبه کلمات کلیدی** در گوگل
- **ترافیک ارگانیک**
- **نرخ تبدیل** از موتورهای جستجو

---

### 1️⃣6️⃣ **تنظیمات سیستم (System & Settings)**

#### **جداول اصلی:**
```sql
settings (تنظیمات عمومی)
activity_logs (لاگ فعالیت‌ها)
system_alerts (هشدارهای سیستم)
backups (پشتیبان‌گیری)
sms_logs (لاگ پیامک‌ها)
email_logs (لاگ ایمیل‌ها)
```

#### **قابلیت‌های کلیدی:**

✅ **تنظیمات سیستم:**
```sql
settings:
  key: کلید تنظیم (site_name, currency)
  value: مقدار
  type: 'string', 'number', 'boolean', 'json'
```

**مثال:**
site_name: فروشگاه آنلاین من
currency: IRR
timezone: Asia/Tehran
tax_rate: 9
items_per_page: 20


✅ **لاگ فعالیت‌ها:**
```sql
activity_logs:
  log_name: نام لاگ (auth, order, product)
  description: توضیحات
  subject_type: نوع موضوع
  subject_id: شناسه موضوع
  causer_type: نوع فرد ایجادکننده
  causer_id: شناسه فرد
  properties: خصوصیات (JSONB)
  ip_address: آدرس IP
  user_agent: User Agent
```

**مثال:**
کاربر "علی" (ID: 10) 
محصول "گوشی" (ID: 100) 
را ویرایش کرد
قیمت قبلی: 1,000,000
قیمت جدید: 900,000


✅ **هشدارهای سیستم:**
```sql
system_alerts:
  alert_type: 'low_stock', 'high_traffic', 'payment_failure'
  severity: 'info', 'warning', 'critical'
  message: پیام هشدار
  is_resolved: آیا حل شده
```

**مثال:**
نوع: low_stock
شدت: warning
پیام: موجودی محصول "گوشی سامسونگ" کمتر از 5 عدد شد


✅ **پشتیبان‌گیری خودکار:**
```sql
backups:
  backup_type: 'database', 'files', 'full'
  file_path: مسیر فایل
  file_size: حجم فایل
  status: 'in_progress', 'completed', 'failed'
```

### 1️⃣7️⃣ **سبد و لیست علاقه‌مندی (Cart & Wishlist)**

#### **جداول اصلی:**
```sql
carts (سبدهای خرید)
├── cart_items (آیتم‌های سبد)
└── wishlists (لیست علاقه‌مندی)
```

#### **قابلیت‌های کلیدی:**

✅ **سبد خرید:**
```sql
carts:
  user_id: کاربر (NULL برای مهمان)
  session_id: شناسه نشست
  cart_type: 'current', 'future', 'saved'
  expires_at: تاریخ انقضا
```

**انواع سبد:**
- **Current**: سبد فعلی
- **Future**: خرید بعدی (مثل آمازون)
- **Saved**: ذخیره شده

✅ **آیتم‌های سبد:**
```sql
cart_items:
  cart_id: شناسه سبد
  product_id: محصول
  product_variant_id: تنوع محصول
  quantity: تعداد
  unit_price: قیمت واحد (اسنپ‌شات)
  total_price: قیمت کل
  selected_attributes: ویژگی‌های انتخابی (JSONB)
```

**چرا قیمت را snapshot می‌کنیم؟**
اگر قیمت محصول تغییر کند، **قیمت در سبد تغییر نکند**.

✅ **لیست علاقه‌مندی:**
```sql
wishlists:
  user_id: کاربر
  product_id: محصول
  added_at: تاریخ افزودن
```

**کاربردها:**
- ذخیره محصولات مورد علاقه
- مقایسه محصولات
- یادآوری خرید

✅ **مدیریت انقضا:**
```sql
expires_at: سبدهای مهمان بعد از 7 روز حذف می‌شوند
```

برای **بهینه‌سازی دیتابیس**.

#### **نکات ویژه:**

🎯 **افزایش فروش:**
- **یادآوری سبد رها شده**
- **تخفیف ویژه** برای تکمیل خرید
- **محصولات پیشنهادی** مرتبط

📊 **تحلیل رفتار:**
نرخ رهاشدگی سبد = (سبدهای رها شده / کل سبدها) × 100%


اگر بالای 70% باشد، **مشکل در فرآیند خرید** وجود دارد.

---

### 1️⃣8️⃣ **یکپارچه‌سازی‌ها (Integrations)**

#### **جداول اصلی:**
```sql
hamkaran_syncs (همکاران سیستم)
torob_price_syncs (ترب)
wordpress_imports (وردپرس)
```

#### **قابلیت‌های کلیدی:**

✅ **همکاران (نرم‌افزار حسابداری):**
```sql
hamkaran_syncs:
  sync_type: 'order', 'product', 'invoice'
  entity_id: شناسه موجودیت
  hamkaran_id: شناسه در همکاران
  sync_status: 'pending', 'synced', 'failed'
  last_synced_at: آخرین همگام‌سازی
```

**فرآیند:**
سفارش ثبت می‌شود 
→ ارسال به همکاران 
→ ثبت فاکتور 
→ بروزرسانی موجودی


✅ **ترب (مقایسه قیمت):**
```sql
torob_price_syncs:
  product_id: محصول
  torob_id: شناسه در ترب
  price: قیمت ارسالی
  stock_status: وضعیت موجودی
  last_updated: آخرین بروزرسانی
```

**چرا ترب مهم است؟**
- **افزایش ترافیک ارگانیک**
- **مقایسه قیمت** با رقبا
- **اعتبار بیشتر**

✅ **وردپرس (وبلاگ):**
```sql
wordpress_imports:
  post_id: شناسه پست وردپرس
  local_post_id: شناسه محلی
  mapping_rules: قوانین تبدیل (JSONB)
  import_status: 'pending', 'completed', 'failed'
```

**کاربرد:**
انتقال **محتوای وبلاگ** از وردپرس به لاراول.

#### **نکات ویژه:**

🔗 **API Integrations:**
- **RESTful API** برای ارتباط با سرویس‌های خارجی
- **Webhook** برای دریافت اطلاعات real-time
- **OAuth 2.0** برای احراز هویت

⚠️ **چالش‌ها:**
- **مدیریت خطاهای API**
- **Retry Logic** برای درخواست‌های ناموفق
- **Rate Limiting** از سرویس‌های خارجی

---

## 🎯 نقاط قوت پروژه

### 1️⃣ **معماری جامع و حرفه‌ای**

✅ **پوشش کامل کسب‌وکار:**
این پروژه تمام جنبه‌های یک **مارکت‌پلیس** را پوشش می‌دهد:
- مدیریت کاربران و فروشندگان
- محصولات و موجودی
- سفارشات و پرداخت
- اقساط و مالی
- پشتیبانی و تیکتینگ
- بازاریابی و سئو

✅ **مقیاس‌پذیری:**
- **Soft Delete** برای حفظ سوابق
- **Indexing** بهینه
- **Foreign Keys** برای یکپارچگی
- **JSONB** برای انعطاف‌پذیری

✅ **امنیت:**
- **RBAC** (Role-Based Access Control)
- **Activity Logging**
- **IP Tracking**
- **Two-Factor Authentication**

---

### 2️⃣ **قابلیت‌های پیشرفته**

✅ **مدل B2B + B2C:**
- فروش به **مشتریان عادی**
- فروش **عمده و قراردادی**
- **قیمت‌گذاری پلکانی**

✅ **سیستم اقساط:**
- **طرح‌های اقساط متنوع**
- **محاسبه خودکار**
- **مدیریت دیرکرد**

✅ **مارکت‌پلیس چند فروشنده:**
- **مدیریت فروشندگان**
- **کمیسیون و تسویه**
- **امتیازدهی به فروشندگان**

---

### 3️⃣ **استفاده از تکنولوژی‌های مدرن**

✅ **PostgreSQL:**
- **JSONB** برای داده‌های پویا
- **Full-Text Search** فارسی
- **Window Functions** برای تحلیل

✅ **Laravel Ecosystem:**
- **Eloquent ORM**
- **Queue System** برای جاب‌های سنگین
- **Event & Listeners**
- **Notifications**

✅ **Filament v4:**
- **پنل مدیریت آماده**
- **CRUD Generator**
- **Dashboard** قدرتمند

---

## ⚠️ چالش‌های فنی

### 1️⃣ **پیچیدگی Business Logic**

🔴 **سفارشات چند فروشنده‌ای:**
مشتری 3 محصول از 3 فروشنده خرید کرد
→ چگونه هزینه ارسال محاسبه شود؟
→ چگونه تسویه حساب انجام شود؟
→ اگر یک فروشنده کالا نداشت چه؟


**راه‌حل:**
- **تقسیم خودکار سفارش**
- **محاسبه مجزا هزینه ارسال**
- **تسویه حساب جداگانه**

🔴 **محاسبات پیچیده اقساط:**
- سود مرکب
- جریمه دیرکرد
- تسویه زودهنگام
- مالیات


**راه‌حل:**
- استفاده از **کلاس‌های محاسباتی**
- **تست یونیت** دقیق
- **Decimal** برای دقت بالا

---

### 2️⃣ **عملکرد و بهینه‌سازی**

🔴 **Query‌های سنگین:**
```sql
-- فیلترهای چندگانه محصول
SELECT * FROM products 
WHERE category_id IN (...)
  AND brand_id IN (...)
  AND price BETWEEN ... AND ...
  AND JSON_CONTAINS(attributes, ...)
  AND stock_quantity > 0
ORDER BY created_at DESC;
```

**راه‌حل:**
- **Elasticsearch** برای جستجو
- **Redis** برای کش
- **Database Sharding**

🔴 **حجم بالای تصاویر:**
هر محصول: 10 تصویر × 1MB = 10MB
1000 محصول = 10GB


**راه‌حل:**
- **CDN** (CloudFlare, ArvanCloud)
- **Image Optimization** (WebP, Lazy Load)
- **Object Storage** (S3, Minio)

---

### 3️⃣ **یکپارچگی و همگام‌سازی**

🔴 **همگام‌سازی موجودی:**
محصول در 3 انبار موجود است
محصول در 5 سفارش رزرو شده
موجودی واقعی چقدر است؟


**راه‌حل:**
- **Lock** هنگام فروش
- **Queue** برای بروزرسانی
- **Event Sourcing**

🔴 **یکپارچه‌سازی با سیستم‌های خارجی:**
- همکاران: هر 10 دقیقه همگام‌سازی
- ترب: هر 1 ساعت بروزرسانی قیمت
- پست: دریافت وضعیت مرسوله


**راه‌حل:**
- **Laravel Scheduler**
- **Queue Workers**
- **API Rate Limiting**

---

### 4️⃣ **امنیت و کنترل دسترسی**

🔴 **نقش‌های پیچیده:**
Super Admin: دسترسی کامل
Vendor Admin: فقط محصولات خودش
Support: فقط تیکت‌ها
Customer: فقط سفارشات خودش


**راه‌حل:**
- **Policy Classes** در Laravel
- **Middleware** برای کنترل
- **Audit Log** برای پیگیری

🔴 **جلوگیری از تقلب:**
- خرید با چند کارت جعلی
- نظرات جعلی
- سوء استفاده از کوپن


**راه‌حل:**
- **Fraud Detection** با AI
- **Captcha** و **Rate Limiting**
- **Behavioral Analysis**

---

## 💡 پیشنهادات بهبود

### 1️⃣ **بهینه‌سازی دیتابیس**

✅ **Partitioning:**
```sql
-- تقسیم جدول orders به پارتیشن‌های ماهانه
CREATE TABLE orders_2025_01 PARTITION OF orders
FOR VALUES FROM ('2025-01-01') TO ('2025-02-01');
```

✅ **Materialized Views:**
```sql
-- نمای Materialized برای گزارش فروش
CREATE MATERIALIZED VIEW vendor_sales_summary AS
SELECT 
    vendor_id,
    COUNT(*) as total_orders,
    SUM(total_amount) as total_sales,
    AVG(total_amount) as avg_order_value
FROM orders
WHERE order_status = 'delivered'
GROUP BY vendor_id;

-- رفرش هر ساعت
REFRESH MATERIALIZED VIEW vendor_sales_summary;
```

✅ **Index Optimization:**
```sql
-- Composite Index برای فیلترهای پرکاربرد
CREATE INDEX idx_products_category_status_price 
ON products (category_id, status, price)
WHERE deleted_at IS NULL;

-- Partial Index برای محصولات فعال
CREATE INDEX idx_active_products 
ON products (vendor_id, created_at) 
WHERE status = 'published' AND deleted_at IS NULL;
```

---

### 2️⃣ **معماری Microservices**

در صورت رشد پروژه، تبدیل به **Microservices:**

┌─────────────────────────────────────────┐
│         API Gateway (Laravel)           │
└─────────────────────────────────────────┘
         │         │         │
    ┌────▼────┐ ┌─▼──────┐ ┌─▼──────┐
    │ Product │ │ Order  │ │ Payment│
    │ Service │ │Service │ │Service │
    └─────────┘ └────────┘ └────────┘


**مزایا:**
- **مقیاس‌پذیری مستقل**
- **توسعه موازی**
- **ایزوله کردن خطاها**

---

### 3️⃣ **کش لایه‌بندی شده**

Browser Cache (1 hour)
    ↓
CDN (CloudFlare) (24 hours)
    ↓
Redis (Application Cache) (5 minutes)
    ↓
PostgreSQL (Database)


**مثال:**
```php
// Cache محصولات پرفروش
$products = Cache::remember('bestsellers', 3600, function () {
    return Product::where('sales_count', '>', 100)
        ->orderBy('sales_count', 'desc')
        ->take(10)
        ->get();
});
```

---

### 4️⃣ **پیاده‌سازی Search Engine**

✅ **Elasticsearch:**
```json
{
  "query": {
    "bool": {
      "must": [
        {"match": {"name": "گوشی"}},
        {"range": {"price": {"gte": 1000000, "lte": 5000000}}}
      ],
      "filter": [
        {"term": {"brand_id": 5}},
        {"term": {"status": "published"}}
      ]
    }
  }
}
```

✅ **Meilisearch (سبک‌تر):**
```bash
curl -X POST 'http://127.0.0.1:7700/indexes/products/search' \
  -H 'Content-Type: application/json' \
  --data-binary '{
    "q": "گوشی سامسونگ",
    "filter": "price > 1000000 AND brand_id = 5"
  }'
```

---

### 5️⃣ **هوش مصنوعی و یادگیری ماشین**

✅ **توصیه محصول:**
```python
# Collaborative Filtering
def recommend_products(user_id):
    similar_users = find_similar_users(user_id)
    purchased_products = get_purchased_products(similar_users)
    return top_products(purchased_products)
```

✅ **تشخیص تقلب:**
```python
# Fraud Detection
def detect_fraud(order):
    features = [
        order.total_amount,
        order.ip_address,
        order.user_agent,
        user.signup_date,
        user.total_orders
    ]
    prediction = fraud_model.predict(features)
    return prediction > 0.8
```

✅ **خلاصه‌سازی نظرات:**
```python
# AI Comment Summary (GPT)
def summarize_reviews(product_id):
    reviews = get_reviews(product_id)
    prompt = f"خلاصه نظرات زیر: {reviews}"
    summary = openai.ChatCompletion.create(
        model="gpt-4",
        messages=[{"role": "user", "content": prompt}]
    )
    return summary
```

---

### 6️⃣ **Real-Time Features**

✅ **WebSocket برای اعلان‌ها:**
```javascript
// Laravel Echo + Pusher
Echo.private(`user.${userId}`)
    .listen('OrderStatusChanged', (e) => {
        showNotification(`وضعیت سفارش شما: ${e.status}`);
    });
```

✅ **Live Chat:**
```javascript
// Livewire + WebSocket
<livewire:chat-box :ticket-id="$ticketId" />
```

✅ **Real-Time Stock:**
```javascript
// بروزرسانی موجودی لحظه‌ای
Echo.channel('product.' + productId)
    .listen('StockUpdated', (e) => {
        updateStockDisplay(e.stock_quantity);
    });
```

---

### 
به‌صورت خلاصه، تحلیل محتوای فایل SQL نشان می‌دهد که این پایگاه داده برای یک **سامانه فروشگاه الکترونیکی چندفروشنده** طراحی شده است؛ ساختاری که همه بخش‌های چرخه کسب‌وکار از ثبت‌نام کاربر تا تسویه مالی را پوشش می‌دهد.

در لایه کاربر، جداولی مانند `users`، `user_addresses` و `user_groups`، اطلاعات هویتی، نقش‌ها و گروه‌بندی خریداران را نگه می‌دارند. نقش‌ها و مجوزها از طریق `roles` و `permissions` و جداول واسطشان کنترل دسترسی را ممکن کرده‌اند. در بخش فروشندگان، جدول `vendors` و زیرجدول `vendor_working_places` مشخصات فروشگاه، مدارک قانونی، ساعات کاری و محل فعالیت را ذخیره می‌کنند و ستون‌هایی مانند `commission_rate` و `total_sales` برای محاسبه کارمزد و عملکرد به کار می‌روند.

بخش محصول، با جداولی چون `products`، `product_categories`، `product_attributes` و `product_variants`، مدلی غنی و انعطاف‌پذیر برای کالاها فراهم کرده که داده‌های توصیفی، قیمتی، سئویی و موجودی را نگه می‌دارد. استفاده گسترده از نوع `JSONB` برای فیلدهایی مانند `attribute_values` یا `seo_schema` نشان می‌دهد طراحی برای بانک‌های داده مدرن مانند PostgreSQL انجام شده است. به کمک Pivot‑tableهایی مثل `category_product` و `product_label_product` رابطه‌های چندبه‌چند بین دسته‌ها، برچسب‌ها و کالاها مدیریت می‌شود.

در بخش سفارش، جداول `orders`، `order_items` و `order_status_histories` روند کامل خرید از مرحله ایجاد تا تحویل را ثبت می‌کنند. همه جزئیات مالی (مالیات، تخفیف، هزینه ارسال) و اطلاعات رهگیری در این ساختار دیده می‌شود. سیستم بازگشت کالا نیز با `order_returns` و `order_return_items` پشتیبانی شده است. افزون بر این، یک زیرسامانه اقساط با جداول `installment_plans` و `installment_payments` برای خریدهای اعتباری در نظر گرفته شده است.

ساختار پایگاه داده نشان می‌دهد سیستم به گونه‌ای طراحی شده که:
* **مقیاس‌پذیر و ماژولار** باشد؛ هر ناحیه (کاربر، فروشنده، محصول، سفارش) قلمرو مستقل خود را دارد.
* **یکپارچگی داده‌ها** با کلیدهای خارجی و قیود `ON DELETE` به‌دقت حفظ شده است.
* **قابلیت تحلیل و گزارش‌گیری** با ستون‌های آماری مانند `sales_count`، `rating_average` و `created_at` در سراسر جداول تأمین می‌شود.
* پشتیبانی از **فرآیندهای پیچیده مالی و تجاری** مانند کمیسیون فروشندگان، مرجوعی، پرداخت قسطی و تخفیف پلکانی در طراحی لحاظ شده است.

این طراحی از نظر تحلیلی حاکی از یک پروژه در سطح Enterprise است که اهداف زیر را دنبال می‌کند:
- ایجاد یک بستر چندفروشنده با مدیریت کامل چرخه فروش؛  
- فراهم کردن زیرساخت مناسب برای سئو، محتوا و بازاریابی؛  
- قابلیت اتصال به سامانه‌های مالی و لجستیکی بیرونی؛  
- پشتیبانی از تحلیل‌های پیشرفته‌ی عملکرد فروشندگان و مشتریان.

بنابراین پایگاه داده موجود، ستون فقرات یک پلتفرم تجارت الکترونیکی پیشرفته است که با رعایت اصول نرمال‌سازی، ایمنی و مقیاس‌پذیری طراحی شده و آماده است تا در معماری مبتنی بر Laravel و PostgreSQL به کار گرفته شود.
