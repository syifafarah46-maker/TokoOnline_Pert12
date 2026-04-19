@extends('layouts.app')

@section('content')

<div class="admin-form-wrapper">
    
    <div class="header-action-bar">
        <h1 class="page-title">Tambah Studio Baru 🎤</h1>
        <a href="{{ route('admin.studios.index') }}" class="back-link">
            &larr; Kembali ke Daftar Studio
        </a>
    </div>

    <p class="welcome-text">Isi detail studio untuk menambahkan studio baru ke dalam sistem.</p>

    <form action="{{ route('admin.studios.store') }}" method="POST" enctype="multipart/form-data" class="app-form">
        @csrf

        <div class="form-grid">
            
            <div class="form-group-column">
                <div class="form-group-item">
                    <label for="name">Nama Studio</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Contoh: Studio A - The Masterpiece" value="{{ old('name') }}" required>
                    @error('name') <p class="error-message">{{ $message }}</p> @enderror
                </div>
                
                <div class="form-group-item">
                    <label for="location">Lokasi</label>
                    <input type="text" name="location" id="location" class="form-control" placeholder="Contoh: Jakarta Selatan" value="{{ old('location') }}" required>
                    @error('location') <p class="error-message">{{ $message }}</p> @enderror
                </div>

                <div class="form-group-item">
                    <label for="hourly_rate">Harga Sewa per Jam (Rp)</label>
                    <input type="number" name="hourly_rate" id="hourly_rate" class="form-control" placeholder="Contoh: 350000" value="{{ old('hourly_rate') }}" required>
                    @error('hourly_rate') <p class="error-message">{{ $message }}</p> @enderror
                </div>
                
                <div class="form-group-item">
                    <label for="size">Ukuran Studio (Opsional)</label>
                    <input type="text" name="size" id="size" class="form-control" placeholder="Contoh: 30 SQ.FT" value="{{ old('size') }}">
                    @error('size') <p class="error-message">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="form-group-column">
                <div class="form-group-item">
                    <label for="description">Deskripsi Lengkap</label>
                    <textarea name="description" id="description" rows="5" class="form-control" required>{{ old('description') }}</textarea>
                    @error('description') <p class="error-message">{{ $message }}</p> @enderror
                </div>

                <div class="form-group-item">
                    <label for="equipment">Daftar Peralatan / Fasilitas</label>
                    <textarea name="equipment" id="equipment" rows="3" class="form-control" placeholder="Contoh: Console Neve, Mic U87, Monitor Adam">{{ old('equipment') }}</textarea>
                    @error('equipment') <p class="error-message">{{ $message }}</p> @enderror
                </div>
                
                <div class="form-group-item">
                    <label for="image">Gambar Utama Studio</label>
                    <input type="file" name="image" id="image" class="form-control file-input" required>
                    @error('image') <p class="error-message">{{ $message }}</p> @enderror
                </div>
            </div>

        </div>
        
        <div class="button-container">
            <button type="submit" class="main-action-btn">
                Simpan Studio
            </button>
        </div>
    </form>
</div>

@endsection