<?php

declare(strict_types=1);

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;

use Filament\Tables\Table;

class GroupsRelationManager extends RelationManager
{
    protected static string $relationship = 'groups';

    protected static ?string $title = 'گروه‌های کاربری';

    protected static ?string $modelLabel = 'گروه';

    protected static ?string $pluralModelLabel = 'گروه‌های کاربری';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('name')
                    ->label('نام گروه')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('توضیحات')
                    ->columnSpanFull(),

                Select::make('type')
                    ->label('نوع گروه')
                    ->options([
                        'installment_eligible' => 'واجد شرایط اقساط',
                        'wholesale' => 'عمده‌فروشی',
                        'vip' => 'کاربر ویژه',
                        'default' => 'عادی',
                    ])
                    ->default('default')
                    ->native(false),

                Toggle::make('installment_enabled')
                    ->label('اقساط فعال')
                    ->helperText('آیا اعضای این گروه می‌توانند از تسهیلات اقساطی استفاده کنند؟')
                    ->inline(false),

                TextInput::make('credit_limit')
                    ->label('سقف اعتبار')
                    ->numeric()
                    ->minValue(0)
                    ->suffix('ریال'),

                TextInput::make('discount_percentage')
                    ->label('درصد تخفیف')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->suffix('%'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label('نام گروه')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('نوع')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'installment_eligible' => 'اقساطی',
                        'wholesale' => 'عمده',
                        'vip' => 'ویژه',
                        default => 'عادی',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'vip' => 'warning',
                        'installment_eligible' => 'info',
                        'wholesale' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),

                IconColumn::make('installment_enabled')
                    ->label('اقساط فعال')
                    ->boolean(),

                TextColumn::make('credit_limit')
                    ->label('سقف اعتبار')
                    ->money('IRR')
                    ->placeholder('نامحدود'),

                TextColumn::make('discount_percentage')
                    ->label('تخفیف')
                    ->suffix('%')
                    ->placeholder('0'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('نوع گروه')
                    ->options([
                        'installment_eligible' => 'واجد شرایط اقساط',
                        'wholesale' => 'عمده‌فروشی',
                        'vip' => 'کاربر ویژه',
                        'default' => 'عادی',
                    ])
                    ->native(false),

                Tables\Filters\TernaryFilter::make('installment_enabled')
                    ->label('اقساط فعال'),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('افزودن گروه موجود'),
                CreateAction::make()
                    ->label('ایجاد گروه جدید'),
            ])
            ->actions([
                EditAction::make(),
                DetachAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
