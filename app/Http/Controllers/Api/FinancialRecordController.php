<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FinancialRecord;
use Illuminate\Http\Request;

class FinancialRecordController extends Controller
{
    // 1. LIHAT DATA (Admin & User boleh akses)
    public function index()
    {
        // Ambil data terbaru dulu (latest)
        // 'creator:id,name' artinya kita ikut sertakan nama pembuatnya
        $records = FinancialRecord::with('creator:id,name')->latest()->get();

        return response()->json([
            'status' => 'success',
            'data'   => $records,
        ]);
    }

    // 2. TAMBAH DATA (Hanya Admin)
    public function store(Request $request)
    {
        // Satpam: Cek Admin
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Hanya Admin yang boleh catat keuangan!'], 403);
        }

        // Validasi
        $request->validate([
            'tanggal'   => 'required|date',
            'kategori'  => 'required|in:income,expense',
            'jumlah'    => 'required|numeric|min:1000', // Minimal 1000 perak
            'deskripsi' => 'required|string',
        ]);

        // Simpan
        $record = FinancialRecord::create([
            'tanggal'    => $request->tanggal,
            'kategori'   => $request->kategori,
            'jumlah'     => $request->jumlah,
            'deskripsi'  => $request->deskripsi,
            'created_by' => $request->user()->id, // Otomatis ambil ID admin yang login
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data keuangan tercatat',
            'data'    => $record,
        ], 201);
    }
}
