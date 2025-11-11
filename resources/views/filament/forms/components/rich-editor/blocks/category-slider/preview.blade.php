<!-- resources/views/filament/forms/components/rich-editor/blocks/category-slider/preview.blade.php -->
<div class="bg-gray-50 rounded-lg p-6">
    @if($title)
        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $title }}</h3>
    @endif
    @if($subtitle)
        <p class="text-gray-600 mb-6">{{ $subtitle }}</p>
    @endif
    <div class="grid gap-4" style="grid-template-columns: repeat({{ min($slidesPerView, $categories->count()) }}, 1fr);">
        @foreach($categories->take(5) as $category)
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <div class="w-20 h-20 mx-auto bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mb-3"></div>
                <h4 class="font-semibold text-sm">{{ $category->name }}</h4>
            </div>
        @endforeach
    </div>
    <p class="text-sm text-gray-500 mt-4">{{ $categories->count() }} دسته‌بندی انتخاب شده</p>
</div>
