@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-pink-50 to-white px-6 py-10">
    <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg border border-pink-100">
        <div class="flex items-center justify-between px-6 py-4 border-b border-pink-100 bg-pink-100/40 rounded-t-2xl">
            <h2 class="text-xl font-semibold text-pink-700 flex items-center gap-2">
                <i class="fa-solid fa-pen-nib"></i> Tanda Tangan Digital
            </h2>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm bg-pink-500 text-white font-medium px-4 py-1.5 rounded-md hover:bg-pink-600 transition">
                    Logout
                </button>
            </form>
        </div>

        <div class="p-6">
            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-700 border border-green-200 px-4 py-2 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-scroll text-pink-500"></i>
                Daftar Surat Siap Tanda Tangan
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border border-pink-100 rounded-xl overflow-hidden">
                    <thead class="bg-pink-100 text-pink-700 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">Nama Pemohon</th>
                            <th class="px-6 py-3 text-left font-semibold">Jenis Surat</th>
                            <th class="px-6 py-3 text-left font-semibold">Tanggal</th>
                            <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50">
                        @foreach ($surat as $item)
                        <tr class="hover:bg-pink-50 transition">
                            <td class="px-6 py-4">{{ $item->nama_pemohon }}</td>
                            <td class="px-6 py-4">{{ $item->jenis_surat }}</td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.tanda.tangan.upload') }}" method="POST" enctype="multipart/form-data" class="inline-block upload-form">
                                    @csrf
                                    <input type="hidden" name="surat_id" value="{{ $item->id }}">

                                    <label class="relative inline-block cursor-pointer bg-pink-200 text-gray-700 font-medium py-2 px-4 rounded-xl hover:bg-pink-300 transition">
                                        Upload Tanda Tangan
                                        <input type="file" name="tanda_tangan" accept="image/*" class="hidden" onchange="this.form.submit()">
                                    </label>
                                </form>

                                {{-- tampilkan hanya jika ID surat ini yang barusan diupload --}}
                                @if (session('uploaded_surat_id') == $item->id && session('tanda_tangan_path'))
                                    <div class="mt-3">
                                        <img src="{{ asset('storage/' . session('tanda_tangan_path')) }}" alt="Tanda Tangan" class="h-24 mx-auto rounded-md shadow-md border border-pink-200">
                                        <button onclick="window.location.href='{{ route('admin.surat.preview', $item->id) }}'"
    class="mt-2 bg-pink-500 text-white px-3 py-1 rounded-lg hover:bg-pink-600 transition text-sm">
    Gunakan tanda tangan ini
</button>

                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
