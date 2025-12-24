<?php

use Illuminate\Support\Facades\Route;
use App\Models\SyaratPendaftaran;

// --- Controller Utama & Auth ---
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingPpdbController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// --- Controller Settings ---
use App\Http\Controllers\Admin\Settings\ApiSettingsController;
use App\Http\Controllers\Admin\Settings\SekolahController;

// --- Controller Kepegawaian ---
use App\Http\Controllers\Admin\Kepegawaian\GtkController;
use App\Http\Controllers\Admin\Kepegawaian\TugasPegawaiController;

// --- Controller Akademik ---
use App\Http\Controllers\Admin\Akademik\TapelController;
use App\Http\Controllers\Admin\Akademik\JurusanController;
use App\Http\Controllers\Admin\Akademik\MapelController;
use App\Http\Controllers\Admin\Akademik\EkstrakurikulerController;
use App\Http\Controllers\Admin\Akademik\JadwalPelajaranController;

// --- Controller Kesiswaan (PPDB) ---
use App\Http\Controllers\Admin\Kesiswaan\ppdb\DaftarPesertaDidikBaruController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\DaftarCalonPesertaDidikController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\PemberianNisController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\FormulirPendaftaranController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\JalurController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\TingkatPendaftaranController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\KompetensiPendaftaranController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\KelasPendaftaranController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\LaporanPendaftaranController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\LaporanQuotaController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\PenempatanKelasController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\QuotaController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\SyaratController;
use App\Http\Controllers\Admin\Kesiswaan\ppdb\TahunPpdbController;

// --- Controller Kesiswaan (Siswa) ---
use App\Http\Controllers\Admin\Kesiswaan\SiswaController;

// --- Controller Indisipliner ---
use App\Http\Controllers\Admin\Indisipliner\IndisiplinerGtkController;
use App\Http\Controllers\Admin\Indisipliner\IndisiplinerSiswaController;

// --- Controller Absensi ---
use App\Http\Controllers\Admin\Absensi\AbsensiSiswaController;
use App\Http\Controllers\Admin\Absensi\AbsensiGtkController;
use App\Http\Controllers\Admin\Absensi\AbsensiMapelController;
use App\Http\Controllers\Admin\Absensi\IzinSiswaController; 

// --- Controller Pengaturan & Laporan Absensi ---
use App\Http\Controllers\Admin\Pengaturan\HariLiburController;
use App\Http\Controllers\Admin\Pengaturan\PengaturanAbsensiController;
use App\Http\Controllers\Admin\Laporan\LaporanAbsensiController;

// --- Controller Landing Page Admin ---
use App\Http\Controllers\Admin\Landing\PpdbController;
use App\Http\Controllers\Admin\Landing\LandingSliderController;

/*
|--------------------------------------------------------------------------
| Rute Web Utama (Frontend Public)
|--------------------------------------------------------------------------
*/

// Halaman Depan
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rute Detail Public
Route::get('/sambutan-kepala-sekolah', [HomeController::class, 'sambutanLengkap'])->name('sambutan.lengkap');
Route::get('/jurusan/{id}', [\App\Http\Controllers\HomeController::class, 'showJurusan'])->name('jurusan.show');
Route::get('/prestasi/{id}', [\App\Http\Controllers\HomeController::class, 'showPrestasi'])->name('prestasi.show');
Route::get('/fasilitas-sekolah', [\App\Http\Controllers\HomeController::class, 'fasilitasSemua'])->name('fasilitas.semua');
Route::get('/berita/{id}', [\App\Http\Controllers\HomeController::class, 'showBerita'])->name('berita.show');

// Tambahkan baris ini di dalam Rute Web Utama (Frontend Public)
Route::get('/profil-sekolah', [HomeController::class, 'profilSekolah'])->name('profil.sekolah');

// Di bagian Rute Web Utama (Frontend Public)
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// [BARU] Route Galeri Lengkap
Route::get('/galeri', [\App\Http\Controllers\HomeController::class, 'galeriLengkap'])->name('galeri.index');

// --- Rute Pengecekan Jadwal PPDB ---
Route::get('/cek-status-ppdb', [LandingPpdbController::class, 'cekStatusPpdb'])->name('ppdb.cek_status');
Route::get('/ppdb-tutup', [LandingPpdbController::class, 'halamanTutup'])->name('ppdb.tutup');

// --- Rute Auth ---
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Rute Panel Landing PPDB (Frontend Public)
|--------------------------------------------------------------------------
*/
// Prefix /ppdb
Route::prefix('ppdb')->name('ppdb.')->group(function() {
    Route::get('/', [LandingPpdbController::class, 'beranda'])->name('beranda');
    Route::get('/kompetensi-keahlian', [LandingPpdbController::class, 'kompetensiKeahlian'])->name('kompetensiKeahlian');
    Route::get('/daftar-calon-siswa', [LandingPpdbController::class, 'daftarCalonSiswa'])->name('daftarCalonSiswa');
    Route::get('/formulir-pendaftaran', [LandingPpdbController::class, 'formulirPendaftaran'])->name('formulirPendaftaran');
    Route::get('/kontak', [LandingPpdbController::class, 'kontak'])->name('kontak');

    // API Internal Form Pendaftaran
    Route::get('/api/syarat-by-jalur/{jalurId}', function ($jalurId) {
        return SyaratPendaftaran::where('is_active', true)
            ->where('jalurPendaftaran_id', $jalurId)
            ->select('id', 'syarat', 'is_active')
            ->get();
    });

    // Submit Form
    Route::post('/formulir-pendaftaran/store', [LandingPpdbController::class, 'formulirStore'])->name('formulir.store');
});


/*
|--------------------------------------------------------------------------
| Grup Rute untuk Panel Admin (Backend)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // --- GRUP PENGATURAN UMUM ---
    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('sekolah', [SekolahController::class, 'index'])->name('sekolah.index');
        Route::put('sekolah', [SekolahController::class, 'update'])->name('sekolah.update');
        Route::get('/webservice', [ApiSettingsController::class, 'index'])->name('webservice.index');
    });

    // --- GRUP KEPEGAWAIAN (GTK) ---
    Route::prefix('kepegawaian')->name('kepegawaian.')->group(function () {
        Route::prefix('guru')->name('guru.')->controller(GtkController::class)->group(function () {
            Route::get('/', 'indexGuru')->name('index');
            Route::get('/export/excel', 'exportGuruExcel')->name('export.excel');
        });

        Route::prefix('tenaga-kependidikan')->name('tendik.')->controller(GtkController::class)->group(function () {
            Route::get('/', 'indexTendik')->name('index');
            Route::get('/export/excel', 'exportTendikExcel')->name('export.excel');
        });

        Route::get('/gtk/show-multiple', [GtkController::class, 'showMultiple'])->name('gtk.show-multiple');
        Route::get('gtk/cetak-pdf/{id}', [GtkController::class, 'cetakPdf'])->name('gtk.cetak_pdf');
        Route::get('gtk/cetak-pdf-multiple', [GtkController::class, 'cetakPdfMultiple'])->name('gtk.cetak_pdf_multiple');
        Route::post('gtk/{id}/upload-media', [GtkController::class, 'uploadMedia'])->name('gtk.upload_media');

        Route::resource('tugas-pegawai', TugasPegawaiController::class)->except(['create', 'edit', 'show']);
    });

    // --- GRUP AKADEMIK ---
    Route::prefix('akademik')->name('akademik.')->group(function () {
        Route::get('tapel', [TapelController::class, 'index'])->name('tapel.index');
        Route::get('tapel/sinkron', [TapelController::class, 'sinkron'])->name('tapel.sinkron');
        Route::post('tapel/aktif/{id}', [TapelController::class, 'setAktif'])->name('tapel.aktif');
        
        Route::resource('jurusan', JurusanController::class)->only(['index']);
        Route::get('mapel', [MapelController::class, 'index'])->name('mapel.index');
        Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('ekskul.index');
        
        Route::resource('jadwal-pelajaran', JadwalPelajaranController::class);
        Route::get('jadwal-pelajaran/{id}/json', [JadwalPelajaranController::class, 'getJadwalJson'])->name('jadwal-pelajaran.json');
    });

    // --- GRUP KESISWAAN ---
    Route::prefix('kesiswaan')->name('kesiswaan.')->group(function() {
        Route::get('/siswa/{siswa}/cetak-kartu', [SiswaController::class, 'cetakKartu'])->name('siswa.cetak_kartu');
        Route::get('/cetak-kartu-massal', [SiswaController::class, 'showCetakMassalIndex'])->name('siswa.cetak_massal_index');
        Route::get('/cetak-kartu-massal/{rombel}', [SiswaController::class, 'cetakKartuMassal'])->name('siswa.cetak_massal_show');
        Route::resource('siswa', SiswaController::class);
        
        Route::prefix('ppdb')->name('ppdb.')->group(function () {
            Route::resource('tahun-ppdb', TahunPpdbController::class);
            Route::post('/tahun-ppdb/{id}/toggle-active', [TahunPpdbController::class, 'toggleActive'])->name('tahun-ppdb.toggleActive');

            Route::resource('jalur-ppdb', JalurController::class);
            Route::post('/jalur-ppdb/{id}/toggle-active', [JalurController::class, 'toggleActive'])->name('jalur-ppdb.toggleActive');

            Route::resource('tingkat-ppdb', TingkatPendaftaranController::class);
            Route::post('/tingkat-ppdb/{id}/toggle-active', [TingkatPendaftaranController::class, 'toggleActive'])->name('tingkat-ppdb.toggleActive');

            Route::resource('kompetensi-ppdb', KompetensiPendaftaranController::class);
            Route::resource('kelas-ppdb', KelasPendaftaranController::class);
            Route::resource('quota-ppdb', QuotaController::class);

            Route::resource('syarat-ppdb', SyaratController::class);
            Route::post('/syarat-ppdb/{id}/toggle-active', [SyaratController::class, 'toggleActive'])->name('syarat-ppdb.toggleActive');
            Route::get('/get-syarat/{jalurId}', [SyaratController::class, 'getByJalur'])->name('ppdb.get-syarat');

            Route::resource('formulir-ppdb', FormulirPendaftaranController::class);
            Route::patch('update-status/{id}', [FormulirPendaftaranController::class, 'updateStatus'])->name('updateStatus');

            Route::get('pemberian-nis/generate', [PemberianNisController::class, 'generate'])->name('pemberian-nis.generate');
            Route::resource('pemberian-nis', PemberianNisController::class);

            Route::get('daftar-calon/resi/{id}', [DaftarCalonPesertaDidikController::class, 'resi'])->name('daftar_calon.resi');
            Route::resource('daftar-calon-peserta-didik', DaftarCalonPesertaDidikController::class);
            Route::resource('daftar-peserta-didik-baru', DaftarPesertaDidikBaruController::class);

            Route::resource('penempatan-kelas', PenempatanKelasController::class);
            Route::post('penempatan-kelas/update-kelas', [PenempatanKelasController::class, 'updateKelas'])->name('penempatan-kelas.update-kelas');

            Route::resource('laporan-pendaftaran', LaporanPendaftaranController::class);
            Route::resource('laporan-quota', LaporanQuotaController::class);
        });
    });

    // --- GRUP INDISIPLINER ---
    Route::prefix('indisipliner')->name('indisipliner.')->group(function () {
        Route::prefix('guru')->name('guru.')->group(function () {
            Route::get('/daftar', [IndisiplinerGtkController::class, 'daftarIndex'])->name('daftar.index');
            Route::post('/daftar', [IndisiplinerGtkController::class, 'store'])->name('daftar.store');
            Route::delete('/daftar/{pelanggaran}', [IndisiplinerGtkController::class, 'destroy'])->name('daftar.destroy');
            
            Route::get('/pengaturan', [IndisiplinerGtkController::class, 'pengaturanIndex'])->name('pengaturan.index');
            Route::post('/pengaturan/kategori', [IndisiplinerGtkController::class, 'storeKategori'])->name('pengaturan.kategori.store');
            Route::post('/pengaturan/poin', [IndisiplinerGtkController::class, 'storePoin'])->name('pengaturan.poin.store');
            Route::put('/pengaturan/poin/{id}', [IndisiplinerGtkController::class, 'updatePoin'])->name('pengaturan.poin.update');
            Route::delete('/pengaturan/poin/{id}', [IndisiplinerGtkController::class, 'destroyPoin'])->name('pengaturan.poin.destroy');
            
            Route::post('/pengaturan/sanksi', [IndisiplinerGtkController::class, 'storeSanksi'])->name('pengaturan.sanksi.store');
            Route::put('/pengaturan/sanksi/{id}', [IndisiplinerGtkController::class, 'updateSanksi'])->name('pengaturan.sanksi.update');
            Route::delete('/pengaturan/sanksi/{id}', [IndisiplinerGtkController::class, 'destroySanksi'])->name('pengaturan.sanksi.destroy');
            
            Route::get('/rekapitulasi', [IndisiplinerGtkController::class, 'rekapitulasiIndex'])->name('rekapitulasi.index');
            Route::get('/rekapitulasi/cetak/semua', [IndisiplinerGtkController::class, 'cetakSemua'])->name('rekapitulasi.cetak.semua');
            Route::get('/rekapitulasi/cetak/{namaGuru}', [IndisiplinerGtkController::class, 'cetakIndividu'])->name('rekapitulasi.cetak.individu');
        });

        Route::prefix('siswa')->name('siswa.')->group(function () {
            Route::get('pengaturan', [IndisiplinerSiswaController::class, 'pengaturanIndex'])->name('pengaturan.index');
            Route::post('pengaturan/kategori', [IndisiplinerSiswaController::class, 'storeKategori'])->name('pengaturan.kategori.store');
            Route::put('pengaturan/kategori/{pelanggaranKategori}', [IndisiplinerSiswaController::class, 'updateKategori'])->name('pengaturan.kategori.update');
            Route::delete('pengaturan/kategori/{pelanggaranKategori}', [IndisiplinerSiswaController::class, 'destroyKategori'])->name('pengaturan.kategori.destroy');

            Route::post('pengaturan/poin', [IndisiplinerSiswaController::class, 'storePoin'])->name('pengaturan.poin.store');
            Route::put('pengaturan/poin/{pelanggaranPoin}', [IndisiplinerSiswaController::class, 'updatePoin'])->name('pengaturan.poin.update');
            Route::delete('pengaturan/poin/{pelanggaranPoin}', [IndisiplinerSiswaController::class, 'destroyPoin'])->name('pengaturan.poin.destroy');

            Route::post('pengaturan/sanksi', [IndisiplinerSiswaController::class, 'storeSanksi'])->name('pengaturan.sanksi.store');
            Route::put('pengaturan/sanksi/{pelanggaranSanksi}', [IndisiplinerSiswaController::class, 'updateSanksi'])->name('pengaturan.sanksi.update');
            Route::delete('pengaturan/sanksi/{pelanggaranSanksi}', [IndisiplinerSiswaController::class, 'destroySanksi'])->name('pengaturan.sanksi.destroy');

            Route::get('daftar', [IndisiplinerSiswaController::class, 'daftarIndex'])->name('daftar.index');
            Route::post('daftar', [IndisiplinerSiswaController::class, 'store'])->name('daftar.store');
            Route::delete('daftar/{pelanggaran}', [IndisiplinerSiswaController::class, 'destroy'])->name('daftar.destroy');

            Route::get('get-rombel-details/{rombelId}', [IndisiplinerSiswaController::class, 'getRombelDetails'])->name('getRombelDetails');
            Route::get('get-rombels-by-tingkat', [IndisiplinerSiswaController::class, 'getRombelsByTingkat'])->name('getRombelsByTingkat');
            Route::get('get-siswa-by-qr/{qrToken}', [IndisiplinerSiswaController::class, 'findSiswaByQr'])->name('getSiswaByQr');

            Route::get('kiosk', [IndisiplinerSiswaController::class, 'kioskIndex'])->name('kiosk.index');
            Route::get('/api/kiosk-find-siswa/{qrToken}', [IndisiplinerSiswaController::class, 'kioskFindSiswa'])->name('kiosk.findSiswa');
            Route::post('/api/kiosk-store', [IndisiplinerSiswaController::class, 'kioskStore'])->name('kiosk.store');

            Route::get('rekapitulasi', [IndisiplinerSiswaController::class, 'rekapitulasiIndex'])->name('rekapitulasi.index');
        });
    });

    // --- GRUP MANAJEMEN LANDING PAGE ---
    Route::resource('/landing/slider', LandingSliderController::class, ['as' => 'landing']);
    
    Route::get('/landing/sambutan', [App\Http\Controllers\Admin\Landing\SambutanController::class, 'index'])->name('landing.sambutan.index');
    Route::post('/landing/sambutan', [App\Http\Controllers\Admin\Landing\SambutanController::class, 'update'])->name('landing.sambutan.update');

    Route::resource('/landing/fasilitas', \App\Http\Controllers\Admin\Landing\FasilitasController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);
    Route::resource('/landing/jurusan', \App\Http\Controllers\Admin\Landing\JurusanController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);
    Route::resource('/landing/berita', \App\Http\Controllers\Admin\Landing\BeritaController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);
    Route::resource('/landing/prestasi', \App\Http\Controllers\Admin\Landing\PrestasiController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);
    Route::resource('/landing/galeri', \App\Http\Controllers\Admin\Landing\GaleriController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);
    Route::resource('/landing/mitra', \App\Http\Controllers\Admin\Landing\MitraController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);

    Route::put('/landing/testimoni/{id}/toggle', [\App\Http\Controllers\Admin\Landing\TestimoniController::class, 'toggleStatus'])->name('landing.testimoni.toggle');
    Route::resource('/landing/testimoni', \App\Http\Controllers\Admin\Landing\TestimoniController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);

    Route::resource('/landing/ekstrakurikuler', \App\Http\Controllers\Admin\Landing\EkstrakurikulerController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);
    Route::resource('/landing/agenda', \App\Http\Controllers\Admin\Landing\AgendaController::class, ['as' => 'landing'])->except(['create', 'edit', 'show']);
    
    Route::prefix('ppdb')->name('ppdb.')->group(function () {
        Route::resource('landing', PpdbController::class);
        Route::post('submit', [PpdbController::class, 'submitForm'])->name('submit');
    });

    // --- GRUP LAPORAN & PENGATURAN ABSENSI ---
    Route::prefix('laporan')->name('laporan.')->group(function() {
        Route::get('absensi', [LaporanAbsensiController::class, 'index'])->name('absensi.index');
        Route::get('absensi/dashboard', [LaporanAbsensiController::class, 'dashboard'])->name('absensi.dashboard');
        Route::get('absensi/export', [LaporanAbsensiController::class, 'export'])->name('absensi.export');
        Route::get('absensi/tanpa-pulang', [LaporanAbsensiController::class, 'laporanTanpaPulang'])->name('absensi.tanpa_pulang');
        Route::get('absensi/bulanan', [LaporanAbsensiController::class, 'laporanBulanan'])->name('absensi.bulanan');
    });

    Route::prefix('pengaturan')->name('pengaturan.')->group(function() {
        Route::get('absensi', [PengaturanAbsensiController::class, 'edit'])->name('absensi.edit');
        Route::put('absensi', [PengaturanAbsensiController::class, 'update'])->name('absensi.update');
        Route::resource('hari-libur', HariLiburController::class)->except(['show', 'edit', 'update']);
    });

    // --- GRUP ABSENSI ---
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::prefix('gtk')->name('gtk.')->group(function() {
            Route::get('scanner', [AbsensiGtkController::class, 'showScanner'])->name('scanner');
            Route::post('scan-handler', [AbsensiGtkController::class, 'handleScan'])->name('scan');
            Route::get('api/get_todays_scans', [AbsensiGtkController::class, 'getTodaysScans'])->name('get_todays_scans');
            Route::get('api/get_recent_scans', [AbsensiGtkController::class, 'getRecentScans'])->name('get_recent_scans');
            Route::get('api/get_unscanned_data', [AbsensiGtkController::class, 'getUnscanned_data'])->name('get_unscanned_data');

            Route::get('manual', [AbsensiGtkController::class, 'index'])->name('index');
            Route::post('manual', [AbsensiGtkController::class, 'store'])->name('store');
            Route::get('laporan', [AbsensiGtkController::class, 'laporan'])->name('laporan');
        });

        Route::prefix('siswa')->name('siswa.')->group(function() {
            Route::get('/todays-scans', [AbsensiSiswaController::class, 'getTodaysScans'])->name('get_todays_scans');
            Route::get('/get-recent-scans', [AbsensiSiswaController::class, 'getRecentScans'])->name('get_recent_scans');
            Route::get('/absensi/get-unscanned-data', [AbsensiSiswaController::class, 'getUnscannedData'])->name('get_unscanned_data');
            
            Route::get('/', [AbsensiSiswaController::class, 'index'])->name('index');
            Route::get('/form', [AbsensiSiswaController::class, 'show'])->name('show_form');
            Route::post('/', [AbsensiSiswaController::class, 'store'])->name('store');
            
            Route::get('/scanner', [AbsensiSiswaController::class, 'showScanner'])->name('show_scanner');
            Route::post('/handle-scan', [AbsensiSiswaController::class, 'handleScan'])->name('handle_scan');
        });

        Route::resource('izin-siswa', IzinSiswaController::class);
        
        Route::get('mapel', [AbsensiMapelController::class, 'index'])->name('mapel.index');
        Route::get('mapel/show', [AbsensiMapelController::class, 'show'])->name('mapel.show');
        Route::post('mapel/store', [AbsensiMapelController::class, 'store'])->name('mapel.store');
    });

}); 

Route::post('/testimoni-kirim', [HomeController::class, 'storeTestimoni'])->name('testimoni.store');

require __DIR__ . '/auth.php';