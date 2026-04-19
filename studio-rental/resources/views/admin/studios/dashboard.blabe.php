@extends('layouts.app')

@section('content')

<div class="admin-dashboard-wrapper">
    <h1 class="page-title">Admin Dashboard</h1>
    <p class="welcome-text">Selamat datang di panel Admin. Pilih modul yang ingin Anda kelola.</p>

    <div class="dashboard-stats-grid">
        
        <div class="stat-card card-studio">
            <div class="stat-value">5</div>
            <div class="stat-label">Total Studio</div>
            <a href="{{ route('admin.studios.index') }}" class="manage-link">Kelola Studio &rarr;</a>
        </div>
        
        <div class="stat-card card-booking">
            <div class="stat-value">25</div>
            <div class="stat-label">Total Booking Aktif</div>
            <a href="#" class="manage-link">Kelola Booking &rarr;</a>
        </div>
        
        <div class="stat-card card-user">
            <div class="stat-value">120</div>
            <div class="stat-label">Total Pengguna</div>
            <a href="#" class="manage-link">Kelola Pengguna &rarr;</a>
        </div>
        
    </div>
    
    <div class="quick-links">
        <h2>Aksi Cepat</h2>
        <a href="{{ route('admin.studios.create') }}" class="quick-link-btn create-btn">
            <span class="btn-icon">+</span> Tambah Studio Baru
        </a>
        <a href="{{ route('admin.studios.index') }}" class="quick-link-btn manage-btn">
            Lihat Semua Studio
        </a>
    </div>
</div>

@endsection