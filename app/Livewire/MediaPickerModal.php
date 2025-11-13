<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Models\MediaContainer;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

class MediaPickerModal extends Component
{
    use WithFileUploads;

    public $pickerKey;
    public $isMultiple = true;
    public $collectionFilter = null;
    public $maxItems = null;
    public $acceptedFileTypes = [];
    public $canUpload = true;

    public $selectedMedia = [];
    public $search = '';
    public $selectedCollection = 'all';
    public $selectedMimeType = 'all';
    public $sortBy = 'latest';
    public $showFilters = false;

    public $uploadFiles = [];
    public $uploadCollection = 'gallery';
    public $showUploadForm = false;

    public $detailMediaId = null;

    protected $listeners = ['refreshMediaLibrary' => '$refresh'];

    public function mount($pickerKey, $isMultiple = true, $collection = null, $maxItems = null, $acceptedFileTypes = [], $canUpload = true, $initialState = null)
    {
        $this->pickerKey = $pickerKey;
        $this->isMultiple = $isMultiple;
        $this->collectionFilter = $collection;
        $this->maxItems = $maxItems;
        $this->acceptedFileTypes = $acceptedFileTypes ?: ['image/*'];
        $this->canUpload = $canUpload;

        if ($this->collectionFilter) {
            $this->selectedCollection = $this->collectionFilter;
            $this->uploadCollection = $this->collectionFilter;
        }

        if ($initialState) {
            // Decode JSON if needed
            if (is_string($initialState)) {
                $decoded = json_decode($initialState, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $initialState = $decoded;
                }
            }

            // Normalize
            if ($isMultiple && is_array($initialState)) {
                $this->selectedMedia = collect($initialState)
                    ->flatten()
                    ->filter(fn($id) => !empty($id) && is_numeric($id))
                    ->map(fn($id) => (int) $id)
                    ->unique()
                    ->values()
                    ->toArray();
            } elseif (!$isMultiple && !is_array($initialState)) {
                $this->selectedMedia = [$initialState];
            }
        }
    }

    public function toggleMediaSelection($mediaId)
    {
        $mediaId = (int) $mediaId;

        if ($this->isMultiple) {
            if (in_array($mediaId, $this->selectedMedia)) {
                $this->selectedMedia = array_values(array_diff($this->selectedMedia, [$mediaId]));
                if (empty($this->selectedMedia)) {
                    $this->detailMediaId = null;
                }
            } else {
                if ($this->maxItems && count($this->selectedMedia) >= $this->maxItems) {
                    Notification::make()
                        ->warning()
                        ->title('حداکثر ' . $this->maxItems . ' مورد مجاز است')
                        ->send();
                    return;
                }
                $this->selectedMedia[] = $mediaId;
            }
        } else {
            $this->selectedMedia = [$mediaId];
            $this->detailMediaId = $mediaId;
        }
    }

    public function toggleFilters()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function clearSelection()
    {
        $this->selectedMedia = [];
        $this->detailMediaId = null;
    }

    public function selectMedia()
    {
        if (empty($this->selectedMedia)) {
            Notification::make()
                ->warning()
                ->title('هیچ رسانه‌ای انتخاب نشده است')
                ->send();
            return;
        }

        // Ensure integers
        $selectedData = array_map('intval', $this->selectedMedia);
        $selectedData = $this->isMultiple ? $selectedData : $selectedData[0];

        // Dispatch event to parent component
        $this->dispatch('media-selected-' . $this->pickerKey, media: $selectedData);

        // Notify success
        Notification::make()
            ->success()
            ->title('رسانه با موفقیت انتخاب شد')
            ->send();

        // Close modal using Filament's built-in method
        $this->dispatch('close-modal', id: 'browse');
    }

    public function toggleUploadForm()
    {
        $this->showUploadForm = !$this->showUploadForm;
        $this->uploadFiles = [];
    }

    public function uploadMedia()
    {
        $this->validate([
            'uploadFiles.*' => 'required|file|max:102400',
        ]);

        $container = MediaContainer::getOrCreateContainer();
        $uploadedIds = [];

        foreach ($this->uploadFiles as $file) {
            $media = $container
                ->addMedia($file)
                ->toMediaCollection($this->uploadCollection);

            $uploadedIds[] = $media->id;
        }

        Notification::make()
            ->success()
            ->title('رسانه با موفقیت آپلود شد')
            ->body(count($uploadedIds) . ' فایل آپلود شد')
            ->send();

        $this->reset(['uploadFiles', 'showUploadForm']);

        if ($this->isMultiple) {
            foreach ($uploadedIds as $id) {
                if (!$this->maxItems || count($this->selectedMedia) < $this->maxItems) {
                    if (!in_array($id, $this->selectedMedia)) {
                        $this->selectedMedia[] = $id;
                    }
                }
            }
        } else {
            $this->selectedMedia = [$uploadedIds[0]];
            $this->detailMediaId = $uploadedIds[0];
        }

        $this->dispatch('refreshMediaLibrary');
    }

    public function deleteMedia($mediaId)
    {
        try {
            $media = Media::findOrFail($mediaId);
            $media->delete();

            $this->selectedMedia = array_values(array_diff($this->selectedMedia, [$mediaId]));

            if ($this->detailMediaId == $mediaId) {
                $this->detailMediaId = null;
            }

            Notification::make()
                ->success()
                ->title('رسانه با موفقیت حذف شد')
                ->send();

            $this->dispatch('refreshMediaLibrary');
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title('خطا در حذف رسانه')
                ->body($e->getMessage())
                ->send();
        }
    }

    public function getMediaItemsProperty(): Collection
    {
        $query = Media::query()
            ->where('collection_name', '!=', 'temp_upload')
            ->orderBy('created_at', $this->sortBy === 'latest' ? 'desc' : 'asc');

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
                        $q->where('mime_type', 'like', 'application/%');
                    });
                    break;
            }
        }

        return $query->get();
    }

    public function getCollectionsProperty(): Collection
    {
        return Media::query()
            ->where('collection_name', '!=', 'temp_upload')
            ->select('collection_name')
            ->distinct()
            ->orderBy('collection_name')
            ->pluck('collection_name', 'collection_name')
            ->prepend('همه مجموعه‌ها', 'all');
    }

    public function getDetailMediaProperty()
    {
        return $this->detailMediaId ? Media::find($this->detailMediaId) : null;
    }

    public function render()
    {
        return view('livewire.media-picker-modal', [
            'mediaItems' => $this->mediaItems,
            'collections' => $this->collections,
            'detailMedia' => $this->detailMedia,
        ]);
    }
}
