<?php

namespace App\Filament\Resources\RoleResource\RelationManagers;

use App\Models\Permission;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;

class PermissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'permissions';

    protected static ?string $title = 'دسترسی‌ها';

    protected static ?string $modelLabel = 'دسترسی';

    protected static ?string $pluralModelLabel = 'دسترسی‌ها';

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('نام دسترسی')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('slug')
                    ->label('نامک')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('توضیحات')
                    ->maxLength(65535),

                Forms\Components\TextInput::make('group')
                    ->label('گروه')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('نام دسترسی')
                    ->searchable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('نامک')
                    ->searchable(),

                Tables\Columns\TextColumn::make('group')
                    ->label('گروه')
                    ->badge()
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->label('گروه')
                    ->options(Permission::distinct()->pluck('group', 'group')->toArray()),
            ])
            ->headerActions([
                Actions\AttachAction::make()
                    ->label('افزودن دسترسی'),
            ])
            ->actions([
                Actions\DetachAction::make()
                    ->label('حذف')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DetachBulkAction::make()
                        ->label('حذف انتخاب شده‌ها')
                        ->requiresConfirmation(),
                ]),
            ]);
    }
}
