@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl shadow-md mt-10 p-6 text-center">
    <h2 class="text-xl font-semibold text-gray-700 mb-2">Konfirmasi</h2>
    <p class="text-gray-500 mb-4">Gunakan tanda tangan digital untuk validasi surat resmi</p>

    <div class="border border-gray-200 rounded-2xl overflow-hidden bg-gray-50">
        <img src="{{ asset('images/contoh-surat.png') }}" alt="Surat contoh" class="w-full">
    </div>

    <div class="flex flex-col mt-6 gap-3">
        <button class="bg-gradient-to-r from-blue-400 to-pink-400 text-white px-6 py-3 rounded-xl font-semibold hover:shadow-md">
            ✅ Konfirmasi & Simpan
        </button>
        <a href="{{ route('admin.ttddigital') }}" 
           class="border border-gray-300 text-gray-600 px-6 py-3 rounded-xl hover:bg-gray-50 font-medium">
            ❌ Batal
        </a>
    </div>
</div>
@endsection
