<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;

class BiayaTPAController extends Controller
{
    public function show($id)
    {
        $data = Pendaftar::findOrFail($id);
        return view('admin.pendaftar.biaya_tpa', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'biaya_tpa' => 'required|numeric',
            'bukti_bayar_tpa' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = Pendaftar::findOrFail($id);

        // Upload file bukti pembayaran ke public/storage/bukti_tpa
        if ($request->hasFile('bukti_bayar_tpa')) {
            $file = $request->file('bukti_bayar_tpa');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/bukti_tpa'), $filename);

            $data->bukti_bayar_tpa = 'storage/bukti_tpa/' . $filename;
            $data->status_tpa = 'Sudah';
        }

        // Simpan nominal TPA
        $data->biaya_tpa = $request->biaya_tpa;
        $data->save();

        return redirect()->route('admin.pendaftar.index')
                         ->with('success', 'Biaya TPA berhasil diperbarui!');
    }
}
