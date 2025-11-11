# Database Schema Documentation

This document provides a comprehensive overview of the database schema for the AvaNeed project, organized by subject areas.

## Table of Contents
- [User Management Tables](#user-management-tables)
- [Vendor Management Tables](#vendor-management-tables)
- [Product Management Tables](#product-management-tables)
- [Order Management Tables](#order-management-tables)
- [Installment System Tables](#installment-system-tables)
- [Payment & Transaction Tables](#payment--transaction-tables)
- [Content Management Tables](#content-management-tables)
- [Review & Comment Tables](#review--comment-tables)
- [Customer Club & Loyalty Tables](#customer-club--loyalty-tables)
- [Ticket & Support Tables](#ticket--support-tables)
- [Theme & CMS Tables](#theme--cms-tables)
- [SEO & Marketing Tables](#seo--marketing-tables)
- [System & Settings Tables](#system--settings-tables)
- [Cart & Wishlist Tables](#cart--wishlist-tables)
- [Integration Tables](#integration-tables)
- [Ava Business (B2B) Tables](#ava-business-b2b-tables)
- [Support Dashboard Tables](#support-dashboard-tables)

---

## User Management Tables

### users
**Description**: Stores user account information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| username | VARCHAR(100) | NULL | | نام کاربری |
| email | VARCHAR(255) | NOT NULL | | ایمیل کاربر |
| phone | VARCHAR(20) | NOT NULL | | شماره تلفن |
| password | VARCHAR(255) | NOT NULL | | رمز عبور هش شده |
| national_code | VARCHAR(10) | NULL | | کد ملی برای تایید شاهکار |
| user_type | VARCHAR(50) | NOT NULL | 'customer' | نوع کاربر: customer, vendor, legal_customer, admin, support |
| status | VARCHAR(50) | NOT NULL | 'active' | وضعیت: active, banned, pending, suspended |
| email_verified_at | TIMESTAMP | NULL | | تاریخ تایید ایمیل |
| phone_verified_at | TIMESTAMP | NULL | | تاریخ تایید شماره تلفن |
| is_legal_user | BOOLEAN | NULL | FALSE | آیا کاربر حقوقی است |
| legal_verification_status | VARCHAR(50) | NULL | 'pending' | وضعیت تایید حقوقی: pending, approved, rejected |
| shahkar_verified | BOOLEAN | NULL | FALSE | آیا از طریق شاهکار تایید شده |
| shahkar_verification_date | TIMESTAMP | NULL | | تاریخ تایید شاهکار |
| purchase_limit | DECIMAL(15, 2) | NULL | | محدودیت خرید کاربر |
| avatar | VARCHAR(500) | NULL | | مسیر تصویر پروفایل |
| remember_token | VARCHAR(100) | NULL | | توکن یادآوری |
| last_login_at | TIMESTAMP | NULL | | آخرین زمان ورود |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| deleted_at | TIMESTAMP | NULL | | تاریخ حذف نرم |

### user_profiles
**Description**: Stores user profile information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| first_name | VARCHAR(100) | NULL | | نام |
| last_name | VARCHAR(100) | NULL | | نام خانوادگی |
| company_name | VARCHAR(255) | NULL | | نام شرکت برای کاربران حقوقی |
| company_registration_number | VARCHAR(50) | NULL | | شماره ثبت شرکت |
| economic_code | VARCHAR(50) | NULL | | کد اقتصادی |
| date_of_birth | DATE | NULL | | تاریخ تولد |
| gender | VARCHAR(20) | NULL | | جنسیت: male, female, other |
| bio | TEXT | NULL | | بیوگرافی کاربر |
| preferences | JSONB | NULL | | تنظیمات: اعلان پیامکی، ایمیل و غیره |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### provinces
**Description**: Stores province information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(100) | NOT NULL | | نام استان |
| slug | VARCHAR(100) | NOT NULL | | اسلاگ استان |
| code | VARCHAR(10) | NULL | | کد استان |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال بودن |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### cities
**Description**: Stores city information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| province_id | BIGINT | NOT NULL | | شناسه استان |
| name | VARCHAR(100) | NOT NULL | | نام شهر |
| slug | VARCHAR(100) | NOT NULL | | اسلاگ شهر |
| code | VARCHAR(10) | NULL | | کد شهر |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال بودن |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### user_addresses
**Description**: Stores user address information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| title | VARCHAR(100) | NULL | | عنوان آدرس: خانه، محل کار و غیره |
| province_id | BIGINT | NOT NULL | | شناسه استان |
| city_id | BIGINT | NOT NULL | | شناسه شهر |
| postal_code | VARCHAR(10) | NULL | | کد پستی |
| address | TEXT | NOT NULL | | آدرس کامل |
| latitude | DECIMAL(10, 8) | NULL | | عرض جغرافیایی |
| longitude | DECIMAL(11, 8) | NULL | | طول جغرافیایی |
| is_default | BOOLEAN | NULL | FALSE | آیا آدرس پیش فرض است |
| recipient_name | VARCHAR(255) | NULL | | نام گیرنده |
| recipient_phone | VARCHAR(20) | NULL | | شماره تلفن گیرنده |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### legal_requests
**Description**: Stores legal user registration requests

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| company_name | VARCHAR(255) | NOT NULL | | نام شرکت |
| company_number | VARCHAR(100) | NOT NULL | | شماره شرکت |
| company_address | TEXT | NOT NULL | | آدرس شرکت |
| company_phone | VARCHAR(20) | NOT NULL | | تلفن شرکت |
| postal_code | VARCHAR(10) | NULL | | کد پستی |
| status | VARCHAR(50) | NULL | 'pending' | وضعیت درخواست: pending, approved, rejected |
| documents | JSONB | NULL | | اسناد بارگذاری شده |
| admin_notes | TEXT | NULL | | یادداشت‌های مدیر |
| approved_at | TIMESTAMP | NULL | | تاریخ تایید |
| approved_by | BIGINT | NULL | | تایید شده توسط |
| rejected_at | TIMESTAMP | NULL | | تاریخ رد |
| rejected_reason | TEXT | NULL | | دلیل رد |
| rejected_by | BIGINT | NULL | | رد شده توسط |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### user_groups
**Description**: Stores user groups for segmentation and permissions

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام گروه کاربری |
| description | TEXT | NULL | | توضیحات گروه |
| type | VARCHAR(50) | NULL | | نوع: installment_eligible, wholesale, vip |
| installment_enabled | BOOLEAN | NULL | FALSE | آیا اقساط فعال است |
| credit_limit | DECIMAL(15, 2) | NULL | | سقف اعتبار |
| discount_percentage | DECIMAL(5, 2) | NULL | | درصد تخفیف |
| settings | JSONB | NULL | | تنظیمات اضافی |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### user_group_user
**Description**: Junction table for users and user groups

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | |
| user_group_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### roles
**Description**: Stores application roles

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(100) | NOT NULL | | نام نقش |
| slug | VARCHAR(100) | NOT NULL | | اسلاگ نقش |
| description | TEXT | NULL | | توضیحات نقش |
| guard_name | VARCHAR(50) | NULL | 'web' | نام گارد: web, api |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### permissions
**Description**: Stores application permissions

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(100) | NOT NULL | | نام دسترسی |
| slug | VARCHAR(100) | NOT NULL | | اسلاگ دسترسی |
| description | TEXT | NULL | | توضیحات دسترسی |
| group | VARCHAR(100) | NULL | | گروه دسترسی |
| guard_name | VARCHAR(50) | NULL | 'web' | نام گارد |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### role_user
**Description**: Junction table for users and roles

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| role_id | BIGINT | NOT NULL | | |
| user_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### permission_role
**Description**: Junction table for permissions and roles

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| permission_id | BIGINT | NOT NULL | | |
| role_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Vendor Management Tables

### vendors
**Description**: Stores vendor information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر فروشنده |
| shop_name | VARCHAR(255) | NOT NULL | | نام فروشگاه |
| shop_slug | VARCHAR(255) | NOT NULL | | اسلاگ فروشگاه |
| shop_description | TEXT | NULL | | توضیحات فروشگاه |
| shop_logo | VARCHAR(500) | NULL | | لوگوی فروشگاه |
| shop_banner | VARCHAR(500) | NULL | | بنر فروشگاه |
| legal_name | VARCHAR(255) | NULL | | نام قانونی |
| registration_number | VARCHAR(50) | NULL | | شماره ثبت |
| economic_code | VARCHAR(50) | NULL | | کد اقتصادی |
| national_id | VARCHAR(10) | NULL | | شناسه ملی |
| shahkar_verified | BOOLEAN | NULL | FALSE | تایید شاهکار |
| shahkar_verification_date | TIMESTAMP | NULL | | تاریخ تایید شاهکار |
| status | VARCHAR(50) | NULL | 'pending' | وضعیت: pending, approved, rejected, suspended, blocked |
| commission_rate | DECIMAL(5, 2) | NULL | 0.00 | نرخ کارمزد |
| rating | DECIMAL(3, 2) | NULL | 0.00 | امتیاز فروشنده |
| total_sales | DECIMAL(15, 2) | NULL | 0.00 | کل فروش |
| total_orders | INTEGER | NULL | 0 | تعداد کل سفارشات |
| working_hours | JSONB | NULL | | ساعات کاری: {monday: {open: 09:00, close: 18:00}} |
| is_featured | BOOLEAN | NULL | FALSE | آیا ویژه است |
| approval_date | TIMESTAMP | NULL | | تاریخ تایید |
| approved_by | BIGINT | NULL | | تایید شده توسط |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| deleted_at | TIMESTAMP | NULL | | تاریخ حذف نرم |

### vendor_working_places
**Description**: Stores vendor working places

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| vendor_id | BIGINT | NOT NULL | | شناسه فروشنده |
| name | VARCHAR(255) | NULL | | نام محل کار |
| province_id | BIGINT | NOT NULL | | شناسه استان |
| city_id | BIGINT | NOT NULL | | شناسه شهر |
| address | TEXT | NOT NULL | | آدرس |
| postal_code | VARCHAR(10) | NULL | | کد پستی |
| phone | VARCHAR(20) | NULL | | تلفن |
| is_main | BOOLEAN | NULL | FALSE | آیا محل اصلی است |
| latitude | DECIMAL(10, 8) | NULL | | عرض جغرافیایی |
| longitude | DECIMAL(11, 8) | NULL | | طول جغرافیایی |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### vendor_finances
**Description**: Stores vendor financial transactions

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| vendor_id | BIGINT | NOT NULL | | شناسه فروشنده |
| transaction_type | VARCHAR(50) | NOT NULL | | نوع تراکنش: sale, commission, settlement, debt, credit |
| amount | DECIMAL(15, 2) | NOT NULL | | مبلغ |
| balance | DECIMAL(15, 2) | NOT NULL | | موجودی جاری |
| reference_id | BIGINT | NULL | | شناسه مرجع (سفارش یا غیره) |
| reference_type | VARCHAR(100) | NULL | | نوع مرجع (polymorphic) |
| description | TEXT | NULL | | توضیحات |
| status | VARCHAR(50) | NULL | 'pending' | وضعیت: pending, completed, cancelled |
| settlement_date | TIMESTAMP | NULL | | تاریخ تسویه |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### vendor_ratings
**Description**: Stores vendor ratings from customers

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| vendor_id | BIGINT | NOT NULL | | شناسه فروشنده |
| order_id | BIGINT | NOT NULL | | شناسه سفارش |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| shipping_rating | INTEGER | NULL | | امتیاز ارسال (1-5) |
| sales_rating | INTEGER | NULL | | امتیاز فروش (1-5) |
| overall_rating | DECIMAL(3, 2) | NULL | | امتیاز کلی |
| comment | TEXT | NULL | | نظر کاربر |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Product Management Tables

### brands
**Description**: Stores product brand information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام برند |
| slug | VARCHAR(255) | NOT NULL | | اسلاگ برند |
| logo | VARCHAR(500) | NULL | | لوگوی برند |
| description | TEXT | NULL | | توضیحات برند |
| website_url | VARCHAR(500) | NULL | | آدرس وبسایت |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| meta_title | VARCHAR(255) | NULL | | عنوان متا |
| meta_description | TEXT | NULL | | توضیحات متا |
| meta_keywords | TEXT | NULL | | کلمات کلیدی متا |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_categories
**Description**: Stores product categories in a hierarchical structure

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| parent_id | BIGINT | NULL | | شناسه دسته والد |
| name | VARCHAR(255) | NOT NULL | | نام دسته |
| slug | VARCHAR(255) | NOT NULL | | اسلاگ دسته |
| description | TEXT | NULL | | توضیحات |
| image | VARCHAR(500) | NULL | | تصویر دسته |
| icon | VARCHAR(255) | NULL | | آیکون دسته |
| order | INTEGER | NULL | 0 | ترتیب نمایش |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| meta_title | VARCHAR(255) | NULL | | عنوان متا |
| meta_description | TEXT | NULL | | توضیحات متا |
| meta_keywords | TEXT | NULL | | کلمات کلیدی متا |
| seo_schema | JSONB | NULL | | اسکیمای سئو |
| canonical_url | VARCHAR(500) | NULL | | آدرس کانونیکال |
| noindex | BOOLEAN | NULL | FALSE | عدم ایندکس شدن |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_attributes
**Description**: Stores product attribute types

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام ویژگی |
| slug | VARCHAR(255) | NOT NULL | | اسلاگ ویژگی |
| type | VARCHAR(50) | NULL | | نوع: color, size, material |
| is_filterable | BOOLEAN | NULL | TRUE | قابل فیلتر کردن |
| is_variation | BOOLEAN | NULL | FALSE | ایجاد تنوع |
| order | INTEGER | NULL | 0 | ترتیب نمایش |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_labels
**Description**: Stores product labels for categorization

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(100) | NOT NULL | | نام برچسب |
| slug | VARCHAR(100) | NOT NULL | | اسلاگ برچسب |
| color | VARCHAR(20) | NULL | | رنگ متن |
| background_color | VARCHAR(20) | NULL | | رنگ پس‌زمینه |
| icon | VARCHAR(255) | NULL | | آیکون |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### products
**Description**: Stores product information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| vendor_id | BIGINT | NOT NULL | | شناسه فروشنده |
| brand_id | BIGINT | NULL | | شناسه برند |
| name | VARCHAR(500) | NOT NULL | | نام محصول |
| slug | VARCHAR(500) | NOT NULL | | اسلاگ محصول |
| sku | VARCHAR(100) | NULL | | کد محصول |
| product_type | VARCHAR(50) | NULL | 'simple' | نوع محصول: simple, variable |
| short_description | TEXT | NULL | | توضیحات کوتاه |
| description | TEXT | NULL | | توضیحات کامل |
| status | VARCHAR(50) | NULL | 'draft' | وضعیت: draft, published, out_of_stock, discontinued |
| featured_image | VARCHAR(500) | NULL | | تصویر شاخص |
| price | DECIMAL(15, 2) | NULL | 0.00 | قیمت |
| installment_price | DECIMAL(15, 2) | NULL | | قیمت اقساطی |
| compare_price | DECIMAL(15, 2) | NULL | | قیمت قبل از تخفیف |
| cost_price | DECIMAL(15, 2) | NULL | | قیمت تمام شده |
| is_featured | BOOLEAN | NULL | FALSE | محصول ویژه |
| is_new | BOOLEAN | NULL | FALSE | محصول جدید |
| preparation_time | INTEGER | NULL | 0 | زمان آماده‌سازی (روز) |
| min_order_quantity | INTEGER | NULL | 1 | حداقل تعداد سفارش |
| max_order_quantity | INTEGER | NULL | | حداکثر تعداد سفارش |
| weight | DECIMAL(10, 2) | NULL | | وزن (کیلوگرم) |
| length | DECIMAL(10, 2) | NULL | | طول (سانتی‌متر) |
| width | DECIMAL(10, 2) | NULL | | عرض (سانتی‌متر) |
| height | DECIMAL(10, 2) | NULL | | ارتفاع (سانتی‌متر) |
| ai_comment_summary | TEXT | NULL | | خلاصه نظرات با هوش مصنوعی |
| views_count | INTEGER | NULL | 0 | تعداد بازدید |
| sales_count | INTEGER | NULL | 0 | تعداد فروش |
| rating_average | DECIMAL(3, 2) | NULL | 0.00 | میانگین امتیاز |
| rating_count | INTEGER | NULL | 0 | تعداد امتیازها |
| meta_title | VARCHAR(255) | NULL | | عنوان متا |
| meta_description | TEXT | NULL | | توضیحات متا |
| meta_keywords | TEXT | NULL | | کلمات کلیدی متا |
| seo_schema | JSONB | NULL | | اسکیمای سئو |
| canonical_url | VARCHAR(500) | NULL | | آدرس کانونیکال |
| noindex | BOOLEAN | NULL | FALSE | عدم ایندکس شدن |
| stock_quantity | INTEGER | NULL | 0 | مقدار موجودی انبار |
| approved_at | TIMESTAMP | NULL | | تاریخ تایید |
| approved_by | BIGINT | NULL | | تایید شده توسط |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| deleted_at | TIMESTAMP | NULL | | تاریخ حذف نرم |

### category_product
**Description**: Junction table for products and categories

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | |
| product_category_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_label_product
**Description**: Junction table for products and labels

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | |
| product_label_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_variants
**Description**: Stores product variant information for configurable products

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| sku | VARCHAR(100) | NOT NULL | | کد تنوع |
| name | VARCHAR(255) | NULL | | نام تنوع |
| price | DECIMAL(15, 2) | NOT NULL | | قیمت |
| compare_price | DECIMAL(15, 2) | NULL | | قیمت قبل از تخفیف |
| stock_quantity | INTEGER | NULL | 0 | موجودی انبار |
| low_stock_threshold | INTEGER | NULL | 5 | آستانه موجودی کم |
| image | VARCHAR(500) | NULL | | تصویر تنوع |
| attribute_values | JSONB | NULL | | مقادیر ویژگی‌ها: {color: red, size: L} |
| is_default | BOOLEAN | NULL | FALSE | آیا پیش‌فرض است |
| status | VARCHAR(50) | NULL | 'active' | وضعیت: active, inactive, out_of_stock |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_images
**Description**: Stores product images

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| image_path | VARCHAR(500) | NOT NULL | | مسیر تصویر |
| alt_text | VARCHAR(255) | NULL | | متن جایگزین |
| title | VARCHAR(255) | NULL | | عنوان تصویر |
| order | INTEGER | NULL | 0 | ترتیب نمایش |
| is_featured | BOOLEAN | NULL | FALSE | تصویر شاخص |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_attribute_values
**Description**: Stores product attribute values

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_attribute_id | BIGINT | NOT NULL | | شناسه ویژگی محصول |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| value | VARCHAR(255) | NOT NULL | | مقدار ویژگی |
| sku_suffix | VARCHAR(50) | NULL | | پسوند SKU برای تنوع |
| price_adjustment | DECIMAL(15, 2) | NULL | 0.00 | تعدیل قیمت |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_discounts
**Description**: Stores product discount information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| discount_type | VARCHAR(50) | NOT NULL | | نوع تخفیف: percentage, fixed |
| discount_value | DECIMAL(15, 2) | NOT NULL | | مقدار تخفیف |
| start_date | TIMESTAMP | NULL | | تاریخ شروع |
| end_date | TIMESTAMP | NULL | | تاریخ پایان |
| min_quantity | INTEGER | NULL | 1 | حداقل تعداد |
| user_group_id | BIGINT | NULL | | گروه کاربری خاص |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### price_histories
**Description**: Stores product price history

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| product_variant_id | BIGINT | NULL | | شناسه تنوع محصول |
| old_price | DECIMAL(15, 2) | NOT NULL | | قیمت قبلی |
| new_price | DECIMAL(15, 2) | NOT NULL | | قیمت جدید |
| change_percentage | DECIMAL(5, 2) | NULL | | درصد تغییر |
| changed_by | BIGINT | NULL | | تغییر داده شده توسط |
| change_reason | VARCHAR(255) | NULL | | دلیل تغییر |
| flagged_as_suspicious | BOOLEAN | NULL | FALSE | علامت‌گذاری به عنوان مشکوک |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### stock_histories
**Description**: Stores product stock history

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| product_variant_id | BIGINT | NULL | | شناسه تنوع محصول |
| old_stock | INTEGER | NOT NULL | | موجودی قبلی |
| new_stock | INTEGER | NOT NULL | | موجودی جدید |
| stock_change | INTEGER | NOT NULL | | تغییر موجودی (+/-) |
| change_type | VARCHAR(50) | NOT NULL | | نوع تغییر: manual, sale, return, import, adjustment |
| reference_id | BIGINT | NULL | | شناسه مرجع |
| reference_type | VARCHAR(100) | NULL | | نوع مرجع |
| changed_by | BIGINT | NULL | | تغییر داده شده توسط |
| notes | TEXT | NULL | | یادداشت‌ها |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### price_alert_subscriptions
**Description**: Stores user price alert subscriptions

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| target_price | DECIMAL(15, 2) | NULL | | قیمت هدف |
| alert_type | VARCHAR(50) | NOT NULL | | نوع هشدار: price_drop, stock_available, special_discount |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| notified_at | TIMESTAMP | NULL | | تاریخ اطلاع‌رسانی |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Order Management Tables

### orders
**Description**: Stores order information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| order_number | VARCHAR(50) | NOT NULL | | شماره سفارش |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| vendor_id | BIGINT | NULL | | شناسه فروشنده (برای تقسیم سفارش چند فروشنده‌ای) |
| payment_method | VARCHAR(50) | NULL | | روش پرداخت: online, cash, installment |
| payment_status | VARCHAR(50) | NULL | 'pending' | وضعیت پرداخت: pending, paid, failed, refunded, partial |
| order_status | VARCHAR(50) | NULL | 'pending' | وضعیت سفارش: pending, processing, shipped, delivered, cancelled, returned |
| subtotal | DECIMAL(15, 2) | NOT NULL | 0.00 | جمع فرعی |
| discount_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ تخفیف |
| tax_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ مالیات |
| shipping_cost | DECIMAL(15, 2) | NULL | 0.00 | هزینه ارسال |
| total_amount | DECIMAL(15, 2) | NOT NULL | 0.00 | مبلغ کل |
| currency | VARCHAR(10) | NULL | 'IRR' | واحد پول |
| notes | TEXT | NULL | | یادداشت‌ها |
| customer_notes | TEXT | NULL | | یادداشت مشتری |
| admin_notes | TEXT | NULL | | یادداشت مدیر |
| shipping_address_id | BIGINT | NULL | | شناسه آدرس ارسال |
| billing_address_id | BIGINT | NULL | | شناسه آدرس صورتحساب |
| shipped_at | TIMESTAMP | NULL | | تاریخ ارسال |
| delivered_at | TIMESTAMP | NULL | | تاریخ تحویل |
| cancelled_at | TIMESTAMP | NULL | | تاریخ لغو |
| cancellation_reason | TEXT | NULL | | دلیل لغو |
| tracking_number | VARCHAR(100) | NULL | | شماره پیگیری |
| postal_barcode | VARCHAR(100) | NULL | | بارکد پستی |
| ip_address | VARCHAR(45) | NULL | | آدرس IP |
| user_agent | TEXT | NULL | | User Agent مرورگر |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### order_items
**Description**: Stores individual items within an order

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| order_id | BIGINT | NOT NULL | | شناسه سفارش |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| product_variant_id | BIGINT | NULL | | شناسه تنوع محصول |
| vendor_id | BIGINT | NOT NULL | | شناسه فروشنده |
| product_name | VARCHAR(500) | NOT NULL | | نام محصول (اسنپ‌شات) |
| product_sku | VARCHAR(100) | NULL | | کد محصول |
| quantity | INTEGER | NOT NULL | 1 | تعداد |
| unit_price | DECIMAL(15, 2) | NOT NULL | | قیمت واحد |
| discount_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ تخفیف |
| tax_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ مالیات |
| total_price | DECIMAL(15, 2) | NOT NULL | | قیمت کل |
| attributes | JSONB | NULL | | ویژگی‌های تنوع (اسنپ‌شات) |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### order_status_histories
**Description**: Stores order status change history

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| order_id | BIGINT | NOT NULL | | شناسه سفارش |
| old_status | VARCHAR(50) | NULL | | وضعیت قبلی |
| new_status | VARCHAR(50) | NOT NULL | | وضعیت جدید |
| changed_by | BIGINT | NULL | | تغییر داده شده توسط |
| notes | TEXT | NULL | | یادداشت‌ها |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### order_returns
**Description**: Stores order return information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| order_id | BIGINT | NOT NULL | | شناسه سفارش |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| return_number | VARCHAR(50) | NOT NULL | | شماره مرجوعی |
| reason | VARCHAR(100) | NULL | | دلیل: defective, wrong_item, not_satisfied |
| description | TEXT | NULL | | توضیحات |
| status | VARCHAR(50) | NULL | 'requested' | وضعیت: requested, approved, rejected, completed |
| refund_amount | DECIMAL(15, 2) | NULL | | مبلغ بازگشتی |
| refund_method | VARCHAR(50) | NULL | | روش بازگشت: original_payment, credit, exchange |
| images | JSONB | NULL | | تصاویر اثبات |
| approved_by | BIGINT | NULL | | تایید شده توسط |
| approved_at | TIMESTAMP | NULL | | تاریخ تایید |
| completed_at | TIMESTAMP | NULL | | تاریخ تکمیل |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### factors
**Description**: Stores invoice/factor information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| order_id | BIGINT | NOT NULL | | شناسه سفارش |
| factor_number | VARCHAR(100) | NOT NULL | | شماره فاکتور |
| factor_type | VARCHAR(50) | NULL | 'regular' | نوع فاکتور: regular, legal |
| total_amount | DECIMAL(15, 2) | NOT NULL | | مبلغ کل |
| paid_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ پرداخت شده |
| remaining_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ باقیمانده |
| status | VARCHAR(50) | NULL | 'pending' | وضعیت: pending, paid, cancelled, refunded |
| issue_date | TIMESTAMP | NULL | | تاریخ صدور |
| due_date | TIMESTAMP | NULL | | تاریخ سررسید |
| hamkaran_sync_status | VARCHAR(50) | NULL | 'pending' | وضعیت همگام‌سازی با همکاران |
| hamkaran_reference_id | VARCHAR(100) | NULL | | شناسه مرجع در همکاران |
| hamkaran_factor_id | VARCHAR(100) | NULL | | شناسه فاکتور در همکاران |
| documents | JSONB | NULL | | اسناد |
| notes | TEXT | NULL | | یادداشت‌ها |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### order_return_items
**Description**: Stores individual items within an order return

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| order_return_id | BIGINT | NOT NULL | | شناسه مرجوعی |
| order_item_id | BIGINT | NOT NULL | | شناسه آیتم سفارش |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| quantity | INTEGER | NOT NULL | | تعداد |
| reason | VARCHAR(255) | NULL | | دلیل |
| condition | VARCHAR(50) | NULL | | وضعیت: unopened, opened, damaged |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Installment System Tables

### installment_plans
**Description**: Stores installment plan information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام طرح اقساطی |
| description | TEXT | NULL | | توضیحات |
| duration_months | INTEGER | NOT NULL | | مدت زمان (ماه) |
| down_payment_percentage | DECIMAL(5, 2) | NOT NULL | | درصد پیش‌پرداخت |
| interest_rate | DECIMAL(5, 2) | NOT NULL | | نرخ سود |
| interest_calculation_type | VARCHAR(50) | NULL | 'monthly' | نوع محاسبه سود: monthly, total |
| late_fee_percentage | DECIMAL(5, 2) | NULL | | درصد جریمه دیرکرد |
| late_fee_calculation_type | VARCHAR(50) | NULL | 'daily' | نوع محاسبه جریمه: daily, monthly |
| min_purchase_amount | DECIMAL(15, 2) | NULL | | حداقل مبلغ خرید |
| max_purchase_amount | DECIMAL(15, 2) | NULL | | حداکثر مبلغ خرید |
| early_settlement_discount | DECIMAL(5, 2) | NULL | 0.00 | تخفیف تسویه زودهنگام |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| terms_and_conditions | TEXT | NULL | | شرایط و ضوابط |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### installment_credits
**Description**: Stores user installment credit information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| total_credit_limit | DECIMAL(15, 2) | NOT NULL | 0.00 | سقف اعتبار کل |
| used_credit | DECIMAL(15, 2) | NULL | 0.00 | اعتبار مصرف شده |
| available_credit | DECIMAL(15, 2) | NULL | 0.00 | اعتبار موجود |
| credit_status | VARCHAR(50) | NULL | 'active' | وضعیت اعتبار: active, suspended, revoked |
| national_code | VARCHAR(10) | NULL | | کد ملی |
| verification_code | VARCHAR(100) | NULL | | کد تایید |
| verification_status | VARCHAR(50) | NULL | 'pending' | وضعیت تایید: pending, approved, rejected |
| verification_date | TIMESTAMP | NULL | | تاریخ تایید |
| verified_by | BIGINT | NULL | | تایید شده توسط |
| documents | JSONB | NULL | | مدارک: کارت ملی، چک، قراردادها |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### installment_orders
**Description**: Stores installment order information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| order_id | BIGINT | NOT NULL | | شناسه سفارش |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| installment_plan_id | BIGINT | NOT NULL | | شناسه طرح اقساطی |
| installment_credit_id | BIGINT | NOT NULL | | شناسه اعتبار اقساطی |
| total_amount | DECIMAL(15, 2) | NOT NULL | | مبلغ کل |
| down_payment | DECIMAL(15, 2) | NOT NULL | | پیش‌پرداخت |
| installment_amount | DECIMAL(15, 2) | NOT NULL | | مبلغ هر قسط |
| total_interest | DECIMAL(15, 2) | NULL | 0.00 | کل سود |
| total_payable | DECIMAL(15, 2) | NOT NULL | | کل قابل پرداخت (با سود) |
| number_of_installments | INTEGER | NOT NULL | | تعداد اقساط |
| paid_installments | INTEGER | NULL | 0 | اقساط پرداخت شده |
| remaining_amount | DECIMAL(15, 2) | NULL | | مبلغ باقیمانده |
| status | VARCHAR(50) | NULL | 'active' | وضعیت: active, paid, overdue, defaulted, settled_early |
| early_settlement_discount_applied | DECIMAL(15, 2) | NULL | 0.00 | تخفیف تسویه زودهنگام اعمال شده |
| total_late_fees | DECIMAL(15, 2) | NULL | 0.00 | کل جرایم دیرکرد |
| hamkaran_sync_status | VARCHAR(50) | NULL | 'pending' | وضعیت همگام‌سازی با همکاران: pending, synced, failed |
| hamkaran_reference_id | VARCHAR(100) | NULL | | شناسه مرجع در همکاران |
| documents | JSONB | NULL | | مدارک بارگذاری شده |
| terms_accepted | BOOLEAN | NULL | FALSE | شرایط پذیرفته شده |
| terms_accepted_at | TIMESTAMP | NULL | | تاریخ پذیرش شرایط |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### installment_payments
**Description**: Stores installment payment information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| installment_order_id | BIGINT | NOT NULL | | شناسه سفارش اقساطی |
| payment_number | INTEGER | NOT NULL | | شماره قسط (1، 2، 3) |
| due_date | DATE | NOT NULL | | تاریخ سررسید |
| amount | DECIMAL(15, 2) | NOT NULL | | مبلغ قسط |
| late_fee | DECIMAL(15, 2) | NULL | 0.00 | جریمه دیرکرد |
| total_amount | DECIMAL(15, 2) | NOT NULL | | مبلغ کل (قسط + جریمه) |
| paid_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ پرداخت شده |
| payment_date | TIMESTAMP | NULL | | تاریخ پرداخت |
| payment_method | VARCHAR(50) | NULL | | روش پرداخت: cash, cheque, online |
| payment_status | VARCHAR(50) | NULL | 'pending' | وضعیت پرداخت: pending, paid, overdue, defaulted |
| cheque_number | VARCHAR(100) | NULL | | شماره چک |
| cheque_status | VARCHAR(50) | NULL | | وضعیت چک: pending, cleared, bounced |
| days_overdue | INTEGER | NULL | 0 | تعداد روزهای تاخیر |
| hamkaran_receipt_id | VARCHAR(100) | NULL | | شناسه رسید در راهکاران |
| notes | TEXT | NULL | | یادداشت‌ها |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### installment_negotiations
**Description**: Stores installment negotiation requests

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| installment_order_id | BIGINT | NOT NULL | | شناسه سفارش اقساطی |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| request_type | VARCHAR(50) | NOT NULL | | نوع درخواست: extension, restructure, settlement |
| current_status | VARCHAR(255) | NULL | | وضعیت فعلی |
| requested_terms | JSONB | NULL | | شرایط درخواستی |
| reason | TEXT | NULL | | دلیل |
| status | VARCHAR(50) | NULL | 'pending' | وضعیت: pending, approved, rejected |
| admin_response | TEXT | NULL | | پاسخ مدیر |
| handled_by | BIGINT | NULL | | مدیریت شده توسط |
| handled_at | TIMESTAMP | NULL | | تاریخ مدیریت |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Payment & Transaction Tables

### payment_gateways
**Description**: Stores payment gateway information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام درگاه پرداخت |
| slug | VARCHAR(100) | NOT NULL | | اسلاگ |
| provider | VARCHAR(100) | NULL | | ارائه‌دهنده: zarinpal, saman, mellat, parsian |
| merchant_id | VARCHAR(255) | NULL | | شناسه پذیرنده |
| api_key | TEXT | NULL | | کلید API (رمزنگاری شده) |
| settings | JSONB | NULL | | تنظیمات |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| is_default | BOOLEAN | NULL | FALSE | درگاه پیش‌فرض |
| is_installment_default | BOOLEAN | NULL | FALSE | درگاه پیش‌فرض اقساط در پیش پرداخت اقساطی |
| supported_payment_types | JSONB | NULL | | انواع پرداخت پشتیبانی شده: [online, installment] |
| logo | VARCHAR(500) | NULL | | لوگو |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### transactions
**Description**: Stores transaction information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| transactionable_type | VARCHAR(100) | NULL | | نوع موجودیت (polymorphic) |
| transactionable_id | BIGINT | NULL | | شناسه موجودیت (polymorphic) |
| order_id | BIGINT | NULL | | شناسه سفارش |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| payment_gateway_id | BIGINT | NULL | | شناسه درگاه پرداخت |
| transaction_number | VARCHAR(100) | NOT NULL | | شماره تراکنش |
| amount | DECIMAL(15, 2) | NOT NULL | | مبلغ |
| currency | VARCHAR(10) | NULL | 'IRR' | واحد پول |
| status | VARCHAR(50) | NULL | 'pending' | وضعیت: pending, successful, failed, refunded |
| payment_method | VARCHAR(50) | NULL | | روش پرداخت: online, cash, cheque, credit |
| gateway_response | JSONB | NULL | | پاسخ درگاه |
| tracking_code | VARCHAR(100) | NULL | | کد پیگیری |
| reference_number | VARCHAR(100) | NULL | | شماره مرجع |
| ip_address | VARCHAR(45) | NULL | | آدرس IP |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Content Management Tables

### pages
**Description**: Stores CMS pages

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| title | VARCHAR(500) | NOT NULL | | عنوان صفحه |
| slug | VARCHAR(500) | NOT NULL | | اسلاگ صفحه |
| content | TEXT | NULL | | محتوای صفحه |
| excerpt | TEXT | NULL | | خلاصه |
| featured_image | VARCHAR(500) | NULL | | تصویر شاخص |
| template | VARCHAR(100) | NULL | 'default' | قالب: default, full_width, landing |
| status | VARCHAR(50) | NULL | 'draft' | وضعیت: draft, published, scheduled |
| published_at | TIMESTAMP | NULL | | تاریخ انتشار |
| author_id | BIGINT | NULL | | شناسه نویسنده |
| meta_title | VARCHAR(255) | NULL | | عنوان متا |
| meta_description | TEXT | NULL | | توضیحات متا |
| meta_keywords | TEXT | NULL | | کلمات کلیدی متا |
| seo_schema | JSONB | NULL | | اسکیمای سئو |
| canonical_url | VARCHAR(500) | NULL | | آدرس کانونیکال |
| noindex | BOOLEAN | NULL | FALSE | عدم ایندکس |
| order | INTEGER | NULL | 0 | ترتیب نمایش |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| deleted_at | TIMESTAMP | NULL | | تاریخ حذف |

### post_categories
**Description**: Stores post category information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| parent_id | BIGINT | NULL | | شناسه دسته والد |
| name | VARCHAR(255) | NOT NULL | | نام دسته |
| slug | VARCHAR(255) | NOT NULL | | اسلاگ دسته |
| description | TEXT | NULL | | توضیحات |
| image | VARCHAR(500) | NULL | | تصویر دسته |
| order | INTEGER | NULL | 0 | ترتیب نمایش |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| meta_title | VARCHAR(255) | NULL | | عنوان متا |
| meta_description | TEXT | NULL | | توضیحات متا |
| meta_keywords | TEXT | NULL | | کلمات کلیدی متا |
| seo_schema | JSONB | NULL | | اسکیمای سئو |
| canonical_url | VARCHAR(500) | NULL | | آدرس کانونیکال |
| noindex | BOOLEAN | NULL | FALSE | عدم ایندکس |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### post_tags
**Description**: Stores post tags

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام برچسب |
| slug | VARCHAR(255) | NOT NULL | | اسلاگ برچسب |
| description | TEXT | NULL | | توضیحات |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### posts
**Description**: Stores blog posts

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| title | VARCHAR(500) | NOT NULL | | عنوان مطلب |
| slug | VARCHAR(500) | NOT NULL | | اسلاگ مطلب |
| content | TEXT | NULL | | محتوای مطلب |
| excerpt | TEXT | NULL | | خلاصه |
| featured_image | VARCHAR(500) | NULL | | تصویر شاخص |
| status | VARCHAR(50) | NULL | 'draft' | وضعیت: draft, published, scheduled |
| published_at | TIMESTAMP | NULL | | تاریخ انتشار |
| author_id | BIGINT | NULL | | شناسه نویسنده |
| views_count | INTEGER | NULL | 0 | تعداد بازدید |
| meta_title | VARCHAR(255) | NULL | | عنوان متا |
| meta_description | TEXT | NULL | | توضیحات متا |
| meta_keywords | TEXT | NULL | | کلمات کلیدی متا |
| seo_schema | JSONB | NULL | | اسکیمای سئو |
| canonical_url | VARCHAR(500) | NULL | | آدرس کانونیکال |
| noindex | BOOLEAN | NULL | FALSE | عدم ایندکس |
| reading_time | INTEGER | NULL | | زمان مطالعه (دقیقه) |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| deleted_at | TIMESTAMP | NULL | | تاریخ حذف |

### post_category_post
**Description**: Junction table for posts and categories

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| post_id | BIGINT | NOT NULL | | |
| post_category_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### post_post_tag
**Description**: Junction table for posts and tags

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| post_id | BIGINT | NOT NULL | | |
| post_tag_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Review & Comment Tables

### reviews
**Description**: Stores product reviews

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| order_id | BIGINT | NULL | | شناسه سفارش (خرید تایید شده) |
| rating | INTEGER | NULL | | امتیاز (1-5) |
| title | VARCHAR(500) | NULL | | عنوان نظر |
| comment | TEXT | NULL | | نظر |
| advantages | TEXT | NULL | | نکات مثبت |
| disadvantages | TEXT | NULL | | نکات منفی |
| images | JSONB | NULL | | تصاویر |
| is_verified_purchase | BOOLEAN | NULL | FALSE | خرید تایید شده |
| is_approved | BOOLEAN | NULL | FALSE | تایید شده |
| helpful_count | INTEGER | NULL | 0 | تعداد مفید بودن |
| not_helpful_count | INTEGER | NULL | 0 | تعداد مفید نبودن |
| vendor_reply | TEXT | NULL | | پاسخ فروشنده |
| vendor_replied_at | TIMESTAMP | NULL | | تاریخ پاسخ فروشنده |
| approved_by | BIGINT | NULL | | تایید شده توسط |
| approved_at | TIMESTAMP | NULL | | تاریخ تایید |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### comments
**Description**: Stores general comments

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| commentable_type | VARCHAR(100) | NULL | | نوع موجودیت: products, vendors, posts |
| commentable_id | BIGINT | NULL | | شناسه موجودیت |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| parent_id | BIGINT | NULL | | شناسه کامنت والد (برای پاسخ‌ها) |
| comment | TEXT | NOT NULL | | متن کامنت |
| is_approved | BOOLEAN | NULL | FALSE | تایید شده |
| approved_by | BIGINT | NULL | | تایید شده توسط |
| approved_at | TIMESTAMP | NULL | | تاریخ تایید |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_questions
**Description**: Stores product-related questions

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| question | TEXT | NOT NULL | | سوال |
| answer | TEXT | NULL | | پاسخ |
| answered_by | BIGINT | NULL | | پاسخ داده شده توسط |
| answered_by_type | VARCHAR(50) | NULL | | نوع پاسخ‌دهنده: admin, vendor |
| is_approved | BOOLEAN | NULL | FALSE | تایید شده |
| answered_at | TIMESTAMP | NULL | | تاریخ پاسخ |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Customer Club & Loyalty Tables

### customer_club_scores
**Description**: Stores customer club point scores

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| total_points | INTEGER | NULL | 0 | کل امتیازها |
| available_points | INTEGER | NULL | 0 | امتیازهای موجود |
| used_points | INTEGER | NULL | 0 | امتیازهای استفاده شده |
| tier | VARCHAR(50) | NULL | 'bronze' | سطح: bronze, silver, gold, platinum |
| tier_updated_at | TIMESTAMP | NULL | | تاریخ بروزرسانی سطح |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### point_transactions
**Description**: Stores point transaction history

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| customer_club_score_id | BIGINT | NOT NULL | | شناسه امتیاز باشگاه مشتریان |
| points | INTEGER | NOT NULL | | امتیازها (مثبت برای کسب، منفی برای مصرف) |
| transaction_type | VARCHAR(50) | NOT NULL | | نوع: purchase, comment, question, review, signup, referral, redemption |
| reference_id | BIGINT | NULL | | شناسه مرجع |
| reference_type | VARCHAR(100) | NULL | | نوع مرجع |
| description | TEXT | NULL | | توضیحات |
| expires_at | TIMESTAMP | NULL | | تاریخ انقضا |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### point_rules
**Description**: Stores point earning rules

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام قانون |
| event_type | VARCHAR(50) | NOT NULL | | نوع رویداد: purchase, comment, review, question, signup, referral |
| points_per_action | INTEGER | NULL | | امتیاز به ازای هر عملیات |
| points_per_currency | INTEGER | NULL | | امتیاز به ازای هر واحد پول (برای خرید) |
| max_points_per_transaction | INTEGER | NULL | | حداکثر امتیاز به ازای هر تراکنش |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| valid_from | TIMESTAMP | NULL | | معتبر از |
| valid_until | TIMESTAMP | NULL | | معتبر تا |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Ticket & Support Tables

### tickets
**Description**: Stores support tickets

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| ticket_number | VARCHAR(50) | NOT NULL | | شماره تیکت |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| vendor_id | BIGINT | NULL | | شناسه فروشنده |
| department | VARCHAR(100) | NULL | | بخش: support, technical, financial, complaint |
| subject | VARCHAR(500) | NOT NULL | | موضوع |
| priority | VARCHAR(50) | NULL | 'medium' | اولویت: low, medium, high, urgent |
| status | VARCHAR(50) | NULL | 'open' | وضعیت: open, in_progress, waiting_customer, resolved, closed |
| assigned_to | BIGINT | NULL | | اختصاص داده شده به (پشتیبان) |
| closed_at | TIMESTAMP | NULL | | تاریخ بستن |
| closed_by | BIGINT | NULL | | بسته شده توسط |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### ticket_messages
**Description**: Stores ticket message history

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| ticket_id | BIGINT | NOT NULL | | شناسه تیکت |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| message | TEXT | NOT NULL | | پیام |
| is_internal | BOOLEAN | NULL | FALSE | یادداشت داخلی کارکنان |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### ticket_attachments
**Description**: Stores ticket attachments

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| ticket_message_id | BIGINT | NOT NULL | | شناسه پیام تیکت |
| file_path | VARCHAR(500) | NOT NULL | | مسیر فایل |
| file_name | VARCHAR(255) | NOT NULL | | نام فایل |
| file_type | VARCHAR(100) | NULL | | نوع فایل |
| file_size | BIGINT | NULL | | حجم فایل |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Theme & CMS Tables

### banners
**Description**: Stores banner information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| title | VARCHAR(255) | NOT NULL | | عنوان بنر |
| image_desktop | VARCHAR(500) | NULL | | تصویر دسکتاپ |
| image_mobile | VARCHAR(500) | NULL | | تصویر موبایل |
| link_url | VARCHAR(500) | NULL | | آدرس لینک |
| link_text | VARCHAR(255) | NULL | | متن لینک |
| position | VARCHAR(100) | NULL | | موقعیت: hero, sidebar, footer, popup |
| order | INTEGER | NULL | 0 | ترتیب نمایش |
| start_date | TIMESTAMP | NULL | | تاریخ شروع |
| end_date | TIMESTAMP | NULL | | تاریخ پایان |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| target_blank | BOOLEAN | NULL | FALSE | باز شدن در تب جدید |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### banner_page
**Description**: Junction table for banners and pages

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| banner_id | BIGINT | NOT NULL | | |
| page_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### menus
**Description**: Stores menu information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| name | VARCHAR(255) | NOT NULL | | نام منو |
| location | VARCHAR(100) | NULL | | موقعیت: header, footer, sidebar, mobile |
| items | JSONB | NULL | | آیتم‌های منو (ساختار سلسله‌مراتبی) |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## SEO & Marketing Tables

### redirects
**Description**: Stores URL redirect information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| old_url | VARCHAR(500) | NOT NULL | | آدرس قدیمی |
| new_url | VARCHAR(500) | NOT NULL | | آدرس جدید |
| redirect_code | VARCHAR(10) | NULL | '301' | کد ریدایرکت: 301, 302, 307 |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| hit_count | INTEGER | NULL | 0 | تعداد استفاده |
| last_used_at | TIMESTAMP | NULL | | آخرین استفاده |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### seo_metas
**Description**: Stores SEO meta information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| metable_type | VARCHAR(100) | NULL | | نوع موجودیت (polymorphic) |
| metable_id | BIGINT | NULL | | شناسه موجودیت |
| title | VARCHAR(255) | NULL | | عنوان |
| description | TEXT | NULL | | توضیحات |
| keywords | TEXT | NULL | | کلمات کلیدی |
| og_title | VARCHAR(255) | NULL | | عنوان Open Graph |
| og_description | TEXT | NULL | | توضیحات Open Graph |
| og_image | VARCHAR(500) | NULL | | تصویر Open Graph |
| twitter_title | VARCHAR(255) | NULL | | عنوان Twitter |
| twitter_description | TEXT | NULL | | توضیحات Twitter |
| twitter_image | VARCHAR(500) | NULL | | تصویر Twitter |
| schema_markup | JSONB | NULL | | نشانه‌گذاری اسکیما |
| canonical_url | VARCHAR(500) | NULL | | آدرس کانونیکال |
| robots_index | BOOLEAN | NULL | TRUE | ایندکس توسط روبات‌ها |
| robots_follow | BOOLEAN | NULL | TRUE | دنبال کردن لینک‌ها توسط روبات‌ها |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### sitemaps
**Description**: Stores sitemap information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| url | VARCHAR(500) | NOT NULL | | آدرس URL |
| type | VARCHAR(100) | NULL | | نوع: page, post, product, category |
| priority | DECIMAL(2, 1) | NULL | 0.5 | اولویت (0.0-1.0) |
| change_frequency | VARCHAR(50) | NULL | 'weekly' | فرکانس تغییر: always, hourly, daily, weekly, monthly, yearly, never |
| last_modified | TIMESTAMP | NULL | | آخرین تغییر |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## System & Settings Tables

### settings
**Description**: Stores system settings

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| group | VARCHAR(100) | NOT NULL | | گروه: general, shop, payment, shipping, email, sms, seo |
| key | VARCHAR(255) | NOT NULL | | کلید (منحصر به فرد در گروه) |
| value | TEXT | NULL | | مقدار (JSON یا متن) |
| type | VARCHAR(50) | NULL | 'text' | نوع: text, number, boolean, json, file |
| is_public | BOOLEAN | NULL | FALSE | قابل دسترسی در فرانت |
| description | TEXT | NULL | | توضیحات |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### activity_logs
**Description**: Stores system activity logs

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| log_name | VARCHAR(255) | NULL | | نام لاگ |
| description | TEXT | NULL | | توضیحات |
| subject_type | VARCHAR(100) | NULL | | نوع موجودیت |
| subject_id | BIGINT | NULL | | شناسه موجودیت |
| causer_type | VARCHAR(100) | NULL | | نوع عامل (کاربر) |
| causer_id | BIGINT | NULL | | شناسه عامل |
| properties | JSONB | NULL | | ویژگی‌ها: مقادیر قدیم/جدید |
| event | VARCHAR(100) | NULL | | رویداد: created, updated, deleted |
| ip_address | VARCHAR(45) | NULL | | آدرس IP |
| user_agent | TEXT | NULL | | User Agent |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### system_alerts
**Description**: Stores system alerts

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| type | VARCHAR(50) | NOT NULL | | نوع: info, warning, error, critical |
| title | VARCHAR(500) | NOT NULL | | عنوان |
| message | TEXT | NOT NULL | | پیام |
| context | JSONB | NULL | | داده‌های مرتبط |
| is_resolved | BOOLEAN | NULL | FALSE | حل شده |
| resolved_at | TIMESTAMP | NULL | | تاریخ حل |
| resolved_by | BIGINT | NULL | | حل شده توسط |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Cart & Wishlist Tables

### carts
**Description**: Stores shopping cart information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NULL | | شناسه کاربر |
| session_id | VARCHAR(255) | NULL | | شناسه نشست (برای کاربران مهمان) |
| cart_type | VARCHAR(50) | NULL | 'current' | نوع سبد: current, future |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### cart_items
**Description**: Stores cart item information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| cart_id | BIGINT | NOT NULL | | شناسه سبد |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| product_variant_id | BIGINT | NULL | | شناسه تنوع محصول |
| quantity | INTEGER | NOT NULL | 1 | تعداد |
| price_snapshot | DECIMAL(15, 2) | NULL | | قیمت در زمان افزودن |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### wishlists
**Description**: Stores wishlist information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| name | VARCHAR(255) | NULL | 'My Wishlist' | نام لیست علاقه‌مندی‌ها |
| is_public | BOOLEAN | NULL | FALSE | عمومی |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### product_wishlist
**Description**: Junction table for products and wishlists

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| wishlist_id | BIGINT | NOT NULL | | |
| product_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Integration Tables

### hamkaran_syncs
**Description**: Stores Hamkaran integration sync information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| sync_type | VARCHAR(100) | NOT NULL | | نوع همگام‌سازی: product_import, price_update, stock_update, order_export, installment_sync |
| status | VARCHAR(50) | NULL | 'pending' | وضعیت: pending, processing, completed, failed |
| data | JSONB | NULL | | داده‌های همگام‌سازی |
| response | JSONB | NULL | | پاسخ |
| error_message | TEXT | NULL | | پیام خطا |
| synced_records | INTEGER | NULL | 0 | تعداد رکوردهای همگام شده |
| failed_records | INTEGER | NULL | 0 | تعداد رکوردهای ناموفق |
| started_at | TIMESTAMP | NULL | | تاریخ شروع |
| completed_at | TIMESTAMP | NULL | | تاریخ اتمام |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### torob_price_syncs
**Description**: Stores Torob price synchronization information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| torob_price | DECIMAL(15, 2) | NULL | | قیمت ترب |
| our_price | DECIMAL(15, 2) | NULL | | قیمت ما |
| price_difference | DECIMAL(15, 2) | NULL | | اختلاف قیمت |
| competitor_count | INTEGER | NULL | 0 | تعداد رقبا |
| last_synced_at | TIMESTAMP | NULL | | آخرین همگام‌سازی |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Ava Business (B2B) Tables

### contract_prices
**Description**: Stores contract price agreements

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| user_id | BIGINT | NOT NULL | | شناسه کاربر حقوقی |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| contract_number | VARCHAR(100) | NULL | | شماره قرارداد |
| unit_price | DECIMAL(15, 2) | NOT NULL | | قیمت واحد |
| min_quantity | INTEGER | NULL | 1 | حداقل تعداد |
| max_quantity | INTEGER | NULL | | حداکثر تعداد |
| discount_percentage | DECIMAL(5, 2) | NULL | | درصد تخفیف |
| valid_from | TIMESTAMP | NULL | | معتبر از |
| valid_until | TIMESTAMP | NULL | | معتبر تا |
| terms | TEXT | NULL | | شرایط |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### tiered_discounts
**Description**: Stores tiered discount information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| user_group_id | BIGINT | NULL | | شناسه گروه کاربری |
| min_quantity | INTEGER | NOT NULL | | حداقل تعداد |
| max_quantity | INTEGER | NULL | | حداکثر تعداد |
| discount_percentage | DECIMAL(5, 2) | NULL | | درصد تخفیف |
| discount_amount | DECIMAL(15, 2) | NULL | | مبلغ تخفیف |
| is_active | BOOLEAN | NULL | TRUE | وضعیت فعال |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### proforma_invoices
**Description**: Stores proforma invoice information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| invoice_number | VARCHAR(100) | NOT NULL | | شماره پیش‌فاکتور |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| status | VARCHAR(50) | NULL | 'draft' | وضعیت: draft, sent, accepted, converted_to_order |
| subtotal | DECIMAL(15, 2) | NOT NULL | 0.00 | جمع فرعی |
| tax_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ مالیات |
| discount_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ تخفیف |
| total_amount | DECIMAL(15, 2) | NOT NULL | 0.00 | مبلغ کل |
| valid_until | TIMESTAMP | NULL | | معتبر تا |
| notes | TEXT | NULL | | یادداشت‌ها |
| converted_order_id | BIGINT | NULL | | شناسه سفارش تبدیل شده |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### proforma_invoice_items
**Description**: Stores proforma invoice item information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| proforma_invoice_id | BIGINT | NOT NULL | | شناسه پیش‌فاکتور |
| product_id | BIGINT | NOT NULL | | شناسه محصول |
| quantity | INTEGER | NOT NULL | 1 | تعداد |
| unit_price | DECIMAL(15, 2) | NOT NULL | | قیمت واحد |
| discount_percentage | DECIMAL(5, 2) | NULL | 0.00 | درصد تخفیف |
| tax_percentage | DECIMAL(5, 2) | NULL | 0.00 | درصد مالیات |
| total_price | DECIMAL(15, 2) | NOT NULL | | قیمت کل |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### official_invoices
**Description**: Stores official invoice information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| invoice_number | VARCHAR(100) | NOT NULL | | شماره فاکتور رسمی |
| order_id | BIGINT | NOT NULL | | شناسه سفارش |
| user_id | BIGINT | NOT NULL | | شناسه کاربر |
| issue_date | DATE | NOT NULL | | تاریخ صدور |
| due_date | DATE | NULL | | تاریخ سررسید |
| subtotal | DECIMAL(15, 2) | NOT NULL | 0.00 | جمع فرعی |
| tax_amount | DECIMAL(15, 2) | NULL | 0.00 | مبلغ مالیات |
| total_amount | DECIMAL(15, 2) | NOT NULL | 0.00 | مبلغ کل |
| tax_id_number | VARCHAR(50) | NULL | | شناسه مالیاتی |
| economic_code | VARCHAR(50) | NULL | | کد اقتصادی |
| invoice_type | VARCHAR(50) | NULL | | نوع فاکتور: cash, installment |
| accounting_sync_status | VARCHAR(50) | NULL | 'pending' | وضعیت همگام‌سازی حسابداری: pending, synced |
| hamkaran_invoice_id | VARCHAR(100) | NULL | | شناسه فاکتور در همکاران |
| pdf_path | VARCHAR(500) | NULL | | مسیر فایل PDF |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Support Dashboard Tables

### voip_calls
**Description**: Stores VoIP call information

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| support_user_id | BIGINT | NOT NULL | | شناسه کاربر پشتیبانی |
| customer_user_id | BIGINT | NULL | | شناسه کاربر مشتری |
| call_direction | VARCHAR(50) | NULL | | جهت تماس: inbound, outbound |
| phone_number | VARCHAR(20) | NULL | | شماره تلفن |
| duration | INTEGER | NULL | 0 | مدت زمان (ثانیه) |
| call_status | VARCHAR(50) | NULL | | وضعیت تماس: answered, missed, busy, failed |
| recording_url | VARCHAR(500) | NULL | | آدرس ضبط تماس |
| notes | TEXT | NULL | | یادداشت‌ها |
| started_at | TIMESTAMP | NULL | | تاریخ شروع |
| ended_at | TIMESTAMP | NULL | | تاریخ پایان |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### knowledge_bases
**Description**: Stores knowledge base articles

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| title | VARCHAR(500) | NOT NULL | | عنوان |
| slug | VARCHAR(500) | NOT NULL | | اسلاگ |
| content | TEXT | NULL | | محتوا |
| category | VARCHAR(100) | NULL | | دسته‌بندی: vendor_guide, user_guide, faq |
| target_audience | VARCHAR(50) | NULL | | مخاطب: vendor, customer, admin, all |
| order | INTEGER | NULL | 0 | ترتیب نمایش |
| is_published | BOOLEAN | NULL | FALSE | منتشر شده |
| views_count | INTEGER | NULL | 0 | تعداد بازدید |
| helpful_count | INTEGER | NULL | 0 | تعداد مفید بودن |
| not_helpful_count | INTEGER | NULL | 0 | تعداد مفید نبودن |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |
| updated_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

### knowledge_base_post_tag
**Description**: Junction table for knowledge base articles and tags

| Field | Type | Null | Default | Description |
|-------|------|------|---------|-------------|
| id | BIGSERIAL | NOT NULL | | Primary Key |
| knowledge_base_id | BIGINT | NOT NULL | | |
| post_tag_id | BIGINT | NOT NULL | | |
| created_at | TIMESTAMP | NULL | CURRENT_TIMESTAMP | |

---

## Database Schema Summary

This database schema contains **118 tables** across 18 different subject areas, supporting a comprehensive e-commerce platform with features including:

- **User Management**: Complete user registration, authentication, and profile management
- **Vendor Management**: Vendor onboarding, ratings, and financial tracking
- **Product Management**: Complete product catalog with variants, attributes, and pricing
- **Order Management**: Complete order processing and fulfillment system
- **Installment System**: Credit-based purchasing with payment tracking
- **Payment & Transaction**: Multiple payment gateways and transaction tracking
- **Content Management**: Pages and blog posts for marketing
- **Reviews & Comments**: User-generated content and feedback
- **Loyalty Program**: Customer club points and rewards
- **Support System**: Ticketing and customer service tools
- **SEO Tools**: Redirects, meta information, and sitemaps
- **B2B Features**: Contract pricing and proforma invoicing

The schema includes robust security and administrative features, comprehensive logging, and integration capabilities with external systems like accounting software and competitor price tracking services.