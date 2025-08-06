<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens; // PASTIKAN BARIS INI ADA!

class User extends Authenticatable
{
    use HasApiTokens, HasFactory; // PASTIKAN ADA DI SINI!

    protected $fillable = [
        'name', 'email', 'password',
    ];
}
