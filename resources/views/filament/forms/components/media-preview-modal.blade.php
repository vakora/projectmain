@php
    $mediaId = $getState();
    $media = is_numeric($mediaId) ? \Spatie\MediaLibrary\MediaCollections\Models\Media::find($mediaId) : null;
@endphp

@if($media)
<div class="space-y-6">
    {{-- پیش‌نمایش رسانه --}}
    <div class="rounded-xl overflow-hidden bg-gray-50 dark:bg-gray-900">
        @if(str_starts_with($media->mime_type, 'image/'))
            <img
                src="{{ $media->getUrl() }}"
                alt="{{ $media->name }}"
                class="w-full h-auto max-h-[500px] object-contain mx-auto"
            />
        @elseif(str_starts_with($media->mime_type, 'video/'))
            <video
                controls
                class="w-full h-auto max-h-[500px] mx-auto"
                preload="metadata"
            >
                <source src="{{ $media->getUrl() }}" type="{{ $media->mime_type }}">
                مرورگر شما از ویدیو پشتیبانی نمی‌کند.
            </video>
        @elseif(str_starts_with($media->mime_type, 'audio/'))
            <div class="flex items-center justify-center p-12">
                <div class="text-center space-y-4">
                    <x-filament::icon
                        icon="heroicon-o-musical-note"
                        class="w-24 h-24 mx-auto text-gray-400"
                    />
                    <audio controls class="mx-auto">
                        <source src="{{ $media->getUrl() }}" type="{{ $media->mime_type }}">
                        مرورگر شما از صوت پشتیبانی نمی‌کند.
                    </audio>
                </div>
            </div>
        @elseif($media->mime_type === 'application/pdf')
            <div class="flex items-center justify-center p-12">
                <div class="text-center space-y-4">
                    <x-filament::icon
                        icon="heroicon-o-document-text"
                        class="w-24 h-24 mx-auto text-red-500"
                    />
                    <p class="text-sm text-gray-600 dark:text-gray-400">فایل PDF</p>
                    <a
                        href="{{ $media->getUrl() }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 text-primary-600 hover:text-primary-700"
                    >
                        <x-filament::icon icon="heroicon-m-arrow-top-right-on-square" class="w-5 h-5" />
                        مشاهده در تب جدید
                    </a>
                </div>
            </div>
        @else
            <div class="flex items-center justify-center p-12">
                <div class="text-center space-y-4">
                    <x-filament::icon
                        icon="heroicon-o-document"
                        class="w-24 h-24 mx-auto text-gray-400"
                    />
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $media->mime_type }}</p>
                </div>
            </div>
        @endif
    </div>

    {{-- اطلاعات رسانه --}}
    <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نام فایل</div>
            <div class="text-base font-semibold text-gray-900 dark:text-white">{{ $media->name }}</div>
        </div>

        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نام اصلی</div>
            <div class="text-sm text-gray-900 dark:text-white truncate" title="{{ $media->file_name }}">
                {{ $media->file_name }}
            </div>
        </div>

        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">حجم</div>
            <div class="text-sm text-gray-900 dark:text-white">{{ $media->human_readable_size }}</div>
        </div>

        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">نوع فایل</div>
            <div class="text-sm text-gray-900 dark:text-white">{{ $media->mime_type }}</div>
        </div>

        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">مجموعه</div>
            <x-filament::badge color="primary">
                {{ $media->collection_name }}
            </x-filament::badge>
        </div>

        <div class="col-span-2 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">تاریخ ایجاد</div>
            <div class="text-sm text-gray-900 dark:text-white">
                {{ Verta::instance($media->created_at)->format('Y/m/d H:i') }}
                ({{ Verta::instance($media->created_at)->formatDifference() }})
            </div>
        </div>

        @if($media->getCustomProperty('description'))
        <div class="col-span-2 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">توضیحات</div>
            <div class="text-sm text-gray-900 dark:text-white">
                {{ $media->getCustomProperty('description') }}
            </div>
        </div>
        @endif

        @if($media->getCustomProperty('alt_text'))
        <div class="col-span-2 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
            <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">متن جایگزین</div>
            <div class="text-sm text-gray-900 dark:text-white">
                {{ $media->getCustomProperty('alt_text') }}
            </div>
        </div>
        @endif
    </div>

    {{-- دکمه‌های عملیات --}}
    <div class="flex gap-2 justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
        <x-filament::button
            color="gray"
            href="{{ $media->getUrl() }}"
            target="_blank"
            icon="heroicon-m-arrow-top-right-on-square"
        >
            مشاهده در تب جدید
        </x-filament::button>

        <x-filament::button
            color="success"
            wire:click="downloadMedia({{ $media->id }})"
            icon="heroicon-m-arrow-down-tray"
        >
            دانلود
        </x-filament::button>
    </div>
</div>
@else
    <div class="text-center p-8 text-gray-500">
        رسانه یافت نشد
    </div>
@endif
