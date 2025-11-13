<?php

namespace App\Filament\Forms\Components\RichEditor\Plugins;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\EditorCommand;
use Filament\Forms\Components\RichEditor\Plugins\Contracts\RichContentPlugin;
use Filament\Forms\Components\RichEditor\RichEditorTool;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Icons\Heroicon;
use Tiptap\Core\Extension;
use Tiptap\Nodes\Image;

class MediaPickerRichContentPlugin implements RichContentPlugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    /**
     * @return array<Extension>
     */
    public function getTipTapPhpExtensions(): array
    {
        // Return TipTap Image extension to support image insertion
        return [
            new Image([
                'HTMLAttributes' => [
                    'class' => 'rounded-lg max-w-full h-auto',
                ],
            ]),
        ];
    }

    /**
     * @return array<string>
     */
    public function getTipTapJsExtensions(): array
    {
        // No additional JavaScript extensions needed
        // Image extension is built into TipTap core
        return [];
    }

    /**
     * @return array<RichEditorTool>
     */
    public function getEditorTools(): array
    {
        return [
            RichEditorTool::make('mediaPicker')
                ->label('افزودن تصویر')
                ->action(arguments: '{}') // Trigger action without arguments
                ->icon(Heroicon::Photo),
        ];
    }

    /**
     * @return array<Action>
     */
    public function getEditorActions(): array
    {
        return [
            Action::make('mediaPicker')
                ->modalWidth(Width::SevenExtraLarge)
                ->modalHeading('انتخاب تصویر از کتابخانه رسانه')
                ->modalContent(fn () => view('filament.forms.components.rich-editor.media-picker-modal'))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('بستن')
                ->closeModalByClickingAway(false)
                ->extraModalWindowAttributes([
                    'x-on:close-media-picker-modal.window' => 'close()',
                ]),
        ];
    }
}
