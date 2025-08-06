<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proceeding extends Model
{
    use HasFactory;

    protected $fillable = [
        'publication_id', 
        'presenter_name', 
        'paper_title', 
        'conference_name', 
        'conference_date', 
        'conference_location', 
        'proceeding_category'
    ];

    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }
}
