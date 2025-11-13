<?php

use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\VoipWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


use Spatie\MediaLibrary\MediaCollections\Models\Media;

Route::post('/media/by-ids', function () {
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



// VoIP Webhook Routes (بدون نیاز به Authentication)
Route::prefix('voip')->group(function () {
    Route::post('/incoming-call', [VoipWebhookController::class, 'incomingCall']);
    Route::post('/call-report', [VoipWebhookController::class, 'callReport']);
    Route::get('/active-call/{extension}', [VoipWebhookController::class, 'getActiveCall']);
});
