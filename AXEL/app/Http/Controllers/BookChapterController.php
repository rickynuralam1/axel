<?php

namespace App\Http\Controllers;

use App\Models\BookChapter;
use App\Http\Resources\BookChapterResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookChapterController extends BaseController
{
    protected $modelClass;

    public function __construct()
    {
        $this->modelClass = BookChapter::class;
    }

    // Menampilkan daftar semua bab buku
    public function index($model = null)
    {
        return parent::index($this->modelClass);
    }

    // Menampilkan bab buku berdasarkan ID
    public function show($id, $model = null)
    {
        return parent::show($this->modelClass, $id);
    }

    // Menyimpan bab buku baru
    public function store(Request $request, $model = null)
    {
        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'book_title' => 'required|string|max:255',
            'chapter_title' => 'required|string|max:255',
            'isbn' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'book_type' => 'required|string|max:255',
        ]);

        return parent::store($request, $this->modelClass);
    }

    // Mengupdate bab buku yang sudah ada
    public function update(Request $request, $id, $model = null)
    {
        $model = $model ?? $this->modelClass;

        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'book_title' => 'required|string|max:255',
            'chapter_title' => 'required|string|max:255',
            'isbn' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'book_type' => 'required|string|max:255',
        ]);

        return parent::update($request, $model, $id);
    }

    // Menghapus bab buku berdasarkan ID
    public function destroy($id, $model = null)
    {
        $model = $model ?? $this->modelClass;
        return parent::destroy($model, $id);
    }
}
