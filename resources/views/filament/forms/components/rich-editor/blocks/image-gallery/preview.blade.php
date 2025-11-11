<!-- resources/views/filament/forms/components/rich-editor/blocks/image-gallery/preview.blade.php -->
<div class="bg-gray-50 rounded-lg p-6">
    @if($title)
        <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $title }}</h3>
    @endif
    <div class="grid gap-{{ $gap }}" style="grid-template-columns: repeat({{ $columns }}, 1fr);">
        @forelse($images as $image)
            <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden">
                <img src="{{ asset('storage/' . $image) }}" alt="{{ $title }}" class="w-full h-full object-cover hover:scale-110 transition duration-300">
            </div>
        @empty
            <div class="col-span-full text-gray-500 text-center py-8">هیچ تصویری اضافه نشده</div>
        @endforelse
    </div>
</div>
