@php
    $colors = [
        'info' => 'blue',
        'success' => 'green',
        'warning' => 'yellow',
        'danger' => 'red',
    ];
    $color = $colors[$type] ?? 'blue';
@endphp

<div class="rounded-lg border-2 border-{{ $color }}-300 bg-{{ $color }}-50 dark:bg-{{ $color }}-900/20 p-4">
    <p class="text-sm text-{{ $color }}-800 dark:text-{{ $color }}-200">
        {{ $message }}
    </p>
</div>
