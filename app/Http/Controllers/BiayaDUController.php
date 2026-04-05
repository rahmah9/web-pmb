<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;

class BiayaDUController extends Controller
{
    public function show($id)
    {
        $data = Pendaftar::findOrFail($id);
        return view('admin.pendaftar.biaya_du', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'biaya_du' => 'required|numeric',
            'bukti_bayar_du' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = Pendaftar::findOrFail($id);

        // Upload file bukti pembayaran ke public/storage/bukti_du
        if ($request->hasFile('bukti_bayar_du')) {
            $file = $request->file('bukti_bayar_du');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/bukti_du'), $filename);

            $data->bukti_bayar_du = 'storage/bukti_du/' . $filename;
            $data->status_du = 'Sudah';
        }

        // Simpan nominal DU
        $data->biaya_du = $request->biaya_du;
        $data->save();

        return redirect()->route('admin.pendaftar.index')
                         ->with('success', 'Biaya Daftar Ulang berhasil diperbarui!');
    }
}
