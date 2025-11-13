<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermissionResource\Pages;
use App\Filament\Resources\PermissionResource\RelationManagers;
use App\Models\Permission;
use Filament\Forms;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Illuminate\Database\Eloquent\Builder;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-key';
    }

    protected static ?string $navigationLabel = 'دسترسی‌ها';

    protected static ?string $modelLabel = 'دسترسی';

    protected static ?string $pluralModelLabel = 'دسترسی‌ها';

    public static function getNavigationGroup(): ?string
    {
        return 'تنظیمات سامانه';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اطلاعات دسترسی')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('نام دسترسی')
                            ->required()
                            ->maxLength(255)
                            ->validationMessages([
                                'required' => 'نام دسترسی الزامی است.',
                            ]),

                        Forms\Components\TextInput::make('slug')
                            ->label('نامک')
                            ->required()
                            ->unique(table: Permission::class, ignoreRecord: true)
                            ->maxLength(255)
                            ->regex('/^[a-z0-9-]+$/')
                            ->helperText('فقط حروف انگلیسی کوچک، اعداد و خط تیره مجاز است')
                            ->validationMessages([
                                'required' => 'نامک الزامی است.',
                                'unique' => 'نامک قبلاً ثبت شده است.',
                                'regex' => 'فرمت نامک صحیح نیست.',
                            ]),

                        Forms\Components\Textarea::make('description')
                            ->label('توضیحات')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->rows(3),

                        Forms\Components\TextInput::make('group')
                            ->label('گروه')
                            ->maxLength(255)
                            ->helperText('گروه‌بندی دسترسی‌ها برای نمایش سازمان‌یافته'),

                        Forms\Components\Select::make('guard_name')
                            ->label('نام محافظ')
                            ->options([
                                'web' => 'وب',
                                'api' => 'اپی',
                            ])
                            ->default('web')
                            ->required()
                            ->validationMessages([
                                'required' => 'نام محافظ الزامی است.',
                            ]),
                    ])
                    ->columns(2),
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
                    ->label('نام دسترسی')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('group')
                    ->label('گروه')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('guard_name')
                    ->label('نام محافظ')
                    ->badge()
                    ->color('primary')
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
                Tables\Filters\SelectFilter::make('guard_name')
                    ->label('نام محافظ')
                    ->options([
                        'web' => 'وب',
                        'api' => 'اپی',
                    ]),

                Tables\Filters\SelectFilter::make('group')
                    ->label('گروه')
                    ->options(
                        Permission::distinct()->pluck('group', 'group')
                            ->filter(fn ($value) => !empty($value))
                            ->toArray()
                    ),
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
            'index' => Pages\ListPermissions::route('/'),
            'create' => Pages\CreatePermission::route('/create'),
            'view' => Pages\ViewPermission::route('/{record}'),
            'edit' => Pages\EditPermission::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
