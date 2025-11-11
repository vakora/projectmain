<?php

declare(strict_types=1);

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Actions\BulkAction;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'پرسش و پاسخ';

    protected static ?string $modelLabel = 'سوال';

    protected static ?string $pluralModelLabel = 'پرسش‌ها';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->label('کاربر پرسش‌کننده')
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('question')
                    ->label('متن سوال')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('answer')
                    ->label('پاسخ')
                    ->columnSpanFull(),

                Select::make('answered_by')
                    ->label('پاسخ‌دهنده')
                    ->relationship('answeredBy', 'email')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->columnSpan(1),

                Select::make('answered_by_type')
                    ->label('نوع پاسخ‌دهنده')
                    ->options([
                        'admin' => 'مدیر',
                        'vendor' => 'فروشنده',
                    ])
                    ->nullable()
                    ->native(false)
                    ->columnSpan(1),

                Toggle::make('is_approved')
                    ->label('تایید شده')
                    ->default(false)
                    ->inline(false)
                    ->columnSpan(1),

                DatePicker::make('answered_at')
                    ->label('تاریخ پاسخ')

                    ->native(false)
                    ->columnSpan(1),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question')
            ->columns([
                TextColumn::make('user.email')
                    ->label('پرسش‌کننده')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('question')
                    ->label('سوال')
                    ->limit(50)
                    ->searchable(),

                TextColumn::make('answer')
                    ->label('پاسخ')
                    ->limit(50)
                    ->placeholder('بدون پاسخ'),

                TextColumn::make('answeredBy.email')
                    ->label('پاسخ‌دهنده')
                    ->placeholder('نامشخص')
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('is_approved')
                    ->label('تایید')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('answered_at')
                    ->label('تاریخ پاسخ')
                    ->dateTime('Y/m/d')

                    ->placeholder('بدون پاسخ')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->dateTime('Y/m/d')

                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('وضعیت تایید'),

                Tables\Filters\TernaryFilter::make('answer')
                    ->label('وضعیت پاسخ')
                    ->placeholder('همه')
                    ->trueLabel('پاسخ داده شده')
                    ->falseLabel('بدون پاسخ')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('answer'),
                        false: fn (Builder $query) => $query->whereNull('answer'),
                    ),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('افزودن سوال'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('approve')
                        ->label('تایید سوالات')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->update(['is_approved' => true])),
                ]),
            ]);
    }
}
