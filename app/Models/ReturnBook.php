<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReturnBook extends Model
{
    protected $fillable = ['loan_id', 'book_id', 'user_id'];

    public function book() {
        return $this->belongsTo(Book::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function loan() {
        return $this->belongsTo(Loan::class);
    }
}
