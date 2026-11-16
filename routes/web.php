<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\PengajuanSuratController;
use App\Http\Controllers\ProfilDesaController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PertanyaanUmumController;
use App\Http\Controllers\PendaftaranUmkmController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengajuanSayaController;
use App\Http\Controllers\ProfilMasyarakatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\UMKMController;
use App\Http\Controllers\Admin\UMKMController as AdminUMKMController;
use App\Http\Controllers\Admin\PengajuanSuratController as AdminPengajuanSuratController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\PertanyaanUmumController as AdminPertanyaanUmumController;
use App\Http\Controllers\Admin\PendaftaranUmkmController as AdminPendaftaranUmkmController;
use App\Http\Controllers\Admin\JenisSuratController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProfilDesaController as AdminProfilDesaController;
use App\Http\Controllers\Admin\StrukturDesaController as AdminStrukturDesaController;
use App\Http\Controllers\Admin\BudayaController;
use App\Http\Controllers\Admin\AcaraController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\WisataController;
use App\Models\UMKMModel;
use App\Models\PengaturanModel;
use App\Models\StrukturDesaModel;
use App\Models\BudayaModel;
use App\Models\GaleriModel;
use App\Models\AcaraModel;
use App\Models\BeritaModel;
use App\Models\WisataModel;

// ── Frontend Routes ─────────────────────────────────────────────────────────

// Sitemap XML — harus diakses sebelum route lain agar tidak tertutup wildcard
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Home
Route::get('/', function () {
    $settings = [
        'stat_luas'     => PengaturanModel::get('stat_luas', '1240'),
        'stat_penduduk' => PengaturanModel::get('stat_penduduk', '4850'),
        'stat_umkm'     => PengaturanModel::get('stat_umkm', '35'),
        'stat_kk'       => PengaturanModel::get('stat_kk', '1250'),
        'stat_rtrw'     => PengaturanModel::get('stat_rtrw', '24'),
        'stat_dusun'    => PengaturanModel::get('stat_dusun', '4'),
    ];
    $umkms   = UMKMModel::where('is_active', true)->orderBy('urutan')->orderBy('produk_id')->take(6)->get();
    $budayas = BudayaModel::orderBy('urutan')->orderBy('budaya_id')->take(3)->get();
    $wisatas = WisataModel::where('is_active', true)->orderBy('urutan')->orderBy('wisata_id')->take(3)->get();
    $beritas = BeritaModel::where('is_published', true)->orderBy('published_at', 'desc')->take(3)->get();
    $galeris = GaleriModel::where('is_active', true)->orderBy('urutan')->orderBy('galeri_id')->take(6)->get();

    return view('pages.home', compact('settings', 'umkms', 'budayas', 'wisatas', 'beritas', 'galeris'));
})->name('home');

// Profil Desa — seluruh konten dikelola melalui dashboard Administrator
Route::get('/profil-desa', [ProfilDesaController::class, 'index'])->name('profil.desa');
Route::get('/tentang-desa', [ProfilDesaController::class, 'index'])->name('tentang');
Route::get('/tentang-kami', [ProfilDesaController::class, 'index'])->name('tentang.kami');

// Struktur Desa — halaman terpisah (SRS-F-003.1 Lihat Struktur Desa)
Route::get('/struktur-desa', function () {
    $struktur = StrukturDesaModel::orderBy('urutan')->orderBy('struktur_desa_id')->get();
    return view('pages.struktur-desa', compact('struktur'));
})->name('struktur.desa');

// UMKM – View UMKM (SRS-F-005)
Route::get('/umkm', [UMKMController::class, 'index'])->name('umkm');
Route::get('/umkm/jenis/{jenis}', [UMKMController::class, 'jenis'])->name('umkm.jenis');
Route::get('/umkm/{slug}', [UMKMController::class, 'detail'])->name('umkm.detail');

// Budaya
Route::get('/budaya', function () {
    $budayas = BudayaModel::orderBy('urutan')->orderBy('budaya_id')->get();
    return view('pages.budaya', compact('budayas'));
})->name('budaya');

// Budaya Detail — SEO-friendly slug URL
Route::get('/budaya/{slug}', function ($slug) {
    if (is_numeric($slug)) {
        $budaya = BudayaModel::find((int)$slug);
        if ($budaya && $budaya->slug) {
            return redirect()->route('budaya.detail', $budaya->slug, 301);
        }
        abort(404);
    }

    $budaya = BudayaModel::where('slug', $slug)->first();

    if (!$budaya && BudayaModel::count() === 0) {
        $fallbacks = [
            'ruwatan-bumi-hajat-bumi' => [
                'id' => 1,
                'slug' => 'ruwatan-bumi-hajat-bumi',
                'title' => 'Ruwatan Bumi (Hajat Bumi)',
                'kategori' => 'Upacara Adat',
                'excerpt' => 'Upacara adat tanda syukur hasil bumi pertanian desa yang melimpah.',
                'desc' => 'Tradisi Ruwatan Bumi (atau Hajat Bumi) diadakan setahun sekali setelah panen raya sebagai wujud syukur masyarakat Desa Jambelaer kepada Tuhan Yang Maha Esa atas kelimpahan hasil bumi pertanian. Upacara adat diisi dengan mengarak tumpeng besar, doa bersama para sepuh desa, pagelaran wayang golek, serta saling bertukar hidangan makanan antar tetangga untuk mempererat silaturahmi gotong royong.',
                'img_url' => asset('uploads/budaya/budaya_1785592627_6a6dfb33c94c1.jpg'),
            ],
            'musik-tradisional-tutunggulan' => [
                'id' => 5,
                'slug' => 'musik-tradisional-tutunggulan',
                'title' => 'Musik Tradisional Tutunggulan',
                'kategori' => 'Musik Tradisional',
                'excerpt' => 'Seni menabuh lesung padi tradisional menghasilkan harmoni ritmis yang indah.',
                'desc' => 'Tutunggulan adalah salah satu kesenian musik tradisional khas Sunda yang menggunakan alat musik berupa alu dan lesung kayu pembumbung padi. Alat musik ini dimainkan dengan cara dipukul sehingga menghasilkan irama ritmis yang harmonis dan penuh semangat.',
                'img_url' => asset('uploads/budaya/budaya_1785592504_6a6dfab8a22e4.jpeg'),
            ],
            'milangkala-karnaval-desa' => [
                'id' => 11,
                'slug' => 'milangkala-karnaval-desa',
                'title' => 'Milangkala & Karnaval Desa',
                'kategori' => 'Festival Tahunan',
                'excerpt' => 'Peringatan hari lahir desa yang diramaikan pawai budaya kreasi warga.',
                'desc' => 'Milangkala atau hari jadi Desa Jambelaer dirayakan meriah setiap tahun dengan karnaval budaya. Setiap dusun bergotong royong membuat hiasan replika hasil bumi, memakai pakaian adat sunda pengantin atau kebaya, serta memamerkan kesenian kreasi masing-masing dusun dalam parade keliling sepanjang jalan desa.',
                'img_url' => asset('uploads/budaya/budaya_1788695818_6a9d550a42877.png'),
            ],
        ];

        if (isset($fallbacks[$slug])) {
            $budaya = (object) $fallbacks[$slug];
        }
    }

    if (!$budaya) {
        abort(404);
    }

    $rekomendasi = [];
    if (BudayaModel::count() > 0) {
        $rekomendasi = BudayaModel::where('slug', '!=', $slug)->orderBy('urutan')->take(3)->get();
    } else {
        $allFallbacks = [
            'ruwatan-bumi-hajat-bumi'      => (object)['id' => 1, 'slug' => 'ruwatan-bumi-hajat-bumi', 'title' => 'Ruwatan Bumi (Hajat Bumi)', 'kategori' => 'Upacara Adat', 'img_url' => asset('uploads/budaya/budaya_1785592627_6a6dfb33c94c1.jpg'), 'excerpt' => 'Upacara adat tanda syukur hasil bumi.'],
            'musik-tradisional-tutunggulan' => (object)['id' => 5, 'slug' => 'musik-tradisional-tutunggulan', 'title' => 'Musik Tradisional Tutunggulan', 'kategori' => 'Musik Tradisional', 'img_url' => asset('uploads/budaya/budaya_1785592504_6a6dfab8a22e4.jpeg'), 'excerpt' => 'Seni menabuh lesung padi tradisional.'],
            'milangkala-karnaval-desa'      => (object)['id' => 11, 'slug' => 'milangkala-karnaval-desa', 'title' => 'Milangkala & Karnaval Desa', 'kategori' => 'Festival Tahunan', 'img_url' => asset('uploads/budaya/budaya_1788695818_6a9d550a42877.png'), 'excerpt' => 'Peringatan hari lahir desa.'],
        ];
        unset($allFallbacks[$slug]);
        $rekomendasi = array_values($allFallbacks);
    }

    return view('pages.budaya-detail', compact('budaya', 'rekomendasi'));
})->name('budaya.detail');

// Wisata
Route::get('/wisata', function () {
    $wisatas = WisataModel::where('is_active', true)->orderBy('urutan')->orderBy('wisata_id')->get();
    $kategoriList = WisataModel::kategoriList();
    return view('pages.wisata', compact('wisatas', 'kategoriList'));
})->name('wisata');

Route::get('/wisata/{slug}', function ($slug) {
    $wisata = WisataModel::where('slug', $slug)->where('is_active', true)->firstOrFail();
    $rekomendasi = WisataModel::where('is_active', true)
        ->where('wisata_id', '!=', $wisata->wisata_id)
        ->orderBy('urutan')
        ->take(3)
        ->get();
    return view('pages.wisata-detail', compact('wisata', 'rekomendasi'));
})->name('wisata.detail');

// Galeri – Daftar foto galeri desa
Route::get('/galeri', function () {
    $galeris      = GaleriModel::where('is_active', true)->orderBy('urutan')->orderBy('galeri_id')->get();
    $kategoriList = GaleriModel::kategoriList();
    return view('pages.galeri', compact('galeris', 'kategoriList'));
})->name('galeri');

// Galeri – Detail foto SEO-friendly slug
Route::get('/galeri/{slug}', function ($slug) {
    if (is_numeric($slug)) {
        $foto = GaleriModel::where('is_active', true)->find((int)$slug);
        if ($foto && $foto->slug) {
            return redirect()->route('galeri.detail', $foto->slug, 301);
        }
        if (!$foto) abort(404);
    } else {
        $foto = GaleriModel::where('slug', $slug)->where('is_active', true)->firstOrFail();
    }

    $lainnya = GaleriModel::where('is_active', true)
        ->where('galeri_id', '!=', $foto->galeri_id)
        ->where('kategori', $foto->kategori)
        ->orderBy('urutan')
        ->take(6)
        ->get();

    return view('pages.galeri-detail', compact('foto', 'lainnya'));
})->name('galeri.detail');

// Layanan & Kontak Masyarakat Desa Jambelaer
Route::get('/layanan', function () {
    $sosmed = [
        'instagram' => PengaturanModel::get('sosmed_instagram', ''),
        'youtube'   => PengaturanModel::get('sosmed_youtube', ''),
        'tiktok'    => PengaturanModel::get('sosmed_tiktok', ''),
    ];
    $mapsUrl = PengaturanModel::get('maps_embed_url', '');
    return view('pages.kontak', compact('sosmed', 'mapsUrl'));
})->name('layanan');

// Redirect 301 permanen dari URL lama /kontak ke /layanan
Route::get('/kontak', function () {
    return redirect()->route('layanan', [], 301);
})->name('kontak');

Route::post('/kontak', [KontakController::class, 'store'])->middleware('throttle:6,1')->name('kontak.store');

// ── 4 Modul Layanan Masyarakat Terpisah ───────────────────────────────────────

// 1. Modul Pengajuan Pembuatan Surat (SRS-F-010.1)
Route::get('/pengajuan-surat', [PengajuanSuratController::class, 'create'])->name('pengajuan.surat');
Route::post('/pengajuan-surat', [PengajuanSuratController::class, 'store'])->name('pengajuan.surat.store');

// 2. Modul Pengaduan Masyarakat (SRS-F-011.1)
Route::get('/pengaduan', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

// 3. Modul Pertanyaan Umum (SRS-F-012.1)
Route::get('/pertanyaan-umum', [PertanyaanUmumController::class, 'create'])->name('pertanyaan-umum.create');
Route::post('/pertanyaan-umum', [PertanyaanUmumController::class, 'store'])->name('pertanyaan-umum.store');

// 4. Modul Pendaftaran UMKM (SRS-F-013.1)
Route::get('/pendaftaran-umkm', [PendaftaranUmkmController::class, 'create'])->name('pendaftaran-umkm.create');
Route::post('/pendaftaran-umkm', [PendaftaranUmkmController::class, 'store'])->name('pendaftaran-umkm.store');

// ── Autentikasi Masyarakat ───────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Riwayat & Tracking Layanan Masyarakat (Wajib Login) ──────────────────────
Route::middleware([\App\Http\Middleware\MasyarakatAuth::class])->group(function () {
    // ── Profil Akun Masyarakat ──
    Route::get('/profil', [ProfilMasyarakatController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilMasyarakatController::class, 'update'])->name('profil.update');
    Route::get('/profil-saya', fn() => redirect()->route('profil.edit'))->name('profil.saya');

    Route::get('/pengajuan-saya', [PengajuanSayaController::class, 'index'])->name('pengajuan.saya');
    Route::get('/pengajuan-saya/{jenis}/{id}', [PengajuanSayaController::class, 'showDetail'])->name('pengajuan.show.detail');
    Route::get('/pengajuan-saya/{id}', [PengajuanSayaController::class, 'show'])->whereNumber('id')->name('pengajuan.show');

    // ── Edit Layanan Masyarakat (hanya pengajuan milik sendiri yang masih dapat diubah) ──

    // 1. Pengajuan Pembuatan Surat (SRS-F-010.1)
    Route::get('/pengajuan-surat/{id}/edit', [PengajuanSuratController::class, 'edit'])->whereNumber('id')->name('pengajuan.surat.edit');
    Route::put('/pengajuan-surat/{id}', [PengajuanSuratController::class, 'update'])->whereNumber('id')->name('pengajuan.surat.update');

    // 2. Pengaduan Masyarakat (SRS-F-011.1)
    Route::get('/pengaduan/{id}/edit', [PengaduanController::class, 'edit'])->whereNumber('id')->name('pengaduan.edit');
    Route::put('/pengaduan/{id}', [PengaduanController::class, 'update'])->whereNumber('id')->name('pengaduan.update');

    // 3. Pertanyaan Umum (SRS-F-012.1)
    Route::get('/pertanyaan-umum/{id}/edit', [PertanyaanUmumController::class, 'edit'])->whereNumber('id')->name('pertanyaan-umum.edit');
    Route::put('/pertanyaan-umum/{id}', [PertanyaanUmumController::class, 'update'])->whereNumber('id')->name('pertanyaan-umum.update');

    // 4. Pendaftaran UMKM (SRS-F-013.1)
    Route::get('/pendaftaran-umkm/{id}/edit', [PendaftaranUmkmController::class, 'edit'])->whereNumber('id')->name('pendaftaran-umkm.edit');
    Route::put('/pendaftaran-umkm/{id}', [PendaftaranUmkmController::class, 'update'])->whereNumber('id')->name('pendaftaran-umkm.update');

    // ── Batalkan Pengajuan Layanan Masyarakat (hanya pemilik sendiri yang masih dapat dibatalkan) ──
    // Mekanisme: perubahan status menjadi "dibatalkan" (bukan hapus data), sesuai workflow
    // berbasis status yang digunakan sistem. Endpoint hanya menerima POST + CSRF token.

    // 1. Pengajuan Pembuatan Surat (SRS-F-010.1)
    Route::post('/pengajuan-surat/{id}/batal', [PengajuanSuratController::class, 'batal'])->whereNumber('id')->name('pengajuan.surat.batal');

    // 2. Pengaduan Masyarakat (SRS-F-011.1)
    Route::post('/pengaduan/{id}/batal', [PengaduanController::class, 'batal'])->whereNumber('id')->name('pengaduan.batal');

    // 3. Pertanyaan Umum (SRS-F-012.1)
    Route::post('/pertanyaan-umum/{id}/batal', [PertanyaanUmumController::class, 'batal'])->whereNumber('id')->name('pertanyaan-umum.batal');

    // 4. Pendaftaran UMKM (SRS-F-013.1)
    Route::post('/pendaftaran-umkm/{id}/batal', [PendaftaranUmkmController::class, 'batal'])->whereNumber('id')->name('pendaftaran-umkm.batal');
});

// Acara – Daftar agenda acara desa yang dipublikasikan (Informasi Publik)
Route::get('/acara', function () {
    AcaraModel::cleanupExpiredAcara();

    $today = now()->toDateString();

    $acaras = AcaraModel::where('dipublikasikan', true)
        ->whereDate('tanggal_acara', '>=', $today)
        ->orderBy('tanggal_acara', 'asc')
        ->orderBy('waktu_acara', 'asc')
        ->get();

    $acaraPerBulan = $acaras->groupBy(function ($a) {
        return $a->tanggal_acara ? $a->tanggal_acara->format('Y-m') : 'unknown';
    });

    return view('pages.acara', compact('acaras', 'acaraPerBulan', 'today'));
})->name('acara');

// Berita – Portal Berita Publik
Route::get('/berita', function () {
    $featuredBerita = BeritaModel::where('is_published', true)->orderBy('published_at', 'desc')->first();
    $beritas = BeritaModel::where('is_published', true)->orderBy('published_at', 'desc')->orderBy('berita_id', 'desc')->paginate(9);

    return view('pages.berita', compact('beritas', 'featuredBerita'));
})->name('berita');

// Berita – Detail Artikel
Route::get('/berita/{slug}', function ($slug) {
    $berita = BeritaModel::where('slug', $slug)->where('is_published', true)->firstOrFail();

    $sessionKey = 'viewed_berita_' . $berita->berita_id;
    if (!auth()->check() && !session()->has($sessionKey)) {
        $berita->increment('views');
        $berita->views++;
        session()->put($sessionKey, true);
    }

    $rekomendasi = BeritaModel::where('is_published', true)
        ->where('berita_id', '!=', $berita->berita_id)
        ->orderBy('published_at', 'desc')
        ->take(4)
        ->get();

    return view('pages.berita-detail', compact('berita', 'rekomendasi'));
})->name('berita.detail');

// ── Admin Routes ─────────────────────────────────────────────────────────────

Route::prefix('admin')->name('admin.')->group(function () {
    // Protected routes — semua aktor perangkat desa melewati AdminAuth middleware
    Route::middleware(\App\Http\Middleware\AdminAuth::class)->group(function () {

        // Dashboard — dapat diakses semua perangkat desa
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // 1. Kelola Pengajuan Pembuatan Surat (SRS-F-010)
        // Staff Desa, Sekretaris Desa, dan Kepala Desa dapat mengakses pengajuan surat
        Route::middleware('role:staff_desa,sekretaris_desa,kepala_desa,admin')->group(function () {
            Route::get('/pengajuan-surat', [AdminPengajuanSuratController::class, 'index'])->name('pengajuan-surat.index');
            Route::get('/pengajuan-surat/{pengajuanSurat}', [AdminPengajuanSuratController::class, 'show'])->name('pengajuan-surat.show');
            Route::patch('/pengajuan-surat/{pengajuanSurat}/status', [AdminPengajuanSuratController::class, 'updateStatus'])->name('pengajuan-surat.status');
            Route::delete('/pengajuan-surat/{pengajuanSurat}', [AdminPengajuanSuratController::class, 'destroy'])->name('pengajuan-surat.destroy');
        });

        // 2. Kelola Pengaduan Masyarakat (SRS-F-011)
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
            Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');
            Route::patch('/pengaduan/{pengaduan}/status', [AdminPengaduanController::class, 'updateStatus'])->name('pengaduan.status');
            Route::delete('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'destroy'])->name('pengaduan.destroy');
        });

        // 3. Kelola Pertanyaan Umum (SRS-F-012)
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::get('/pertanyaan-umum', [AdminPertanyaanUmumController::class, 'index'])->name('pertanyaan-umum.index');
            Route::get('/pertanyaan-umum/{pertanyaanUmum}', [AdminPertanyaanUmumController::class, 'show'])->name('pertanyaan-umum.show');
            Route::patch('/pertanyaan-umum/{pertanyaanUmum}/status', [AdminPertanyaanUmumController::class, 'updateStatus'])->name('pertanyaan-umum.status');
            Route::delete('/pertanyaan-umum/{pertanyaanUmum}', [AdminPertanyaanUmumController::class, 'destroy'])->name('pertanyaan-umum.destroy');
        });

        // 4. Kelola Pendaftaran UMKM (SRS-F-013)
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::get('/pendaftaran-umkm', [AdminPendaftaranUmkmController::class, 'index'])->name('pendaftaran-umkm.index');
            Route::get('/pendaftaran-umkm/{pendaftaranUmkm}', [AdminPendaftaranUmkmController::class, 'show'])->name('pendaftaran-umkm.show');
            Route::patch('/pendaftaran-umkm/{pendaftaranUmkm}/status', [AdminPendaftaranUmkmController::class, 'updateStatus'])->name('pendaftaran-umkm.status');
            Route::post('/pendaftaran-umkm/{pendaftaranUmkm}/publikasikan', [AdminPendaftaranUmkmController::class, 'publikasikan'])->name('pendaftaran-umkm.publikasikan');
            Route::delete('/pendaftaran-umkm/{pendaftaranUmkm}', [AdminPendaftaranUmkmController::class, 'destroy'])->name('pendaftaran-umkm.destroy');
        });

        // Kelola Jenis Surat CRUD — Staff Desa dan admin
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::resource('jenis-surat', JenisSuratController::class)->names('jenis-surat');
            Route::patch('/jenis-surat/{jenisSurat}/toggle', [JenisSuratController::class, 'toggleActive'])->name('jenis-surat.toggle');
        });

        // Kelola UMKM (SRS-F-005) — Staff Desa dan Kepala Desa
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::resource('produk', AdminUMKMController::class);
            Route::resource('umkm', AdminUMKMController::class)->names('umkm');
        });

        // Galeri Desa (SRS-F-008) — Staff Desa dan Kepala Desa
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::resource('galeri', GaleriController::class);
        });

        // Acara & Agenda Desa CRUD (SRS-F-009) — Staff Desa dan Kepala Desa
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::resource('acara', AcaraController::class)->parameters(['acara' => 'acara']);
            Route::patch('/acara/{acara}/status', [AcaraController::class, 'updateStatus'])->name('acara.status');
            Route::post('/acara/{acara}/publikasi', [AcaraController::class, 'publikasiAcara'])->name('acara.publikasi');
        });

        // Pengaturan (SRS-F-002) — Kepala Desa dan admin
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
            Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        });

        // Struktur Desa (SRS-F-003) — Staff Desa dan Kepala Desa
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::get('/tentang', [AdminStrukturDesaController::class, 'index'])->name('tentang.index');
            Route::get('/struktur', [AdminStrukturDesaController::class, 'index'])->name('struktur.index');
            Route::post('/struktur', [AdminStrukturDesaController::class, 'store'])->name('struktur.store');
            Route::put('/struktur/{struktur}', [AdminStrukturDesaController::class, 'update'])->name('struktur.update');
            Route::delete('/struktur/{struktur}', [AdminStrukturDesaController::class, 'destroy'])->name('struktur.destroy');
        });

        // Kelola Profil Desa / Tentang Desa (SRS-F-002) — Staff Desa dan Kepala Desa
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::get('/profil-desa', [AdminProfilDesaController::class, 'index'])->name('profil-desa.index');
            Route::get('/tentang-desa', [AdminProfilDesaController::class, 'index'])->name('tentang-desa.index');
            Route::put('/tentang-desa/sejarah', [AdminProfilDesaController::class, 'desaUpdateSejarah'])->name('tentang-desa.sejarah.update');
            Route::post('/tentang-desa/timeline', [AdminProfilDesaController::class, 'timelineStore'])->name('tentang-desa.timeline.store');
            Route::put('/tentang-desa/timeline/{timeline}', [AdminProfilDesaController::class, 'timelineUpdate'])->name('tentang-desa.timeline.update');
            Route::delete('/tentang-desa/timeline/{timeline}', [AdminProfilDesaController::class, 'timelineDestroy'])->name('tentang-desa.timeline.destroy');
            Route::put('/tentang-desa/kepala-desa', [AdminProfilDesaController::class, 'desaUpdateKades'])->name('tentang-desa.kades.update');
            Route::put('/tentang-desa/sambutan', [AdminProfilDesaController::class, 'desaUpdateSambutan'])->name('tentang-desa.sambutan.update');
            Route::put('/tentang-desa/wilayah', [AdminProfilDesaController::class, 'desaUpdateWilayah'])->name('tentang-desa.wilayah.update');
            Route::put('/tentang-desa/potensi', [AdminProfilDesaController::class, 'desaUpdatePotensi'])->name('tentang-desa.potensi.update');
            Route::put('/tentang-desa/administrasi', [AdminProfilDesaController::class, 'desaUpdateAdministrasi'])->name('tentang-desa.administrasi.update');
            Route::put('/tentang-desa/visi', [AdminProfilDesaController::class, 'desaUpdateVisi'])->name('tentang-desa.visi.update');
            Route::post('/tentang-desa/misi', [AdminProfilDesaController::class, 'misiStore'])->name('tentang-desa.misi.store');
            Route::put('/tentang-desa/misi/{misi}', [AdminProfilDesaController::class, 'misiUpdate'])->name('tentang-desa.misi.update');
            Route::delete('/tentang-desa/misi/{misi}', [AdminProfilDesaController::class, 'misiDestroy'])->name('tentang-desa.misi.destroy');
            Route::put('/tentang-desa/peta', [AdminProfilDesaController::class, 'desaUpdatePeta'])->name('tentang-desa.peta.update');
        });

        // Budaya (SRS-F-007) — Staff Desa dan Kepala Desa
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::resource('budaya', BudayaController::class);
        });

        // Wisata (SRS-F-006) — Staff Desa dan Kepala Desa
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::resource('wisata', WisataController::class)->parameters(['wisata' => 'wisata']);
        });

        // Berita (SRS-F-004) — Staff Desa dan Kasi Pemerintahan
        Route::middleware('role:staff_desa,kasi_pemerintahan,kepala_desa,admin')->group(function () {
            Route::resource('berita', BeritaController::class)->parameters(['berita' => 'berita']);
        });

        // Kelola Pengguna Admin (SRS-F-014) — Kepala Desa dan admin (akses penuh)
        Route::middleware('role:staff_desa,kepala_desa,admin')->group(function () {
            Route::get('/kelola-admin', [AdminManagementController::class, 'index'])->name('kelola-admin.index');
            Route::get('/kelola-admin/create', [AdminManagementController::class, 'create'])->name('kelola-admin.create');
            Route::post('/kelola-admin', [AdminManagementController::class, 'store'])->name('kelola-admin.store');
            Route::get('/kelola-admin/{admin}/edit', [AdminManagementController::class, 'edit'])->name('kelola-admin.edit');
            Route::put('/kelola-admin/{admin}', [AdminManagementController::class, 'update'])->name('kelola-admin.update');
            Route::delete('/kelola-admin/{admin}', [AdminManagementController::class, 'destroy'])->name('kelola-admin.destroy');
        });

    });
});
