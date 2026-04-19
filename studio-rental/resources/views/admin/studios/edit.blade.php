@extends('layouts.app')

@section('content')

<div class="admin-form-wrapper">
    
    <div class="header-action-bar">
        <h1 class="page-title">Edit Studio: {{ $studio->name }} ✏️</h1>
        <a href="{{ route('admin.studios.index') }}" class="back-link">
            &larr; Kembali ke Daftar Studio
        </a>
    </div>

    <p class="welcome-text">Perbarui informasi studio musik ini.</p>

    <form action="{{ route('admin.studios.update', $studio) }}" method="POST" enctype="multipart/form-data" class="app-form">
        @csrf
        @method('PUT') 

        <div class="form-grid">
            
            <div class="form-group-column">
                <div class="form-group-item">
                    <label for="name">Nama Studio</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Nama Studio" 
                           value="{{ old('name', $studio->name) }}" required>
                    @error('name') <p class="error-message">{{ $message }}</p> @enderror
                </div>
                
                <div class="form-group-item">
                    <label for="location">Lokasi</label>
                    <input type="text" name="location" id="location" class="form-control" placeholder="Lokasi Studio" 
                           value="{{ old('location', $studio->location) }}" required>
                    @error('location') <p class="error-message">{{ $message }}</p> @enderror
                </div>

                <div class="form-group-item">
                    <label for="hourly_rate">Harga Sewa per Jam (Rp)</label>
                    <input type="number" name="hourly_rate" id="hourly_rate" class="form-control" placeholder="Harga per Jam" 
                           value="{{ old('hourly_rate', $studio->hourly_rate) }}" required>
                    @error('hourly_rate') <p class="error-message">{{ $message }}</p> @enderror
                </div>
                
                <div class="form-group-item">
                    <label for="size">Ukuran Studio (Opsional)</label>
                    <input type="text" name="size" id="size" class="form-control" placeholder="Ukuran Studio" 
                           value="{{ old('size', $studio->size) }}">
                    @error('size') <p class="error-message">{{ $message }}</p> @enderror
                </div>

            </div>

            <div class="form-group-column">
                <div class="form-group-item">
                    <label for="description">Deskripsi Lengkap</label>
                    <textarea name="description" id="description" rows="5" class="form-control" required>{{ old('description', $studio->description) }}</textarea>
                    @error('description') <p class="error-message">{{ $message }}</p> @enderror
                </div>

                <div class="form-group-item">
                    <label for="equipment">Daftar Peralatan / Fasilitas</label>
                    <textarea name="equipment" id="equipment" rows="3" class="form-control" placeholder="Daftar Peralatan">{{ old('equipment', $studio->equipment) }}</textarea>
                    @error('equipment') <p class="error-message">{{ $message }}</p> @enderror
                </div>
                
                <div class="form-group-item">
                    <label for="image">Gambar Utama Studio (Biarkan kosong jika tidak ingin diubah)</label>
                    <input type="file" name="image" id="imageInput" class="form-control file-input">
                    @error('image') <p class="error-message">{{ $message }}</p> @enderror

                    <p class="mt-10 current-image-label">Gambar Saat Ini:</p>
                    <img id="previewImage" 
                         src="{{ asset('storage/' . $studio->image) }}"
                         alt="Gambar Studio Saat Ini"
                         style="width: 150px; height: 150px; margin-top: 15px; border-radius: 8px; object-fit: cover;">
                </div>
            </div>

        </div>
        
        <div class="button-container">
            <button type="submit" class="main-action-btn update-btn">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('imageInput');
        const preview = document.getElementById('previewImage');

        input.addEventListener('change', function (e) {
            const file = e.target.files[0];

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                // Jika input dibatalkan, kembalikan gambar ke gambar lama
                preview.src = "{{ asset('storage/' . $studio->image) }}";
            }
        });
    });
</script>

@endsection