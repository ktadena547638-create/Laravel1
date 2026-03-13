<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookBorrow extends Model
{
    protected $table = 'book_borrows';

    protected $fillable = [
        'borrower_name',
        'book_title',
        'status',
    ];

    public const STATUS_OPTIONS = [
        'borrowed' => 'Borrowed',
        'returned' => 'Returned',
    ];
}
