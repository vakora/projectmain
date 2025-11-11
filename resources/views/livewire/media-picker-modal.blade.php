<div class="fi-media-picker-modal" x-data="{
    viewMode: $wire.entangle('viewMode')
}">
    <style>
        .fi-media-picker-modal {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-height: 80vh;
        }

        .fi-media-filters {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 1rem;
            background-color: rgb(249 250 251);
            border-radius: 0.5rem;
            border: 1px solid rgb(229 231 235);
        }

        .dark .fi-media-filters {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .fi-media-toolbar {
            display: flex;
            gap: 0.75rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .fi-media-toolbar-section {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            flex: 1;
            min-width: 200px;
        }

        .fi-media-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            overflow: hidden;
        }

        .fi-media-content.with-sidebar {
            grid-template-columns: 1fr 320px;
        }

        .fi-media-grid-wrapper {
            overflow-y: auto;
            max-height: 500px;
            padding: 0.5rem;
        }

        .fi-media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 1rem;
        }

        .fi-media-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .fi-media-card {
            position: relative;
            background: white;
            border-radius: 0.75rem;
            border: 2px solid rgb(229 231 235);
            overflow: hidden;
            transition: all 0.2s;
            cursor: pointer;
        }

        .fi-media-card:hover {
            border-color: rgb(59 130 246);
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        .fi-media-card.selected {
            border-color: rgb(59 130 246);
            box-shadow: 0 0 0 3px rgb(59 130 246 / 0.3);
        }

        .dark .fi-media-card {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .dark .fi-media-card:hover {
            border-color: rgb(96 165 250);
        }

        .dark .fi-media-card.selected {
            border-color: rgb(96 165 250);
            box-shadow: 0 0 0 3px rgb(96 165 250 / 0.3);
        }

        .fi-media-preview {
            aspect-ratio: 1;
            background-color: rgb(243 244 246);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .dark .fi-media-preview {
            background-color: rgb(17 24 39);
        }

        .fi-media-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .fi-media-info {
            padding: 0.75rem;
        }

        .fi-media-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: rgb(17 24 39);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            margin-bottom: 0.25rem;
        }

        .dark .fi-media-name {
            color: white;
        }

        .fi-media-meta {
            font-size: 0.75rem;
            color: rgb(107 114 128);
        }

        .dark .fi-media-meta {
            color: rgb(156 163 175);
        }

        .fi-media-check-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background-color: rgb(59 130 246);
            border-radius: 9999px;
            padding: 0.25rem;
            box-shadow: 0 2px 4px rgb(0 0 0 / 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .fi-media-info-icon {
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
            background-color: rgb(0 0 0 / 0.5);
            color: white;
            border-radius: 9999px;
            padding: 0.25rem;
            opacity: 0;
            transition: opacity 0.2s;
            z-index: 10;
        }

        .fi-media-card:hover .fi-media-info-icon {
            opacity: 1;
        }

        .fi-detail-sidebar {
            background-color: white;
            border-radius: 0.75rem;
            border: 1px solid rgb(229 231 235);
            padding: 1rem;
            overflow-y: auto;
            max-height: 500px;
        }

        .dark .fi-detail-sidebar {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .fi-upload-form {
            background-color: rgb(249 250 251);
            border-radius: 0.5rem;
            border: 1px dashed rgb(229 231 235);
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .dark .fi-upload-form {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .fi-selected-count {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            background-color: rgb(249 250 251);
            border-radius: 0.5rem;
            border-top: 1px solid rgb(229 231 235);
        }

        .dark .fi-selected-count {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }
    </style>

    {{-- Upload Form --}}
    @if($showUpload)
        <div class="fi-upload-form">
            <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Upload New Media</h4>
            {{ $this->uploadForm }}
        </div>
    @endif

    {{-- Filters & Toolbar --}}
    <div class="fi-media-filters">
        <div class="fi-media-toolbar">
            {{-- Search --}}
            <div class="fi-media-toolbar-section">
                <x-filament::input.wrapper class="flex-1">
                    <x-filament::input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search media..."
                    >
                        <x-slot name="prefix">
                            <x-filament::icon icon="heroicon-m-magnifying-glass" class="h-5 w-5 text-gray-400" />
                        </x-slot>
                    </x-filament::input>
                </x-filament::input.wrapper>
            </div>

            {{-- Filters --}}
            <div class="fi-media-toolbar-section">
                <x-filament::input.wrapper class="flex-1">
                    <x-filament::input.select wire:model.live="selectedCollection">
                        <option value="">All Collections</option>
                        @foreach($collections as $collection)
                            <option value="{{ $collection }}">{{ ucfirst($collection) }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>

                <x-filament::input.wrapper class="flex-1">
                    <x-filament::input.select wire:model.live="selectedMimeType">
                        <option value="">All Types</option>
                        <option value="image">Images</option>
                        <option value="video">Videos</option>
                        <option value="audio">Audio</option>
                        <option value="document">Documents</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>

            {{-- View Toggle --}}
            <div class="flex gap-1">
                <x-filament::icon-button
                    icon="heroicon-m-squares-2x2"
                    :color="$viewMode === 'grid' ? 'primary' : 'gray'"
                    wire:click="$set('viewMode', 'grid')"
                    label="Grid View"
                />
                <x-filament::icon-button
                    icon="heroicon-m-bars-3"
                    :color="$viewMode === 'list' ? 'primary' : 'gray'"
                    wire:click="$set('viewMode', 'list')"
                    label="List View"
                />
            </div>
        </div>
    </div>

    {{-- Content Area --}}
    <div class="fi-media-content {{ $showDetailSidebar ? 'with-sidebar' : '' }}">
        {{-- Media Grid/List --}}
        <div class="fi-media-grid-wrapper">
            @if(count($mediaItems) === 0)
                <div class="text-center py-12">
                    <x-filament::icon icon="heroicon-o-photo" class="mx-auto h-12 w-12 text-gray-400" />
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No media found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        @if($showUpload)
                            Upload some files to get started.
                        @else
                            Try adjusting your filters.
                        @endif
                    </p>
                </div>
            @else
                {{-- Grid View --}}
                <div class="fi-media-grid" x-show="viewMode === 'grid'">
                    @foreach($mediaItems as $media)
                        <div
                            wire:key="media-grid-{{ $media->id }}"
                            @click="$wire.{{ $isMultiple ? 'toggleMediaSelection' : 'selectSingleMedia' }}({{ $media->id }})"
                            class="fi-media-card {{ in_array($media->id, $selectedMedia) ? 'selected' : '' }}"
                        >
                            {{-- Selection Badge --}}
                            @if(in_array($media->id, $selectedMedia))
                                <div class="fi-media-check-badge">
                                    <x-filament::icon icon="heroicon-m-check" class="w-4 h-4 text-white" />
                                </div>
                            @endif

                            {{-- Info Icon --}}
                            <div class="fi-media-info-icon" @click.stop="$wire.showMediaDetail({{ $media->id }})">
                                <x-filament::icon icon="heroicon-m-information-circle" class="w-4 h-4" />
                            </div>

                            {{-- Preview --}}
                            <div class="fi-media-preview">
                                @if(str_starts_with($media->mime_type, 'image/'))
                                    <img src="{{ $media->getUrl() }}" alt="{{ $media->name }}" loading="lazy" />
                                @elseif(str_starts_with($media->mime_type, 'video/'))
                                    <x-filament::icon icon="heroicon-o-video-camera" class="w-12 h-12 text-gray-400" />
                                @elseif(str_starts_with($media->mime_type, 'audio/'))
                                    <x-filament::icon icon="heroicon-o-musical-note" class="w-12 h-12 text-gray-400" />
                                @elseif($media->mime_type === 'application/pdf')
                                    <x-filament::icon icon="heroicon-o-document-text" class="w-12 h-12 text-red-500" />
                                @else
                                    <x-filament::icon icon="heroicon-o-document" class="w-12 h-12 text-gray-400" />
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="fi-media-info">
                                <p class="fi-media-name" title="{{ $media->name }}">
                                    {{ $media->name }}
                                </p>
                                <p class="fi-media-meta">
                                    {{ $media->human_readable_size }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- List View --}}
                <div class="fi-media-list" x-show="viewMode === 'list'" x-cloak>
                    @foreach($mediaItems as $media)
                        <div
                            wire:key="media-list-{{ $media->id }}"
                            @click="$wire.{{ $isMultiple ? 'toggleMediaSelection' : 'selectSingleMedia' }}({{ $media->id }})"
                            class="flex items-center gap-4 p-3 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition {{ in_array($media->id, $selectedMedia) ? 'ring-2 ring-primary-500' : '' }}"
                        >
                            {{-- Preview --}}
                            <div class="w-16 h-16 flex-shrink-0 bg-gray-100 dark:bg-gray-900 rounded-lg overflow-hidden flex items-center justify-center">
                                @if(str_starts_with($media->mime_type, 'image/'))
                                    <img src="{{ $media->getUrl() }}" alt="{{ $media->name }}" class="w-full h-full object-cover" />
                                @else
                                    <x-filament::icon icon="heroicon-o-document" class="w-8 h-8 text-gray-400" />
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $media->name }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $media->human_readable_size }} • {{ $media->collection_name }} • {{ $media->created_at->diffForHumans() }}
                                </p>
                            </div>

                            {{-- Actions --}}
                            <div class="flex items-center gap-2">
                                <x-filament::icon-button
                                    icon="heroicon-m-information-circle"
                                    color="gray"
                                    @click.stop="$wire.showMediaDetail({{ $media->id }})"
                                    label="Details"
                                />
                                @if(in_array($media->id, $selectedMedia))
                                    <x-filament::icon icon="heroicon-m-check-circle" class="w-6 h-6 text-primary-500" />
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Detail Sidebar --}}
        @if($showDetailSidebar && $editingMedia)
            <div class="fi-detail-sidebar" wire:key="sidebar-{{ $editingMedia->id }}">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Media Details</h3>
                    <x-filament::icon-button
                        icon="heroicon-m-x-mark"
                        color="gray"
                        wire:click="closeDetailSidebar"
                        label="Close"
                    />
                </div>

                {{-- Preview --}}
                <div class="mb-4 bg-gray-100 dark:bg-gray-900 rounded-lg overflow-hidden aspect-square flex items-center justify-center">
                    @if(str_starts_with($editingMedia->mime_type, 'image/'))
                        <img src="{{ $editingMedia->getUrl() }}" alt="{{ $editingMedia->name }}" class="w-full h-full object-contain" />
                    @else
                        <x-filament::icon icon="heroicon-o-document" class="w-24 h-24 text-gray-400" />
                    @endif
                </div>

                {{-- Edit Form --}}
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block">
                            Name
                        </label>
                        <x-filament::input.wrapper>
                            <x-filament::input
                                type="text"
                                wire:model="editingMedia.name"
                            />
                        </x-filament::input.wrapper>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block">
                            Alt Text
                        </label>
                        <x-filament::input.wrapper>
                            <x-filament::input
                                type="text"
                                wire:model="editingMedia.custom_properties.alt"
                            />
                        </x-filament::input.wrapper>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 block">
                            Description
                        </label>
                        <x-filament::input.wrapper>
                            <textarea
                                wire:model="editingMedia.custom_properties.description"
                                rows="3"
                                class="w-full border-0 bg-transparent focus:ring-0 text-sm"
                            ></textarea>
                        </x-filament::input.wrapper>
                    </div>

                    {{-- Meta Info --}}
                    <div class="pt-4 border-t border-gray-200 dark:border-gray-700 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">File Name:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $editingMedia->file_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Size:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $editingMedia->human_readable_size }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Type:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $editingMedia->mime_type }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Collection:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $editingMedia->collection_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500 dark:text-gray-400">Uploaded:</span>
                            <span class="text-gray-900 dark:text-white font-medium">{{ $editingMedia->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2 pt-4">
                        <x-filament::button
                            wire:click="updateMediaDetails"
                            icon="heroicon-m-check"
                            color="primary"
                            size="sm"
                        >
                            Save Changes
                        </x-filament::button>
                        <x-filament::button
                            wire:click="closeDetailSidebar"
                            outlined
                            color="gray"
                            size="sm"
                        >
                            Cancel
                        </x-filament::button>
                    </div>

                    <div class="pt-4">
                        <x-filament::button
                            href="{{ $editingMedia->getUrl() }}"
                            target="_blank"
                            icon="heroicon-m-arrow-top-right-on-square"
                            outlined
                            color="gray"
                            size="sm"
                            class="w-full"
                        >
                            View Full Size
                        </x-filament::button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Footer Actions --}}
    @if($isMultiple && count($selectedMedia) > 0)
        <div class="fi-selected-count">
            <div>
                <p class="font-medium text-gray-900 dark:text-white">
                    {{ count($selectedMedia) }} item(s) selected
                </p>
                @if($maxItems)
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Maximum: {{ $maxItems }} items
                    </p>
                @endif
            </div>
            <div class="flex gap-2">
                <x-filament::button
                    wire:click="clearSelection"
                    outlined
                    color="danger"
                    size="sm"
                >
                    Clear All
                </x-filament::button>
                <x-filament::button
                    wire:click="selectMedia"
                    icon="heroicon-m-check"
                    color="primary"
                    size="sm"
                >
                    Select Media
                </x-filament::button>
            </div>
        </div>
    @endif
</div>
