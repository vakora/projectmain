<?php

namespace App\Filament\Forms\Components\RichEditor\RichContentCustomBlocks;

use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor\RichContentCustomBlock;

class AlertBlock extends RichContentCustomBlock
{
    public static function getId(): string
    {
        return 'alert';
    }

    public static function getLabel(): string
    {
        return 'هشدار / اطلاعیه';
    }

    public static function configureEditorAction(Action $action): Action
    {
        return $action
            ->modalHeading('ایجاد هشدار')
            ->schema([
                Select::make('type')
                    ->label('نوع')
                    ->options([
                        'info' => 'اطلاعات',
                        'success' => 'موفقیت',
                        'warning' => 'هشدار',
                        'danger' => 'خطر',
                    ])
                    ->default('info')
                    ->required(),

                Textarea::make('message')
                    ->label('پیام')
                    ->required()
                    ->rows(3)
                    ->maxLength(500),
            ]);
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function toPreviewHtml(array $config): string
    {
        return view('filament.rich-content.custom-blocks.alert.preview', $config)->render();
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function getPreviewLabel(array $config): string
    {
        $types = [
            'info' => 'اطلاعات',
            'success' => 'موفقیت',
            'warning' => 'هشدار',
            'danger' => 'خطر',
        ];

        return "هشدار ({$types[$config['type']]})";
    }

    /**
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $data
     */
    public static function toHtml(array $config, array $data): string
    {
        return view('filament.rich-content.custom-blocks.alert.index', $config)->render();
    }
}
