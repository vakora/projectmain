<?php

namespace App\Filament\Resources\ProductLabelResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use App\Models\SeoMeta;
use Filament\Schemas\Schema;

class SeoMetaRelationManager extends RelationManager
{
    protected static string $relationship = 'seoMeta';

    protected static ?string $title = 'متادیتاهای سئو';

    protected static ?string $modelLabel = 'متادیتای سئو';

    protected static ?string $pluralModelLabel = 'متادیتاهای سئو';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('عنوان')
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('توضیحات')
                    ->maxLength(65535)
                    ->rows(3),

                Forms\Components\Textarea::make('keywords')
                    ->label('کلمات کلیدی')
                    ->maxLength(65535),

                Forms\Components\TextInput::make('og_title')
                    ->label('عنوان Open Graph'),

                Forms\Components\Textarea::make('og_description')
                    ->label('توضیحات Open Graph')
                    ->rows(3),

                Forms\Components\TextInput::make('og_image')
                    ->label('تصویر Open Graph')
                    ->maxLength(500),

                Forms\Components\TextInput::make('twitter_title')
                    ->label('عنوان توییتر'),

                Forms\Components\Textarea::make('twitter_description')
                    ->label('توضیحات توییتر')
                    ->rows(3),

                Forms\Components\TextInput::make('twitter_image')
                    ->label('تصویر توییتر')
                    ->maxLength(500),

                Forms\Components\TextInput::make('canonical_url')
                    ->label('آدرس کانونیکال')
                    ->maxLength(500),

                Forms\Components\Toggle::make('robots_index')
                    ->label('فهرست‌سازی توسط روبات‌ها'),

                Forms\Components\Toggle::make('robots_follow')
                    ->label('دنبال کردن لینک‌ها توسط روبات‌ها'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('عنوان')
                    ->searchable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('description')
                    ->label('توضیحات')
                    ->searchable()
                    ->limit(100),

                Tables\Columns\IconColumn::make('robots_index')
                    ->label('فهرست‌سازی')
                    ->boolean(),

                Tables\Columns\IconColumn::make('robots_follow')
                    ->label('دنبال کردن')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('robots_index')
                    ->label('فهرست‌سازی'),

                Tables\Filters\TernaryFilter::make('robots_follow')
                    ->label('دنبال کردن'),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->label('افزودن متادیتای سئو'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
