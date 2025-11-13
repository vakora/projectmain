<div class="media-picker-modal-wrapper"
     x-data="{
        modalElement: null,
        init() {
            this.modalElement = this.$el.closest('[role=dialog]');
        }
     }"
     @close-modal-js.window="
        if (modalElement) {
            const closeBtn = modalElement.querySelector('[x-on\\\\:click*=close]') ||
                           modalElement.querySelector('button[type=button][x-on\\\\:click]');
            if (closeBtn) closeBtn.click();
        }
     ">
    <style>
        svg{
            max-width: 40px;
        }
        .media-picker-modal-wrapper {
            display: flex;
            flex-direction: column;
            height: 80vh;
            background: white;
            border-radius: 0.5rem;
        }

        .dark .media-picker-modal-wrapper {
            background: rgb(31 41 55);
        }

        .media-picker-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgb(229 231 235);
        }

        .dark .media-picker-header {
            border-color: rgb(55 65 81);
        }

        .search-filters-row {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .search-input-wrapper {
            flex: 1;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem;
            padding-right: 2.5rem;
            border: 1px solid rgb(229 231 235);
            border-radius: 0.5rem;
            font-size: 0.9375rem;
        }

        .dark .search-input {
            background: rgb(55 65 81);
            border-color: rgb(75 85 99);
            color: white;
        }

        .search-icon {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgb(156 163 175);
        }

        .filter-toggle-btn {
            flex-shrink: 0;
        }

        .advanced-filters {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgb(229 231 235);
        }

        .dark .advanced-filters {
            border-color: rgb(55 65 81);
        }

        .media-picker-body {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .media-grid-container {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }

        .media-grid-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 0.5rem;
            overflow: hidden;
            cursor: pointer;
            background: rgb(243 244 246);
            border: 3px solid transparent;
            transition: all 0.2s;
        }

        .media-grid-item:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        }

        .media-grid-item.selected {
            border-color: rgb(59 130 246);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        .dark .media-grid-item {
            background: rgb(55 65 81);
        }

        .media-grid-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-selection-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: rgb(59 130 246);
            color: white;
            width: 1.75rem;
            height: 1.75rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .media-info-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgb(0 0 0 / 0.8), transparent);
            color: white;
            padding: 0.75rem 0.5rem 0.5rem;
            font-size: 0.75rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .detail-sidebar {
            width: 350px;
            border-left: 1px solid rgb(229 231 235);
            overflow-y: auto;
            padding: 1.5rem;
            background: rgb(249 250 251);
        }

        .dark .detail-sidebar {
            border-color: rgb(55 65 81);
            background: rgb(17 24 39);
        }

        .detail-preview {
            width: 100%;
            aspect-ratio: 1;
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .dark .detail-preview {
            background: rgb(31 41 55);
        }

        .detail-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .detail-info {
            background: white;
            border-radius: 0.5rem;
            padding: 1rem;
        }

        .dark .detail-info {
            background: rgb(31 41 55);
        }

        .detail-row {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgb(229 231 235);
        }

        .dark .detail-row {
            border-color: rgb(55 65 81);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 0.75rem;
            color: rgb(107 114 128);
            margin-bottom: 0.25rem;
        }

        .dark .detail-label {
            color: rgb(156 163 175);
        }

        .detail-value {
            font-size: 0.875rem;
            color: rgb(17 24 39);
            font-weight: 500;
        }

        .dark .detail-value {
            color: white;
        }

        .media-picker-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgb(229 231 235);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dark .media-picker-footer {
            border-color: rgb(55 65 81);
        }

        .upload-zone {
            border: 2px dashed rgb(209 213 219);
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            margin-bottom: 1rem;
        }

        .dark .upload-zone {
            border-color: rgb(75 85 99);
        }

        .upload-zone.dragover {
            border-color: rgb(59 130 246);
            background: rgb(239 246 255);
        }

        .dark .upload-zone.dragover {
            background: rgb(30 58 138);
        }

        .upload-progress {
            margin-top: 1rem;
            background: rgb(243 244 246);
            border-radius: 0.375rem;
            padding: 1rem;
        }

        .dark .upload-progress {
            background: rgb(55 65 81);
        }

        .progress-bar {
            height: 0.5rem;
            background: rgb(229 231 235);
            border-radius: 9999px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: rgb(59 130 246);
            transition: width 0.3s;
        }

        .selected-count {
            font-size: 0.875rem;
            color: rgb(107 114 128);
        }

        .dark .selected-count {
            color: rgb(156 163 175);
        }

        .btn-primary {
            background: rgb(59 130 246);
            color: white;
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            font-size: 0.9375rem;
        }

        .btn-primary:hover:not(:disabled) {
            background: rgb(37 99 235);
        }

        .btn-primary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-secondary {
            background: rgb(243 244 246);
            color: rgb(55 65 81);
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            border: none;
            font-size: 0.9375rem;
        }

        .dark .btn-secondary {
            background: rgb(55 65 81);
            color: rgb(229 231 235);
        }

        .btn-secondary:hover {
            background: rgb(229 231 235);
        }

        .dark .btn-secondary:hover {
            background: rgb(75 85 99);
        }

        .media-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            color: rgb(156 163 175);
        }

        .media-empty-icon {
            width: 4rem;
            height: 4rem;
            margin-bottom: 1rem;
        }
    </style>

    <div class="media-picker-header">
        <div class="search-filters-row">
            <div class="search-input-wrapper">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="جستجو در رسانه‌ها..."
                    class="search-input"
                />
                <svg class="search-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <button
                type="button"
                wire:click="toggleFilters"
                class="btn-secondary filter-toggle-btn"
            >
                <svg class="w-5 h-5 inline-block ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                فیلترها
            </button>

            @if($canUpload)
                <button
                    type="button"
                    wire:click="toggleUploadForm"
                    class="btn-primary"
                >
                    <svg class="w-5 h-5 inline-block ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    آپلود
                </button>
            @endif
        </div>

        @if($showFilters)
            <div class="advanced-filters" x-show="true" x-collapse>
                <select wire:model.live="selectedCollection" class="px-3 py-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    @foreach($collections as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>

                <select wire:model.live="selectedMimeType" class="px-3 py-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="all">همه انواع</option>
                    <option value="image">تصاویر</option>
                    <option value="video">ویدیوها</option>
                    <option value="audio">صوت</option>
                    <option value="document">اسناد</option>
                </select>

                <select wire:model.live="sortBy" class="px-3 py-2 border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="latest">جدیدترین</option>
                    <option value="oldest">قدیمی‌ترین</option>
                </select>
            </div>
        @endif

        @if($showUploadForm && $canUpload)
            <div class="mt-4 upload-zone"
                x-data="{
                    dragover: false,
                    handleDrop(e) {
                        this.dragover = false;
                        @this.uploadFiles = Array.from(e.dataTransfer.files);
                    }
                }"
                x-on:dragover.prevent="dragover = true"
                x-on:dragleave.prevent="dragover = false"
                x-on:drop.prevent="handleDrop"
                :class="{ 'dragover': dragover }"
            >
                <input
                    type="file"
                    wire:model="uploadFiles"
                    multiple
                    accept="{{ implode(',', $acceptedFileTypes) }}"
                    class="hidden"
                    id="file-upload-{{ $pickerKey }}"
                />
                <label for="file-upload-{{ $pickerKey }}" class="cursor-pointer block">
                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    <p class="text-sm text-gray-600 dark:text-gray-300">برای آپلود کلیک کنید یا فایل را بکشید</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">حداکثر حجم: 100 مگابایت</p>
                </label>

                @if(count($uploadFiles) > 0)
                    <div class="upload-progress">
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ count($uploadFiles) }} فایل آماده آپلود
                        </p>
                        <button
                            type="button"
                            wire:click="uploadMedia"
                            class="btn-primary mt-2"
                            wire:loading.attr="disabled"
                            wire:target="uploadMedia"
                        >
                            <span wire:loading.remove wire:target="uploadMedia">آپلود</span>
                            <span wire:loading wire:target="uploadMedia">در حال آپلود...</span>
                        </button>

                        <div wire:loading wire:target="uploadMedia" class="progress-bar">
                            <div class="progress-fill" style="width: 100%; animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;"></div>
                        </div>
                    </div>
                @endif

                <div wire:loading wire:target="uploadFiles" class="mt-2">
                    <span class="text-sm text-gray-600 dark:text-gray-400">در حال پردازش فایل‌ها...</span>
                </div>
            </div>
        @endif
    </div>

    <div class="media-picker-body">
        <div class="media-grid-container">
            @if($mediaItems->count() > 0)
                <div class="media-grid">
                    @foreach($mediaItems as $media)
                        <div
                            class="media-grid-item {{ in_array($media->id, $selectedMedia) ? 'selected' : '' }}"
                            wire:click="toggleMediaSelection({{ $media->id }})"
                            wire:key="media-{{ $media->id }}"
                        >
                            @if(str_starts_with($media->mime_type, 'image/'))
                                <img src="{{ $media->getUrl() }}" alt="{{ $media->name }}" />
                            @else
                                <div class="flex items-center justify-center h-full">
                                    @if(str_starts_with($media->mime_type, 'video/'))
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                    @elseif(str_starts_with($media->mime_type, 'audio/'))
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                        </svg>
                                    @else
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    @endif
                                </div>
                            @endif

                            @if(in_array($media->id, $selectedMedia))
                                <div class="media-selection-badge">
                                    {{ array_search($media->id, $selectedMedia) + 1 }}
                                </div>
                            @endif

                            <div class="media-info-overlay">
                                {{ $media->name }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="media-empty-state">
                    <svg class="media-empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p>رسانه‌ای یافت نشد</p>
                    @if($canUpload)
                        <p class="text-sm mt-2">اولین فایل خود را آپلود کنید</p>
                    @endif
                </div>
            @endif
        </div>

        @if(!$isMultiple && $detailMedia)
            <div class="detail-sidebar">
                <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">جزئیات رسانه</h3>

                <div class="detail-preview">
                    @if(str_starts_with($detailMedia->mime_type, 'image/'))
                        <img src="{{ $detailMedia->getUrl() }}" alt="{{ $detailMedia->name }}" />
                    @else
                        <div class="flex items-center justify-center h-full">
                            <x-filament::icon icon="heroicon-o-document" class="w-24 h-24 text-gray-400" />
                        </div>
                    @endif
                </div>

                <div class="detail-info">
                    <div class="detail-row">
                        <div class="detail-label">نام فایل</div>
                        <div class="detail-value">{{ $detailMedia->name }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">نام اصلی</div>
                        <div class="detail-value">{{ $detailMedia->file_name }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">حجم</div>
                        <div class="detail-value">{{ $detailMedia->human_readable_size }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">نوع</div>
                        <div class="detail-value">{{ $detailMedia->mime_type }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">مجموعه</div>
                        <div class="detail-value">{{ $detailMedia->collection_name }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">تاریخ ایجاد</div>
                        <div class="detail-value">{{ \Verta::instance($detailMedia->created_at)->format('Y/m/d H:i') }}</div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="media-picker-footer">
        <div class="selected-count">
            {{ count($selectedMedia) }} مورد انتخاب شده
            @if($maxItems)
                (حداکثر {{ $maxItems }})
            @endif
        </div>

        <div class="flex gap-2">
            @if(count($selectedMedia) > 0)
                <button
                    type="button"
                    wire:click="clearSelection"
                    class="btn-secondary"
                >
                    پاک کردن انتخاب
                </button>
            @endif

            <button
                type="button"
                wire:click="selectMedia"
                class="btn-primary"
                @if(count($selectedMedia) === 0) disabled @endif
            >
                انتخاب {{ count($selectedMedia) }} مورد
            </button>
        </div>
    </div>

    <div wire:loading.flex wire:target="selectMedia,uploadMedia,deleteMedia" class="absolute inset-0 bg-black bg-opacity-50 items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-4">
            <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
    </div>
</div>
