@extends('layouts.app')

@section('content')

<div class="user-dashboard-wrapper">
    
    <h1 class="page-title">Selamat Datang, {{ $user->name ?? 'Pengunjung' }} 👋</h1>
    <p class="welcome-text">Selamat datang di Sistem Booking Studio Musik. Pilih menu di bawah untuk mulai melakukan pemesanan.</p>

    {{-- Banner --}}
    <div class="dashboard-banner">
        <img src="{{ asset('images/banner.jpeg') }}" alt="Banner Studio">
    </div>

    {{-- Menu Navigasi --}}
    <div class="dashboard-menu">
        <a href="{{ route('home') }}" class="menu-btn primary-btn">
            <span class="btn-icon">🎵</span> Cari Studio
        </a>
        <a href="{{ route('dashboard') }}" class="menu-btn green-btn">
            <span class="btn-icon">🗓️</span> Booking Saya
        </a>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="menu-btn secondary-btn">
                <span class="btn-icon">🚪</span> Logout
            </button>
        </form>
    </div>

    {{-- Info Booking --}}
    <h2 class="section-title">Jadwal Booking Anda</h2>

    @if ($bookings->count() == 0)
        <div class="no-booking-alert">
            <p>Belum ada jadwal pemesanan yang tercatat.</p>
            <a href="{{ route('home') }}">Mulai Booking Sekarang</a>
        </div>
    @else
        <div class="booking-list">
            @foreach ($bookings as $booking)
                <div class="booking-card {{ strtolower($booking->status) }}">
                    <div class="booking-header">
                        <strong class="studio-name">{{ $booking->studio->name }}</strong>
                        <span class="booking-status status-{{ strtolower($booking->status) }}">{{ $booking->status }}</span>
                    </div>
                    <div class="booking-info">
                        <div class="info-row">
                            <span class="label">📅 Tanggal:</span>
                            <span>{{ \Carbon\Carbon::parse($booking->date)->format('d F Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">⏱️ Waktu:</span>
                            {{-- Mengambil jam dari datetime object --}}
                            <span>{{ \Carbon\Carbon::parse($booking->start_datetime)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_datetime)->format('H:i') }}</span>
                        </div>
                        <div class="info-row total-price">
                            <span class="label">💰 Total Biaya:</span>
                            <span class="price-value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection