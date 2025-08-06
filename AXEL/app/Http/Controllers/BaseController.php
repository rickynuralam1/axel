<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BaseController extends Controller
{
    // Menampilkan semua data
    public function index($model)
    {
        return response()->json($model::all());
    }

    // Menyimpan data baru
    public function store(Request $request, $model)
    {
        // Validasi hanya jika model memiliki metode getValidationRules
        if (method_exists($model, 'getValidationRules')) {
            $request->validate($model::getValidationRules());
        }

        $data = $model::create($request->all());
        return response()->json($data, 201);
    }

    // Menampilkan data berdasarkan ID
    public function show($model, $id) // Perbaikan posisi parameter
    {
        $data = $model::findOrFail($id);
        return response()->json($data);
    }

    // Mengupdate data berdasarkan ID
    public function update(Request $request, $model, $id) // Perbaikan posisi parameter
    {
        $data = $model::findOrFail($id);
        
        // Validasi jika metode getValidationRules tersedia
        if (method_exists($model, 'getValidationRules')) {
            $request->validate($model::getValidationRules());
        }

        $data->update($request->all());
        return response()->json($data);
    }

    // Menghapus data berdasarkan ID
    public function destroy($model, $id) // Perbaikan posisi parameter
    {
        $data = $model::findOrFail($id);
        $data->delete();
        
        return response()->json(['message' => 'Data berhasil dihapus.'], 200);
    }
}
