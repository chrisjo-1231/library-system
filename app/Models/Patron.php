<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patron extends Model
{
    use HasFactory;

    // Columns allowed for mass assignment
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'grade',
        'section'
    ];
}