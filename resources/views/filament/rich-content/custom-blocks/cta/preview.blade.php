<div class="rounded-lg border-2 border-dashed p-4 bg-{{ $style ?? 'primary' }}-50 dark:bg-{{ $style ?? 'primary' }}-900/20">
    <h4 class="font-semibold text-{{ $style ?? 'primary' }}-900 dark:text-{{ $style ?? 'primary' }}-100 mb-2">
        {{ $title }}
    </h4>

    @if($description ?? null)
        <p class="text-sm text-{{ $style ?? 'primary' }}-700 dark:text-{{ $style ?? 'primary' }}-300 mb-3">
            {{ $description }}
        </p>
    @endif

    <span class="inline-flex items-center px-4 py-2 bg-{{ $style ?? 'primary' }}-600 text-white text-sm font-medium rounded-md">
        {{ $button_text }}
    </span>
</div>
