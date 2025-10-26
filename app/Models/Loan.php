<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Book;

class Loan extends Model
{
    use HasFactory;

    // 🔹 Daftar status agar mudah digunakan
    const STATUS_PENDING = 'menunggu_persetujuan';
    const STATUS_BORROWED = 'dipinjam';
    const STATUS_REJECTED = 'ditolak';
    const STATUS_RETURN_PENDING = 'menunggu_pengembalian';
    const STATUS_RETURNED = 'dikembalikan';

    protected $fillable = [
    'user_id',
    'book_id',
    'tanggal_pinjam',
    'batas_pengembalian',
    'tanggal_kembali',
    'tanggal_dikembalikan',
    'status',
    'denda',
];

    protected $casts = [
        'tanggal_pinjam' => 'datetime',
        'tanggal_kembali' => 'datetime',
        'tanggal_dikembalikan' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($loan) {
            if (Auth::check()) {
                $user = Auth::user();
                $loan->user_id = $user->id;
                $loan->status = self::STATUS_PENDING; // default menunggu persetujuan
                $loan->tanggal_pinjam = null; // nanti diisi saat disetujui
                $loan->tanggal_kembali = null; // juga diisi nanti oleh admin
            }
        });
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke buku
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    // 🔹 Hitung denda
    public function calculateFine()
    {
        if (!in_array($this->status, [self::STATUS_BORROWED, self::STATUS_RETURN_PENDING])) {
            return 0;
        }

        $tanggalPinjam = Carbon::parse($this->tanggal_pinjam);
        $batasKembali = $tanggalPinjam->copy()->addDays(7);
        $hariSekarang = Carbon::now();

        if ($hariSekarang->lessThanOrEqualTo($batasKembali)) {
            return 0;
        }

        $hariTerlambat = $hariSekarang->diffInDays($batasKembali);
        return $hariTerlambat * 5000;
    }
}
