<!-- resources/views/filament/forms/components/rich-editor/blocks/category-slider/index.blade.php -->
<section class="py-16 bg-white">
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

        <div class="swiper category-slider-{{ uniqid() }}">
            <div class="swiper-wrapper">
                @foreach($categories as $category)
                    <div class="swiper-slide">
                        <a href="{{ route('categories.show', $category->slug) }}" class="block group">
                            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-8 hover:shadow-2xl transition duration-300 text-center">
                                <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center group-hover:scale-110 transition duration-300 shadow-lg">
                                    @if($category->getFirstMediaUrl('icon'))
                                        <img src="{{ $category->getFirstMediaUrl('icon') }}" alt="{{ $category->name }}" class="w-20 h-20 object-contain" loading="lazy">
                                    @else
                                        <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                        </svg>
                                    @endif
                                </div>

                                <h3 class="font-bold text-xl text-gray-900 mb-2">{{ $category->name }}</h3>

                                @if(isset($category->products_count))
                                    <p class="text-gray-600">{{ number_format($category->products_count) }} محصول</p>
                                @endif
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.category-slider-{{ uniqid() }}', {
        slidesPerView: 2,
        spaceBetween: 20,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        loop: true,
        breakpoints: {
            640: { slidesPerView: 3 },
            768: { slidesPerView: 4 },
            1024: { slidesPerView: {{ $slidesPerView }} },
        },
    });
});
</script>
@endpush
