<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'tahun',
        'isbn',
        'stok',
        'cover',
        'status'
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'book_id');
    }
}
