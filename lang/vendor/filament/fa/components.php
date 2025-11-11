<?php

return [

    'builder' => [

        'actions' => [

            'clone' => [
                'label' => 'کپی',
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
                'label' => 'جابجایی',
            ],

            'move_down' => [
                'label' => 'جابجایی به پایین',
            ],

            'move_up' => [
                'label' => 'جابجایی به بالا',
            ],

            'collapse' => [
                'label' => 'جمع کردن',
            ],

            'expand' => [
                'label' => 'باز کردن',
            ],

            'collapse_all' => [
                'label' => 'جمع کردن همه',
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
                    'label' => 'حالت کشو "برش"',
                ],

                'drag_move' => [
                    'label' => 'حالت کشو "جابجایی"',
                ],

                'flip_horizontal' => [
                    'label' => 'وارizontal تصویر',
                ],

                'flip_vertical' => [
                    'label' => 'عمودی تصویر',
                ],

                'move_down' => [
                    'label' => 'جابجایی تصویر به پایین',
                ],

                'move_left' => [
                    'label' => 'جابجایی تصویر به چپ',
                ],

                'move_right' => [
                    'label' => 'جابجایی تصویر به راست',
                ],

                'move_up' => [
                    'label' => 'جابجایی تصویر به بالا',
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
                    'label' => 'تناسب ابعاد را به :ratio تنظیم کن',
                ],

                'save' => [
                    'label' => 'ذخیره',
                ],

                'zoom_100' => [
                    'label' => 'زوم تصویر به 100%',
                ],

                'zoom_in' => [
                    'label' => 'زوم کردن',
                ],

                'zoom_out' => [
                    'label' => 'کاهش زوم',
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

                'label' => 'تناسب ابعاد',

                'no_fixed' => [
                    'label' => 'رایگان',
                ],

            ],

            'svg' => [

                'messages' => [
                    'confirmation' => 'ویرایش فایل‌های SVG توصیه نمی‌شود زیرا می‌تواند منجر به کاهش کیفیت هنگام مقیاس‌بندی شود.\n آیا مطمئن هستید که می‌خواهید ادامه دهید؟',
                    'disabled' => 'ویرایش فایل‌های SVG غیرفعال شده زیرا می‌تواند منجر به کاهش کیفیت هنگام مقیاس‌بندی شود.',
                ],

            ],

        ],

    ],

    'key_value' => [

        'actions' => [

            'add' => [
                'label' => 'افزودن سطر',
            ],

            'delete' => [
                'label' => 'حذف سطر',
            ],

            'reorder' => [
                'label' => 'مرتب‌سازی مجدد سطر',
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

        'file_attachments_accepted_file_types_message' => 'فایل‌های آپلود شده باید از نوع باشند: :values.',

        'file_attachments_max_size_message' => 'فایل‌های آپلود شده نباید بیشتر از :max کیلوبایت باشند.',

        'tools' => [
            'attach_files' => 'پیوست کردن فایل',
            'blockquote' => 'نقل قول',
            'bold' => 'بولد',
            'bullet_list' => 'لیست گلوله‌ای',
            'code_block' => 'بلوک کد',
            'heading' => 'عنوان',
            'italic' => 'ایتالیک',
            'link' => 'لینک',
            'ordered_list' => 'لیست شماره‌دار',
            'redo' => 'بازگشت',
            'strike' => 'خط خورده',
            'table' => 'جدول',
            'undo' => 'بازگشت به عقب',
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
                'label' => 'کپی',
            ],

            'reorder' => [
                'label' => 'جابجایی',
            ],

            'move_down' => [
                'label' => 'جابجایی به پایین',
            ],

            'move_up' => [
                'label' => 'جابجایی به بالا',
            ],

            'collapse' => [
                'label' => 'جمع کردن',
            ],

            'expand' => [
                'label' => 'باز کردن',
            ],

            'collapse_all' => [
                'label' => 'جمع کردن همه',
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

                            'label' => 'از پیش تعیین شده',

                            'placeholder' => 'هیچکدام',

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
                                '2xl' => 'بسیار بزرگ',
                            ],

                        ],

                        'is_asymmetric' => [
                            'label' => 'دو ستون نامتقارن',
                        ],

                        'start_span' => [
                            'label' => 'شروع محدوده',
                        ],

                        'end_span' => [
                            'label' => 'پایان محدوده',
                        ],

                    ],

                ],

            ],

            'link' => [

                'label' => 'لینک',

                'modal' => [

                    'heading' => 'لینک',

                    'form' => [

                        'url' => [
                            'label' => 'URL',
                        ],

                        'should_open_in_new_tab' => [
                            'label' => 'باز کردن در تب جدید',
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

        'file_attachments_accepted_file_types_message' => 'فایل‌های آپلود شده باید از نوع باشند: :values.',

        'file_attachments_max_size_message' => 'فایل‌های آپلود شده نباید بیشتر از :max کیلوبایت باشند.',

        'no_merge_tag_search_results_message' => 'هیچ نتیجه برچسب ادغام یافته یافت نشد.',

        'tools' => [
            'align_center' => 'چینش مرکز',
            'align_end' => 'چینش انتهای',
            'align_justify' => 'چینش دو طرفه',
            'align_start' => 'چینش شروع',
            'attach_files' => 'پیوست کردن فایل',
            'blockquote' => 'نقل قول',
            'bold' => 'بولد',
            'bullet_list' => 'لیست گلوله‌ای',
            'clear_formatting' => 'پاک کردن فرمت',
            'code' => 'کد',
            'code_block' => 'بلوک کد',
            'custom_blocks' => 'بلوک‌ها',
            'details' => 'جزئیات',
            'h1' => 'عنوان',
            'h2' => 'سرتیتر',
            'h3' => 'زیرسرتیتر',
            'grid' => 'شبکه',
            'grid_delete' => 'حذف شبکه',
            'highlight' => 'برجسته‌سازی',
            'horizontal_rule' => 'خط افقی',
            'italic' => 'ایتالیک',
            'lead' => 'متن اصلی',
            'link' => 'لینک',
            'merge_tags' => 'برچسب‌های ادغام',
            'ordered_list' => 'لیست شماره‌دار',
            'redo' => 'بازگشت',
            'small' => 'متن کوچک',
            'strike' => 'خط خورده',
            'subscript' => 'زیرنویس',
            'superscript' => 'بالانویس',
            'table' => 'جدول',
            'table_delete' => 'حذف جدول',
            'table_add_column_before' => 'افزودن ستون قبل',
            'table_add_column_after' => 'افزودن ستون بعد',
            'table_delete_column' => 'حذف ستون',
            'table_add_row_before' => 'افزودن سطر قبل',
            'table_add_row_after' => 'افزودن سطر بعد',
            'table_delete_row' => 'حذف سطر',
            'table_merge_cells' => 'ادغام سلول‌ها',
            'table_split_cell' => 'تقسیم سلول',
            'table_toggle_header_row' => 'تغییر سطر سرآیند',
            'text_color' => 'رنگ متن',
            'underline' => 'زیرخط‌دار',
            'undo' => 'بازگشت به عقب',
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
                            'label' => 'ایجاد و ایجاد دیگری',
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

        'max_items_message' => 'فقط :count مورد را می‌توان انتخاب کرد.',

        'no_search_results_message' => 'هیچ گزینه‌ای با جستجوی شما مطابقت ندارد.',

        'placeholder' => 'یک گزینه را انتخاب کنید',

        'searching_message' => 'در حال جستجو...',

        'search_prompt' => 'شروع به تایپ برای جستجو...',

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
                'label' => 'پنهان کردن رمز عبور',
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
