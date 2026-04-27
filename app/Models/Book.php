<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'isbn',
        'year_published',
        'quantity',
        'publisher',
        'cover_image',
    ];

    protected $casts = [
        'year_published' => 'integer',
        'quantity' => 'integer',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function availableCopies()
    {
        $borrowed = $this->loans()->where('status', 'borrowed')->count();
        return $this->quantity - $borrowed;
    }
}
