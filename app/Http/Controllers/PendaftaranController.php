<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class PendaftaranController extends Controller
{
    public function showForm(Request $request)
    {
        // mengambil query parameter ?kelas=...
    $kelas = $request->query('kelas');

    // AMBIL DATA PROVINSI DARI DATABASE
    $provinsi = DB::table('wilayah_provinsi')
                    ->select('id', 'nama')
                    ->orderBy('nama')
                    ->get();
    $kampus = DB::table('kampus')->get();
    $kelasList = DB::table('kelas')->get();
    $prodi = DB::table('program_studi')->get();


    // kirim ke view form
    return view('form', compact('kelas', 'provinsi', 'kampus', 'kelasList', 'prodi'));

    }
    function generateToken()
{
    do {
        $token = Str::lower(Str::random(6)); // contoh: nr83mo
    } while (DB::table('pendaftar')->where('token', $token)->exists());

    return $token;
}

public function store(Request $request)
{

    $validated = $request->validate(
        [
            // Program
            'kampus' => 'required',
            'kelas' => 'required',
            'prodi' => 'required',

            // Biodata
            'nama' => 'required|string|max:100',
            'nik' => 'required|digits:16',
            'jk' => 'required',
            'tempat_lahir' => 'required|string|max:50',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required|string|max:255',
            
            // Wilayah
            'provinsi' => 'required',
            'kabupaten' => 'required',
            'kecamatan' => 'required',
            'kelurahan' => 'required',
            'kode_pos' => 'required|numeric',

            'wa' => 'required|digits_between:10,15',
            'email' => 'required|email',
            'asal_sekolah' => 'required|string|max:100',
            'tahun_lulus' => 'required|digits:4',

            // Orang Tua
            'ayah' => 'required|string|max:100',
            'ibu'  => 'required|string|max:100',

            // File Upload
            'ijazah' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kk' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'pasfoto' => 'nullable|file|mimes:jpg,jpeg,png|max:1024',
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',

            // Agreement & Captcha
            'setuju' => 'required',
            'captcha_answer' => 'required|numeric',
        ],
        [
            'setuju.required' => 'Anda harus menyetujui pernyataan data.',
            'captcha_answer.required' => 'Captcha wajib diisi.',
            'captcha_answer.numeric' => 'Captcha harus berupa angka.',
        ]
    );

    // Validasi Captcha Manual
    $correct = $request->captcha_a + $request->captcha_b;

    if ($request->captcha_answer != $correct) {
        return back()->withErrors(['captcha_answer' => 'Jawaban captcha salah!'])->withInput();
    }

   /* ===== CAPTCHA ===== */
if ($request->captcha_answer != ($request->captcha_a + $request->captcha_b)) {
    return back()->withErrors(['captcha_answer' => 'Captcha salah'])->withInput();
}

/* ===========================
 * GENERATE NOMOR DAFTAR
 * Format: b + YY + 4 digit
 * contoh: b250200
 * =========================== */
$tahun = date('y');

$last = DB::table('pendaftar')
    ->where('nomor_daftar', 'like', "b{$tahun}%")
    ->orderBy('nomor_daftar', 'desc')
    ->first();

$urutan = $last
    ? ((int) substr($last->nomor_daftar, 3)) + 1
    : 1;

$nomorDaftar = 'b' . $tahun . str_pad($urutan, 4, '0', STR_PAD_LEFT);

$token = Str::lower(Str::random(6));

    // Simpan data pendaftar
$pendaftarId = DB::table('pendaftar')->insertGetId([
    'nomor_daftar' => $nomorDaftar,
    'token'        => $token,
    'id_kampus'     => $request->kampus,
    'id_prodi'      => $request->prodi,
    'id_kelas'      => $request->kelas,

    'nama_lengkap'  => $request->nama,
    'nik'           => $request->nik,
    'jenis_kelamin' => $request->jk,
    'tempat_lahir'  => $request->tempat_lahir,
    'tanggal_lahir' => $request->tgl_lahir,

    'alamat'        => $request->alamat,
    'provinsi'      => $request->provinsi,
    'kabupaten'     => $request->kabupaten,
    'kecamatan'     => $request->kecamatan,
    'kelurahan'     => $request->kelurahan,
    'kode_pos'      => $request->kode_pos,

    'telepon'       => $request->wa,
    'email'         => $request->email,
    'sekolah_asal'  => $request->asal_sekolah,
    'tahun_lulus'   => $request->tahun_lulus,

    'ayah'          => $request->ayah,
    'ibu'           => $request->ibu,

    'catatan'       => null,
    'created_at'    => now(),
]);



// Simpan berkas
$ijazah = $request->file('ijazah') ? $request->file('ijazah')->store('ijazah') : null;
$kk = $request->file('kk') ? $request->file('kk')->store('kk') : null;
$pasfoto = $request->file('pasfoto') ? $request->file('pasfoto')->store('pasfoto') : null;
$buktiBayar = $request->file('bukti_bayar')->store('bukti_bayar');

// fungsi upload berkas
function simpanBerkas($file, $jenis, $pendaftarId) {
    if (!$file) return;

    $path = $file->store('berkas');

    DB::table('berkas')->insert([
        'id_pendaftar'  => $pendaftarId,
        'jenis_berkas'  => $jenis,
        'nama_file'     => $path,
        'tanggal_upload'=> now(),
    ]);
}

// simpan masing-masing berkas
simpanBerkas($request->file('ijazah'), 'ijazah', $pendaftarId);
simpanBerkas($request->file('kk'), 'kk', $pendaftarId);
simpanBerkas($request->file('pasfoto'), 'pasfoto', $pendaftarId);
simpanBerkas($request->file('bukti_bayar'), 'bukti_bayar', $pendaftarId);


return redirect()->route('dashboard')
    ->with('success', 'Form lolos validasi! Data berhasil disimpan.');

}

// wilayah
public function getKabupaten($provinsi_id)
{
    return response()->json(
        DB::table('wilayah_kabupaten')
            ->where('provinsi_id', $provinsi_id)
            ->get()
    );
}

public function getKecamatan($kabupaten_id)
{
    return response()->json(
        DB::table('wilayah_kecamatan')
            ->where('kabupaten_id', $kabupaten_id)
            ->get()
    );
}

public function getKelurahan($kecamatan_id)
{
    return response()->json(
        DB::table('wilayah_desa')
            ->where('kecamatan_id', $kecamatan_id)
            ->get()
    );
}

public function index()
{
    $pendaftar = DB::table('pendaftar')
        ->leftJoin('program_studi', 'pendaftar.id_prodi', '=', 'program_studi.id_prodi')
        ->leftJoin('kampus', 'pendaftar.id_kampus', '=', 'kampus.id_kampus')
        ->leftJoin('kelas', 'pendaftar.id_kelas', '=', 'kelas.id_kelas')
        ->select(
            'pendaftar.nomor_daftar',
            'pendaftar.id_pendaftar',
            'pendaftar.token',
            'pendaftar.nama_lengkap',
            'pendaftar.sekolah_asal',
            'pendaftar.telepon',
            'program_studi.nama_prodi',
            'kampus.nama_kampus',
            'kelas.nama_kelas',
            'pendaftar.created_at',
            'pendaftar.status_daftar_ulang',   // ← TAMBAHKAN INI
            'pendaftar.tanggal_daftar_ulang',   // ← TAMBAHKAN INI
            'pendaftar.bukti_bayar_du',
            'pendaftar.bukti_bayar_tpa'
        )
        ->orderBy('pendaftar.created_at', 'desc')
        ->get();

    return view('admin.pendaftar.index', compact('pendaftar'));
}

            public function destroy($id)
        {
            DB::table('pendaftar')->where('id_pendaftar', $id)->delete();

            return redirect()->back()->with('success', 'Data pendaftar berhasil dihapus.');
        }

        public function export()
{
    $pendaftar = DB::table('pendaftar')->get();

    $filename = 'pendaftar_' . date('Y-m-d_H-i-s') . '.csv';
    $handle = fopen($filename, 'w+');
    fputcsv($handle, ['ID', 'Nama', 'Email', 'Telepon', 'Tanggal Daftar']);

    foreach ($pendaftar as $p) {
        fputcsv($handle, [
            $p->id_pendaftar,
            $p->nomor_daftar,
            $p->nama_lengkap,
            $p->sekolah_asal,
            $p->telepon,
            $p->created_at
        ]);
    }

    fclose($handle);

    return response()->download($filename)->deleteFileAfterSend(true);
}

        



}
