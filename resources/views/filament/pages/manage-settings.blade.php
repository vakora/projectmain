<x-filament-panels::page>
    {{-- This form tag is what links everything together --}}
    <form wire:submit="save">
        {{-- This renders the entire form's schema that you defined in the form() method --}}
        {{ $this->form }}

        <div class="mt-6">
            <x-filament::button type="submit">
                ذخیره تغییرات
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
