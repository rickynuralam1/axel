<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchTeam extends Model
{
    use HasFactory;

    protected $table = 'research_team'; // Pastikan sesuai dengan tabel di database

    protected $fillable = [
        'research_project_id', 
        'name', 
        'researcher_type', 
        'position', 
        'study_program', 
        'phone', 
        'email', 
        'nik', 
        'nidn',
        'jabatan_anggota'
    ];

    // Jika tidak ada kolom created_at dan updated_at di tabel
    public $timestamps = false;

    /**
     * Relasi ke ResearchProject
     * Satu tim penelitian milik satu proyek penelitian
     */
    public function researchProject()
    {
        return $this->belongsTo(ResearchProject::class, 'research_project_id', 'id');
    }

    /**
     * Relasi ke User
     * Satu tim penelitian terkait dengan satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'name', 'id');
    }
}
