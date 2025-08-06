<?php

namespace App\Http\Controllers;

use App\Models\ResearchTeam;
use Illuminate\Http\Request;

class ResearchTeamController extends BaseController
{
    // Menampilkan daftar semua tim riset
    public function index($model = ResearchTeam::class)
    {
        return parent::index($model);
    }

    // Menampilkan tim riset berdasarkan ID
    public function show($id, $model = ResearchTeam::class)
    {
        return parent::show($model, $id);
    }

    // Menyimpan tim riset baru
    public function store(Request $request, $model = ResearchTeam::class)
    {
        $validated = $request->validate([
            'research_project_id' => 'required|exists:research_projects,id',
            'name' => 'nullable|string|max:100',
            'researcher_type' => 'required|string|max:50',
            'position' => 'required|string|max:50',
            'study_program' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:100',
            'nik' => 'nullable|string|max:20',
            'nidn' => 'nullable|string|max:20',
            'jabatan_anggota' => 'nullable|string|max:100',
        ]);

        return parent::store(new Request($validated), $model);
    }

    // Mengupdate tim riset yang sudah ada
    public function update(Request $request, $id, $model = ResearchTeam::class)
    {
        $validated = $request->validate([
            'research_project_id' => 'required|exists:research_projects,id',
            'study_program' => 'nullable|string|max:100',
            'researcher_type' => 'required|string|max:50',
            'position' => 'required|string|max:50',
            'study_program' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|string|email|max:100',
            'nik' => 'nullable|string|max:20',
            'nidn' => 'nullable|string|max:20',
            'jabatan_anggota' => 'nullable|string|max:100',
        ]);

        return parent::update(new Request($validated), $model, $id);
    }

    // Menghapus tim riset berdasarkan ID
    public function destroy($id, $model = ResearchTeam::class)
    {
        return parent::destroy($model, $id);
    }
}
