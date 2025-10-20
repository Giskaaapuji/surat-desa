<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;

class SuratController extends Controller
{
    // Halaman detail surat
    public function show($id)
    {
        $surat = Surat::with('user')->findOrFail($id);
        return view('admin.detail', compact('surat'));
    }

    // Halaman tanda tangan digital
    public function tandaTanganIndex()
    {
        $suratSiapTTD = Surat::where('status', 'Disetujui')->get();
        return view('admin.ttddigital', compact('suratSiapTTD'));
    }

    // Upload tanda tangan digital
    public function uploadTandaTangan(Request $request)
    {
        $request->validate([
            'surat_id' => 'required|exists:surat,id',
            'tanda_tangan' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $path = $request->file('tanda_tangan')->store('uploads/tanda_tangan', 'public');

        $surat = Surat::find($request->surat_id);
        $surat->tanda_tangan = $path;
        $surat->status = 'Tertanda tangan';
        $surat->save();

        return back()->with('success', 'Tanda tangan berhasil diupload.');
    }
}
