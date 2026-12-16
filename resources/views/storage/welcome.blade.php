<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balai Akademik Nusantara — Cloud Storage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 flex flex-col justify-between selection:bg-indigo-500/30 selection:text-indigo-200">
    <header class="border-b border-slate-800/80 bg-slate-900/70 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-indigo-500 to-emerald-500 flex items-center justify-center text-slate-950 font-extrabold text-sm shrink-0">
                    BAN
                </div>
                <div class="truncate">
                    <p class="font-semibold text-sm sm:text-base text-white truncate">Balai Akademik Nusantara</p>
                    <p class="text-[11px] text-slate-400 truncate hidden sm:block">Sistem Penyimpanan Dokumen & Arsip Cloud</p>
                </div>
            </div>

            <a href="{{ route('storage.index') }}"
               class="shrink-0 px-4 py-2 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white font-semibold text-xs sm:text-sm transition">
                Dashboard
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center">
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-10 sm:py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-5 sm:space-y-6">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-400/25 text-indigo-300 text-xs font-medium">
                        Cloud Object Storage • Akses Publik
                    </span>

                    <h1 class="text-3xl sm:text-5xl 2xl:text-6xl font-bold tracking-tight text-white leading-[1.12]">
                        Pusat penyimpanan cloud dokumen institusi.
                    </h1>

                    <p class="text-slate-400 text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl">
                        Kelola arsip akademik, data mahasiswa dan dosen, materi perkuliahan, serta dokumen administrasi Balai Akademik Nusantara secara terpusat dengan dukungan unggah <span class="text-slate-200 font-medium">PDF, DOCX, XLSX, JPG</span> dan pencarian berbasis nama file.
                    </p>

                    <div class="pt-1">
                        <a href="{{ route('storage.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-indigo-500 hover:bg-indigo-400 text-white font-semibold text-sm sm:text-base shadow-lg shadow-indigo-600/25 transition">
                            <span>Buka Dashboard Storage</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-3xl bg-slate-900/90 border border-slate-800 p-5 sm:p-7 space-y-6 shadow-2xl">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400">Status Repositori</p>
                                <p class="text-sm font-semibold text-white mt-0.5">Balai Akademik Nusantara</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                Aktif
                            </span>
                        </div>

                        <div class="grid grid-cols-3 gap-3 sm:gap-4">
                            <div class="rounded-2xl bg-slate-950 border border-slate-800/90 p-3.5 sm:p-4">
                                <p class="text-xl sm:text-2xl font-bold text-indigo-400">{{ $bucketCount }}</p>
                                <p class="text-xs text-slate-400 mt-1">Bucket</p>
                            </div>
                            <div class="rounded-2xl bg-slate-950 border border-slate-800/90 p-3.5 sm:p-4">
                                <p class="text-xl sm:text-2xl font-bold text-white">{{ $folderCount }}</p>
                                <p class="text-xs text-slate-400 mt-1">Folder</p>
                            </div>
                            <div class="rounded-2xl bg-slate-950 border border-slate-800/90 p-3.5 sm:p-4">
                                <p class="text-xl sm:text-2xl font-bold text-emerald-400">{{ $fileCount }}</p>
                                <p class="text-xs text-slate-400 mt-1">File</p>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-slate-400">
                            <p class="font-semibold text-slate-200">Bucket Terdaftar</p>
                            <div class="flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800/80 text-slate-300">bucket-akademik</span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800/80 text-slate-300">bucket-dosen</span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800/80 text-slate-300">bucket-materi</span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800/80 text-slate-300">bucket-administrasi</span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-800/80 text-slate-300">bucket-arsip</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-900 bg-slate-950/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <span>Abiem Farahan • NIM 241011700380 • Kelas CS</span>
            <span>Balai Akademik Nusantara • Cloud Computing</span>
        </div>
    </footer>
</body>
</html>