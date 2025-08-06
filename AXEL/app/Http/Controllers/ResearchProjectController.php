<?php

namespace App\Http\Controllers;

use App\Models\ResearchProject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResearchProjectController extends BaseController
{
    // Menampilkan semua data dengan relasi
    public function index($model = ResearchProject::class)
    {
        return response()->json($model::with(['researchTeam', 'publications.approvals', 'publications.bookChapter', 'publications.journal', 'publications.proceeding'])->get());
    }

    // Menyimpan data ResearchProject baru
    public function store(Request $request, $model = ResearchProject::class)
    {
        // Validasi data yang masuk
        $validated = $request->validate([
            'project_title' => 'required|string|max:255',
            'research_start_date' => 'required|date',
            'research_end_date' => 'required|date',
            'agreement_end_date' => 'required|date',
            'agreement_start_date' => 'required|date',
            'funding_amount' => 'required|numeric',
            'spkp_number' => 'nullable|string|max:255',
            'semester' => 'required|string',
            'academic_year' => 'required|string',
            'research_team' => 'nullable|array',
            'publications' => 'nullable|array',
            'username' => 'nullable|string',
        ]);
    
        // Simpan ResearchProject utama
        $researchProject = ResearchProject::create($validated);
    
        // Simpan research team jika ada
        if (!empty($request->research_team)) {
            foreach ($request->research_team as $teamMember) {
                $researchProject->researchTeam()->create($teamMember);
            }
        }
    
        // Simpan publications jika ada
        if (!empty($request->publications)) {
            foreach ($request->publications as $publication) {
                $newPublication = $researchProject->publications()->create($publication);
    
                // Simpan approvals jika ada
                if (!empty($publication['approvals'])) {
                    $newPublication->approvals()->createMany($publication['approvals']);
                }
    
                // Simpan book chapters jika ada
                if (!empty($publication['book_chapter'])) {
                    $newPublication->bookChapter()->createMany($publication['book_chapter']);
                }
    
                // Simpan journal jika ada
                if (!empty($publication['journal'])) {
                    $newPublication->journal()->createMany($publication['journal']);
                }
    
                // Simpan proceeding jika ada
                if (!empty($publication['proceeding'])) {
                    $newPublication->proceeding()->createMany($publication['proceeding']);
                }
            }
        }
    
        return response()->json(['message' => 'Research Project created successfully', 'data' => $researchProject->load(['researchTeam', 'publications.approvals', 'publications.bookChapter', 'publications.journal', 'publications.proceeding'])], 201);
    }    

    // Menampilkan data berdasarkan ID dengan relasi
    public function show($id, $model = ResearchProject::class)
    {   
        if (is_null($id)) {
            return response()->json(['message' => 'ID tidak boleh kosong'], 400);
        }

        $researchProject = $model::with(['researchTeam', 'publications.approvals', 'publications.bookChapter', 'publications.journal', 'publications.proceeding'])->find($id);

        if (!$researchProject) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($researchProject);
    }

    // Mengupdate data berdasarkan ID
    public function update(Request $request, $id, $model = ResearchProject::class) {
        // Validasi data yang masuk
        $validated = $request->validate([
            'project_title' => 'required|string|max:255',
            'research_start_date' => 'required|date',
            'research_end_date' => 'required|date',
            'agreement_end_date' => 'required|date',
            'agreement_start_date' => 'required|date',
            'funding_amount' => 'required|numeric',
            'spkp_number' => 'nullable|string|max:255',
            'semester' => 'required|string',
            'academic_year' => 'required|string',
            'research_team' => 'nullable|array',
            'publications' => 'nullable|array',
            'username' => 'nullable|string',
        ]);
        
        // Cari model berdasarkan ID
        $researchProject = $model::findOrFail($id);

        // Update data utama
        $researchProject->update($validated);
        
        // Perbarui research team jika ada
        if (!empty($request->research_team)) {
            // Hapus research team yang ada sebelumnya
            $researchProject->researchTeam()->delete();

            // Simpan research team yang baru
            foreach ($request->research_team as $teamMember) {
                $researchProject->researchTeam()->create($teamMember);
            }
        }
        
        // Perbarui publications jika ada
        if (!empty($request->publications)) {
            // Hapus publications yang ada sebelumnya
            foreach ($researchProject->publications as $publication) {
                $publication->approvals()->delete();
                $publication->bookChapter()->delete();
                $publication->journal()->delete();
                $publication->proceeding()->delete();
                $publication->delete();
            }

            // Simpan publications yang baru
            foreach ($request->publications as $publication) {
                $newPublication = $researchProject->publications()->create($publication);

                // Simpan approvals jika ada
                if (!empty($publication['approvals'])) {
                    $newPublication->approvals()->createMany($publication['approvals']);
                }

                // Simpan book chapters jika ada
                if (!empty($publication['book_chapter'])) {
                    $newPublication->bookChapter()->createMany($publication['book_chapter']);
                }

                // Simpan journal jika ada
                if (!empty($publication['journal'])) {
                    $newPublication->journal()->createMany($publication['journal']);
                }

                // Simpan proceeding jika ada
                if (!empty($publication['proceeding'])) {
                    $newPublication->proceeding()->createMany($publication['proceeding']);
                }
            }
        }
        
        // Kembali ke respons yang menandakan berhasil
        return response()->json(['message' => 'Research Project updated successfully', 'data' => $researchProject->load(['researchTeam', 'publications.approvals', 'publications.bookChapter', 'publications.journal', 'publications.proceeding'])], 200);
    }

    // Menghapus data berdasarkan ID
    public function destroy($id, $model = ResearchProject::class)
    {
        DB::beginTransaction(); // Mulai transaksi
        
        try {
            // Ambil data utama berdasarkan ID
            $researchProject = $model::findOrFail($id);
    
            // Hapus data terkait researchTeam jika ada
            if ($researchProject->researchTeam) {
                $researchProject->researchTeam()->delete();  // Hapus ResearchTeam jika ada
            }
    
            // Hapus data terkait publications jika ada
            if ($researchProject->publications) {
                foreach ($researchProject->publications as $publication) {
                    // Hapus data terkait di dalam Publication jika ada
                    if ($publication->approvals()->exists()) {
                        $publication->approvals()->delete();  // Hapus Approval jika ada
                    }
                    if ($publication->bookChapter()->exists()) {
                        $publication->bookChapter()->delete();  // Hapus BookChapter jika ada
                    }
                    if ($publication->journal()->exists()) {
                        $publication->journal()->delete();  // Hapus Journal jika ada
                    }
                    if ($publication->proceeding()->exists()) {
                        $publication->proceeding()->delete();  // Hapus Proceeding jika ada
                    }
                    
                    // Hapus Publication setelah menghapus data terkait jika ada
                    $publication->delete();
                }
            }
    
            // Hapus data utama (ResearchProject)
            $researchProject->delete();
    
            DB::commit(); // Commit transaksi jika semua penghapusan berhasil
            return response()->json(['message' => 'Data berhasil dihapus'], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaksi jika ada error
            return response()->json(['message' => 'Terjadi kesalahan dalam menghapus data', 'error' => $e->getMessage()], 500);
        }
    }    

    // Pencarian data berdasarkan berbagai parameter
    public function search(Request $request)
    {
        $keyword = $request->query('search');
    
        if (!$keyword) {
            return response()->json(['message' => 'Keyword pencarian diperlukan'], 400);
        }
    
        // Ambil semua kolom dari tabel research_projects
        $query = ResearchProject::query();
    
        // Cek setiap kolom yang ada
        $columns = Schema::getColumnListing('research_projects');
    
        $query->where(function ($q) use ($columns, $keyword) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'ILIKE', "%$keyword%");
            }
        });
    
        // Cek di research_team
        $query->orWhereHas('researchTeam', function ($q) use ($keyword) {
            $q->where('study_program', 'ILIKE', "%$keyword%")
              ->orWhere('position', 'ILIKE', "%$keyword%")
              ->orWhere('researcher_type', 'ILIKE', "%$keyword%");
        });
    
        // Cek di publications
        $query->orWhereHas('publications', function ($q) use ($keyword) {
            $q->where('title', 'ILIKE', "%$keyword%")
              ->orWhere('subject', 'ILIKE', "%$keyword%");
        });
    
        $projects = $query->with(['researchTeam', 'publications.approvals', 'publications.bookChapter', 'publications.journal', 'publications.proceeding'])->get();
    
        if ($projects->isEmpty()) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
    
        return response()->json($projects);
    }
}