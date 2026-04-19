@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Tambah Studio</h1>

<form action="{{ route('admin.studios.store') }}" 
      method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div>
        <label class="block font-semibold">Nama Studio</label>
        <input type="text" name="name" class="border p-2 w-full rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Deskripsi</label>
        <textarea name="description" class="border p-2 w-full rounded" required></textarea>
    </div>

    <div>
        <label class="block font-semibold">Harga per Jam</label>
        <input type="number" name="hourly_rate" class="border p-2 w-full rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Gambar Studio</label>
        <input type="file" name="image" class="border p-2 w-full rounded">
    </div>

    <button class="bg-green-600 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>
@endsection
