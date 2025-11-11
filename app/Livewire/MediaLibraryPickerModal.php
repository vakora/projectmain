<?php

namespace App\Livewire;

use Closure;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaLibraryPickerModal extends Component implements HasTable, HasForms
{
    use InteractsWithTable;
    use InteractsWithForms;

    public string $statePath;
    public bool $isMultiple;
    public ?Closure $modifyQueryUsing = null;
    public array $selectedMediaUuids = []; // ردیابی انتخاب‌ها در مودال

    public function mount(string $statePath, bool $isMultiple = false, ?Closure $modifyQueryUsing = null)
    {
        $this->statePath = $statePath;
        $this->isMultiple = $isMultiple;
        // $this->modifyQueryUsing = $modifyQueryUsing; // ذخیره closure
        // در صورت نیاز، انتخاب‌های موجود را بارگذاری کنید، اما کامپوننت اصلی state را مدیریت می‌کند
    }

    public function render()
    {
        return view('livewire.media-library-picker-modal');
    }

    public function table(Table $table): Table
    {
        $mediaClass = config('media-library.media_model', Media::class);
        $query = $mediaClass::query()->where([
            ['model_type', '=', Auth::user()::class],
            ['model_id', '=', Auth::id()],
        ]);

        // اعمال closure اصلاح‌کننده در صورت وجود
        if ($this->modifyQueryUsing instanceof Closure) {
            $query = ($this->modifyQueryUsing)($query) ?? $query;
        }

        return $table
            ->query($query)
            ->columns([
                ImageColumn::make('file_name')
                    ->label('پیش‌نمایش')
                    ->disk(fn (Media $record) => $record->disk)
                    ->conversion('thumbnail')
                    ->height(40)
                    ->square(),
                TextColumn::make('name')
                    ->label('نام')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('file_name')
                    ->label('نام فایل')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('تاریخ')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('select')
                    ->label('انتخاب')
                    ->icon('heroicon-o-check-circle')
                    // AlpineJS click handler برای تغییر وضعیت انتخاب
                    ->extraAttributes(fn (Media $record) => [
                        'x-on:click' => '$wire.toggleSelection(\'' . $record->uuid . '\')',
                        ':class' => '$wire.selectedMediaUuids.includes(\'' . $record->uuid . '\') ? \'bg-primary-500 text-white\' : \'\'', // هایلایت انتخاب شده
                    ])
                    ->button()
                    ->color('primary'), // رنگ پیش‌فرض
                // ->color(fn (Media $record) => in_array($record->uuid, $this->selectedMediaUuids) ? 'success' : 'primary'), // تغییر رنگ در صورت انتخاب
            ])
            ->selectable(false); // غیرفعال کردن انتخاب پیش‌فرض سطر در صورت استفاده از دکمه‌های سفارشی
    }

    #[Livewire\Attributes\On('resetModalSelection')]
    public function resetModalSelection(): void
    {
        $this->selectedMediaUuids = [];
    }

    public function toggleSelection(string $uuid): void
    {
        if ($this->isMultiple) {
            if (in_array($uuid, $this->selectedMediaUuids)) {
                $this->selectedMediaUuids = array_filter($this->selectedMediaUuids, fn ($item) => $item !== $uuid);
            } else {
                $this->selectedMediaUuids[] = $uuid;
            }
        } else {
            // انتخاب تکی: ارسال فوری و بستن
            $this->dispatch('mediaSelected', statePath: $this->statePath, mediaUuid: $uuid, isMultiple: false);
            // در صورت نیاز، مودال را از طریق JS ببندید اگر dispatch به درستی listener های والد را برای بستن فعال نکند
            // $this->dispatch('close-modal', id: '...modal-id...'); // شناسه مودال را در صورت نیاز تنظیم کنید
        }

        // برای انتخاب‌های چندگانه، والد را تنها زمانی به‌روزرسانی کنید که کاربر دکمه تایید را کلیک کند (به view اضافه شده)
        // یا در صورتی که می‌خواهید انتخاب‌ها یکی یکی اضافه شوند، فوراً dispatch کنید
        if (!$this->isMultiple) {
            $this->resetModalSelection(); // بازنشانی وضعیت داخلی پس از انتخاب تکی
        }
    }

    public function confirmSelection(): void
    {
        if (!$this->isMultiple) return; // فقط برای انتخاب چندگانه نیاز است

        foreach ($this->selectedMediaUuids as $uuid) {
            $this->dispatch('mediaSelected', statePath: $this->statePath, mediaUuid: $uuid, isMultiple: true);
        }
        $this->resetModalSelection(); // بازنشانی پس از تایید

        // بستن مودال - نیاز به دانستن شناسه مودال از اکشن والد دارد
        // ممکن است نیاز باشید این شناسه را در mount ارسال کنید یا از یک رویداد عمومی استفاده کنید
        // $this->dispatch('close-modal', id: '...modal-id...');
    }
}
