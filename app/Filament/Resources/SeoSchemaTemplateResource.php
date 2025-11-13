<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeoSchemaTemplateResource\Pages;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SeoSchemaTemplate;
use Filament\Forms\Components;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns;
use Filament\Actions;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Tables\Table;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;

class SeoSchemaTemplateResource extends Resource
{
    protected static ?string $model = SeoSchemaTemplate::class;



    protected static ?string $title = 'متادیتاهای سئو';

    protected static ?string $modelLabel = 'متادیتای سئو';

    protected static ?string $pluralModelLabel = 'متادیتاهای سئو';


    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت سئو';
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-rectangle-stack';
    }

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Grid::make(12)
                    ->columnSpan('full')
                    ->schema([
                        Group::make()
                            ->columnSpan(['default' => 12])
                            ->schema([
                                Section::make('جزئیات قالب شمای سئو')
                                    ->schema([
                                        Components\Select::make('metable_type')
                                            ->label('نوع مدل')
                                            ->required()
                                            ->options([
                                                Page::class => 'صفحه',
                                                Post::class => 'پست',
                                                PostCategory::class => 'دسته بندی پست',
                                                Product::class => 'محصول',
                                                ProductCategory::class => 'دسته بندی محصول',
                                            ])
                                            ->searchable()
                                            ->native(false)
                                            ->helperText('مدلی را انتخاب کنید که این شمای سئو به آن مرتبط است.')
                                            ->rules([
                                                function (?string $state, $get, $set) {
                                                    return function (string $attribute, $value, \Closure $fail) use ($state, $get, $set) {
                                                        $record = $get('record');
                                                        $query = SeoSchemaTemplate::where('metable_type', $value);

                                                        if ($record) {
                                                            $query->where('id', '!=', $record->id);
                                                        }

                                                        if ($query->exists()) {
                                                            $fail('شما قبلا اسکیما سئو این مدل را تعریف کرده اید.');
                                                        }
                                                    };
                                                },
                                            ]),
                                        Components\CodeEditor::make('schema_markup')
                                            ->label('شمای نشانه گذاری (JSON)')
                                            ->helperText('شمای نشانه گذاری JSON-LD معتبر را وارد کنید.')
                                            ->json()

                                            ->language(Language::Json)
                                            ->validationMessages(['json' => 'شمای نشانه گذاری باید فرمت JSON معتبر داشته باشد.'])
                                            ->extraAttributes(['style' => 'direction: ltr; text-align: left;'])
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Columns\TextColumn::make('metable_type')
                    ->label('نوع متا')
                    ->searchable(),
                Columns\TextColumn::make('created_at')
                    ->label('تاریخ ایجاد')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Columns\TextColumn::make('updated_at')
                    ->label('تاریخ بروزرسانی')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->label('ویرایش'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->label('حذف انتخاب شده ها'),
                ])
                    ->label('عملیات گروهی'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSeoSchemaTemplates::route('/'),
            'create' => Pages\CreateSeoSchemaTemplate::route('/create'),
            'edit' => Pages\EditSeoSchemaTemplate::route('/{record}/edit'),
        ];
    }
}
