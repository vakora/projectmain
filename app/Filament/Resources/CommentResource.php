<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommentResource\Pages;
use App\Filament\Resources\CommentResource\RelationManagers;
use App\Models\Comment;
use App\Models\User;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;

class CommentResource extends Resource
{
    protected static ?string $model = Comment::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-chat-bubble-left-right';
    }

    protected static ?string $navigationLabel = 'نظرات';

    protected static ?string $modelLabel = 'نظر';

    protected static ?string $pluralModelLabel = 'نظرات';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محتوا';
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
                                Tabs::make('Tabs')
                                    ->tabs([
                                        Tabs\Tab::make('اطلاعات اصلی')
                                            ->icon('heroicon-o-information-circle')
                                            ->schema([
                                                Section::make('اطلاعات نظر')
                                                    ->schema([
                                                        Forms\Components\Select::make('commentable_type')
                                                            ->label('نوع موجودیت')
                                                            ->options([
                                                                'App\Models\Product' => 'محصول',
                                                                'App\Models\Vendor' => 'فروشنده',
                                                                'App\Models\Post' => 'مقاله',
                                                            ])
                                                            ->required()
                                                            ->reactive()
                                                            ->helperText('نوع موجودیتی که نظر به آن مربوط می‌شود')
                                                            ->validationMessages([
                                                                'required' => 'نوع موجودیت الزامی است.',
                                                            ]),

                                                        Forms\Components\TextInput::make('commentable_id')
                                                            ->label('شناسه موجودیت')
                                                            ->required()
                                                            ->numeric()
                                                            ->helperText('شناسه موجودیتی که نظر به آن مربوط می‌شود')
                                                            ->validationMessages([
                                                                'required' => 'شناسه موجودیت الزامی است.',
                                                                'numeric' => 'شناسه باید عدد باشد.',
                                                            ]),

                                                        Forms\Components\Select::make('user_id')
                                                            ->label('کاربر')
                                                            ->relationship('user', 'name')
                                                            ->searchable()
                                                            ->preload()
                                                            ->required()
                                                            ->validationMessages([
                                                                'required' => 'انتخاب کاربر الزامی است.',
                                                            ]),

                                                        Forms\Components\Select::make('parent_id')
                                                            ->label('نظر والد')
                                                            ->relationship('parent', 'comment')
                                                            ->searchable()
                                                            ->preload()
                                                            ->placeholder('بدون والد')
                                                            ->helperText('برای پاسخ به نظر دیگری'),

                                                        Forms\Components\Textarea::make('comment')
                                                            ->label('متن نظر')
                                                            ->required()
                                                            ->maxLength(65535)
                                                            ->rows(4)
                                                            ->validationMessages([
                                                                'required' => 'متن نظر الزامی است.',
                                                            ]),
                                                    ])
                                                    ->columns(2),
                                            ]),

                                    ])

                            ]),
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('تنظیمات نظر')
                                                    ->schema([
                                                        Forms\Components\Toggle::make('is_approved')
                                                            ->label('تایید شده')
                                                            ->default(false)
                                                            ->helperText('آیا این نظر تایید شده است؟')
                                                            ->inline(false),

                                                        Forms\Components\Select::make('approved_by')
                                                            ->label('تایید شده توسط')
                                                            ->relationship('approvedBy', 'name')
                                                            ->searchable()
                                                            ->preload()
                                                            ->helperText('کاربری که نظر را تایید کرده است'),

                                                        Forms\Components\DateTimePicker::make('approved_at')
                                                            ->label('تاریخ تایید')
                                                            ->helperText('تاریخ تایید نظر'),
                                                    ])
                            ]),
                    ])
                    ->columns(12),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('comment')
                    ->label('متن نظر')
                    ->searchable()
                    ->limit(100),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('کاربر')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('commentable_type')
                    ->label('نوع موجودیت')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'App\Models\Product' => 'محصول',
                        'App\Models\Vendor' => 'فروشنده',
                        'App\Models\Post' => 'مقاله',
                        default => $state,
                    })
                    ->limit(20),

                Tables\Columns\TextColumn::make('commentable_id')
                    ->label('شناسه')
                    ->numeric(),

                Tables\Columns\IconColumn::make('is_approved')
                    ->label('تایید')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('approved_at')
                    ->label('تاریخ تایید')
                    ->dateTime('Y/m/d H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاریخ ویرایش')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('تایید شده')
                    ->placeholder('همه'),

                Tables\Filters\SelectFilter::make('commentable_type')
                    ->label('نوع موجودیت')
                    ->options([
                        'App\Models\Product' => 'محصول',
                        'App\Models\Vendor' => 'فروشنده',
                        'App\Models\Post' => 'مقاله',
                    ]),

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



    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComments::route('/'),
            'view' => Pages\ViewComment::route('/{record}'),
            'edit' => Pages\EditComment::route('/{record}/edit'),
        ];
    }


    /**
     * Disable creation of new records
     *
     * @return bool
     */
    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
