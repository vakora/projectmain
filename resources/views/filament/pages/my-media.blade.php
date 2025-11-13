<x-filament-panels::page>
    <style>
        .media-gallery-filters {
            background: white;
            border-radius: 0.75rem;
            border: 1px solid rgb(229 231 235);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .dark .media-gallery-filters {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .filter-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: rgb(55 65 81);
            margin-bottom: 0.5rem;
        }

        .dark .filter-label {
            color: rgb(209 213 219);
        }

        .filter-row {
            display: flex;
            gap: 0.75rem;
            align-items: end;
        }

        .filter-row > div:first-child {
            flex: 1;
        }

        .filter-toggle-btn {
            flex-shrink: 0;
        }

        .advanced-filters {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgb(229 231 235);
        }

        .dark .advanced-filters {
            border-color: rgb(55 65 81);
        }

        .media-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .media-stat-card {
            background: white;
            border-radius: 0.75rem;
            border: 1px solid rgb(229 231 235);
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .dark .media-stat-card {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .media-stat-icon {
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .media-stat-content h3 {
            font-size: 1.875rem;
            font-weight: 700;
            color: rgb(17 24 39);
            margin: 0;
        }

        .dark .media-stat-content h3 {
            color: white;
        }

        .media-stat-content p {
            font-size: 0.875rem;
            color: rgb(107 114 128);
            margin: 0.25rem 0 0 0;
        }

        .dark .media-stat-content p {
            color: rgb(156 163 175);
        }

        .media-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.25rem;
        }

        @media (min-width: 640px) {
            .media-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 768px) {
            .media-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .media-grid {
                grid-template-columns: repeat(6, minmax(0, 1fr));
            }
        }

        @media (min-width: 1280px) {
            .media-grid {
                grid-template-columns: repeat(8, minmax(0, 1fr));
            }
        }

        .media-card {
            position: relative;
            background: white;
            border-radius: 0.75rem;
            border: 1px solid rgb(229 231 235);
            overflow: hidden;
            transition: all 0.2s;
            cursor: pointer;
        }

        .media-card:hover {
            box-shadow: 0 10px 25px -5px rgb(0 0 0 / 0.15), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            transform: translateY(-3px);
            border-color: rgb(59 130 246);
        }

        .dark .media-card {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .media-preview {
            aspect-ratio: 1;
            background: rgb(249 250 251);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .dark .media-preview {
            background: rgb(17 24 39);
        }

        .media-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-preview-icon {
            width: 3rem;
            height: 3rem;
            color: rgb(156 163 175);
        }

        .media-info {
            padding: 0.875rem;
        }

        .media-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: rgb(17 24 39);
            margin: 0 0 0.375rem 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dark .media-name {
            color: white;
        }

        .media-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
            color: rgb(107 114 128);
        }

        .dark .media-meta {
            color: rgb(156 163 175);
        }

        .media-actions {
            position: absolute;
            inset: 0;
            background: rgb(0 0 0 / 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            opacity: 0;
            transition: opacity 0.2s;
            z-index: 10;
        }

        .media-card:hover .media-actions {
            opacity: 1;
        }

        .media-badge {
            position: absolute;
            top: 0.625rem;
            right: 0.625rem;
            z-index: 10;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 0.75rem;
            border: 2px dashed rgb(229 231 235);
        }

        .dark .empty-state {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .empty-state-icon {
            width: 5rem;
            height: 5rem;
            margin: 0 auto 1.5rem;
            color: rgb(156 163 175);
        }

        .empty-state h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: rgb(17 24 39);
            margin: 0 0 0.75rem 0;
        }

        .dark .empty-state h3 {
            color: white;
        }

        .empty-state p {
            color: rgb(107 114 128);
            margin: 0;
            font-size: 0.9375rem;
        }

        .dark .empty-state p {
            color: rgb(156 163 175);
        }
    </style>

    <div
        x-data="{
            refreshing: false,
            showAdvancedFilters: false
        }"
        @refresh-gallery.window="
            refreshing = true;
            setTimeout(() => refreshing = false, 500);
            $wire.$refresh();
        "
    >
        {{-- آمار --}}
        <div class="media-stats">
            <div class="media-stat-card">
                <div class="media-stat-icon" style="background-color: rgb(219 234 254);">
                    <x-filament::icon
                        icon="heroicon-o-photo"
                        class="w-7 h-7"
                        style="color: rgb(59 130 246);"
                    />
                </div>
                <div class="media-stat-content">
                    <h3>{{ number_format($this->getMediaItems()->count()) }}</h3>
                    <p>کل رسانه‌ها</p>
                </div>
            </div>

            <div class="media-stat-card">
                <div class="media-stat-icon" style="background-color: rgb(220 252 231);">
                    <x-filament::icon
                        icon="heroicon-o-folder"
                        class="w-7 h-7"
                        style="color: rgb(34 197 94);"
                    />
                </div>
                <div class="media-stat-content">
                    <h3>{{ number_format($this->getCollections()->count() - 1) }}</h3>
                    <p>مجموعه‌ها</p>
                </div>
            </div>

            <div class="media-stat-card">
                <div class="media-stat-icon" style="background-color: rgb(254 243 199);">
                    <x-filament::icon
                        icon="heroicon-o-cloud-arrow-up"
                        class="w-7 h-7"
                        style="color: rgb(245 158 11);"
                    />
                </div>
                <div class="media-stat-content">
                    <h3>{{ \Spatie\MediaLibrary\Support\File::getHumanReadableSize($this->getMediaItems()->sum('size')) }}</h3>
                    <p>حجم کل</p>
                </div>
            </div>
        </div>

        {{-- فیلترها --}}
        <div class="media-gallery-filters">
            <div class="filter-row">
                <div>
                    <label class="filter-label">
                        <x-filament::icon icon="heroicon-m-magnifying-glass" class="w-4 h-4 inline" />
                        جستجو
                    </label>
                    <x-filament::input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="جستجو بر اساس نام فایل..."
                    />
                </div>

                <div class="filter-toggle-btn">
                    <x-filament::button
                        color="gray"
                        size="md"
                        @click="showAdvancedFilters = !showAdvancedFilters"
                        icon="heroicon-m-adjustments-horizontal"
                    >
                        <span x-show="!showAdvancedFilters">فیلترهای پیشرفته</span>
                        <span x-show="showAdvancedFilters">بستن فیلترها</span>
                    </x-filament::button>
                </div>
            </div>

            <div x-show="showAdvancedFilters"
                 x-collapse
                 class="advanced-filters">
                <div>
                    <label class="filter-label">
                        <x-filament::icon icon="heroicon-m-folder" class="w-4 h-4 inline" />
                        مجموعه
                    </label>
                    <x-filament::input.select wire:model.live="selectedCollection">
                        @foreach($this->getCollections() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-filament::input.select>
                </div>

                <div>
                    <label class="filter-label">
                        <x-filament::icon icon="heroicon-m-document" class="w-4 h-4 inline" />
                        نوع فایل
                    </label>
                    <x-filament::input.select wire:model.live="selectedMimeType">
                        @foreach($this->getMimeTypes() as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-filament::input.select>
                </div>
            </div>
        </div>

        {{-- شبکه رسانه --}}
        <div class="media-grid" wire:loading.class="opacity-50">
            @forelse($this->getMediaItems() as $media)
                <div
                    class="media-card"
                    wire:key="media-{{ $media->id }}"
                    @click="$wire.viewMedia({{ $media->id }})"
                >
                    <div class="media-badge">
                        <x-filament::badge size="xs" color="primary">
                            {{ $media->collection_name }}
                        </x-filament::badge>
                    </div>

                    <div class="media-preview">
                        @if(str_starts_with($media->mime_type, 'image/'))
                            <img
                                src="{{ $media->getUrl() }}"
                                alt="{{ $media->name }}"
                                loading="lazy"
                            />
                        @elseif(str_starts_with($media->mime_type, 'video/'))
                            <x-filament::icon
                                icon="heroicon-o-video-camera"
                                class="media-preview-icon"
                            />
                        @elseif(str_starts_with($media->mime_type, 'audio/'))
                            <x-filament::icon
                                icon="heroicon-o-musical-note"
                                class="media-preview-icon"
                            />
                        @elseif($media->mime_type === 'application/pdf')
                            <x-filament::icon
                                icon="heroicon-o-document-text"
                                class="media-preview-icon"
                                style="color: rgb(239 68 68);"
                            />
                        @else
                            <x-filament::icon
                                icon="heroicon-o-document"
                                class="media-preview-icon"
                            />
                        @endif

                        <div class="media-actions" @click.stop>
                            <x-filament::icon-button
                                icon="heroicon-m-pencil"
                                color="warning"
                                size="md"
                                wire:click="editMedia({{ $media->id }})"
                                tooltip="ویرایش"
                            />
                            <x-filament::icon-button
                                icon="heroicon-m-arrow-down-tray"
                                color="success"
                                size="md"
                                wire:click="downloadMedia({{ $media->id }})"
                                tooltip="دانلود"
                            />
                            <x-filament::icon-button
                                icon="heroicon-m-trash"
                                color="danger"
                                size="md"
                                wire:click="deleteMedia({{ $media->id }})"
                                wire:confirm="آیا مطمئن هستید که می‌خواهید این رسانه را حذف کنید؟"
                                tooltip="حذف"
                            />
                        </div>
                    </div>

                    <div class="media-info">
                        <p class="media-name" title="{{ $media->name }}">
                            {{ $media->name }}
                        </p>
                        <div class="media-meta">
                            <span>{{ $media->human_readable_size }}</span>
                            <span>{{ Verta::instance($media->created_at)->formatDifference() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <x-filament::icon
                        icon="heroicon-o-photo"
                        class="empty-state-icon"
                    />
                    <h3>رسانه‌ای یافت نشد</h3>
                    <p>برای شروع، چند فایل آپلود کنید</p>
                </div>
            @endforelse
        </div>

        <div wire:loading class="fixed inset-0 bg-black/20 dark:bg-white/10 flex items-center justify-center z-50">
            <x-filament::loading-indicator class="h-10 w-10" />
        </div>
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
