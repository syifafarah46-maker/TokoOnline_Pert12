<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil booking user
        $bookings = Booking::with('studio')
            ->where('user_id', $user->id)
            ->orderBy('date', 'asc')
            ->get();

        return view('dashboard.dashboard', compact('user', 'bookings'));
    }
}
