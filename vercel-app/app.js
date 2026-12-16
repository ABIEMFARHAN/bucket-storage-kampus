
const STORAGE_KEY = 'ban_storage_v3';

function createInitialState() {
  return {
    buckets: [
      {
        id: 'b-akademik',
        name: 'bucket-akademik',
        description: 'Penyimpanan data mahasiswa'
      },
      {
        id: 'b-dosen',
        name: 'bucket-dosen',
        description: 'Penyimpanan data dosen'
      },
      {
        id: 'b-materi',
        name: 'bucket-materi',
        description: 'Penyimpanan materi perkuliahan & modul ajar'
      },
      {
        id: 'b-administrasi',
        name: 'bucket-administrasi',
        description: 'Penyimpanan berkas administrasi & surat menyurat'
      },
      {
        id: 'b-arsip',
        name: 'bucket-arsip',
        description: 'Penyimpanan arsip laporan & dokumen institusi'
      }
    ],
    folders: [
      { id: 'f-ak-1', bucketId: 'b-akademik', name: 'Data_Mahasiswa', description: 'Penyimpanan data mahasiswa' },
      { id: 'f-ak-2', bucketId: 'b-akademik', name: 'Data_Nilai', description: 'Rekapitulasi nilai mahasiswa per semester' },
      { id: 'f-ak-3', bucketId: 'b-akademik', name: 'Kartu_Rencana_Studi', description: 'Dokumen KRS & perwalian mahasiswa' },
      { id: 'f-ak-4', bucketId: 'b-akademik', name: 'Transkrip_Nilai', description: 'Arsip transkrip akademik mahasiswa' },

      { id: 'f-ds-1', bucketId: 'b-dosen', name: 'Data_Dosen', description: 'Penyimpanan data dosen' },
      { id: 'f-ds-2', bucketId: 'b-dosen', name: 'Materi_Pengajaran', description: 'Bahan ajar & panduan perkuliahan dosen' },
      { id: 'f-ds-3', bucketId: 'b-dosen', name: 'RPS', description: 'Rencana Pembelajaran Semester mata kuliah' },

      { id: 'f-mt-1', bucketId: 'b-materi', name: 'Slide_Kuliah', description: 'Presentasi & materi tatap muka' },
      { id: 'f-mt-2', bucketId: 'b-materi', name: 'Modul_Praktikum', description: 'Panduan praktikum & latihan kode' },
      { id: 'f-mt-3', bucketId: 'b-materi', name: 'Referensi', description: 'Jurnal, buku, & sumber bacaan pendukung' },

      { id: 'f-ad-1', bucketId: 'b-administrasi', name: 'Surat_Tugas', description: 'Surat tugas akademik & kegiatan kampus' },
      { id: 'f-ad-2', bucketId: 'b-administrasi', name: 'Berita_Acara', description: 'Berita acara rapat & sidang akademik' },
      { id: 'f-ad-3', bucketId: 'b-administrasi', name: 'Formulir', description: 'Template formulir layanan administrasi' },

      { id: 'f-ar-1', bucketId: 'b-arsip', name: 'Laporan_2025', description: 'Arsip laporan tahun akademik 2025' },
      { id: 'f-ar-2', bucketId: 'b-arsip', name: 'Laporan_2026', description: 'Arsip laporan tahun akademik 2026' },
      { id: 'f-ar-3', bucketId: 'b-arsip', name: 'Arsip_Umum', description: 'Dokumen arsip kelembagaan umum' }
    ],
    files: [
      { id: 'doc-1', bucketId: 'b-akademik', folderId: 'f-ak-1', name: 'Data_Mahasiswa_CS_2026.xlsx', sizeBytes: 0, sizeLabel: '0.0 KB', updatedAt: '2026-12-10' },
      { id: 'doc-2', bucketId: 'b-akademik', folderId: 'f-ak-2', name: 'Rekap_Nilai_Ganjil.xlsx', sizeBytes: 120, sizeLabel: '0.1 KB', updatedAt: '2026-12-11' },
      { id: 'doc-3', bucketId: 'b-akademik', folderId: 'f-ak-3', name: 'KRS_Semester_Aktif.pdf', sizeBytes: 140, sizeLabel: '0.1 KB', updatedAt: '2026-12-12' },

      { id: 'doc-4', bucketId: 'b-dosen', folderId: 'f-ds-1', name: 'daftar-dosen-tetap.xlsx', sizeBytes: 120, sizeLabel: '0.1 KB', updatedAt: '2026-12-10' },
      { id: 'doc-5', bucketId: 'b-dosen', folderId: 'f-ds-2', name: 'panduan-pengajaran.pdf', sizeBytes: 140, sizeLabel: '0.1 KB', updatedAt: '2026-12-11' },
      { id: 'doc-6', bucketId: 'b-dosen', folderId: 'f-ds-3', name: 'rps-komputasi-awan.docx', sizeBytes: 150, sizeLabel: '0.1 KB', updatedAt: '2026-12-12' },

      { id: 'doc-7', bucketId: 'b-materi', folderId: 'f-mt-1', name: 'pertemuan-01-cloud.pdf', sizeBytes: 120, sizeLabel: '0.1 KB', updatedAt: '2026-12-12' },
      { id: 'doc-8', bucketId: 'b-materi', folderId: 'f-mt-2', name: 'modul-praktikum-01.docx', sizeBytes: 130, sizeLabel: '0.1 KB', updatedAt: '2026-12-13' },
      { id: 'doc-9', bucketId: 'b-materi', folderId: 'f-mt-3', name: 'referensi-storage.pdf', sizeBytes: 110, sizeLabel: '0.1 KB', updatedAt: '2026-12-13' },

      { id: 'doc-10', bucketId: 'b-administrasi', folderId: 'f-ad-1', name: 'surat-tugas-mengajar.pdf', sizeBytes: 120, sizeLabel: '0.1 KB', updatedAt: '2026-12-14' },
      { id: 'doc-11', bucketId: 'b-administrasi', folderId: 'f-ad-2', name: 'berita-acara-rapat.docx', sizeBytes: 110, sizeLabel: '0.1 KB', updatedAt: '2026-12-14' },
      { id: 'doc-12', bucketId: 'b-administrasi', folderId: 'f-ad-3', name: 'formulir-layanan.xlsx', sizeBytes: 100, sizeLabel: '0.1 KB', updatedAt: '2026-12-14' },

      { id: 'doc-13', bucketId: 'b-arsip', folderId: 'f-ar-1', name: 'rekap-arsip-2025.pdf', sizeBytes: 140, sizeLabel: '0.1 KB', updatedAt: '2026-12-15' },
      { id: 'doc-14', bucketId: 'b-arsip', folderId: 'f-ar-2', name: 'rekap-arsip-2026.xlsx', sizeBytes: 120, sizeLabel: '0.1 KB', updatedAt: '2026-12-15' },
      { id: 'doc-15', bucketId: 'b-arsip', folderId: 'f-ar-3', name: 'dokumen-arsip-umum.pdf', sizeBytes: 110, sizeLabel: '0.1 KB', updatedAt: '2026-12-15' }
    ]
  };
}

function formatSize(bytes) {
  if (bytes === 0) return '0.0 KB';
  if (!bytes || bytes < 0) return '0.1 KB';
  if (bytes < 1024) return `${(bytes / 1024).toFixed(1)} KB`;
  const kb = bytes / 1024;
  if (kb < 1024) return `${kb.toFixed(1)} KB`;
  return `${(kb / 1024).toFixed(1)} MB`;
}

function bucketStorageApp() {
  return {
    state: createInitialState(),
    sidebarOpen: true,
    selectedBucketId: 'b-akademik',
    selectedFolderId: null,
    searchQuery: '',
    isDragging: false,
    showNewBucketModal: false,
    showNewFolderModal: false,
    newBucketName: '',
    newBucketDesc: '',
    newFolderName: '',
    newFolderDesc: '',
    activeDocument: null,

    // State untuk menu dan konfirmasi penghapusan folder
    openFolderMenuId: null,
    pendingDeleteFolder: null,

    init() {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        try {
          const parsed = JSON.parse(saved);
          if (Array.isArray(parsed.buckets) && parsed.buckets.length > 0) {
            this.state = parsed;
          }
        } catch (_) {
          this.state = createInitialState();
        }
      }

      const params = new URLSearchParams(window.location.search);
      const bucketParam = params.get('bucket');
      if (bucketParam) {
        const match = this.state.buckets.find((b) => b.name === bucketParam);
        if (match) this.selectedBucketId = match.id;
      }

      this.persist();
    },

    persist() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(this.state));
    },

    selectBucket(bucketId) {
      this.selectedBucketId = bucketId;
      this.selectedFolderId = null;
      this.searchQuery = '';
    },

    currentBucket() {
      return this.state.buckets.find((b) => b.id === this.selectedBucketId) || this.state.buckets[0];
    },

    currentFolder() {
      if (!this.selectedFolderId) return null;
      return this.state.folders.find((f) => f.id === this.selectedFolderId && f.bucketId === this.selectedBucketId) || null;
    },

    openFolder(folderId) {
      this.selectedFolderId = folderId;
      this.searchQuery = '';
    },

    exitFolder() {
      this.selectedFolderId = null;
      this.searchQuery = '';
    },

    activeHeading() {
      const folder = this.currentFolder();
      return folder ? folder.name : this.currentBucket()?.name;
    },

    activeDescription() {
      const folder = this.currentFolder();
      if (folder) {
        return folder.description || `Penyimpanan dokumen pada folder ${folder.name}`;
      }
      return this.currentBucket()?.description || '';
    },

    uploadTargetLabel() {
      const bucketName = this.currentBucket()?.name || 'bucket';
      const folder = this.currentFolder();
      return folder ? `${bucketName} > ${folder.name}` : bucketName;
    },

    visibleFolders() {
      if (this.currentFolder() !== null) return [];
      return this.state.folders.filter((f) => f.bucketId === this.selectedBucketId);
    },

    bucketFolderCount(bucketId) {
      return this.state.folders.filter((f) => f.bucketId === bucketId).length;
    },

    folderDocCount(folderId) {
      return this.state.files.filter((item) => item.folderId === folderId).length;
    },

    folderLabel(folderId) {
      if (!folderId) return 'Root Bucket';
      const folder = this.state.folders.find((f) => f.id === folderId);
      return folder ? folder.name : 'Root Bucket';
    },

    fileFormat(fileName) {
      if (!fileName) return '-';
      const parts = fileName.split('.');
      return parts.length > 1 ? parts.pop().toLowerCase() : '-';
    },

    totalUsedSizeLabel() {
      const totalBytes = this.state.files.reduce((acc, item) => acc + (item.sizeBytes || 0), 0);
      if (totalBytes <= 1843) return '1.8 KB';
      return formatSize(totalBytes);
    },

    filteredFiles() {
      const q = this.searchQuery.trim().toLowerCase();
      return this.state.files.filter((file) => {
        if (file.bucketId !== this.selectedBucketId) return false;
        if (this.selectedFolderId && file.folderId !== this.selectedFolderId) return false;
        if (!q) return true;
        return (
          file.name.toLowerCase().includes(q) ||
          this.folderLabel(file.folderId).toLowerCase().includes(q) ||
          this.fileFormat(file.name).toLowerCase().includes(q)
        );
      });
    },

    createBucket() {
      const slug = this.newBucketName
        .trim()
        .toLowerCase()
        .replace(/[^a-z0-9-]+/g, '-')
        .replace(/^-+|-+$/g, '');
      if (!slug) return;

      const id = 'b-' + Date.now();
      this.state.buckets.push({
        id,
        name: slug,
        description: this.newBucketDesc.trim() || 'Penyimpanan dokumen institusi'
      });
      this.selectedBucketId = id;
      this.selectedFolderId = null;
      this.newBucketName = '';
      this.newBucketDesc = '';
      this.showNewBucketModal = false;
      this.persist();
    },

    deleteCurrentBucket() {
      if (this.state.buckets.length <= 1) return;
      const target = this.currentBucket();
      this.state.buckets = this.state.buckets.filter((b) => b.id !== target.id);
      this.state.folders = this.state.folders.filter((f) => f.bucketId !== target.id);
      this.state.files = this.state.files.filter((item) => item.bucketId !== target.id);
      this.selectedBucketId = this.state.buckets[0].id;
      this.selectedFolderId = null;
      this.persist();
    },

    createFolder() {
      const clean = this.newFolderName
        .trim()
        .replace(/\s+/g, '_')
        .replace(/[^a-zA-Z0-9_-]+/g, '');
      if (!clean) return;

      this.state.folders.push({
        id: 'f-' + Date.now(),
        bucketId: this.selectedBucketId,
        name: clean,
        description: this.newFolderDesc.trim() || `Penyimpanan berkas pada folder ${clean}`
      });
      this.newFolderName = '';
      this.newFolderDesc = '';
      this.showNewFolderModal = false;
      this.persist();
    },

    // Menampilkan atau menyembunyikan menu folder
    toggleFolderMenu(folderId) {
      this.openFolderMenuId = this.openFolderMenuId === folderId ? null : folderId;
    },

    // Menyimpan folder yang akan dihapus untuk konfirmasi
    askDeleteFolder(folder) {
      this.pendingDeleteFolder = folder;
    },

    // Menghapus folder setelah pengguna mengonfirmasi
    confirmDeleteFolder() {
      if (!this.pendingDeleteFolder) return;

      const folderId = this.pendingDeleteFolder.id;

      this.state.folders = this.state.folders.filter((f) => f.id !== folderId);
      this.state.files = this.state.files.filter((item) => item.folderId !== folderId);

      if (this.selectedFolderId === folderId) {
        this.selectedFolderId = null;
      }

      this.pendingDeleteFolder = null;
      this.persist();
    },

    registerUploadedFiles(fileList) {
      if (!fileList || fileList.length === 0) return;
      const allowedExt = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg'];
      const maxBytes = 10 * 1024 * 1024;
      const today = new Date().toISOString().slice(0, 10);

      Array.from(fileList).forEach((file, idx) => {
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!allowedExt.includes(ext) || file.size > maxBytes) return;

        const targetFolder =
          this.selectedFolderId ||
          this.state.folders.find((f) => f.bucketId === this.selectedBucketId)?.id ||
          null;

        this.state.files.unshift({
          id: 'doc-' + Date.now() + '-' + idx,
          bucketId: this.selectedBucketId,
          folderId: targetFolder,
          name: file.name,
          sizeBytes: file.size,
          sizeLabel: formatSize(file.size),
          updatedAt: today
        });
      });

      this.persist();
    },

    handleFileInputChange(event) {
      this.registerUploadedFiles(event.target.files);
      event.target.value = '';
    },

    handleDrop(event) {
      this.isDragging = false;
      this.registerUploadedFiles(event.dataTransfer?.files);
    },

    openDocument(file) {
      this.activeDocument = file;
    },

    downloadDocument(file) {
      if (!file) return;
      const content = [
        'Balai Akademik Nusantara — Bucket Storage',
        `Bucket : ${this.currentBucket()?.name || ''}`,
        `Folder : ${this.folderLabel(file.folderId)}`,
        `Dokumen: ${file.name}`,
        `Format : ${this.fileFormat(file.name)}`,
        `Ukuran : ${file.sizeLabel}`,
        `Tanggal: ${file.updatedAt}`
      ].join('\n');

      const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = `${file.name}.txt`;
      link.click();
      URL.revokeObjectURL(url);
    },

    deleteFile(fileId) {
      this.state.files = this.state.files.filter((item) => item.id !== fileId);
      if (this.activeDocument?.id === fileId) {
        this.activeDocument = null;
      }
      this.persist();
    }
  };
}
