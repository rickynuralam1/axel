<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens; // Tambahkan ini!

class User extends Authenticatable
{
    use HasApiTokens, HasFactory; // Gunakan trait yang benar

    protected $fillable = [
        'name', 
        'email', 
        'password', // Ganti dari password_hash ke password
        'phone', 
        'role', 
        'nidn', 
        'nik', 
        'academic_position', 
        'study_program', 
        'university'
    ];

    protected $hidden = [
        'password', // Supaya password tidak tampil di response API
    ];

    protected $casts = [
        'password' => 'hashed', // Laravel akan otomatis hash password sebelum masuk DB
    ];

    public function researchTeams()
    {
        return $this->hasMany(ResearchTeam::class);
    }

    public function publications()
    {
        return $this->hasMany(Publication::class, 'author_id');
    }
}
