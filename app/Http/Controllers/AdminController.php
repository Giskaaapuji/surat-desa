<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    // 📨 Halaman permohonan surat masuk
    public function permohonan()
    {
        $surats = [
            (object)[
                'judul' => 'Surat Keterangan Domisili',
                'status' => 'Menunggu',
                'file_surat' => 'contoh1.pdf'
            ],
            (object)[
                'judul' => 'Surat Keterangan Usaha',
                'status' => 'Disetujui',
                'file_surat' => 'contoh2.pdf'
            ],
        ];

        return view('admin.permohonan', compact('surats'));
    }

    // 📂 Halaman Data Surat (riwayat surat)
    public function datasurat()
    {
        $surats = [
            (object)[
                'id' => 1,
                'nama_pemohon' => 'Muhammad Andri',
                'jenis_surat' => 'Surat Keterangan Domisili',
                'tanggal' => '10 Okt 2025',
                'status' => 'Disetujui'
            ],
            (object)[
                'id' => 2,
                'nama_pemohon' => 'Siti Lestari',
                'jenis_surat' => 'Surat Keterangan Kelahiran',
                'tanggal' => '12 Okt 2025',
                'status' => 'Proses'
            ],
            (object)[
                'id' => 3,
                'nama_pemohon' => 'Budi Hartono',
                'jenis_surat' => 'Surat Keterangan Menikah',
                'tanggal' => '09 Okt 2025',
                'status' => 'Ditolak'
            ],
        ];

        return view('admin.surat', compact('surats'));
    }

    // 📄 Detail surat
    public function detailSurat($id)
{
    $surat = (object)[
        'id' => $id,
        'nama' => 'Muhammad Andri',
        'nik' => '3522060000000000',
        'kk' => '3522060000000000',
        'alamat' => 'Ds. Sumbertlaseh RT.01 RW.01',
        'hp' => '0821xxxxxxxx',
        'jenis_surat' => 'Surat Keterangan Domisili',
        'keperluan' => 'Untuk melamar pekerjaan',
        'tanggal' => '10 Okt 2025',
        'status' => 'Disetujui'
    ];

    return view('admin.detail-surat', compact('surat'));
}


    // 👤 Profil admin
    public function profiladmin()
    {
        return view('admin.pengaturan');
    }

   // 🧾 Tanda tangan digital
public function ttddigital()
{
    // Contoh data dummy sementara
    $surat = [
        (object)[
            'id' => 1,
            'nama_pemohon' => 'Muhammad Andri',
            'jenis_surat' => 'Surat Keterangan Domisili',
            'created_at' => now()->subDays(2),
            'tanda_tangan' => session('tanda_tangan_path'), // ambil dari session biar preview muncul
        ],
        (object)[
            'id' => 2,
            'nama_pemohon' => 'Siti Lestari',
            'jenis_surat' => 'Surat Keterangan Usaha',
            'created_at' => now()->subDays(1),
            'tanda_tangan' => session('tanda_tangan_path'),
        ],
    ];

    return view('admin.ttddigital', compact('surat'));
}


public function tandaTangan($id)
{
    $surat = (object)['id' => $id];
    return view('admin.ttd-form', compact('surat'));
}

public function konfirmasiTandaTangan($id)
{
    $surat = (object)['id' => $id];
    return view('admin.ttd-konfirmasi', compact('surat'));
}

// 📤 Upload tanda tangan digital
public function uploadTandaTangan(Request $request)
{
    $request->validate([
        'surat_id' => 'required',
        'tanda_tangan' => 'required|image|mimes:png,jpg,jpeg|max:2048',
    ]);

    // Simpan file ke storage/public/tanda_tangan
    $path = $request->file('tanda_tangan')->store('tanda_tangan', 'public');

    // Simpan ID surat & path untuk session
    session([
        'uploaded_surat_id' => $request->surat_id,
        'tanda_tangan_path' => $path
    ]);

    return redirect()->route('admin.ttddigital')->with('success', 'Tanda tangan berhasil diupload!');
}

public function tampilkanSurat($id)
{
    // Ambil data surat (dummy contoh)
    $surat = (object)[
        'id' => $id,
        'nama' => 'Muhammad Andri',
        'nik' => '3522060000000000',
        'alamat' => 'Ds. Sumbertlaseh RT.01 RW.01',
        'jenis_surat' => 'Surat Keterangan Domisili',
        'tanda_tangan' => session('tanda_tangan_path'), // ambil dari session
        'nama_kades' => 'Sukirno, S.E.'
    ];

    return view('admin.template-surat', compact('surat'));
}


}
