<?php

namespace Database\Seeders;

use App\Models\Bucket;
use App\Models\Folder;
use App\Models\StoredFile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BucketStorageSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('buckets');

        $structure = [
            'bucket-akademik' => [
                'desc' => 'Penyimpanan data mahasiswa',
                'folders' => ['Data_Mahasiswa', 'Data_Nilai', 'Kartu_Rencana_Studi', 'Transkrip_Nilai'],
                'files' => [
                    ['folder' => 'Data_Mahasiswa', 'name' => 'Data_Mahasiswa_CS_2026.xlsx', 'ext' => 'xlsx', 'content' => 'NIM,Nama,Kelas\n241011700380,Abiem Farahan,CS'],
                    ['folder' => 'Data_Nilai', 'name' => 'Rekap_Nilai_Cloud_Computing.pdf', 'ext' => 'pdf', 'content' => '%PDF-1.4 Rekap Nilai Cloud Computing'],
                    ['folder' => 'Kartu_Rencana_Studi', 'name' => 'KRS_Semester_5_Abiem.pdf', 'ext' => 'pdf', 'content' => '%PDF-1.4 KRS Semester 5'],
                ],
            ],
            'bucket-dosen' => [
                'desc' => 'Penyimpanan data dosen',
                'folders' => ['Data_Dosen', 'RPS', 'Materi_Pengajaran'],
                'files' => [
                    ['folder' => 'Data_Dosen', 'name' => 'Direktori_Dosen_SI.docx', 'ext' => 'docx', 'content' => 'Direktori Dosen Sistem Informasi'],
                    ['folder' => 'RPS', 'name' => 'RPS_Cloud_Computing_2026.pdf', 'ext' => 'pdf', 'content' => '%PDF-1.4 RPS Cloud Computing'],
                    ['folder' => 'Materi_Pengajaran', 'name' => 'Modul_Bucket_Storage.pdf', 'ext' => 'pdf', 'content' => '%PDF-1.4 Modul Bucket Storage'],
                ],
            ],
            'bucket-materi' => [
                'desc' => 'Penyimpanan materi perkuliahan',
                'folders' => ['Pertemuan_1_5', 'Pertemuan_6_10', 'Praktikum_Modul'],
                'files' => [
                    ['folder' => 'Pertemuan_1_5', 'name' => 'Slide_Konsep_Virtualisasi.pdf', 'ext' => 'pdf', 'content' => '%PDF-1.4 Konsep Virtualisasi'],
                    ['folder' => 'Praktikum_Modul', 'name' => 'Panduan_Praktikum_Cloud.docx', 'ext' => 'docx', 'content' => 'Panduan Praktikum Cloud'],
                    ['folder' => 'Pertemuan_6_10', 'name' => 'Diagram_Arsitektur_Storage.jpg', 'ext' => 'jpg', 'content' => 'JPEG-DUMMY-IMAGE'],
                ],
            ],
            'bucket-administrasi' => [
                'desc' => 'Dokumen administrasi',
                'folders' => ['Surat_Keputusan', 'Berita_Acara', 'Administrasi_Keuangan'],
                'files' => [
                    ['folder' => 'Surat_Keputusan', 'name' => 'SK_Mengajar_Gasal_2026.pdf', 'ext' => 'pdf', 'content' => '%PDF-1.4 SK Mengajar'],
                    ['folder' => 'Berita_Acara', 'name' => 'Berita_Acara_Ujian_UAS.docx', 'ext' => 'docx', 'content' => 'Berita Acara UAS'],
                    ['folder' => 'Administrasi_Keuangan', 'name' => 'Laporan_Anggaran_Lab.xlsx', 'ext' => 'xlsx', 'content' => 'Item,Biaya\nServer,0'],
                ],
            ],
            'bucket-arsip' => [
                'desc' => 'Penyimpanan arsip akademik',
                'folders' => ['Arsip_2025', 'Arsip_2026', 'Dokumentasi_Kegiatan'],
                'files' => [
                    ['folder' => 'Arsip_2026', 'name' => 'Arsip_Kalender_Akademik_2026.pdf', 'ext' => 'pdf', 'content' => '%PDF-1.4 Kalender Akademik'],
                    ['folder' => 'Dokumentasi_Kegiatan', 'name' => 'Foto_Seminar_Komputasi_Awan.jpg', 'ext' => 'jpg', 'content' => 'JPEG-DUMMY-IMAGE'],
                    ['folder' => 'Arsip_2025', 'name' => 'Rekap_Arsip_Tahun_Lalu.xlsx', 'ext' => 'xlsx', 'content' => 'Arsip,Status\n2025,Terarsip'],
                ],
            ],
        ];

        foreach ($structure as $bucketName => $cfg) {
            $bucket = Bucket::firstOrCreate(
                ['name' => $bucketName],
                ['description' => $cfg['desc']]
            );

            $folderMap = [];
            foreach ($cfg['folders'] as $folderName) {
                $folder = Folder::firstOrCreate([
                    'bucket_id' => $bucket->id,
                    'parent_id' => null,
                    'name' => $folderName,
                ]);
                $folderMap[$folderName] = $folder;
            }

            foreach ($cfg['files'] as $f) {
                $folder = $folderMap[$f['folder']] ?? null;
                $relPath = "buckets/{$bucket->name}/" . ($folder ? "{$folder->name}/" : '') . $f['name'];
                Storage::disk('public')->put($relPath, $f['content']);

                StoredFile::firstOrCreate(
                    [
                        'bucket_id' => $bucket->id,
                        'original_name' => $f['name'],
                    ],
                    [
                        'folder_id' => $folder?->id,
                        'stored_path' => $relPath,
                        'extension' => $f['ext'],
                        'size_bytes' => strlen($f['content']),
                    ]
                );
            }
        }
    }
}