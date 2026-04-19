@extends('layouts.app')

@section('content')
<h1 class="text-4xl font-extrabold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-blue-300 to-blue-700">
    Pembayaran Booking
</h1>

<div class="p-6 bg-navy-800 shadow rounded border border-navy-700 max-w-md mx-auto">
    <p class="mb-4"><strong>Studio:</strong> {{ $booking->studio->name }}</p>
    <p class="mb-4"><strong>Tanggal:</strong> {{ $booking->date }}</p>
    <p class="mb-4"><strong>Waktu:</strong> {{ $booking->start_time }} - {{ $booking->end_time }}</p>
    <p class="mb-4"><strong>Total:</strong> Rp {{ number_format($booking->total_price) }}</p>

    <form action="{{ route('bookings.pay', $booking) }}" method="POST" class="space-y-4">
        @csrf
        <label class="block">
            <span class="text-white">Metode Pembayaran</span>
            <select name="payment_method" class="w-full p-2 rounded bg-navy-700 border border-navy-600 text-white">
                <option value="transfer">Transfer Bank</option>
                <option value="cod">Cash on Delivery</option>
            </select>
        </label>

        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold">
            Bayar Sekarang
        </button>
    </form>
</div>
@endsection
