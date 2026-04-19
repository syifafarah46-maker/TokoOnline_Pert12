<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Studio;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Untuk perhitungan waktu yang lebih baik

class BookingController extends Controller
{
    /**
     * Menyimpan pemesanan baru (POST /studio/{studio}/book).
     */
    public function store(Request $request, Studio $studio)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $startDateTime = Carbon::parse($request->date . ' ' . $request->start_time);
        $endDateTime = Carbon::parse($request->date . ' ' . $request->end_time);
        
        $durationHours = $endDateTime->diffInMinutes($startDateTime) / 60;
        $totalPrice = $durationHours * $studio->hourly_rate;

        // Cek Ketersediaan (Tumpang Tindih)
        $isBooked = Booking::where('studio_id', $studio->id)
            ->where('date', $request->date)
            ->where(function($query) use ($startDateTime, $endDateTime) {
                $query->where('start_datetime', '<', $endDateTime)
                      ->where('end_datetime', '>', $startDateTime);
            })
            ->exists();
            
        if ($isBooked) {
            return back()->with('error', 'Waktu yang dipilih sudah dipesan.')->withInput();
        }

        try {
            DB::beginTransaction();

            Booking::create([
                'user_id' => Auth::id(),
                'studio_id' => $studio->id,
                'date' => $request->date,
                'start_datetime' => $startDateTime,
                'end_datetime' => $endDateTime,
                'duration_hours' => $durationHours,
                'total_price' => $totalPrice,
                'status' => 'Pending',
            ]);

            DB::commit();

            return redirect()->route('dashboard')->with('success', 'Booking berhasil dibuat. Silakan tunggu konfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan pemesanan. Coba lagi.')->withInput();
        }
    }

    /**
     * Tampilkan daftar pemesanan milik user yang sedang login (GET /dashboard).
     */
    public function myBookings()
    {
        $user = Auth::user();

        $bookings = Booking::with('studio')
            ->where('user_id', $user->id)
            ->orderBy('start_datetime', 'desc')
            ->get();

        return view('dashboard.dashboard', compact('user', 'bookings'));
    }
}