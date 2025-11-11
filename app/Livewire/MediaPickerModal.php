<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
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

    // State
    public $selectedMedia = [];
    public $search = '';
    public $selectedCollection = 'all';
    public $selectedMimeType = 'all';
    public $sortBy = 'latest';
    public $viewMode = 'grid'; // grid or list

    // Upload
    public $uploadFiles = [];
    public $uploadCollection = 'gallery';
    public $showUploadForm = false;

    // Detail sidebar
    public $showDetailSidebar = false;
    public $detailMediaId = null;
    public $editingMedia = null;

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
            $this->selectedMedia = $isMultiple && is_array($initialState)
                ? $initialState
                : (!$isMultiple && !is_array($initialState) ? [$initialState] : []);
        }
    }

    public function toggleMediaSelection($mediaId)
    {
        if ($this->isMultiple) {
            if (in_array($mediaId, $this->selectedMedia)) {
                $this->selectedMedia = array_values(array_diff($this->selectedMedia, [$mediaId]));
            } else {
                if ($this->maxItems && count($this->selectedMedia) >= $this->maxItems) {
                    Notification::make()
                        ->warning()
                        ->title('Maximum ' . $this->maxItems . ' items allowed')
                        ->send();
                    return;
                }
                $this->selectedMedia[] = $mediaId;
            }
        } else {
            $this->selectedMedia = [$mediaId];
            $this->selectMedia();
        }
    }

    public function removeSelection($mediaId)
    {
        $this->selectedMedia = array_values(array_diff($this->selectedMedia, [$mediaId]));
    }

    public function clearSelection()
    {
        $this->selectedMedia = [];
    }

    public function selectMedia()
    {
        if (empty($this->selectedMedia)) {
            Notification::make()
                ->warning()
                ->title('No media selected')
                ->send();
            return;
        }

        $selectedData = $this->isMultiple ? $this->selectedMedia : $this->selectedMedia[0];

        Notification::make()
            ->success()
            ->title('Media selected successfully')
            ->send();

        $this->dispatch('media-selected-' . $this->pickerKey, media: $selectedData);
        $this->reset(['selectedMedia', 'search', 'showDetailSidebar', 'detailMediaId']);
    }

    public function toggleUploadForm()
    {
        $this->showUploadForm = !$this->showUploadForm;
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
            ->title('Media uploaded successfully')
            ->send();

        $this->reset(['uploadFiles', 'showUploadForm']);

        // Auto-select uploaded media
        if ($this->isMultiple) {
            foreach ($uploadedIds as $id) {
                if (!$this->maxItems || count($this->selectedMedia) < $this->maxItems) {
                    $this->selectedMedia[] = $id;
                }
            }
        } else {
            $this->selectedMedia = [$uploadedIds[0]];
            $this->selectMedia();
        }
    }

    public function showMediaDetail($mediaId)
    {
        $this->detailMediaId = $mediaId;
        $this->editingMedia = Media::find($mediaId);
        $this->showDetailSidebar = true;
    }

    public function closeDetailSidebar()
    {
        $this->showDetailSidebar = false;
        $this->detailMediaId = null;
        $this->editingMedia = null;
    }

    public function updateMediaDetails()
    {
        if (!$this->editingMedia) {
            return;
        }

        $this->validate([
            'editingMedia.name' => 'required|max:255',
        ]);

        $media = Media::find($this->editingMedia->id);
        $media->name = $this->editingMedia->name;

        if (isset($this->editingMedia->custom_properties['alt'])) {
            $media->setCustomProperty('alt', $this->editingMedia->custom_properties['alt']);
        }

        if (isset($this->editingMedia->custom_properties['description'])) {
            $media->setCustomProperty('description', $this->editingMedia->custom_properties['description']);
        }

        $media->save();

        Notification::make()
            ->success()
            ->title('Media updated successfully')
            ->send();

        $this->closeDetailSidebar();
    }

    public function getMediaItemsProperty(): Collection
    {
        $query = Media::query()->orderBy('created_at', $this->sortBy === 'latest' ? 'desc' : 'asc');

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
            ->select('collection_name')
            ->distinct()
            ->orderBy('collection_name')
            ->pluck('collection_name', 'collection_name')
            ->prepend('All Collections', 'all');
    }

    public function render()
    {
        return view('livewire.media-picker-modal', [
            'mediaItems' => $this->mediaItems,
            'collections' => $this->collections,
        ]);
    }
}
