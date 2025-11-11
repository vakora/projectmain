@php
    $colors = [
        'info' => 'blue',
        'success' => 'green',
        'warning' => 'yellow',
        'danger' => 'red',
    ];
    $color = $colors[$type] ?? 'blue';
@endphp

<div class="my-4 rounded-lg border-l-4 border-{{ $color }}-500 bg-{{ $color }}-50 dark:bg-{{ $color }}-900/20 p-4">
    <p class="text-{{ $color }}-800 dark:text-{{ $color }}-200">
        {{ $message }}
    </p>
</div>
