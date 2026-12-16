<?php

namespace App\Http\Controllers;

use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BucketStorageController extends Controller
{
    public function index(Request $request): View
    {
        $buckets = Bucket::withCount('files')->orderBy('id')->get();
        $activeBucket = $request->filled('bucket')
            ? Bucket::where('name', $request->string('bucket'))->first() ?? $buckets->first()
            : $buckets->first();

        $activeFolder = null;
        if ($activeBucket && $request->filled('folder')) {
            $activeFolder = Folder::where('bucket_id', $activeBucket->id)
                ->where('id', $request->integer('folder'))
                ->first();
        }

        $search = trim((string) $request->input('search', ''));

        $folders = collect();
        $files = collect();

        if ($activeBucket) {
            if ($search !== '') {
                $files = StoredFile::with(['bucket', 'folder'])
                    ->where('bucket_id', $activeBucket->id)
                    ->where('original_name', 'like', '%' . $search . '%')
                    ->latest()
                    ->get();

                $folders = Folder::where('bucket_id', $activeBucket->id)
                    ->where('name', 'like', '%' . $search . '%')
                    ->orderBy('name')
                    ->get();
            } else {
                $folders = Folder::withCount('files')
                    ->where('bucket_id', $activeBucket->id)
                    ->where('parent_id', $activeFolder?->id)
                    ->orderBy('name')
                    ->get();

                $files = StoredFile::with(['bucket', 'folder'])
                    ->where('bucket_id', $activeBucket->id)
                    ->where('folder_id', $activeFolder?->id)
                    ->latest()
                    ->get();
            }
        }

        $totalBytes = StoredFile::sum('size_bytes');

        return view('storage.index', compact(
            'buckets',
            'activeBucket',
            'activeFolder',
            'folders',
            'files',
            'search',
            'totalBytes'
        ));
    }

    public function storeBucket(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9-]+$/', 'unique:buckets,name'],
            'description' => ['nullable', 'string', 'max:150'],
        ]);

        $bucket = Bucket::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? 'Bucket penyimpanan institusi',
        ]);

        Storage::disk('public')->makeDirectory("buckets/{$bucket->name}");

        return redirect()->route('storage.index', ['bucket' => $bucket->name])
            ->with('status', "Bucket '{$bucket->name}' berhasil dibuat.");
    }

    public function destroyBucket(Bucket $bucket): RedirectResponse
    {
        $name = $bucket->name;
        Storage::disk('public')->deleteDirectory("buckets/{$name}");
        $bucket->delete();

        return redirect()->route('storage.index')
            ->with('status', "Bucket '{$name}' berhasil dihapus.");
    }

    public function storeFolder(Request $request, Bucket $bucket): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'regex:/^[A-Za-z0-9_-]+$/'],
            'parent_id' => ['nullable', 'integer', 'exists:folders,id'],
        ]);

        $parent = !empty($data['parent_id'])
            ? Folder::where('bucket_id', $bucket->id)->find($data['parent_id'])
            : null;

        $folder = Folder::create([
            'bucket_id' => $bucket->id,
            'parent_id' => $parent?->id,
            'name' => $data['name'],
        ]);

        $dirPath = "buckets/{$bucket->name}/" . ($parent ? "{$parent->name}/" : '') . $folder->name;
        Storage::disk('public')->makeDirectory($dirPath);

        return redirect()->route('storage.index', [
            'bucket' => $bucket->name,
            'folder' => $parent?->id,
        ])->with('status', "Folder '{$folder->name}' berhasil dibuat.");
    }

    public function uploadFiles(Request $request, Bucket $bucket): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,docx,xlsx,jpg,jpeg', 'max:10240'],
            'folder_id' => ['nullable', 'integer', 'exists:folders,id'],
        ]);

        $folder = $request->filled('folder_id')
            ? Folder::where('bucket_id', $bucket->id)->find($request->integer('folder_id'))
            : null;

        $targetDir = "buckets/{$bucket->name}" . ($folder ? "/{$folder->name}" : '');
        Storage::disk('public')->makeDirectory($targetDir);

        foreach ($request->file('files') as $uploadedFile) {
            $ext = strtolower($uploadedFile->getClientOriginalExtension());
            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }

            $originalName = $uploadedFile->getClientOriginalName();
            $safeName = time() . '_' . Str::random(6) . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
            $path = $uploadedFile->storeAs($targetDir, $safeName, 'public');

            StoredFile::create([
                'bucket_id' => $bucket->id,
                'folder_id' => $folder?->id,
                'original_name' => $originalName,
                'stored_path' => $path,
                'extension' => $ext,
                'size_bytes' => $uploadedFile->getSize() ?: 0,
            ]);
        }

        return redirect()->route('storage.index', [
            'bucket' => $bucket->name,
            'folder' => $folder?->id,
        ])->with('status', 'File berhasil diunggah ke bucket.');
    }

    public function destroyFile(StoredFile $file): RedirectResponse
    {
        $bucketName = $file->bucket?->name;
        $folderId = $file->folder_id;

        Storage::disk('public')->delete($file->stored_path);
        $file->delete();

        return redirect()->route('storage.index', [
            'bucket' => $bucketName,
            'folder' => $folderId,
        ])->with('status', 'File berhasil dihapus.');
    }
}