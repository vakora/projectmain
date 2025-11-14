# CLAUDE.md - AI Assistant Guide for Multi-Vendor E-Commerce Platform

**Last Updated:** 2025-11-14
**Project Version:** Laravel 11.x + Filament 4.1
**Target:** AI Assistants (Claude, GPT, etc.)

---

## 📋 Table of Contents

1. [Project Overview](#project-overview)
2. [Technology Stack](#technology-stack)
3. [Architecture & Design Patterns](#architecture--design-patterns)
4. [Directory Structure](#directory-structure)
5. [Key Components & Features](#key-components--features)
6. [Database Schema](#database-schema)
7. [Development Workflow](#development-workflow)
8. [Code Conventions & Standards](#code-conventions--standards)
9. [Filament V4 Guidelines](#filament-v4-guidelines)
10. [Testing Guidelines](#testing-guidelines)
11. [Common Commands](#common-commands)
12. [Important Notes for AI Assistants](#important-notes-for-ai-assistants)
13. [File Locations Reference](#file-locations-reference)

---

## 📌 Project Overview

### What is This Project?

This is a **production-ready Multi-Vendor E-Commerce Platform** built specifically for the **Iranian market**. The platform supports:

- **Multi-vendor marketplace** (vendors can sell products independently)
- **Installment payment system** (buy now, pay later)
- **Persian/Farsi language support** (full RTL support)
- **Shahkar verification** (Iranian national identity system)
- **Legal customer accounts** (B2B support)
- **Customer loyalty program** (points and rewards)
- **Advanced SEO features**
- **Rich content management**
- **VoIP integration** for customer support
- **WooCommerce import** capabilities

### Target Audience
- Iranian e-commerce businesses
- Multi-vendor marketplaces
- B2B and B2C platforms

### Project Goals
1. Provide a comprehensive e-commerce solution
2. Support Persian language and Iranian business requirements
3. Enable multiple vendors to sell on one platform
4. Offer flexible payment options including installments
5. Maintain high code quality and best practices

---

## 🛠️ Technology Stack

### Backend
- **Framework:** Laravel 11.x (PHP 8.2+)
- **Admin Panel:** Filament 4.1
- **Database:** PostgreSQL 18 (103+ tables)
- **Authentication:** Laravel Sanctum
- **Media Management:** Spatie Media Library v11
- **Activity Logging:** Spatie Activity Log v4
- **Search:** Laravel Scout
- **Queue System:** Laravel Queue

### Frontend
- **Build Tool:** Vite 7.0.7
- **CSS Framework:** TailwindCSS 4.0
- **Build Plugin:** Laravel Vite Plugin 2.0
- **UI Components:** Livewire v4 (planned)
- **Rich Editor:** Custom Filament Rich Editor with fullscreen support

### Additional Technologies
- **Date/Time:** Jalali/Persian calendar support (Verta, Morilog/Jalali, Ariaieboy/Filament-Jalali)
- **Image Processing:** Intervention Image 3.0
- **API Integration:** WooCommerce REST API
- **VoIP:** Custom webhook integration

### Development Tools
- **Testing:** PHPUnit 11.5.3
- **Code Style:** Laravel Pint
- **Debugging:** Laravel Pail
- **Mocking:** Mockery
- **Package Manager (PHP):** Composer
- **Package Manager (JS):** npm

---

## 🏗️ Architecture & Design Patterns

### Application Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        Public Web                           │
│                    (Laravel Routes)                         │
└────────────────────────┬────────────────────────────────────┘
                         │
         ┌───────────────┴───────────────┐
         │                               │
┌────────▼─────────┐          ┌─────────▼────────────┐
│   Admin Panel    │          │     API Routes       │
│  (Filament 4.1)  │          │   (Sanctum Auth)     │
└────────┬─────────┘          └─────────┬────────────┘
         │                               │
         └───────────────┬───────────────┘
                         │
         ┌───────────────▼────────────────┐
         │      Application Layer         │
         │  (Controllers, Services,       │
         │   Observers, Events)           │
         └───────────────┬────────────────┘
                         │
         ┌───────────────▼────────────────┐
         │        Model Layer             │
         │   (Eloquent ORM, 88 Models)    │
         └───────────────┬────────────────┘
                         │
         ┌───────────────▼────────────────┐
         │    Database Layer              │
         │  (PostgreSQL 18, 103 Tables)   │
         └────────────────────────────────┘
```

### Design Patterns Used

1. **MVC (Model-View-Controller)** - Laravel's core pattern
2. **Repository Pattern** - Services for complex business logic
3. **Observer Pattern** - ProductObserver for automatic sale price cleanup
4. **Factory Pattern** - PaymentGatewayFactory for payment processing
5. **Service Layer Pattern** - WooCommerceService, MediaLibrary services
6. **Event-Driven Architecture** - Events & Listeners for VoIP, notifications
7. **Trait Pattern** - HasPermissions, HasMedia for reusable functionality
8. **Dependency Injection** - Laravel's service container

### Key Architectural Decisions

1. **PostgreSQL over MySQL** - Better support for complex queries and JSON operations
2. **Filament over custom admin** - Rapid admin panel development with modern UI
3. **Sanctum for API** - Lightweight authentication for API endpoints
4. **Spatie packages** - Industry-standard packages for media and logging
5. **Persian-first approach** - All labels, validations in Farsi
6. **Multi-tenancy via vendors** - Vendors are isolated with their own products/orders

---

## 📁 Directory Structure

```
/home/user/projectmain/
│
├── app/                           # Application core
│   ├── Console/
│   │   ├── Commands/             # Custom artisan commands
│   │   │   ├── CreateFilamentUser.php
│   │   │   ├── CleanExpiredSales.php
│   │   │   └── WooCommerce/      # WooCommerce import commands
│   │   └── Kernel.php
│   │
│   ├── Events/                   # Application events
│   │   └── IncomingCallReceived.php
│   │
│   ├── Exceptions/               # Exception handlers
│   │   └── Handler.php
│   │
│   ├── Filament/                 # Filament admin panel
│   │   ├── Resources/           # 27 admin resources
│   │   │   ├── ProductResource.php
│   │   │   ├── OrderResource.php
│   │   │   ├── UserResource.php
│   │   │   └── ... (24 more)
│   │   ├── Widgets/             # Dashboard widgets (6 total)
│   │   └── Pages/               # Custom admin pages
│   │
│   ├── Helpers/                  # Helper functions
│   │   ├── ContentHelpers.php   # Slug maker, discount codes
│   │   └── PriceHelper.php      # Price formatting, Rial/Toman conversion
│   │
│   ├── Http/
│   │   ├── Controllers/         # API & Web controllers
│   │   │   ├── Api/
│   │   │   │   └── VoipWebhookController.php
│   │   │   └── Controller.php
│   │   ├── Middleware/          # Custom middleware
│   │   └── Requests/            # Form requests
│   │
│   ├── Listeners/                # Event listeners
│   │   └── NotifyAdminsAboutCall.php
│   │
│   ├── Models/                   # Eloquent models (88 models)
│   │   ├── Product.php
│   │   ├── Order.php
│   │   ├── User.php
│   │   ├── Vendor.php
│   │   └── ... (84 more)
│   │
│   ├── Observers/                # Model observers
│   │   └── ProductObserver.php
│   │
│   ├── Policies/                 # Authorization policies
│   │
│   ├── Providers/                # Service providers
│   │   ├── AppServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   ├── Filament/
│   │   │   └── BackendPanelProvider.php
│   │   └── FilamentRichEditorServiceProvider.php
│   │
│   ├── Services/                 # Business logic services
│   │   ├── WooCommerceService.php
│   │   ├── WooCommerceImportService.php
│   │   ├── Payment/             # Payment gateway services
│   │   └── MediaLibrary/        # Media handling
│   │
│   └── Traits/                   # Reusable traits
│       ├── HasPermissions.php
│       └── HasMedia.php
│
├── bootstrap/                     # Laravel bootstrap
│
├── config/                        # Configuration files
│   ├── app.php                   # App config
│   ├── database.php              # DB connections (PostgreSQL)
│   ├── filament.php              # Filament config
│   ├── media-library.php         # Spatie media config
│   ├── woocommerce.php           # WooCommerce integration
│   └── ... (15+ config files)
│
├── database/
│   ├── factories/                # Model factories
│   ├── migrations/               # 114 migration files
│   └── seeders/                  # Database seeders
│       ├── AdminUserSeeder.php
│       ├── ProvinceAndCitySeeder.php
│       ├── RoleSeeder.php
│       └── ... (more seeders)
│
├── docs/                          # Documentation
│
├── lang/                          # Localization files (Persian)
│   └── fa/                       # Farsi translations
│
├── public/                        # Public web root
│   ├── index.php                 # Entry point
│   ├── css/                      # Compiled CSS
│   ├── js/                       # Compiled JS
│   ├── fonts/                    # Web fonts
│   └── images/                   # Static images
│
├── resources/
│   ├── css/                      # Source stylesheets
│   │   └── app.css
│   ├── js/                       # Source JavaScript
│   │   └── app.js
│   └── views/                    # Blade templates
│       ├── admin/
│       ├── filament/
│       ├── livewire/
│       ├── media-manager/
│       └── welcome.blade.php
│
├── routes/
│   ├── web.php                   # Web routes
│   ├── api.php                   # API routes (Sanctum protected)
│   └── console.php               # Artisan commands
│
├── storage/
│   ├── app/                      # File storage
│   ├── framework/                # Framework cache/sessions
│   └── logs/                     # Application logs
│
├── tests/                         # PHPUnit tests
│   ├── Feature/                  # Feature tests
│   ├── Unit/                     # Unit tests
│   └── TestCase.php
│
├── vendor/                        # Composer dependencies (gitignored)
│
├── .editorconfig                  # Editor configuration
├── .env.example                   # Environment template
├── .gitignore                     # Git ignore rules
├── artisan                        # Laravel CLI
├── composer.json                  # PHP dependencies
├── composer.lock                  # Dependency lock file
├── package.json                   # Node dependencies
├── phpunit.xml                    # PHPUnit configuration
├── vite.config.js                 # Vite build configuration
├── CLAUDE.md                      # This file
├── QWEN.md                        # Filament v4 generation rules
├── Task.md                        # Task list
├── Migration Guide.md             # Migration instructions
└── README.md                      # Project readme
```

---

## 🔑 Key Components & Features

### 1. Product Management System

**Models:**
- `Product` - Main product model with variants support
- `ProductCategory` - Hierarchical categories
- `ProductVariant` - Size, color variations
- `ProductAttribute` / `ProductAttributeValue` - Custom attributes
- `ProductFeature` - Product features
- `ProductLabel` - "New", "Featured" badges
- `ProductTag` - Tagging system
- `ProductDiscount` - Discount management
- `ProductQuestion` - Customer Q&A
- `Brand` - Product brands

**Key Features:**
- Simple and variable products
- Sale pricing with date ranges (auto-cleanup via ProductObserver)
- Stock management with history tracking
- Price history tracking
- Product variants (e.g., size, color)
- Custom attributes
- Multi-category support
- Reviews and ratings
- Product Q&A
- Wishlist support
- Price alert subscriptions
- SEO metadata per product

**File Locations:**
- Models: `/home/user/projectmain/app/Models/Product*.php`
- Admin Resource: `/home/user/projectmain/app/Filament/Resources/ProductResource.php`

### 2. Order Management System

**Models:**
- `Order` - Main order model
- `OrderItem` - Line items
- `OrderStatusHistory` - Status tracking
- `OrderReturn` / `OrderReturnItem` - Returns management
- `Factor` - Invoice generation
- `Transaction` - Payment transactions
- `Cart` / `CartItem` - Shopping cart
- `ProformaInvoice` / `ProformaInvoiceItem` - Pro forma invoices

**Order Statuses:**
- `pending` - Order placed, awaiting payment
- `processing` - Payment confirmed, preparing shipment
- `shipped` - Order shipped
- `delivered` - Order delivered
- `cancelled` - Order cancelled
- `returned` - Order returned

**Payment Methods:**
- `online` - Online payment gateways
- `cash` - Cash on delivery
- `installment` - Buy now, pay later

**File Locations:**
- Models: `/home/user/projectmain/app/Models/Order*.php`
- Admin Resource: `/home/user/projectmain/app/Filament/Resources/OrderResource.php`

### 3. User & Authentication System

**Models:**
- `User` - Main user model
- `UserProfile` - Extended user info
- `UserAddress` - Multiple addresses
- `UserGroup` - User segmentation
- `Role` - User roles
- `Permission` - Granular permissions
- `LegalRequest` - Business account requests

**User Types:**
- `admin` - Platform administrators
- `customer` - Regular customers
- `vendor` - Sellers on the platform
- `legal_customer` - Business customers (B2B)

**User Statuses:**
- `active` - Active users
- `inactive` - Inactive users
- `banned` - Banned users

**Special Features:**
- Shahkar verification (Iranian national ID verification)
- Legal customer support (businesses)
- Role-based access control (HasPermissions trait)
- Phone and email verification
- Multiple shipping addresses

**File Locations:**
- Models: `/home/user/projectmain/app/Models/User*.php`
- Traits: `/home/user/projectmain/app/Traits/HasPermissions.php`
- Admin Resource: `/home/user/projectmain/app/Filament/Resources/UserResource.php`

### 4. Multi-Vendor System

**Models:**
- `Vendor` - Vendor profiles
- `VendorWorkingPlace` - Vendor locations
- `VendorFinance` - Financial tracking
- `VendorRating` - Vendor ratings

**Features:**
- Each vendor has their own products
- Commission-based pricing
- Vendor ratings and reviews
- Multiple working locations
- Financial management (settlements, commissions)
- Shahkar verification

**File Locations:**
- Models: `/home/user/projectmain/app/Models/Vendor*.php`
- Admin Resource: `/home/user/projectmain/app/Filament/Resources/VendorResource.php`

### 5. Installment Payment System

**Models:**
- `InstallmentPlan` - Payment plans (3, 6, 12 months)
- `InstallmentCredit` - User credit limits
- `InstallmentOrder` - Installment purchases
- `InstallmentPayment` - Payment tracking
- `InstallmentNegotiation` - Price negotiation
- `ContractPrice` - Contract-based pricing

**Features:**
- Multiple installment plans
- Credit limit management per user
- Automatic payment reminders
- Negotiation system for large orders
- Contract pricing for B2B

**File Locations:**
- Models: `/home/user/projectmain/app/Models/Installment*.php`

### 6. Content Management System

**Models:**
- `Post` - Blog posts
- `PostCategory` - Blog categories
- `PostTag` - Blog tags
- `Page` - Static pages
- `Comment` - Comments (polymorphic)
- `Review` - Product reviews
- `Banner` - Marketing banners
- `Menu` - Navigation menus

**Features:**
- Blog system with categories and tags
- Static pages
- Rich content editor with custom blocks
- Comment system (works on posts and products)
- Product reviews with ratings
- Banner management
- Custom navigation menus

**File Locations:**
- Models: `/home/user/projectmain/app/Models/Post*.php`, `Page.php`, `Banner.php`
- Admin Resources: Multiple resources for posts, pages, banners

### 7. Customer Loyalty System

**Models:**
- `CustomerClubScore` - User loyalty scores
- `PointRule` - Point earning rules
- `PointTransaction` - Point transactions
- `Wishlist` / `ProductWishlist` - Wish lists
- `PriceAlertSubscription` - Price drop alerts

**Features:**
- Earn points on purchases
- Configurable point rules
- Wishlist functionality
- Price alert subscriptions
- Point redemption

**File Locations:**
- Models: `/home/user/projectmain/app/Models/CustomerClubScore.php`, `PointRule.php`, etc.

### 8. Shipping & Location System

**Models:**
- `ShippingMethod` - Delivery methods
- `ShippingZone` - Shipping zones
- `Province` - Iranian provinces
- `City` - Cities

**Features:**
- Multiple shipping methods
- Zone-based shipping rates
- Complete Iranian provinces and cities
- Address validation

**File Locations:**
- Models: `/home/user/projectmain/app/Models/ShippingMethod.php`, `Province.php`, `City.php`
- Seeder: `/home/user/projectmain/database/seeders/ProvinceAndCitySeeder.php`

### 9. Support Ticket System

**Models:**
- `Ticket` - Support tickets
- `TicketMessage` - Ticket messages
- `TicketAttachment` - File attachments

**Features:**
- Customer support ticketing
- File attachments
- Status tracking (open, in_progress, resolved, closed)
- Priority levels
- Department routing

**File Locations:**
- Models: `/home/user/projectmain/app/Models/Ticket*.php`
- Admin Resource: `/home/user/projectmain/app/Filament/Resources/TicketResource.php`

### 10. SEO & Marketing

**Models:**
- `SeoMeta` - SEO metadata (polymorphic - works on products, categories, posts)
- `SeoSchemaTemplate` - Schema.org templates
- `Sitemap` - Sitemap generation
- `Redirect` - URL redirects (301, 302)

**Features:**
- Per-model SEO metadata
- Schema.org structured data
- Automatic sitemap generation
- URL redirect management
- Persian slug generation

**File Locations:**
- Models: `/home/user/projectmain/app/Models/Seo*.php`, `Redirect.php`
- Helper: `/home/user/projectmain/app/Helpers/ContentHelpers.php` (makePersianSlug)

### 11. VoIP Integration

**Models:**
- `CallLog` - VoIP call tracking

**Features:**
- Incoming call webhooks
- Call logging
- Active call tracking
- Admin notifications for incoming calls

**File Locations:**
- Controller: `/home/user/projectmain/app/Http/Controllers/Api/VoipWebhookController.php`
- Event: `/home/user/projectmain/app/Events/IncomingCallReceived.php`
- Listener: `/home/user/projectmain/app/Listeners/NotifyAdminsAboutCall.php`

### 12. Media Management

**Features:**
- Spatie Media Library integration
- Image conversions (thumbnails, responsive)
- File upload with validation
- Media picker in admin panel
- Support for images, documents, videos

**File Locations:**
- Config: `/home/user/projectmain/config/media-library.php`
- Trait: `/home/user/projectmain/app/Traits/HasMedia.php`
- Routes: `/home/user/projectmain/routes/api.php` (media endpoints)

### 13. WooCommerce Integration

**Features:**
- Import products from WooCommerce
- Import categories
- Import product features
- Sync pricing

**File Locations:**
- Service: `/home/user/projectmain/app/Services/WooCommerceService.php`
- Import Service: `/home/user/projectmain/app/Services/WooCommerceImportService.php`
- Commands: `/home/user/projectmain/app/Console/Commands/WooCommerce/`
- Config: `/home/user/projectmain/config/woocommerce.php`

### 14. Activity Logging

**Features:**
- Spatie Activity Log integration
- Track all model changes
- User action logging
- Admin activity monitoring

**Model:**
- `ActivityLog` (Spatie package)

**File Locations:**
- Config: `/home/user/projectmain/config/activitylog.php`

---

## 💾 Database Schema

### Overview
- **Total Tables:** 103+ tables
- **Database Engine:** PostgreSQL 18
- **Total Models:** 88 Eloquent models

### Key Database Design Decisions

1. **PostgreSQL over MySQL:** Better JSON support, full-text search, ILIKE for case-insensitive search
2. **Polymorphic Relations:** Comments, SeoMeta, Media work across multiple models
3. **Soft Deletes:** Most models use soft deletes for data recovery
4. **Timestamps:** All models track created_at and updated_at
5. **UUID Support:** Some models use UUIDs for security
6. **JSON Columns:** Used for flexible data storage (settings, metadata)

### Core Table Groups

**Product Tables (15+):**
- `products`, `product_categories`, `product_variants`, `product_attributes`, `product_attribute_values`, `product_features`, `product_labels`, `product_tags`, `product_discounts`, `product_questions`, `brands`, `product_category` (pivot), `reviews`, `stock_history`, `price_history`

**Order Tables (12+):**
- `orders`, `order_items`, `order_status_histories`, `order_returns`, `order_return_items`, `factors`, `transactions`, `carts`, `cart_items`, `proforma_invoices`, `proforma_invoice_items`, `tiered_discounts`

**User Tables (10+):**
- `users`, `user_profiles`, `user_addresses`, `user_groups`, `roles`, `permissions`, `role_user` (pivot), `permission_role` (pivot), `legal_requests`, `activity_log`

**Vendor Tables (5):**
- `vendors`, `vendor_working_places`, `vendor_finances`, `vendor_ratings`

**Installment Tables (6):**
- `installment_plans`, `installment_credits`, `installment_orders`, `installment_payments`, `installment_negotiations`, `contract_prices`

**Content Tables (10+):**
- `posts`, `post_categories`, `post_tags`, `pages`, `comments`, `reviews`, `banners`, `menus`

**Shipping Tables (4):**
- `shipping_methods`, `shipping_zones`, `provinces`, `cities`

**Loyalty Tables (5):**
- `customer_club_scores`, `point_rules`, `point_transactions`, `wishlists`, `product_wishlist` (pivot), `price_alert_subscriptions`

**Support Tables (3):**
- `tickets`, `ticket_messages`, `ticket_attachments`

**SEO Tables (4):**
- `seo_metas`, `seo_schema_templates`, `sitemaps`, `redirects`

**Other Tables:**
- `settings`, `system_alerts`, `call_logs`, `media` (Spatie), `payment_gateways`

### Important Relationships

```
User ──┬── hasOne: UserProfile
       ├── hasMany: UserAddress
       ├── hasMany: Order
       ├── hasMany: Review
       ├── hasMany: Ticket
       ├── belongsToMany: Role
       ├── belongsToMany: UserGroup
       └── hasOne: Vendor

Vendor ──┬── belongsTo: User
         ├── hasMany: Product
         ├── hasMany: Order
         ├── hasMany: VendorWorkingPlace
         └── hasMany: VendorRating

Product ──┬── belongsTo: Vendor
          ├── belongsTo: Brand
          ├── belongsToMany: ProductCategory
          ├── hasMany: ProductVariant
          ├── hasMany: ProductDiscount
          ├── hasMany: Review
          ├── hasMany: ProductQuestion
          ├── morphOne: SeoMeta
          └── morphMany: Media

Order ──┬── belongsTo: User
        ├── belongsTo: Vendor
        ├── hasMany: OrderItem
        ├── hasMany: OrderStatusHistory
        ├── hasMany: OrderReturn
        ├── hasMany: Transaction
        └── belongsTo: ShippingMethod

ProductCategory ──┬── belongsTo: parent (self)
                  ├── hasMany: children (self)
                  ├── belongsToMany: Product
                  └── morphOne: SeoMeta
```

---

## 🔄 Development Workflow

### Initial Setup

```bash
# Clone repository
git clone <repository-url>
cd projectmain

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=projectmain
# DB_USERNAME=postgres
# DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Create admin user
php artisan make:filament-user

# Link storage
php artisan storage:link

# Build frontend assets
npm run build

# Start development servers (all in one)
composer dev
# This runs: Laravel server + Queue worker + Pail logs + Vite
```

### Development Servers

**Option 1: All-in-One (Recommended)**
```bash
composer dev
# Starts: server (8000) + queue + logs + vite
```

**Option 2: Individual Servers**
```bash
# Terminal 1: Laravel dev server
php artisan serve

# Terminal 2: Vite dev server
npm run dev

# Terminal 3: Queue worker
php artisan queue:listen --tries=1

# Terminal 4: Log viewer
php artisan pail --timeout=0
```

### Git Workflow

```bash
# Feature branch workflow
git checkout -b feature/your-feature-name

# Make changes
# Commit regularly
git add .
git commit -m "feat: add feature description"

# Push to remote
git push origin feature/your-feature-name

# Create pull request
# After review, merge to main
```

### Deployment Workflow

```bash
# Pull latest changes
git pull origin main

# Install/update dependencies
composer install --optimize-autoloader --no-dev
npm install --production

# Run migrations
php artisan migrate --force

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Build assets
npm run build

# Restart queue workers
php artisan queue:restart

# Optimize
php artisan optimize
```

---

## 📝 Code Conventions & Standards

### PHP Code Style

**PSR Standards:**
- Follow PSR-12 coding standard
- Use Laravel Pint for automatic formatting

**EditorConfig Settings:**
```ini
charset = utf-8
end_of_line = lf
indent_size = 4
indent_style = space
insert_final_newline = true
trim_trailing_whitespace = true
```

**Naming Conventions:**
- **Classes:** PascalCase (e.g., `ProductResource`, `OrderController`)
- **Methods:** camelCase (e.g., `getNavigationIcon()`, `handleOrder()`)
- **Variables:** camelCase (e.g., `$userName`, `$orderTotal`)
- **Database Tables:** snake_case, plural (e.g., `products`, `order_items`)
- **Database Columns:** snake_case (e.g., `created_at`, `user_id`)
- **Routes:** kebab-case (e.g., `/admin/product-categories`)
- **Constants:** SCREAMING_SNAKE_CASE (e.g., `MAX_ITEMS`, `DEFAULT_STATUS`)

### File Organization

**Model Structure:**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    // 1. Constants
    const TYPE_SIMPLE = 'simple';
    const TYPE_VARIABLE = 'variable';

    // 2. Properties
    protected $fillable = [...];
    protected $casts = [...];
    protected $dates = [...];

    // 3. Relationships
    public function vendor() { ... }
    public function categories() { ... }

    // 4. Scopes
    public function scopeActive($query) { ... }

    // 5. Accessors & Mutators
    public function getFullNameAttribute() { ... }

    // 6. Methods
    public function calculateTotal() { ... }
}
```

**Controller Structure:**
```php
<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    // 1. Constructor
    public function __construct() { ... }

    // 2. RESTful methods (in order)
    public function index() { ... }
    public function create() { ... }
    public function store() { ... }
    public function show() { ... }
    public function edit() { ... }
    public function update() { ... }
    public function destroy() { ... }

    // 3. Custom methods
    public function customMethod() { ... }

    // 4. Private helper methods
    private function helperMethod() { ... }
}
```

### Database Conventions

**Migration Naming:**
- Create: `create_{table_name}_table`
- Modify: `add_{column}_to_{table}_table`
- Drop: `drop_{column}_from_{table}_table`

**Foreign Keys:**
- Always use `{model}_id` (e.g., `user_id`, `product_id`)
- Add foreign key constraints
- Define ON DELETE behavior (CASCADE, SET NULL, RESTRICT)

**Indexes:**
- Add indexes on foreign keys
- Add indexes on frequently queried columns
- Use unique indexes where appropriate

### Comments & Documentation

**PHP DocBlocks:**
```php
/**
 * Calculate the total price including discounts
 *
 * @param float $basePrice The base price before discounts
 * @param int $quantity Number of items
 * @return float The final calculated price
 */
public function calculateTotal(float $basePrice, int $quantity): float
{
    // Implementation
}
```

**Inline Comments:**
- Use comments to explain "why", not "what"
- Keep comments updated with code changes
- Use Persian comments for business logic specific to Iran

### Persian Language Guidelines

**Labels:**
- All user-facing text in Persian
- Use proper Persian terminology
- RTL-friendly layouts

**Validation Messages:**
```php
Forms\Components\TextInput::make('name')
    ->label('نام')
    ->required()
    ->maxLength(255)
    ->validationMessages([
        'required' => 'نام الزامی است.',
        'max' => 'نام نباید بیشتر از :max کاراکتر باشد.',
    ]),
```

### Helper Usage

**Price Formatting:**
```php
use function App\Helpers\format;
use function App\Helpers\toToman;

// Format price in Rials
$formatted = format(1000000); // "1,000,000"

// Convert and format in Toman
$toman = toToman(1000000, true); // "100,000 تومان"
```

**Slug Generation:**
```php
use function App\Helpers\makePersianSlug;

$slug = makePersianSlug('محصول جدید'); // "محصول-جدید"
```

**Discount Code Generation:**
```php
use function App\Helpers\generateDiscountCode;

$code = generateDiscountCode(); // "AVD1234"
```

---

## 🎯 Filament V4 Guidelines

### Critical: Read QWEN.md First

**IMPORTANT:** Before generating or modifying any Filament resources, read `/home/user/projectmain/QWEN.md` completely. It contains the complete Filament v4 migration rules and standards for this project.

### Key Filament V4 Changes (Summary)

#### 1. Navigation Icons & Groups

```php
// ❌ OLD (Filament v3)
protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
protected static ?string $navigationGroup = 'فروشگاه';

// ✅ NEW (Filament v4)
public static function getNavigationIcon(): ?string
{
    return 'heroicon-o-shopping-cart';
}

public static function getNavigationGroup(): ?string
{
    return 'فروشگاه';
}
```

#### 2. Form Schema

```php
// ❌ OLD (Filament v3)
use Filament\Forms\Form;
public static function form(Form $form): Form

// ✅ NEW (Filament v4)
use Filament\Schemas\Schema;
public static function form(Schema $schema): Schema
```

#### 3. Table Actions

```php
// ❌ OLD (Filament v3)
->actions([...])
->bulkActions([...])

// ✅ NEW (Filament v4)
->recordActions([...])
->toolbarActions([...])
```

#### 4. Action Imports

```php
// ❌ OLD (Filament v3)
use Filament\Tables\Actions\EditAction;

// ✅ NEW (Filament v4)
use Filament\Actions\EditAction;
```

#### 5. Section Component Import

```php
// ❌ OLD (Filament v3)
use Filament\Forms\Components\Section;

// ✅ NEW (Filament v4)
use Filament\Schemas\Components\Section;
```

### Standard Resource Template

```php
<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\{ResourceName}Resource\Pages;
use App\Models\{ModelName};
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;

class {ResourceName}Resource extends Resource
{
    protected static ?string $model = {ModelName}::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-{icon}';
    }

    protected static ?string $navigationLabel = '{Persian Label}';
    protected static ?string $modelLabel = '{Persian Model}';
    protected static ?string $pluralModelLabel = '{Persian Plural}';

    public static function getNavigationGroup(): ?string
    {
        return '{Persian Group}';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('اطلاعات')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('نام')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                // Filters
            ])
            ->recordActions([
                Actions\ActionGroup::make([
                    Actions\ViewAction::make(),
                    Actions\EditAction::make(),
                    Actions\DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // Relation managers
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\List{ResourceName}::route('/'),
            'create' => Pages\Create{ResourceName}::route('/create'),
            'view' => Pages\View{ResourceName}::route('/{record}'),
            'edit' => Pages\Edit{ResourceName}::route('/{record}/edit'),
        ];
    }
}
```

### Page Lifecycle Hooks

```php
// In Create/Edit Pages

protected function mutateFormDataBeforeFill(array $data): array
{
    // Called when loading data INTO the form
    return $data;
}

protected function mutateFormDataBeforeSave(array $data): array
{
    // Called BEFORE saving to database
    return $data;
}

protected function mutateFormDataBeforeCreate(array $data): array
{
    // Called BEFORE creating the record
    return $data;
}

protected function beforeSave(): void
{
    // Called BEFORE saving
}

protected function afterSave(): void
{
    // Called AFTER successful save
}

protected function beforeCreate(): void
{
    // Called BEFORE creating
}

protected function afterCreate(): void
{
    // Called AFTER successful creation
}
```

---

## 🧪 Testing Guidelines

### Running Tests

```bash
# Run all tests
php artisan test

# Or with PHPUnit directly
./vendor/bin/phpunit

# Run specific test file
php artisan test tests/Feature/ProductTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter testProductCreation
```

### Test Structure

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_product()
    {
        // Arrange
        $user = User::factory()->create(['user_type' => 'admin']);

        // Act
        $response = $this->actingAs($user)
            ->post('/api/products', [
                'name' => 'Test Product',
                'price' => 10000,
            ]);

        // Assert
        $response->assertStatus(201);
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
        ]);
    }
}
```

### Testing Best Practices

1. **Use Factories:** Create test data with factories
2. **RefreshDatabase:** Always use RefreshDatabase trait
3. **Descriptive Names:** Test method names should describe what they test
4. **Arrange-Act-Assert:** Follow AAA pattern
5. **Isolated Tests:** Each test should be independent
6. **Test One Thing:** Each test should test one specific behavior

---

## 💻 Common Commands

### Artisan Commands

**Development:**
```bash
# Start all dev servers (server + queue + logs + vite)
composer dev

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

**Database:**
```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh migrate (drops all tables)
php artisan migrate:fresh

# Seed database
php artisan db:seed

# Fresh migrate + seed
php artisan migrate:fresh --seed
```

**Custom Commands:**
```bash
# Create admin user
php artisan make:filament-user \
  --email=admin@example.com \
  --phone=09123456789 \
  --password=password

# Clean expired sale prices
php artisan products:clean-expired-sales

# Import WooCommerce categories
php artisan woocommerce:import-categories

# Import WooCommerce product features
php artisan woocommerce:import-features --test
php artisan woocommerce:import-features --batch-size=50
```

**Filament:**
```bash
# Create new resource
php artisan make:filament-resource Product

# Create resource with pages
php artisan make:filament-resource Product --generate

# Create relation manager
php artisan make:filament-relation-manager ProductResource reviews title

# Create widget
php artisan make:filament-widget StatsOverview

# Upgrade Filament (after composer update)
php artisan filament:upgrade
```

**Queue:**
```bash
# Work queue
php artisan queue:work

# Listen to queue (auto-reload)
php artisan queue:listen

# Restart queue workers
php artisan queue:restart

# Failed jobs
php artisan queue:failed
php artisan queue:retry {id}
php artisan queue:retry all
```

**Other:**
```bash
# Create storage link
php artisan storage:link

# View logs in real-time
php artisan pail --timeout=0

# Generate IDE helper files
php artisan ide-helper:generate
php artisan ide-helper:models
php artisan ide-helper:meta

# Run code style fixer
./vendor/bin/pint
```

### Composer Commands

```bash
# Install dependencies
composer install

# Update dependencies
composer update

# Dump autoload
composer dump-autoload

# Run dev servers
composer dev

# Run tests
composer test
```

### NPM Commands

```bash
# Install dependencies
npm install

# Development build with HMR
npm run dev

# Production build
npm run build
```

---

## ⚠️ Important Notes for AI Assistants

### Critical Guidelines

1. **ALWAYS Read QWEN.md First**
   - Before generating Filament resources, read `/home/user/projectmain/QWEN.md`
   - It contains Filament v4 specific rules that MUST be followed
   - Violating these rules will cause errors

2. **Persian Language is Required**
   - All labels must be in Persian (Farsi)
   - All validation messages must be in Persian
   - Use proper Persian terminology for business terms
   - Slugs should support Persian characters

3. **Database is PostgreSQL**
   - Use `ILIKE` for case-insensitive searches, not `LIKE`
   - JSON columns are supported and used
   - Use appropriate PostgreSQL data types

4. **Never Modify Without Understanding**
   - This is a complex, interconnected system
   - Changes to models may affect 10+ other files
   - Always check relationships before modifying models
   - Review QWEN.md before touching Filament resources

5. **File Location Awareness**
   - 88 models in `/home/user/projectmain/app/Models/`
   - 27 Filament resources in `/home/user/projectmain/app/Filament/Resources/`
   - Helpers are autoloaded: `app/Helpers/ContentHelpers.php`, `app/Helpers/PriceHelper.php`
   - Custom commands in `/home/user/projectmain/app/Console/Commands/`

6. **Price Handling**
   - Prices are stored in Rials (smallest Iranian currency unit)
   - Display prices in Toman (1 Toman = 10 Rials)
   - Always use PriceHelper for formatting
   - Use `format()` for Rial, `toToman()` for Toman display

7. **Date Handling**
   - Use Jalali/Persian calendar for display
   - Store dates in Gregorian in database
   - Use Verta or Morilog/Jalali for conversions

8. **User Types Matter**
   - `admin` - Full access
   - `customer` - Regular users
   - `vendor` - Sellers with limited access
   - `legal_customer` - Business accounts
   - Always check user type before granting permissions

9. **Relationships are Complex**
   - Many-to-many: Products ↔ Categories, Users ↔ Roles
   - Polymorphic: Comments, SeoMeta, Media
   - Self-referencing: ProductCategory (parent-child)
   - Always eager load relationships to avoid N+1 queries

10. **Testing is Essential**
    - Run tests before committing
    - Tests use RefreshDatabase trait
    - Factories exist for most models
    - Add tests for new features

### Common Pitfalls to Avoid

❌ **DON'T:**
- Use Filament v3 syntax (read QWEN.md!)
- Hardcode English labels in Filament resources
- Use `LIKE` for case-insensitive search (use `ILIKE`)
- Modify models without checking relationships
- Create migrations without indexes on foreign keys
- Display prices without PriceHelper
- Create resources without Persian labels
- Commit without running tests
- Use `currency()` helper (it doesn't exist)
- Forget to add validation messages in Persian

✅ **DO:**
- Read QWEN.md before working with Filament
- Use PriceHelper for all price formatting
- Use `ILIKE` for case-insensitive queries
- Add Persian validation messages
- Check relationships before modifying models
- Run tests before committing
- Use factories in tests
- Follow the resource template in QWEN.md
- Use proper Persian terminology
- Add indexes on foreign keys
- Use soft deletes on user-facing models

### When Making Changes

**Before Modifying a Model:**
1. Check what relationships it has
2. Check what observers are attached
3. Check if it's used in Filament resources
4. Check if it has a factory
5. Check if tests exist

**Before Creating a Filament Resource:**
1. Read QWEN.md completely
2. Use the correct Filament v4 syntax
3. Add Persian labels for everything
4. Add validation messages in Persian
5. Use proper navigation groups
6. Test in the admin panel

**Before Modifying Database:**
1. Check existing relationships
2. Add proper indexes
3. Consider data migration if modifying existing tables
4. Test rollback
5. Update model $fillable if adding columns

### Project-Specific Business Logic

1. **Shahkar Verification**
   - Required for vendors and legal customers
   - Iranian national ID verification system
   - Fields: `is_shahkar_verified`, `shahkar_verified_at`

2. **Installment System**
   - Check user credit limit before allowing installment
   - Installment plans are predefined (3, 6, 12 months)
   - Track all installment payments

3. **Multi-Vendor Logic**
   - Each product belongs to one vendor
   - Each order belongs to one vendor
   - Vendors have commission rates
   - Vendors can be rated

4. **Sale Price Logic**
   - Sale prices have date ranges
   - ProductObserver automatically cleans expired sales
   - Command exists: `php artisan products:clean-expired-sales`

5. **Point System**
   - Points earned based on configurable rules
   - Points can be redeemed for discounts
   - Track all point transactions

6. **Address Handling**
   - Users can have multiple addresses
   - Separate shipping and billing addresses
   - Addresses linked to Iranian provinces/cities

### Performance Considerations

1. **Eager Loading**
   - Always eager load relationships to avoid N+1
   - Use `with()` in Eloquent queries
   - Use `load()` for already fetched models

2. **Caching**
   - Cache frequently accessed data
   - Use Redis for caching in production
   - Cache static content (provinces, cities)

3. **Queue Jobs**
   - Use queues for long-running tasks
   - Email sending should be queued
   - Media processing should be queued
   - WooCommerce imports should be queued

4. **Database Indexes**
   - Add indexes on foreign keys
   - Add indexes on frequently queried columns
   - Add unique indexes where appropriate

---

## 📚 File Locations Reference

### Core Application Files

**Configuration:**
- Environment: `/home/user/projectmain/.env`
- App Config: `/home/user/projectmain/config/app.php`
- Database: `/home/user/projectmain/config/database.php`
- Filament: `/home/user/projectmain/config/filament.php`

**Models:**
- All Models: `/home/user/projectmain/app/Models/*.php`
- Key Models:
  - Product: `/home/user/projectmain/app/Models/Product.php`
  - Order: `/home/user/projectmain/app/Models/Order.php`
  - User: `/home/user/projectmain/app/Models/User.php`
  - Vendor: `/home/user/projectmain/app/Models/Vendor.php`

**Filament Resources:**
- All Resources: `/home/user/projectmain/app/Filament/Resources/*Resource.php`
- Resource Pages: `/home/user/projectmain/app/Filament/Resources/{Resource}/Pages/`
- Relation Managers: `/home/user/projectmain/app/Filament/Resources/{Resource}/RelationManagers/`

**Helpers:**
- Content Helpers: `/home/user/projectmain/app/Helpers/ContentHelpers.php`
- Price Helper: `/home/user/projectmain/app/Helpers/PriceHelper.php`

**Services:**
- WooCommerce: `/home/user/projectmain/app/Services/WooCommerceService.php`
- Payment: `/home/user/projectmain/app/Services/Payment/`
- Media: `/home/user/projectmain/app/Services/MediaLibrary/`

**Commands:**
- Create User: `/home/user/projectmain/app/Console/Commands/CreateFilamentUser.php`
- Clean Sales: `/home/user/projectmain/app/Console/Commands/CleanExpiredSales.php`
- WooCommerce: `/home/user/projectmain/app/Console/Commands/WooCommerce/`

**Routes:**
- Web: `/home/user/projectmain/routes/web.php`
- API: `/home/user/projectmain/routes/api.php`
- Console: `/home/user/projectmain/routes/console.php`

**Database:**
- Migrations: `/home/user/projectmain/database/migrations/`
- Seeders: `/home/user/projectmain/database/seeders/`
- Factories: `/home/user/projectmain/database/factories/`

**Frontend:**
- Vite Config: `/home/user/projectmain/vite.config.js`
- CSS: `/home/user/projectmain/resources/css/app.css`
- JS: `/home/user/projectmain/resources/js/app.js`
- Views: `/home/user/projectmain/resources/views/`

**Documentation:**
- This File: `/home/user/projectmain/CLAUDE.md`
- Filament Rules: `/home/user/projectmain/QWEN.md`
- Task List: `/home/user/projectmain/Task.md`
- Migration Guide: `/home/user/projectmain/Migration Guide.md`

**Tests:**
- Feature Tests: `/home/user/projectmain/tests/Feature/`
- Unit Tests: `/home/user/projectmain/tests/Unit/`

---

## 📞 Support & Resources

### Official Documentation
- **Laravel:** https://laravel.com/docs/11.x
- **Filament:** https://filamentphp.com/docs/4.x
- **PostgreSQL:** https://www.postgresql.org/docs/
- **Vite:** https://vitejs.dev/
- **TailwindCSS:** https://tailwindcss.com/docs

### Package Documentation
- **Spatie Media Library:** https://spatie.be/docs/laravel-medialibrary
- **Spatie Activity Log:** https://spatie.be/docs/laravel-activitylog
- **Laravel Scout:** https://laravel.com/docs/11.x/scout
- **Laravel Sanctum:** https://laravel.com/docs/11.x/sanctum
- **Intervention Image:** https://image.intervention.io/v3

### Iranian-Specific Resources
- **Jalali Date (Verta):** https://github.com/hekmatinasser/verta
- **Morilog Jalali:** https://github.com/morilog/jalali
- **Filament Jalali:** https://github.com/ariaieboy/filament-jalali

---

## 🔄 Changelog

**2025-11-14 - v1.0.0**
- Initial CLAUDE.md creation
- Comprehensive codebase analysis
- Documented all 88 models and relationships
- Documented Filament v4 guidelines
- Added development workflow
- Added code conventions
- Added AI assistant guidelines

---

## 📝 Notes

This document is maintained for AI assistants to understand and work with this codebase effectively. Keep it updated as the project evolves.

**For AI Assistants:** This document + QWEN.md are your primary references. Read both before making any changes to the codebase.

**For Developers:** This document serves as comprehensive project documentation. Refer to it for architecture decisions, conventions, and best practices.

---

**End of CLAUDE.md**
