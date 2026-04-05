<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftar;

class TPAController extends Controller
{
    public function show($id)
    {
        $data = Pendaftara::findOrFail($id);
        return view('pendaftar.nilai_tpa', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai_tpa' => 'required|numeric',
        ]);

        $data = Pendaftar::findOrFail($id);
        $data->nilai_tpa = $request->nilai_tpa;
        $data->save();

        return redirect()->route('pendaftar.index')->with('success', 'Nilai TPA berhasil diperbarui!');
    }
}
