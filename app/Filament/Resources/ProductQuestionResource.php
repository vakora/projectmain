<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductQuestionResource\Pages;
use App\Models\ProductQuestion;
use Filament\Tables;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductQuestionResource extends Resource
{
    protected static ?string $model = ProductQuestion::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-question-mark-circle';
    }

    protected static ?string $navigationLabel = 'سوالات محصول';

    protected static ?string $modelLabel = 'سوال';

    protected static ?string $pluralModelLabel = 'سوالات';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محصولات';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Grid::make(12)
                    ->columnSpan('full')
                    ->schema([
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات سوال')
                                    ->columnSpanFull()
                                    ->schema([
                                        Select::make('product_id')
                                            ->label('محصول')
                                            ->relationship('product', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->validationMessages([
                                                'required' => 'انتخاب محصول الزامی است.',
                                            ]),

                                        Textarea::make('question')
                                            ->label('سوال')
                                            ->required()
                                            ->rows(4)

                                            ->maxLength(1000)
                                            ->validationMessages([
                                                'required' => 'سوال الزامی است.',
                                            ]),

                                        Textarea::make('answer')
                                            ->label('پاسخ')
                                            ->rows(4)
                                            ->maxLength(2000)
                                            ->helperText('پاسخ به سوال توسط فروشنده یا پشتیبان'),
                                    ])
                            ]),
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([

                                Section::make('تنظیمات')
                                    ->schema([

                                        Select::make('user_id')
                                            ->label('کاربر')
                                            ->relationship('user', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->validationMessages([
                                                'required' => 'انتخاب کاربر الزامی است.',
                                            ]),

                                        Toggle::make('is_approved')
                                            ->label('تایید شده')
                                            ->helperText('آیا سوال تایید شده است؟')
                                            ->inline(false),
                                        Select::make('answered_by_type')
                                            ->label('نوع پاسخ‌دهنده')
                                            ->options([
                                                'admin' => 'مدیر',
                                                'vendor' => 'فروشنده',
                                            ])
                                            ->native(false)
                                            ->helperText('نوع کاربری که سوال را پاسخ داده است'),



                                    ])

                            ]),

                    ]),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('محصول')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('کاربر')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('question')
                    ->label('سوال')
                    ->searchable()
                    ->limit(100),

                Tables\Columns\TextColumn::make('answer')
                    ->label('پاسخ')
                    ->searchable()
                    ->limit(100)
                    ->placeholder('بدون پاسخ'),



                Tables\Columns\IconColumn::make('is_approved')
                    ->label('تایید')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('answered_at')
                    ->label('تاریخ پاسخ')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('تایید شده')
                    ->placeholder('همه'),

                Tables\Filters\SelectFilter::make('product')
                    ->label('محصول')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('user')
                    ->label('کاربر')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Actions\ActionGroup::make([
                    Actions\ViewAction::make(),
                    Actions\EditAction::make(),
                    Actions\DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // No additional relations needed
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductQuestions::route('/'),
            'view' => Pages\ViewProductQuestion::route('/{record}'),
            'edit' => Pages\EditProductQuestion::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
