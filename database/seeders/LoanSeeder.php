<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Loan;
use App\Models\User;
use App\Models\Book;
use Carbon\Carbon;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user siswa
        $siswa = User::where('role', 'siswa')->first();
        if (!$siswa) {
            return; // Jika tidak ada siswa, skip
        }

        // Ambil buku pertama
        $book = Book::first();
        if (!$book) {
            return; // Jika tidak ada buku, skip
        }

        // Contoh 1: Peminjaman yang sudah lewat 7 hari (8 hari yang lalu, belum dikembalikan)
        // Ini akan terkena denda Rp 2,000 (1 hari telat dari hari ke-8)
        Loan::create([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'status' => 'dipinjam',
            'tanggal_pinjam' => Carbon::now()->subDays(8), // 8 hari yang lalu
            'tanggal_kembali' => Carbon::now()->subDays(8)->addDays(7), // Due date 1 hari yang lalu
            'tanggal_dikembalikan' => null, // Belum dikembalikan
            'denda' => 0, // Akan dihitung otomatis oleh calculateFine()
        ]);

        // Contoh 2: Peminjaman yang sudah lewat 7 hari (10 hari yang lalu, belum dikembalikan)
        // Ini akan terkena denda Rp 6,000 (3 hari telat dari hari ke-8,9,10)
        Loan::create([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'status' => 'dipinjam',
            'tanggal_pinjam' => Carbon::now()->subDays(10), // 10 hari yang lalu
            'tanggal_kembali' => Carbon::now()->subDays(10)->addDays(7), // Due date 3 hari yang lalu
            'tanggal_dikembalikan' => null, // Belum dikembalikan
            'denda' => 0, // Akan dihitung otomatis oleh calculateFine()
        ]);

        // Contoh 3: Peminjaman yang belum lewat 7 hari (3 hari yang lalu)
        Loan::create([
            'user_id' => $siswa->id,
            'book_id' => $book->id,
            'status' => 'dipinjam',
            'tanggal_pinjam' => Carbon::now()->subDays(3), // 3 hari yang lalu
            'tanggal_kembali' => Carbon::now()->subDays(3)->addDays(7), // Due date 4 hari lagi
            'tanggal_dikembalikan' => null, // Belum dikembalikan
            'denda' => 0, // Tidak ada denda
        ]);
    }
}
