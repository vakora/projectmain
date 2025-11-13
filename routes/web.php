<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['web', 'auth'])->prefix('admin/media')->group(function () {

    // Get Media List
    Route::get('/', function (Request $request) {
        $validator = Validator::make($request->all(), [
            'page' => 'integer|min:1',
            'per_page' => 'integer|min:1|max:100',
            'search' => 'nullable|string|max:255',
            'type' => 'nullable|string|in:image,video,document,pdf',
            'collection' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = Media::query()->latest();

        // Filter by search
        if ($search = $request->input('search')) {
            $query->where('file_name', 'like', "%{$search}%");
        }

        // Filter by type
        if ($type = $request->input('type')) {
            $query->where(function ($q) use ($type) {
                match ($type) {
                    'image' => $q->where('mime_type', 'like', 'image/%'),
                    'video' => $q->where('mime_type', 'like', 'video/%'),
                    'pdf' => $q->where('mime_type', 'application/pdf'),
                    'document' => $q->whereIn('mime_type', [
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ]),
                    default => $q,
                };
            });
        }

        // Filter by collection
        if ($collection = $request->input('collection')) {
            $query->where('collection_name', $collection);
        }

        $perPage = $request->input('per_page', 24);
        $media = $query->paginate($perPage);

        return response()->json($media);
    });

    // Upload Media
    Route::post('/upload', function (Request $request) {
        $validator = Validator::make($request->all(), [
            'files' => 'required|array|min:1',
            'files.*' => 'required|file|max:10240', // 10MB max
            'collection' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $collection = $request->input('collection', 'default');
        $uploadedMedia = [];

        foreach ($request->file('files') as $file) {
            try {
                $media = $user->addMedia($file)
                    ->toMediaCollection($collection);

                $uploadedMedia[] = $media;
            } catch (\Exception $e) {
                \Log::error('Media upload failed', [
                    'error' => $e->getMessage(),
                    'file' => $file->getClientOriginalName(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Files uploaded successfully',
            'count' => count($uploadedMedia),
            'media' => $uploadedMedia,
        ]);
    });
});


Route::post('/api/media/by-ids', function () {
    $ids = request()->input('ids', []);
    $media = Media::whereIn('id', $ids)->get();

    return response()->json([
        'media' => $media->map(function ($item) {
            return [
                'id' => $item->id,
                'file_name' => $item->file_name,
                'mime_type' => $item->mime_type,
                'size' => $item->size,
                'url' => $item->getUrl(),
            ];
        }),
    ]);
})->middleware(['web']);
