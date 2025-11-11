<div class="space-y-4">
    @if($attributes->isEmpty())
        <div class="rounded-lg bg-gray-50 p-8 text-center dark:bg-gray-900">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">هیچ ویژگی فعالی وجود ندارد</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                ابتدا ویژگی‌های محصول را ایجاد کنید.
            </p>
        </div>
    @else
        @foreach($attributes as $attribute)
            <div class="rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ $attribute->name }}
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                نوع: {{ \App\Models\ProductAttribute::getTypeOptions()[$attribute->type] ?? $attribute->type }}
                            </p>
                        </div>
                        <div class="flex gap-2">
                            @if($attribute->is_variation)
                                <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    تنوع
                                </span>
                            @endif
                            @if($attribute->is_filterable)
                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200">
                                    فیلتر
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($attribute->values->isNotEmpty())
                    <div class="p-4">
                        <div class="grid grid-cols-2 gap-2 md:grid-cols-3 lg:grid-cols-4">
                            @foreach($attribute->values as $value)
                                <div class="flex items-center gap-2 rounded-lg border border-gray-200 p-2 dark:border-gray-700">
                                    @if($attribute->type === \App\Models\ProductAttribute::TYPE_COLOR)
                                        <div
                                            class="h-6 w-6 rounded-full border border-gray-300 dark:border-gray-600"
                                            style="background-color: {{ $value->value }}"
                                        ></div>
                                    @endif
                                    <div class="flex-1 overflow-hidden">
                                        <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $value->name }}
                                        </p>
                                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                                            {{ $value->value }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
                        هیچ مقداری تعریف نشده است
                    </div>
                @endif
            </div>
        @endforeach
    @endif
</div>
