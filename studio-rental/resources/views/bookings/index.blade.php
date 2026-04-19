@extends('layouts.app')

@section('content')
<h1 class="text-4xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-blue-300 to-blue-700">
    Semua Booking
</h1>

@if ($bookings->count() == 0)
    <p class="text-gray-300">Belum ada booking.</p>
@else
    <div class="space-y-4">
        @foreach ($bookings as $booking)
            <div class="p-4 bg-navy-800 shadow rounded border border-navy-700">
                <p><strong>User:</strong> {{ $booking->user->name }}</p>
                <p><strong>Studio:</strong> {{ $booking->studio->name }}</p>
                <p><strong>Tanggal:</strong> {{ $booking->date }}</p>
                <p><strong>Waktu:</strong> {{ $booking->start_time }} - {{ $booking->end_time }}</p>
                <p><strong>Total Harga:</strong> Rp {{ number_format($booking->total_price) }}</p>
            </div>
        @endforeach
    </div>
@endif
@endsection
