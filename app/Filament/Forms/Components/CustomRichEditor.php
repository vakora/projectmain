<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\RichEditor;

class CustomRichEditor extends RichEditor
{
    /**
     * Enable media picker button in toolbar
     */
    protected bool $hasMediaPicker = true;

    /**
     * Media collection for uploads
     */
    protected ?string $mediaCollection = 'editor-media';

    /**
     * Accepted file types for media picker
     */
    protected array $acceptedMediaTypes = ['image/*'];

    /**
     * Enable or disable media picker
     */
    public function mediaPicker(bool $condition = true): static
    {
        $this->hasMediaPicker = $condition;
        return $this;
    }

    /**
     * Disable media picker
     */
    public function disableMediaPicker(): static
    {
        $this->hasMediaPicker = false;
        return $this;
    }

    /**
     * Set media collection
     */
    public function mediaCollection(string $collection): static
    {
        $this->mediaCollection = $collection;
        return $this;
    }

    /**
     * Set accepted media types
     */
    public function acceptedMediaTypes(array $types): static
    {
        $this->acceptedMediaTypes = $types;
        return $this;
    }

    /**
     * Check if media picker is enabled
     */
    public function hasMediaPicker(): bool
    {
        return $this->hasMediaPicker;
    }

    /**
     * Get media collection
     */
    public function getMediaCollection(): ?string
    {
        return $this->mediaCollection;
    }

    /**
     * Get accepted media types
     */
    public function getAcceptedMediaTypes(): array
    {
        return $this->acceptedMediaTypes;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Add custom toolbar buttons including our media button
        $buttons = [
            'attachFiles',
            'blockquote',
            'bold',
            'bulletList',
            'codeBlock',
            'italic',
            'link',
            'orderedList',
            'redo',
            'strike',
            'underline',
            'undo',
        ];

        // Add media button if enabled
        if ($this->hasMediaPicker) {
            $buttons[] = 'media';
        }

        $this->toolbarButtons($buttons);
    }
}
