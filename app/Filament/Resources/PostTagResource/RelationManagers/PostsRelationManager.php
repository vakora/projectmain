<?php

namespace App\Filament\Resources\PostTagResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\BelongsToManyRelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use App\Models\Post;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;

class PostsRelationManager extends RelationManager
{
    protected static string $relationship = 'posts';

    protected static ?string $title = 'مقالات';

    protected static ?string $modelLabel = 'مقاله';

    protected static ?string $pluralModelLabel = 'مقالات';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('عنوان')
                    ->required()
                    ->maxLength(500),

                Forms\Components\TextInput::make('slug')
                    ->label('نامک')
                    ->required()
                    ->maxLength(500),

                Forms\Components\Textarea::make('excerpt')
                    ->label('خلاصه')
                    ->maxLength(65535),

                Forms\Components\RichEditor::make('content')
                    ->label('محتوا'),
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

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'published' => 'success',
                        'scheduled' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'پیش‌نویس',
                        'published' => 'منتشر شده',
                        'scheduled' => 'زمان‌بندی شده',
                        default => $state,
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        'draft' => 'پیش‌نویس',
                        'published' => 'منتشر شده',
                        'scheduled' => 'زمان‌بندی شده',
                    ]),
            ])
            ->headerActions([
                Actions\AttachAction::make()
                    ->label('افزودن مقاله'),
            ])
            ->actions([
                Actions\DetachAction::make()
                    ->label('حذف'),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DetachBulkAction::make(),
                ]),
            ]);
    }
}
