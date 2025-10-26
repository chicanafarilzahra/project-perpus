<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'judul'   => 'One Piece',
            'penulis' => 'Eiichiro Oda',
            'tahun'   => 1997,
            'cover'   => '326451.jpg', // file harus ada di storage/app/public/images/
            'stok'   => 10,
        ]);

        Book::create([
            'judul'   => 'Laskar Pelangi',
            'penulis' => 'Andrea Hirata',
            'tahun'   => 2005,
            'cover'   => 'Laskar_Pelangi_film.jpg',
            'stok'   => 5,
        ]);
    }
}
