<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PerformanceRecord;
use Illuminate\Http\Request;

class PerformanceRecordController extends Controller
{
    // 1. LIHAT KINERJA (Logika Cabang Admin vs User)
    public function index(Request $request)
    {
        // Jika ADMIN: Lihat SEMUA data + Data usernya siapa
        if ($request->user()->role === 'admin') {
            $records = PerformanceRecord::with('user:id,name')->latest()->get();
        }
        // Jika USER BIASA: Cuma lihat data MILIK SENDIRI
        else {
            $records = PerformanceRecord::where('user_id', $request->user()->id)
                ->latest()
                ->get();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $records,
        ]);
    }

    // 2. INPUT KINERJA (User lapor kerjaan)
    public function store(Request $request)
    {
        $request->validate([
            'judul_pekerjaan'     => 'required|string',
            'deskripsi_pekerjaan' => 'required|string',
            'tanggal_mulai'       => 'required|date',
            'status'              => 'in:pending,done',
        ]);

        // Simpan data
        $record = PerformanceRecord::create([
            'user_id'             => $request->user()->id, // Otomatis pakai ID user yang login
            'judul_pekerjaan'     => $request->judul_pekerjaan,
            'deskripsi_pekerjaan' => $request->deskripsi_pekerjaan,
            'status'              => $request->status ?? 'pending',
            'tanggal_mulai'       => $request->tanggal_mulai,
            'tanggal_selesai'     => $request->tanggal_selesai ?? null,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Laporan kinerja berhasil disimpan',
            'data'    => $record,
        ], 201);
    }

    // 3. UPDATE STATUS (Misal dari Pending -> Done)
    public function update(Request $request, $id)
    {
        // Cari data
        $record = PerformanceRecord::find($id);

        if (! $record) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        // Satpam: Cuma pemilik data ATAU Admin yang boleh edit
        if ($request->user()->id !== $record->user_id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Ini bukan data kamu!'], 403);
        }

        // Update data
        $record->update($request->only(['status', 'tanggal_selesai', 'deskripsi_pekerjaan']));

        return response()->json([
            'status'  => 'success',
            'message' => 'Data kinerja diperbarui',
            'data'    => $record,
        ]);
    }
}
