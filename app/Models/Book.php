<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'barcode',
        'cover_image',
        'category',
        'isbn',
        'title',
        'author',
        'publisher',
        'year_published',
        'edition',
        'publication_name',
        'publisher_place',
        'subject',
        'call_number',
        
        'quantity',
        'available_quantity',
    ];
}