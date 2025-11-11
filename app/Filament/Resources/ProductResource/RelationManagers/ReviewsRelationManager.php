<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Actions\BulkAction;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    protected static ?string $title = 'نظرات کاربران';

    protected static ?string $modelLabel = 'نظر';

    protected static ?string $pluralModelLabel = 'نظرات';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->label('کاربر')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpan(1),

                Select::make('rating')
                    ->label('امتیاز')
                    ->options(array_combine(range(1, 5), range(1, 5)))
                    ->required()
                    ->native(false)
                    ->columnSpan(1),

                TextInput::make('title')
                    ->label('عنوان نظر')
                    ->maxLength(500)
                    ->columnSpanFull(),

                RichEditor::make('comment')
                    ->label('متن نظر')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('advantages')
                    ->label('نکات مثبت')
                    ->columnSpan(1),

                Textarea::make('disadvantages')
                    ->label('نکات منفی')
                    ->columnSpan(1),

                Toggle::make('is_approved')
                    ->label('تایید شده')
                    ->default(false)
                    ->inline(false)
                    ->columnSpan(1),

                Toggle::make('is_verified_purchase')
                    ->label('خرید تایید شده')
                    ->default(false)
                    ->inline(false)
                    ->columnSpan(1),

                Textarea::make('vendor_reply')
                    ->label('پاسخ فروشنده')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('user.email')
                    ->label('کاربر')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('rating')
                    ->label('امتیاز')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('title')
                    ->label('عنوان')
                    ->limit(50)
                    ->searchable(),

                IconColumn::make('is_approved')
                    ->label('تایید')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('is_verified_purchase')
                    ->label('خرید تایید شده')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('helpful_count')
                    ->label('مفید')
                    ->sortable(),

                TextColumn::make('not_helpful_count')
                    ->label('غیر مفید')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->dateTime('Y/m/d')

                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('وضعیت تایید'),

                Tables\Filters\TernaryFilter::make('is_verified_purchase')
                    ->label('خرید تایید شده'),

                Tables\Filters\SelectFilter::make('rating')
                    ->label('امتیاز')
                    ->options(array_combine(range(1, 5), range(1, 5)))
                    ->native(false),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('افزودن نظر'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('approve')
                        ->label('تایید نظرات')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->update(['is_approved' => true])),
                ]),
            ]);
    }
}
