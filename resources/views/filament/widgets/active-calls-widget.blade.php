<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <div class="animate-pulse">
                    📞
                </div>
                تماس‌های فعال در حال حاضر
            </div>
        </x-slot>

        @php
            $activeCalls = $this->getActiveCalls();
        @endphp

        @if(count($activeCalls) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($activeCalls as $call)
                    <div class="p-4 bg-success-50 dark:bg-success-900/20 border-2 border-success-500 rounded-lg animate-pulse">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-lg font-bold">{{ $call['customer_number'] }}</span>
                            <x-filament::badge color="success" size="lg">
                                زنگ می‌خورد 🔔
                            </x-filament::badge>
                        </div>

                        <div class="space-y-1 text-sm">
                            <p>داخلی: <strong>{{ $call['extension'] }}</strong></p>
                            <p>نوع: <strong>{{ $call['kind'] === 'in' ? '📥 ورودی' : '📤 خروجی' }}</strong></p>
                            <p>زمان: <strong>{{ \Carbon\Carbon::parse($call['timestamp'])->diffForHumans() }}</strong></p>
                        </div>

                        <div class="mt-4 flex gap-2">
                            <x-filament::button
                                href="{{ route('filament.admin.pages.call-popup') }}"
                                size="sm"
                                color="primary"
                            >
                                مشاهده جزئیات
                            </x-filament::button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <p>🔇 هیچ تماس فعالی وجود ندارد</p>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
