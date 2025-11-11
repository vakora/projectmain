<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserGroupResource\Pages;
use App\Filament\Resources\UserGroupResource\RelationManagers;
use App\Models\UserGroup;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Illuminate\Database\Eloquent\Builder;

class UserGroupResource extends Resource
{
    protected static ?string $model = UserGroup::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-users';
    }

    protected static ?string $navigationLabel = 'گروه‌های کاربری';

    protected static ?string $modelLabel = 'گروه کاربری';

    protected static ?string $pluralModelLabel = 'گروه‌های کاربری';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت کاربران';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات گروه')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('نام گروه')
                            ->required()
                            ->maxLength(255)
                            ->validationMessages([
                                'required' => 'نام گروه الزامی است.',
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('توضیحات')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(3),

                        Forms\Components\Select::make('type')
                            ->label('نوع')
                            ->options([
                                'installment_eligible' => 'اجازه اقساط',
                                'wholesale' => 'عمده فروش',
                                'vip' => 'ویژه',
                            ])
                            ->native(false)
                            ->helperText('نوع گروه کاربری'),

                        Forms\Components\Toggle::make('installment_enabled')
                            ->label('فعال‌سازی اقساط')
                            ->helperText('امکان خرید اقساطی برای اعضا')
                            ->inline(false),

                        Forms\Components\TextInput::make('credit_limit')
                            ->label('سقف اعتبار')
                            ->numeric()
                            ->prefix('﷼')
                            ->helperText('مبلغ سقف اعتبار برای اعضا (برای مثال: 10000000)')
                            ->validationMessages([
                                'numeric' => 'مقدار سقف اعتبار باید عدد باشد.',
                            ]),

                        Forms\Components\TextInput::make('discount_percentage')
                            ->label('درصد تخفیف')
                            ->numeric()
                            ->suffix('%')
                            ->helperText('درصد تخفیف ویژه برای اعضا')
                            ->validationMessages([
                                'numeric' => 'درصد تخفیف باید عدد باشد.',
                            ]),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('تنظیمات اضافی')
                    ->schema([
                        Forms\Components\KeyValue::make('settings')
                            ->label('تنظیمات سفارشی')
                            ->keyLabel('کلید')
                            ->valueLabel('مقدار')
                            ->reorderable()
                            ->columnSpanFull()
                            ->helperText('پیکربندی‌های اضافی برای این گروه'),
                    ])
                    ->columns(1)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('شناسه')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('name')
                    ->label('نام گروه')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('description')
                    ->label('توضیحات')
                    ->searchable()
                    ->limit(100),

                Tables\Columns\TextColumn::make('type')
                    ->label('نوع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'installment_eligible' => 'info',
                        'wholesale' => 'warning',
                        'vip' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'installment_eligible' => 'اجازه اقساط',
                        'wholesale' => 'عمده فروش',
                        'vip' => 'ویژه',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\IconColumn::make('installment_enabled')
                    ->label('اقساط')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('credit_limit')
                    ->label('سقف اعتبار')
                    ->money('IRR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('discount_percentage')
                    ->label('تخفیف')
                    ->suffix('%')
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
                Tables\Filters\SelectFilter::make('type')
                    ->label('نوع')
                    ->options([
                        'installment_eligible' => 'اجازه اقساط',
                        'wholesale' => 'عمده فروش',
                        'vip' => 'ویژه',
                    ]),

                Tables\Filters\TernaryFilter::make('installment_enabled')
                    ->label('قابل اقساط')
                    ->placeholder('همه'),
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
            RelationManagers\UsersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserGroups::route('/'),
            'create' => Pages\CreateUserGroup::route('/create'),
            'view' => Pages\ViewUserGroup::route('/{record}'),
            'edit' => Pages\EditUserGroup::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}