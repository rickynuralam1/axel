<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchProject extends Model
{
    use HasFactory;

    protected $table = 'research_projects'; // Pastikan sesuai dengan nama tabel di database

    protected $fillable = [
        'project_title', 
        'research_start_date', 
        'research_end_date', 
        'funding_amount', 
        'spkp_number', 
        'agreement_start_date', 
        'agreement_end_date', 
        'semester', 
        'academic_year',
        'username'
    ];

    public $timestamps = true; // Pastikan timestamps aktif (default Laravel)

    // Relasi dengan tabel publications
    public function publications()
    {
        return $this->hasMany(Publication::class, 'research_project_id', 'id');
    }

    // Relasi dengan tabel research_teams
    public function researchTeam()
    {
        return $this->hasMany(ResearchTeam::class, 'research_project_id', 'id');
    }
}
