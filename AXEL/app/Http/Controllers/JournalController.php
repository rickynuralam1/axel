<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Http\Resources\JournalResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class JournalController extends BaseController
{
    protected $modelClass;

    public function __construct()
    {
        $this->modelClass = Journal::class;
    }

    // Menampilkan daftar semua jurnal
    public function index($model = null)
    {
        return parent::index($this->modelClass);
    }

    // Menampilkan jurnal berdasarkan ID
    public function show($id, $model = null)
    {
        return parent::show($this->modelClass, $id);
    }

    // Menyimpan jurnal baru
    public function store(Request $request, $model = null)
    {
        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'journal_name' => 'required|string|max:255',
            'issn' => 'required|string|max:255',
            'eissn' => 'required|string|max:255',
            'volume' => 'required|string|max:255',
            'issue' => 'required|string|max:255',
            'sinta_category' => 'required|string|max:255',
            'international_category' => 'required|string|max:255',
        ]);

        return parent::store($request, $this->modelClass);
    }

    // Mengupdate jurnal yang sudah ada
    public function update(Request $request, $id, $model = null)
    {
        $model = $model ?? $this->modelClass;

        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'journal_name' => 'required|string|max:255',
            'issn' => 'required|string|max:255',
            'eissn' => 'required|string|max:255',
            'volume' => 'required|string|max:255',
            'issue' => 'required|string|max:255',
            'sinta_category' => 'required|string|max:255',
            'international_category' => 'required|string|max:255',
        ]);

        return parent::update($request, $model, $id);
    }

    // Menghapus jurnal berdasarkan ID
    public function destroy($id, $model = null)
    {
        $model = $model ?? $this->modelClass;
        return parent::destroy($model, $id);
    }
}
