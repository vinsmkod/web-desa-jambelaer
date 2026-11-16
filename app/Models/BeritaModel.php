<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaModel extends Model
{
    use HasFactory;

    protected $table = 'berita';
    protected $primaryKey = 'berita_id';

    public const KATEGORI_UMUM                  = 'umum';
    public const KATEGORI_PEMERINTAHAN          = 'kegiatan_pemerintahan';
    public const KATEGORI_PEMBANGUNAN           = 'pembangunan_desa';
    public const KATEGORI_KEGIATAN_PEMERINTAHAN = 'kegiatan_pemerintahan';
    public const KATEGORI_PEMBANGUNAN_DESA      = 'pembangunan_desa';

    public const KATEGORI_LIST = [
        self::KATEGORI_UMUM         => 'Umum & Kemasyarakatan',
        self::KATEGORI_PEMERINTAHAN => 'Kegiatan Pemerintahan Desa',
        self::KATEGORI_PEMBANGUNAN  => 'Rencana & Pembangunan Desa',
    ];

    protected $fillable = [
        'created_by',
        'judul',
        'slug',
        'ringkasan',
        'konten',
        'gambar',
        'penulis',
        'kategori',
        'views',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views'        => 'integer',
    ];

    /**
     * Label kategori berita.
     */
    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LIST[$this->kategori] ?? ucfirst(str_replace('_', ' ', $this->kategori ?? 'Umum'));
    }

    /**
     * URL Gambar Berita dengan fallback default.
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            // 1. URL lengkap (http/https)
            if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
                return $this->gambar;
            }

            // Bersihkan leading slash agar konsisten
            $cleanPath = ltrim($this->gambar, '/\\');

            // 2. Tersimpan di disk 'public' Laravel (storage/app/public/)
            //    Contoh: "berita/nama-file.jpg"
            if (Storage::disk('public')->exists($cleanPath)) {
                return asset('storage/' . $cleanPath);
            }

            // 3. Path jika ada di public/storage/
            if (file_exists(public_path('storage/' . $cleanPath))) {
                return asset('storage/' . $cleanPath);
            }

            // 4. Path langsung di folder public/
            //    Contoh: "uploads/img/beranda.jpeg"
            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }
        }

        // Fallback: placeholder berita (bukan logo desa)
        return asset('uploads/img/beranda.jpeg');
    }

    // ── Relationships ────────────────────────────────────────────────────────
    
    /**
     * User/Admin yang membuat berita ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(UserModel::class, 'created_by', 'user_id');
    }
}
