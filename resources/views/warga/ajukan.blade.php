@extends('layouts.app')
@section('content')
<div class="card p-4">
  <h4>Ajukan Surat</h4>
  <form action="{{ route('warga.ajukan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
      <label>Judul</label>
      <input type="text" name="judul" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>File PDF</label>
      <input type="file" name="file_surat" accept="application/pdf" class="form-control" required>
    </div>
    <button class="btn btn-primary">Kirim</button>
  </form>
</div>
@endsection
