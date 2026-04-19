@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Booking Saya</h1>

@if ($bookings->count() == 0)
    <p class="text-gray-600">Anda belum memiliki booking.</p>
@else
    <div class="space-y-4">
        @foreach ($bookings as $booking)
            <div class="p-4 bg-white shadow rounded border">
                <p><strong>Studio:</strong> {{ $booking->studio->name }}</p>
                <p><strong>Tanggal:</strong> {{ $booking->date }}</p>
                <p><strong>Waktu:</strong> {{ $booking->start_time }} - {{ $booking->end_time }}</p>
                <p><strong>Total Harga:</strong> Rp {{ number_format($booking->total_price) }}</p>

                <a href="{{ route('studio.show', $booking->studio) }}"
                   class="mt-2 inline-block text-blue-600 underline">
                    Lihat Studio
                </a>
            </div>
        @endforeach
    </div>
@endif

@endsection
