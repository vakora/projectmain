<?php

namespace App\Forms\Components\RichEditor;

use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\EditorCommand;
use Filament\Forms\Components\RichEditor\Plugins\Contracts\RichContentPlugin;
use Filament\Forms\Components\RichEditor\RichEditorTool;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Forms\Components\MediaPicker;

class MediaPlugin implements RichContentPlugin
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
        return [];
    }

    /**
     * @return array<string>
     */
    public function getTipTapJsExtensions(): array
    {
        return [];
    }

    /**
     * @return array<RichEditorTool>
     */
    public function getEditorTools(): array
    {
        return [
            RichEditorTool::make('insertMedia')
                ->action(arguments: '{ src: $getEditor().getAttributes(\'image\')?.src }')
                ->icon(Heroicon::Photo),
        ];
    }

    /**
     * @return array<Action>
     */
    public function getEditorActions(): array
    {
        return [
            Action::make('insertMedia')
                ->modalHeading('Insert Media')
                ->modalWidth(Width::SevenExtraLarge)
                ->fillForm(fn (array $arguments): array => [
                    'media_id' => null,
                ])
                ->schema([
                    MediaPicker::make('media_id')
                        ->label('Select Image')
                        ->single()
                        ->acceptedFileTypes(['image/*'])
                        ->required(),
                ])
                ->action(function (array $arguments, array $data, RichEditor $component): void {
                    if (empty($data['media_id'])) {
                        return;
                    }

                    $media = Media::find($data['media_id']);
                    if (!$media) {
                        return;
                    }

                    $component->runCommands(
                        [
                            EditorCommand::make(
                                'setImage',
                                arguments: [[
                                    'src' => $media->getUrl(),
                                    'alt' => $media->getCustomProperty('alt') ?? $media->name,
                                    'title' => $media->name,
                                ]],
                            ),
                        ],
                        editorSelection: $arguments['editorSelection'],
                    );
                }),
        ];
    }
}
