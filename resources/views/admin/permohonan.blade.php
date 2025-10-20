@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-4">

    <!-- Header -->
    <div class="flex items-center mb-4">
        <h1 class="text-lg font-bold text-gray-800">Permohonan Masuk</h1>
    </div>
    <p class="text-sm text-gray-500 mb-4">Daftar pengajuan surat oleh warga yang menunggu verifikasi</p>

    <!-- Statistik -->
    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-white rounded-xl shadow p-3 text-center">
            <div class="text-blue-600 font-semibold text-lg">{{ count($surats) }}</div>
            <div class="text-gray-500 text-xs">Total</div>
        </div>
        <div class="bg-white rounded-xl shadow p-3 text-center">
            <div class="text-yellow-500 font-semibold text-lg">
                {{ collect($surats)->where('status', 'Menunggu')->count() }}
            </div>
            <div class="text-gray-500 text-xs">Menunggu</div>
        </div>
        <div class="bg-white rounded-xl shadow p-3 text-center">
            <div class="text-green-500 font-semibold text-lg">
                {{ collect($surats)->where('status', 'Diproses')->count() + collect($surats)->where('status', 'Selesai')->count() }}
            </div>
            <div class="text-gray-500 text-xs">Proses / Selesai</div>
        </div>
    </div>

    <!-- Daftar Surat -->
    <div class="space-y-3 pb-24">
        @foreach ($surats as $s)
            <div class="bg-white rounded-xl shadow p-4">
                <div class="flex justify-between items-center mb-2">
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $s->judul }}</h3>
                        <p class="text-sm text-gray-500">{{ $s->tanggal ?? '12 Okt 2025' }}</p>
                    </div>

                    <!-- Status badge -->
                    <div>
                        @if ($s->status === 'Menunggu')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">Menunggu</span>
                        @elseif ($s->status === 'Diproses')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">Diproses</span>
                        @elseif ($s->status === 'Selesai')
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">Selesai</span>
                        @endif
                    </div>
                </div>

                <!-- Tombol lihat detail -->
                <div class="flex justify-end">
                    <a href="/storage/uploads/surat/{{ $s->file_surat }}" target="_blank"
                       class="mt-2 text-xs bg-pink-100 text-pink-700 px-4 py-1.5 rounded-full shadow-sm hover:bg-pink-200 transition">
                       Lihat Detail
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Search bar bawah -->
    <div class="fixed bottom-0 left-0 w-full bg-white border-t p-3">
        <div class="flex items-center bg-gray-100 rounded-full px-3 py-2">
            <input type="text" placeholder="Cari nama / NIK" class="bg-transparent flex-grow text-sm outline-none">
            <button class="text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 15.232l3.536 3.536m-6.768-2.768a6 6 0 1112 0 6 6 0 01-12 0z" />
                </svg>
            </button>
        </div>
    </div>

</div>
@endsection
