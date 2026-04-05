<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;

class DaftarUlangController extends Controller
{
    public function show($id)
    {
        $data = Pendaftar::findOrFail($id);
        return view('admin.pendaftar.daftarUlang', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_daftar_ulang' => 'required|date',
            'status_daftar_ulang'  => 'required|string',
        ]);

        $data = Pendaftar::findOrFail($id);
        $data->tanggal_daftar_ulang = $request->tanggal_daftar_ulang;
        $data->status_daftar_ulang = $request->status_daftar_ulang;
        $data->save();

        return redirect()->route('admin.pendaftar.index')->with('success', 'Status daftar ulang berhasil diperbarui!');
    }
}
