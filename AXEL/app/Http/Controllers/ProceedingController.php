<?php

namespace App\Http\Controllers;

use App\Models\Proceeding;
use App\Http\Resources\ProceedingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProceedingController extends BaseController
{
    protected $modelClass;

    public function __construct()
    {
        $this->modelClass = Proceeding::class;
    }

    // Menampilkan daftar semua proceeding
    public function index($model = null)
    {
        return parent::index($this->modelClass);
    }

    // Menampilkan proceeding berdasarkan ID
    public function show($id, $model = null)
    {
        return parent::show($this->modelClass, $id);
    }

    // Menyimpan proceeding baru
    public function store(Request $request, $model = null)
    {
        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'presenter_name' => 'required|string|max:255',
            'paper_title' => 'required|string|max:255',
            'conference_name' => 'required|string|max:255',
            'conference_date' => 'required|date',
            'conference_location' => 'required|string|max:255',
            'proceeding_category' => 'required|string|max:255',
        ]);

        return parent::store($request, $this->modelClass);
    }

    // Mengupdate proceeding yang sudah ada
    public function update(Request $request, $id, $model = null)
    {
        $model = $model ?? $this->modelClass;

        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'presenter_name' => 'required|string|max:255',
            'paper_title' => 'required|string|max:255',
            'conference_name' => 'required|string|max:255',
            'conference_date' => 'required|date',
            'conference_location' => 'required|string|max:255',
            'proceeding_category' => 'required|string|max:255',
        ]);

        return parent::update($request, $model, $id);
    }

    // Menghapus proceeding berdasarkan ID
    public function destroy($id, $model = null)
    {
        $model = $model ?? $this->modelClass;
        return parent::destroy($model, $id);
    }
}
