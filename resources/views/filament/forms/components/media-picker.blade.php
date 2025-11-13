<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <style>
        .media-picker-container {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .media-preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 0.75rem;
            padding: 0.75rem;
            background-color: rgb(249 250 251);
            border-radius: 0.5rem;
            border: 1px solid rgb(229 231 235);
        }

        .dark .media-preview-grid {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .media-preview-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 0.5rem;
            overflow: hidden;
            background-color: rgb(243 244 246);
            border: 2px solid transparent;
            transition: all 0.2s;
        }

        .media-preview-item:hover {
            border-color: rgb(59 130 246);
            transform: scale(1.05);
        }

        .dark .media-preview-item {
            background-color: rgb(17 24 39);
        }

        .media-preview-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .media-preview-icon-wrapper {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .media-preview-icon {
            width: 2.5rem;
            height: 2.5rem;
            color: rgb(156 163 175);
        }

        .media-remove-button {
            position: absolute;
            top: 0.25rem;
            right: 0.25rem;
            background-color: rgb(239 68 68);
            color: white;
            border-radius: 9999px;
            padding: 0.25rem;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.2s;
            z-index: 10;
            border: none;
        }

        .media-preview-item:hover .media-remove-button {
            opacity: 1;
        }

        .media-remove-button:hover {
            background-color: rgb(220 38 38);
        }

        .media-preview-name {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgb(0 0 0 / 0.7), transparent);
            color: white;
            font-size: 0.75rem;
            padding: 0.5rem 0.25rem 0.25rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .media-preview-item:hover .media-preview-name {
            opacity: 1;
        }

        .media-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 150px;
            padding: 2rem 1rem;
            background-color: rgb(249 250 251);
            border-radius: 0.5rem;
            border: 2px dashed rgb(229 231 235);
        }

        .dark .media-empty-state {
            background-color: rgb(31 41 55);
            border-color: rgb(55 65 81);
        }

        .media-empty-icon {
            width: 3rem;
            height: 3rem;
            color: rgb(156 163 175);
            margin-bottom: 0.75rem;
        }

        .media-empty-text {
            font-size: 0.875rem;
            color: rgb(107 114 128);
            text-align: center;
        }

        .dark .media-empty-text {
            color: rgb(156 163 175);
        }

        .media-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
    </style>

    <div
        x-data="{
            state: @js($getState()),
            isMultiple: @js($isMultiple()),

            init() {
                // Listen for media selection from modal
                window.addEventListener('media-selected-{{ $getId() }}', (event) => {
                    const mediaData = event.detail?.media || event.detail;

                    if (this.isMultiple) {
                        // For multiple selection, ensure it's an array
                        this.state = Array.isArray(mediaData) ? mediaData : [mediaData];
                    } else {
                        // For single selection, take first item or the value itself
                        this.state = Array.isArray(mediaData) ? mediaData[0] : mediaData;
                    }

                    // Update Livewire state
                    this.$wire.set('{{ $getStatePath() }}', this.state);
                });

                // Watch for state changes
                this.$watch('state', (value) => {
                    this.$wire.set('{{ $getStatePath() }}', value);
                });
            },

            removeMedia(mediaId) {
                if (Array.isArray(this.state)) {
                    this.state = this.state.filter(id => parseInt(id) !== parseInt(mediaId));
                    if (this.state.length === 0) {
                        this.state = this.isMultiple ? [] : null;
                    }
                } else {
                    this.state = null;
                }
            }
        }"
        class="media-picker-container"
    >
        {{-- Selected Media Preview --}}
        @if($getSelectedMedia()->count() > 0)
            <div class="media-preview-grid">
                @foreach($getSelectedMedia() as $media)
                    <div
                        class="media-preview-item"
                        wire:key="media-preview-{{ $media->id }}"
                        x-data="{ removing: false }"
                        x-show="!removing"
                        x-transition
                    >
                        @if(str_starts_with($media->mime_type, 'image/'))
                            <img
                                src="{{ $media->getUrl() }}"
                                alt="{{ $media->name }}"
                                class="media-preview-image"
                            />
                        @else
                            <div class="media-preview-icon-wrapper">
                                @if(str_starts_with($media->mime_type, 'video/'))
                                    <x-filament::icon icon="heroicon-o-video-camera" class="media-preview-icon" />
                                @elseif(str_starts_with($media->mime_type, 'audio/'))
                                    <x-filament::icon icon="heroicon-o-musical-note" class="media-preview-icon" />
                                @elseif($media->mime_type === 'application/pdf')
                                    <x-filament::icon icon="heroicon-o-document-text" class="media-preview-icon" style="color: rgb(239 68 68);" />
                                @else
                                    <x-filament::icon icon="heroicon-o-document" class="media-preview-icon" />
                                @endif
                            </div>
                        @endif

                        <button
                            type="button"
                            class="media-remove-button"
                            @click.prevent="
                                removing = true;
                                setTimeout(() => removeMedia({{ $media->id }}), 200);
                            "
                            title="حذف رسانه"
                        >
                            <x-filament::icon icon="heroicon-m-x-mark" class="w-4 h-4" />
                        </button>

                        <div class="media-preview-name">
                            {{ $media->name }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="media-empty-state">
                <x-filament::icon icon="heroicon-o-photo" class="media-empty-icon" />
                <p class="media-empty-text">
                    هیچ رسانه‌ای انتخاب نشده.<br>برای انتخاب فایل روی "مرور رسانه" کلیک کنید.
                </p>
            </div>
        @endif

        {{-- Actions --}}
        <div class="media-actions">
            {{ $getAction('browse') }}

            @if($getSelectedMedia()->count() > 0)
                {{ $getAction('remove') }}
            @endif
        </div>
    </div>
</x-dynamic-component>
