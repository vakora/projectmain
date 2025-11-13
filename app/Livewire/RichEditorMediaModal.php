<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Models\MediaContainer;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

class RichEditorMediaModal extends Component
{
    use WithFileUploads;

    public $editorId;
    public $collection = 'editor-media';
    public $acceptedFileTypes = ['image/*'];

    public $selectedMedia = [];
    public $search = '';
    public $selectedCollection = 'all';
    public $selectedMimeType = 'image'; // Default to images for editor
    public $sortBy = 'latest';
    public $showFilters = false;
    public $isOpen = false;

    public $uploadFiles = [];
    public $uploadCollection = 'editor-media';
    public $showUploadForm = false;

    protected $listeners = [
        'refreshMediaLibrary' => '$refresh',
        'open-rich-editor-media-modal' => 'openModal',
    ];

    public function mount($editorId, $collection = 'editor-media', $acceptedFileTypes = ['image/*'])
    {
        $this->editorId = $editorId;
        $this->collection = $collection;
        $this->acceptedFileTypes = $acceptedFileTypes;
        $this->uploadCollection = $collection;
        $this->selectedCollection = $collection;
    }

    public function openModal($data = null)
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->reset(['selectedMedia', 'search', 'showUploadForm', 'uploadFiles']);
    }

    public function toggleMediaSelection($mediaId)
    {
        $mediaId = (int) $mediaId;

        if (in_array($mediaId, $this->selectedMedia)) {
            $this->selectedMedia = array_values(array_diff($this->selectedMedia, [$mediaId]));
        } else {
            $this->selectedMedia[] = $mediaId;
        }
    }

    public function toggleFilters()
    {
        $this->showFilters = !$this->showFilters;
    }

    public function clearSelection()
    {
        $this->selectedMedia = [];
    }

    public function insertMedia()
    {
        if (empty($this->selectedMedia)) {
            Notification::make()
                ->warning()
                ->title('هیچ رسانه‌ای انتخاب نشده است')
                ->send();
            return;
        }

        // Get selected media details
        $mediaItems = Media::whereIn('id', $this->selectedMedia)->get();

        $mediaData = $mediaItems->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->name,
                'alt' => $media->getCustomProperty('alt', $media->name),
            ];
        })->toArray();

        // Dispatch event to editor
        $this->dispatch('media-inserted-' . $this->editorId, media: $mediaData);

        Notification::make()
            ->success()
            ->title('رسانه با موفقیت اضافه شد')
            ->send();

        $this->closeModal();
    }

    public function toggleUploadForm()
    {
        $this->showUploadForm = !$this->showUploadForm;
        $this->uploadFiles = [];
    }

    public function uploadMedia()
    {
        $this->validate([
            'uploadFiles.*' => 'required|file|mimes:jpg,jpeg,png,gif,webp|max:10240',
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

        // Auto-select uploaded media
        $this->selectedMedia = array_merge($this->selectedMedia, $uploadedIds);

        $this->dispatch('refreshMediaLibrary');
    }

    public function deleteMedia($mediaId)
    {
        try {
            $media = Media::findOrFail($mediaId);
            $media->delete();

            $this->selectedMedia = array_values(array_diff($this->selectedMedia, [$mediaId]));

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
            ->where('mime_type', 'like', 'image/%') // Only images for editor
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

        return $query->get();
    }

    public function getCollectionsProperty(): Collection
    {
        return Media::query()
            ->where('collection_name', '!=', 'temp_upload')
            ->where('mime_type', 'like', 'image/%')
            ->select('collection_name')
            ->distinct()
            ->orderBy('collection_name')
            ->pluck('collection_name', 'collection_name')
            ->prepend('همه مجموعه‌ها', 'all');
    }

    public function render()
    {
        return view('livewire.rich-editor-media-modal', [
            'mediaItems' => $this->mediaItems,
            'collections' => $this->collections,
        ]);
    }
}
