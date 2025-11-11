<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaPicker extends Field
{
    protected string $view = 'filament.forms.components.media-picker';

    protected bool | Closure $multiple = false;

    protected string | Closure | null $collection = null;

    protected int | Closure | null $maxItems = null;

    protected array | Closure $acceptedFileTypes = ['image/*'];

    protected bool | Closure $enableUpload = true;

    protected bool | Closure $enableImageEditor = false;

    public function multiple(bool | Closure $condition = true): static
    {
        $this->multiple = $condition;
        return $this;
    }

    public function single(bool | Closure $condition = true): static
    {
        $this->multiple = ! $condition;
        return $this;
    }

    public function collection(string | Closure | null $collection): static
    {
        $this->collection = $collection;
        return $this;
    }

    public function maxItems(int | Closure | null $max): static
    {
        $this->maxItems = $max;
        return $this;
    }

    public function acceptedFileTypes(array | Closure $types): static
    {
        $this->acceptedFileTypes = $types;
        return $this;
    }

    public function enableUpload(bool | Closure $condition = true): static
    {
        $this->enableUpload = $condition;
        return $this;
    }

    public function enableImageEditor(bool | Closure $condition = true): static
    {
        $this->enableImageEditor = $condition;
        return $this;
    }

    public function isMultiple(): bool
    {
        return $this->evaluate($this->multiple);
    }

    public function getCollection(): ?string
    {
        return $this->evaluate($this->collection);
    }

    public function getMaxItems(): ?int
    {
        return $this->evaluate($this->maxItems);
    }

    public function getAcceptedFileTypes(): array
    {
        return $this->evaluate($this->acceptedFileTypes);
    }

    public function canUpload(): bool
    {
        return $this->evaluate($this->enableUpload);
    }

    public function hasImageEditor(): bool
    {
        return $this->evaluate($this->enableImageEditor);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->registerActions([
            fn (MediaPicker $component): Action => $component->getBrowseAction(),
            fn (MediaPicker $component): Action => $component->getRemoveAction(),
            fn (MediaPicker $component): Action => $component->getRemoveMediaItemAction(),
        ]);

        $this->afterStateHydrated(static function (MediaPicker $component, $state) {
            if (is_array($state)) {
                $component->state($state);
            }
        });

        $this->dehydrated(false);

        $this->saveRelationshipsUsing(static function (MediaPicker $component, $record) {
            // This will be handled by your custom save logic
        });
    }

    public function getBrowseAction(): Action
    {
        return Action::make('browse')
            ->label('مرور رسانه‌ها')
            ->icon('heroicon-o-photo')
            ->modalHeading('انتخاب رسانه')
            ->modalWidth('7xl')
            ->modalContent(view('filament.forms.components.media-picker-modal', [
                'component' => $this,
            ]))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('بستن')
            ->closeModalByClickingAway(false);
    }

    public function getRemoveAction(): Action
    {
        return Action::make('remove')
            ->label('حذف همه')
            ->icon('heroicon-o-x-mark')
            ->color('danger')
            ->outlined()
            ->requiresConfirmation()
            ->modalHeading('حذف همه رسانه‌ها')
            ->modalDescription('آیا از حذف تمام رسانه‌های انتخاب شده اطمینان دارید؟')
            ->modalSubmitActionLabel('بله، حذف شود')
            ->modalCancelActionLabel('انصراف')
            ->action(function (MediaPicker $component) {
                $component->state($component->isMultiple() ? [] : null);
            });
    }

    public function getRemoveMediaItemAction(): Action
    {
        return Action::make('removeMediaItem')
            ->label('حذف')
            ->icon('heroicon-m-x-mark')
            ->color('danger')
            ->size('sm')
            ->iconButton()
            ->requiresConfirmation()
            ->modalHeading('حذف رسانه')
            ->modalDescription('آیا از حذف این رسانه اطمینان دارید؟')
            ->modalSubmitActionLabel('بله، حذف شود')
            ->modalCancelActionLabel('انصراف')
            ->action(function (MediaPicker $component, array $arguments) {
                $mediaId = $arguments['mediaId'] ?? null;
                if (!$mediaId) {
                    return;
                }

                $currentState = $component->getState();
                if ($component->isMultiple() && is_array($currentState)) {
                    $component->state(array_values(array_diff($currentState, [$mediaId])));
                } elseif (!$component->isMultiple() && $currentState === $mediaId) {
                    $component->state(null);
                }
            });
    }

    public function getSelectedMedia()
    {
        $state = $this->getState();

        if (empty($state)) {
            return collect();
        }

        $ids = is_array($state) ? $state : [$state];

        return Media::whereIn('id', $ids)->get();
    }


    public function getMediaUrl($mediaId): ?string
    {
        $media = Media::find($mediaId);
        return $media?->getUrl();
    }
}
