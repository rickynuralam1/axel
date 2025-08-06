<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use Illuminate\Http\Request;

class ApprovalController extends BaseController
{
    protected $modelClass;

    public function __construct()
    {
        $this->modelClass = Approval::class;
    }

    // Menampilkan daftar semua persetujuan
    public function index($model = null)
    {
        return parent::index($this->modelClass);
    }

    // Menampilkan persetujuan berdasarkan ID
    public function show($id, $model = null)
    {
        return parent::show($this->modelClass, $id);
    }

    // Menyimpan persetujuan baru
    public function store(Request $request, $model = null)
    {
        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'approval_status' => 'required|string|max:255',
            'approval_notes' => 'nullable|string|max:255',
        ]);

        // Hapus baris ini karena approved_at tidak lagi ada di database
        // $validated['approved_at'] = $validated['approval_status'] === 'approved' ? now() : null;

        return parent::store(new Request($validated), $this->modelClass);
    }

    // Mengupdate persetujuan yang sudah ada
    public function update(Request $request, $id, $model = null)
    {
        $model = $model ?? $this->modelClass;

        $validated = $request->validate([
            'publication_id' => 'required|exists:publications,id',
            'approval_status' => 'required|string|max:255',
            'approval_notes' => 'nullable|string|max:255',
        ]);

        // Hapus baris ini karena approved_at tidak lagi ada di database
        // if ($request->has('approval_status')) {
        //     $validated['approved_at'] = $validated['approval_status'] === 'approved' ? now() : null;
        // }

        return parent::update(new Request($validated), $model, $id);
    }

    // Menghapus persetujuan berdasarkan ID
    public function destroy($id, $model = null)
    {
        $model = $model ?? $this->modelClass;
        return parent::destroy($model, $id);
    }
}