@livewire('media-picker-modal', [
    'pickerKey' => $component->getId(),
    'isMultiple' => $component->isMultiple(),
    'collection' => $component->getCollection(),
    'maxItems' => $component->getMaxItems(),
    'acceptedFileTypes' => $component->getAcceptedFileTypes(),
    'canUpload' => $component->canUpload(),
    'initialState' => $component->getState(),
])
