<!-- resources/views/filament/forms/components/rich-editor/blocks/image-gallery/index.blade.php -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($title)
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">{{ $title }}</h2>
        @endif

        @if($layout === 'grid')
            <div class="grid gap-{{ $gap }}" style="grid-template-columns: repeat({{ $columns }}, 1fr);">
                @foreach($images as $image)
                    <div class="group cursor-pointer overflow-hidden rounded-xl shadow-md hover:shadow-2xl transition">
                        <img src="{{ asset('storage/' . $image) }}" alt="{{ $title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500" loading="lazy">
                    </div>
                @endforeach
            </div>

        @elseif($layout === 'carousel')
            <div class="swiper image-gallery-carousel-{{ uniqid() }}">
                <div class="swiper-wrapper">
                    @foreach($images as $image)
                        <div class="swiper-slide">
                            <div class="rounded-xl overflow-hidden shadow-lg">
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $title }}" class="w-full h-96 object-cover" loading="lazy">
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>

            @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    new Swiper('.image-gallery-carousel-{{ uniqid() }}', {
                        slidesPerView: 1,
                        spaceBetween: 30,
                        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
                        pagination: { el: '.swiper-pagination', clickable: true },
                        autoplay: { delay: 5000 },
                        loop: true
                    });
                });
            </script>
            @endpush

        @elseif($layout === 'masonry')
            <div class="columns-{{ $columns }} gap-{{ $gap }}">
                @foreach($images as $image)
                    <div class="mb-{{ $gap }} break-inside-avoid group cursor-pointer">
                        <div class="overflow-hidden rounded-xl shadow-md hover:shadow-2xl transition">
                            <img src="{{ asset('storage/' . $image) }}" alt="{{ $title }}" class="w-full transform group-hover:scale-110 transition duration-500" loading="lazy">
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
