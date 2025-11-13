@php
    $editorId = 'rich-editor-media-' . uniqid();
@endphp

<div
    x-data="{
        editorId: '{{ $editorId }}',

        init() {
            window.addEventListener('media-selected-{{ $editorId }}', (event) => {
                this.handleMediaSelection(event.detail);
            });
        },

        handleMediaSelection(detail) {
            if (!detail || !detail.media) return;

            const mediaIds = Array.isArray(detail.media) ? detail.media : [detail.media];
            this.fetchAndInsertMedia(mediaIds);
        },

        async fetchAndInsertMedia(mediaIds) {
            try {
                const response = await fetch('/api/media/by-ids', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                    },
                    body: JSON.stringify({ ids: mediaIds })
                });

                if (!response.ok) {
                    throw new Error('API request failed: ' + response.status);
                }

                const data = await response.json();
                this.insertImages(data.media);
            } catch (error) {
                console.error('Error:', error);
                // Show error notification
                alert('خطا در بارگذاری تصاویر. لطفا دوباره تلاش کنید.');
            }
        },

        insertImages(mediaItems) {
            const editor = this.findEditor();
            if (!editor) {
                console.warn('Editor not found');
                return;
            }

            mediaItems.forEach(media => {
                editor.chain().focus().setImage({
                    src: media.url,
                    alt: media.file_name || '',
                    title: media.file_name || ''
                }).run();
            });
        },

        findEditor() {
            if (window.currentRichEditor) {
                return window.currentRichEditor;
            }

            const editors = document.querySelectorAll('.ProseMirror');
            for (const el of editors) {
                if (el.editor) {
                    return el.editor;
                }
            }

            return null;
        }
    }"
>
    @livewire('media-picker-modal', [
        'pickerKey' => $editorId,
        'isMultiple' => true,
        'collection' => 'editor-media',
        'maxItems' => 10,
        'acceptedFileTypes' => ['image/*'],
        'canUpload' => true,
        'initialState' => null,
    ])
</div>

@once
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('modal-opened', function(event) {
            if (event.detail && event.detail.id && event.detail.id.includes('mediaPicker')) {
                const editors = document.querySelectorAll('.ProseMirror');
                for (const el of editors) {
                    if (el.classList.contains('ProseMirror-focused') && el.editor) {
                        window.currentRichEditor = el.editor;
                        break;
                    }
                }

                if (!window.currentRichEditor && editors.length > 0) {
                    for (const el of editors) {
                        if (el.editor) {
                            window.currentRichEditor = el.editor;
                            break;
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
@endonce
