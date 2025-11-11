<div class="space-y-2">
    @if($values->isEmpty())
        <div class="rounded-lg bg-gray-50 p-8 text-center dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                هیچ مقداری برای این ویژگی تعریف نشده است
            </p>
        </div>
    @else
        <div class="grid gap-2">
            @foreach($values as $value)
                <div class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                    @if($value->productAttribute->type === \App\Models\ProductAttribute::TYPE_COLOR)
                        <div
                            class="h-8 w-8 rounded-full border-2 border-gray-300 dark:border-gray-600"
                            style="background-color: {{ $value->value }}"
                        ></div>
                    @endif

                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $value->name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            مقدار: {{ $value->value }}
                        </p>
                        @if($value->description)
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $value->description }}
                            </p>
                        @endif
                    </div>

                    <div class="text-left">
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            ترتیب: {{ $value->order }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
