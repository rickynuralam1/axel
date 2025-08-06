<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    use HasFactory;

    protected $fillable = [
        'publication_id', 
        'approval_status', 
        'approved_by', 
        'approved_at', 
        'approval_notes'
    ];

    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
