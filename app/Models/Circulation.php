<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Circulation extends Model
{
    use HasFactory;

    // Fields that can be mass-assigned
    protected $fillable = [
        'book_id',
        'patron_id',
        'borrow_date',
        'return_date',
        'status',
    ];

    /**
     * Relationship to Book
     * A circulation record belongs to a single book
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Relationship to Patron
     * A circulation record belongs to a single patron
     */
    public function patron()
    {
        return $this->belongsTo(Patron::class);
    }
}