<x-filament-panels::page>

<style>
    svg{
        max-width: 40px;
    }
</style>
    <div wire:poll.3s="checkForActiveCalls" class="space-y-6">

        @if($activeCall)
            <!-- Call Alert Banner -->
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center gap-3">
                        <div class="animate-pulse">
                            <x-heroicon-o-phone class="w-8 h-8 text-success-600" />
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">تماس {{ $activeCall['kind'] === 'in' ? 'ورودی' : 'خروجی' }} فعال</h2>
                            <p class="text-sm text-gray-500">شماره: {{ $activeCall['customer_number'] }}</p>
                        </div>
                    </div>
                </x-slot>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <p class="text-sm text-gray-600 dark:text-gray-400">شماره داخلی</p>
                        <p class="text-lg font-bold">{{ $callLog->extension ?? 'N/A' }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <p class="text-sm text-gray-600 dark:text-gray-400">نوع تماس</p>
                        <p class="text-lg font-bold">{{ $callLog->kind_label ?? 'N/A' }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                        <p class="text-sm text-gray-600 dark:text-gray-400">وضعیت</p>
                        <p class="text-lg font-bold">{{ $callLog->status_label ?? 'N/A' }}</p>
                    </div>
                </div>
            </x-filament::section>

            @if($caller)
                <!-- Customer Information -->
                <x-filament::section>
                    <x-slot name="heading">
                        🧑 اطلاعات مشتری
                    </x-slot>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Profile -->
                        <div>
                            <div class="flex items-center gap-4 mb-4">
                                @if($caller->avatar)
                                    <img src="{{ Storage::url($caller->avatar) }}" alt="{{ $caller->name }}" class="w-16 h-16 rounded-full">
                                @else
                                    <div class="w-16 h-16 bg-primary-100 dark:bg-primary-900 rounded-full flex items-center justify-center">
                                        <span class="text-2xl font-bold text-primary-600">{{ substr($caller->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-lg font-bold">{{ $caller->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $caller->email }}</p>
                                    <p class="text-sm text-gray-600">{{ $caller->phone }}</p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">نوع کاربر:</span>
                                    <span class="font-semibold">{{ $caller->user_type }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">وضعیت:</span>
                                    <x-filament::badge color="{{ $caller->status === 'active' ? 'success' : 'danger' }}">
                                        {{ $caller->status === 'active' ? 'فعال' : 'غیرفعال' }}
                                    </x-filament::badge>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">تاریخ عضویت:</span>
                                    <span>{{ $caller->created_at?->toJalali()->format('Y/m/d') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                <p class="text-sm text-gray-600 dark:text-gray-400">تعداد سفارشات</p>
                                <p class="text-2xl font-bold text-blue-600">{{ $caller->orders()->count() }}</p>
                            </div>
                            <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                <p class="text-sm text-gray-600 dark:text-gray-400">مجموع خرید</p>
                                <p class="text-2xl font-bold text-green-600">{{ number_format($caller->orders()->sum('total')) }} تومان</p>
                            </div>
                            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                                <p class="text-sm text-gray-600 dark:text-gray-400">تیکت‌های باز</p>
                                <p class="text-2xl font-bold text-yellow-600">{{ $caller->tickets()->where('status', 'open')->count() }}</p>
                            </div>
                            <div class="p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                                <p class="text-sm text-gray-600 dark:text-gray-400">نظرات</p>
                                <p class="text-2xl font-bold text-purple-600">{{ $caller->comments()->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-6 flex flex-wrap gap-3">
                        <x-filament::button
                            href="{{ route('filament.admin.resources.users.edit', $caller) }}"
                            icon="heroicon-o-pencil"
                            color="primary"
                        >
                            ویرایش پروفایل
                        </x-filament::button>

                        <x-filament::button
                            href="{{ route('filament.admin.resources.users.view', $caller) }}"
                            icon="heroicon-o-eye"
                            color="info"
                        >
                            مشاهده کامل
                        </x-filament::button>

                        @if($caller->orders()->exists())
                            <x-filament::button
                                href="{{ route('filament.admin.resources.orders.index', ['tableFilters[user][value]' => $caller->id]) }}"
                                icon="heroicon-o-shopping-cart"
                                color="success"
                            >
                                سفارشات ({{ $caller->orders()->count() }})
                            </x-filament::button>
                        @endif

                        @if($caller->tickets()->exists())
                            <x-filament::button
                                href="{{ route('filament.admin.resources.tickets.index', ['tableFilters[user][value]' => $caller->id]) }}"
                                icon="heroicon-o-ticket"
                                color="warning"
                            >
                                تیکت‌ها ({{ $caller->tickets()->count() }})
                            </x-filament::button>
                        @endif
                    </div>
                </x-filament::section>

                <!-- Recent Orders -->
                @if($caller->orders()->exists())
                    <x-filament::section>
                        <x-slot name="heading">
                            🛒 آخرین سفارشات
                        </x-slot>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b dark:border-gray-700">
                                        <th class="text-right p-2">شماره سفارش</th>
                                        <th class="text-right p-2">تاریخ</th>
                                        <th class="text-right p-2">مبلغ</th>
                                        <th class="text-right p-2">وضعیت</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($caller->orders()->latest()->take(5)->get() as $order)
                                        <tr class="border-b dark:border-gray-800">
                                            <td class="p-2">{{ $order->order_number }}</td>
                                            <td class="p-2">{{ $order->created_at?->toJalali()->format('Y/m/d') }}</td>
                                            <td class="p-2">{{ number_format($order->total) }} تومان</td>
                                            <td class="p-2">
                                                <x-filament::badge color="{{ $order->status === 'completed' ? 'success' : 'warning' }}">
                                                    {{ $order->status }}
                                                </x-filament::badge>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </x-filament::section>
                @endif

            @else
                <!-- No Customer Found -->
                <x-filament::section>
                    <div class="text-center py-8">
                        <x-heroicon-o-user-minus class="w-16 h-16 mx-auto text-gray-400 mb-4" />
                        <h3 class="text-lg font-bold text-gray-600">کاربری با این شماره یافت نشد</h3>
                        <p class="text-sm text-gray-500 mt-2">شماره: {{ $activeCall['customer_number'] }}</p>

                        <x-filament::button
                            href="{{ route('filament.admin.resources.users.create', ['phone' => $activeCall['customer_number']]) }}"
                            icon="heroicon-o-user-plus"
                            color="primary"
                            class="mt-4"
                        >
                            ایجاد کاربر جدید
                        </x-filament::button>
                    </div>
                </x-filament::section>
            @endif

        @else
            <!-- No Active Calls -->
            <x-filament::section>
                <div class="text-center py-12">
                    <x-heroicon-o-phone-x-mark class="w-20 h-20 mx-auto text-gray-300 mb-4" />
                    <h3 class="text-xl font-bold text-gray-500">هیچ تماس فعالی وجود ندارد</h3>
                    <p class="text-sm text-gray-400 mt-2">سیستم به صورت خودکار تماس‌ها را شناسایی می‌کند</p>
                </div>
            </x-filament::section>
        @endif

    </div>
</x-filament-panels::page>
