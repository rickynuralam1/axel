<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookChapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'publication_id', 
        'book_title', 
        'chapter_title', 
        'isbn', 
        'publisher', 
        'book_type'
    ];

    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }
}
