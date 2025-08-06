<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;
use App\Http\Resources\PublicationResource;

class PublicationController extends BaseController
{
    protected $modelClass;

    public function __construct()
    {
        $this->modelClass = Publication::class;
    }

    // Menampilkan daftar semua publikasi
    public function index($model = null)
    {
        return parent::index($this->modelClass);
    }

    // Menampilkan publikasi berdasarkan ID
    public function show($id, $model = null)
    {
        return parent::show($this->modelClass, $id);
    }
    
    // Menyimpan publikasi baru
    public function store(Request $request, $model = null)
    {
        // Validasi input
        $validated = $request->validate([
            'research_project_id' => 'required|exists:research_projects,id',
            'publication_type' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'publication_date' => 'required|date',
            'link' => 'nullable|url',
            'indexed_in' => 'nullable|string|max:255',
            'journal_level' => 'nullable|string|max:255',
            'journal_name' => 'nullable|string|max:255',
            'volume' => 'nullable|integer',
            'issue' => 'nullable|integer',
            'pages' => 'nullable|string|max:255',
            'issn' => 'nullable|string|max:255',
            'doi' => 'nullable|string|max:255',
            'article_link' => 'nullable|url',
            'conference_name' => 'nullable|string|max:255',
            'conference_date' => 'nullable|date',
            'organizer' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'proceeding_link' => 'nullable|url',
            'publisher' => 'nullable|string|max:255',
            'total_pages' => 'nullable|integer',
            'book_title' => 'nullable|string|max:255',
            'chapter_title' => 'nullable|string|max:255',
            'chapter_number' => 'nullable|integer',
            'chapter_pages' => 'nullable|string|max:255',
            'book_type' => 'nullable|string|max:255',
            'related_subject' => 'nullable|string|max:255',
            'indexed' => 'nullable|string|max:255',
        ]);

        // Membuat publikasi baru
        $publication = $this->modelClass::create($validated);

        // Menggunakan PublicationResource untuk format response
        return response()->json(new PublicationResource($publication), 201);
    }

    // Mengupdate publikasi yang sudah ada
    public function update(Request $request, $id, $model = null)
    {
        $model = $model ?? $this->modelClass;

        // Validasi input
        $validated = $request->validate([
            'research_project_id' => 'required|exists:research_projects,id',
            'publication_type' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'publication_date' => 'required|date',
            'link' => 'nullable|url',
            'indexed_in' => 'nullable|string|max:255',
            'journal_level' => 'nullable|string|max:255',
            'journal_name' => 'nullable|string|max:255',
            'volume' => 'nullable|integer',
            'issue' => 'nullable|integer',
            'pages' => 'nullable|string|max:255',
            'issn' => 'nullable|string|max:255',
            'doi' => 'nullable|string|max:255',
            'article_link' => 'nullable|url',
            'conference_name' => 'nullable|string|max:255',
            'conference_date' => 'nullable|date',
            'organizer' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'proceeding_link' => 'nullable|url',
            'publisher' => 'nullable|string|max:255',
            'total_pages' => 'nullable|integer',
            'book_title' => 'nullable|string|max:255',
            'chapter_title' => 'nullable|string|max:255',
            'chapter_number' => 'nullable|integer',
            'chapter_pages' => 'nullable|string|max:255',
            'book_type' => 'nullable|string|max:255',
            'related_subject' => 'nullable|string|max:255',
            'indexed' => 'nullable|string|max:255',
        ]);

        // Mencari publikasi berdasarkan ID
        $publication = $model::findOrFail($id);

        // Mengupdate data publikasi
        $publication->update($validated);

        // Menggunakan PublicationResource untuk response format
        return response()->json(new PublicationResource($publication), 200);
    }

    // Menghapus publikasi berdasarkan ID
    public function destroy($id, $model = null)
    {
        $model = $model ?? $this->modelClass;

        // Menghapus publikasi
        $publication = $model::findOrFail($id);
        $publication->delete();

        return response()->json(null, 204);
    }
}
