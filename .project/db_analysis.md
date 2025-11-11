-- =====================================================
-- 1. USER MANAGEMENT TABLES
-- =====================================================

-- Users Table
CREATE TABLE IF NOT EXISTS "users" (
    "id" BIGSERIAL NOT NULL,
    "username" VARCHAR(100) UNIQUE,
    "email" VARCHAR(255) UNIQUE NOT NULL,
    "phone" VARCHAR(20) UNIQUE NOT NULL,
    "password" VARCHAR(255) NOT NULL,
    "national_code" VARCHAR(10) UNIQUE,
    "user_type" VARCHAR(50) NOT NULL DEFAULT 'customer',
    "status" VARCHAR(50) NOT NULL DEFAULT 'active',
    "email_verified_at" TIMESTAMP,
    "phone_verified_at" TIMESTAMP,
    "is_legal_user" BOOLEAN DEFAULT FALSE,
    "legal_verification_status" VARCHAR(50) DEFAULT 'pending',
    "shahkar_verified" BOOLEAN DEFAULT FALSE,
    "shahkar_verification_date" TIMESTAMP,
    "purchase_limit" DECIMAL(15, 2),
    "avatar" VARCHAR(500),
    "remember_token" VARCHAR(100),
    "last_login_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "deleted_at" TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "users"."username" IS 'نام کاربری';
COMMENT ON COLUMN "users"."email" IS 'ایمیل کاربر';
COMMENT ON COLUMN "users"."phone" IS 'شماره تلفن';
COMMENT ON COLUMN "users"."password" IS 'رمز عبور هش شده';
COMMENT ON COLUMN "users"."national_code" IS 'کد ملی برای تایید شاهکار';
COMMENT ON COLUMN "users"."user_type" IS 'نوع کاربر: customer, vendor, legal_customer, admin, support';
COMMENT ON COLUMN "users"."status" IS 'وضعیت: active, banned, pending, suspended';
COMMENT ON COLUMN "users"."email_verified_at" IS 'تاریخ تایید ایمیل';
COMMENT ON COLUMN "users"."phone_verified_at" IS 'تاریخ تایید شماره تلفن';
COMMENT ON COLUMN "users"."is_legal_user" IS 'آیا کاربر حقوقی است';
COMMENT ON COLUMN "users"."legal_verification_status" IS 'وضعیت تایید حقوقی: pending, approved, rejected';
COMMENT ON COLUMN "users"."shahkar_verified" IS 'آیا از طریق شاهکار تایید شده';
COMMENT ON COLUMN "users"."shahkar_verification_date" IS 'تاریخ تایید شاهکار';
COMMENT ON COLUMN "users"."purchase_limit" IS 'محدودیت خرید کاربر';
COMMENT ON COLUMN "users"."avatar" IS 'مسیر تصویر پروفایل';
COMMENT ON COLUMN "users"."remember_token" IS 'توکن یادآوری';
COMMENT ON COLUMN "users"."last_login_at" IS 'آخرین زمان ورود';
COMMENT ON COLUMN "users"."deleted_at" IS 'تاریخ حذف نرم';

CREATE INDEX "idx_users_email" ON "users"("email");
CREATE INDEX "idx_users_phone" ON "users"("phone");
CREATE INDEX "idx_users_national_code" ON "users"("national_code");
CREATE INDEX "idx_users_user_type" ON "users"("user_type");
CREATE INDEX "idx_users_status" ON "users"("status");
CREATE INDEX "idx_users_deleted_at" ON "users"("deleted_at");


-- User Profiles Table
CREATE TABLE IF NOT EXISTS "user_profiles" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "first_name" VARCHAR(100),
    "last_name" VARCHAR(100),
    "company_name" VARCHAR(255),
    "company_registration_number" VARCHAR(50),
    "economic_code" VARCHAR(50),
    "date_of_birth" DATE,
    "gender" VARCHAR(20),
    "bio" TEXT,
    "preferences" JSONB,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "user_profiles"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "user_profiles"."first_name" IS 'نام';
COMMENT ON COLUMN "user_profiles"."last_name" IS 'نام خانوادگی';
COMMENT ON COLUMN "user_profiles"."company_name" IS 'نام شرکت برای کاربران حقوقی';
COMMENT ON COLUMN "user_profiles"."company_registration_number" IS 'شماره ثبت شرکت';
COMMENT ON COLUMN "user_profiles"."economic_code" IS 'کد اقتصادی';
COMMENT ON COLUMN "user_profiles"."date_of_birth" IS 'تاریخ تولد';
COMMENT ON COLUMN "user_profiles"."gender" IS 'جنسیت: male, female, other';
COMMENT ON COLUMN "user_profiles"."bio" IS 'بیوگرافی کاربر';
COMMENT ON COLUMN "user_profiles"."preferences" IS 'تنظیمات: اعلان پیامکی، ایمیل و غیره';

CREATE UNIQUE INDEX "idx_user_profiles_user_id" ON "user_profiles"("user_id");


-- Provinces Table
CREATE TABLE IF NOT EXISTS "provinces" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(100) NOT NULL,
    "slug" VARCHAR(100) UNIQUE NOT NULL,
    "code" VARCHAR(10),
    "is_active" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "provinces"."name" IS 'نام استان';
COMMENT ON COLUMN "provinces"."slug" IS 'اسلاگ استان';
COMMENT ON COLUMN "provinces"."code" IS 'کد استان';
COMMENT ON COLUMN "provinces"."is_active" IS 'وضعیت فعال بودن';

CREATE INDEX "idx_provinces_slug" ON "provinces"("slug");


-- Cities Table
CREATE TABLE IF NOT EXISTS "cities" (
    "id" BIGSERIAL NOT NULL,
    "province_id" BIGINT NOT NULL,
    "name" VARCHAR(100) NOT NULL,
    "slug" VARCHAR(100) NOT NULL,
    "code" VARCHAR(10),
    "is_active" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("province_id") REFERENCES "provinces"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "cities"."province_id" IS 'شناسه استان';
COMMENT ON COLUMN "cities"."name" IS 'نام شهر';
COMMENT ON COLUMN "cities"."slug" IS 'اسلاگ شهر';
COMMENT ON COLUMN "cities"."code" IS 'کد شهر';
COMMENT ON COLUMN "cities"."is_active" IS 'وضعیت فعال بودن';

CREATE INDEX "idx_cities_province_id" ON "cities"("province_id");
CREATE INDEX "idx_cities_slug" ON "cities"("slug");


-- User Addresses Table
CREATE TABLE IF NOT EXISTS "user_addresses" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "title" VARCHAR(100),
    "province_id" BIGINT NOT NULL,
    "city_id" BIGINT NOT NULL,
    "postal_code" VARCHAR(10),
    "address" TEXT NOT NULL,
    "latitude" DECIMAL(10, 8),
    "longitude" DECIMAL(11, 8),
    "is_default" BOOLEAN DEFAULT FALSE,
    "recipient_name" VARCHAR(255),
    "recipient_phone" VARCHAR(20),
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("province_id") REFERENCES "provinces"("id") ON DELETE RESTRICT,
    FOREIGN KEY("city_id") REFERENCES "cities"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "user_addresses"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "user_addresses"."title" IS 'عنوان آدرس: خانه، محل کار و غیره';
COMMENT ON COLUMN "user_addresses"."province_id" IS 'شناسه استان';
COMMENT ON COLUMN "user_addresses"."city_id" IS 'شناسه شهر';
COMMENT ON COLUMN "user_addresses"."postal_code" IS 'کد پستی';
COMMENT ON COLUMN "user_addresses"."address" IS 'آدرس کامل';
COMMENT ON COLUMN "user_addresses"."latitude" IS 'عرض جغرافیایی';
COMMENT ON COLUMN "user_addresses"."longitude" IS 'طول جغرافیایی';
COMMENT ON COLUMN "user_addresses"."is_default" IS 'آیا آدرس پیش فرض است';
COMMENT ON COLUMN "user_addresses"."recipient_name" IS 'نام گیرنده';
COMMENT ON COLUMN "user_addresses"."recipient_phone" IS 'شماره تلفن گیرنده';

CREATE INDEX "idx_user_addresses_user_id" ON "user_addresses"("user_id");
CREATE INDEX "idx_user_addresses_province_id" ON "user_addresses"("province_id");
CREATE INDEX "idx_user_addresses_city_id" ON "user_addresses"("city_id");


-- Legal Requests Table
CREATE TABLE IF NOT EXISTS "legal_requests" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL UNIQUE,
    "company_name" VARCHAR(255) NOT NULL,
    "company_number" VARCHAR(100) NOT NULL,
    "company_address" TEXT NOT NULL,
    "company_phone" VARCHAR(20) NOT NULL,
    "postal_code" VARCHAR(10),
    "status" VARCHAR(50) DEFAULT 'pending',
    "documents" JSONB,
    "admin_notes" TEXT,
    "approved_at" TIMESTAMP,
    "approved_by" BIGINT,
    "rejected_at" TIMESTAMP,
    "rejected_reason" TEXT,
    "rejected_by" BIGINT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("approved_by") REFERENCES "users"("id") ON DELETE SET NULL,
    FOREIGN KEY("rejected_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "legal_requests"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "legal_requests"."company_name" IS 'نام شرکت';
COMMENT ON COLUMN "legal_requests"."company_number" IS 'شماره شرکت';
COMMENT ON COLUMN "legal_requests"."company_address" IS 'آدرس شرکت';
COMMENT ON COLUMN "legal_requests"."company_phone" IS 'تلفن شرکت';
COMMENT ON COLUMN "legal_requests"."postal_code" IS 'کد پستی';
COMMENT ON COLUMN "legal_requests"."status" IS 'وضعیت درخواست: pending, approved, rejected';
COMMENT ON COLUMN "legal_requests"."documents" IS 'اسناد بارگذاری شده';
COMMENT ON COLUMN "legal_requests"."admin_notes" IS 'یادداشت‌های مدیر';
COMMENT ON COLUMN "legal_requests"."approved_at" IS 'تاریخ تایید';
COMMENT ON COLUMN "legal_requests"."approved_by" IS 'تایید شده توسط';
COMMENT ON COLUMN "legal_requests"."rejected_at" IS 'تاریخ رد';
COMMENT ON COLUMN "legal_requests"."rejected_reason" IS 'دلیل رد';
COMMENT ON COLUMN "legal_requests"."rejected_by" IS 'رد شده توسط';

CREATE INDEX "idx_legal_requests_user_id" ON "legal_requests"("user_id");
CREATE INDEX "idx_legal_requests_status" ON "legal_requests"("status");
CREATE INDEX "idx_legal_requests_created_at" ON "legal_requests"("created_at");


-- User Groups Table
CREATE TABLE IF NOT EXISTS "user_groups" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "type" VARCHAR(50),
    "installment_enabled" BOOLEAN DEFAULT FALSE,
    "credit_limit" DECIMAL(15, 2),
    "discount_percentage" DECIMAL(5, 2),
    "settings" JSONB,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "user_groups"."name" IS 'نام گروه کاربری';
COMMENT ON COLUMN "user_groups"."description" IS 'توضیحات گروه';
COMMENT ON COLUMN "user_groups"."type" IS 'نوع: installment_eligible, wholesale, vip';
COMMENT ON COLUMN "user_groups"."installment_enabled" IS 'آیا اقساط فعال است';
COMMENT ON COLUMN "user_groups"."credit_limit" IS 'سقف اعتبار';
COMMENT ON COLUMN "user_groups"."discount_percentage" IS 'درصد تخفیف';
COMMENT ON COLUMN "user_groups"."settings" IS 'تنظیمات اضافی';

CREATE INDEX "idx_user_groups_type" ON "user_groups"("type");


-- User Group Pivot Table
CREATE TABLE IF NOT EXISTS "user_group_user" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "user_group_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_group_id") REFERENCES "user_groups"("id") ON DELETE CASCADE,
    UNIQUE("user_id", "user_group_id")
);

COMMENT ON TABLE "user_group_user" IS 'جدول رابطه کاربران و گروه‌های کاربری';

CREATE INDEX "idx_user_group_user_user_id" ON "user_group_user"("user_id");
CREATE INDEX "idx_user_group_user_group_id" ON "user_group_user"("user_group_id");


-- Roles Table
CREATE TABLE IF NOT EXISTS "roles" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(100) NOT NULL,
    "slug" VARCHAR(100) UNIQUE NOT NULL,
    "description" TEXT,
    "guard_name" VARCHAR(50) DEFAULT 'web',
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "roles"."name" IS 'نام نقش';
COMMENT ON COLUMN "roles"."slug" IS 'اسلاگ نقش';
COMMENT ON COLUMN "roles"."description" IS 'توضیحات نقش';
COMMENT ON COLUMN "roles"."guard_name" IS 'نام گارد: web, api';

CREATE INDEX "idx_roles_slug" ON "roles"("slug");


-- Permissions Table
CREATE TABLE IF NOT EXISTS "permissions" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(100) NOT NULL,
    "slug" VARCHAR(100) UNIQUE NOT NULL,
    "description" TEXT,
    "group" VARCHAR(100),
    "guard_name" VARCHAR(50) DEFAULT 'web',
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "permissions"."name" IS 'نام دسترسی';
COMMENT ON COLUMN "permissions"."slug" IS 'اسلاگ دسترسی';
COMMENT ON COLUMN "permissions"."description" IS 'توضیحات دسترسی';
COMMENT ON COLUMN "permissions"."group" IS 'گروه دسترسی';
COMMENT ON COLUMN "permissions"."guard_name" IS 'نام گارد';

CREATE INDEX "idx_permissions_slug" ON "permissions"("slug");
CREATE INDEX "idx_permissions_group" ON "permissions"("group");


-- Role User Pivot Table
CREATE TABLE IF NOT EXISTS "role_user" (
    "id" BIGSERIAL NOT NULL,
    "role_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("role_id") REFERENCES "roles"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    UNIQUE("role_id", "user_id")
);

COMMENT ON TABLE "role_user" IS 'جدول رابطه کاربران و نقش‌ها';

CREATE INDEX "idx_role_user_role_id" ON "role_user"("role_id");
CREATE INDEX "idx_role_user_user_id" ON "role_user"("user_id");


-- Permission Role Pivot Table
CREATE TABLE IF NOT EXISTS "permission_role" (
    "id" BIGSERIAL NOT NULL,
    "permission_id" BIGINT NOT NULL,
    "role_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("permission_id") REFERENCES "permissions"("id") ON DELETE CASCADE,
    FOREIGN KEY("role_id") REFERENCES "roles"("id") ON DELETE CASCADE,
    UNIQUE("permission_id", "role_id")
);

COMMENT ON TABLE "permission_role" IS 'جدول رابطه دسترسی‌ها و نقش‌ها';

CREATE INDEX "idx_permission_role_permission_id" ON "permission_role"("permission_id");
CREATE INDEX "idx_permission_role_role_id" ON "permission_role"("role_id");


-- =====================================================
-- 2. VENDOR MANAGEMENT TABLES
-- =====================================================

-- Vendors Table
CREATE TABLE IF NOT EXISTS "vendors" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "shop_name" VARCHAR(255) NOT NULL,
    "shop_slug" VARCHAR(255) UNIQUE NOT NULL,
    "shop_description" TEXT,
    "shop_logo" VARCHAR(500),
    "shop_banner" VARCHAR(500),
    "legal_name" VARCHAR(255),
    "registration_number" VARCHAR(50),
    "economic_code" VARCHAR(50),
    "national_id" VARCHAR(10),
    "shahkar_verified" BOOLEAN DEFAULT FALSE,
    "shahkar_verification_date" TIMESTAMP,
    "status" VARCHAR(50) DEFAULT 'pending',
    "commission_rate" DECIMAL(5, 2) DEFAULT 0.00,
    "rating" DECIMAL(3, 2) DEFAULT 0.00,
    "total_sales" DECIMAL(15, 2) DEFAULT 0.00,
    "total_orders" INTEGER DEFAULT 0,
    "working_hours" JSONB,
    "is_featured" BOOLEAN DEFAULT FALSE,
    "approval_date" TIMESTAMP,
    "approved_by" BIGINT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "deleted_at" TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("approved_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "vendors"."user_id" IS 'شناسه کاربر فروشنده';
COMMENT ON COLUMN "vendors"."shop_name" IS 'نام فروشگاه';
COMMENT ON COLUMN "vendors"."shop_slug" IS 'اسلاگ فروشگاه';
COMMENT ON COLUMN "vendors"."shop_description" IS 'توضیحات فروشگاه';
COMMENT ON COLUMN "vendors"."shop_logo" IS 'لوگوی فروشگاه';
COMMENT ON COLUMN "vendors"."shop_banner" IS 'بنر فروشگاه';
COMMENT ON COLUMN "vendors"."legal_name" IS 'نام قانونی';
COMMENT ON COLUMN "vendors"."registration_number" IS 'شماره ثبت';
COMMENT ON COLUMN "vendors"."economic_code" IS 'کد اقتصادی';
COMMENT ON COLUMN "vendors"."national_id" IS 'شناسه ملی';
COMMENT ON COLUMN "vendors"."shahkar_verified" IS 'تایید شاهکار';
COMMENT ON COLUMN "vendors"."shahkar_verification_date" IS 'تاریخ تایید شاهکار';
COMMENT ON COLUMN "vendors"."status" IS 'وضعیت: pending, approved, rejected, suspended, blocked';
COMMENT ON COLUMN "vendors"."commission_rate" IS 'نرخ کارمزد';
COMMENT ON COLUMN "vendors"."rating" IS 'امتیاز فروشنده';
COMMENT ON COLUMN "vendors"."total_sales" IS 'کل فروش';
COMMENT ON COLUMN "vendors"."total_orders" IS 'تعداد کل سفارشات';
COMMENT ON COLUMN "vendors"."working_hours" IS 'ساعات کاری: {monday: {open: 09:00, close: 18:00}}';
COMMENT ON COLUMN "vendors"."is_featured" IS 'آیا ویژه است';
COMMENT ON COLUMN "vendors"."approval_date" IS 'تاریخ تایید';
COMMENT ON COLUMN "vendors"."approved_by" IS 'تایید شده توسط';

CREATE UNIQUE INDEX "idx_vendors_user_id" ON "vendors"("user_id");
CREATE INDEX "idx_vendors_shop_slug" ON "vendors"("shop_slug");
CREATE INDEX "idx_vendors_status" ON "vendors"("status");
CREATE INDEX "idx_vendors_deleted_at" ON "vendors"("deleted_at");


-- Vendor Working Places Table
CREATE TABLE IF NOT EXISTS "vendor_working_places" (
    "id" BIGSERIAL NOT NULL,
    "vendor_id" BIGINT NOT NULL,
    "name" VARCHAR(255),
    "province_id" BIGINT NOT NULL,
    "city_id" BIGINT NOT NULL,
    "address" TEXT NOT NULL,
    "postal_code" VARCHAR(10),
    "phone" VARCHAR(20),
    "is_main" BOOLEAN DEFAULT FALSE,
    "latitude" DECIMAL(10, 8),
    "longitude" DECIMAL(11, 8),
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("vendor_id") REFERENCES "vendors"("id") ON DELETE CASCADE,
    FOREIGN KEY("province_id") REFERENCES "provinces"("id") ON DELETE RESTRICT,
    FOREIGN KEY("city_id") REFERENCES "cities"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "vendor_working_places"."vendor_id" IS 'شناسه فروشنده';
COMMENT ON COLUMN "vendor_working_places"."name" IS 'نام محل کار';
COMMENT ON COLUMN "vendor_working_places"."province_id" IS 'شناسه استان';
COMMENT ON COLUMN "vendor_working_places"."city_id" IS 'شناسه شهر';
COMMENT ON COLUMN "vendor_working_places"."address" IS 'آدرس';
COMMENT ON COLUMN "vendor_working_places"."postal_code" IS 'کد پستی';
COMMENT ON COLUMN "vendor_working_places"."phone" IS 'تلفن';
COMMENT ON COLUMN "vendor_working_places"."is_main" IS 'آیا محل اصلی است';
COMMENT ON COLUMN "vendor_working_places"."latitude" IS 'عرض جغرافیایی';
COMMENT ON COLUMN "vendor_working_places"."longitude" IS 'طول جغرافیایی';

CREATE INDEX "idx_vendor_working_places_vendor_id" ON "vendor_working_places"("vendor_id");


-- Vendor Finances Table
CREATE TABLE IF NOT EXISTS "vendor_finances" (
    "id" BIGSERIAL NOT NULL,
    "vendor_id" BIGINT NOT NULL,
    "transaction_type" VARCHAR(50) NOT NULL,
    "amount" DECIMAL(15, 2) NOT NULL,
    "balance" DECIMAL(15, 2) NOT NULL,
    "reference_id" BIGINT,
    "reference_type" VARCHAR(100),
    "description" TEXT,
    "status" VARCHAR(50) DEFAULT 'pending',
    "settlement_date" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("vendor_id") REFERENCES "vendors"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "vendor_finances"."vendor_id" IS 'شناسه فروشنده';
COMMENT ON COLUMN "vendor_finances"."transaction_type" IS 'نوع تراکنش: sale, commission, settlement, debt, credit';
COMMENT ON COLUMN "vendor_finances"."amount" IS 'مبلغ';
COMMENT ON COLUMN "vendor_finances"."balance" IS 'موجودی جاری';
COMMENT ON COLUMN "vendor_finances"."reference_id" IS 'شناسه مرجع (سفارش یا غیره)';
COMMENT ON COLUMN "vendor_finances"."reference_type" IS 'نوع مرجع (polymorphic)';
COMMENT ON COLUMN "vendor_finances"."description" IS 'توضیحات';
COMMENT ON COLUMN "vendor_finances"."status" IS 'وضعیت: pending, completed, cancelled';
COMMENT ON COLUMN "vendor_finances"."settlement_date" IS 'تاریخ تسویه';

CREATE INDEX "idx_vendor_finances_vendor_id" ON "vendor_finances"("vendor_id");
CREATE INDEX "idx_vendor_finances_transaction_type" ON "vendor_finances"("transaction_type");
CREATE INDEX "idx_vendor_finances_reference" ON "vendor_finances"("reference_type", "reference_id");


-- Vendor Ratings Table
CREATE TABLE IF NOT EXISTS "vendor_ratings" (
    "id" BIGSERIAL NOT NULL,
    "vendor_id" BIGINT NOT NULL,
    "order_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "shipping_rating" INTEGER CHECK ("shipping_rating" >= 1 AND "shipping_rating" <= 5),
    "sales_rating" INTEGER CHECK ("sales_rating" >= 1 AND "sales_rating" <= 5),
    "overall_rating" DECIMAL(3, 2),
    "comment" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("vendor_id") REFERENCES "vendors"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "vendor_ratings"."vendor_id" IS 'شناسه فروشنده';
COMMENT ON COLUMN "vendor_ratings"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "vendor_ratings"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "vendor_ratings"."shipping_rating" IS 'امتیاز ارسال (1-5)';
COMMENT ON COLUMN "vendor_ratings"."sales_rating" IS 'امتیاز فروش (1-5)';
COMMENT ON COLUMN "vendor_ratings"."overall_rating" IS 'امتیاز کلی';
COMMENT ON COLUMN "vendor_ratings"."comment" IS 'نظر کاربر';

CREATE INDEX "idx_vendor_ratings_vendor_id" ON "vendor_ratings"("vendor_id");
CREATE INDEX "idx_vendor_ratings_user_id" ON "vendor_ratings"("user_id");
CREATE INDEX "idx_vendor_ratings_order_id" ON "vendor_ratings"("order_id");


-- =====================================================
-- 3. PRODUCT MANAGEMENT TABLES
-- =====================================================

-- Brands Table
CREATE TABLE IF NOT EXISTS "brands" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "slug" VARCHAR(255) UNIQUE NOT NULL,
    "logo" VARCHAR(500),
    "description" TEXT,
    "website_url" VARCHAR(500),
    "is_active" BOOLEAN DEFAULT TRUE,
    "meta_title" VARCHAR(255),
    "meta_description" TEXT,
    "meta_keywords" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "brands"."name" IS 'نام برند';
COMMENT ON COLUMN "brands"."slug" IS 'اسلاگ برند';
COMMENT ON COLUMN "brands"."logo" IS 'لوگوی برند';
COMMENT ON COLUMN "brands"."description" IS 'توضیحات برند';
COMMENT ON COLUMN "brands"."website_url" IS 'آدرس وبسایت';
COMMENT ON COLUMN "brands"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "brands"."meta_title" IS 'عنوان متا';
COMMENT ON COLUMN "brands"."meta_description" IS 'توضیحات متا';
COMMENT ON COLUMN "brands"."meta_keywords" IS 'کلمات کلیدی متا';

CREATE INDEX "idx_brands_slug" ON "brands"("slug");
CREATE INDEX "idx_brands_is_active" ON "brands"("is_active");


-- Product Categories Table
CREATE TABLE IF NOT EXISTS "product_categories" (
    "id" BIGSERIAL NOT NULL,
    "parent_id" BIGINT,
    "name" VARCHAR(255) NOT NULL,
    "slug" VARCHAR(255) UNIQUE NOT NULL,
    "description" TEXT,
    "image" VARCHAR(500),
    "icon" VARCHAR(255),
    "order" INTEGER DEFAULT 0,
    "is_active" BOOLEAN DEFAULT TRUE,
    "meta_title" VARCHAR(255),
    "meta_description" TEXT,
    "meta_keywords" TEXT,
    "seo_schema" JSONB,
    "canonical_url" VARCHAR(500),
    "noindex" BOOLEAN DEFAULT FALSE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("parent_id") REFERENCES "product_categories"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "product_categories"."parent_id" IS 'شناسه دسته والد';
COMMENT ON COLUMN "product_categories"."name" IS 'نام دسته';
COMMENT ON COLUMN "product_categories"."slug" IS 'اسلاگ دسته';
COMMENT ON COLUMN "product_categories"."description" IS 'توضیحات';
COMMENT ON COLUMN "product_categories"."image" IS 'تصویر دسته';
COMMENT ON COLUMN "product_categories"."icon" IS 'آیکون دسته';
COMMENT ON COLUMN "product_categories"."order" IS 'ترتیب نمایش';
COMMENT ON COLUMN "product_categories"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "product_categories"."meta_title" IS 'عنوان متا';
COMMENT ON COLUMN "product_categories"."meta_description" IS 'توضیحات متا';
COMMENT ON COLUMN "product_categories"."meta_keywords" IS 'کلمات کلیدی متا';
COMMENT ON COLUMN "product_categories"."seo_schema" IS 'اسکیمای سئو';
COMMENT ON COLUMN "product_categories"."canonical_url" IS 'آدرس کانونیکال';
COMMENT ON COLUMN "product_categories"."noindex" IS 'عدم ایندکس شدن';

CREATE INDEX "idx_product_categories_parent_id" ON "product_categories"("parent_id");
CREATE INDEX "idx_product_categories_slug" ON "product_categories"("slug");
CREATE INDEX "idx_product_categories_is_active" ON "product_categories"("is_active");


-- Product Attributes Table
CREATE TABLE IF NOT EXISTS "product_attributes" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "slug" VARCHAR(255) UNIQUE NOT NULL,
    "type" VARCHAR(50),
    "is_filterable" BOOLEAN DEFAULT TRUE,
    "is_variation" BOOLEAN DEFAULT FALSE,
    "order" INTEGER DEFAULT 0,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "product_attributes"."name" IS 'نام ویژگی';
COMMENT ON COLUMN "product_attributes"."slug" IS 'اسلاگ ویژگی';
COMMENT ON COLUMN "product_attributes"."type" IS 'نوع: color, size, material';
COMMENT ON COLUMN "product_attributes"."is_filterable" IS 'قابل فیلتر کردن';
COMMENT ON COLUMN "product_attributes"."is_variation" IS 'ایجاد تنوع';
COMMENT ON COLUMN "product_attributes"."order" IS 'ترتیب نمایش';

CREATE INDEX "idx_product_attributes_slug" ON "product_attributes"("slug");
CREATE INDEX "idx_product_attributes_is_filterable" ON "product_attributes"("is_filterable");


-- Product Labels Table
CREATE TABLE IF NOT EXISTS "product_labels" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(100) NOT NULL,
    "slug" VARCHAR(100) UNIQUE NOT NULL,
    "color" VARCHAR(20),
    "background_color" VARCHAR(20),
    "icon" VARCHAR(255),
    "is_active" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "product_labels"."name" IS 'نام برچسب';
COMMENT ON COLUMN "product_labels"."slug" IS 'اسلاگ برچسب';
COMMENT ON COLUMN "product_labels"."color" IS 'رنگ متن';
COMMENT ON COLUMN "product_labels"."background_color" IS 'رنگ پس‌زمینه';
COMMENT ON COLUMN "product_labels"."icon" IS 'آیکون';
COMMENT ON COLUMN "product_labels"."is_active" IS 'وضعیت فعال';

CREATE INDEX "idx_product_labels_slug" ON "product_labels"("slug");


-- Products Table
CREATE TABLE IF NOT EXISTS "products" (
    "id" BIGSERIAL NOT NULL,
    "vendor_id" BIGINT NOT NULL,
    "brand_id" BIGINT,
    "name" VARCHAR(500) NOT NULL,
    "slug" VARCHAR(500) UNIQUE NOT NULL,
    "sku" VARCHAR(100) UNIQUE,
    "product_type" VARCHAR(50) DEFAULT 'simple',
    "short_description" TEXT,
    "description" TEXT,
    "status" VARCHAR(50) DEFAULT 'draft',
    "featured_image" VARCHAR(500),
    "price" DECIMAL(15, 2) DEFAULT 0.00,
    "installment_price" DECIMAL(15, 2),
    "compare_price" DECIMAL(15, 2),
    "cost_price" DECIMAL(15, 2),
    "is_featured" BOOLEAN DEFAULT FALSE,
    "is_new" BOOLEAN DEFAULT FALSE,
    "preparation_time" INTEGER DEFAULT 0,
    "min_order_quantity" INTEGER DEFAULT 1,
    "max_order_quantity" INTEGER,
    "weight" DECIMAL(10, 2),
    "length" DECIMAL(10, 2),
    "width" DECIMAL(10, 2),
    "height" DECIMAL(10, 2),
    "ai_comment_summary" TEXT,
    "views_count" INTEGER DEFAULT 0,
    "sales_count" INTEGER DEFAULT 0,
    "rating_average" DECIMAL(3, 2) DEFAULT 0.00,
    "rating_count" INTEGER DEFAULT 0,
    "meta_title" VARCHAR(255),
    "meta_description" TEXT,
    "meta_keywords" TEXT,
    "seo_schema" JSONB,
    "canonical_url" VARCHAR(500),
    "noindex" BOOLEAN DEFAULT FALSE,
    "stock_quantity" INTEGER DEFAULT 0,
    "approved_at" TIMESTAMP,
    "approved_by" BIGINT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "deleted_at" TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("vendor_id") REFERENCES "vendors"("id") ON DELETE CASCADE,
    FOREIGN KEY("brand_id") REFERENCES "brands"("id") ON DELETE SET NULL,
    FOREIGN KEY("approved_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "products"."vendor_id" IS 'شناسه فروشنده';
COMMENT ON COLUMN "products"."brand_id" IS 'شناسه برند';
COMMENT ON COLUMN "products"."name" IS 'نام محصول';
COMMENT ON COLUMN "products"."slug" IS 'اسلاگ محصول';
COMMENT ON COLUMN "products"."sku" IS 'کد محصول';
COMMENT ON COLUMN "products"."product_type" IS 'نوع محصول: simple, variable';
COMMENT ON COLUMN "products"."short_description" IS 'توضیحات کوتاه';
COMMENT ON COLUMN "products"."description" IS 'توضیحات کامل';
COMMENT ON COLUMN "products"."status" IS 'وضعیت: draft, published, out_of_stock, discontinued';
COMMENT ON COLUMN "products"."featured_image" IS 'تصویر شاخص';
COMMENT ON COLUMN "products"."price" IS 'قیمت';
COMMENT ON COLUMN "products"."installment_price" IS 'قیمت اقساطی';
COMMENT ON COLUMN "products"."compare_price" IS 'قیمت قبل از تخفیف';
COMMENT ON COLUMN "products"."cost_price" IS 'قیمت تمام شده';
COMMENT ON COLUMN "products"."stock_quantity" IS 'مقدار موجودی انبار';
COMMENT ON COLUMN "products"."is_featured" IS 'محصول ویژه';
COMMENT ON COLUMN "products"."is_new" IS 'محصول جدید';
COMMENT ON COLUMN "products"."preparation_time" IS 'زمان آماده‌سازی (روز)';
COMMENT ON COLUMN "products"."min_order_quantity" IS 'حداقل تعداد سفارش';
COMMENT ON COLUMN "products"."max_order_quantity" IS 'حداکثر تعداد سفارش';
COMMENT ON COLUMN "products"."weight" IS 'وزن (کیلوگرم)';
COMMENT ON COLUMN "products"."length" IS 'طول (سانتی‌متر)';
COMMENT ON COLUMN "products"."width" IS 'عرض (سانتی‌متر)';
COMMENT ON COLUMN "products"."height" IS 'ارتفاع (سانتی‌متر)';
COMMENT ON COLUMN "products"."ai_comment_summary" IS 'خلاصه نظرات با هوش مصنوعی';
COMMENT ON COLUMN "products"."views_count" IS 'تعداد بازدید';
COMMENT ON COLUMN "products"."sales_count" IS 'تعداد فروش';
COMMENT ON COLUMN "products"."rating_average" IS 'میانگین امتیاز';
COMMENT ON COLUMN "products"."rating_count" IS 'تعداد امتیازها';
COMMENT ON COLUMN "products"."meta_title" IS 'عنوان متا';
COMMENT ON COLUMN "products"."meta_description" IS 'توضیحات متا';
COMMENT ON COLUMN "products"."meta_keywords" IS 'کلمات کلیدی متا';
COMMENT ON COLUMN "products"."seo_schema" IS 'اسکیمای سئو';
COMMENT ON COLUMN "products"."canonical_url" IS 'آدرس کانونیکال';
COMMENT ON COLUMN "products"."noindex" IS 'عدم ایندکس شدن';
COMMENT ON COLUMN "products"."approved_at" IS 'تاریخ تایید';
COMMENT ON COLUMN "products"."approved_by" IS 'تایید شده توسط';

CREATE INDEX "idx_products_vendor_id" ON "products"("vendor_id");
CREATE INDEX "idx_products_brand_id" ON "products"("brand_id");
CREATE INDEX "idx_products_slug" ON "products"("slug");
CREATE INDEX "idx_products_sku" ON "products"("sku");
CREATE INDEX "idx_products_status" ON "products"("status");
CREATE INDEX "idx_products_stock_quantity" ON "products"("stock_quantity");
CREATE INDEX "idx_products_deleted_at" ON "products"("deleted_at");


-- Product Category Pivot Table
CREATE TABLE IF NOT EXISTS "category_product" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "product_category_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_category_id") REFERENCES "product_categories"("id") ON DELETE CASCADE,
    UNIQUE("product_id", "product_category_id")
);

COMMENT ON TABLE "category_product" IS 'جدول رابطه محصولات و دسته‌بندی‌ها';

CREATE INDEX "idx_category_product_product_id" ON "category_product"("product_id");
CREATE INDEX "idx_category_product_category_id" ON "category_product"("product_category_id");


-- Product Label Pivot Table
CREATE TABLE IF NOT EXISTS "product_label_product" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "product_label_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_label_id") REFERENCES "product_labels"("id") ON DELETE CASCADE,
    UNIQUE("product_id", "product_label_id")
);

COMMENT ON TABLE "product_label_product" IS 'جدول رابطه محصولات و برچسب‌ها';

CREATE INDEX "idx_product_label_product_product_id" ON "product_label_product"("product_id");
CREATE INDEX "idx_product_label_product_label_id" ON "product_label_product"("product_label_id");


-- Product Variants Table
CREATE TABLE IF NOT EXISTS "product_variants" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "sku" VARCHAR(100) UNIQUE NOT NULL,
    "name" VARCHAR(255),
    "price" DECIMAL(15, 2) NOT NULL,
    "compare_price" DECIMAL(15, 2),
    "stock_quantity" INTEGER DEFAULT 0,
    "low_stock_threshold" INTEGER DEFAULT 5,
    "image" VARCHAR(500),
    "attribute_values" JSONB,
    "is_default" BOOLEAN DEFAULT FALSE,
    "status" VARCHAR(50) DEFAULT 'active',
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "product_variants"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "product_variants"."sku" IS 'کد تنوع';
COMMENT ON COLUMN "product_variants"."name" IS 'نام تنوع';
COMMENT ON COLUMN "product_variants"."price" IS 'قیمت';
COMMENT ON COLUMN "product_variants"."compare_price" IS 'قیمت قبل از تخفیف';
COMMENT ON COLUMN "product_variants"."stock_quantity" IS 'موجودی انبار';
COMMENT ON COLUMN "product_variants"."low_stock_threshold" IS 'آستانه موجودی کم';
COMMENT ON COLUMN "product_variants"."image" IS 'تصویر تنوع';
COMMENT ON COLUMN "product_variants"."attribute_values" IS 'مقادیر ویژگی‌ها: {color: red, size: L}';
COMMENT ON COLUMN "product_variants"."is_default" IS 'آیا پیش‌فرض است';
COMMENT ON COLUMN "product_variants"."status" IS 'وضعیت: active, inactive, out_of_stock';

CREATE INDEX "idx_product_variants_product_id" ON "product_variants"("product_id");
CREATE INDEX "idx_product_variants_sku" ON "product_variants"("sku");
CREATE INDEX "idx_product_variants_status" ON "product_variants"("status");


-- Product Images Table
CREATE TABLE IF NOT EXISTS "product_images" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "image_path" VARCHAR(500) NOT NULL,
    "alt_text" VARCHAR(255),
    "title" VARCHAR(255),
    "order" INTEGER DEFAULT 0,
    "is_featured" BOOLEAN DEFAULT FALSE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "product_images"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "product_images"."image_path" IS 'مسیر تصویر';
COMMENT ON COLUMN "product_images"."alt_text" IS 'متن جایگزین';
COMMENT ON COLUMN "product_images"."title" IS 'عنوان تصویر';
COMMENT ON COLUMN "product_images"."order" IS 'ترتیب نمایش';
COMMENT ON COLUMN "product_images"."is_featured" IS 'تصویر شاخص';

CREATE INDEX "idx_product_images_product_id" ON "product_images"("product_id");


-- Product Attribute Values Table
CREATE TABLE IF NOT EXISTS "product_attribute_values" (
    "id" BIGSERIAL NOT NULL,
    "product_attribute_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "value" VARCHAR(255) NOT NULL,
    "sku_suffix" VARCHAR(50),
    "price_adjustment" DECIMAL(15, 2) DEFAULT 0.00,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_attribute_id") REFERENCES "product_attributes"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "product_attribute_values"."product_attribute_id" IS 'شناسه ویژگی محصول';
COMMENT ON COLUMN "product_attribute_values"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "product_attribute_values"."value" IS 'مقدار ویژگی';
COMMENT ON COLUMN "product_attribute_values"."sku_suffix" IS 'پسوند SKU برای تنوع';
COMMENT ON COLUMN "product_attribute_values"."price_adjustment" IS 'تعدیل قیمت';

CREATE INDEX "idx_product_attribute_values_product_id" ON "product_attribute_values"("product_id");
CREATE INDEX "idx_product_attribute_values_attribute_id" ON "product_attribute_values"("product_attribute_id");


-- Product Discounts Table
CREATE TABLE IF NOT EXISTS "product_discounts" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "discount_type" VARCHAR(50) NOT NULL,
    "discount_value" DECIMAL(15, 2) NOT NULL,
    "start_date" TIMESTAMP,
    "end_date" TIMESTAMP,
    "min_quantity" INTEGER DEFAULT 1,
    "user_group_id" BIGINT,
    "is_active" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_group_id") REFERENCES "user_groups"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "product_discounts"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "product_discounts"."discount_type" IS 'نوع تخفیف: percentage, fixed';
COMMENT ON COLUMN "product_discounts"."discount_value" IS 'مقدار تخفیف';
COMMENT ON COLUMN "product_discounts"."start_date" IS 'تاریخ شروع';
COMMENT ON COLUMN "product_discounts"."end_date" IS 'تاریخ پایان';
COMMENT ON COLUMN "product_discounts"."min_quantity" IS 'حداقل تعداد';
COMMENT ON COLUMN "product_discounts"."user_group_id" IS 'گروه کاربری خاص';
COMMENT ON COLUMN "product_discounts"."is_active" IS 'وضعیت فعال';

CREATE INDEX "idx_product_discounts_product_id" ON "product_discounts"("product_id");
CREATE INDEX "idx_product_discounts_user_group_id" ON "product_discounts"("user_group_id");
CREATE INDEX "idx_product_discounts_dates" ON "product_discounts"("start_date", "end_date");


-- Price History Table
CREATE TABLE IF NOT EXISTS "price_histories" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "product_variant_id" BIGINT,
    "old_price" DECIMAL(15, 2) NOT NULL,
    "new_price" DECIMAL(15, 2) NOT NULL,
    "change_percentage" DECIMAL(5, 2),
    "changed_by" BIGINT,
    "change_reason" VARCHAR(255),
    "flagged_as_suspicious" BOOLEAN DEFAULT FALSE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_variant_id") REFERENCES "product_variants"("id") ON DELETE CASCADE,
    FOREIGN KEY("changed_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "price_histories"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "price_histories"."product_variant_id" IS 'شناسه تنوع محصول';
COMMENT ON COLUMN "price_histories"."old_price" IS 'قیمت قبلی';
COMMENT ON COLUMN "price_histories"."new_price" IS 'قیمت جدید';
COMMENT ON COLUMN "price_histories"."change_percentage" IS 'درصد تغییر';
COMMENT ON COLUMN "price_histories"."changed_by" IS 'تغییر داده شده توسط';
COMMENT ON COLUMN "price_histories"."change_reason" IS 'دلیل تغییر';
COMMENT ON COLUMN "price_histories"."flagged_as_suspicious" IS 'علامت‌گذاری به عنوان مشکوک';

CREATE INDEX "idx_price_histories_product_id" ON "price_histories"("product_id");
CREATE INDEX "idx_price_histories_variant_id" ON "price_histories"("product_variant_id");
CREATE INDEX "idx_price_histories_created_at" ON "price_histories"("created_at");


-- Stock History Table
CREATE TABLE IF NOT EXISTS "stock_histories" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "product_variant_id" BIGINT,
    "old_stock" INTEGER NOT NULL,
    "new_stock" INTEGER NOT NULL,
    "stock_change" INTEGER NOT NULL,
    "change_type" VARCHAR(50) NOT NULL,
    "reference_id" BIGINT,
    "reference_type" VARCHAR(100),
    "changed_by" BIGINT,
    "notes" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_variant_id") REFERENCES "product_variants"("id") ON DELETE CASCADE,
    FOREIGN KEY("changed_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "stock_histories"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "stock_histories"."product_variant_id" IS 'شناسه تنوع محصول';
COMMENT ON COLUMN "stock_histories"."old_stock" IS 'موجودی قبلی';
COMMENT ON COLUMN "stock_histories"."new_stock" IS 'موجودی جدید';
COMMENT ON COLUMN "stock_histories"."stock_change" IS 'تغییر موجودی (+/-)';
COMMENT ON COLUMN "stock_histories"."change_type" IS 'نوع تغییر: manual, sale, return, import, adjustment';
COMMENT ON COLUMN "stock_histories"."reference_id" IS 'شناسه مرجع';
COMMENT ON COLUMN "stock_histories"."reference_type" IS 'نوع مرجع';
COMMENT ON COLUMN "stock_histories"."changed_by" IS 'تغییر داده شده توسط';
COMMENT ON COLUMN "stock_histories"."notes" IS 'یادداشت‌ها';

CREATE INDEX "idx_stock_histories_product_id" ON "stock_histories"("product_id");
CREATE INDEX "idx_stock_histories_variant_id" ON "stock_histories"("product_variant_id");
CREATE INDEX "idx_stock_histories_created_at" ON "stock_histories"("created_at");
CREATE INDEX "idx_stock_histories_change_type" ON "stock_histories"("change_type");


-- Price Alert Subscriptions Table
CREATE TABLE IF NOT EXISTS "price_alert_subscriptions" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "target_price" DECIMAL(15, 2),
    "alert_type" VARCHAR(50) NOT NULL,
    "is_active" BOOLEAN DEFAULT TRUE,
    "notified_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "price_alert_subscriptions"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "price_alert_subscriptions"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "price_alert_subscriptions"."target_price" IS 'قیمت هدف';
COMMENT ON COLUMN "price_alert_subscriptions"."alert_type" IS 'نوع هشدار: price_drop, stock_available, special_discount';
COMMENT ON COLUMN "price_alert_subscriptions"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "price_alert_subscriptions"."notified_at" IS 'تاریخ اطلاع‌رسانی';

CREATE INDEX "idx_price_alert_subscriptions_user_id" ON "price_alert_subscriptions"("user_id");
CREATE INDEX "idx_price_alert_subscriptions_product_id" ON "price_alert_subscriptions"("product_id");
CREATE INDEX "idx_price_alert_subscriptions_is_active" ON "price_alert_subscriptions"("is_active");


-- =====================================================
-- 4. ORDER MANAGEMENT TABLES
-- =====================================================

-- Orders Table
CREATE TABLE IF NOT EXISTS "orders" (
    "id" BIGSERIAL NOT NULL,
    "order_number" VARCHAR(50) UNIQUE NOT NULL,
    "user_id" BIGINT NOT NULL,
    "vendor_id" BIGINT,
    "payment_method" VARCHAR(50),
    "payment_status" VARCHAR(50) DEFAULT 'pending',
    "order_status" VARCHAR(50) DEFAULT 'pending',
    "subtotal" DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    "discount_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "tax_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "shipping_cost" DECIMAL(15, 2) DEFAULT 0.00,
    "total_amount" DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    "currency" VARCHAR(10) DEFAULT 'IRR',
    "notes" TEXT,
    "customer_notes" TEXT,
    "admin_notes" TEXT,
    "shipping_address_id" BIGINT,
    "billing_address_id" BIGINT,
    "shipped_at" TIMESTAMP,
    "delivered_at" TIMESTAMP,
    "cancelled_at" TIMESTAMP,
    "cancellation_reason" TEXT,
    "tracking_number" VARCHAR(100),
    "postal_barcode" VARCHAR(100),
    "ip_address" VARCHAR(45),
    "user_agent" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE RESTRICT,
    FOREIGN KEY("vendor_id") REFERENCES "vendors"("id") ON DELETE SET NULL,
    FOREIGN KEY("shipping_address_id") REFERENCES "user_addresses"("id") ON DELETE SET NULL,
    FOREIGN KEY("billing_address_id") REFERENCES "user_addresses"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "orders"."order_number" IS 'شماره سفارش';
COMMENT ON COLUMN "orders"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "orders"."vendor_id" IS 'شناسه فروشنده (برای تقسیم سفارش چند فروشنده‌ای)';
COMMENT ON COLUMN "orders"."payment_method" IS 'روش پرداخت: online, cash, installment';
COMMENT ON COLUMN "orders"."payment_status" IS 'وضعیت پرداخت: pending, paid, failed, refunded, partial';
COMMENT ON COLUMN "orders"."order_status" IS 'وضعیت سفارش: pending, processing, shipped, delivered, cancelled, returned';
COMMENT ON COLUMN "orders"."subtotal" IS 'جمع فرعی';
COMMENT ON COLUMN "orders"."discount_amount" IS 'مبلغ تخفیف';
COMMENT ON COLUMN "orders"."tax_amount" IS 'مبلغ مالیات';
COMMENT ON COLUMN "orders"."shipping_cost" IS 'هزینه ارسال';
COMMENT ON COLUMN "orders"."total_amount" IS 'مبلغ کل';
COMMENT ON COLUMN "orders"."currency" IS 'واحد پول';
COMMENT ON COLUMN "orders"."notes" IS 'یادداشت‌ها';
COMMENT ON COLUMN "orders"."customer_notes" IS 'یادداشت مشتری';
COMMENT ON COLUMN "orders"."admin_notes" IS 'یادداشت مدیر';
COMMENT ON COLUMN "orders"."shipping_address_id" IS 'شناسه آدرس ارسال';
COMMENT ON COLUMN "orders"."billing_address_id" IS 'شناسه آدرس صورتحساب';
COMMENT ON COLUMN "orders"."shipped_at" IS 'تاریخ ارسال';
COMMENT ON COLUMN "orders"."delivered_at" IS 'تاریخ تحویل';
COMMENT ON COLUMN "orders"."cancelled_at" IS 'تاریخ لغو';
COMMENT ON COLUMN "orders"."cancellation_reason" IS 'دلیل لغو';
COMMENT ON COLUMN "orders"."tracking_number" IS 'شماره پیگیری';
COMMENT ON COLUMN "orders"."postal_barcode" IS 'بارکد پستی';
COMMENT ON COLUMN "orders"."ip_address" IS 'آدرس IP';
COMMENT ON COLUMN "orders"."user_agent" IS 'User Agent مرورگر';

CREATE INDEX "idx_orders_order_number" ON "orders"("order_number");
CREATE INDEX "idx_orders_user_id" ON "orders"("user_id");
CREATE INDEX "idx_orders_vendor_id" ON "orders"("vendor_id");
CREATE INDEX "idx_orders_payment_status" ON "orders"("payment_status");
CREATE INDEX "idx_orders_order_status" ON "orders"("order_status");
CREATE INDEX "idx_orders_created_at" ON "orders"("created_at");


-- Order Items Table
CREATE TABLE IF NOT EXISTS "order_items" (
    "id" BIGSERIAL NOT NULL,
    "order_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "product_variant_id" BIGINT,
    "vendor_id" BIGINT NOT NULL,
    "product_name" VARCHAR(500) NOT NULL,
    "product_sku" VARCHAR(100),
    "quantity" INTEGER NOT NULL DEFAULT 1,
    "unit_price" DECIMAL(15, 2) NOT NULL,
    "discount_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "tax_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "total_price" DECIMAL(15, 2) NOT NULL,
    "attributes" JSONB,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE RESTRICT,
    FOREIGN KEY("product_variant_id") REFERENCES "product_variants"("id") ON DELETE SET NULL,
    FOREIGN KEY("vendor_id") REFERENCES "vendors"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "order_items"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "order_items"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "order_items"."product_variant_id" IS 'شناسه تنوع محصول';
COMMENT ON COLUMN "order_items"."vendor_id" IS 'شناسه فروشنده';
COMMENT ON COLUMN "order_items"."product_name" IS 'نام محصول (اسنپ‌شات)';
COMMENT ON COLUMN "order_items"."product_sku" IS 'کد محصول';
COMMENT ON COLUMN "order_items"."quantity" IS 'تعداد';
COMMENT ON COLUMN "order_items"."unit_price" IS 'قیمت واحد';
COMMENT ON COLUMN "order_items"."discount_amount" IS 'مبلغ تخفیف';
COMMENT ON COLUMN "order_items"."tax_amount" IS 'مبلغ مالیات';
COMMENT ON COLUMN "order_items"."total_price" IS 'قیمت کل';
COMMENT ON COLUMN "order_items"."attributes" IS 'ویژگی‌های تنوع (اسنپ‌شات)';

CREATE INDEX "idx_order_items_order_id" ON "order_items"("order_id");
CREATE INDEX "idx_order_items_product_id" ON "order_items"("product_id");
CREATE INDEX "idx_order_items_vendor_id" ON "order_items"("vendor_id");


-- Order Status Histories Table
CREATE TABLE IF NOT EXISTS "order_status_histories" (
    "id" BIGSERIAL NOT NULL,
    "order_id" BIGINT NOT NULL,
    "old_status" VARCHAR(50),
    "new_status" VARCHAR(50) NOT NULL,
    "changed_by" BIGINT,
    "notes" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE CASCADE,
    FOREIGN KEY("changed_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "order_status_histories"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "order_status_histories"."old_status" IS 'وضعیت قبلی';
COMMENT ON COLUMN "order_status_histories"."new_status" IS 'وضعیت جدید';
COMMENT ON COLUMN "order_status_histories"."changed_by" IS 'تغییر داده شده توسط';
COMMENT ON COLUMN "order_status_histories"."notes" IS 'یادداشت‌ها';

CREATE INDEX "idx_order_status_histories_order_id" ON "order_status_histories"("order_id");


-- Order Returns Table
CREATE TABLE IF NOT EXISTS "order_returns" (
    "id" BIGSERIAL NOT NULL,
    "order_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "return_number" VARCHAR(50) UNIQUE NOT NULL,
    "reason" VARCHAR(100),
    "description" TEXT,
    "status" VARCHAR(50) DEFAULT 'requested',
    "refund_amount" DECIMAL(15, 2),
    "refund_method" VARCHAR(50),
    "images" JSONB,
    "approved_by" BIGINT,
    "approved_at" TIMESTAMP,
    "completed_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE RESTRICT,
    FOREIGN KEY("approved_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "order_returns"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "order_returns"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "order_returns"."return_number" IS 'شماره مرجوعی';
COMMENT ON COLUMN "order_returns"."reason" IS 'دلیل: defective, wrong_item, not_satisfied';
COMMENT ON COLUMN "order_returns"."description" IS 'توضیحات';
COMMENT ON COLUMN "order_returns"."status" IS 'وضعیت: requested, approved, rejected, completed';
COMMENT ON COLUMN "order_returns"."refund_amount" IS 'مبلغ بازگشتی';
COMMENT ON COLUMN "order_returns"."refund_method" IS 'روش بازگشت: original_payment, credit, exchange';
COMMENT ON COLUMN "order_returns"."images" IS 'تصاویر اثبات';
COMMENT ON COLUMN "order_returns"."approved_by" IS 'تایید شده توسط';
COMMENT ON COLUMN "order_returns"."approved_at" IS 'تاریخ تایید';
COMMENT ON COLUMN "order_returns"."completed_at" IS 'تاریخ تکمیل';

CREATE INDEX "idx_order_returns_order_id" ON "order_returns"("order_id");
CREATE INDEX "idx_order_returns_user_id" ON "order_returns"("user_id");
CREATE INDEX "idx_order_returns_return_number" ON "order_returns"("return_number");


-- Factors Table
CREATE TABLE IF NOT EXISTS "factors" (
    "id" BIGSERIAL NOT NULL,
    "order_id" BIGINT NOT NULL,
    "factor_number" VARCHAR(100) UNIQUE NOT NULL,
    "factor_type" VARCHAR(50) DEFAULT 'regular',
    "total_amount" DECIMAL(15, 2) NOT NULL,
    "paid_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "remaining_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "status" VARCHAR(50) DEFAULT 'pending',
    "issue_date" TIMESTAMP,
    "due_date" TIMESTAMP,
    "hamkaran_sync_status" VARCHAR(50) DEFAULT 'pending',
    "hamkaran_reference_id" VARCHAR(100),
    "hamkaran_factor_id" VARCHAR(100),
    "documents" JSONB,
    "notes" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "factors"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "factors"."factor_number" IS 'شماره فاکتور';
COMMENT ON COLUMN "factors"."factor_type" IS 'نوع فاکتور: regular, legal';
COMMENT ON COLUMN "factors"."total_amount" IS 'مبلغ کل';
COMMENT ON COLUMN "factors"."paid_amount" IS 'مبلغ پرداخت شده';
COMMENT ON COLUMN "factors"."remaining_amount" IS 'مبلغ باقیمانده';
COMMENT ON COLUMN "factors"."status" IS 'وضعیت: pending, paid, cancelled, refunded';
COMMENT ON COLUMN "factors"."issue_date" IS 'تاریخ صدور';
COMMENT ON COLUMN "factors"."due_date" IS 'تاریخ سررسید';
COMMENT ON COLUMN "factors"."hamkaran_sync_status" IS 'وضعیت همگام‌سازی با همکاران';
COMMENT ON COLUMN "factors"."hamkaran_reference_id" IS 'شناسه مرجع در همکاران';
COMMENT ON COLUMN "factors"."hamkaran_factor_id" IS 'شناسه فاکتور در همکاران';
COMMENT ON COLUMN "factors"."documents" IS 'اسناد';
COMMENT ON COLUMN "factors"."notes" IS 'یادداشت‌ها';

CREATE INDEX "idx_factors_order_id" ON "factors"("order_id");
CREATE INDEX "idx_factors_factor_number" ON "factors"("factor_number");
CREATE INDEX "idx_factors_factor_type" ON "factors"("factor_type");
CREATE INDEX "idx_factors_status" ON "factors"("status");
CREATE INDEX "idx_factors_issue_date" ON "factors"("issue_date");
CREATE INDEX "idx_factors_hamkaran_sync_status" ON "factors"("hamkaran_sync_status");


-- Order Return Items Table
CREATE TABLE IF NOT EXISTS "order_return_items" (
    "id" BIGSERIAL NOT NULL,
    "order_return_id" BIGINT NOT NULL,
    "order_item_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "quantity" INTEGER NOT NULL,
    "reason" VARCHAR(255),
    "condition" VARCHAR(50),
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("order_return_id") REFERENCES "order_returns"("id") ON DELETE CASCADE,
    FOREIGN KEY("order_item_id") REFERENCES "order_items"("id") ON DELETE RESTRICT,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "order_return_items"."order_return_id" IS 'شناسه مرجوعی';
COMMENT ON COLUMN "order_return_items"."order_item_id" IS 'شناسه آیتم سفارش';
COMMENT ON COLUMN "order_return_items"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "order_return_items"."quantity" IS 'تعداد';
COMMENT ON COLUMN "order_return_items"."reason" IS 'دلیل';
COMMENT ON COLUMN "order_return_items"."condition" IS 'وضعیت: unopened, opened, damaged';

CREATE INDEX "idx_order_return_items_order_return_id" ON "order_return_items"("order_return_id");
CREATE INDEX "idx_order_return_items_order_item_id" ON "order_return_items"("order_item_id");


-- =====================================================
-- 5. INSTALLMENT SYSTEM TABLES
-- =====================================================

-- Installment Plans Table
CREATE TABLE IF NOT EXISTS "installment_plans" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "duration_months" INTEGER NOT NULL,
    "down_payment_percentage" DECIMAL(5, 2) NOT NULL,
    "interest_rate" DECIMAL(5, 2) NOT NULL,
    "interest_calculation_type" VARCHAR(50) DEFAULT 'monthly',
    "late_fee_percentage" DECIMAL(5, 2),
    "late_fee_calculation_type" VARCHAR(50) DEFAULT 'daily',
    "min_purchase_amount" DECIMAL(15, 2),
    "max_purchase_amount" DECIMAL(15, 2),
    "early_settlement_discount" DECIMAL(5, 2) DEFAULT 0.00,
    "is_active" BOOLEAN DEFAULT TRUE,
    "terms_and_conditions" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "installment_plans"."name" IS 'نام طرح اقساطی';
COMMENT ON COLUMN "installment_plans"."description" IS 'توضیحات';
COMMENT ON COLUMN "installment_plans"."duration_months" IS 'مدت زمان (ماه)';
COMMENT ON COLUMN "installment_plans"."down_payment_percentage" IS 'درصد پیش‌پرداخت';
COMMENT ON COLUMN "installment_plans"."interest_rate" IS 'نرخ سود';
COMMENT ON COLUMN "installment_plans"."interest_calculation_type" IS 'نوع محاسبه سود: monthly, total';
COMMENT ON COLUMN "installment_plans"."late_fee_percentage" IS 'درصد جریمه دیرکرد';
COMMENT ON COLUMN "installment_plans"."late_fee_calculation_type" IS 'نوع محاسبه جریمه: daily, monthly';
COMMENT ON COLUMN "installment_plans"."min_purchase_amount" IS 'حداقل مبلغ خرید';
COMMENT ON COLUMN "installment_plans"."max_purchase_amount" IS 'حداکثر مبلغ خرید';
COMMENT ON COLUMN "installment_plans"."early_settlement_discount" IS 'تخفیف تسویه زودهنگام';
COMMENT ON COLUMN "installment_plans"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "installment_plans"."terms_and_conditions" IS 'شرایط و ضوابط';

CREATE INDEX "idx_installment_plans_is_active" ON "installment_plans"("is_active");


-- Installment Credits Table
CREATE TABLE IF NOT EXISTS "installment_credits" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "total_credit_limit" DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    "used_credit" DECIMAL(15, 2) DEFAULT 0.00,
    "available_credit" DECIMAL(15, 2) DEFAULT 0.00,
    "credit_status" VARCHAR(50) DEFAULT 'active',
    "national_code" VARCHAR(10),
    "verification_code" VARCHAR(100),
    "verification_status" VARCHAR(50) DEFAULT 'pending',
    "verification_date" TIMESTAMP,
    "verified_by" BIGINT,
    "documents" JSONB,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("verified_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "installment_credits"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "installment_credits"."total_credit_limit" IS 'سقف اعتبار کل';
COMMENT ON COLUMN "installment_credits"."used_credit" IS 'اعتبار مصرف شده';
COMMENT ON COLUMN "installment_credits"."available_credit" IS 'اعتبار موجود';
COMMENT ON COLUMN "installment_credits"."credit_status" IS 'وضعیت اعتبار: active, suspended, revoked';
COMMENT ON COLUMN "installment_credits"."national_code" IS 'کد ملی';
COMMENT ON COLUMN "installment_credits"."verification_code" IS 'کد تایید';
COMMENT ON COLUMN "installment_credits"."verification_status" IS 'وضعیت تایید: pending, approved, rejected';
COMMENT ON COLUMN "installment_credits"."verification_date" IS 'تاریخ تایید';
COMMENT ON COLUMN "installment_credits"."verified_by" IS 'تایید شده توسط';
COMMENT ON COLUMN "installment_credits"."documents" IS 'مدارک: کارت ملی، چک، قراردادها';

CREATE UNIQUE INDEX "idx_installment_credits_user_id" ON "installment_credits"("user_id");
CREATE INDEX "idx_installment_credits_credit_status" ON "installment_credits"("credit_status");


-- Installment Orders Table
CREATE TABLE IF NOT EXISTS "installment_orders" (
    "id" BIGSERIAL NOT NULL,
    "order_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "installment_plan_id" BIGINT NOT NULL,
    "installment_credit_id" BIGINT NOT NULL,
    "total_amount" DECIMAL(15, 2) NOT NULL,
    "down_payment" DECIMAL(15, 2) NOT NULL,
    "installment_amount" DECIMAL(15, 2) NOT NULL,
    "total_interest" DECIMAL(15, 2) DEFAULT 0.00,
    "total_payable" DECIMAL(15, 2) NOT NULL,
    "number_of_installments" INTEGER NOT NULL,
    "paid_installments" INTEGER DEFAULT 0,
    "remaining_amount" DECIMAL(15, 2),
    "status" VARCHAR(50) DEFAULT 'active',
    "early_settlement_discount_applied" DECIMAL(15, 2) DEFAULT 0.00,
    "total_late_fees" DECIMAL(15, 2) DEFAULT 0.00,
    "hamkaran_sync_status" VARCHAR(50) DEFAULT 'pending',
    "hamkaran_reference_id" VARCHAR(100),
    "documents" JSONB,
    "terms_accepted" BOOLEAN DEFAULT FALSE,
    "terms_accepted_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE RESTRICT,
    FOREIGN KEY("installment_plan_id") REFERENCES "installment_plans"("id") ON DELETE RESTRICT,
    FOREIGN KEY("installment_credit_id") REFERENCES "installment_credits"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "installment_orders"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "installment_orders"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "installment_orders"."installment_plan_id" IS 'شناسه طرح اقساطی';
COMMENT ON COLUMN "installment_orders"."installment_credit_id" IS 'شناسه اعتبار اقساطی';
COMMENT ON COLUMN "installment_orders"."total_amount" IS 'مبلغ کل';
COMMENT ON COLUMN "installment_orders"."down_payment" IS 'پیش‌پرداخت';
COMMENT ON COLUMN "installment_orders"."installment_amount" IS 'مبلغ هر قسط';
COMMENT ON COLUMN "installment_orders"."total_interest" IS 'کل سود';
COMMENT ON COLUMN "installment_orders"."total_payable" IS 'کل قابل پرداخت (با سود)';
COMMENT ON COLUMN "installment_orders"."number_of_installments" IS 'تعداد اقساط';
COMMENT ON COLUMN "installment_orders"."paid_installments" IS 'اقساط پرداخت شده';
COMMENT ON COLUMN "installment_orders"."remaining_amount" IS 'مبلغ باقیمانده';
COMMENT ON COLUMN "installment_orders"."status" IS 'وضعیت: active, paid, overdue, defaulted, settled_early';
COMMENT ON COLUMN "installment_orders"."early_settlement_discount_applied" IS 'تخفیف تسویه زودهنگام اعمال شده';
COMMENT ON COLUMN "installment_orders"."total_late_fees" IS 'کل جرایم دیرکرد';
COMMENT ON COLUMN "installment_orders"."hamkaran_sync_status" IS 'وضعیت همگام‌سازی با همکاران: pending, synced, failed';
COMMENT ON COLUMN "installment_orders"."hamkaran_reference_id" IS 'شناسه مرجع در همکاران';
COMMENT ON COLUMN "installment_orders"."documents" IS 'مدارک بارگذاری شده';
COMMENT ON COLUMN "installment_orders"."terms_accepted" IS 'شرایط پذیرفته شده';
COMMENT ON COLUMN "installment_orders"."terms_accepted_at" IS 'تاریخ پذیرش شرایط';

CREATE INDEX "idx_installment_orders_order_id" ON "installment_orders"("order_id");
CREATE INDEX "idx_installment_orders_user_id" ON "installment_orders"("user_id");
CREATE INDEX "idx_installment_orders_status" ON "installment_orders"("status");


-- Installment Payments Table
-- جدول مدیریت پرداخت‌های اقساطی
CREATE TABLE IF NOT EXISTS "installment_payments" (
    "id" BIGSERIAL NOT NULL,
    "installment_order_id" BIGINT NOT NULL,
    "payment_number" INTEGER NOT NULL,
    "due_date" DATE NOT NULL,
    "amount" DECIMAL(15, 2) NOT NULL,
    "late_fee" DECIMAL(15, 2) DEFAULT 0.00,
    "total_amount" DECIMAL(15, 2) NOT NULL,
    "paid_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "payment_date" TIMESTAMP,
    "payment_method" VARCHAR(50),
    "payment_status" VARCHAR(50) DEFAULT 'pending',
    "cheque_number" VARCHAR(100),
    "cheque_status" VARCHAR(50),
    "days_overdue" INTEGER DEFAULT 0,
    "hamkaran_receipt_id" VARCHAR(100),
    "notes" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("installment_order_id") REFERENCES "installment_orders"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "installment_payments"."installment_order_id" IS 'شناسه سفارش اقساطی';
COMMENT ON COLUMN "installment_payments"."payment_number" IS 'شماره قسط (1، 2، 3)';
COMMENT ON COLUMN "installment_payments"."due_date" IS 'تاریخ سررسید';
COMMENT ON COLUMN "installment_payments"."amount" IS 'مبلغ قسط';
COMMENT ON COLUMN "installment_payments"."late_fee" IS 'جریمه دیرکرد';
COMMENT ON COLUMN "installment_payments"."total_amount" IS 'مبلغ کل (قسط + جریمه)';
COMMENT ON COLUMN "installment_payments"."paid_amount" IS 'مبلغ پرداخت شده';
COMMENT ON COLUMN "installment_payments"."payment_date" IS 'تاریخ پرداخت';
COMMENT ON COLUMN "installment_payments"."payment_method" IS 'روش پرداخت: cash, cheque, online';
COMMENT ON COLUMN "installment_payments"."payment_status" IS 'وضعیت پرداخت: pending, paid, overdue, defaulted';
COMMENT ON COLUMN "installment_payments"."cheque_number" IS 'شماره چک';
COMMENT ON COLUMN "installment_payments"."cheque_status" IS 'وضعیت چک: pending, cleared, bounced';
COMMENT ON COLUMN "installment_payments"."days_overdue" IS 'تعداد روزهای تاخیر';
COMMENT ON COLUMN "installment_payments"."hamkaran_receipt_id" IS 'شناسه رسید در راهکاران';
COMMENT ON COLUMN "installment_payments"."notes" IS 'یادداشت‌ها';

CREATE INDEX "idx_installment_payments_installment_order_id" ON "installment_payments"("installment_order_id");
CREATE INDEX "idx_installment_payments_due_date" ON "installment_payments"("due_date");
CREATE INDEX "idx_installment_payments_payment_status" ON "installment_payments"("payment_status");


-- Installment Negotiations Table
CREATE TABLE IF NOT EXISTS "installment_negotiations" (
    "id" BIGSERIAL NOT NULL,
    "installment_order_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "request_type" VARCHAR(50) NOT NULL,
    "current_status" VARCHAR(255),
    "requested_terms" JSONB,
    "reason" TEXT,
    "status" VARCHAR(50) DEFAULT 'pending',
    "admin_response" TEXT,
    "handled_by" BIGINT,
    "handled_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("installment_order_id") REFERENCES "installment_orders"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE RESTRICT,
    FOREIGN KEY("handled_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "installment_negotiations"."installment_order_id" IS 'شناسه سفارش اقساطی';
COMMENT ON COLUMN "installment_negotiations"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "installment_negotiations"."request_type" IS 'نوع درخواست: extension, restructure, settlement';
COMMENT ON COLUMN "installment_negotiations"."current_status" IS 'وضعیت فعلی';
COMMENT ON COLUMN "installment_negotiations"."requested_terms" IS 'شرایط درخواستی';
COMMENT ON COLUMN "installment_negotiations"."reason" IS 'دلیل';
COMMENT ON COLUMN "installment_negotiations"."status" IS 'وضعیت: pending, approved, rejected';
COMMENT ON COLUMN "installment_negotiations"."admin_response" IS 'پاسخ مدیر';
COMMENT ON COLUMN "installment_negotiations"."handled_by" IS 'مدیریت شده توسط';
COMMENT ON COLUMN "installment_negotiations"."handled_at" IS 'تاریخ مدیریت';

CREATE INDEX "idx_installment_negotiations_installment_order_id" ON "installment_negotiations"("installment_order_id");
CREATE INDEX "idx_installment_negotiations_user_id" ON "installment_negotiations"("user_id");
CREATE INDEX "idx_installment_negotiations_status" ON "installment_negotiations"("status");


-- =====================================================
-- 6. PAYMENT & TRANSACTION TABLES
-- =====================================================

-- Payment Gateways Table
CREATE TABLE IF NOT EXISTS "payment_gateways" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "slug" VARCHAR(100) UNIQUE NOT NULL,
    "provider" VARCHAR(100),
    "merchant_id" VARCHAR(255),
    "api_key" TEXT,
    "settings" JSONB,
    "is_active" BOOLEAN DEFAULT TRUE,
    "is_default" BOOLEAN DEFAULT FALSE,
    "is_installment_default" BOOLEAN DEFAULT FALSE,
    "supported_payment_types" JSONB,
    "logo" VARCHAR(500),
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "payment_gateways"."name" IS 'نام درگاه پرداخت';
COMMENT ON COLUMN "payment_gateways"."slug" IS 'اسلاگ';
COMMENT ON COLUMN "payment_gateways"."provider" IS 'ارائه‌دهنده: zarinpal, saman, mellat, parsian';
COMMENT ON COLUMN "payment_gateways"."merchant_id" IS 'شناسه پذیرنده';
COMMENT ON COLUMN "payment_gateways"."api_key" IS 'کلید API (رمزنگاری شده)';
COMMENT ON COLUMN "payment_gateways"."settings" IS 'تنظیمات';
COMMENT ON COLUMN "payment_gateways"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "payment_gateways"."is_default" IS 'درگاه پیش‌فرض';
COMMENT ON COLUMN "payment_gateways"."is_installment_default" IS 'درگاه پیش‌فرض اقساط در پیش پرداخت اقساطی';
COMMENT ON COLUMN "payment_gateways"."supported_payment_types" IS 'انواع پرداخت پشتیبانی شده: [online, installment]';
COMMENT ON COLUMN "payment_gateways"."logo" IS 'لوگو';

CREATE INDEX "idx_payment_gateways_slug" ON "payment_gateways"("slug");
CREATE INDEX "idx_payment_gateways_is_active" ON "payment_gateways"("is_active");


-- Transactions Table
CREATE TABLE IF NOT EXISTS "transactions" (
    "id" BIGSERIAL NOT NULL,
    "transactionable_type" VARCHAR(100),
    "transactionable_id" BIGINT,
    "order_id" BIGINT,
    "user_id" BIGINT NOT NULL,
    "payment_gateway_id" BIGINT,
    "transaction_number" VARCHAR(100) UNIQUE NOT NULL,
    "amount" DECIMAL(15, 2) NOT NULL,
    "currency" VARCHAR(10) DEFAULT 'IRR',
    "status" VARCHAR(50) DEFAULT 'pending',
    "payment_method" VARCHAR(50),
    "gateway_response" JSONB,
    "tracking_code" VARCHAR(100),
    "reference_number" VARCHAR(100),
    "ip_address" VARCHAR(45),
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE RESTRICT,
    FOREIGN KEY("payment_gateway_id") REFERENCES "payment_gateways"("id") ON DELETE SET NULL,
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "transactions"."transactionable_type" IS 'نوع موجودیت (polymorphic)';
COMMENT ON COLUMN "transactions"."transactionable_id" IS 'شناسه موجودیت (polymorphic)';
COMMENT ON COLUMN "transactions"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "transactions"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "transactions"."payment_gateway_id" IS 'شناسه درگاه پرداخت';
COMMENT ON COLUMN "transactions"."transaction_number" IS 'شماره تراکنش';
COMMENT ON COLUMN "transactions"."amount" IS 'مبلغ';
COMMENT ON COLUMN "transactions"."currency" IS 'واحد پول';
COMMENT ON COLUMN "transactions"."status" IS 'وضعیت: pending, successful, failed, refunded';
COMMENT ON COLUMN "transactions"."payment_method" IS 'روش پرداخت: online, cash, cheque, credit';
COMMENT ON COLUMN "transactions"."gateway_response" IS 'پاسخ درگاه';
COMMENT ON COLUMN "transactions"."tracking_code" IS 'کد پیگیری';
COMMENT ON COLUMN "transactions"."reference_number" IS 'شماره مرجع';
COMMENT ON COLUMN "transactions"."ip_address" IS 'آدرس IP';

CREATE INDEX "idx_transactions_user_id" ON "transactions"("user_id");
CREATE INDEX "idx_transactions_order_id" ON "transactions"("order_id");
CREATE INDEX "idx_transactions_transaction_number" ON "transactions"("transaction_number");
CREATE INDEX "idx_transactions_transactionable" ON "transactions"("transactionable_type", "transactionable_id");
CREATE INDEX "idx_transactions_status" ON "transactions"("status");


-- =====================================================
-- 7. SHIPPING & LOCATION TABLES (Continued)
-- =====================================================

-- Shipping Zones Table
CREATE TABLE IF NOT EXISTS "shipping_zones" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "shipping_method_id" BIGINT NOT NULL,
    "province_id" BIGINT,
    "city_id" BIGINT,
    "cost_adjustment" DECIMAL(15, 2) DEFAULT 0.00,
    "delivery_days_adjustment" INTEGER DEFAULT 0,
    "is_available" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("shipping_method_id") REFERENCES "shipping_methods"("id") ON DELETE CASCADE,
    FOREIGN KEY("province_id") REFERENCES "provinces"("id") ON DELETE SET NULL,
    FOREIGN KEY("city_id") REFERENCES "cities"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "shipping_zones"."name" IS 'نام منطقه ارسال';
COMMENT ON COLUMN "shipping_zones"."shipping_method_id" IS 'شناسه روش ارسال';
COMMENT ON COLUMN "shipping_zones"."province_id" IS 'شناسه استان';
COMMENT ON COLUMN "shipping_zones"."city_id" IS 'شناسه شهر';
COMMENT ON COLUMN "shipping_zones"."cost_adjustment" IS 'تعدیل هزینه برای این منطقه';
COMMENT ON COLUMN "shipping_zones"."delivery_days_adjustment" IS 'تعدیل روزهای تحویل';
COMMENT ON COLUMN "shipping_zones"."is_available" IS 'در دسترس بودن';

CREATE INDEX "idx_shipping_zones_shipping_method_id" ON "shipping_zones"("shipping_method_id");
CREATE INDEX "idx_shipping_zones_province_id" ON "shipping_zones"("province_id");
CREATE INDEX "idx_shipping_zones_city_id" ON "shipping_zones"("city_id");


-- Shipping Method Category Pivot Table
CREATE TABLE IF NOT EXISTS "product_category_shipping_method" (
    "id" BIGSERIAL NOT NULL,
    "product_category_id" BIGINT NOT NULL,
    "shipping_method_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_category_id") REFERENCES "product_categories"("id") ON DELETE CASCADE,
    FOREIGN KEY("shipping_method_id") REFERENCES "shipping_methods"("id") ON DELETE CASCADE,
    UNIQUE("product_category_id", "shipping_method_id")
);

COMMENT ON TABLE "product_category_shipping_method" IS 'جدول رابطه دسته‌بندی محصولات و روش‌های ارسال';

CREATE INDEX "idx_category_shipping_category_id" ON "product_category_shipping_method"("product_category_id");
CREATE INDEX "idx_category_shipping_method_id" ON "product_category_shipping_method"("shipping_method_id");


-- Shipping Method User Group Pivot Table
CREATE TABLE IF NOT EXISTS "shipping_method_user_group" (
    "id" BIGSERIAL NOT NULL,
    "shipping_method_id" BIGINT NOT NULL,
    "user_group_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("shipping_method_id") REFERENCES "shipping_methods"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_group_id") REFERENCES "user_groups"("id") ON DELETE CASCADE,
    UNIQUE("shipping_method_id", "user_group_id")
);

COMMENT ON TABLE "shipping_method_user_group" IS 'جدول رابطه روش‌های ارسال و گروه‌های کاربری';

CREATE INDEX "idx_shipping_user_group_shipping_id" ON "shipping_method_user_group"("shipping_method_id");
CREATE INDEX "idx_shipping_user_group_group_id" ON "shipping_method_user_group"("user_group_id");


-- =====================================================
-- 8. CONTENT MANAGEMENT TABLES
-- =====================================================

-- Pages Table
CREATE TABLE IF NOT EXISTS "pages" (
    "id" BIGSERIAL NOT NULL,
    "title" VARCHAR(500) NOT NULL,
    "slug" VARCHAR(500) UNIQUE NOT NULL,
    "content" TEXT,
    "excerpt" TEXT,
    "featured_image" VARCHAR(500),
    "template" VARCHAR(100) DEFAULT 'default',
    "status" VARCHAR(50) DEFAULT 'draft',
    "published_at" TIMESTAMP,
    "author_id" BIGINT,
    "meta_title" VARCHAR(255),
    "meta_description" TEXT,
    "meta_keywords" TEXT,
    "seo_schema" JSONB,
    "canonical_url" VARCHAR(500),
    "noindex" BOOLEAN DEFAULT FALSE,
    "order" INTEGER DEFAULT 0,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "deleted_at" TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("author_id") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "pages"."title" IS 'عنوان صفحه';
COMMENT ON COLUMN "pages"."slug" IS 'اسلاگ صفحه';
COMMENT ON COLUMN "pages"."content" IS 'محتوای صفحه';
COMMENT ON COLUMN "pages"."excerpt" IS 'خلاصه';
COMMENT ON COLUMN "pages"."featured_image" IS 'تصویر شاخص';
COMMENT ON COLUMN "pages"."template" IS 'قالب: default, full_width, landing';
COMMENT ON COLUMN "pages"."status" IS 'وضعیت: draft, published, scheduled';
COMMENT ON COLUMN "pages"."published_at" IS 'تاریخ انتشار';
COMMENT ON COLUMN "pages"."author_id" IS 'شناسه نویسنده';
COMMENT ON COLUMN "pages"."meta_title" IS 'عنوان متا';
COMMENT ON COLUMN "pages"."meta_description" IS 'توضیحات متا';
COMMENT ON COLUMN "pages"."meta_keywords" IS 'کلمات کلیدی متا';
COMMENT ON COLUMN "pages"."seo_schema" IS 'اسکیمای سئو';
COMMENT ON COLUMN "pages"."canonical_url" IS 'آدرس کانونیکال';
COMMENT ON COLUMN "pages"."noindex" IS 'عدم ایندکس';
COMMENT ON COLUMN "pages"."order" IS 'ترتیب نمایش';

CREATE INDEX "idx_pages_slug" ON "pages"("slug");
CREATE INDEX "idx_pages_status" ON "pages"("status");
CREATE INDEX "idx_pages_author_id" ON "pages"("author_id");
CREATE INDEX "idx_pages_deleted_at" ON "pages"("deleted_at");


-- Post Categories Table
CREATE TABLE IF NOT EXISTS "post_categories" (
    "id" BIGSERIAL NOT NULL,
    "parent_id" BIGINT,
    "name" VARCHAR(255) NOT NULL,
    "slug" VARCHAR(255) UNIQUE NOT NULL,
    "description" TEXT,
    "image" VARCHAR(500),
    "order" INTEGER DEFAULT 0,
    "is_active" BOOLEAN DEFAULT TRUE,
    "meta_title" VARCHAR(255),
    "meta_description" TEXT,
    "meta_keywords" TEXT,
    "seo_schema" JSONB,
    "canonical_url" VARCHAR(500),
    "noindex" BOOLEAN DEFAULT FALSE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("parent_id") REFERENCES "post_categories"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "post_categories"."parent_id" IS 'شناسه دسته والد';
COMMENT ON COLUMN "post_categories"."name" IS 'نام دسته';
COMMENT ON COLUMN "post_categories"."slug" IS 'اسلاگ دسته';
COMMENT ON COLUMN "post_categories"."description" IS 'توضیحات';
COMMENT ON COLUMN "post_categories"."image" IS 'تصویر دسته';
COMMENT ON COLUMN "post_categories"."order" IS 'ترتیب نمایش';
COMMENT ON COLUMN "post_categories"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "post_categories"."meta_title" IS 'عنوان متا';
COMMENT ON COLUMN "post_categories"."meta_description" IS 'توضیحات متا';
COMMENT ON COLUMN "post_categories"."meta_keywords" IS 'کلمات کلیدی متا';
COMMENT ON COLUMN "post_categories"."seo_schema" IS 'اسکیمای سئو';
COMMENT ON COLUMN "post_categories"."canonical_url" IS 'آدرس کانونیکال';
COMMENT ON COLUMN "post_categories"."noindex" IS 'عدم ایندکس';

CREATE INDEX "idx_post_categories_parent_id" ON "post_categories"("parent_id");
CREATE INDEX "idx_post_categories_slug" ON "post_categories"("slug");
CREATE INDEX "idx_post_categories_is_active" ON "post_categories"("is_active");


-- Post Tags Table
CREATE TABLE IF NOT EXISTS "post_tags" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "slug" VARCHAR(255) UNIQUE NOT NULL,
    "description" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "post_tags"."name" IS 'نام برچسب';
COMMENT ON COLUMN "post_tags"."slug" IS 'اسلاگ برچسب';
COMMENT ON COLUMN "post_tags"."description" IS 'توضیحات';

CREATE INDEX "idx_post_tags_slug" ON "post_tags"("slug");


-- Posts Table
CREATE TABLE IF NOT EXISTS "posts" (
    "id" BIGSERIAL NOT NULL,
    "title" VARCHAR(500) NOT NULL,
    "slug" VARCHAR(500) UNIQUE NOT NULL,
    "content" TEXT,
    "excerpt" TEXT,
    "featured_image" VARCHAR(500),
    "status" VARCHAR(50) DEFAULT 'draft',
    "published_at" TIMESTAMP,
    "author_id" BIGINT,
    "views_count" INTEGER DEFAULT 0,
    "meta_title" VARCHAR(255),
    "meta_description" TEXT,
    "meta_keywords" TEXT,
    "seo_schema" JSONB,
    "canonical_url" VARCHAR(500),
    "noindex" BOOLEAN DEFAULT FALSE,
    "reading_time" INTEGER,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "deleted_at" TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("author_id") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "posts"."title" IS 'عنوان مطلب';
COMMENT ON COLUMN "posts"."slug" IS 'اسلاگ مطلب';
COMMENT ON COLUMN "posts"."content" IS 'محتوای مطلب';
COMMENT ON COLUMN "posts"."excerpt" IS 'خلاصه';
COMMENT ON COLUMN "posts"."featured_image" IS 'تصویر شاخص';
COMMENT ON COLUMN "posts"."status" IS 'وضعیت: draft, published, scheduled';
COMMENT ON COLUMN "posts"."published_at" IS 'تاریخ انتشار';
COMMENT ON COLUMN "posts"."author_id" IS 'شناسه نویسنده';
COMMENT ON COLUMN "posts"."views_count" IS 'تعداد بازدید';
COMMENT ON COLUMN "posts"."meta_title" IS 'عنوان متا';
COMMENT ON COLUMN "posts"."meta_description" IS 'توضیحات متا';
COMMENT ON COLUMN "posts"."meta_keywords" IS 'کلمات کلیدی متا';
COMMENT ON COLUMN "posts"."seo_schema" IS 'اسکیمای سئو';
COMMENT ON COLUMN "posts"."canonical_url" IS 'آدرس کانونیکال';
COMMENT ON COLUMN "posts"."noindex" IS 'عدم ایندکس';
COMMENT ON COLUMN "posts"."reading_time" IS 'زمان مطالعه (دقیقه)';

CREATE INDEX "idx_posts_slug" ON "posts"("slug");
CREATE INDEX "idx_posts_status" ON "posts"("status");
CREATE INDEX "idx_posts_author_id" ON "posts"("author_id");
CREATE INDEX "idx_posts_deleted_at" ON "posts"("deleted_at");


-- Post Category Pivot Table
CREATE TABLE IF NOT EXISTS "post_category_post" (
    "id" BIGSERIAL NOT NULL,
    "post_id" BIGINT NOT NULL,
    "post_category_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("post_id") REFERENCES "posts"("id") ON DELETE CASCADE,
    FOREIGN KEY("post_category_id") REFERENCES "post_categories"("id") ON DELETE CASCADE,
    UNIQUE("post_id", "post_category_id")
);

COMMENT ON TABLE "post_category_post" IS 'جدول رابطه مطالب و دسته‌بندی‌ها';

CREATE INDEX "idx_post_category_post_post_id" ON "post_category_post"("post_id");
CREATE INDEX "idx_post_category_post_category_id" ON "post_category_post"("post_category_id");


-- Post Tag Pivot Table
CREATE TABLE IF NOT EXISTS "post_post_tag" (
    "id" BIGSERIAL NOT NULL,
    "post_id" BIGINT NOT NULL,
    "post_tag_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("post_id") REFERENCES "posts"("id") ON DELETE CASCADE,
    FOREIGN KEY("post_tag_id") REFERENCES "post_tags"("id") ON DELETE CASCADE,
    UNIQUE("post_id", "post_tag_id")
);

COMMENT ON TABLE "post_post_tag" IS 'جدول رابطه مطالب و برچسب‌ها';

CREATE INDEX "idx_post_tag_post_id" ON "post_post_tag"("post_id");
CREATE INDEX "idx_post_tag_tag_id" ON "post_post_tag"("post_tag_id");


-- =====================================================
-- 9. REVIEW & COMMENT TABLES
-- =====================================================

-- Reviews Table
CREATE TABLE IF NOT EXISTS "reviews" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "order_id" BIGINT,
    "rating" INTEGER CHECK ("rating" >= 1 AND "rating" <= 5),
    "title" VARCHAR(500),
    "comment" TEXT,
    "advantages" TEXT,
    "disadvantages" TEXT,
    "images" JSONB,
    "is_verified_purchase" BOOLEAN DEFAULT FALSE,
    "is_approved" BOOLEAN DEFAULT FALSE,
    "helpful_count" INTEGER DEFAULT 0,
    "not_helpful_count" INTEGER DEFAULT 0,
    "vendor_reply" TEXT,
    "vendor_replied_at" TIMESTAMP,
    "approved_by" BIGINT,
    "approved_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE SET NULL,
    FOREIGN KEY("approved_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "reviews"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "reviews"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "reviews"."order_id" IS 'شناسه سفارش (خرید تایید شده)';
COMMENT ON COLUMN "reviews"."rating" IS 'امتیاز (1-5)';
COMMENT ON COLUMN "reviews"."title" IS 'عنوان نظر';
COMMENT ON COLUMN "reviews"."comment" IS 'نظر';
COMMENT ON COLUMN "reviews"."advantages" IS 'نکات مثبت';
COMMENT ON COLUMN "reviews"."disadvantages" IS 'نکات منفی';
COMMENT ON COLUMN "reviews"."images" IS 'تصاویر';
COMMENT ON COLUMN "reviews"."is_verified_purchase" IS 'خرید تایید شده';
COMMENT ON COLUMN "reviews"."is_approved" IS 'تایید شده';
COMMENT ON COLUMN "reviews"."helpful_count" IS 'تعداد مفید بودن';
COMMENT ON COLUMN "reviews"."not_helpful_count" IS 'تعداد مفید نبودن';
COMMENT ON COLUMN "reviews"."vendor_reply" IS 'پاسخ فروشنده';
COMMENT ON COLUMN "reviews"."vendor_replied_at" IS 'تاریخ پاسخ فروشنده';
COMMENT ON COLUMN "reviews"."approved_by" IS 'تایید شده توسط';
COMMENT ON COLUMN "reviews"."approved_at" IS 'تاریخ تایید';

CREATE INDEX "idx_reviews_product_id" ON "reviews"("product_id");
CREATE INDEX "idx_reviews_user_id" ON "reviews"("user_id");
CREATE INDEX "idx_reviews_order_id" ON "reviews"("order_id");
CREATE INDEX "idx_reviews_is_approved" ON "reviews"("is_approved");


-- Comments Table
CREATE TABLE IF NOT EXISTS "comments" (
    "id" BIGSERIAL NOT NULL,
    "commentable_type" VARCHAR(100),
    "commentable_id" BIGINT,
    "user_id" BIGINT NOT NULL,
    "parent_id" BIGINT,
    "comment" TEXT NOT NULL,
    "is_approved" BOOLEAN DEFAULT FALSE,
    "approved_by" BIGINT,
    "approved_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("parent_id") REFERENCES "comments"("id") ON DELETE CASCADE,
    FOREIGN KEY("approved_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "comments"."commentable_type" IS 'نوع موجودیت: products, vendors, posts';
COMMENT ON COLUMN "comments"."commentable_id" IS 'شناسه موجودیت';
COMMENT ON COLUMN "comments"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "comments"."parent_id" IS 'شناسه کامنت والد (برای پاسخ‌ها)';
COMMENT ON COLUMN "comments"."comment" IS 'متن کامنت';
COMMENT ON COLUMN "comments"."is_approved" IS 'تایید شده';
COMMENT ON COLUMN "comments"."approved_by" IS 'تایید شده توسط';
COMMENT ON COLUMN "comments"."approved_at" IS 'تاریخ تایید';

CREATE INDEX "idx_comments_commentable" ON "comments"("commentable_type", "commentable_id");
CREATE INDEX "idx_comments_user_id" ON "comments"("user_id");
CREATE INDEX "idx_comments_parent_id" ON "comments"("parent_id");
CREATE INDEX "idx_comments_is_approved" ON "comments"("is_approved");


-- Product Questions Table
CREATE TABLE IF NOT EXISTS "product_questions" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "question" TEXT NOT NULL,
    "answer" TEXT,
    "answered_by" BIGINT,
    "answered_by_type" VARCHAR(50),
    "is_approved" BOOLEAN DEFAULT FALSE,
    "answered_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("answered_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "product_questions"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "product_questions"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "product_questions"."question" IS 'سوال';
COMMENT ON COLUMN "product_questions"."answer" IS 'پاسخ';
COMMENT ON COLUMN "product_questions"."answered_by" IS 'پاسخ داده شده توسط';
COMMENT ON COLUMN "product_questions"."answered_by_type" IS 'نوع پاسخ‌دهنده: admin, vendor';
COMMENT ON COLUMN "product_questions"."is_approved" IS 'تایید شده';
COMMENT ON COLUMN "product_questions"."answered_at" IS 'تاریخ پاسخ';

CREATE INDEX "idx_product_questions_product_id" ON "product_questions"("product_id");
CREATE INDEX "idx_product_questions_user_id" ON "product_questions"("user_id");
CREATE INDEX "idx_product_questions_is_approved" ON "product_questions"("is_approved");


-- =====================================================
-- 10. CUSTOMER CLUB & LOYALTY TABLES
-- =====================================================

-- Customer Club Scores Table
CREATE TABLE IF NOT EXISTS "customer_club_scores" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "total_points" INTEGER DEFAULT 0,
    "available_points" INTEGER DEFAULT 0,
    "used_points" INTEGER DEFAULT 0,
    "tier" VARCHAR(50) DEFAULT 'bronze',
    "tier_updated_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "customer_club_scores"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "customer_club_scores"."total_points" IS 'کل امتیازها';
COMMENT ON COLUMN "customer_club_scores"."available_points" IS 'امتیازهای موجود';
COMMENT ON COLUMN "customer_club_scores"."used_points" IS 'امتیازهای استفاده شده';
COMMENT ON COLUMN "customer_club_scores"."tier" IS 'سطح: bronze, silver, gold, platinum';
COMMENT ON COLUMN "customer_club_scores"."tier_updated_at" IS 'تاریخ بروزرسانی سطح';

CREATE UNIQUE INDEX "idx_customer_club_scores_user_id" ON "customer_club_scores"("user_id");
CREATE INDEX "idx_customer_club_scores_tier" ON "customer_club_scores"("tier");


-- Point Transactions Table
CREATE TABLE IF NOT EXISTS "point_transactions" (
    "id" BIGSERIAL NOT NULL,
    "customer_club_score_id" BIGINT NOT NULL,
    "points" INTEGER NOT NULL,
    "transaction_type" VARCHAR(50) NOT NULL,
    "reference_id" BIGINT,
    "reference_type" VARCHAR(100),
    "description" TEXT,
    "expires_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("customer_club_score_id") REFERENCES "customer_club_scores"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "point_transactions"."customer_club_score_id" IS 'شناسه امتیاز باشگاه مشتریان';
COMMENT ON COLUMN "point_transactions"."points" IS 'امتیازها (مثبت برای کسب، منفی برای مصرف)';
COMMENT ON COLUMN "point_transactions"."transaction_type" IS 'نوع: purchase, comment, question, review, signup, referral, redemption';
COMMENT ON COLUMN "point_transactions"."reference_id" IS 'شناسه مرجع';
COMMENT ON COLUMN "point_transactions"."reference_type" IS 'نوع مرجع';
COMMENT ON COLUMN "point_transactions"."description" IS 'توضیحات';
COMMENT ON COLUMN "point_transactions"."expires_at" IS 'تاریخ انقضا';

CREATE INDEX "idx_point_transactions_club_score_id" ON "point_transactions"("customer_club_score_id");
CREATE INDEX "idx_point_transactions_reference" ON "point_transactions"("reference_type", "reference_id");


-- Point Rules Table
CREATE TABLE IF NOT EXISTS "point_rules" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "event_type" VARCHAR(50) NOT NULL,
    "points_per_action" INTEGER,
    "points_per_currency" INTEGER,
    "max_points_per_transaction" INTEGER,
    "is_active" BOOLEAN DEFAULT TRUE,
    "valid_from" TIMESTAMP,
    "valid_until" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "point_rules"."name" IS 'نام قانون';
COMMENT ON COLUMN "point_rules"."event_type" IS 'نوع رویداد: purchase, comment, review, question, signup, referral';
COMMENT ON COLUMN "point_rules"."points_per_action" IS 'امتیاز به ازای هر عملیات';
COMMENT ON COLUMN "point_rules"."points_per_currency" IS 'امتیاز به ازای هر واحد پول (برای خرید)';
COMMENT ON COLUMN "point_rules"."max_points_per_transaction" IS 'حداکثر امتیاز به ازای هر تراکنش';
COMMENT ON COLUMN "point_rules"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "point_rules"."valid_from" IS 'معتبر از';
COMMENT ON COLUMN "point_rules"."valid_until" IS 'معتبر تا';

CREATE INDEX "idx_point_rules_event_type" ON "point_rules"("event_type");
CREATE INDEX "idx_point_rules_is_active" ON "point_rules"("is_active");


-- =====================================================
-- 11. TICKET & SUPPORT TABLES
-- =====================================================

-- Tickets Table
CREATE TABLE IF NOT EXISTS "tickets" (
    "id" BIGSERIAL NOT NULL,
    "ticket_number" VARCHAR(50) UNIQUE NOT NULL,
    "user_id" BIGINT NOT NULL,
    "vendor_id" BIGINT,
    "department" VARCHAR(100),
    "subject" VARCHAR(500) NOT NULL,
    "priority" VARCHAR(50) DEFAULT 'medium',
    "status" VARCHAR(50) DEFAULT 'open',
    "assigned_to" BIGINT,
    "closed_at" TIMESTAMP,
    "closed_by" BIGINT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("vendor_id") REFERENCES "vendors"("id") ON DELETE SET NULL,
    FOREIGN KEY("assigned_to") REFERENCES "users"("id") ON DELETE SET NULL,
    FOREIGN KEY("closed_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "tickets"."ticket_number" IS 'شماره تیکت';
COMMENT ON COLUMN "tickets"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "tickets"."vendor_id" IS 'شناسه فروشنده';
COMMENT ON COLUMN "tickets"."department" IS 'بخش: support, technical, financial, complaint';
COMMENT ON COLUMN "tickets"."subject" IS 'موضوع';
COMMENT ON COLUMN "tickets"."priority" IS 'اولویت: low, medium, high, urgent';
COMMENT ON COLUMN "tickets"."status" IS 'وضعیت: open, in_progress, waiting_customer, resolved, closed';
COMMENT ON COLUMN "tickets"."assigned_to" IS 'اختصاص داده شده به (پشتیبان)';
COMMENT ON COLUMN "tickets"."closed_at" IS 'تاریخ بستن';
COMMENT ON COLUMN "tickets"."closed_by" IS 'بسته شده توسط';

CREATE INDEX "idx_tickets_ticket_number" ON "tickets"("ticket_number");
CREATE INDEX "idx_tickets_user_id" ON "tickets"("user_id");
CREATE INDEX "idx_tickets_vendor_id" ON "tickets"("vendor_id");
CREATE INDEX "idx_tickets_status" ON "tickets"("status");
CREATE INDEX "idx_tickets_assigned_to" ON "tickets"("assigned_to");


-- Ticket Messages Table
CREATE TABLE IF NOT EXISTS "ticket_messages" (
    "id" BIGSERIAL NOT NULL,
    "ticket_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "message" TEXT NOT NULL,
    "is_internal" BOOLEAN DEFAULT FALSE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("ticket_id") REFERENCES "tickets"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "ticket_messages"."ticket_id" IS 'شناسه تیکت';
COMMENT ON COLUMN "ticket_messages"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "ticket_messages"."message" IS 'پیام';
COMMENT ON COLUMN "ticket_messages"."is_internal" IS 'یادداشت داخلی کارکنان';

CREATE INDEX "idx_ticket_messages_ticket_id" ON "ticket_messages"("ticket_id");
CREATE INDEX "idx_ticket_messages_user_id" ON "ticket_messages"("user_id");


-- Ticket Attachments Table
CREATE TABLE IF NOT EXISTS "ticket_attachments" (
    "id" BIGSERIAL NOT NULL,
    "ticket_message_id" BIGINT NOT NULL,
    "file_path" VARCHAR(500) NOT NULL,
    "file_name" VARCHAR(255) NOT NULL,
    "file_type" VARCHAR(100),
    "file_size" BIGINT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("ticket_message_id") REFERENCES "ticket_messages"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "ticket_attachments"."ticket_message_id" IS 'شناسه پیام تیکت';
COMMENT ON COLUMN "ticket_attachments"."file_path" IS 'مسیر فایل';
COMMENT ON COLUMN "ticket_attachments"."file_name" IS 'نام فایل';
COMMENT ON COLUMN "ticket_attachments"."file_type" IS 'نوع فایل';
COMMENT ON COLUMN "ticket_attachments"."file_size" IS 'حجم فایل';

CREATE INDEX "idx_ticket_attachments_message_id" ON "ticket_attachments"("ticket_message_id");


-- =====================================================
-- 12. THEME & CMS TABLES
-- =====================================================

-- Banners Table
CREATE TABLE IF NOT EXISTS "banners" (
    "id" BIGSERIAL NOT NULL,
    "title" VARCHAR(255) NOT NULL,
    "image_desktop" VARCHAR(500),
    "image_mobile" VARCHAR(500),
    "link_url" VARCHAR(500),
    "link_text" VARCHAR(255),
    "position" VARCHAR(100),
    "order" INTEGER DEFAULT 0,
    "start_date" TIMESTAMP,
    "end_date" TIMESTAMP,
    "is_active" BOOLEAN DEFAULT TRUE,
    "target_blank" BOOLEAN DEFAULT FALSE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "banners"."title" IS 'عنوان بنر';
COMMENT ON COLUMN "banners"."image_desktop" IS 'تصویر دسکتاپ';
COMMENT ON COLUMN "banners"."image_mobile" IS 'تصویر موبایل';
COMMENT ON COLUMN "banners"."link_url" IS 'آدرس لینک';
COMMENT ON COLUMN "banners"."link_text" IS 'متن لینک';
COMMENT ON COLUMN "banners"."position" IS 'موقعیت: hero, sidebar, footer, popup';
COMMENT ON COLUMN "banners"."order" IS 'ترتیب نمایش';
COMMENT ON COLUMN "banners"."start_date" IS 'تاریخ شروع';
COMMENT ON COLUMN "banners"."end_date" IS 'تاریخ پایان';
COMMENT ON COLUMN "banners"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "banners"."target_blank" IS 'باز شدن در تب جدید';

CREATE INDEX "idx_banners_position" ON "banners"("position");
CREATE INDEX "idx_banners_is_active" ON "banners"("is_active");


-- Banner Page Pivot Table
CREATE TABLE IF NOT EXISTS "banner_page" (
    "id" BIGSERIAL NOT NULL,
    "banner_id" BIGINT NOT NULL,
    "page_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("banner_id") REFERENCES "banners"("id") ON DELETE CASCADE,
    FOREIGN KEY("page_id") REFERENCES "pages"("id") ON DELETE CASCADE,
    UNIQUE("banner_id", "page_id")
);

COMMENT ON TABLE "banner_page" IS 'جدول رابطه بنرها و صفحات (محل نمایش)';

CREATE INDEX "idx_banner_page_banner_id" ON "banner_page"("banner_id");
CREATE INDEX "idx_banner_page_page_id" ON "banner_page"("page_id");


-- Menus Table
CREATE TABLE IF NOT EXISTS "menus" (
    "id" BIGSERIAL NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "location" VARCHAR(100),
    "items" JSONB,
    "is_active" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "menus"."name" IS 'نام منو';
COMMENT ON COLUMN "menus"."location" IS 'موقعیت: header, footer, sidebar, mobile';
COMMENT ON COLUMN "menus"."items" IS 'آیتم‌های منو (ساختار سلسله‌مراتبی)';
COMMENT ON COLUMN "menus"."is_active" IS 'وضعیت فعال';

CREATE INDEX "idx_menus_location" ON "menus"("location");
CREATE INDEX "idx_menus_is_active" ON "menus"("is_active");


-- =====================================================
-- 13. SEO & MARKETING TABLES
-- =====================================================

-- Redirects Table
CREATE TABLE IF NOT EXISTS "redirects" (
    "id" BIGSERIAL NOT NULL,
    "old_url" VARCHAR(500) NOT NULL,
    "new_url" VARCHAR(500) NOT NULL,
    "redirect_code" VARCHAR(10) DEFAULT '301',
    "is_active" BOOLEAN DEFAULT TRUE,
    "hit_count" INTEGER DEFAULT 0,
    "last_used_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "redirects"."old_url" IS 'آدرس قدیمی';
COMMENT ON COLUMN "redirects"."new_url" IS 'آدرس جدید';
COMMENT ON COLUMN "redirects"."redirect_code" IS 'کد ریدایرکت: 301, 302, 307';
COMMENT ON COLUMN "redirects"."is_active" IS 'وضعیت فعال';
COMMENT ON COLUMN "redirects"."hit_count" IS 'تعداد استفاده';
COMMENT ON COLUMN "redirects"."last_used_at" IS 'آخرین استفاده';

CREATE INDEX "idx_redirects_old_url" ON "redirects"("old_url");
CREATE INDEX "idx_redirects_is_active" ON "redirects"("is_active");


-- SEO Meta Table
CREATE TABLE IF NOT EXISTS "seo_metas" (
    "id" BIGSERIAL NOT NULL,
    "metable_type" VARCHAR(100),
    "metable_id" BIGINT,
    "title" VARCHAR(255),
    "description" TEXT,
    "keywords" TEXT,
    "og_title" VARCHAR(255),
    "og_description" TEXT,
    "og_image" VARCHAR(500),
    "twitter_title" VARCHAR(255),
    "twitter_description" TEXT,
    "twitter_image" VARCHAR(500),
    "schema_markup" JSONB,
    "canonical_url" VARCHAR(500),
    "robots_index" BOOLEAN DEFAULT TRUE,
    "robots_follow" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "seo_metas"."metable_type" IS 'نوع موجودیت (polymorphic)';
COMMENT ON COLUMN "seo_metas"."metable_id" IS 'شناسه موجودیت';
COMMENT ON COLUMN "seo_metas"."title" IS 'عنوان';
COMMENT ON COLUMN "seo_metas"."description" IS 'توضیحات';
COMMENT ON COLUMN "seo_metas"."keywords" IS 'کلمات کلیدی';
COMMENT ON COLUMN "seo_metas"."og_title" IS 'عنوان Open Graph';
COMMENT ON COLUMN "seo_metas"."og_description" IS 'توضیحات Open Graph';
COMMENT ON COLUMN "seo_metas"."og_image" IS 'تصویر Open Graph';
COMMENT ON COLUMN "seo_metas"."twitter_title" IS 'عنوان Twitter';
COMMENT ON COLUMN "seo_metas"."twitter_description" IS 'توضیحات Twitter';
COMMENT ON COLUMN "seo_metas"."twitter_image" IS 'تصویر Twitter';
COMMENT ON COLUMN "seo_metas"."schema_markup" IS 'نشانه‌گذاری اسکیما';
COMMENT ON COLUMN "seo_metas"."canonical_url" IS 'آدرس کانونیکال';
COMMENT ON COLUMN "seo_metas"."robots_index" IS 'ایندکس توسط روبات‌ها';
COMMENT ON COLUMN "seo_metas"."robots_follow" IS 'دنبال کردن لینک‌ها توسط روبات‌ها';

CREATE INDEX "idx_seo_metas_metable" ON "seo_metas"("metable_type", "metable_id");


-- Sitemaps Table
CREATE TABLE IF NOT EXISTS "sitemaps" (
    "id" BIGSERIAL NOT NULL,
    "url" VARCHAR(500) NOT NULL,
    "type" VARCHAR(100),
    "priority" DECIMAL(2, 1) DEFAULT 0.5,
    "change_frequency" VARCHAR(50) DEFAULT 'weekly',
    "last_modified" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "sitemaps"."url" IS 'آدرس URL';
COMMENT ON COLUMN "sitemaps"."type" IS 'نوع: page, post, product, category';
COMMENT ON COLUMN "sitemaps"."priority" IS 'اولویت (0.0-1.0)';
COMMENT ON COLUMN "sitemaps"."change_frequency" IS 'فرکانس تغییر: always, hourly, daily, weekly, monthly, yearly, never';
COMMENT ON COLUMN "sitemaps"."last_modified" IS 'آخرین تغییر';

CREATE INDEX "idx_sitemaps_url" ON "sitemaps"("url");
CREATE INDEX "idx_sitemaps_type" ON "sitemaps"("type");


-- =====================================================
-- 14. SYSTEM & SETTINGS TABLES
-- =====================================================

-- Settings Table
CREATE TABLE IF NOT EXISTS "settings" (
    "id" BIGSERIAL NOT NULL,
    "group" VARCHAR(100) NOT NULL,
    "key" VARCHAR(255) NOT NULL,
    "value" TEXT,
    "type" VARCHAR(50) DEFAULT 'text',
    "is_public" BOOLEAN DEFAULT FALSE,
    "description" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    UNIQUE("group", "key")
);

COMMENT ON COLUMN "settings"."group" IS 'گروه: general, shop, payment, shipping, email, sms, seo';
COMMENT ON COLUMN "settings"."key" IS 'کلید (منحصر به فرد در گروه)';
COMMENT ON COLUMN "settings"."value" IS 'مقدار (JSON یا متن)';
COMMENT ON COLUMN "settings"."type" IS 'نوع: text, number, boolean, json, file';
COMMENT ON COLUMN "settings"."is_public" IS 'قابل دسترسی در فرانت';
COMMENT ON COLUMN "settings"."description" IS 'توضیحات';

CREATE INDEX "idx_settings_group" ON "settings"("group");
CREATE INDEX "idx_settings_is_public" ON "settings"("is_public");


-- Activity Logs Table
CREATE TABLE IF NOT EXISTS "activity_logs" (
    "id" BIGSERIAL NOT NULL,
    "log_name" VARCHAR(255),
    "description" TEXT,
    "subject_type" VARCHAR(100),
    "subject_id" BIGINT,
    "causer_type" VARCHAR(100),
    "causer_id" BIGINT,
    "properties" JSONB,
    "event" VARCHAR(100),
    "ip_address" VARCHAR(45),
    "user_agent" TEXT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "activity_logs"."log_name" IS 'نام لاگ';
COMMENT ON COLUMN "activity_logs"."description" IS 'توضیحات';
COMMENT ON COLUMN "activity_logs"."subject_type" IS 'نوع موجودیت';
COMMENT ON COLUMN "activity_logs"."subject_id" IS 'شناسه موجودیت';
COMMENT ON COLUMN "activity_logs"."causer_type" IS 'نوع عامل (کاربر)';
COMMENT ON COLUMN "activity_logs"."causer_id" IS 'شناسه عامل';
COMMENT ON COLUMN "activity_logs"."properties" IS 'ویژگی‌ها: مقادیر قدیم/جدید';
COMMENT ON COLUMN "activity_logs"."event" IS 'رویداد: created, updated, deleted';
COMMENT ON COLUMN "activity_logs"."ip_address" IS 'آدرس IP';
COMMENT ON COLUMN "activity_logs"."user_agent" IS 'User Agent';

CREATE INDEX "idx_activity_logs_subject" ON "activity_logs"("subject_type", "subject_id");
CREATE INDEX "idx_activity_logs_causer" ON "activity_logs"("causer_type", "causer_id");
CREATE INDEX "idx_activity_logs_event" ON "activity_logs"("event");
CREATE INDEX "idx_activity_logs_created_at" ON "activity_logs"("created_at");


-- System Alerts Table
CREATE TABLE IF NOT EXISTS "system_alerts" (
    "id" BIGSERIAL NOT NULL,
    "type" VARCHAR(50) NOT NULL,
    "title" VARCHAR(500) NOT NULL,
    "message" TEXT NOT NULL,
    "context" JSONB,
    "is_resolved" BOOLEAN DEFAULT FALSE,
    "resolved_at" TIMESTAMP,
    "resolved_by" BIGINT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("resolved_by") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "system_alerts"."type" IS 'نوع: info, warning, error, critical';
COMMENT ON COLUMN "system_alerts"."title" IS 'عنوان';
COMMENT ON COLUMN "system_alerts"."message" IS 'پیام';
COMMENT ON COLUMN "system_alerts"."context" IS 'داده‌های مرتبط';
COMMENT ON COLUMN "system_alerts"."is_resolved" IS 'حل شده';
COMMENT ON COLUMN "system_alerts"."resolved_at" IS 'تاریخ حل';
COMMENT ON COLUMN "system_alerts"."resolved_by" IS 'حل شده توسط';

CREATE INDEX "idx_system_alerts_type" ON "system_alerts"("type");
CREATE INDEX "idx_system_alerts_is_resolved" ON "system_alerts"("is_resolved");


-- =====================================================
-- 15. CART & WISHLIST TABLES
-- =====================================================

-- Carts Table
CREATE TABLE IF NOT EXISTS "carts" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT,
    "session_id" VARCHAR(255),
    "cart_type" VARCHAR(50) DEFAULT 'current',
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "carts"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "carts"."session_id" IS 'شناسه نشست (برای کاربران مهمان)';
COMMENT ON COLUMN "carts"."cart_type" IS 'نوع سبد: current, future';

CREATE INDEX "idx_carts_user_id" ON "carts"("user_id");
CREATE INDEX "idx_carts_session_id" ON "carts"("session_id");
CREATE INDEX "idx_carts_cart_type" ON "carts"("cart_type");


-- Cart Items Table
CREATE TABLE IF NOT EXISTS "cart_items" (
    "id" BIGSERIAL NOT NULL,
    "cart_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "product_variant_id" BIGINT,
    "quantity" INTEGER NOT NULL DEFAULT 1,
    "price_snapshot" DECIMAL(15, 2),
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("cart_id") REFERENCES "carts"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_variant_id") REFERENCES "product_variants"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "cart_items"."cart_id" IS 'شناسه سبد';
COMMENT ON COLUMN "cart_items"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "cart_items"."product_variant_id" IS 'شناسه تنوع محصول';
COMMENT ON COLUMN "cart_items"."quantity" IS 'تعداد';
COMMENT ON COLUMN "cart_items"."price_snapshot" IS 'قیمت در زمان افزودن';

CREATE INDEX "idx_cart_items_cart_id" ON "cart_items"("cart_id");
CREATE INDEX "idx_cart_items_product_id" ON "cart_items"("product_id");


-- Wishlists Table
CREATE TABLE IF NOT EXISTS "wishlists" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "name" VARCHAR(255) DEFAULT 'My Wishlist',
    "is_public" BOOLEAN DEFAULT FALSE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "wishlists"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "wishlists"."name" IS 'نام لیست علاقه‌مندی‌ها';
COMMENT ON COLUMN "wishlists"."is_public" IS 'عمومی';

CREATE INDEX "idx_wishlists_user_id" ON "wishlists"("user_id");


-- Wishlist Product Pivot Table
CREATE TABLE IF NOT EXISTS "product_wishlist" (
    "id" BIGSERIAL NOT NULL,
    "wishlist_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("wishlist_id") REFERENCES "wishlists"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    UNIQUE("wishlist_id", "product_id")
);

COMMENT ON TABLE "product_wishlist" IS 'جدول رابطه محصولات و لیست علاقه‌مندی‌ها';

CREATE INDEX "idx_product_wishlist_wishlist_id" ON "product_wishlist"("wishlist_id");
CREATE INDEX "idx_product_wishlist_product_id" ON "product_wishlist"("product_id");


-- =====================================================
-- 16. INTEGRATION TABLES
-- =====================================================

-- Hamkaran Sync Table
CREATE TABLE IF NOT EXISTS "hamkaran_syncs" (
    "id" BIGSERIAL NOT NULL,
    "sync_type" VARCHAR(100) NOT NULL,
    "status" VARCHAR(50) DEFAULT 'pending',
    "data" JSONB,
    "response" JSONB,
    "error_message" TEXT,
    "synced_records" INTEGER DEFAULT 0,
    "failed_records" INTEGER DEFAULT 0,
    "started_at" TIMESTAMP,
    "completed_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "hamkaran_syncs"."sync_type" IS 'نوع همگام‌سازی: product_import, price_update, stock_update, order_export, installment_sync';
COMMENT ON COLUMN "hamkaran_syncs"."status" IS 'وضعیت: pending, processing, completed, failed';
COMMENT ON COLUMN "hamkaran_syncs"."data" IS 'داده‌های همگام‌سازی';
COMMENT ON COLUMN "hamkaran_syncs"."response" IS 'پاسخ';
COMMENT ON COLUMN "hamkaran_syncs"."error_message" IS 'پیام خطا';
COMMENT ON COLUMN "hamkaran_syncs"."synced_records" IS 'تعداد رکوردهای همگام شده';
COMMENT ON COLUMN "hamkaran_syncs"."failed_records" IS 'تعداد رکوردهای ناموفق';
COMMENT ON COLUMN "hamkaran_syncs"."started_at" IS 'تاریخ شروع';
COMMENT ON COLUMN "hamkaran_syncs"."completed_at" IS 'تاریخ اتمام';

CREATE INDEX "idx_hamkaran_syncs_sync_type" ON "hamkaran_syncs"("sync_type");
CREATE INDEX "idx_hamkaran_syncs_status" ON "hamkaran_syncs"("status");


-- Torob Price Sync Table
CREATE TABLE IF NOT EXISTS "torob_price_syncs" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "torob_price" DECIMAL(15, 2),
    "our_price" DECIMAL(15, 2),
    "price_difference" DECIMAL(15, 2),
    "competitor_count" INTEGER DEFAULT 0,
    "last_synced_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "torob_price_syncs"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "torob_price_syncs"."torob_price" IS 'قیمت ترب';
COMMENT ON COLUMN "torob_price_syncs"."our_price" IS 'قیمت ما';
COMMENT ON COLUMN "torob_price_syncs"."price_difference" IS 'اختلاف قیمت';
COMMENT ON COLUMN "torob_price_syncs"."competitor_count" IS 'تعداد رقبا';
COMMENT ON COLUMN "torob_price_syncs"."last_synced_at" IS 'آخرین همگام‌سازی';

CREATE INDEX "idx_torob_price_syncs_product_id" ON "torob_price_syncs"("product_id");



-- =====================================================
-- 17. AVA BUSINESS (B2B) TABLES
-- =====================================================

-- Contract Prices Table
CREATE TABLE IF NOT EXISTS "contract_prices" (
    "id" BIGSERIAL NOT NULL,
    "user_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "contract_number" VARCHAR(100),
    "unit_price" DECIMAL(15, 2) NOT NULL,
    "min_quantity" INTEGER DEFAULT 1,
    "max_quantity" INTEGER,
    "discount_percentage" DECIMAL(5, 2),
    "valid_from" TIMESTAMP,
    "valid_until" TIMESTAMP,
    "terms" TEXT,
    "is_active" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE
);

COMMENT ON COLUMN "contract_prices"."user_id" IS 'شناسه کاربر حقوقی';
COMMENT ON COLUMN "contract_prices"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "contract_prices"."contract_number" IS 'شماره قرارداد';
COMMENT ON COLUMN "contract_prices"."unit_price" IS 'قیمت واحد';
COMMENT ON COLUMN "contract_prices"."min_quantity" IS 'حداقل تعداد';
COMMENT ON COLUMN "contract_prices"."max_quantity" IS 'حداکثر تعداد';
COMMENT ON COLUMN "contract_prices"."discount_percentage" IS 'درصد تخفیف';
COMMENT ON COLUMN "contract_prices"."valid_from" IS 'معتبر از';
COMMENT ON COLUMN "contract_prices"."valid_until" IS 'معتبر تا';
COMMENT ON COLUMN "contract_prices"."terms" IS 'شرایط';
COMMENT ON COLUMN "contract_prices"."is_active" IS 'وضعیت فعال';

CREATE INDEX "idx_contract_prices_user_id" ON "contract_prices"("user_id");
CREATE INDEX "idx_contract_prices_product_id" ON "contract_prices"("product_id");


-- Tiered Discounts Table
CREATE TABLE IF NOT EXISTS "tiered_discounts" (
    "id" BIGSERIAL NOT NULL,
    "product_id" BIGINT NOT NULL,
    "user_group_id" BIGINT,
    "min_quantity" INTEGER NOT NULL,
    "max_quantity" INTEGER,
    "discount_percentage" DECIMAL(5, 2),
    "discount_amount" DECIMAL(15, 2),
    "is_active" BOOLEAN DEFAULT TRUE,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE CASCADE,
    FOREIGN KEY("user_group_id") REFERENCES "user_groups"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "tiered_discounts"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "tiered_discounts"."user_group_id" IS 'شناسه گروه کاربری';
COMMENT ON COLUMN "tiered_discounts"."min_quantity" IS 'حداقل تعداد';
COMMENT ON COLUMN "tiered_discounts"."max_quantity" IS 'حداکثر تعداد';
COMMENT ON COLUMN "tiered_discounts"."discount_percentage" IS 'درصد تخفیف';
COMMENT ON COLUMN "tiered_discounts"."discount_amount" IS 'مبلغ تخفیف';
COMMENT ON COLUMN "tiered_discounts"."is_active" IS 'وضعیت فعال';

CREATE INDEX "idx_tiered_discounts_product_id" ON "tiered_discounts"("product_id");
CREATE INDEX "idx_tiered_discounts_user_group_id" ON "tiered_discounts"("user_group_id");


-- Proforma Invoices Table
CREATE TABLE IF NOT EXISTS "proforma_invoices" (
    "id" BIGSERIAL NOT NULL,
    "invoice_number" VARCHAR(100) UNIQUE NOT NULL,
    "user_id" BIGINT NOT NULL,
    "status" VARCHAR(50) DEFAULT 'draft',
    "subtotal" DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    "tax_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "discount_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "total_amount" DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    "valid_until" TIMESTAMP,
    "notes" TEXT,
    "converted_order_id" BIGINT,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE RESTRICT,
    FOREIGN KEY("converted_order_id") REFERENCES "orders"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "proforma_invoices"."invoice_number" IS 'شماره پیش‌فاکتور';
COMMENT ON COLUMN "proforma_invoices"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "proforma_invoices"."status" IS 'وضعیت: draft, sent, accepted, converted_to_order';
COMMENT ON COLUMN "proforma_invoices"."subtotal" IS 'جمع فرعی';
COMMENT ON COLUMN "proforma_invoices"."tax_amount" IS 'مبلغ مالیات';
COMMENT ON COLUMN "proforma_invoices"."discount_amount" IS 'مبلغ تخفیف';
COMMENT ON COLUMN "proforma_invoices"."total_amount" IS 'مبلغ کل';
COMMENT ON COLUMN "proforma_invoices"."valid_until" IS 'معتبر تا';
COMMENT ON COLUMN "proforma_invoices"."notes" IS 'یادداشت‌ها';
COMMENT ON COLUMN "proforma_invoices"."converted_order_id" IS 'شناسه سفارش تبدیل شده';

CREATE INDEX "idx_proforma_invoices_invoice_number" ON "proforma_invoices"("invoice_number");
CREATE INDEX "idx_proforma_invoices_user_id" ON "proforma_invoices"("user_id");
CREATE INDEX "idx_proforma_invoices_status" ON "proforma_invoices"("status");


-- Proforma Invoice Items Table
CREATE TABLE IF NOT EXISTS "proforma_invoice_items" (
    "id" BIGSERIAL NOT NULL,
    "proforma_invoice_id" BIGINT NOT NULL,
    "product_id" BIGINT NOT NULL,
    "quantity" INTEGER NOT NULL DEFAULT 1,
    "unit_price" DECIMAL(15, 2) NOT NULL,
    "discount_percentage" DECIMAL(5, 2) DEFAULT 0.00,
    "tax_percentage" DECIMAL(5, 2) DEFAULT 0.00,
    "total_price" DECIMAL(15, 2) NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("proforma_invoice_id") REFERENCES "proforma_invoices"("id") ON DELETE CASCADE,
    FOREIGN KEY("product_id") REFERENCES "products"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "proforma_invoice_items"."proforma_invoice_id" IS 'شناسه پیش‌فاکتور';
COMMENT ON COLUMN "proforma_invoice_items"."product_id" IS 'شناسه محصول';
COMMENT ON COLUMN "proforma_invoice_items"."quantity" IS 'تعداد';
COMMENT ON COLUMN "proforma_invoice_items"."unit_price" IS 'قیمت واحد';
COMMENT ON COLUMN "proforma_invoice_items"."discount_percentage" IS 'درصد تخفیف';
COMMENT ON COLUMN "proforma_invoice_items"."tax_percentage" IS 'درصد مالیات';
COMMENT ON COLUMN "proforma_invoice_items"."total_price" IS 'قیمت کل';

CREATE INDEX "idx_proforma_invoice_items_proforma_id" ON "proforma_invoice_items"("proforma_invoice_id");
CREATE INDEX "idx_proforma_invoice_items_product_id" ON "proforma_invoice_items"("product_id");


-- Official Invoices Table
CREATE TABLE IF NOT EXISTS "official_invoices" (
    "id" BIGSERIAL NOT NULL,
    "invoice_number" VARCHAR(100) UNIQUE NOT NULL,
    "order_id" BIGINT NOT NULL,
    "user_id" BIGINT NOT NULL,
    "issue_date" DATE NOT NULL,
    "due_date" DATE,
    "subtotal" DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    "tax_amount" DECIMAL(15, 2) DEFAULT 0.00,
    "total_amount" DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    "tax_id_number" VARCHAR(50),
    "economic_code" VARCHAR(50),
    "invoice_type" VARCHAR(50),
    "accounting_sync_status" VARCHAR(50) DEFAULT 'pending',
    "hamkaran_invoice_id" VARCHAR(100),
    "pdf_path" VARCHAR(500),
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("order_id") REFERENCES "orders"("id") ON DELETE RESTRICT,
    FOREIGN KEY("user_id") REFERENCES "users"("id") ON DELETE RESTRICT
);

COMMENT ON COLUMN "official_invoices"."invoice_number" IS 'شماره فاکتور رسمی';
COMMENT ON COLUMN "official_invoices"."order_id" IS 'شناسه سفارش';
COMMENT ON COLUMN "official_invoices"."user_id" IS 'شناسه کاربر';
COMMENT ON COLUMN "official_invoices"."issue_date" IS 'تاریخ صدور';
COMMENT ON COLUMN "official_invoices"."due_date" IS 'تاریخ سررسید';
COMMENT ON COLUMN "official_invoices"."subtotal" IS 'جمع فرعی';
COMMENT ON COLUMN "official_invoices"."tax_amount" IS 'مبلغ مالیات';
COMMENT ON COLUMN "official_invoices"."total_amount" IS 'مبلغ کل';
COMMENT ON COLUMN "official_invoices"."tax_id_number" IS 'شناسه مالیاتی';
COMMENT ON COLUMN "official_invoices"."economic_code" IS 'کد اقتصادی';
COMMENT ON COLUMN "official_invoices"."invoice_type" IS 'نوع فاکتور: cash, installment';
COMMENT ON COLUMN "official_invoices"."accounting_sync_status" IS 'وضعیت همگام‌سازی حسابداری: pending, synced';
COMMENT ON COLUMN "official_invoices"."hamkaran_invoice_id" IS 'شناسه فاکتور در همکاران';
COMMENT ON COLUMN "official_invoices"."pdf_path" IS 'مسیر فایل PDF';

CREATE INDEX "idx_official_invoices_invoice_number" ON "official_invoices"("invoice_number");
CREATE INDEX "idx_official_invoices_order_id" ON "official_invoices"("order_id");
CREATE INDEX "idx_official_invoices_user_id" ON "official_invoices"("user_id");


-- =====================================================
-- 18. SUPPORT DASHBOARD TABLES
-- =====================================================

-- VoIP Calls Table
CREATE TABLE IF NOT EXISTS "voip_calls" (
    "id" BIGSERIAL NOT NULL,
    "support_user_id" BIGINT NOT NULL,
    "customer_user_id" BIGINT,
    "call_direction" VARCHAR(50),
    "phone_number" VARCHAR(20),
    "duration" INTEGER DEFAULT 0,
    "call_status" VARCHAR(50),
    "recording_url" VARCHAR(500),
    "notes" TEXT,
    "started_at" TIMESTAMP,
    "ended_at" TIMESTAMP,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("support_user_id") REFERENCES "users"("id") ON DELETE CASCADE,
    FOREIGN KEY("customer_user_id") REFERENCES "users"("id") ON DELETE SET NULL
);

COMMENT ON COLUMN "voip_calls"."support_user_id" IS 'شناسه کاربر پشتیبانی';
COMMENT ON COLUMN "voip_calls"."customer_user_id" IS 'شناسه کاربر مشتری';
COMMENT ON COLUMN "voip_calls"."call_direction" IS 'جهت تماس: inbound, outbound';
COMMENT ON COLUMN "voip_calls"."phone_number" IS 'شماره تلفن';
COMMENT ON COLUMN "voip_calls"."duration" IS 'مدت زمان (ثانیه)';
COMMENT ON COLUMN "voip_calls"."call_status" IS 'وضعیت تماس: answered, missed, busy, failed';
COMMENT ON COLUMN "voip_calls"."recording_url" IS 'آدرس ضبط تماس';
COMMENT ON COLUMN "voip_calls"."notes" IS 'یادداشت‌ها';
COMMENT ON COLUMN "voip_calls"."started_at" IS 'تاریخ شروع';
COMMENT ON COLUMN "voip_calls"."ended_at" IS 'تاریخ پایان';

CREATE INDEX "idx_voip_calls_support_user_id" ON "voip_calls"("support_user_id");
CREATE INDEX "idx_voip_calls_customer_user_id" ON "voip_calls"("customer_user_id");
CREATE INDEX "idx_voip_calls_call_status" ON "voip_calls"("call_status");


-- Knowledge Base Table
CREATE TABLE IF NOT EXISTS "knowledge_bases" (
    "id" BIGSERIAL NOT NULL,
    "title" VARCHAR(500) NOT NULL,
    "slug" VARCHAR(500) UNIQUE NOT NULL,
    "content" TEXT,
    "category" VARCHAR(100),
    "target_audience" VARCHAR(50),
    "order" INTEGER DEFAULT 0,
    "is_published" BOOLEAN DEFAULT FALSE,
    "views_count" INTEGER DEFAULT 0,
    "helpful_count" INTEGER DEFAULT 0,
    "not_helpful_count" INTEGER DEFAULT 0,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id")
);

COMMENT ON COLUMN "knowledge_bases"."title" IS 'عنوان';
COMMENT ON COLUMN "knowledge_bases"."slug" IS 'اسلاگ';
COMMENT ON COLUMN "knowledge_bases"."content" IS 'محتوا';
COMMENT ON COLUMN "knowledge_bases"."category" IS 'دسته‌بندی: vendor_guide, user_guide, faq';
COMMENT ON COLUMN "knowledge_bases"."target_audience" IS 'مخاطب: vendor, customer, admin, all';
COMMENT ON COLUMN "knowledge_bases"."order" IS 'ترتیب نمایش';
COMMENT ON COLUMN "knowledge_bases"."is_published" IS 'منتشر شده';
COMMENT ON COLUMN "knowledge_bases"."views_count" IS 'تعداد بازدید';
COMMENT ON COLUMN "knowledge_bases"."helpful_count" IS 'تعداد مفید بودن';
COMMENT ON COLUMN "knowledge_bases"."not_helpful_count" IS 'تعداد مفید نبودن';

CREATE INDEX "idx_knowledge_bases_slug" ON "knowledge_bases"("slug");
CREATE INDEX "idx_knowledge_bases_category" ON "knowledge_bases"("category");
CREATE INDEX "idx_knowledge_bases_target_audience" ON "knowledge_bases"("target_audience");
CREATE INDEX "idx_knowledge_bases_is_published" ON "knowledge_bases"("is_published");


-- Knowledge Base Tag Pivot Table
CREATE TABLE IF NOT EXISTS "knowledge_base_post_tag" (
    "id" BIGSERIAL NOT NULL,
    "knowledge_base_id" BIGINT NOT NULL,
    "post_tag_id" BIGINT NOT NULL,
    "created_at" TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY("id"),
    FOREIGN KEY("knowledge_base_id") REFERENCES "knowledge_bases"("id") ON DELETE CASCADE,
    FOREIGN KEY("post_tag_id") REFERENCES "post_tags"("id") ON DELETE CASCADE,
    UNIQUE("knowledge_base_id", "post_tag_id")
);

COMMENT ON TABLE "knowledge_base_post_tag" IS 'جدول رابطه پایگاه دانش و برچسب‌ها';

CREATE INDEX "idx_kb_tag_kb_id" ON "knowledge_base_post_tag"("knowledge_base_id");
CREATE INDEX "idx_kb_tag_tag_id" ON "knowledge_base_post_tag"("post_tag_id");


-- =====================================================
-- END OF SCHEMA
-- =====================================================