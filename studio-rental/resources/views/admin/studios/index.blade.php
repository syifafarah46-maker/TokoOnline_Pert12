@extends('layouts.app')

@section('content')

<div class="admin-studio-wrapper">
    
    <div class="header-action-bar">
        <h1 class="page-title">Kelola Studio Musik</h1>
        <a href="{{ route('admin.studios.create') }}" class="main-action-btn create-btn">
            <span class="btn-icon">+</span> Tambah Studio Baru
        </a>
    </div>

    <p class="welcome-text">Daftar semua studio yang tersedia di sistem.</p>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="responsive-table mt-30">
        @if ($studios->isEmpty())
            <div class="no-data-alert">
                <p>Belum ada studio yang terdaftar.</p>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Studio</th>
                        <th>Lokasi</th>
                        <th>Harga/Jam</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($studios as $studio)
                    <tr>
                        <td>{{ $studio->id }}</td>
                        <td>
                            <strong class="studio-name-list">{{ $studio->name }}</strong>
                        </td>
                        <td>{{ $studio->location }}</td>
                        <td>Rp {{ number_format($studio->hourly_rate, 0, ',', '.') }}</td>
                        <td class="table-image-cell">
                            <img src="{{ asset('storage/' . $studio->image) }}" alt="{{ $studio->name }}" class="studio-thumb">
                        </td>
                        <td>
                            <a href="{{ route('admin.studios.edit', $studio) }}" class="action-btn edit-btn">Edit</a>
                            
                            <form action="{{ route('admin.studios.destroy', $studio) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus studio ini?');">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

@endsection