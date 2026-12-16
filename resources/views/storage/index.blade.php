<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Storage — Balai Akademik Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased"
      x-data="{
          openBucketModal: false,
          openFolderModal: false,
          dragging: false,
          bucketDrawerOpen: window.innerWidth >= 1024
      }">

    <div class="min-h-screen w-full flex relative">
        <!-- Mobile Backdrop -->
        <div x-show="bucketDrawerOpen"
             x-cloak
             @click="bucketDrawerOpen = false"
             class="fixed inset-0 z-30 bg-slate-950/50 lg:hidden"></div>

        <!-- Full-Height Left Sidebar -->
        <aside x-show="bucketDrawerOpen"
               x-cloak
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="-translate-x-full lg:opacity-0"
               x-transition:enter-end="translate-x-0 lg:opacity-100"
               x-transition:leave="transition ease-in duration-150"
               x-transition:leave-start="translate-x-0 lg:opacity-100"
               x-transition:leave-end="-translate-x-full lg:opacity-0"
               class="fixed lg:sticky lg:top-0 inset-y-0 left-0 z-40 h-screen w-72 shrink-0 bg-slate-900 text-slate-200 border-r border-slate-800 flex flex-col justify-between">
            <div class="p-5 space-y-5 overflow-y-auto">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-800">
                    <a href="{{ route('storage.welcome') }}" class="flex items-center gap-3 min-w-0 group">
                        <div class="h-9 w-9 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-300 font-bold text-xs shrink-0 group-hover:bg-indigo-500/30 transition">
                            BAN
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-white truncate">Balai Akademik</p>
                            <p class="text-[11px] text-slate-400 truncate">Nusantara Storage</p>
                        </div>
                    </a>
                </div>

                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Daftar Bucket</span>
                        <span class="text-[11px] text-slate-500">{{ $buckets->count() }} bucket</span>
                    </div>

                    <nav class="space-y-1.5">
                        @foreach($buckets as $b)
                            @php $isActive = $activeBucket && $activeBucket->id === $b->id; @endphp
                            <a href="{{ route('storage.index', ['bucket' => $b->name]) }}"
                               class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm transition {{ $isActive ? 'bg-indigo-500 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <span class="truncate">{{ $b->name }}</span>
                                <span class="text-[11px] px-2 py-0.5 rounded-md shrink-0 {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400' }}">
                                    {{ $b->files_count }}
                                </span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <div class="p-4 border-t border-slate-800 text-xs text-slate-400 space-y-1 bg-slate-900">
                <div class="flex items-center justify-between">
                    <span>Kapasitas Terpakai</span>
                    <span class="font-semibold text-slate-200">{{ number_format($totalBytes / 1024, 1) }} KB</span>
                </div>
                <p class="text-[11px] text-slate-500 truncate">Abiem Farahan • 241011700380 • CS</p>
            </div>
        </aside>

        <!-- Right Column: Topbar + Content -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Top Navigation -->
            <header class="bg-slate-900 text-white border-b border-slate-800 sticky top-0 z-20">
                <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button"
                                @click="bucketDrawerOpen = !bucketDrawerOpen"
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs sm:text-sm font-medium text-slate-100 transition shrink-0"
                                :aria-expanded="bucketDrawerOpen"
                                title="Buka atau tutup sidebar bucket">
                            <span>☰</span>
                            <span>Buckets</span>
                        </button>

                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h1 class="font-bold text-sm sm:text-base tracking-tight truncate">Balai Akademik Nusantara</h1>
                                <span class="hidden md:inline-block text-[11px] px-2 py-0.5 rounded-full bg-slate-800 text-slate-300">
                                    {{ number_format($totalBytes / 1024, 1) }} KB terpakai
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400 truncate">Abiem Farahan • 241011700380 • Kelas CS</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button @click="openBucketModal = true"
                                class="px-3.5 py-2 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white text-xs sm:text-sm font-semibold transition">
                            + Bucket Baru
                        </button>
                        @if($activeBucket)
                            <form method="POST" action="{{ route('buckets.destroy', $activeBucket) }}"
                                  onsubmit="return confirm('Hapus bucket {{ $activeBucket->name }} beserta seluruh folder dan file di dalamnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white border border-slate-700 hover:border-rose-500 text-xs sm:text-sm font-medium transition">
                                    Hapus Bucket
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-4">
                @if(session('status'))
                    <div class="px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($activeBucket)
                    <!-- Baris Path Interaktif Terpisah dengan Background Abu Gelap & Border -->
                    <div class="px-1">
                        <nav aria-label="Path lokasi penyimpanan"
                            class="inline-flex flex-wrap items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-xs sm:text-sm font-medium text-slate-200 shadow-2xs">
                            <a href="{{ route('storage.index', ['bucket' => $activeBucket->name]) }}"
                            class="{{ $activeFolder ? 'text-slate-300 hover:text-indigo-300 underline-offset-2 hover:underline' : 'text-indigo-300 font-semibold' }} transition">
                                {{ $activeBucket->name }}
                            </a>
                            @if($activeFolder)
                                <span class="text-slate-500 select-none">&gt;</span>
                                <span class="text-indigo-300 font-semibold">{{ $activeFolder->name }}</span>
                            @endif
                        </nav>
                    </div>

                    <!-- Kotak Judul Bucket & Aksi -->
                    <section class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-2xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900 truncate">
                                {{ $activeFolder?->name ?? $activeBucket->name }}
                            </h2>
                            <p class="text-xs text-slate-500 truncate mt-0.5">
                                {{ $activeBucket->description ?? 'Repositori dokumen Balai Akademik Nusantara' }}
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
                            <form method="GET" action="{{ route('storage.index') }}" class="relative flex-1 sm:w-64">
                                <input type="hidden" name="bucket" value="{{ $activeBucket->name }}">
                                @if($activeFolder)
                                    <input type="hidden" name="folder" value="{{ $activeFolder->id }}">
                                @endif
                                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama file..."
                                       class="w-full pl-3.5 pr-8 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white">
                                @if($search !== '')
                                    <a href="{{ route('storage.index', ['bucket' => $activeBucket->name, 'folder' => $activeFolder?->id]) }}"
                                       class="absolute right-2.5 top-2.5 text-xs text-slate-400 hover:text-slate-700">✕</a>
                                @endif
                            </form>

                            <div class="flex items-center gap-2">
                                <button @click="openFolderModal = true"
                                        class="flex-1 sm:flex-none px-3.5 py-2 text-xs sm:text-sm font-medium rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 transition">
                                    + Folder Baru
                                </button>
                                <label for="fileInputBtn"
                                       class="flex-1 sm:flex-none text-center cursor-pointer px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white transition">
                                    Unggah File
                                </label>
                            </div>
                        </div>
                    </section>

                    <!-- Drag & Drop Zone -->
                    <form id="uploadForm" method="POST" action="{{ route('files.upload', $activeBucket) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="folder_id" value="{{ $activeFolder?->id }}">
                        <input id="fileInputBtn" type="file" name="files[]" multiple accept=".pdf,.docx,.xlsx,.jpg,.jpeg" class="hidden" onchange="this.form.submit()">

                        <div @dragover.prevent="dragging = true"
                             @dragleave.prevent="dragging = false"
                             @drop.prevent="
                                dragging = false;
                                $refs.dropInput.files = $event.dataTransfer.files;
                                $refs.dropForm.submit();
                             "
                             :class="dragging ? 'border-indigo-500 bg-indigo-50/70' : 'border-slate-300 bg-white hover:border-indigo-300'"
                             class="border-2 border-dashed rounded-2xl px-4 py-6 sm:py-7 text-center transition">
                            <p class="text-xs sm:text-sm font-medium text-slate-700">
                                Seret & lepas file ke area ini untuk mengunggah ke
                                <span class="font-semibold text-indigo-700">{{ $activeBucket->name }}{{ $activeFolder ? ' > ' . $activeFolder->name : '' }}</span>
                            </p>
                            <p class="text-[11px] sm:text-xs text-slate-400 mt-1">Format didukung: PDF, DOCX, XLSX, JPG • Maks. 10 MB per file</p>
                        </div>
                    </form>

                    <form x-ref="dropForm" method="POST" action="{{ route('files.upload', $activeBucket) }}" enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="hidden" name="folder_id" value="{{ $activeFolder?->id }}">
                        <input x-ref="dropInput" type="file" name="files[]" multiple accept=".pdf,.docx,.xlsx,.jpg,.jpeg">
                    </form>

                    <!-- Folders Grid -->
                    <section class="space-y-3 pt-2">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-slate-700">Folder ({{ $folders->count() }})</h3>
                            @if($activeFolder)
                                <a href="{{ route('storage.index', ['bucket' => $activeBucket->name]) }}"
                                   class="text-xs font-medium text-indigo-600 hover:underline">
                                    ← Kembali ke root bucket
                                </a>
                            @endif
                        </div>

                        @if($folders->isEmpty())
                            <div class="bg-white border border-slate-200 rounded-2xl p-5 text-sm text-slate-500">
                                Tidak ada folder pada tampilan ini.
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-3.5">
                                @foreach($folders as $folder)
                                    <a href="{{ route('storage.index', ['bucket' => $activeBucket->name, 'folder' => $folder->id]) }}"
                                       class="group bg-white border border-slate-200 hover:border-indigo-400 rounded-2xl p-4 flex items-center justify-between transition">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="h-10 w-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0">
                                                DIR
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-800 group-hover:text-indigo-600 truncate">{{ $folder->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $folder->files_count ?? $folder->files()->count() }} dokumen</p>
                                            </div>
                                        </div>
                                        <span class="text-slate-300 group-hover:text-indigo-600 text-sm shrink-0">→</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    <!-- Files Table -->
                    <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xs mt-2">
                        <div class="px-4 sm:px-6 py-3.5 border-b border-slate-200 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-slate-700">
                                Dokumen Tersimpan ({{ $files->count() }})
                                @if($search !== '')
                                    <span class="text-indigo-600 font-normal">— kata kunci "{{ $search }}"</span>
                                @endif
                            </h3>
                        </div>

                        @if($files->isEmpty())
                            <div class="p-8 text-center text-sm text-slate-500">
                                Belum ada dokumen yang ditemukan pada lokasi atau kata kunci ini.
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse min-w-[600px]">
                                    <thead>
                                    <tr class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                        <th class="py-3 px-4 sm:px-6">Nama Dokumen</th>
                                        <th class="py-3 px-4">Folder</th>
                                        <th class="py-3 px-4">Format</th>
                                        <th class="py-3 px-4">Ukuran</th>
                                        <th class="py-3 px-4 sm:px-6 text-right">Aksi</th>
                                    </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-sm">
                                    @foreach($files as $file)
                                        <tr class="hover:bg-slate-50/90">
                                            <td class="py-3 px-4 sm:px-6 font-medium text-slate-800 break-all sm:break-normal">{{ $file->original_name }}</td>
                                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ $file->folder?->name ?? '(Root Bucket)' }}</td>
                                            <td class="py-3 px-4 whitespace-nowrap">
                                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 uppercase">
                                                    {{ $file->extension }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">{{ number_format($file->size_bytes / 1024, 1) }} KB</td>
                                            <td class="py-3 px-4 sm:px-6 text-right space-x-3 whitespace-nowrap">
                                                <a href="{{ asset('storage/' . $file->stored_path) }}" target="_blank"
                                                   class="text-xs font-semibold text-indigo-600 hover:underline">Buka</a>
                                                <form method="POST" action="{{ route('files.destroy', $file) }}" class="inline"
                                                      onsubmit="return confirm('Hapus file {{ $file->original_name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>
                @endif
            </main>
        </div>
    </div>

    <!-- Modal Buat Bucket -->
    <div x-show="openBucketModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/60 flex items-center justify-center p-4">
        <div @click.outside="openBucketModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-900">Buat Bucket Baru</h3>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan huruf kecil, angka, dan tanda hubung (contoh: bucket-ujian).</p>
            <form method="POST" action="{{ route('buckets.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Bucket</label>
                    <input type="text" name="name" required placeholder="bucket-baru"
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Fungsi</label>
                    <input type="text" name="description" placeholder="Penyimpanan dokumen tambahan"
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openBucketModal = false" class="px-4 py-2 text-sm rounded-xl border border-slate-300">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Buat Folder -->
    @if($activeBucket)
    <div x-show="openFolderModal" x-cloak class="fixed inset-0 z-50 bg-slate-950/60 flex items-center justify-center p-4">
        <div @click.outside="openFolderModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-base font-bold text-slate-900">Buat Folder Baru</h3>
            <p class="text-xs text-slate-500 mt-0.5">Lokasi: {{ $activeBucket->name }}{{ $activeFolder ? ' > ' . $activeFolder->name : '' }}</p>
            <form method="POST" action="{{ route('folders.store', $activeBucket) }}" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $activeFolder?->id }}">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Folder</label>
                    <input type="text" name="name" required placeholder="Contoh: Data_Mahasiswa"
                           class="w-full px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openFolderModal = false" class="px-4 py-2 text-sm rounded-xl border border-slate-300">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-500">Buat Folder</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</body>
</html>