<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Menampilkan semua data User
    public function index()
    {
        $users = User::all();
        return response()->json($users);
    }

    // Menyimpan data User baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6', // Tambahkan validasi password
            'phone' => 'nullable|max:15',
            'role' => 'required|max:50',
            'nidn' => 'nullable|max:50',
            'nik' => 'nullable|max:50',
            'academic_position' => 'nullable|max:100',
            'study_program' => 'nullable|max:100',
            'university' => 'nullable|max:100',
        ]);

        // Hash password sebelum menyimpan
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json($user, 201);
    }

    // Menampilkan data User berdasarkan ID
    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    // Mengupdate data User berdasarkan ID
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6', // Opsional jika user ingin ganti password
            'phone' => 'nullable|max:15',
            'role' => 'required|max:50',
            'nidn' => 'nullable|max:50',
            'nik' => 'nullable|max:50',
            'academic_position' => 'nullable|max:100',
            'study_program' => 'nullable|max:100',
            'university' => 'nullable|max:100',
        ]);

        // Hash password jika ada input password baru
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']); // Hapus jika kosong agar tidak menimpa password lama
        }

        $user->update($validated);

        return response()->json($user);
    }

    // Menghapus data User berdasarkan ID
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(null, 204);
    }

    // Menampilkan profil user yang sedang login
    public function profile(Request $request)
    {
        return response()->json(Auth::user());
    }

    // Logout user
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }
}
