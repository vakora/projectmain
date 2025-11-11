<div>
    {{-- This should correctly call the table() method on the MediaLibraryPickerModal component --}}
    {{ $this->table }}

    @if ($isMultiple)
        <div class="fi-modal-footer mt-4 pt-4 border-t border-gray-200 dark:border-white/10">
             <x-filament::button wire:click="confirmSelection" :disabled="empty($selectedMediaUuids)">
                تایید انتخاب ({{ count($selectedMediaUuids) }})
             </x-filament::button>
             {{-- Add a manual cancel/close button if needed, although the action's default might suffice --}}
             {{-- <x-filament::button color="gray" x-on:click="$dispatch('close-modal', { id: '{{ $this->getId() . '-form-component-action-selectMedia-modal' }}' })">
                Cancel
             </x-filament::button> --}}
        </div>
    @endif
</div>
