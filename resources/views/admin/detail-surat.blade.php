@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8 mt-8 border border-gray-100">
    <h2 class="text-2xl font-semibold text-gray-700 mb-4">Detail Surat</h2>

    <div class="space-y-2 text-gray-600">
        <p><strong>Nama:</strong> {{ $surat->user->name }}</p>
        <p><strong>NIK:</strong> {{ $surat->user->nik }}</p>
        <p><strong>Alamat:</strong> {{ $surat->user->alamat }}</p>
        <p><strong>No. HP:</strong> {{ $surat->user->no_hp }}</p>
        <hr class="my-4">
        <p><strong>Jenis Surat:</strong> {{ $surat->jenis_surat }}</p>
        <p><strong>Keperluan:</strong> {{ $surat->keperluan }}</p>
        <p><strong>Tanggal Pengajuan:</strong> {{ \Carbon\Carbon::parse($surat->created_at)->format('d M Y') }}</p>

        <div class="flex items-center gap-2 mt-3">
            <span class="px-3 py-1 rounded-lg text-sm {{ $surat->status == 'Disetujui' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                {{ $surat->status }}
            </span>
        </div>
    </div>

    <div class="flex justify-between mt-6">
        <a href="#" class="bg-blue-100 text-blue-600 hover:bg-blue-200 px-4 py-2 rounded-lg">Cetak/Unduh PDF</a>
        <a href="#" class="bg-pink-100 text-pink-600 hover:bg-pink-200 px-4 py-2 rounded-lg">Edit</a>
    </div>
</div>
@endsection
