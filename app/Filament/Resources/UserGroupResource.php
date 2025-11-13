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
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Support\RawJs;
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

                Grid::make(12)
                    ->columnSpan('full')
                    ->schema([




                        // Left Column (8/12) - Main Content
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 8])
                            ->schema([
                                Section::make('اطلاعات گروه')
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
                                            ->options(function () {
                                                // گزینه‌های پیش‌فرض
                                                $defaultOptions = [
                                                    'simple' => 'کاربران عادی',
                                                    'installment_eligible' => 'اجازه اقساط',
                                                    'wholesale' => 'عمده فروش',
                                                    'vip' => 'ویژه',
                                                ];

                                                // گزینه‌های سفارشی از Cache
                                                $customOptions = cache()->get('user_group_custom_types', []);

                                                // ترکیب هر دو
                                                return array_merge($defaultOptions, $customOptions);
                                            })
                                            ->native(false)
                                            ->searchable()
                                            ->createOptionForm([
                                                Forms\Components\TextInput::make('value')
                                                    ->label('کلید انگلیسی')
                                                    ->required()
                                                    ->helperText('مثال: premium_customer')
                                                    ->regex('/^[a-z0-9_-]+$/')
                                                    ->validationMessages([
                                                        'regex' => 'فقط حروف انگلیسی کوچک، اعداد، خط تیره و آندرلاین مجاز است.',
                                                    ]),

                                                Forms\Components\TextInput::make('label')
                                                    ->label('نام فارسی')
                                                    ->required()
                                                    ->helperText('مثال: مشتری ویژه'),
                                            ])
                                            ->createOptionUsing(function (array $data): string {
                                                // دریافت گزینه‌های سفارشی فعلی
                                                $customOptions = cache()->get('user_group_custom_types', []);

                                                // افزودن گزینه جدید
                                                $customOptions[$data['value']] = $data['label'];

                                                // ذخیره در Cache (برای همیشه)
                                                cache()->forever('user_group_custom_types', $customOptions);

                                                // بازگشت value برای Select
                                                return $data['value'];
                                            })
                                            ->helperText('نوع گروه کاربری - می‌توانید گزینه جدید اضافه کنید'),


                                    ]),

                            ]),
                        Group::make()
                            ->columnSpan(['default' => 12, 'md' => 4])
                            ->schema([
                                Section::make('جزییات گروه')
                                    ->schema([

                                        Forms\Components\Toggle::make('installment_enabled')
                                            ->label('فعال‌سازی اقساط')
                                            ->helperText('امکان خرید اقساطی برای اعضا')
                                            ->inline(false),

                                        Forms\Components\TextInput::make('credit_limit')
                                            ->label('سقف اعتبار')
                                            ->numeric()
                                            ->mask(RawJs::make('$money($input)'))
                                            ->stripCharacters(',')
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
                                        Forms\Components\KeyValue::make('settings')
                                            ->label('تنظیمات سفارشی')
                                            ->keyLabel('کلید')
                                            ->valueLabel('مقدار')
                                            ->reorderable()
                                            ->columnSpanFull()
                                            ->helperText('پیکربندی‌های اضافی برای این گروه'),
                                    ])
                            ]),


                    ]),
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
                    ->color(fn(string $state): string => match ($state) {
                        'installment_eligible' => 'info',
                        'wholesale' => 'warning',
                        'vip' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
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
            'edit' => Pages\EditUserGroup::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
