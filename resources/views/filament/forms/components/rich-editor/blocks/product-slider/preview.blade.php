<!-- resources/views/filament/forms/components/rich-editor/blocks/product-slider/preview.blade.php -->
<div class="bg-gray-50 rounded-lg p-6">
    @if($title)
        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $title }}</h3>
    @endif
    @if($subtitle)
        <p class="text-gray-600 mb-6">{{ $subtitle }}</p>
    @endif
    <div class="grid gap-4" style="grid-template-columns: repeat({{ min($slidesPerView, $products->count()) }}, 1fr);">
        @foreach($products->take(4) as $product)
            <div class="bg-white rounded-lg shadow p-4">
                <div class="aspect-square bg-gray-200 rounded-lg mb-3"></div>
                <h4 class="font-semibold text-sm line-clamp-2">{{ $product->name }}</h4>
                <p class="text-green-600 font-bold mt-2">{{ number_format($product->price) }} تومان</p>
            </div>
        @endforeach
    </div>
    <p class="text-sm text-gray-500 mt-4">{{ $products->count() }} محصول انتخاب شده</p>
</div>
