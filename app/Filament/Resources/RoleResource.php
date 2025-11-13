<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource\RelationManagers;
use App\Models\Permission;
use App\Models\Role;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shield-check';
    }

    protected static ?string $navigationLabel = 'نقش‌ها';

    protected static ?string $modelLabel = 'نقش';

    protected static ?string $pluralModelLabel = 'نقش‌ها';

    public static function getNavigationGroup(): ?string
    {
        return 'تنظیمات سامانه';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Section::make('اطلاعات نقش')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('نام نقش')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                if ($state) {
                                    $set('slug', Str::slug($state));
                                }
                            })
                            ->validationMessages([
                                'required' => 'نام نقش الزامی است.',
                                'max' => 'نام نقش نباید بیشتر از 255 کاراکتر باشد.',
                            ]),

                        Forms\Components\TextInput::make('slug')
                            ->label('اسلاگ')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9_-]+$/')
                            ->helperText('فقط حروف انگلیسی کوچک، اعداد، خط تیره و آندرلاین')
                            ->validationMessages([
                                'required' => 'اسلاگ الزامی است.',
                                'unique' => 'این اسلاگ قبلاً ثبت شده است.',
                                'regex' => 'فرمت اسلاگ صحیح نیست. فقط از حروف انگلیسی کوچک، اعداد، خط تیره و آندرلاین استفاده کنید.',
                                'max' => 'اسلاگ نباید بیشتر از 255 کاراکتر باشد.',
                            ]),

                        Forms\Components\Select::make('guard_name')
                            ->label('Guard')
                            ->options([
                                'web' => 'Web (کاربران عادی)',
                                'api' => 'API (توکن)',
                            ])
                            ->default('web')
                            ->required()
                            ->helperText('تعیین نوع احراز هویت برای این نقش')
                            ->validationMessages([
                                'required' => 'انتخاب Guard الزامی است.',
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('توضیحات')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->validationMessages([
                                'max' => 'توضیحات نباید بیشتر از 500 کاراکتر باشد.',
                            ]),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('دسترسی‌ها')
                    ->description('دسترسی‌های مربوط به این نقش را انتخاب کنید')
                    ->schema(
                        self::getPermissionCheckboxLists()
                    )
                    ->columnSpanFull()
                    ->collapsed(fn ($operation) => $operation === 'create'),
            ]);
    }

    /**
     * ایجاد CheckboxList برای هر گروه دسترسی
     */
    protected static function getPermissionCheckboxLists(): array
    {
        $permissionsByGroup = Permission::orderBy('group')
            ->orderBy('name')
            ->get()
            ->groupBy('group');

        $checkboxLists = [];

        foreach ($permissionsByGroup as $group => $permissions) {
            // ایجاد یک نام یونیک برای هر CheckboxList
            $fieldName = 'permissions_' . $group;

            $checkboxLists[] = Forms\Components\CheckboxList::make($fieldName)
                ->label(self::getGroupLabel($group))
                ->relationship(
                    'permissions',
                    'name',
                    fn (Builder $query) => $query->where('group', $group)
                )
                ->options($permissions->pluck('name', 'id')->toArray())
                ->descriptions(
                    $permissions->mapWithKeys(fn ($permission) => [
                        $permission->id => $permission->description ?? ''
                    ])->toArray()
                )
                ->columns(2)
                ->gridDirection('row')
                ->searchable()
                ->bulkToggleable()
                ->columnSpanFull()
                ->live()
                ->dehydrated(false) // جلوگیری از ذخیره مستقیم
                ->afterStateUpdated(function ($state, callable $set, callable $get) use ($group, $fieldName) {
                    // جمع‌آوری تمام دسترسی‌های انتخاب شده از تمام گروه‌ها
                    $allPermissions = [];

                    foreach (Permission::all()->groupBy('group') as $grp => $perms) {
                        $groupFieldName = 'permissions_' . $grp;
                        $groupPermissions = $get($groupFieldName) ?? [];
                        $allPermissions = array_merge($allPermissions, $groupPermissions);
                    }

                    // ست کردن به فیلد اصلی permissions
                    $set('permissions', array_unique($allPermissions));
                })
                ->validationMessages([
                    'required' => 'انتخاب حداقل یک دسترسی برای گروه ' . self::getGroupLabel($group) . ' الزامی است.',
                ]);
        }

        // اضافه کردن فیلد مخفی برای ذخیره تمام دسترسی‌ها
        $checkboxLists[] = Forms\Components\Hidden::make('permissions')
            ->default([])
            ->dehydrateStateUsing(fn ($state) => $state);

        return $checkboxLists;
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
                    ->label('نام نقش')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => $record->slug),

                Tables\Columns\TextColumn::make('guard_name')
                    ->label('Guard')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'web' => 'primary',
                        'api' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('permissions_count')
                    ->label('تعداد دسترسی‌ها')
                    ->counts('permissions')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('تعداد کاربران')
                    ->counts('users')
                    ->sortable()
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('description')
                    ->label('توضیحات')
                    ->limit(50)
                    ->wrap()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاریخ ویرایش')
                    ->jalaliDateTime('Y/m/d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('guard_name')
                    ->label('Guard')
                    ->options([
                        'web' => 'Web',
                        'api' => 'API',
                    ]),

                Tables\Filters\Filter::make('has_permissions')
                    ->label('دارای دسترسی')
                    ->query(fn (Builder $query): Builder => $query->has('permissions')),

                Tables\Filters\Filter::make('has_users')
                    ->label('دارای کاربر')
                    ->query(fn (Builder $query): Builder => $query->has('users')),
            ])
            ->recordActions([
                Actions\ActionGroup::make([
                    Actions\ViewAction::make()
                        ->label('مشاهده'),
                    Actions\EditAction::make()
                        ->label('ویرایش'),
                    Actions\DeleteAction::make()
                        ->label('حذف')
                        ->requiresConfirmation()
                        ->modalHeading('حذف نقش')
                        ->modalDescription('آیا از حذف این نقش اطمینان دارید؟')
                        ->modalSubmitActionLabel('بله، حذف شود')
                        ->modalCancelActionLabel('انصراف'),
                ])
            ])
            ->toolbarActions([
                Actions\CreateAction::make()
                    ->label('نقش جدید'),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->label('حذف انتخاب شده‌ها')
                        ->requiresConfirmation()
                        ->modalHeading('حذف نقش‌های انتخاب شده')
                        ->modalDescription('آیا از حذف نقش‌های انتخاب شده اطمینان دارید؟')
                        ->modalSubmitActionLabel('بله، حذف شوند')
                        ->modalCancelActionLabel('انصراف'),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated([10, 25, 50, 100]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PermissionsRelationManager::class,
            RelationManagers\UsersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount(['permissions', 'users']);
    }

    /**
     * ترجمه نام گروه‌های دسترسی
     */
    protected static function getGroupLabel(string $group): string
    {
        $labels = [
            'users' => '👤 کاربران',
            'user_groups' => '👥 گروه‌های کاربری',
            'roles_permissions' => '🔐 نقش‌ها و دسترسی‌ها',
            'products' => '📦 محصولات',
            'product_categories' => '🏷️ دسته‌بندی محصولات',
            'vendors' => '🏪 فروشندگان',
            'orders' => '🛒 سفارشات',
            'transactions' => '💰 تراکنش‌ها',
            'posts' => '📝 مطالب',
            'post_categories' => '📂 دسته‌بندی مطالب',
            'comments' => '💬 نظرات',
            'reviews' => '⭐ نقد و بررسی‌ها',
            'tickets' => '🎫 تیکت‌ها',
            'coupons' => '🎁 کوپن‌های تخفیف',
            'marketing' => '🎯 بازاریابی',
            'reports' => '📊 گزارشات',
            'settings' => '⚙️ تنظیمات',
            'system' => '🔧 سیستم',
        ];

        return $labels[$group] ?? ucfirst(str_replace('_', ' ', $group));
    }
}
