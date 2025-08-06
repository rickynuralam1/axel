<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    use HasFactory;

    protected $fillable = [
        'publication_id', 
        'journal_name', 
        'issn', 
        'eissn', 
        'volume', 
        'issue', 
        'sinta_category', 
        'international_category'
    ];

    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }
}
