<div>
    <x-filament::modal
        id="rich-editor-media-modal-{{ $editorId }}"
        width="7xl"
        :close-button="true"
    >
        <x-slot name="heading">
            انتخاب تصویر
        </x-slot>

        <div class="space-y-4">
            {{-- Search and Filters --}}
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <x-filament::input.wrapper>
                        <x-filament::input
                            type="search"
                            wire:model.live.debounce.300ms="search"
                            placeholder="جستجو..."
                        />
                    </x-filament::input.wrapper>
                </div>

                <div class="flex gap-2">
                    <x-filament::button
                        color="gray"
                        wire:click="toggleFilters"
                        icon="heroicon-o-funnel"
                    >
                        فیلترها
                    </x-filament::button>

                    @if ($showUploadForm)
                        <x-filament::button
                            color="gray"
                            wire:click="toggleUploadForm"
                            icon="heroicon-o-x-mark"
                        >
                            بستن آپلود
                        </x-filament::button>
                    @else
                        <x-filament::button
                            color="primary"
                            wire:click="toggleUploadForm"
                            icon="heroicon-o-arrow-up-tray"
                        >
                            آپلود جدید
                        </x-filament::button>
                    @endif
                </div>
            </div>

            {{-- Filters Panel --}}
            @if ($showFilters)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div>
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="selectedCollection">
                                @foreach($collections as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>

                    <div>
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="sortBy">
                                <option value="latest">جدیدترین</option>
                                <option value="oldest">قدیمی‌ترین</option>
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </div>
                </div>
            @endif

            {{-- Upload Form --}}
            @if ($showUploadForm)
                <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg space-y-3">
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            آپلود تصاویر
                        </label>
                        <input
                            type="file"
                            wire:model="uploadFiles"
                            multiple
                            accept="image/*"
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                        >
                        @error('uploadFiles.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($uploadFiles)
                        <div class="flex gap-2">
                            <x-filament::button
                                wire:click="uploadMedia"
                                color="primary"
                                :disabled="empty($uploadFiles)"
                            >
                                آپلود {{ count($uploadFiles) }} فایل
                            </x-filament::button>

                            <x-filament::button
                                wire:click="$set('uploadFiles', [])"
                                color="gray"
                            >
                                پاک کردن
                            </x-filament::button>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Media Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 max-h-[500px] overflow-y-auto p-2">
                @forelse($mediaItems as $media)
                    <div
                        wire:key="media-{{ $media->id }}"
                        class="relative group cursor-pointer"
                        wire:click="toggleMediaSelection({{ $media->id }})"
                    >
                        <div class="aspect-square rounded-lg overflow-hidden border-2 transition-all {{ in_array($media->id, $selectedMedia) ? 'border-primary-500 ring-2 ring-primary-500' : 'border-gray-200 dark:border-gray-700 hover:border-primary-300' }}">
                            <img
                                src="{{ $media->getUrl('thumb') ?? $media->getUrl() }}"
                                alt="{{ $media->name }}"
                                class="w-full h-full object-cover"
                            >
                        </div>

                        {{-- Selection Indicator --}}
                        @if (in_array($media->id, $selectedMedia))
                            <div class="absolute top-2 right-2 bg-primary-500 text-white rounded-full p-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Delete Button --}}
                        <button
                            type="button"
                            wire:click.stop="deleteMedia({{ $media->id }})"
                            class="absolute top-2 left-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                            title="حذف"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>

                        {{-- Name --}}
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <p class="text-xs text-white truncate">{{ $media->name }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-500">
                        <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm">هیچ تصویری یافت نشد</p>
                    </div>
                @endforelse
            </div>

            {{-- Selection Counter --}}
            @if (count($selectedMedia) > 0)
                <div class="flex items-center justify-between p-3 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                    <span class="text-sm font-medium">
                        {{ count($selectedMedia) }} مورد انتخاب شده
                    </span>
                    <x-filament::button
                        wire:click="clearSelection"
                        color="gray"
                        size="sm"
                    >
                        پاک کردن انتخاب
                    </x-filament::button>
                </div>
            @endif
        </div>

        <x-slot name="footer">
            <div class="flex justify-end gap-3">
                <x-filament::button
                    wire:click="closeModal"
                    color="gray"
                >
                    بستن
                </x-filament::button>

                <x-filament::button
                    wire:click="insertMedia"
                    color="primary"
                    :disabled="empty($selectedMedia)"
                >
                    افزودن {{ count($selectedMedia) > 0 ? count($selectedMedia) : '' }} تصویر
                </x-filament::button>
            </div>
        </x-slot>
    </x-filament::modal>
</div>

@script
<script>
    // Listen for modal open event
    window.addEventListener('open-rich-editor-media-modal', (event) => {
        $wire.openModal(event.detail);
    });
</script>
@endscript
