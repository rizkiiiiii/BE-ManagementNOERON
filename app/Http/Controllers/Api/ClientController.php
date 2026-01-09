<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();
        return response()->json(['data' => $clients]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'company' => 'required',
            'phone'   => 'required|numeric', // Wajib angka buat WA
        ]);

        $client = Client::create($request->all());

        return response()->json([
            'status' => 'success',
            'data'   => $client,
        ]);
    }

    public function destroy($id)
    {
        Client::destroy($id);
        return response()->json(['status' => 'success']);
    }
}
