<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Support\Facades\FilamentView;
use Illuminate\Support\Facades\Blade;
use Filament\View\PanelsRenderHook;

class FilamentRichEditorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register custom JavaScript for media button
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn (): string => Blade::render('@once
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        // Wait for Filament to load
                        if (window.FilamentTiptapEditors) {
                            registerMediaButton();
                        } else {
                            // Retry after a short delay
                            setTimeout(function() {
                                if (window.FilamentTiptapEditors) {
                                    registerMediaButton();
                                }
                            }, 500);
                        }
                    });

                    function registerMediaButton() {
                        if (!window.FilamentTiptapEditors?.buttons) return;

                        window.FilamentTiptapEditors.buttons.media = function(editor, options) {
                            return {
                                label: "افزودن تصویر",
                                icon: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>`,
                                isActive: () => false,
                                action: () => {
                                    // Get editor ID from the editor element
                                    const editorElement = editor.options.element;
                                    const formComponent = editorElement.closest("[wire\\\\:id]");
                                    const editorId = formComponent?.getAttribute("wire:id") || "editor";

                                    // Store editor instance for later use
                                    window.currentRichEditor = editor;

                                    // Dispatch event to open modal
                                    window.dispatchEvent(new CustomEvent("open-rich-editor-media-modal", {
                                        detail: { editorId: editorId }
                                    }));
                                }
                            };
                        };

                        console.log("Media button registered for Filament RichEditor");
                    }

                    // Listen for media insertion
                    window.addEventListener("media-inserted", function(event) {
                        if (!window.currentRichEditor || !event.detail?.media) return;

                        const editor = window.currentRichEditor;
                        const mediaItems = Array.isArray(event.detail.media)
                            ? event.detail.media
                            : [event.detail.media];

                        // Insert each media item
                        mediaItems.forEach(media => {
                            if (media.url) {
                                editor.chain()
                                    .focus()
                                    .setImage({
                                        src: media.url,
                                        alt: media.alt || media.name || ""
                                    })
                                    .run();
                            }
                        });
                    });
                </script>
            @endonce')
        );

        // Register styles for better button appearance
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): string => '<style>
                .fi-fo-rich-editor [data-toolbar-button="media"] {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                }
                .fi-fo-rich-editor [data-toolbar-button="media"] svg {
                    width: 1.25rem;
                    height: 1.25rem;
                }
            </style>'
        );
    }
}
