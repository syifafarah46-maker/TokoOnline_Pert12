@extends('layouts.app')

@section('content')

<div class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Find Your Perfect <span class="highlight">Sound Studio</span></h1>

        <form class="search-form" method="GET" action="{{ route('studios.search') }}">
            
            <div class="search-group">
                <label for="type">Type</label>
                <select name="type" id="type" class="search-control">
                    <option value="all">Semua</option>
                    <option value="duplex" {{ (request('type') == 'duplex') ? 'selected' : '' }}>Duplex</option>
                    <option value="standard" {{ (request('type') == 'standard') ? 'selected' : '' }}>Standard</option>
                    <option value="premium" {{ (request('type') == 'premium') ? 'selected' : '' }}>Premium</option>
                </select>
            </div>

            <div class="search-group">
                <label for="price">Price</label>
                <select name="price" id="price" class="search-control">
                    <option value="all">Semua Harga</option>
                    <option value="201-37k" {{ (request('price') == '201-37k') ? 'selected' : '' }}>Rp 201K - Rp 370K</option>
                    <option value="37k+" {{ (request('price') == '37k+') ? 'selected' : '' }}>Rp 370K+</option>
                </select>
            </div>

            <div class="search-group">
                <label for="area">Area</label>
                <select name="area" id="area" class="search-control">
                    <option value="all">Semua Area</option>
                    <option value="Jakarta" {{ (request('area') == 'Jakarta') ? 'selected' : '' }}>Jakarta</option>
                    <option value="Bandung" {{ (request('area') == 'Bandung') ? 'selected' : '' }}>Bandung</option>
                    </select>
            </div>
            
            <button type="submit" class="search-btn">Search</button>

        </form>
        </div>
</div>

<div class="container studio-grid-container">
    <h2 class="section-title">Studio Tersedia</h2>

    @if($studios->count() == 0)
        <p class="no-results-message">Tidak ada studio yang cocok dengan kriteria Anda.</p>
    @else
        <div class="studio-grid">
            @foreach($studios as $studio)
                <div class="studio-card">
                    <div class="studio-image-wrapper">
                        <img src="{{ asset('storage/' . $studio->image) }}" alt="{{ $studio->name }}">
                    </div>
                    <div class="studio-info">
                        <h3 class="studio-name">{{ $studio->name }}</h3>
                        <p class="studio-location">{{ $studio->location }}</p>
                        
                        <p class="studio-rate">
                            Rp {{ number_format($studio->hourly_rate, 0, ',', '.') }}/jam
                        </p>
                        
                        <a href="{{ route('studios.show', $studio) }}" class="detail-link">Lihat Detail &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection