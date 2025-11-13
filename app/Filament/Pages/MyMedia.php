<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Models\MediaContainer;
use Filament\Forms\Set;

class MyMedia extends Page
{
    protected static ?string $navigationLabel = 'گالری رسانه';
    protected static ?string $title = 'گالری رسانه';
    protected string $view = 'filament.pages.my-media';

    public $search = '';
    public $selectedCollection = 'all';
    public $selectedMimeType = 'all';

    public static function getNavigationGroup(): ?string
    {
        return 'مدیریت محتوا';
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-photo';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upload')
                ->label('آپلود رسانه')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('primary')
                ->modalWidth('2xl')
                ->form([
                    Select::make('collection_name')
                        ->label('مجموعه')
                        ->options(function () {
                            $collections = Media::query()
                                ->select('collection_name')
                                ->distinct()
                                ->pluck('collection_name', 'collection_name')
                                ->toArray();

                            return array_merge(['gallery' => 'گالری', 'default' => 'پیش‌فرض'], $collections);
                        })
                        ->default('gallery')
                        ->searchable()
                        ->createOptionForm([
                            TextInput::make('name')
                                ->label('نام مجموعه جدید')
                                ->required()
                                ->rules(['alpha_dash'])
                                ->helperText('فقط از حروف انگلیسی کوچک، اعداد، خط تیره و زیرخط استفاده کنید'),
                        ])
                        ->createOptionUsing(fn (array $data): string => strtolower($data['name']))
                        ->required()
                        ->columnSpanFull(),

                    SpatieMediaLibraryFileUpload::make('files')
                        ->label('فایل‌ها')
                        ->multiple()
                        ->maxFiles(20)
                        ->maxSize(102400)
                        ->disk('public')
                        ->collection('temp_upload') // Use temp collection
                        ->responsiveImages()
                        ->downloadable()
                        ->openable()
                        ->previewable()
                        ->reorderable()
                        ->preserveFilenames()
                        ->model(fn() => MediaContainer::getOrCreateContainer()) // Fresh instance each time
                        ->visibility('public')
                        ->hint('حداکثر 20 فایل، هر کدام 100 مگابایت')
                        ->helperText('فرمت‌های پشتیبانی شده: تصاویر، ویدیو، صوت، اسناد')
                        ->acceptedFileTypes([
                            'image/*',
                            'video/*',
                            'audio/*',
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        ])
                        ->columnSpanFull()
                        ->required(),

                    TextInput::make('custom_name')
                        ->label('نام سفارشی (اختیاری)')
                        ->helperText('برای استفاده از نام اصلی فایل، خالی بگذارید')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Textarea::make('description')
                        ->label('توضیحات')
                        ->rows(3)
                        ->maxLength(500)
                        ->columnSpanFull(),
                ])
                ->action(function (array $data): void {
                    $container = MediaContainer::getOrCreateContainer();
                    $targetCollection = $data['collection_name'] ?? 'gallery';

                    // Get recently uploaded files from temp collection
                    $tempMedia = $container->getMedia('temp_upload')
                        ->filter(function ($media) {
                            return $media->created_at->greaterThan(now()->subSeconds(60));
                        });

                    $count = 0;
                    foreach ($tempMedia as $media) {
                        // Move to target collection
                        $media->collection_name = $targetCollection;

                        if (!empty($data['description'])) {
                            $media->setCustomProperty('description', $data['description']);
                        }

                        if (!empty($data['custom_name']) && $tempMedia->count() === 1) {
                            $media->name = $data['custom_name'];
                        }

                        $media->save();
                        $count++;
                    }

                    Notification::make()
                        ->title('رسانه با موفقیت آپلود شد')
                        ->body($count . ' فایل آپلود شد')
                        ->success()
                        ->send();

                    $this->dispatch('refreshGallery');
                })
                ->modalHeading('آپلود رسانه جدید')
                ->modalSubmitActionLabel('آپلود')
                ->modalCancelActionLabel('لغو'),

            Action::make('refresh')
                ->label('بروزرسانی')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(fn () => $this->dispatch('refreshGallery')),
        ];
    }

    public function viewMediaAction(): Action
    {
        return Action::make('viewMediaAction')
            ->label('مشاهده جزئیات')
            ->modalWidth('4xl')
            ->modalHeading('جزئیات رسانه')
            ->fillForm(function (array $arguments): array {
                $media = Media::find($arguments['mediaId']);
                if (!$media) return [];

                return [
                    'mediaId' => $media->id,
                ];
            })
            ->form([
                ViewField::make('mediaId')
                    ->view('filament.forms.components.media-preview-modal')
                    ->columnSpanFull(),
            ])
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('بستن');
    }

    public function viewMedia(int $mediaId): void
    {
        $this->mountAction('viewMediaAction', [
            'mediaId' => $mediaId,
        ]);
    }

    public function getMediaItems()
    {
        $query = Media::query()
            ->where('collection_name', '!=', 'temp_upload') // Exclude temp uploads
            ->latest();

        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('file_name', 'like', "%{$this->search}%");
            });
        }

        if ($this->selectedCollection !== 'all') {
            $query->where('collection_name', $this->selectedCollection);
        }

        if ($this->selectedMimeType !== 'all') {
            switch ($this->selectedMimeType) {
                case 'image':
                    $query->where('mime_type', 'like', 'image/%');
                    break;
                case 'video':
                    $query->where('mime_type', 'like', 'video/%');
                    break;
                case 'audio':
                    $query->where('mime_type', 'like', 'audio/%');
                    break;
                case 'document':
                    $query->where(function ($q) {
                        $q->where('mime_type', 'like', 'application/pdf')
                          ->orWhere('mime_type', 'like', 'application/msword')
                          ->orWhere('mime_type', 'like', 'application/vnd.%');
                    });
                    break;
            }
        }

        return $query->get();
    }

    public function getCollections()
    {
        return Media::query()
            ->where('collection_name', '!=', 'temp_upload')
            ->select('collection_name')
            ->distinct()
            ->orderBy('collection_name')
            ->pluck('collection_name', 'collection_name')
            ->prepend('همه مجموعه‌ها', 'all');
    }

    public function getMimeTypes()
    {
        return [
            'all' => 'همه انواع',
            'image' => 'تصاویر',
            'video' => 'ویدیوها',
            'audio' => 'صوت',
            'document' => 'اسناد',
        ];
    }

    public function deleteMedia(int $mediaId): void
    {
        try {
            $media = Media::findOrFail($mediaId);
            $media->delete();

            Notification::make()
                ->title('رسانه با موفقیت حذف شد')
                ->success()
                ->send();

            $this->dispatch('refreshGallery');
        } catch (\Exception $e) {
            Notification::make()
                ->title('خطا در حذف رسانه')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function downloadMedia(int $mediaId): mixed
    {
        $media = Media::findOrFail($mediaId);
        return response()->download($media->getPath(), $media->file_name);
    }

    public function editMedia(int $mediaId): void
    {
        $media = Media::findOrFail($mediaId);

        $this->mountAction('editMediaAction', [
            'media' => $media,
        ]);
    }

    protected function getActions(): array
    {
        return [
            $this->editMediaAction(),
            $this->viewMediaAction(),
        ];
    }

    public function editMediaAction(): Action
    {
        return Action::make('editMediaAction')
            ->label('ویرایش رسانه')
            ->modalHeading('ویرایش جزئیات رسانه')
            ->modalWidth('lg')
            ->fillForm(function (array $arguments): array {
                $media = $arguments['media'];
                return [
                    'name' => $media->name,
                    'collection_name' => $media->collection_name,
                    'description' => $media->getCustomProperty('description', ''),
                    'alt_text' => $media->getCustomProperty('alt_text', ''),
                ];
            })
            ->form([
                TextInput::make('name')
                    ->label('نام')
                    ->required()
                    ->maxLength(255),

                Select::make('collection_name')
                    ->label('مجموعه')
                    ->options(function () {
                        return Media::query()
                            ->where('collection_name', '!=', 'temp_upload')
                            ->select('collection_name')
                            ->distinct()
                            ->pluck('collection_name', 'collection_name')
                            ->toArray();
                    })
                    ->required()
                    ->searchable(),

                TextInput::make('alt_text')
                    ->label('متن جایگزین (برای تصاویر)')
                    ->maxLength(255)
                    ->helperText('برای بهبود سئو و دسترسی‌پذیری'),

                Textarea::make('description')
                    ->label('توضیحات')
                    ->rows(3)
                    ->maxLength(500),
            ])
            ->action(function (array $arguments, array $data): void {
                $media = $arguments['media'];

                $media->name = $data['name'];
                $media->collection_name = $data['collection_name'];

                if (!empty($data['description'])) {
                    $media->setCustomProperty('description', $data['description']);
                }

                if (!empty($data['alt_text'])) {
                    $media->setCustomProperty('alt_text', $data['alt_text']);
                }

                $media->save();

                Notification::make()
                    ->title('رسانه با موفقیت بروزرسانی شد')
                    ->success()
                    ->send();

                $this->dispatch('refreshGallery');
            })
            ->modalSubmitActionLabel('ذخیره')
            ->modalCancelActionLabel('لغو');
    }
}
