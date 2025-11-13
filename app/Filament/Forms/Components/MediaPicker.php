<?php

namespace App\Filament\Forms\Components;

use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Collection;

class MediaPicker extends Field
{
    protected string $view = 'filament.forms.components.media-picker';

    protected bool $isMultiple = false;
    protected ?string $collection = null;
    protected ?int $maxItems = null;
    protected array $acceptedFileTypes = ['image/*'];
    protected bool $canUpload = true;

    public function multiple(bool $multiple = true): static
    {
        $this->isMultiple = $multiple;
        return $this;
    }

    public function collection(?string $collection): static
    {
        $this->collection = $collection;
        return $this;
    }

    public function maxItems(?int $maxItems): static
    {
        $this->maxItems = $maxItems;
        return $this;
    }

    public function acceptedFileTypes(array $types): static
    {
        $this->acceptedFileTypes = $types;
        return $this;
    }

    public function disableUpload(bool $disable = true): static
    {
        $this->canUpload = !$disable;
        return $this;
    }

    public function isMultiple(): bool
    {
        return $this->isMultiple;
    }

    public function getCollection(): ?string
    {
        return $this->collection;
    }

    public function getMaxItems(): ?int
    {
        return $this->maxItems;
    }

    public function getAcceptedFileTypes(): array
    {
        return $this->acceptedFileTypes;
    }

    public function canUpload(): bool
    {
        return $this->canUpload;
    }

    public function getSelectedMedia(): Collection
    {
        $state = $this->getState();

        if (empty($state)) {
            return collect();
        }

        // Parse JSON string if needed
        if (is_string($state)) {
            $decoded = json_decode($state, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $state = $decoded;
            }
        }

        // Handle both single and multiple selections
        $mediaIds = $this->isMultiple
            ? (is_array($state) ? $state : [$state])
            : (is_array($state) ? $state : [$state]);

        // Filter out null/empty values
        $mediaIds = array_filter($mediaIds, fn($id) => !empty($id) && is_numeric($id));

        if (empty($mediaIds)) {
            return collect();
        }

        // Convert to array of integers
        $mediaIds = array_map('intval', $mediaIds);

        // Get media and sort in PHP to maintain order (database-agnostic)
        $media = Media::whereIn('id', $mediaIds)->get();

        // Sort by the order in $mediaIds array
        return $media->sortBy(function ($item) use ($mediaIds) {
            return array_search($item->id, $mediaIds);
        })->values();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->registerActions([
            fn(): Action => $this->getBrowseAction(),
            fn(): Action => $this->getRemoveAction(),
        ]);

        // Ensure state is properly initialized when loading from database
        $this->afterStateHydrated(function (MediaPicker $component, $state) {
            if ($state === null) {
                return;
            }

            // Parse JSON string from database
            if (is_string($state)) {
                $decoded = json_decode($state, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $state = $decoded;
                }
            }

            // Normalize state to ensure it's in the correct format
            if (!$component->isMultiple() && is_array($state)) {
                $component->state($state[0] ?? null);
            } elseif ($component->isMultiple() && !is_array($state)) {
                $component->state([$state]);
            } else {
                $component->state($state);
            }
        });

        // Ensure state is properly saved to database
        $this->dehydrateStateUsing(function ($state) {
            if (empty($state)) {
                return null;
            }

            // Ensure proper format
            if ($this->isMultiple()) {
                return is_array($state) ? $state : [$state];
            }

            return is_array($state) ? ($state[0] ?? null) : $state;
        });
    }

    protected function getBrowseAction(): Action
    {
        return Action::make('browse')
            ->label('مرور رسانه')
            ->icon('heroicon-o-folder-open')
            ->color('primary')
            ->modalHeading('انتخاب رسانه')
            ->modalWidth('7xl')
            ->modalContent(fn() => view('filament.forms.components.media-picker-modal', [
                'component' => $this,
            ]))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('بستن')
            ->closeModalByClickingAway(false)
            ->extraModalWindowAttributes([
                'x-on:close-media-picker-modal.window' => 'close()',
            ]);
    }

    protected function getRemoveAction(): Action
    {
        return Action::make('remove')
            ->label('حذف همه')
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('حذف همه رسانه‌ها')
            ->modalDescription('آیا مطمئن هستید که می‌خواهید همه رسانه‌های انتخاب شده را حذف کنید؟')
            ->action(function () {
                $this->state($this->isMultiple ? [] : null);
            });
    }
}
