<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. GET ALL USERS (Melihat semua karyawan)
    public function index(Request $request)
    {
        // Satpam: Cek apakah user yang request adalah admin
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Kamu bukan Admin!'], 403);
        }

        // Ambil semua data user
        $users = User::all();

        return response()->json([
            'status' => 'success',
            'data'   => $users,
        ]);
    }

    // 2. CREATE USER (Menambah karyawan baru)
    public function store(Request $request)
    {
        // Satpam
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Kamu bukan Admin!'], 403);
        }

        // Validasi input
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email', // Email gak boleh kembar
            'password' => 'required|min:8',
            'role'     => 'required|in:admin,user', // Cuma boleh admin atau user
        ]);

        // Buat user baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // Password wajib di-hash!
            'role'     => $request->role,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'User berhasil ditambahkan',
            'data'    => $user,
        ], 201);
    }

    // 3. DELETE USER (Pecat karyawan)
    public function destroy(Request $request, $id)
    {
        // Satpam
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Kamu bukan Admin!'], 403);
        }

        // Cari user yang mau dihapus
        $user = User::find($id);

        if (! $user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        $user->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'User berhasil dihapus',
        ]);
    }
}
