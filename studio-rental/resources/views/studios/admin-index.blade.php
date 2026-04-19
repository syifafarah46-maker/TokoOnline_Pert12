@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Kelola Studio</h1>

<a href="{{ route('admin.studios.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Tambah Studio
</a>

<table class="w-full bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-100">
            <th class="p-3 text-left">Nama</th>
            <th class="p-3 text-left">Harga / Jam</th>
            <th class="p-3">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($studios as $studio)
            <tr class="border-t">
                <td class="p-3">{{ $studio->name }}</td>
                <td class="p-3">Rp {{ number_format($studio->hourly_rate) }}</td>
                <td class="p-3 text-center">
                    <a href="{{ route('admin.studios.edit', $studio) }}"
                       class="text-blue-600 underline">
                        Edit
                    </a>

                    <form action="{{ route('admin.studios.destroy', $studio) }}" 
                          method="POST" class="inline-block ml-3"
                          onsubmit="return confirm('Hapus studio ini?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
