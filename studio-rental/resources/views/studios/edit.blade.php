@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Edit Studio</h1>

<form action="{{ route('admin.studios.update', $studio) }}" 
      method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block font-semibold">Nama Studio</label>
        <input type="text" name="name" value="{{ $studio->name }}" 
               class="border p-2 w-full rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Deskripsi</label>
        <textarea name="description" class="border p-2 w-full rounded" required>{{ $studio->description }}</textarea>
    </div>

    <div>
        <label class="block font-semibold">Harga per Jam</label>
        <input type="number" name="hourly_rate" 
               value="{{ $studio->hourly_rate }}"
               class="border p-2 w-full rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Gambar Studio</label>
        <input type="file" name="image" class="border p-2 w-full rounded">

        @if ($studio->image)
            <img src="{{ asset('storage/' . $studio->image) }}" 
                 class="w-40 mt-3 rounded">
        @endif
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Update
    </button>
</form>
@endsection
