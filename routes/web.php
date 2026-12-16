<?php

use App\Http\Controllers\BucketStorageController;
use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('storage.welcome', [
        'bucketCount' => Bucket::count(),
        'folderCount' => Folder::count(),
        'fileCount' => StoredFile::count(),
    ]);
})->name('storage.welcome');

Route::get('/dashboard', [BucketStorageController::class, 'index'])->name('storage.index');
Route::post('/buckets', [BucketStorageController::class, 'storeBucket'])->name('buckets.store');
Route::delete('/buckets/{bucket}', [BucketStorageController::class, 'destroyBucket'])->name('buckets.destroy');
Route::post('/buckets/{bucket}/folders', [BucketStorageController::class, 'storeFolder'])->name('folders.store');
Route::post('/buckets/{bucket}/upload', [BucketStorageController::class, 'uploadFiles'])->name('files.upload');
Route::delete('/files/{file}', [BucketStorageController::class, 'destroyFile'])->name('files.destroy');

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'buckets_count' => Bucket::count(),
    ]);
});