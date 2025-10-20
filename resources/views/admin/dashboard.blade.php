@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-pink-50 to-blue-50 flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg p-5 hidden md:block">
        <h2 class="text-2xl font-bold text-pink-500 mb-6">Desa Digital</h2>
        <ul class="space-y-3">
            <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-pink-100">🏠 Dashboard</a></li>
            <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-pink-100">📜 Surat Masuk</a></li>
            <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-pink-100">📤 Surat Keluar</a></li>
            <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-pink-100">👥 Data Warga</a></li>
            <li><a href="#" class="block px-3 py-2 rounded-lg hover:bg-pink-100">⚙️ Pengaturan</a></li>
        </ul>
        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="w-full bg-pink-500 text-white px-3 py-2 rounded-lg hover:bg-pink-600">
                Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h1 class="text-3xl font-semibold text-gray-800 mb-4">Selamat Datang, {{ Auth::user()->name }}</h1>
            <p class="text-gray-600">Ini adalah halaman dashboard admin Desa Digital 💻✨</p>
        </div>
    </main>
</div>
@endsection
