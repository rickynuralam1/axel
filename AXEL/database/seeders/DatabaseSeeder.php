<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seeder untuk tabel users
        DB::table('users')->insert([
            [
                'name' => 'John Doe',
                'email' => 'johndoe@example.com',
                'password_hash' => Hash::make('password'),  // Pastikan kamu menggunakan Hash untuk password
                'phone' => '081234567890',
                'role' => 'dosen',
                'nidn' => '1234567890',
                'nik' => '9876543210',
                'academic_position' => 'Profesor',
                'study_program' => 'Teknik Informatika',
                'university' => 'Universitas ABC',
                'created_at' => Carbon::now(),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'janesmith@example.com',
                'password_hash' => Hash::make('password'),
                'phone' => '081234567891',
                'role' => 'mahasiswa',
                'nidn' => null,
                'nik' => '1234567891',
                'academic_position' => null,
                'study_program' => 'Sistem Informasi',
                'university' => 'Universitas XYZ',
                'created_at' => Carbon::now(),
            ]
        ]);

        // Seeder untuk tabel research_projects
        DB::table('research_projects')->insert([
            [
                'project_title' => 'Penelitian Pengembangan Aplikasi',
                'research_start_date' => '2025-01-01',
                'research_end_date' => '2025-12-31',
                'funding_amount' => 5000000.00,
                'spkp_number' => 'SPKP-123456',
                'agreement_start_date' => '2025-01-01',
                'agreement_end_date' => '2025-12-31',
                'semester' => 'Ganjil',
                'academic_year' => '2025/2026',
                'created_at' => Carbon::now(),
            ]
        ]);

        // Seeder untuk tabel research_team
        DB::table('research_team')->insert([
            [
                'research_project_id' => 1,  // Sesuaikan dengan ID dari tabel research_projects
                'user_id' => 1,  // ID user pertama
                'researcher_type' => 'Ketua Peneliti',
                'position' => 'Profesor',
                'study_program' => 'Teknik Informatika',
                'phone' => '081234567890',
                'email' => 'johndoe@example.com',
                'nik' => '9876543210',
                'nidn' => '1234567890',
                'created_at' => Carbon::now(),
            ]
        ]);

        // Seeder untuk tabel publications
        DB::table('publications')->insert([
            [
                'research_project_id' => 1,
                'author_id' => 1,  // ID user pertama
                'publication_type' => 'Artikel Jurnal',
                'title' => 'Pengembangan Aplikasi untuk Peningkatan Kualitas Pendidikan',
                'subject' => 'Teknologi Pendidikan',
                'publication_date' => '2025-05-10',
                'link' => 'http://example.com/publication',
                'indexed_in' => 'Scopus',
                'created_at' => Carbon::now(),
            ]
        ]);

        // Seeder untuk tabel journals
        DB::table('journals')->insert([
            [
                'publication_id' => 1,  // Sesuaikan dengan ID dari tabel publications
                'journal_name' => 'Jurnal Teknologi Pendidikan',
                'issn' => '1234-5678',
                'eissn' => '2345-6789',
                'volume' => '10',
                'issue' => '1',
                'sinta_category' => 'Sinta 2',
                'international_category' => 'Internasional',
                'created_at' => Carbon::now(),
            ]
        ]);
    }
}
