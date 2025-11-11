#Diagram_001
Generated using [DbSchema](https://dbschema.com)




### Diagram_001
![img](./Diagram_001.svg)


## Tables

1. [public.activity_logs](#entity%20public.activity\_logs) 
2. [public.banner_page](#entity%20public.banner\_page) 
3. [public.banners](#entity%20public.banners) 
4. [public.brands](#entity%20public.brands) 
5. [public.cart_items](#entity%20public.cart\_items) 
6. [public.carts](#entity%20public.carts) 
7. [public.category_product](#entity%20public.category\_product) 
8. [public.cities](#entity%20public.cities) 
9. [public.comments](#entity%20public.comments) 
10. [public.contract_prices](#entity%20public.contract\_prices) 
11. [public.customer_club_scores](#entity%20public.customer\_club\_scores) 
12. [public.factors](#entity%20public.factors) 
13. [public.hamkaran_syncs](#entity%20public.hamkaran\_syncs) 
14. [public.installment_credits](#entity%20public.installment\_credits) 
15. [public.installment_negotiations](#entity%20public.installment\_negotiations) 
16. [public.installment_orders](#entity%20public.installment\_orders) 
17. [public.installment_payments](#entity%20public.installment\_payments) 
18. [public.installment_plans](#entity%20public.installment\_plans) 
19. [public.knowledge_base_post_tag](#entity%20public.knowledge\_base\_post\_tag) 
20. [public.knowledge_bases](#entity%20public.knowledge\_bases) 
21. [public.legal_requests](#entity%20public.legal\_requests) 
22. [public.menus](#entity%20public.menus) 
23. [public.official_invoices](#entity%20public.official\_invoices) 
24. [public.order_items](#entity%20public.order\_items) 
25. [public.order_return_items](#entity%20public.order\_return\_items) 
26. [public.order_returns](#entity%20public.order\_returns) 
27. [public.order_status_histories](#entity%20public.order\_status\_histories) 
28. [public.orders](#entity%20public.orders) 
29. [public.pages](#entity%20public.pages) 
30. [public.payment_gateways](#entity%20public.payment\_gateways) 
31. [public.permission_role](#entity%20public.permission\_role) 
32. [public.permissions](#entity%20public.permissions) 
33. [public.point_rules](#entity%20public.point\_rules) 
34. [public.point_transactions](#entity%20public.point\_transactions) 
35. [public.post_categories](#entity%20public.post\_categories) 
36. [public.post_category_post](#entity%20public.post\_category\_post) 
37. [public.post_post_tag](#entity%20public.post\_post\_tag) 
38. [public.post_tags](#entity%20public.post\_tags) 
39. [public.posts](#entity%20public.posts) 
40. [public.price_alert_subscriptions](#entity%20public.price\_alert\_subscriptions) 
41. [public.price_histories](#entity%20public.price\_histories) 
42. [public.product_attribute_values](#entity%20public.product\_attribute\_values) 
43. [public.product_attributes](#entity%20public.product\_attributes) 
44. [public.product_categories](#entity%20public.product\_categories) 
45. [public.product_category_shipping_method](#entity%20public.product\_category\_shipping\_method) 
46. [public.product_discounts](#entity%20public.product\_discounts) 
47. [public.product_images](#entity%20public.product\_images) 
48. [public.product_label_product](#entity%20public.product\_label\_product) 
49. [public.product_labels](#entity%20public.product\_labels) 
50. [public.product_questions](#entity%20public.product\_questions) 
51. [public.product_variants](#entity%20public.product\_variants) 
52. [public.product_wishlist](#entity%20public.product\_wishlist) 
53. [public.products](#entity%20public.products) 
54. [public.proforma_invoice_items](#entity%20public.proforma\_invoice\_items) 
55. [public.proforma_invoices](#entity%20public.proforma\_invoices) 
56. [public.provinces](#entity%20public.provinces) 
57. [public.redirects](#entity%20public.redirects) 
58. [public.reviews](#entity%20public.reviews) 
59. [public.role_user](#entity%20public.role\_user) 
60. [public.roles](#entity%20public.roles) 
61. [public.seo_metas](#entity%20public.seo\_metas) 
62. [public.settings](#entity%20public.settings) 
63. [public.shipping_method_user_group](#entity%20public.shipping\_method\_user\_group) 
64. [public.shipping_methods](#entity%20public.shipping\_methods) 
65. [public.shipping_zones](#entity%20public.shipping\_zones) 
66. [public.sitemaps](#entity%20public.sitemaps) 
67. [public.stock_histories](#entity%20public.stock\_histories) 
68. [public.system_alerts](#entity%20public.system\_alerts) 
69. [public.ticket_attachments](#entity%20public.ticket\_attachments) 
70. [public.ticket_messages](#entity%20public.ticket\_messages) 
71. [public.tickets](#entity%20public.tickets) 
72. [public.tiered_discounts](#entity%20public.tiered\_discounts) 
73. [public.torob_price_syncs](#entity%20public.torob\_price\_syncs) 
74. [public.transactions](#entity%20public.transactions) 
75. [public.user_addresses](#entity%20public.user\_addresses) 
76. [public.user_group_user](#entity%20public.user\_group\_user) 
77. [public.user_groups](#entity%20public.user\_groups) 
78. [public.user_profiles](#entity%20public.user\_profiles) 
79. [public.users](#entity%20public.users) 
80. [public.vendor_finances](#entity%20public.vendor\_finances) 
81. [public.vendor_ratings](#entity%20public.vendor\_ratings) 
82. [public.vendor_working_places](#entity%20public.vendor\_working\_places) 
83. [public.vendors](#entity%20public.vendors) 
84. [public.voip_calls](#entity%20public.voip\_calls) 
85. [public.wishlists](#entity%20public.wishlists) 


### Entity public.activity_logs 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
|  | log\_name| VARCHAR(255)  | نام لاگ |
|  | description| TEXT  | توضیحات |
| &#128270; | subject\_type| VARCHAR(100)  | نوع موجودیت |
| &#128270; | subject\_id| BIGINT  | شناسه موجودیت |
| &#128270; | causer\_type| VARCHAR(100)  | نوع عامل (کاربر) |
| &#128270; | causer\_id| BIGINT  | شناسه عامل |
|  | properties| VARCHAR  | ویژگی‌ها: مقادیر قدیم/جدید |
| &#128270; | event| VARCHAR(100)  | رویداد: created, updated, deleted |
|  | ip\_address| VARCHAR(45)  | آدرس IP |
|  | user\_agent| TEXT  | User Agent |
| &#128270; | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_activity\_logs | ON id|
| &#128270;  | idx\_activity\_logs\_subject | ON subject\_type, subject\_id|
| &#128270;  | idx\_activity\_logs\_causer | ON causer\_type, causer\_id|
| &#128270;  | idx\_activity\_logs\_event | ON event|
| &#128270;  | idx\_activity\_logs\_created\_at | ON created\_at|



### Entity public.banner_page 
جدول رابطه بنرها و صفحات (محل نمایش)

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | banner\_id| BIGINT  |
| * &#128270; &#11016; | page\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_banner\_page | ON id|
| &#128270;  | idx\_banner\_page\_banner\_id | ON banner\_id|
| &#128270;  | idx\_banner\_page\_page\_id | ON page\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_banner_page banners | ( banner\_id ) ref [public.banners](#banners) (id) |
|  | FK_banner_page pages | ( page\_id ) ref [public.pages](#pages) (id) |




### Entity public.banners 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | title| VARCHAR(255)  | عنوان بنر |
|  | image\_desktop| VARCHAR(500)  | تصویر دسکتاپ |
|  | image\_mobile| VARCHAR(500)  | تصویر موبایل |
|  | link\_url| VARCHAR(500)  | آدرس لینک |
|  | link\_text| VARCHAR(255)  | متن لینک |
| &#128270; | position| VARCHAR(100)  | موقعیت: hero, sidebar, footer, popup |
|  | order| VARCHAR  DEFAULT 0 | ترتیب نمایش |
|  | start\_date| VARCHAR  | تاریخ شروع |
|  | end\_date| VARCHAR  | تاریخ پایان |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | target\_blank| BOOLEAN  DEFAULT FALSE | باز شدن در تب جدید |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_banners | ON id|
| &#128270;  | idx\_banners\_position | ON position|
| &#128270;  | idx\_banners\_is\_active | ON is\_active|



### Entity public.brands 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام برند |
| * &#128269; | slug| VARCHAR(255)  | اسلاگ برند |
|  | logo| VARCHAR(500)  | لوگوی برند |
|  | description| TEXT  | توضیحات برند |
|  | website\_url| VARCHAR(500)  | آدرس وبسایت |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | meta\_title| VARCHAR(255)  | عنوان متا |
|  | meta\_description| TEXT  | توضیحات متا |
|  | meta\_keywords| TEXT  | کلمات کلیدی متا |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_brands\_slug | ON slug|
| &#128273;  | pk\_brands | ON id|
| &#128270;  | idx\_brands\_slug | ON slug|
| &#128270;  | idx\_brands\_is\_active | ON is\_active|



### Entity public.cart_items 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | cart\_id| BIGINT  | شناسه سبد |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| &#11016; | product\_variant\_id| BIGINT  | شناسه تنوع محصول |
| * | quantity| VARCHAR  DEFAULT 1 | تعداد |
|  | price\_snapshot| DECIMAL(15,2)  | قیمت در زمان افزودن |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_cart\_items | ON id|
| &#128270;  | idx\_cart\_items\_cart\_id | ON cart\_id|
| &#128270;  | idx\_cart\_items\_product\_id | ON product\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_cart_items carts | ( cart\_id ) ref [public.carts](#carts) (id) |
|  | FK_cart_items products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_cart_items product_variants | ( product\_variant\_id ) ref [public.product\_variants](#product\_variants) (id) |




### Entity public.carts 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| &#128270; | session\_id| VARCHAR(255)  | شناسه نشست (برای کاربران مهمان) |
| &#128270; | cart\_type| VARCHAR(50)  DEFAULT 'current' | نوع سبد: current, future |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_carts | ON id|
| &#128270;  | idx\_carts\_user\_id | ON user\_id|
| &#128270;  | idx\_carts\_session\_id | ON session\_id|
| &#128270;  | idx\_carts\_cart\_type | ON cart\_type|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_carts users | ( user\_id ) ref [public.users](#users) (id) |




### Entity public.category_product 
جدول رابطه محصولات و دسته‌بندی‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | product\_id| BIGINT  |
| * &#128270; &#11016; | product\_category\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_category\_product | ON id|
| &#128270;  | idx\_category\_product\_product\_id | ON product\_id|
| &#128270;  | idx\_category\_product\_category\_id | ON product\_category\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_category_product products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_category_product product_categories | ( product\_category\_id ) ref [public.product\_categories](#product\_categories) (id) |




### Entity public.cities 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | province\_id| BIGINT  | شناسه استان |
| * | name| VARCHAR(100)  | نام شهر |
| * &#128270; | slug| VARCHAR(100)  | اسلاگ شهر |
|  | code| VARCHAR(10)  | کد شهر |
|  | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال بودن |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_cities | ON id|
| &#128270;  | idx\_cities\_province\_id | ON province\_id|
| &#128270;  | idx\_cities\_slug | ON slug|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_cities provinces | ( province\_id ) ref [public.provinces](#provinces) (id) |




### Entity public.comments 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| &#128270; | commentable\_type| VARCHAR(100)  | نوع موجودیت: products, vendors, posts |
| &#128270; | commentable\_id| BIGINT  | شناسه موجودیت |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| &#128270; &#11016; | parent\_id| BIGINT  | شناسه کامنت والد (برای پاسخ‌ها) |
| * | comment| TEXT  | متن کامنت |
| &#128270; | is\_approved| BOOLEAN  DEFAULT FALSE | تایید شده |
| &#11016; | approved\_by| BIGINT  | تایید شده توسط |
|  | approved\_at| VARCHAR  | تاریخ تایید |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_comments | ON id|
| &#128270;  | idx\_comments\_commentable | ON commentable\_type, commentable\_id|
| &#128270;  | idx\_comments\_user\_id | ON user\_id|
| &#128270;  | idx\_comments\_parent\_id | ON parent\_id|
| &#128270;  | idx\_comments\_is\_approved | ON is\_approved|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_comments users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_comments comments | ( parent\_id ) ref [public.comments](#comments) (id) |
|  | FK_comments users_001 | ( approved\_by ) ref [public.users](#users) (id) |




### Entity public.contract_prices 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر حقوقی |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
|  | contract\_number| VARCHAR(100)  | شماره قرارداد |
| * | unit\_price| DECIMAL(15,2)  | قیمت واحد |
|  | min\_quantity| VARCHAR  DEFAULT 1 | حداقل تعداد |
|  | max\_quantity| VARCHAR  | حداکثر تعداد |
|  | discount\_percentage| DECIMAL(5,2)  | درصد تخفیف |
|  | valid\_from| VARCHAR  | معتبر از |
|  | valid\_until| VARCHAR  | معتبر تا |
|  | terms| TEXT  | شرایط |
|  | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_contract\_prices | ON id|
| &#128270;  | idx\_contract\_prices\_user\_id | ON user\_id|
| &#128270;  | idx\_contract\_prices\_product\_id | ON product\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_contract_prices users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_contract_prices products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.customer_club_scores 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128269; &#11016; | user\_id| BIGINT  | شناسه کاربر |
|  | total\_points| VARCHAR  DEFAULT 0 | کل امتیازها |
|  | available\_points| VARCHAR  DEFAULT 0 | امتیازهای موجود |
|  | used\_points| VARCHAR  DEFAULT 0 | امتیازهای استفاده شده |
| &#128270; | tier| VARCHAR(50)  DEFAULT 'bronze' | سطح: bronze, silver, gold, platinum |
|  | tier\_updated\_at| VARCHAR  | تاریخ بروزرسانی سطح |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_customer\_club\_scores | ON id|
| &#128269;  | idx\_customer\_club\_scores\_user\_id | ON user\_id|
| &#128270;  | idx\_customer\_club\_scores\_tier | ON tier|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_customer_club_scores users | ( user\_id ) ref [public.users](#users) (id) |




### Entity public.factors 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش |
| * &#128269; | factor\_number| VARCHAR(100)  | شماره فاکتور |
| &#128270; | factor\_type| VARCHAR(50)  DEFAULT 'regular' | نوع فاکتور: regular, legal |
| * | total\_amount| DECIMAL(15,2)  | مبلغ کل |
|  | paid\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ پرداخت شده |
|  | remaining\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ باقیمانده |
| &#128270; | status| VARCHAR(50)  DEFAULT 'pending' | وضعیت: pending, paid, cancelled, refunded |
| &#128270; | issue\_date| VARCHAR  | تاریخ صدور |
|  | due\_date| VARCHAR  | تاریخ سررسید |
| &#128270; | hamkaran\_sync\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت همگام‌سازی با همکاران |
|  | hamkaran\_reference\_id| VARCHAR(100)  | شناسه مرجع در همکاران |
|  | hamkaran\_factor\_id| VARCHAR(100)  | شناسه فاکتور در همکاران |
|  | documents| VARCHAR  | اسناد |
|  | notes| TEXT  | یادداشت‌ها |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_factors\_factor\_number | ON factor\_number|
| &#128273;  | pk\_factors | ON id|
| &#128270;  | idx\_factors\_order\_id | ON order\_id|
| &#128270;  | idx\_factors\_factor\_number | ON factor\_number|
| &#128270;  | idx\_factors\_factor\_type | ON factor\_type|
| &#128270;  | idx\_factors\_status | ON status|
| &#128270;  | idx\_factors\_issue\_date | ON issue\_date|
| &#128270;  | idx\_factors\_hamkaran\_sync\_status | ON hamkaran\_sync\_status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_factors orders | ( order\_id ) ref [public.orders](#orders) (id) |




### Entity public.hamkaran_syncs 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; | sync\_type| VARCHAR(100)  | نوع همگام‌سازی: product\_import, price\_update, stock\_update, order\_export, installment\_sync |
| &#128270; | status| VARCHAR(50)  DEFAULT 'pending' | وضعیت: pending, processing, completed, failed |
|  | data| VARCHAR  | داده‌های همگام‌سازی |
|  | response| VARCHAR  | پاسخ |
|  | error\_message| TEXT  | پیام خطا |
|  | synced\_records| VARCHAR  DEFAULT 0 | تعداد رکوردهای همگام شده |
|  | failed\_records| VARCHAR  DEFAULT 0 | تعداد رکوردهای ناموفق |
|  | started\_at| VARCHAR  | تاریخ شروع |
|  | completed\_at| VARCHAR  | تاریخ اتمام |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_hamkaran\_syncs | ON id|
| &#128270;  | idx\_hamkaran\_syncs\_sync\_type | ON sync\_type|
| &#128270;  | idx\_hamkaran\_syncs\_status | ON status|



### Entity public.installment_credits 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128269; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * | total\_credit\_limit| DECIMAL(15,2)  DEFAULT 0.00 | سقف اعتبار کل |
|  | used\_credit| DECIMAL(15,2)  DEFAULT 0.00 | اعتبار مصرف شده |
|  | available\_credit| DECIMAL(15,2)  DEFAULT 0.00 | اعتبار موجود |
| &#128270; | credit\_status| VARCHAR(50)  DEFAULT 'active' | وضعیت اعتبار: active, suspended, revoked |
|  | national\_code| VARCHAR(10)  | کد ملی |
|  | verification\_code| VARCHAR(100)  | کد تایید |
|  | verification\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت تایید: pending, approved, rejected |
|  | verification\_date| VARCHAR  | تاریخ تایید |
| &#11016; | verified\_by| BIGINT  | تایید شده توسط |
|  | documents| VARCHAR  | مدارک: کارت ملی، چک، قراردادها |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_installment\_credits | ON id|
| &#128269;  | idx\_installment\_credits\_user\_id | ON user\_id|
| &#128270;  | idx\_installment\_credits\_credit\_status | ON credit\_status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_installment_credits users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_installment_credits users_001 | ( verified\_by ) ref [public.users](#users) (id) |




### Entity public.installment_negotiations 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | installment\_order\_id| BIGINT  | شناسه سفارش اقساطی |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * | request\_type| VARCHAR(50)  | نوع درخواست: extension, restructure, settlement |
|  | current\_status| VARCHAR(255)  | وضعیت فعلی |
|  | requested\_terms| VARCHAR  | شرایط درخواستی |
|  | reason| TEXT  | دلیل |
| &#128270; | status| VARCHAR(50)  DEFAULT 'pending' | وضعیت: pending, approved, rejected |
|  | admin\_response| TEXT  | پاسخ مدیر |
| &#11016; | handled\_by| BIGINT  | مدیریت شده توسط |
|  | handled\_at| VARCHAR  | تاریخ مدیریت |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_installment\_negotiations | ON id|
| &#128270;  | idx\_installment\_negotiations\_installment\_order\_id | ON installment\_order\_id|
| &#128270;  | idx\_installment\_negotiations\_user\_id | ON user\_id|
| &#128270;  | idx\_installment\_negotiations\_status | ON status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_installment_negotiations installment_orders | ( installment\_order\_id ) ref [public.installment\_orders](#installment\_orders) (id) |
|  | FK_installment_negotiations users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_installment_negotiations users_001 | ( handled\_by ) ref [public.users](#users) (id) |




### Entity public.installment_orders 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * &#11016; | installment\_plan\_id| BIGINT  | شناسه طرح اقساطی |
| * &#11016; | installment\_credit\_id| BIGINT  | شناسه اعتبار اقساطی |
| * | total\_amount| DECIMAL(15,2)  | مبلغ کل |
| * | down\_payment| DECIMAL(15,2)  | پیش‌پرداخت |
| * | installment\_amount| DECIMAL(15,2)  | مبلغ هر قسط |
|  | total\_interest| DECIMAL(15,2)  DEFAULT 0.00 | کل سود |
| * | total\_payable| DECIMAL(15,2)  | کل قابل پرداخت (با سود) |
| * | number\_of\_installments| VARCHAR  | تعداد اقساط |
|  | paid\_installments| VARCHAR  DEFAULT 0 | اقساط پرداخت شده |
|  | remaining\_amount| DECIMAL(15,2)  | مبلغ باقیمانده |
| &#128270; | status| VARCHAR(50)  DEFAULT 'active' | وضعیت: active, paid, overdue, defaulted, settled\_early |
|  | early\_settlement\_discount\_applied| DECIMAL(15,2)  DEFAULT 0.00 | تخفیف تسویه زودهنگام اعمال شده |
|  | total\_late\_fees| DECIMAL(15,2)  DEFAULT 0.00 | کل جرایم دیرکرد |
|  | hamkaran\_sync\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت همگام‌سازی با همکاران: pending, synced, failed |
|  | hamkaran\_reference\_id| VARCHAR(100)  | شناسه مرجع در همکاران |
|  | documents| VARCHAR  | مدارک بارگذاری شده |
|  | terms\_accepted| BOOLEAN  DEFAULT FALSE | شرایط پذیرفته شده |
|  | terms\_accepted\_at| VARCHAR  | تاریخ پذیرش شرایط |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_installment\_orders | ON id|
| &#128270;  | idx\_installment\_orders\_order\_id | ON order\_id|
| &#128270;  | idx\_installment\_orders\_user\_id | ON user\_id|
| &#128270;  | idx\_installment\_orders\_status | ON status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_installment_orders orders | ( order\_id ) ref [public.orders](#orders) (id) |
|  | FK_installment_orders users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_installment_orders installment_plans | ( installment\_plan\_id ) ref [public.installment\_plans](#installment\_plans) (id) |
|  | FK_installment_orders installment_credits | ( installment\_credit\_id ) ref [public.installment\_credits](#installment\_credits) (id) |




### Entity public.installment_payments 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | installment\_order\_id| BIGINT  | شناسه سفارش اقساطی |
| * | payment\_number| VARCHAR  | شماره قسط (1، 2، 3) |
| * &#128270; | due\_date| DATE  | تاریخ سررسید |
| * | amount| DECIMAL(15,2)  | مبلغ قسط |
|  | late\_fee| DECIMAL(15,2)  DEFAULT 0.00 | جریمه دیرکرد |
| * | total\_amount| DECIMAL(15,2)  | مبلغ کل (قسط + جریمه) |
|  | paid\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ پرداخت شده |
|  | payment\_date| VARCHAR  | تاریخ پرداخت |
|  | payment\_method| VARCHAR(50)  | روش پرداخت: cash, cheque, online |
| &#128270; | payment\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت پرداخت: pending, paid, overdue, defaulted |
|  | cheque\_number| VARCHAR(100)  | شماره چک |
|  | cheque\_status| VARCHAR(50)  | وضعیت چک: pending, cleared, bounced |
|  | days\_overdue| VARCHAR  DEFAULT 0 | تعداد روزهای تاخیر |
|  | hamkaran\_receipt\_id| VARCHAR(100)  | شناسه رسید در راهکاران |
|  | notes| TEXT  | یادداشت‌ها |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_installment\_payments | ON id|
| &#128270;  | idx\_installment\_payments\_installment\_order\_id | ON installment\_order\_id|
| &#128270;  | idx\_installment\_payments\_due\_date | ON due\_date|
| &#128270;  | idx\_installment\_payments\_payment\_status | ON payment\_status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_installment_payments installment_orders | ( installment\_order\_id ) ref [public.installment\_orders](#installment\_orders) (id) |




### Entity public.installment_plans 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام طرح اقساطی |
|  | description| TEXT  | توضیحات |
| * | duration\_months| VARCHAR  | مدت زمان (ماه) |
| * | down\_payment\_percentage| DECIMAL(5,2)  | درصد پیش‌پرداخت |
| * | interest\_rate| DECIMAL(5,2)  | نرخ سود |
|  | interest\_calculation\_type| VARCHAR(50)  DEFAULT 'monthly' | نوع محاسبه سود: monthly, total |
|  | late\_fee\_percentage| DECIMAL(5,2)  | درصد جریمه دیرکرد |
|  | late\_fee\_calculation\_type| VARCHAR(50)  DEFAULT 'daily' | نوع محاسبه جریمه: daily, monthly |
|  | min\_purchase\_amount| DECIMAL(15,2)  | حداقل مبلغ خرید |
|  | max\_purchase\_amount| DECIMAL(15,2)  | حداکثر مبلغ خرید |
|  | early\_settlement\_discount| DECIMAL(5,2)  DEFAULT 0.00 | تخفیف تسویه زودهنگام |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | terms\_and\_conditions| TEXT  | شرایط و ضوابط |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_installment\_plans | ON id|
| &#128270;  | idx\_installment\_plans\_is\_active | ON is\_active|



### Entity public.knowledge_base_post_tag 
جدول رابطه پایگاه دانش و برچسب‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | knowledge\_base\_id| BIGINT  |
| * &#128270; &#11016; | post\_tag\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_knowledge\_base\_post\_tag | ON id|
| &#128270;  | idx\_kb\_tag\_kb\_id | ON knowledge\_base\_id|
| &#128270;  | idx\_kb\_tag\_tag\_id | ON post\_tag\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_knowledge_base_post_tag knowledge_bases | ( knowledge\_base\_id ) ref [public.knowledge\_bases](#knowledge\_bases) (id) |
|  | FK_knowledge_base_post_tag post_tags | ( post\_tag\_id ) ref [public.post\_tags](#post\_tags) (id) |




### Entity public.knowledge_bases 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | title| VARCHAR(500)  | عنوان |
| * &#128269; | slug| VARCHAR(500)  | اسلاگ |
|  | content| TEXT  | محتوا |
| &#128270; | category| VARCHAR(100)  | دسته‌بندی: vendor\_guide, user\_guide, faq |
| &#128270; | target\_audience| VARCHAR(50)  | مخاطب: vendor, customer, admin, all |
|  | order| VARCHAR  DEFAULT 0 | ترتیب نمایش |
| &#128270; | is\_published| BOOLEAN  DEFAULT FALSE | منتشر شده |
|  | views\_count| VARCHAR  DEFAULT 0 | تعداد بازدید |
|  | helpful\_count| VARCHAR  DEFAULT 0 | تعداد مفید بودن |
|  | not\_helpful\_count| VARCHAR  DEFAULT 0 | تعداد مفید نبودن |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_knowledge\_bases\_slug | ON slug|
| &#128273;  | pk\_knowledge\_bases | ON id|
| &#128270;  | idx\_knowledge\_bases\_slug | ON slug|
| &#128270;  | idx\_knowledge\_bases\_category | ON category|
| &#128270;  | idx\_knowledge\_bases\_target\_audience | ON target\_audience|
| &#128270;  | idx\_knowledge\_bases\_is\_published | ON is\_published|



### Entity public.legal_requests 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128269; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * | company\_name| VARCHAR(255)  | نام شرکت |
| * | company\_number| VARCHAR(100)  | شماره شرکت |
| * | company\_address| TEXT  | آدرس شرکت |
| * | company\_phone| VARCHAR(20)  | تلفن شرکت |
|  | postal\_code| VARCHAR(10)  | کد پستی |
| &#128270; | status| VARCHAR(50)  DEFAULT 'pending' | وضعیت درخواست: pending, approved, rejected |
|  | documents| VARCHAR  | اسناد بارگذاری شده |
|  | admin\_notes| TEXT  | یادداشت‌های مدیر |
|  | approved\_at| VARCHAR  | تاریخ تایید |
| &#11016; | approved\_by| BIGINT  | تایید شده توسط |
|  | rejected\_at| VARCHAR  | تاریخ رد |
|  | rejected\_reason| TEXT  | دلیل رد |
| &#11016; | rejected\_by| BIGINT  | رد شده توسط |
| &#128270; | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_legal\_requests\_user\_id | ON user\_id|
| &#128273;  | pk\_legal\_requests | ON id|
| &#128270;  | idx\_legal\_requests\_user\_id | ON user\_id|
| &#128270;  | idx\_legal\_requests\_status | ON status|
| &#128270;  | idx\_legal\_requests\_created\_at | ON created\_at|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_legal_requests users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_legal_requests users_001 | ( approved\_by ) ref [public.users](#users) (id) |
|  | FK_legal_requests users_002 | ( rejected\_by ) ref [public.users](#users) (id) |




### Entity public.menus 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام منو |
| &#128270; | location| VARCHAR(100)  | موقعیت: header, footer, sidebar, mobile |
|  | items| VARCHAR  | آیتم‌های منو (ساختار سلسله‌مراتبی) |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_menus | ON id|
| &#128270;  | idx\_menus\_location | ON location|
| &#128270;  | idx\_menus\_is\_active | ON is\_active|



### Entity public.official_invoices 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128269; | invoice\_number| VARCHAR(100)  | شماره فاکتور رسمی |
| * &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * | issue\_date| DATE  | تاریخ صدور |
|  | due\_date| DATE  | تاریخ سررسید |
| * | subtotal| DECIMAL(15,2)  DEFAULT 0.00 | جمع فرعی |
|  | tax\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ مالیات |
| * | total\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ کل |
|  | tax\_id\_number| VARCHAR(50)  | شناسه مالیاتی |
|  | economic\_code| VARCHAR(50)  | کد اقتصادی |
|  | invoice\_type| VARCHAR(50)  | نوع فاکتور: cash, installment |
|  | accounting\_sync\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت همگام‌سازی حسابداری: pending, synced |
|  | hamkaran\_invoice\_id| VARCHAR(100)  | شناسه فاکتور در همکاران |
|  | pdf\_path| VARCHAR(500)  | مسیر فایل PDF |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_official\_invoices\_invoice\_number | ON invoice\_number|
| &#128273;  | pk\_official\_invoices | ON id|
| &#128270;  | idx\_official\_invoices\_invoice\_number | ON invoice\_number|
| &#128270;  | idx\_official\_invoices\_order\_id | ON order\_id|
| &#128270;  | idx\_official\_invoices\_user\_id | ON user\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_official_invoices orders | ( order\_id ) ref [public.orders](#orders) (id) |
|  | FK_official_invoices users | ( user\_id ) ref [public.users](#users) (id) |




### Entity public.order_items 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| &#11016; | product\_variant\_id| BIGINT  | شناسه تنوع محصول |
| * &#128270; &#11016; | vendor\_id| BIGINT  | شناسه فروشنده |
| * | product\_name| VARCHAR(500)  | نام محصول (اسنپ‌شات) |
|  | product\_sku| VARCHAR(100)  | کد محصول |
| * | quantity| VARCHAR  DEFAULT 1 | تعداد |
| * | unit\_price| DECIMAL(15,2)  | قیمت واحد |
|  | discount\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ تخفیف |
|  | tax\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ مالیات |
| * | total\_price| DECIMAL(15,2)  | قیمت کل |
|  | attributes| VARCHAR  | ویژگی‌های تنوع (اسنپ‌شات) |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_order\_items | ON id|
| &#128270;  | idx\_order\_items\_order\_id | ON order\_id|
| &#128270;  | idx\_order\_items\_product\_id | ON product\_id|
| &#128270;  | idx\_order\_items\_vendor\_id | ON vendor\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_order_items orders | ( order\_id ) ref [public.orders](#orders) (id) |
|  | FK_order_items products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_order_items product_variants | ( product\_variant\_id ) ref [public.product\_variants](#product\_variants) (id) |
|  | FK_order_items vendors | ( vendor\_id ) ref [public.vendors](#vendors) (id) |




### Entity public.order_return_items 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | order\_return\_id| BIGINT  | شناسه مرجوعی |
| * &#128270; &#11016; | order\_item\_id| BIGINT  | شناسه آیتم سفارش |
| * &#11016; | product\_id| BIGINT  | شناسه محصول |
| * | quantity| VARCHAR  | تعداد |
|  | reason| VARCHAR(255)  | دلیل |
|  | condition| VARCHAR(50)  | وضعیت: unopened, opened, damaged |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_order\_return\_items | ON id|
| &#128270;  | idx\_order\_return\_items\_order\_return\_id | ON order\_return\_id|
| &#128270;  | idx\_order\_return\_items\_order\_item\_id | ON order\_item\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_order_return_items order_returns | ( order\_return\_id ) ref [public.order\_returns](#order\_returns) (id) |
|  | FK_order_return_items order_items | ( order\_item\_id ) ref [public.order\_items](#order\_items) (id) |
|  | FK_order_return_items products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.order_returns 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * &#128269; | return\_number| VARCHAR(50)  | شماره مرجوعی |
|  | reason| VARCHAR(100)  | دلیل: defective, wrong\_item, not\_satisfied |
|  | description| TEXT  | توضیحات |
|  | status| VARCHAR(50)  DEFAULT 'requested' | وضعیت: requested, approved, rejected, completed |
|  | refund\_amount| DECIMAL(15,2)  | مبلغ بازگشتی |
|  | refund\_method| VARCHAR(50)  | روش بازگشت: original\_payment, credit, exchange |
|  | images| VARCHAR  | تصاویر اثبات |
| &#11016; | approved\_by| BIGINT  | تایید شده توسط |
|  | approved\_at| VARCHAR  | تاریخ تایید |
|  | completed\_at| VARCHAR  | تاریخ تکمیل |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_order\_returns\_return\_number | ON return\_number|
| &#128273;  | pk\_order\_returns | ON id|
| &#128270;  | idx\_order\_returns\_order\_id | ON order\_id|
| &#128270;  | idx\_order\_returns\_user\_id | ON user\_id|
| &#128270;  | idx\_order\_returns\_return\_number | ON return\_number|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_order_returns orders | ( order\_id ) ref [public.orders](#orders) (id) |
|  | FK_order_returns users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_order_returns users_001 | ( approved\_by ) ref [public.users](#users) (id) |




### Entity public.order_status_histories 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش |
|  | old\_status| VARCHAR(50)  | وضعیت قبلی |
| * | new\_status| VARCHAR(50)  | وضعیت جدید |
| &#11016; | changed\_by| BIGINT  | تغییر داده شده توسط |
|  | notes| TEXT  | یادداشت‌ها |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_order\_status\_histories | ON id|
| &#128270;  | idx\_order\_status\_histories\_order\_id | ON order\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_order_status_histories orders | ( order\_id ) ref [public.orders](#orders) (id) |
|  | FK_order_status_histories users | ( changed\_by ) ref [public.users](#users) (id) |




### Entity public.orders 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128269; | order\_number| VARCHAR(50)  | شماره سفارش |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| &#128270; &#11016; | vendor\_id| BIGINT  | شناسه فروشنده (برای تقسیم سفارش چند فروشنده‌ای) |
|  | payment\_method| VARCHAR(50)  | روش پرداخت: online, cash, installment |
| &#128270; | payment\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت پرداخت: pending, paid, failed, refunded, partial |
| &#128270; | order\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت سفارش: pending, processing, shipped, delivered, cancelled, returned |
| * | subtotal| DECIMAL(15,2)  DEFAULT 0.00 | جمع فرعی |
|  | discount\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ تخفیف |
|  | tax\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ مالیات |
|  | shipping\_cost| DECIMAL(15,2)  DEFAULT 0.00 | هزینه ارسال |
| * | total\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ کل |
|  | currency| VARCHAR(10)  DEFAULT 'IRR' | واحد پول |
|  | notes| TEXT  | یادداشت‌ها |
|  | customer\_notes| TEXT  | یادداشت مشتری |
|  | admin\_notes| TEXT  | یادداشت مدیر |
| &#11016; | shipping\_address\_id| BIGINT  | شناسه آدرس ارسال |
| &#11016; | billing\_address\_id| BIGINT  | شناسه آدرس صورتحساب |
|  | shipped\_at| VARCHAR  | تاریخ ارسال |
|  | delivered\_at| VARCHAR  | تاریخ تحویل |
|  | cancelled\_at| VARCHAR  | تاریخ لغو |
|  | cancellation\_reason| TEXT  | دلیل لغو |
|  | tracking\_number| VARCHAR(100)  | شماره پیگیری |
|  | postal\_barcode| VARCHAR(100)  | بارکد پستی |
|  | ip\_address| VARCHAR(45)  | آدرس IP |
|  | user\_agent| TEXT  | User Agent مرورگر |
| &#128270; | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_orders\_order\_number | ON order\_number|
| &#128273;  | pk\_orders | ON id|
| &#128270;  | idx\_orders\_order\_number | ON order\_number|
| &#128270;  | idx\_orders\_user\_id | ON user\_id|
| &#128270;  | idx\_orders\_vendor\_id | ON vendor\_id|
| &#128270;  | idx\_orders\_payment\_status | ON payment\_status|
| &#128270;  | idx\_orders\_order\_status | ON order\_status|
| &#128270;  | idx\_orders\_created\_at | ON created\_at|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_orders users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_orders vendors | ( vendor\_id ) ref [public.vendors](#vendors) (id) |
|  | FK_orders user_addresses | ( shipping\_address\_id ) ref [public.user\_addresses](#user\_addresses) (id) |
|  | FK_orders user_addresses_001 | ( billing\_address\_id ) ref [public.user\_addresses](#user\_addresses) (id) |




### Entity public.pages 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | title| VARCHAR(500)  | عنوان صفحه |
| * &#128269; | slug| VARCHAR(500)  | اسلاگ صفحه |
|  | content| TEXT  | محتوای صفحه |
|  | excerpt| TEXT  | خلاصه |
|  | featured\_image| VARCHAR(500)  | تصویر شاخص |
|  | template| VARCHAR(100)  DEFAULT 'default' | قالب: default, full\_width, landing |
| &#128270; | status| VARCHAR(50)  DEFAULT 'draft' | وضعیت: draft, published, scheduled |
|  | published\_at| VARCHAR  | تاریخ انتشار |
| &#128270; &#11016; | author\_id| BIGINT  | شناسه نویسنده |
|  | meta\_title| VARCHAR(255)  | عنوان متا |
|  | meta\_description| TEXT  | توضیحات متا |
|  | meta\_keywords| TEXT  | کلمات کلیدی متا |
|  | seo\_schema| VARCHAR  | اسکیمای سئو |
|  | canonical\_url| VARCHAR(500)  | آدرس کانونیکال |
|  | noindex| BOOLEAN  DEFAULT FALSE | عدم ایندکس |
|  | order| VARCHAR  DEFAULT 0 | ترتیب نمایش |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
| &#128270; | deleted\_at| VARCHAR  |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_pages\_slug | ON slug|
| &#128273;  | pk\_pages | ON id|
| &#128270;  | idx\_pages\_slug | ON slug|
| &#128270;  | idx\_pages\_status | ON status|
| &#128270;  | idx\_pages\_author\_id | ON author\_id|
| &#128270;  | idx\_pages\_deleted\_at | ON deleted\_at|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_pages users | ( author\_id ) ref [public.users](#users) (id) |




### Entity public.payment_gateways 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام درگاه پرداخت |
| * &#128269; | slug| VARCHAR(100)  | اسلاگ |
|  | provider| VARCHAR(100)  | ارائه‌دهنده: zarinpal, saman, mellat, parsian |
|  | merchant\_id| VARCHAR(255)  | شناسه پذیرنده |
|  | api\_key| TEXT  | کلید API (رمزنگاری شده) |
|  | settings| VARCHAR  | تنظیمات |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | is\_default| BOOLEAN  DEFAULT FALSE | درگاه پیش‌فرض |
|  | is\_installment\_default| BOOLEAN  DEFAULT FALSE | درگاه پیش‌فرض اقساط در پیش پرداخت اقساطی |
|  | supported\_payment\_types| VARCHAR  | انواع پرداخت پشتیبانی شده: [online, installment] |
|  | logo| VARCHAR(500)  | لوگو |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_payment\_gateways\_slug | ON slug|
| &#128273;  | pk\_payment\_gateways | ON id|
| &#128270;  | idx\_payment\_gateways\_slug | ON slug|
| &#128270;  | idx\_payment\_gateways\_is\_active | ON is\_active|



### Entity public.permission_role 
جدول رابطه دسترسی‌ها و نقش‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | permission\_id| BIGINT  |
| * &#128270; &#11016; | role\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_permission\_role | ON id|
| &#128270;  | idx\_permission\_role\_permission\_id | ON permission\_id|
| &#128270;  | idx\_permission\_role\_role\_id | ON role\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_permission_role permissions | ( permission\_id ) ref [public.permissions](#permissions) (id) |
|  | FK_permission_role roles | ( role\_id ) ref [public.roles](#roles) (id) |




### Entity public.permissions 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(100)  | نام دسترسی |
| * &#128269; | slug| VARCHAR(100)  | اسلاگ دسترسی |
|  | description| TEXT  | توضیحات دسترسی |
| &#128270; | group| VARCHAR(100)  | گروه دسترسی |
|  | guard\_name| VARCHAR(50)  DEFAULT 'web' | نام گارد |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_permissions\_slug | ON slug|
| &#128273;  | pk\_permissions | ON id|
| &#128270;  | idx\_permissions\_slug | ON slug|
| &#128270;  | idx\_permissions\_group | ON group|



### Entity public.point_rules 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام قانون |
| * &#128270; | event\_type| VARCHAR(50)  | نوع رویداد: purchase, comment, review, question, signup, referral |
|  | points\_per\_action| VARCHAR  | امتیاز به ازای هر عملیات |
|  | points\_per\_currency| VARCHAR  | امتیاز به ازای هر واحد پول (برای خرید) |
|  | max\_points\_per\_transaction| VARCHAR  | حداکثر امتیاز به ازای هر تراکنش |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | valid\_from| VARCHAR  | معتبر از |
|  | valid\_until| VARCHAR  | معتبر تا |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_point\_rules | ON id|
| &#128270;  | idx\_point\_rules\_event\_type | ON event\_type|
| &#128270;  | idx\_point\_rules\_is\_active | ON is\_active|



### Entity public.point_transactions 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | customer\_club\_score\_id| BIGINT  | شناسه امتیاز باشگاه مشتریان |
| * | points| VARCHAR  | امتیازها (مثبت برای کسب، منفی برای مصرف) |
| * | transaction\_type| VARCHAR(50)  | نوع: purchase, comment, question, review, signup, referral, redemption |
| &#128270; | reference\_id| BIGINT  | شناسه مرجع |
| &#128270; | reference\_type| VARCHAR(100)  | نوع مرجع |
|  | description| TEXT  | توضیحات |
|  | expires\_at| VARCHAR  | تاریخ انقضا |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_point\_transactions | ON id|
| &#128270;  | idx\_point\_transactions\_club\_score\_id | ON customer\_club\_score\_id|
| &#128270;  | idx\_point\_transactions\_reference | ON reference\_type, reference\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_point_transactions customer_club_scores | ( customer\_club\_score\_id ) ref [public.customer\_club\_scores](#customer\_club\_scores) (id) |




### Entity public.post_categories 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| &#128270; &#11016; | parent\_id| BIGINT  | شناسه دسته والد |
| * | name| VARCHAR(255)  | نام دسته |
| * &#128269; | slug| VARCHAR(255)  | اسلاگ دسته |
|  | description| TEXT  | توضیحات |
|  | image| VARCHAR(500)  | تصویر دسته |
|  | order| VARCHAR  DEFAULT 0 | ترتیب نمایش |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | meta\_title| VARCHAR(255)  | عنوان متا |
|  | meta\_description| TEXT  | توضیحات متا |
|  | meta\_keywords| TEXT  | کلمات کلیدی متا |
|  | seo\_schema| VARCHAR  | اسکیمای سئو |
|  | canonical\_url| VARCHAR(500)  | آدرس کانونیکال |
|  | noindex| BOOLEAN  DEFAULT FALSE | عدم ایندکس |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_post\_categories\_slug | ON slug|
| &#128273;  | pk\_post\_categories | ON id|
| &#128270;  | idx\_post\_categories\_parent\_id | ON parent\_id|
| &#128270;  | idx\_post\_categories\_slug | ON slug|
| &#128270;  | idx\_post\_categories\_is\_active | ON is\_active|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_post_categories post_categories | ( parent\_id ) ref [public.post\_categories](#post\_categories) (id) |




### Entity public.post_category_post 
جدول رابطه مطالب و دسته‌بندی‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | post\_id| BIGINT  |
| * &#128270; &#11016; | post\_category\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_post\_category\_post | ON id|
| &#128270;  | idx\_post\_category\_post\_post\_id | ON post\_id|
| &#128270;  | idx\_post\_category\_post\_category\_id | ON post\_category\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_post_category_post posts | ( post\_id ) ref [public.posts](#posts) (id) |
|  | FK_post_category_post post_categories | ( post\_category\_id ) ref [public.post\_categories](#post\_categories) (id) |




### Entity public.post_post_tag 
جدول رابطه مطالب و برچسب‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | post\_id| BIGINT  |
| * &#128270; &#11016; | post\_tag\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_post\_post\_tag | ON id|
| &#128270;  | idx\_post\_tag\_post\_id | ON post\_id|
| &#128270;  | idx\_post\_tag\_tag\_id | ON post\_tag\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_post_post_tag posts | ( post\_id ) ref [public.posts](#posts) (id) |
|  | FK_post_post_tag post_tags | ( post\_tag\_id ) ref [public.post\_tags](#post\_tags) (id) |




### Entity public.post_tags 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام برچسب |
| * &#128269; | slug| VARCHAR(255)  | اسلاگ برچسب |
|  | description| TEXT  | توضیحات |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_post\_tags\_slug | ON slug|
| &#128273;  | pk\_post\_tags | ON id|
| &#128270;  | idx\_post\_tags\_slug | ON slug|



### Entity public.posts 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | title| VARCHAR(500)  | عنوان مطلب |
| * &#128269; | slug| VARCHAR(500)  | اسلاگ مطلب |
|  | content| TEXT  | محتوای مطلب |
|  | excerpt| TEXT  | خلاصه |
|  | featured\_image| VARCHAR(500)  | تصویر شاخص |
| &#128270; | status| VARCHAR(50)  DEFAULT 'draft' | وضعیت: draft, published, scheduled |
|  | published\_at| VARCHAR  | تاریخ انتشار |
| &#128270; &#11016; | author\_id| BIGINT  | شناسه نویسنده |
|  | views\_count| VARCHAR  DEFAULT 0 | تعداد بازدید |
|  | meta\_title| VARCHAR(255)  | عنوان متا |
|  | meta\_description| TEXT  | توضیحات متا |
|  | meta\_keywords| TEXT  | کلمات کلیدی متا |
|  | seo\_schema| VARCHAR  | اسکیمای سئو |
|  | canonical\_url| VARCHAR(500)  | آدرس کانونیکال |
|  | noindex| BOOLEAN  DEFAULT FALSE | عدم ایندکس |
|  | reading\_time| VARCHAR  | زمان مطالعه (دقیقه) |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
| &#128270; | deleted\_at| VARCHAR  |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_posts\_slug | ON slug|
| &#128273;  | pk\_posts | ON id|
| &#128270;  | idx\_posts\_slug | ON slug|
| &#128270;  | idx\_posts\_status | ON status|
| &#128270;  | idx\_posts\_author\_id | ON author\_id|
| &#128270;  | idx\_posts\_deleted\_at | ON deleted\_at|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_posts users | ( author\_id ) ref [public.users](#users) (id) |




### Entity public.price_alert_subscriptions 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
|  | target\_price| DECIMAL(15,2)  | قیمت هدف |
| * | alert\_type| VARCHAR(50)  | نوع هشدار: price\_drop, stock\_available, special\_discount |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | notified\_at| VARCHAR  | تاریخ اطلاع‌رسانی |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_price\_alert\_subscriptions | ON id|
| &#128270;  | idx\_price\_alert\_subscriptions\_user\_id | ON user\_id|
| &#128270;  | idx\_price\_alert\_subscriptions\_product\_id | ON product\_id|
| &#128270;  | idx\_price\_alert\_subscriptions\_is\_active | ON is\_active|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_price_alert_subscriptions users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_price_alert_subscriptions products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.price_histories 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| &#128270; &#11016; | product\_variant\_id| BIGINT  | شناسه تنوع محصول |
| * | old\_price| DECIMAL(15,2)  | قیمت قبلی |
| * | new\_price| DECIMAL(15,2)  | قیمت جدید |
|  | change\_percentage| DECIMAL(5,2)  | درصد تغییر |
| &#11016; | changed\_by| BIGINT  | تغییر داده شده توسط |
|  | change\_reason| VARCHAR(255)  | دلیل تغییر |
|  | flagged\_as\_suspicious| BOOLEAN  DEFAULT FALSE | علامت‌گذاری به عنوان مشکوک |
| &#128270; | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_price\_histories | ON id|
| &#128270;  | idx\_price\_histories\_product\_id | ON product\_id|
| &#128270;  | idx\_price\_histories\_variant\_id | ON product\_variant\_id|
| &#128270;  | idx\_price\_histories\_created\_at | ON created\_at|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_price_histories products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_price_histories product_variants | ( product\_variant\_id ) ref [public.product\_variants](#product\_variants) (id) |
|  | FK_price_histories users | ( changed\_by ) ref [public.users](#users) (id) |




### Entity public.product_attribute_values 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_attribute\_id| BIGINT  | شناسه ویژگی محصول |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| * | value| VARCHAR(255)  | مقدار ویژگی |
|  | sku\_suffix| VARCHAR(50)  | پسوند SKU برای تنوع |
|  | price\_adjustment| DECIMAL(15,2)  DEFAULT 0.00 | تعدیل قیمت |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_product\_attribute\_values | ON id|
| &#128270;  | idx\_product\_attribute\_values\_product\_id | ON product\_id|
| &#128270;  | idx\_product\_attribute\_values\_attribute\_id | ON product\_attribute\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_attribute_values product_attributes | ( product\_attribute\_id ) ref [public.product\_attributes](#product\_attributes) (id) |
|  | FK_product_attribute_values products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.product_attributes 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام ویژگی |
| * &#128269; | slug| VARCHAR(255)  | اسلاگ ویژگی |
|  | type| VARCHAR(50)  | نوع: color, size, material |
| &#128270; | is\_filterable| BOOLEAN  DEFAULT TRUE | قابل فیلتر کردن |
|  | is\_variation| BOOLEAN  DEFAULT FALSE | ایجاد تنوع |
|  | order| VARCHAR  DEFAULT 0 | ترتیب نمایش |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_product\_attributes\_slug | ON slug|
| &#128273;  | pk\_product\_attributes | ON id|
| &#128270;  | idx\_product\_attributes\_slug | ON slug|
| &#128270;  | idx\_product\_attributes\_is\_filterable | ON is\_filterable|



### Entity public.product_categories 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| &#128270; &#11016; | parent\_id| BIGINT  | شناسه دسته والد |
| * | name| VARCHAR(255)  | نام دسته |
| * &#128269; | slug| VARCHAR(255)  | اسلاگ دسته |
|  | description| TEXT  | توضیحات |
|  | image| VARCHAR(500)  | تصویر دسته |
|  | icon| VARCHAR(255)  | آیکون دسته |
|  | order| VARCHAR  DEFAULT 0 | ترتیب نمایش |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | meta\_title| VARCHAR(255)  | عنوان متا |
|  | meta\_description| TEXT  | توضیحات متا |
|  | meta\_keywords| TEXT  | کلمات کلیدی متا |
|  | seo\_schema| VARCHAR  | اسکیمای سئو |
|  | canonical\_url| VARCHAR(500)  | آدرس کانونیکال |
|  | noindex| BOOLEAN  DEFAULT FALSE | عدم ایندکس شدن |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_product\_categories\_slug | ON slug|
| &#128273;  | pk\_product\_categories | ON id|
| &#128270;  | idx\_product\_categories\_parent\_id | ON parent\_id|
| &#128270;  | idx\_product\_categories\_slug | ON slug|
| &#128270;  | idx\_product\_categories\_is\_active | ON is\_active|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_categories product_categories | ( parent\_id ) ref [public.product\_categories](#product\_categories) (id) |




### Entity public.product_category_shipping_method 
جدول رابطه دسته‌بندی محصولات و روش‌های ارسال

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | product\_category\_id| BIGINT  |
| * &#128270; &#11016; | shipping\_method\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_product\_category\_shipping\_method | ON id|
| &#128270;  | idx\_category\_shipping\_category\_id | ON product\_category\_id|
| &#128270;  | idx\_category\_shipping\_method\_id | ON shipping\_method\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_category_shipping_method product_categories | ( product\_category\_id ) ref [public.product\_categories](#product\_categories) (id) |
|  | FK_product_category_shipping_method shipping_methods | ( shipping\_method\_id ) ref [public.shipping\_methods](#shipping\_methods) (id) |




### Entity public.product_discounts 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| * | discount\_type| VARCHAR(50)  | نوع تخفیف: percentage, fixed |
| * | discount\_value| DECIMAL(15,2)  | مقدار تخفیف |
| &#128270; | start\_date| VARCHAR  | تاریخ شروع |
| &#128270; | end\_date| VARCHAR  | تاریخ پایان |
|  | min\_quantity| VARCHAR  DEFAULT 1 | حداقل تعداد |
| &#128270; &#11016; | user\_group\_id| BIGINT  | گروه کاربری خاص |
|  | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_product\_discounts | ON id|
| &#128270;  | idx\_product\_discounts\_product\_id | ON product\_id|
| &#128270;  | idx\_product\_discounts\_user\_group\_id | ON user\_group\_id|
| &#128270;  | idx\_product\_discounts\_dates | ON start\_date, end\_date|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_discounts products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_product_discounts user_groups | ( user\_group\_id ) ref [public.user\_groups](#user\_groups) (id) |




### Entity public.product_images 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| * | image\_path| VARCHAR(500)  | مسیر تصویر |
|  | alt\_text| VARCHAR(255)  | متن جایگزین |
|  | title| VARCHAR(255)  | عنوان تصویر |
|  | order| VARCHAR  DEFAULT 0 | ترتیب نمایش |
|  | is\_featured| BOOLEAN  DEFAULT FALSE | تصویر شاخص |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_product\_images | ON id|
| &#128270;  | idx\_product\_images\_product\_id | ON product\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_images products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.product_label_product 
جدول رابطه محصولات و برچسب‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | product\_id| BIGINT  |
| * &#128270; &#11016; | product\_label\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_product\_label\_product | ON id|
| &#128270;  | idx\_product\_label\_product\_product\_id | ON product\_id|
| &#128270;  | idx\_product\_label\_product\_label\_id | ON product\_label\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_label_product products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_product_label_product product_labels | ( product\_label\_id ) ref [public.product\_labels](#product\_labels) (id) |




### Entity public.product_labels 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(100)  | نام برچسب |
| * &#128269; | slug| VARCHAR(100)  | اسلاگ برچسب |
|  | color| VARCHAR(20)  | رنگ متن |
|  | background\_color| VARCHAR(20)  | رنگ پس‌زمینه |
|  | icon| VARCHAR(255)  | آیکون |
|  | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_product\_labels\_slug | ON slug|
| &#128273;  | pk\_product\_labels | ON id|
| &#128270;  | idx\_product\_labels\_slug | ON slug|



### Entity public.product_questions 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * | question| TEXT  | سوال |
|  | answer| TEXT  | پاسخ |
| &#11016; | answered\_by| BIGINT  | پاسخ داده شده توسط |
|  | answered\_by\_type| VARCHAR(50)  | نوع پاسخ‌دهنده: admin, vendor |
| &#128270; | is\_approved| BOOLEAN  DEFAULT FALSE | تایید شده |
|  | answered\_at| VARCHAR  | تاریخ پاسخ |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_product\_questions | ON id|
| &#128270;  | idx\_product\_questions\_product\_id | ON product\_id|
| &#128270;  | idx\_product\_questions\_user\_id | ON user\_id|
| &#128270;  | idx\_product\_questions\_is\_approved | ON is\_approved|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_questions products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_product_questions users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_product_questions users_001 | ( answered\_by ) ref [public.users](#users) (id) |




### Entity public.product_variants 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| * &#128269; | sku| VARCHAR(100)  | کد تنوع |
|  | name| VARCHAR(255)  | نام تنوع |
| * | price| DECIMAL(15,2)  | قیمت |
|  | compare\_price| DECIMAL(15,2)  | قیمت قبل از تخفیف |
|  | stock\_quantity| VARCHAR  DEFAULT 0 | موجودی انبار |
|  | low\_stock\_threshold| VARCHAR  DEFAULT 5 | آستانه موجودی کم |
|  | image| VARCHAR(500)  | تصویر تنوع |
|  | attribute\_values| VARCHAR  | مقادیر ویژگی‌ها: {color: red, size: L} |
|  | is\_default| BOOLEAN  DEFAULT FALSE | آیا پیش‌فرض است |
| &#128270; | status| VARCHAR(50)  DEFAULT 'active' | وضعیت: active, inactive, out\_of\_stock |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_product\_variants\_sku | ON sku|
| &#128273;  | pk\_product\_variants | ON id|
| &#128270;  | idx\_product\_variants\_product\_id | ON product\_id|
| &#128270;  | idx\_product\_variants\_sku | ON sku|
| &#128270;  | idx\_product\_variants\_status | ON status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_variants products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.product_wishlist 
جدول رابطه محصولات و لیست علاقه‌مندی‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | wishlist\_id| BIGINT  |
| * &#128270; &#11016; | product\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_product\_wishlist | ON id|
| &#128270;  | idx\_product\_wishlist\_wishlist\_id | ON wishlist\_id|
| &#128270;  | idx\_product\_wishlist\_product\_id | ON product\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_product_wishlist wishlists | ( wishlist\_id ) ref [public.wishlists](#wishlists) (id) |
|  | FK_product_wishlist products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.products 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | vendor\_id| BIGINT  | شناسه فروشنده |
| &#128270; &#11016; | brand\_id| BIGINT  | شناسه برند |
| * | name| VARCHAR(500)  | نام محصول |
| * &#128269; | slug| VARCHAR(500)  | اسلاگ محصول |
| &#128269; | sku| VARCHAR(100)  | کد محصول |
|  | product\_type| VARCHAR(50)  DEFAULT 'simple' | نوع محصول: simple, variable |
|  | short\_description| TEXT  | توضیحات کوتاه |
|  | description| TEXT  | توضیحات کامل |
| &#128270; | status| VARCHAR(50)  DEFAULT 'draft' | وضعیت: draft, published, out\_of\_stock, discontinued |
|  | featured\_image| VARCHAR(500)  | تصویر شاخص |
|  | price| DECIMAL(15,2)  DEFAULT 0.00 | قیمت |
|  | installment\_price| DECIMAL(15,2)  | قیمت اقساطی |
|  | compare\_price| DECIMAL(15,2)  | قیمت قبل از تخفیف |
|  | cost\_price| DECIMAL(15,2)  | قیمت تمام شده |
|  | is\_featured| BOOLEAN  DEFAULT FALSE | محصول ویژه |
|  | is\_new| BOOLEAN  DEFAULT FALSE | محصول جدید |
|  | preparation\_time| VARCHAR  DEFAULT 0 | زمان آماده‌سازی (روز) |
|  | min\_order\_quantity| VARCHAR  DEFAULT 1 | حداقل تعداد سفارش |
|  | max\_order\_quantity| VARCHAR  | حداکثر تعداد سفارش |
|  | weight| DECIMAL(10,2)  | وزن (کیلوگرم) |
|  | length| DECIMAL(10,2)  | طول (سانتی‌متر) |
|  | width| DECIMAL(10,2)  | عرض (سانتی‌متر) |
|  | height| DECIMAL(10,2)  | ارتفاع (سانتی‌متر) |
|  | ai\_comment\_summary| TEXT  | خلاصه نظرات با هوش مصنوعی |
|  | views\_count| VARCHAR  DEFAULT 0 | تعداد بازدید |
|  | sales\_count| VARCHAR  DEFAULT 0 | تعداد فروش |
|  | rating\_average| DECIMAL(3,2)  DEFAULT 0.00 | میانگین امتیاز |
|  | rating\_count| VARCHAR  DEFAULT 0 | تعداد امتیازها |
|  | meta\_title| VARCHAR(255)  | عنوان متا |
|  | meta\_description| TEXT  | توضیحات متا |
|  | meta\_keywords| TEXT  | کلمات کلیدی متا |
|  | seo\_schema| VARCHAR  | اسکیمای سئو |
|  | canonical\_url| VARCHAR(500)  | آدرس کانونیکال |
|  | noindex| BOOLEAN  DEFAULT FALSE | عدم ایندکس شدن |
| &#128270; | stock\_quantity| VARCHAR  DEFAULT 0 | مقدار موجودی انبار |
|  | approved\_at| VARCHAR  | تاریخ تایید |
| &#11016; | approved\_by| BIGINT  | تایید شده توسط |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
| &#128270; | deleted\_at| VARCHAR  |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_products\_slug | ON slug|
| &#128269;  | unq\_products\_sku | ON sku|
| &#128273;  | pk\_products | ON id|
| &#128270;  | idx\_products\_vendor\_id | ON vendor\_id|
| &#128270;  | idx\_products\_brand\_id | ON brand\_id|
| &#128270;  | idx\_products\_slug | ON slug|
| &#128270;  | idx\_products\_sku | ON sku|
| &#128270;  | idx\_products\_status | ON status|
| &#128270;  | idx\_products\_stock\_quantity | ON stock\_quantity|
| &#128270;  | idx\_products\_deleted\_at | ON deleted\_at|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_products vendors | ( vendor\_id ) ref [public.vendors](#vendors) (id) |
|  | FK_products brands | ( brand\_id ) ref [public.brands](#brands) (id) |
|  | FK_products users | ( approved\_by ) ref [public.users](#users) (id) |




### Entity public.proforma_invoice_items 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | proforma\_invoice\_id| BIGINT  | شناسه پیش‌فاکتور |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| * | quantity| VARCHAR  DEFAULT 1 | تعداد |
| * | unit\_price| DECIMAL(15,2)  | قیمت واحد |
|  | discount\_percentage| DECIMAL(5,2)  DEFAULT 0.00 | درصد تخفیف |
|  | tax\_percentage| DECIMAL(5,2)  DEFAULT 0.00 | درصد مالیات |
| * | total\_price| DECIMAL(15,2)  | قیمت کل |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_proforma\_invoice\_items | ON id|
| &#128270;  | idx\_proforma\_invoice\_items\_proforma\_id | ON proforma\_invoice\_id|
| &#128270;  | idx\_proforma\_invoice\_items\_product\_id | ON product\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_proforma_invoice_items proforma_invoices | ( proforma\_invoice\_id ) ref [public.proforma\_invoices](#proforma\_invoices) (id) |
|  | FK_proforma_invoice_items products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.proforma_invoices 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128269; | invoice\_number| VARCHAR(100)  | شماره پیش‌فاکتور |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| &#128270; | status| VARCHAR(50)  DEFAULT 'draft' | وضعیت: draft, sent, accepted, converted\_to\_order |
| * | subtotal| DECIMAL(15,2)  DEFAULT 0.00 | جمع فرعی |
|  | tax\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ مالیات |
|  | discount\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ تخفیف |
| * | total\_amount| DECIMAL(15,2)  DEFAULT 0.00 | مبلغ کل |
|  | valid\_until| VARCHAR  | معتبر تا |
|  | notes| TEXT  | یادداشت‌ها |
| &#11016; | converted\_order\_id| BIGINT  | شناسه سفارش تبدیل شده |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_proforma\_invoices\_invoice\_number | ON invoice\_number|
| &#128273;  | pk\_proforma\_invoices | ON id|
| &#128270;  | idx\_proforma\_invoices\_invoice\_number | ON invoice\_number|
| &#128270;  | idx\_proforma\_invoices\_user\_id | ON user\_id|
| &#128270;  | idx\_proforma\_invoices\_status | ON status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_proforma_invoices users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_proforma_invoices orders | ( converted\_order\_id ) ref [public.orders](#orders) (id) |




### Entity public.provinces 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(100)  | نام استان |
| * &#128269; | slug| VARCHAR(100)  | اسلاگ استان |
|  | code| VARCHAR(10)  | کد استان |
|  | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال بودن |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_provinces\_slug | ON slug|
| &#128273;  | pk\_provinces | ON id|
| &#128270;  | idx\_provinces\_slug | ON slug|



### Entity public.redirects 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; | old\_url| VARCHAR(500)  | آدرس قدیمی |
| * | new\_url| VARCHAR(500)  | آدرس جدید |
|  | redirect\_code| VARCHAR(10)  DEFAULT '301' | کد ریدایرکت: 301, 302, 307 |
| &#128270; | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | hit\_count| VARCHAR  DEFAULT 0 | تعداد استفاده |
|  | last\_used\_at| VARCHAR  | آخرین استفاده |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_redirects | ON id|
| &#128270;  | idx\_redirects\_old\_url | ON old\_url|
| &#128270;  | idx\_redirects\_is\_active | ON is\_active|



### Entity public.reviews 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش (خرید تایید شده) |
|  | rating| VARCHAR  | امتیاز (1-5) |
|  | title| VARCHAR(500)  | عنوان نظر |
|  | comment| TEXT  | نظر |
|  | advantages| TEXT  | نکات مثبت |
|  | disadvantages| TEXT  | نکات منفی |
|  | images| VARCHAR  | تصاویر |
|  | is\_verified\_purchase| BOOLEAN  DEFAULT FALSE | خرید تایید شده |
| &#128270; | is\_approved| BOOLEAN  DEFAULT FALSE | تایید شده |
|  | helpful\_count| VARCHAR  DEFAULT 0 | تعداد مفید بودن |
|  | not\_helpful\_count| VARCHAR  DEFAULT 0 | تعداد مفید نبودن |
|  | vendor\_reply| TEXT  | پاسخ فروشنده |
|  | vendor\_replied\_at| VARCHAR  | تاریخ پاسخ فروشنده |
| &#11016; | approved\_by| BIGINT  | تایید شده توسط |
|  | approved\_at| VARCHAR  | تاریخ تایید |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_reviews | ON id|
| &#128270;  | idx\_reviews\_product\_id | ON product\_id|
| &#128270;  | idx\_reviews\_user\_id | ON user\_id|
| &#128270;  | idx\_reviews\_order\_id | ON order\_id|
| &#128270;  | idx\_reviews\_is\_approved | ON is\_approved|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_reviews products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_reviews users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_reviews orders | ( order\_id ) ref [public.orders](#orders) (id) |
|  | FK_reviews users_001 | ( approved\_by ) ref [public.users](#users) (id) |


##### Constraints
|Name |Definition |
|---|---|
| Cns_reviews_rating | "rating" &gt;= 1 AND "rating" &lt;= 5 |




### Entity public.role_user 
جدول رابطه کاربران و نقش‌ها

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | role\_id| BIGINT  |
| * &#128270; &#11016; | user\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_role\_user | ON id|
| &#128270;  | idx\_role\_user\_role\_id | ON role\_id|
| &#128270;  | idx\_role\_user\_user\_id | ON user\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_role_user roles | ( role\_id ) ref [public.roles](#roles) (id) |
|  | FK_role_user users | ( user\_id ) ref [public.users](#users) (id) |




### Entity public.roles 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(100)  | نام نقش |
| * &#128269; | slug| VARCHAR(100)  | اسلاگ نقش |
|  | description| TEXT  | توضیحات نقش |
|  | guard\_name| VARCHAR(50)  DEFAULT 'web' | نام گارد: web, api |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_roles\_slug | ON slug|
| &#128273;  | pk\_roles | ON id|
| &#128270;  | idx\_roles\_slug | ON slug|



### Entity public.seo_metas 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| &#128270; | metable\_type| VARCHAR(100)  | نوع موجودیت (polymorphic) |
| &#128270; | metable\_id| BIGINT  | شناسه موجودیت |
|  | title| VARCHAR(255)  | عنوان |
|  | description| TEXT  | توضیحات |
|  | keywords| TEXT  | کلمات کلیدی |
|  | og\_title| VARCHAR(255)  | عنوان Open Graph |
|  | og\_description| TEXT  | توضیحات Open Graph |
|  | og\_image| VARCHAR(500)  | تصویر Open Graph |
|  | twitter\_title| VARCHAR(255)  | عنوان Twitter |
|  | twitter\_description| TEXT  | توضیحات Twitter |
|  | twitter\_image| VARCHAR(500)  | تصویر Twitter |
|  | schema\_markup| VARCHAR  | نشانه‌گذاری اسکیما |
|  | canonical\_url| VARCHAR(500)  | آدرس کانونیکال |
|  | robots\_index| BOOLEAN  DEFAULT TRUE | ایندکس توسط روبات‌ها |
|  | robots\_follow| BOOLEAN  DEFAULT TRUE | دنبال کردن لینک‌ها توسط روبات‌ها |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_seo\_metas | ON id|
| &#128270;  | idx\_seo\_metas\_metable | ON metable\_type, metable\_id|



### Entity public.settings 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; | group| VARCHAR(100)  | گروه: general, shop, payment, shipping, email, sms, seo |
| * | key| VARCHAR(255)  | کلید (منحصر به فرد در گروه) |
|  | value| TEXT  | مقدار (JSON یا متن) |
|  | type| VARCHAR(50)  DEFAULT 'text' | نوع: text, number, boolean, json, file |
| &#128270; | is\_public| BOOLEAN  DEFAULT FALSE | قابل دسترسی در فرانت |
|  | description| TEXT  | توضیحات |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_settings | ON id|
| &#128270;  | idx\_settings\_group | ON group|
| &#128270;  | idx\_settings\_is\_public | ON is\_public|



### Entity public.shipping_method_user_group 
جدول رابطه روش‌های ارسال و گروه‌های کاربری

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | shipping\_method\_id| BIGINT  |
| * &#128270; &#11016; | user\_group\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_shipping\_method\_user\_group | ON id|
| &#128270;  | idx\_shipping\_user\_group\_shipping\_id | ON shipping\_method\_id|
| &#128270;  | idx\_shipping\_user\_group\_group\_id | ON user\_group\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_shipping_method_user_group shipping_methods | ( shipping\_method\_id ) ref [public.shipping\_methods](#shipping\_methods) (id) |
|  | FK_shipping_method_user_group user_groups | ( user\_group\_id ) ref [public.user\_groups](#user\_groups) (id) |




### Entity public.shipping_methods 
|Idx |Name |Data Type |
|---|---|---|
| &#11019; | id| BIGINT  |




### Entity public.shipping_zones 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام منطقه ارسال |
| * &#128270; &#11016; | shipping\_method\_id| BIGINT  | شناسه روش ارسال |
| &#128270; &#11016; | province\_id| BIGINT  | شناسه استان |
| &#128270; &#11016; | city\_id| BIGINT  | شناسه شهر |
|  | cost\_adjustment| DECIMAL(15,2)  DEFAULT 0.00 | تعدیل هزینه برای این منطقه |
|  | delivery\_days\_adjustment| VARCHAR  DEFAULT 0 | تعدیل روزهای تحویل |
|  | is\_available| BOOLEAN  DEFAULT TRUE | در دسترس بودن |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_shipping\_zones | ON id|
| &#128270;  | idx\_shipping\_zones\_shipping\_method\_id | ON shipping\_method\_id|
| &#128270;  | idx\_shipping\_zones\_province\_id | ON province\_id|
| &#128270;  | idx\_shipping\_zones\_city\_id | ON city\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_shipping_zones shipping_methods | ( shipping\_method\_id ) ref [public.shipping\_methods](#shipping\_methods) (id) |
|  | FK_shipping_zones provinces | ( province\_id ) ref [public.provinces](#provinces) (id) |
|  | FK_shipping_zones cities | ( city\_id ) ref [public.cities](#cities) (id) |




### Entity public.sitemaps 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; | url| VARCHAR(500)  | آدرس URL |
| &#128270; | type| VARCHAR(100)  | نوع: page, post, product, category |
|  | priority| DECIMAL(2,1)  DEFAULT 0.5 | اولویت (0.0-1.0) |
|  | change\_frequency| VARCHAR(50)  DEFAULT 'weekly' | فرکانس تغییر: always, hourly, daily, weekly, monthly, yearly, never |
|  | last\_modified| VARCHAR  | آخرین تغییر |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_sitemaps | ON id|
| &#128270;  | idx\_sitemaps\_url | ON url|
| &#128270;  | idx\_sitemaps\_type | ON type|



### Entity public.stock_histories 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| &#128270; &#11016; | product\_variant\_id| BIGINT  | شناسه تنوع محصول |
| * | old\_stock| VARCHAR  | موجودی قبلی |
| * | new\_stock| VARCHAR  | موجودی جدید |
| * | stock\_change| VARCHAR  | تغییر موجودی (+/-) |
| * &#128270; | change\_type| VARCHAR(50)  | نوع تغییر: manual, sale, return, import, adjustment |
|  | reference\_id| BIGINT  | شناسه مرجع |
|  | reference\_type| VARCHAR(100)  | نوع مرجع |
| &#11016; | changed\_by| BIGINT  | تغییر داده شده توسط |
|  | notes| TEXT  | یادداشت‌ها |
| &#128270; | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_stock\_histories | ON id|
| &#128270;  | idx\_stock\_histories\_product\_id | ON product\_id|
| &#128270;  | idx\_stock\_histories\_variant\_id | ON product\_variant\_id|
| &#128270;  | idx\_stock\_histories\_created\_at | ON created\_at|
| &#128270;  | idx\_stock\_histories\_change\_type | ON change\_type|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_stock_histories products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_stock_histories product_variants | ( product\_variant\_id ) ref [public.product\_variants](#product\_variants) (id) |
|  | FK_stock_histories users | ( changed\_by ) ref [public.users](#users) (id) |




### Entity public.system_alerts 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; | type| VARCHAR(50)  | نوع: info, warning, error, critical |
| * | title| VARCHAR(500)  | عنوان |
| * | message| TEXT  | پیام |
|  | context| VARCHAR  | داده‌های مرتبط |
| &#128270; | is\_resolved| BOOLEAN  DEFAULT FALSE | حل شده |
|  | resolved\_at| VARCHAR  | تاریخ حل |
| &#11016; | resolved\_by| BIGINT  | حل شده توسط |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_system\_alerts | ON id|
| &#128270;  | idx\_system\_alerts\_type | ON type|
| &#128270;  | idx\_system\_alerts\_is\_resolved | ON is\_resolved|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_system_alerts users | ( resolved\_by ) ref [public.users](#users) (id) |




### Entity public.ticket_attachments 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | ticket\_message\_id| BIGINT  | شناسه پیام تیکت |
| * | file\_path| VARCHAR(500)  | مسیر فایل |
| * | file\_name| VARCHAR(255)  | نام فایل |
|  | file\_type| VARCHAR(100)  | نوع فایل |
|  | file\_size| BIGINT  | حجم فایل |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_ticket\_attachments | ON id|
| &#128270;  | idx\_ticket\_attachments\_message\_id | ON ticket\_message\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_ticket_attachments ticket_messages | ( ticket\_message\_id ) ref [public.ticket\_messages](#ticket\_messages) (id) |




### Entity public.ticket_messages 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | ticket\_id| BIGINT  | شناسه تیکت |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| * | message| TEXT  | پیام |
|  | is\_internal| BOOLEAN  DEFAULT FALSE | یادداشت داخلی کارکنان |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_ticket\_messages | ON id|
| &#128270;  | idx\_ticket\_messages\_ticket\_id | ON ticket\_id|
| &#128270;  | idx\_ticket\_messages\_user\_id | ON user\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_ticket_messages tickets | ( ticket\_id ) ref [public.tickets](#tickets) (id) |
|  | FK_ticket_messages users | ( user\_id ) ref [public.users](#users) (id) |




### Entity public.tickets 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128269; | ticket\_number| VARCHAR(50)  | شماره تیکت |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| &#128270; &#11016; | vendor\_id| BIGINT  | شناسه فروشنده |
|  | department| VARCHAR(100)  | بخش: support, technical, financial, complaint |
| * | subject| VARCHAR(500)  | موضوع |
|  | priority| VARCHAR(50)  DEFAULT 'medium' | اولویت: low, medium, high, urgent |
| &#128270; | status| VARCHAR(50)  DEFAULT 'open' | وضعیت: open, in\_progress, waiting\_customer, resolved, closed |
| &#128270; &#11016; | assigned\_to| BIGINT  | اختصاص داده شده به (پشتیبان) |
|  | closed\_at| VARCHAR  | تاریخ بستن |
| &#11016; | closed\_by| BIGINT  | بسته شده توسط |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_tickets\_ticket\_number | ON ticket\_number|
| &#128273;  | pk\_tickets | ON id|
| &#128270;  | idx\_tickets\_ticket\_number | ON ticket\_number|
| &#128270;  | idx\_tickets\_user\_id | ON user\_id|
| &#128270;  | idx\_tickets\_vendor\_id | ON vendor\_id|
| &#128270;  | idx\_tickets\_status | ON status|
| &#128270;  | idx\_tickets\_assigned\_to | ON assigned\_to|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_tickets users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_tickets vendors | ( vendor\_id ) ref [public.vendors](#vendors) (id) |
|  | FK_tickets users_001 | ( assigned\_to ) ref [public.users](#users) (id) |
|  | FK_tickets users_002 | ( closed\_by ) ref [public.users](#users) (id) |




### Entity public.tiered_discounts 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
| &#128270; &#11016; | user\_group\_id| BIGINT  | شناسه گروه کاربری |
| * | min\_quantity| VARCHAR  | حداقل تعداد |
|  | max\_quantity| VARCHAR  | حداکثر تعداد |
|  | discount\_percentage| DECIMAL(5,2)  | درصد تخفیف |
|  | discount\_amount| DECIMAL(15,2)  | مبلغ تخفیف |
|  | is\_active| BOOLEAN  DEFAULT TRUE | وضعیت فعال |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_tiered\_discounts | ON id|
| &#128270;  | idx\_tiered\_discounts\_product\_id | ON product\_id|
| &#128270;  | idx\_tiered\_discounts\_user\_group\_id | ON user\_group\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_tiered_discounts products | ( product\_id ) ref [public.products](#products) (id) |
|  | FK_tiered_discounts user_groups | ( user\_group\_id ) ref [public.user\_groups](#user\_groups) (id) |




### Entity public.torob_price_syncs 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | product\_id| BIGINT  | شناسه محصول |
|  | torob\_price| DECIMAL(15,2)  | قیمت ترب |
|  | our\_price| DECIMAL(15,2)  | قیمت ما |
|  | price\_difference| DECIMAL(15,2)  | اختلاف قیمت |
|  | competitor\_count| VARCHAR  DEFAULT 0 | تعداد رقبا |
|  | last\_synced\_at| VARCHAR  | آخرین همگام‌سازی |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_torob\_price\_syncs | ON id|
| &#128270;  | idx\_torob\_price\_syncs\_product\_id | ON product\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_torob_price_syncs products | ( product\_id ) ref [public.products](#products) (id) |




### Entity public.transactions 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| &#128270; | transactionable\_type| VARCHAR(100)  | نوع موجودیت (polymorphic) |
| &#128270; | transactionable\_id| BIGINT  | شناسه موجودیت (polymorphic) |
| &#128270; &#11016; | order\_id| BIGINT  | شناسه سفارش |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
| &#11016; | payment\_gateway\_id| BIGINT  | شناسه درگاه پرداخت |
| * &#128269; | transaction\_number| VARCHAR(100)  | شماره تراکنش |
| * | amount| DECIMAL(15,2)  | مبلغ |
|  | currency| VARCHAR(10)  DEFAULT 'IRR' | واحد پول |
| &#128270; | status| VARCHAR(50)  DEFAULT 'pending' | وضعیت: pending, successful, failed, refunded |
|  | payment\_method| VARCHAR(50)  | روش پرداخت: online, cash, cheque, credit |
|  | gateway\_response| VARCHAR  | پاسخ درگاه |
|  | tracking\_code| VARCHAR(100)  | کد پیگیری |
|  | reference\_number| VARCHAR(100)  | شماره مرجع |
|  | ip\_address| VARCHAR(45)  | آدرس IP |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_transactions\_transaction\_number | ON transaction\_number|
| &#128273;  | pk\_transactions | ON id|
| &#128270;  | idx\_transactions\_user\_id | ON user\_id|
| &#128270;  | idx\_transactions\_order\_id | ON order\_id|
| &#128270;  | idx\_transactions\_transaction\_number | ON transaction\_number|
| &#128270;  | idx\_transactions\_transactionable | ON transactionable\_type, transactionable\_id|
| &#128270;  | idx\_transactions\_status | ON status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_transactions users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_transactions payment_gateways | ( payment\_gateway\_id ) ref [public.payment\_gateways](#payment\_gateways) (id) |
|  | FK_transactions orders | ( order\_id ) ref [public.orders](#orders) (id) |




### Entity public.user_addresses 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
|  | title| VARCHAR(100)  | عنوان آدرس: خانه، محل کار و غیره |
| * &#128270; &#11016; | province\_id| BIGINT  | شناسه استان |
| * &#128270; &#11016; | city\_id| BIGINT  | شناسه شهر |
|  | postal\_code| VARCHAR(10)  | کد پستی |
| * | address| TEXT  | آدرس کامل |
|  | latitude| DECIMAL(10,8)  | عرض جغرافیایی |
|  | longitude| DECIMAL(11,8)  | طول جغرافیایی |
|  | is\_default| BOOLEAN  DEFAULT FALSE | آیا آدرس پیش فرض است |
|  | recipient\_name| VARCHAR(255)  | نام گیرنده |
|  | recipient\_phone| VARCHAR(20)  | شماره تلفن گیرنده |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_user\_addresses | ON id|
| &#128270;  | idx\_user\_addresses\_user\_id | ON user\_id|
| &#128270;  | idx\_user\_addresses\_province\_id | ON province\_id|
| &#128270;  | idx\_user\_addresses\_city\_id | ON city\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_user_addresses users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_user_addresses provinces | ( province\_id ) ref [public.provinces](#provinces) (id) |
|  | FK_user_addresses cities | ( city\_id ) ref [public.cities](#cities) (id) |




### Entity public.user_group_user 
جدول رابطه کاربران و گروه‌های کاربری

|Idx |Name |Data Type |
|---|---|---|
| * &#128273;  | id| VARCHAR  |
| * &#128270; &#11016; | user\_id| BIGINT  |
| * &#128270; &#11016; | user\_group\_id| BIGINT  |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_user\_group\_user | ON id|
| &#128270;  | idx\_user\_group\_user\_user\_id | ON user\_id|
| &#128270;  | idx\_user\_group\_user\_group\_id | ON user\_group\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_user_group_user users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_user_group_user user_groups | ( user\_group\_id ) ref [public.user\_groups](#user\_groups) (id) |




### Entity public.user_groups 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * | name| VARCHAR(255)  | نام گروه کاربری |
|  | description| TEXT  | توضیحات گروه |
| &#128270; | type| VARCHAR(50)  | نوع: installment\_eligible, wholesale, vip |
|  | installment\_enabled| BOOLEAN  DEFAULT FALSE | آیا اقساط فعال است |
|  | credit\_limit| DECIMAL(15,2)  | سقف اعتبار |
|  | discount\_percentage| DECIMAL(5,2)  | درصد تخفیف |
|  | settings| VARCHAR  | تنظیمات اضافی |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_user\_groups | ON id|
| &#128270;  | idx\_user\_groups\_type | ON type|



### Entity public.user_profiles 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128269; &#11016; | user\_id| BIGINT  | شناسه کاربر |
|  | first\_name| VARCHAR(100)  | نام |
|  | last\_name| VARCHAR(100)  | نام خانوادگی |
|  | company\_name| VARCHAR(255)  | نام شرکت برای کاربران حقوقی |
|  | company\_registration\_number| VARCHAR(50)  | شماره ثبت شرکت |
|  | economic\_code| VARCHAR(50)  | کد اقتصادی |
|  | date\_of\_birth| DATE  | تاریخ تولد |
|  | gender| VARCHAR(20)  | جنسیت: male, female, other |
|  | bio| TEXT  | بیوگرافی کاربر |
|  | preferences| VARCHAR  | تنظیمات: اعلان پیامکی، ایمیل و غیره |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_user\_profiles | ON id|
| &#128269;  | idx\_user\_profiles\_user\_id | ON user\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_user_profiles users | ( user\_id ) ref [public.users](#users) (id) |




### Entity public.users 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| &#128269; | username| VARCHAR(100)  | نام کاربری |
| * &#128269; | email| VARCHAR(255)  | ایمیل کاربر |
| * &#128269; | phone| VARCHAR(20)  | شماره تلفن |
| * | password| VARCHAR(255)  | رمز عبور هش شده |
| &#128269; | national\_code| VARCHAR(10)  | کد ملی برای تایید شاهکار |
| * &#128270; | user\_type| VARCHAR(50)  DEFAULT 'customer' | نوع کاربر: customer, vendor, legal\_customer, admin, support |
| * &#128270; | status| VARCHAR(50)  DEFAULT 'active' | وضعیت: active, banned, pending, suspended |
|  | email\_verified\_at| VARCHAR  | تاریخ تایید ایمیل |
|  | phone\_verified\_at| VARCHAR  | تاریخ تایید شماره تلفن |
|  | is\_legal\_user| BOOLEAN  DEFAULT FALSE | آیا کاربر حقوقی است |
|  | legal\_verification\_status| VARCHAR(50)  DEFAULT 'pending' | وضعیت تایید حقوقی: pending, approved, rejected |
|  | shahkar\_verified| BOOLEAN  DEFAULT FALSE | آیا از طریق شاهکار تایید شده |
|  | shahkar\_verification\_date| VARCHAR  | تاریخ تایید شاهکار |
|  | purchase\_limit| DECIMAL(15,2)  | محدودیت خرید کاربر |
|  | avatar| VARCHAR(500)  | مسیر تصویر پروفایل |
|  | remember\_token| VARCHAR(100)  | توکن یادآوری |
|  | last\_login\_at| VARCHAR  | آخرین زمان ورود |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
| &#128270; | deleted\_at| VARCHAR  | تاریخ حذف نرم |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_users\_username | ON username|
| &#128269;  | unq\_users\_email | ON email|
| &#128269;  | unq\_users\_phone | ON phone|
| &#128269;  | unq\_users\_national\_code | ON national\_code|
| &#128273;  | pk\_users | ON id|
| &#128270;  | idx\_users\_email | ON email|
| &#128270;  | idx\_users\_phone | ON phone|
| &#128270;  | idx\_users\_national\_code | ON national\_code|
| &#128270;  | idx\_users\_user\_type | ON user\_type|
| &#128270;  | idx\_users\_status | ON status|
| &#128270;  | idx\_users\_deleted\_at | ON deleted\_at|



### Entity public.vendor_finances 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | vendor\_id| BIGINT  | شناسه فروشنده |
| * &#128270; | transaction\_type| VARCHAR(50)  | نوع تراکنش: sale, commission, settlement, debt, credit |
| * | amount| DECIMAL(15,2)  | مبلغ |
| * | balance| DECIMAL(15,2)  | موجودی جاری |
| &#128270; | reference\_id| BIGINT  | شناسه مرجع (سفارش یا غیره) |
| &#128270; | reference\_type| VARCHAR(100)  | نوع مرجع (polymorphic) |
|  | description| TEXT  | توضیحات |
|  | status| VARCHAR(50)  DEFAULT 'pending' | وضعیت: pending, completed, cancelled |
|  | settlement\_date| VARCHAR  | تاریخ تسویه |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_vendor\_finances | ON id|
| &#128270;  | idx\_vendor\_finances\_vendor\_id | ON vendor\_id|
| &#128270;  | idx\_vendor\_finances\_transaction\_type | ON transaction\_type|
| &#128270;  | idx\_vendor\_finances\_reference | ON reference\_type, reference\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_vendor_finances vendors | ( vendor\_id ) ref [public.vendors](#vendors) (id) |




### Entity public.vendor_ratings 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | vendor\_id| BIGINT  | شناسه فروشنده |
| * &#128270; | order\_id| BIGINT  | شناسه سفارش |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
|  | shipping\_rating| VARCHAR  | امتیاز ارسال (1-5) |
|  | sales\_rating| VARCHAR  | امتیاز فروش (1-5) |
|  | overall\_rating| DECIMAL(3,2)  | امتیاز کلی |
|  | comment| TEXT  | نظر کاربر |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_vendor\_ratings | ON id|
| &#128270;  | idx\_vendor\_ratings\_vendor\_id | ON vendor\_id|
| &#128270;  | idx\_vendor\_ratings\_user\_id | ON user\_id|
| &#128270;  | idx\_vendor\_ratings\_order\_id | ON order\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_vendor_ratings vendors | ( vendor\_id ) ref [public.vendors](#vendors) (id) |
|  | FK_vendor_ratings users | ( user\_id ) ref [public.users](#users) (id) |


##### Constraints
|Name |Definition |
|---|---|
| Cns_vendor_ratings_shipping_rating | "shipping\_rating" &gt;= 1 AND "shipping\_rating" &lt;= 5 |
| Cns_vendor_ratings_sales_rating | "sales\_rating" &gt;= 1 AND "sales\_rating" &lt;= 5 |




### Entity public.vendor_working_places 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | vendor\_id| BIGINT  | شناسه فروشنده |
|  | name| VARCHAR(255)  | نام محل کار |
| * &#11016; | province\_id| BIGINT  | شناسه استان |
| * &#11016; | city\_id| BIGINT  | شناسه شهر |
| * | address| TEXT  | آدرس |
|  | postal\_code| VARCHAR(10)  | کد پستی |
|  | phone| VARCHAR(20)  | تلفن |
|  | is\_main| BOOLEAN  DEFAULT FALSE | آیا محل اصلی است |
|  | latitude| DECIMAL(10,8)  | عرض جغرافیایی |
|  | longitude| DECIMAL(11,8)  | طول جغرافیایی |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_vendor\_working\_places | ON id|
| &#128270;  | idx\_vendor\_working\_places\_vendor\_id | ON vendor\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_vendor_working_places vendors | ( vendor\_id ) ref [public.vendors](#vendors) (id) |
|  | FK_vendor_working_places provinces | ( province\_id ) ref [public.provinces](#provinces) (id) |
|  | FK_vendor_working_places cities | ( city\_id ) ref [public.cities](#cities) (id) |




### Entity public.vendors 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128269; &#11016; | user\_id| BIGINT  | شناسه کاربر فروشنده |
| * | shop\_name| VARCHAR(255)  | نام فروشگاه |
| * &#128269; | shop\_slug| VARCHAR(255)  | اسلاگ فروشگاه |
|  | shop\_description| TEXT  | توضیحات فروشگاه |
|  | shop\_logo| VARCHAR(500)  | لوگوی فروشگاه |
|  | shop\_banner| VARCHAR(500)  | بنر فروشگاه |
|  | legal\_name| VARCHAR(255)  | نام قانونی |
|  | registration\_number| VARCHAR(50)  | شماره ثبت |
|  | economic\_code| VARCHAR(50)  | کد اقتصادی |
|  | national\_id| VARCHAR(10)  | شناسه ملی |
|  | shahkar\_verified| BOOLEAN  DEFAULT FALSE | تایید شاهکار |
|  | shahkar\_verification\_date| VARCHAR  | تاریخ تایید شاهکار |
| &#128270; | status| VARCHAR(50)  DEFAULT 'pending' | وضعیت: pending, approved, rejected, suspended, blocked |
|  | commission\_rate| DECIMAL(5,2)  DEFAULT 0.00 | نرخ کارمزد |
|  | rating| DECIMAL(3,2)  DEFAULT 0.00 | امتیاز فروشنده |
|  | total\_sales| DECIMAL(15,2)  DEFAULT 0.00 | کل فروش |
|  | total\_orders| VARCHAR  DEFAULT 0 | تعداد کل سفارشات |
|  | working\_hours| VARCHAR  | ساعات کاری: {monday: {open: 09:00, close: 18:00}} |
|  | is\_featured| BOOLEAN  DEFAULT FALSE | آیا ویژه است |
|  | approval\_date| VARCHAR  | تاریخ تایید |
| &#11016; | approved\_by| BIGINT  | تایید شده توسط |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
| &#128270; | deleted\_at| VARCHAR  |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128269;  | unq\_vendors\_shop\_slug | ON shop\_slug|
| &#128273;  | pk\_vendors | ON id|
| &#128269;  | idx\_vendors\_user\_id | ON user\_id|
| &#128270;  | idx\_vendors\_shop\_slug | ON shop\_slug|
| &#128270;  | idx\_vendors\_status | ON status|
| &#128270;  | idx\_vendors\_deleted\_at | ON deleted\_at|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_vendors users | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_vendors users_001 | ( user\_id ) ref [public.users](#users) (id) |
|  | FK_vendors users_002 | ( approved\_by ) ref [public.users](#users) (id) |




### Entity public.voip_calls 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  | id| VARCHAR  |  |
| * &#128270; &#11016; | support\_user\_id| BIGINT  | شناسه کاربر پشتیبانی |
| &#128270; &#11016; | customer\_user\_id| BIGINT  | شناسه کاربر مشتری |
|  | call\_direction| VARCHAR(50)  | جهت تماس: inbound, outbound |
|  | phone\_number| VARCHAR(20)  | شماره تلفن |
|  | duration| VARCHAR  DEFAULT 0 | مدت زمان (ثانیه) |
| &#128270; | call\_status| VARCHAR(50)  | وضعیت تماس: answered, missed, busy, failed |
|  | recording\_url| VARCHAR(500)  | آدرس ضبط تماس |
|  | notes| TEXT  | یادداشت‌ها |
|  | started\_at| VARCHAR  | تاریخ شروع |
|  | ended\_at| VARCHAR  | تاریخ پایان |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_voip\_calls | ON id|
| &#128270;  | idx\_voip\_calls\_support\_user\_id | ON support\_user\_id|
| &#128270;  | idx\_voip\_calls\_customer\_user\_id | ON customer\_user\_id|
| &#128270;  | idx\_voip\_calls\_call\_status | ON call\_status|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_voip_calls users | ( support\_user\_id ) ref [public.users](#users) (id) |
|  | FK_voip_calls users_001 | ( customer\_user\_id ) ref [public.users](#users) (id) |




### Entity public.wishlists 
|Idx |Name |Data Type |Description |
|---|---|---|---|
| * &#128273;  &#11019; | id| VARCHAR  |  |
| * &#128270; &#11016; | user\_id| BIGINT  | شناسه کاربر |
|  | name| VARCHAR(255)  DEFAULT 'My Wishlist' | نام لیست علاقه‌مندی‌ها |
|  | is\_public| BOOLEAN  DEFAULT FALSE | عمومی |
|  | created\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |
|  | updated\_at| VARCHAR  DEFAULT CURRENT_TIMESTAMP |  |


##### Indexes 
|Type |Name |On |
|---|---|---|
| &#128273;  | pk\_wishlists | ON id|
| &#128270;  | idx\_wishlists\_user\_id | ON user\_id|

##### Foreign Keys
|Type |Name |On |
|---|---|---|
|  | FK_wishlists users | ( user\_id ) ref [public.users](#users) (id) |





