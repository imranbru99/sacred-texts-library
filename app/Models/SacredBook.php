<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SacredBook extends Model
{
    protected $table = 'sacred_books';

    protected $fillable = ['book_title', 'tradition', 'translation', 'borrowed_on', 'borrower', 'returned', 'care_note'];

    protected $casts = ['borrowed_on' => 'date', 'returned' => 'boolean'];
}
