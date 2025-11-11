<?php

return [

    'builder' => [

        'actions' => [

            'clone' => [
                'label' => 'کپی‌برداری',
            ],

            'add' => [

                'label' => 'افزودن به :label',

                'modal' => [

                    'heading' => 'افزودن به :label',

                    'actions' => [

                        'add' => [
                            'label' => 'افزودن',
                        ],

                    ],

                ],

            ],

            'add_between' => [

                'label' => 'درج بین بلوک‌ها',

                'modal' => [

                    'heading' => 'افزودن به :label',

                    'actions' => [

                        'add' => [
                            'label' => 'افزودن',
                        ],

                    ],

                ],

            ],

            'delete' => [
                'label' => 'حذف',
            ],

            'edit' => [

                'label' => 'ویرایش',

                'modal' => [

                    'heading' => 'ویرایش بلوک',

                    'actions' => [

                        'save' => [
                            'label' => 'ذخیره تغییرات',
                        ],

                    ],

                ],

            ],

            'reorder' => [
                'label' => 'جابه‌جایی',
            ],

            'move_down' => [
                'label' => 'حرکت به پایین',
            ],

            'move_up' => [
                'label' => 'حرکت به بالا',
            ],

            'collapse' => [
                'label' => 'جمع‌کردن',
            ],

            'expand' => [
                'label' => 'باز کردن',
            ],

            'collapse_all' => [
                'label' => 'جمع‌کردن همه',
            ],

            'expand_all' => [
                'label' => 'باز کردن همه',
            ],

        ],

    ],

    'checkbox_list' => [

        'actions' => [

            'deselect_all' => [
                'label' => 'لغو انتخاب همه',
            ],

            'select_all' => [
                'label' => 'انتخاب همه',
            ],

        ],

    ],

    'file_upload' => [

        'editor' => [

            'actions' => [

                'cancel' => [
                    'label' => 'لغو',
                ],

                'drag_crop' => [
                    'label' => 'حالت کشیدن «برش»',
                ],

                'drag_move' => [
                    'label' => 'حالت کشیدن «جابه‌جایی»',
                ],

                'flip_horizontal' => [
                    'label' => 'وارونه کردن تصویر به صورت افقی',
                ],

                'flip_vertical' => [
                    'label' => 'وارونه کردن تصویر به صورت عمودی',
                ],

                'move_down' => [
                    'label' => 'حرکت تصویر به پایین',
                ],

                'move_left' => [
                    'label' => 'حرکت تصویر به چپ',
                ],

                'move_right' => [
                    'label' => 'حرکت تصویر به راست',
                ],

                'move_up' => [
                    'label' => 'حرکت تصویر به بالا',
                ],

                'reset' => [
                    'label' => 'بازنشانی',
                ],

                'rotate_left' => [
                    'label' => 'چرخش تصویر به چپ',
                ],

                'rotate_right' => [
                    'label' => 'چرخش تصویر به راست',
                ],

                'set_aspect_ratio' => [
                    'label' => 'تنظیم نسبت ابعاد به :ratio',
                ],

                'save' => [
                    'label' => 'ذخیره',
                ],

                'zoom_100' => [
                    'label' => 'بزرگنمایی تصویر به 100٪',
                ],

                'zoom_in' => [
                    'label' => 'بزرگنمایی',
                ],

                'zoom_out' => [
                    'label' => 'کوچک‌نمایی',
                ],

            ],

            'fields' => [

                'height' => [
                    'label' => 'ارتفاع',
                    'unit' => 'پیکسل',
                ],

                'rotation' => [
                    'label' => 'چرخش',
                    'unit' => 'درجه',
                ],

                'width' => [
                    'label' => 'عرض',
                    'unit' => 'پیکسل',
                ],

                'x_position' => [
                    'label' => 'X',
                    'unit' => 'پیکسل',
                ],

                'y_position' => [
                    'label' => 'Y',
                    'unit' => 'پیکسل',
                ],

            ],

            'aspect_ratios' => [

                'label' => 'نسبت‌های ابعاد',

                'no_fixed' => [
                    'label' => 'آزاد',
                ],

            ],

            'svg' => [

                'messages' => [
                    'confirmation' => 'ویرایش فایل‌های SVG توصیه نمی‌شود، زیرا ممکن است باعث کاهش کیفیت در هنگام مقیاس‌دهی شود.\nآیا مطمئن هستید که می‌خواهید ادامه دهید؟',
                    'disabled' => 'ویرایش فایل‌های SVG غیرفعال است، زیرا ممکن است باعث کاهش کیفیت در هنگام مقیاس‌دهی شود.',
                ],

            ],

        ],

    ],

    'key_value' => [

        'actions' => [

            'add' => [
                'label' => 'افزودن ردیف',
            ],

            'delete' => [
                'label' => 'حذف ردیف',
            ],

            'reorder' => [
                'label' => 'مرتب‌سازی مجدد ردیف',
            ],

        ],

        'fields' => [

            'key' => [
                'label' => 'کلید',
            ],

            'value' => [
                'label' => 'مقدار',
            ],

        ],

    ],

    'markdown_editor' => [

        'file_attachments_accepted_file_types_message' => 'فایل‌های آپلود شده باید از نوع زیر باشند: :values.',

        'file_attachments_max_size_message' => 'حجم فایل‌های آپلود شده نباید بیشتر از :max کیلوبایت باشد.',

        'tools' => [
            'attach_files' => 'پیوست فایل',
            'blockquote' => 'نقل‌قول',
            'bold' => 'ضخیم',
            'bullet_list' => 'لیست نامرتب',
            'code_block' => 'بلوک کد',
            'heading' => 'سرفصل',
            'italic' => 'مورب',
            'link' => 'پیوند',
            'ordered_list' => 'لیست شماره‌دار',
            'redo' => 'انجام مجدد',
            'strike' => 'خط‌خورده',
            'table' => 'جدول',
            'undo' => 'واگرد',
        ],

    ],

    'modal_table_select' => [

        'actions' => [

            'select' => [

                'label' => 'انتخاب',

                'actions' => [

                    'select' => [
                        'label' => 'انتخاب',
                    ],

                ],

            ],

        ],

    ],

    'radio' => [

        'boolean' => [
            'true' => 'بله',
            'false' => 'خیر',
        ],

    ],

    'repeater' => [

        'actions' => [

            'add' => [
                'label' => 'افزودن به :label',
            ],

            'add_between' => [
                'label' => 'درج بین',
            ],

            'delete' => [
                'label' => 'حذف',
            ],

            'clone' => [
                'label' => 'کپی‌برداری',
            ],

            'reorder' => [
                'label' => 'جابه‌جایی',
            ],

            'move_down' => [
                'label' => 'حرکت به پایین',
            ],

            'move_up' => [
                'label' => 'حرکت به بالا',
            ],

            'collapse' => [
                'label' => 'جمع‌کردن',
            ],

            'expand' => [
                'label' => 'باز کردن',
            ],

            'collapse_all' => [
                'label' => 'جمع‌کردن همه',
            ],

            'expand_all' => [
                'label' => 'باز کردن همه',
            ],

        ],

    ],

    'rich_editor' => [

        'actions' => [

            'attach_files' => [

                'label' => 'آپلود فایل',

                'modal' => [

                    'heading' => 'آپلود فایل',

                    'form' => [

                        'file' => [

                            'label' => [
                                'new' => 'فایل',
                                'existing' => 'جایگزینی فایل',
                            ],

                        ],

                        'alt' => [

                            'label' => [
                                'new' => 'متن جایگزین',
                                'existing' => 'تغییر متن جایگزین',
                            ],

                        ],

                    ],

                ],

            ],

            'custom_block' => [

                'modal' => [

                    'actions' => [

                        'insert' => [
                            'label' => 'درج',
                        ],

                        'save' => [
                            'label' => 'ذخیره',
                        ],

                    ],

                ],

            ],

            'grid' => [

                'label' => 'شبکه',

                'modal' => [

                    'heading' => 'شبکه',

                    'form' => [

                        'preset' => [

                            'label' => 'پیش‌تنظیم',

                            'placeholder' => 'هیچ‌کدام',

                            'options' => [
                                'two' => 'دو',
                                'three' => 'سه',
                                'four' => 'چهار',
                                'five' => 'پنج',
                                'two_start_third' => 'دو (شروع سوم)',
                                'two_end_third' => 'دو (پایان سوم)',
                                'two_start_fourth' => 'دو (شروع چهارم)',
                                'two_end_fourth' => 'دو (پایان چهارم)',
                            ],
                        ],

                        'columns' => [
                            'label' => 'ستون‌ها',
                        ],

                        'from_breakpoint' => [

                            'label' => 'از نقطه شکست',

                            'options' => [
                                'default' => 'همه',
                                'sm' => 'کوچک',
                                'md' => 'متوسط',
                                'lg' => 'بزرگ',
                                'xl' => 'خیلی بزرگ',
                                '2xl' => 'دو برابر خیلی بزرگ',
                            ],

                        ],

                        'is_asymmetric' => [
                            'label' => 'دو ستون نامتقارن',
                        ],

                        'start_span' => [
                            'label' => 'طول شروع',
                        ],

                        'end_span' => [
                            'label' => 'طول پایان',
                        ],

                    ],

                ],

            ],

            'link' => [

                'label' => 'پیوند',

                'modal' => [

                    'heading' => 'پیوند',

                    'form' => [

                        'url' => [
                            'label' => 'آدرس اینترنتی',
                        ],

                        'should_open_in_new_tab' => [
                            'label' => 'باز شدن در تب جدید',
                        ],

                    ],

                ],

            ],

            'text_color' => [

                'label' => 'رنگ متن',

                'modal' => [

                    'heading' => 'رنگ متن',

                    'form' => [

                        'color' => [
                            'label' => 'رنگ',
                        ],

                        'custom_color' => [
                            'label' => 'رنگ سفارشی',
                        ],

                    ],

                ],

            ],

        ],

        'file_attachments_accepted_file_types_message' => 'فایل‌های آپلود شده باید از نوع زیر باشند: :values.',

        'file_attachments_max_size_message' => 'حجم فایل‌های آپلود شده نباید بیشتر از :max کیلوبایت باشد.',

        'no_merge_tag_search_results_message' => 'نتیجه‌ای برای برچسب ادغام یافت نشد.',

        'tools' => [
            'align_center' => 'تراز وسط',
            'align_end' => 'تراز پایان',
            'align_justify' => 'تراز کامل',
            'align_start' => 'تراز شروع',
            'attach_files' => 'پیوست فایل',
            'blockquote' => 'نقل‌قول',
            'bold' => 'ضخیم',
            'bullet_list' => 'لیست نامرتب',
            'clear_formatting' => 'پاک‌کردن قالب‌بندی',
            'code' => 'کد',
            'code_block' => 'بلوک کد',
            'custom_blocks' => 'بلوک‌ها',
            'details' => 'جزئیات',
            'h1' => 'عنوان',
            'h2' => 'سرفصل',
            'h3' => 'زیرعنوان',
            'grid' => 'شبکه',
            'grid_delete' => 'حذف شبکه',
            'highlight' => 'برجسته‌سازی',
            'horizontal_rule' => 'خط افقی',
            'italic' => 'مورب',
            'lead' => 'متن راهنما',
            'link' => 'پیوند',
            'merge_tags' => 'برچسب‌های ادغام',
            'ordered_list' => 'لیست شماره‌دار',
            'redo' => 'انجام مجدد',
            'small' => 'متن کوچک',
            'strike' => 'خط‌خورده',
            'subscript' => 'زیرنویس',
            'superscript' => 'بالانویس',
            'table' => 'جدول',
            'table_delete' => 'حذف جدول',
            'table_add_column_before' => 'افزودن ستون قبل',
            'table_add_column_after' => 'افزودن ستون بعد',
            'table_delete_column' => 'حذف ستون',
            'table_add_row_before' => 'افزودن ردیف بالا',
            'table_add_row_after' => 'افزودن ردیف پایین',
            'table_delete_row' => 'حذف ردیف',
            'table_merge_cells' => 'ادغام سلول‌ها',
            'table_split_cell' => 'تقسیم سلول',
            'table_toggle_header_row' => 'تغییر وضعیت سرستون',
            'text_color' => 'رنگ متن',
            'underline' => 'زیرخط',
            'undo' => 'واگرد',
        ],

        'uploading_file_message' => 'در حال آپلود فایل...',

    ],

    'select' => [

        'actions' => [

            'create_option' => [

                'label' => 'ایجاد',

                'modal' => [

                    'heading' => 'ایجاد',

                    'actions' => [

                        'create' => [
                            'label' => 'ایجاد',
                        ],

                        'create_another' => [
                            'label' => 'ایجاد و ایجاد مورد دیگر',
                        ],

                    ],

                ],

            ],

            'edit_option' => [

                'label' => 'ویرایش',

                'modal' => [

                    'heading' => 'ویرایش',

                    'actions' => [

                        'save' => [
                            'label' => 'ذخیره',
                        ],

                    ],

                ],

            ],

        ],

        'boolean' => [
            'true' => 'بله',
            'false' => 'خیر',
        ],

        'loading_message' => 'در حال بارگذاری...',

        'max_items_message' => 'فقط :count مورد قابل انتخاب است.',

        'no_search_results_message' => 'هیچ گزینه‌ای با جستجوی شما مطابقت ندارد.',

        'placeholder' => 'یک گزینه را انتخاب کنید',

        'searching_message' => 'در حال جستجو...',

        'search_prompt' => 'برای جستجو تایپ کنید...',

    ],

    'tags_input' => [
        'placeholder' => 'برچسب جدید',
    ],

    'text_input' => [

        'actions' => [

            'copy' => [
                'label' => 'کپی',
                'message' => 'کپی شد',
            ],

            'hide_password' => [
                'label' => 'مخفی کردن رمز عبور',
            ],

            'show_password' => [
                'label' => 'نمایش رمز عبور',
            ],

        ],

    ],

    'toggle_buttons' => [

        'boolean' => [
            'true' => 'بله',
            'false' => 'خیر',
        ],

    ],

];
