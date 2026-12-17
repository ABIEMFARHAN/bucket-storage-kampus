const STORAGE_KEY = 'ban_storage_v4';

function createInitialState() {
  return {
    buckets: [
      { id: 'b-akademik', name: 'bucket-akademik', description: 'Penyimpanan data kemahasiswaan, nilai, KRS, dan transkrip akademik' },
      { id: 'b-dosen', name: 'bucket-dosen', description: 'Penyimpanan biodata dosen, RPS, dan dokumen pengajaran' },
      { id: 'b-materi', name: 'bucket-materi', description: 'Penyimpanan materi perkuliahan, modul praktikum, dan referensi' },
      { id: 'b-administrasi', name: 'bucket-administrasi', description: 'Penyimpanan berkas administrasi, surat keputusan, dan berita acara' },
      { id: 'b-arsip', name: 'bucket-arsip', description: 'Penyimpanan arsip laporan tahunan dan dokumentasi kegiatan institusi' },
      { id: 'b-penelitian', name: 'bucket-penelitian', description: 'Penyimpanan proposal riset, publikasi jurnal, dan dataset penelitian' },
      { id: 'b-keuangan', name: 'bucket-keuangan', description: 'Penyimpanan rekap anggaran, bukti pembayaran, dan laporan keuangan' }
    ],
    folders: [
      { id: 'f-ak-1', bucketId: 'b-akademik', name: 'Data_Mahasiswa', description: 'Penyimpanan data mahasiswa aktif' },
      { id: 'f-ak-2', bucketId: 'b-akademik', name: 'Data_Nilai', description: 'Rekapitulasi nilai mahasiswa per semester' },
      { id: 'f-ak-3', bucketId: 'b-akademik', name: 'Kartu_Rencana_Studi', description: 'Dokumen KRS & perwalian mahasiswa' },
      { id: 'f-ak-4', bucketId: 'b-akademik', name: 'Transkrip_Nilai', description: 'Arsip transkrip akademik mahasiswa' },

      { id: 'f-ds-1', bucketId: 'b-dosen', name: 'Data_Dosen', description: 'Biodata & daftar dosen pengampu' },
      { id: 'f-ds-2', bucketId: 'b-dosen', name: 'Materi_Pengajaran', description: 'Bahan ajar & panduan perkuliahan dosen' },
      { id: 'f-ds-3', bucketId: 'b-dosen', name: 'RPS', description: 'Rencana Pembelajaran Semester mata kuliah' },

      { id: 'f-mt-1', bucketId: 'b-materi', name: 'Pertemuan_01_s.d_07', description: 'Materi kuliah paruh pertama semester' },
      { id: 'f-mt-2', bucketId: 'b-materi', name: 'Pertemuan_08_s.d_14', description: 'Materi kuliah paruh kedua semester' },
      { id: 'f-mt-3', bucketId: 'b-materi', name: 'Modul_Praktikum', description: 'Panduan praktikum & latihan laboratorium' },

      { id: 'f-ad-1', bucketId: 'b-administrasi', name: 'Surat_Keputusan', description: 'Surat keputusan akademik & penugasan' },
      { id: 'f-ad-2', bucketId: 'b-administrasi', name: 'Berita_Acara', description: 'Berita acara rapat & ujian praktikum' },
      { id: 'f-ad-3', bucketId: 'b-administrasi', name: 'Formulir_Administrasi', description: 'Template formulir layanan administrasi' },

      { id: 'f-ar-1', bucketId: 'b-arsip', name: 'Arsip_Semester_Gasal', description: 'Arsip rekapitulasi semester gasal' },
      { id: 'f-ar-2', bucketId: 'b-arsip', name: 'Laporan_Tahunan', description: 'Laporan tahunan akademik institusi' },
      { id: 'f-ar-3', bucketId: 'b-arsip', name: 'Dokumentasi_Kegiatan', description: 'Dokumentasi foto kegiatan kampus' },

      { id: 'f-pn-1', bucketId: 'b-penelitian', name: 'Proposal_Riset', description: 'Proposal penelitian dosen & mahasiswa' },
      { id: 'f-pn-2', bucketId: 'b-penelitian', name: 'Publikasi_Jurnal', description: 'Naskah & ringkasan publikasi ilmiah' },
      { id: 'f-pn-3', bucketId: 'b-penelitian', name: 'Dataset_Penelitian', description: 'Dataset & hasil uji performa penelitian' },

      { id: 'f-ku-1', bucketId: 'b-keuangan', name: 'Rekap_Anggaran', description: 'Rekapitulasi anggaran operasional lab' },
      { id: 'f-ku-2', bucketId: 'b-keuangan', name: 'Bukti_Pembayaran', description: 'Arsip kuitansi & bukti transaksi' },
      { id: 'f-ku-3', bucketId: 'b-keuangan', name: 'Laporan_Keuangan', description: 'Laporan keuangan triwulan institusi' }
    ],
    files: [
      // bucket-akademik
      { id: 'doc-1', bucketId: 'b-akademik', folderId: 'f-ak-1', name: 'Data_Mahasiswa_Aktif_2026.xlsx', sizeBytes: 425984, sizeLabel: '416.0 KB', updatedAt: '2026-12-10' },
      { id: 'doc-2', bucketId: 'b-akademik', folderId: 'f-ak-2', name: 'Rekap_Nilai_Semester_Gasal.pdf', sizeBytes: 629145, sizeLabel: '614.4 KB', updatedAt: '2026-12-11' },
      { id: 'doc-3', bucketId: 'b-akademik', folderId: 'f-ak-3', name: 'KRS_241011700380_Abiem_Farahan.pdf', sizeBytes: 245760, sizeLabel: '240.0 KB', updatedAt: '2026-12-12' },
      { id: 'doc-4', bucketId: 'b-akademik', folderId: 'f-ak-4', name: 'Transkrip_Sementara_241011700380.docx', sizeBytes: 184320, sizeLabel: '180.0 KB', updatedAt: '2026-12-12' },

      // bucket-dosen
      { id: 'doc-5', bucketId: 'b-dosen', folderId: 'f-ds-1', name: 'Daftar_Dosen_Pengampu_CS.xlsx', sizeBytes: 317440, sizeLabel: '310.0 KB', updatedAt: '2026-12-10' },
      { id: 'doc-6', bucketId: 'b-dosen', folderId: 'f-ds-3', name: 'RPS_Cloud_Computing_2026.pdf', sizeBytes: 512000, sizeLabel: '500.0 KB', updatedAt: '2026-12-11' },
      { id: 'doc-7', bucketId: 'b-dosen', folderId: 'f-ds-2', name: 'Panduan_Praktikum_Cloud_Computing.docx', sizeBytes: 742400, sizeLabel: '725.0 KB', updatedAt: '2026-12-12' },

      // bucket-materi
      { id: 'doc-8', bucketId: 'b-materi', folderId: 'f-mt-1', name: 'Materi_01_Pengantar_Cloud_Computing.pdf', sizeBytes: 1258291, sizeLabel: '1.2 MB', updatedAt: '2026-12-10' },
      { id: 'doc-9', bucketId: 'b-materi', folderId: 'f-mt-2', name: 'Materi_09_Object_Storage_dan_Deployment.pdf', sizeBytes: 1572864, sizeLabel: '1.5 MB', updatedAt: '2026-12-11' },
      { id: 'doc-10', bucketId: 'b-materi', folderId: 'f-mt-3', name: 'Modul_Praktikum_Bucket_Storage.docx', sizeBytes: 880640, sizeLabel: '860.0 KB', updatedAt: '2026-12-12' },

      // bucket-administrasi
      { id: 'doc-11', bucketId: 'b-administrasi', folderId: 'f-ad-1', name: 'SK_Penugasan_Praktikum_UAS.pdf', sizeBytes: 358400, sizeLabel: '350.0 KB', updatedAt: '2026-12-10' },
      { id: 'doc-12', bucketId: 'b-administrasi', folderId: 'f-ad-2', name: 'Berita_Acara_Ujian_Praktikum.docx', sizeBytes: 215040, sizeLabel: '210.0 KB', updatedAt: '2026-12-11' },
      { id: 'doc-13', bucketId: 'b-administrasi', folderId: 'f-ad-3', name: 'Template_Pengajuan_Surat.xlsx', sizeBytes: 153600, sizeLabel: '150.0 KB', updatedAt: '2026-12-12' },

      // bucket-arsip
      { id: 'doc-14', bucketId: 'b-arsip', folderId: 'f-ar-1', name: 'Arsip_Rekap_UAS_Gasal.xlsx', sizeBytes: 491520, sizeLabel: '480.0 KB', updatedAt: '2026-12-10' },
      { id: 'doc-15', bucketId: 'b-arsip', folderId: 'f-ar-2', name: 'Laporan_Tahunan_Akademik_2026.pdf', sizeBytes: 2097152, sizeLabel: '2.0 MB', updatedAt: '2026-12-11' },
      { id: 'doc-16', bucketId: 'b-arsip', folderId: 'f-ar-3', name: 'Dokumentasi_Kegiatan_Kampus.jpg', sizeBytes: 1153433, sizeLabel: '1.1 MB', updatedAt: '2026-12-12' },

      // bucket-penelitian
      { id: 'doc-17', bucketId: 'b-penelitian', folderId: 'f-pn-1', name: 'Proposal_Penelitian_Cloud_Storage.docx', sizeBytes: 665600, sizeLabel: '650.0 KB', updatedAt: '2026-12-13' },
      { id: 'doc-18', bucketId: 'b-penelitian', folderId: 'f-pn-2', name: 'Ringkasan_Publikasi_Ilmiah.pdf', sizeBytes: 942080, sizeLabel: '920.0 KB', updatedAt: '2026-12-14' },
      { id: 'doc-19', bucketId: 'b-penelitian', folderId: 'f-pn-3', name: 'Data_Uji_Performa_Upload.xlsx', sizeBytes: 389120, sizeLabel: '380.0 KB', updatedAt: '2026-12-15' },

      // bucket-keuangan
      { id: 'doc-20', bucketId: 'b-keuangan', folderId: 'f-ku-1', name: 'Rekap_Anggaran_Lab_Komputer.xlsx', sizeBytes: 460800, sizeLabel: '450.0 KB', updatedAt: '2026-12-13' },
      { id: 'doc-21', bucketId: 'b-keuangan', folderId: 'f-ku-2', name: 'Bukti_Pembayaran_Administrasi.jpg', sizeBytes: 768000, sizeLabel: '750.0 KB', updatedAt: '2026-12-14' },
      { id: 'doc-22', bucketId: 'b-keuangan', folderId: 'f-ku-3', name: 'Laporan_Keuangan_Triwulan.pdf', sizeBytes: 1048576, sizeLabel: '1.0 MB', updatedAt: '2026-12-15' }
    ]
  };
}

function loadState() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) {
      const initial = createInitialState();
      localStorage.setItem(STORAGE_KEY, JSON.stringify(initial));
      return initial;
    }
    const parsed = JSON.parse(raw);
    if (!Array.isArray(parsed.buckets) || !Array.isArray(parsed.folders) || !Array.isArray(parsed.files)) {
      throw new Error('Struktur data tidak valid');
    }
    return parsed;
  } catch (e) {
    const initial = createInitialState();
    localStorage.setItem(STORAGE_KEY, JSON.stringify(initial));
    return initial;
  }
}

function saveState(state) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
}

function formatBytes(bytes) {
  if (!bytes || bytes <= 0) return '0.0 KB';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
}

function sanitizeSlug(name) {
  return name.trim().toLowerCase().replace(/[^a-z0-9-_]+/g, '-').replace(/^-+|-+$/g, '');
}

// Komponen untuk Landing Page (index.html)
function landingPageApp() {
  return {
    state: loadState(),
    init() {
      window.addEventListener('storage', (e) => {
        if (e.key === STORAGE_KEY) {
          this.state = loadState();
        }
      });
    },
    totalUsedSizeLabel() {
      const total = this.state.files.reduce((sum, f) => sum + (f.sizeBytes || 0), 0);
      return formatBytes(total);
    }
  };
}

// Komponen untuk Dashboard (dashboard.html)
function bucketStorageApp() {
  return {
    state: loadState(),
    sidebarOpen: true,
    selectedBucketId: null,
    selectedFolderId: null,
    searchQuery: '',
    isDragging: false,
    showNewBucketModal: false,
    newBucketName: '',
    newBucketDesc: '',
    showNewFolderModal: false,
    newFolderName: '',
    newFolderDesc: '',
    activeDocument: null,
    openFolderMenuId: null,
    pendingDeleteFolder: null,
    pendingDeleteBucket: null,

    init() {
      const params = new URLSearchParams(window.location.search);
      const bucketParam = params.get('bucket');
      if (bucketParam) {
        const found = this.state.buckets.find(
          (b) => b.name === bucketParam || b.id === bucketParam
        );
        if (found) {
          this.selectedBucketId = found.id;
        }
      }
      if (!this.selectedBucketId && this.state.buckets.length > 0) {
        this.selectedBucketId = this.state.buckets[0].id;
      }

      window.addEventListener('storage', (e) => {
        if (e.key === STORAGE_KEY) {
          this.state = loadState();
          if (!this.state.buckets.find((b) => b.id === this.selectedBucketId)) {
            this.selectedBucketId = this.state.buckets[0]?.id || null;
            this.selectedFolderId = null;
          }
        }
      });
    },

    persist() {
      saveState(this.state);
    },

    currentBucket() {
      return this.state.buckets.find((b) => b.id === this.selectedBucketId) || null;
    },

    currentFolder() {
      if (!this.selectedFolderId) return null;
      return this.state.folders.find((f) => f.id === this.selectedFolderId) || null;
    },

    selectBucket(id) {
      this.selectedBucketId = id;
      this.selectedFolderId = null;
      this.openFolderMenuId = null;
      this.searchQuery = '';
    },

    openFolder(id) {
      this.selectedFolderId = id;
      this.openFolderMenuId = null;
    },

    exitFolder() {
      this.selectedFolderId = null;
    },

    visibleFolders() {
      if (this.selectedFolderId) return [];
      return this.state.folders.filter((f) => f.bucketId === this.selectedBucketId);
    },

    bucketFolderCount(bucketId) {
      return this.state.folders.filter((f) => f.bucketId === bucketId).length;
    },

    folderDocCount(folderId) {
      if (!folderId) return 0;
      return this.state.files.filter((f) => f.folderId === folderId).length;
    },

    folderLabel(folderId) {
      if (!folderId) return 'Root Bucket';
      const f = this.state.folders.find((x) => x.id === folderId);
      return f ? f.name : 'Root Bucket';
    },

    fileFormat(name) {
      const parts = (name || '').split('.');
      return parts.length > 1 ? parts.pop().toUpperCase() : '-';
    },

    filteredFiles() {
      const q = this.searchQuery.trim().toLowerCase();
      return this.state.files.filter((file) => {
        if (file.bucketId !== this.selectedBucketId) return false;
        if (this.selectedFolderId && file.folderId !== this.selectedFolderId) return false;
        if (q && !file.name.toLowerCase().includes(q)) return false;
        return true;
      });
    },

    activeHeading() {
      const folder = this.currentFolder();
      if (folder) return folder.name;
      const bucket = this.currentBucket();
      return bucket ? bucket.name : 'Belum ada bucket';
    },

    activeDescription() {
      const folder = this.currentFolder();
      if (folder) return folder.description || 'Dokumen tersimpan di dalam folder ini.';
      const bucket = this.currentBucket();
      return bucket ? bucket.description : 'Silakan buat bucket baru untuk mulai menyimpan dokumen.';
    },

    uploadTargetLabel() {
      const bucket = this.currentBucket();
      const folder = this.currentFolder();
      if (!bucket) return 'bucket';
      return folder ? `${bucket.name} / ${folder.name}` : bucket.name;
    },

    totalUsedSizeLabel() {
      const total = this.state.files.reduce((sum, f) => sum + (f.sizeBytes || 0), 0);
      return formatBytes(total);
    },

    createBucket() {
      const slug = sanitizeSlug(this.newBucketName);
      if (!slug) return;
      const exists = this.state.buckets.some((b) => b.name === slug);
      if (exists) {
        alert('Nama bucket sudah ada!');
        return;
      }
      const newBucket = {
        id: 'b-' + Date.now(),
        name: slug,
        description: this.newBucketDesc.trim() || 'Penyimpanan dokumen akademik'
      };
      this.state.buckets.push(newBucket);
      this.selectedBucketId = newBucket.id;
      this.selectedFolderId = null;
      this.newBucketName = '';
      this.newBucketDesc = '';
      this.showNewBucketModal = false;
      this.persist();
    },

    askDeleteBucket() {
      const bucket = this.currentBucket();
      if (!bucket) return;
      this.pendingDeleteBucket = bucket;
    },

    confirmDeleteBucket() {
      if (!this.pendingDeleteBucket) return;
      const id = this.pendingDeleteBucket.id;
      this.state.files = this.state.files.filter((f) => f.bucketId !== id);
      this.state.folders = this.state.folders.filter((f) => f.bucketId !== id);
      this.state.buckets = this.state.buckets.filter((b) => b.id !== id);
      this.pendingDeleteBucket = null;
      this.selectedFolderId = null;
      this.selectedBucketId = this.state.buckets[0]?.id || null;
      this.persist();
    },

    createFolder() {
      const name = this.newFolderName.trim().replace(/\s+/g, '_');
      if (!name || !this.selectedBucketId) return;
      const newFolder = {
        id: 'f-' + Date.now(),
        bucketId: this.selectedBucketId,
        name,
        description: this.newFolderDesc.trim() || 'Folder dokumen akademik'
      };
      this.state.folders.push(newFolder);
      this.newFolderName = '';
      this.newFolderDesc = '';
      this.showNewFolderModal = false;
      this.persist();
    },

    toggleFolderMenu(id) {
      this.openFolderMenuId = this.openFolderMenuId === id ? null : id;
    },

    askDeleteFolder(folder) {
      this.pendingDeleteFolder = folder;
    },

    confirmDeleteFolder() {
      if (!this.pendingDeleteFolder) return;
      const id = this.pendingDeleteFolder.id;
      this.state.files = this.state.files.filter((f) => f.folderId !== id);
      this.state.folders = this.state.folders.filter((f) => f.id !== id);
      if (this.selectedFolderId === id) {
        this.selectedFolderId = null;
      }
      this.pendingDeleteFolder = null;
      this.persist();
    },

    handleFileInputChange(event) {
      const files = Array.from(event.target.files || []);
      this.processUploads(files);
      event.target.value = '';
    },

    handleDrop(event) {
      this.isDragging = false;
      const files = Array.from(event.dataTransfer?.files || []);
      this.processUploads(files);
    },

    processUploads(files) {
      if (!this.selectedBucketId || files.length === 0) return;
      const allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg'];
      files.forEach((file) => {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!allowed.includes(ext)) {
          alert(`Format tidak didukung: ${file.name}. Gunakan PDF, DOCX, XLSX, atau JPG.`);
          return;
        }
        if (file.size > 10 * 1024 * 1024) {
          alert(`Ukuran melebihi 10 MB: ${file.name}`);
          return;
        }
        this.state.files.unshift({
          id: 'doc-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
          bucketId: this.selectedBucketId,
          folderId: this.selectedFolderId || null,
          name: file.name,
          sizeBytes: file.size,
          sizeLabel: formatBytes(file.size),
          updatedAt: new Date().toISOString().slice(0, 10)
        });
      });
      this.persist();
    },

    openDocument(file) {
      this.activeDocument = file;
    },

    downloadDocument(file) {
      if (!file) return;
      const content = `Simulasi berkas Balai Akademik Nusantara\nNama: ${file.name}\nUkuran: ${file.sizeLabel}\nTanggal: ${file.updatedAt || '-'}`;
      const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = file.name;
      a.click();
      URL.revokeObjectURL(url);
    },

    deleteFile(fileId) {
      this.state.files = this.state.files.filter((f) => f.id !== fileId);
      this.persist();
    }
  };
}