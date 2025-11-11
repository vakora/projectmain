<!-- resources/views/filament/forms/components/rich-editor/blocks/product-slider/index.blade.php -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($title || $subtitle)
            <div class="text-center mb-12">
                @if($title)
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $title }}</h2>
                @endif
                @if($subtitle)
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">{{ $subtitle }}</p>
                @endif
            </div>
        @endif

        <div class="swiper product-slider-{{ uniqid() }}">
            <div class="swiper-wrapper">
                @foreach($products as $product)
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden group">
                            <div class="relative aspect-square overflow-hidden bg-gray-100">
                                @if($product->getFirstMediaUrl('gallery'))
                                    <img src="{{ $product->getFirstMediaUrl('gallery') }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif

                                @if($product->discount_percentage > 0)
                                    <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full font-bold text-sm">
                                        {{ $product->discount_percentage }}% تخفیف
                                    </div>
                                @endif
                            </div>

                            <div class="p-6">
                                @if($product->brand)
                                    <p class="text-sm text-gray-500 mb-2">{{ $product->brand->name }}</p>
                                @endif

                                <h3 class="font-bold text-lg text-gray-900 mb-3 line-clamp-2 min-h-[3.5rem]">
                                    {{ $product->name }}
                                </h3>

                                <div class="flex items-center justify-between">
                                    <div>
                                        @if($product->compare_price && $product->compare_price > $product->price)
                                            <p class="text-sm text-gray-400 line-through">{{ number_format($product->compare_price) }} تومان</p>
                                        @endif
                                        <p class="text-2xl font-bold text-green-600">{{ number_format($product->price) }} تومان</p>
                                    </div>

                                    <a href="{{ route('products.show', $product->slug) }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                                        مشاهده
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination mt-8"></div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.product-slider-{{ uniqid() }}', {
        slidesPerView: 1,
        spaceBetween: 20,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: { slidesPerView: 2 },
            768: { slidesPerView: 3 },
            1024: { slidesPerView: {{ $slidesPerView }} },
        },
    });
});
</script>
@endpush
