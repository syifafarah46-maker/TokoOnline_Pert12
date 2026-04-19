<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudioController extends Controller
{
    // =======================================================
    // PUBLIC ACCESS METHODS
    // =======================================================

    /**
     * Tampilkan daftar semua studio (GET / atau /studios).
     */
    public function index()
    {
        $studios = Studio::all(); 
        // TELAH DIUBAH ke 'studios.index'
        return view('studios.index', compact('studios')); 
    }
    
    /**
     * Tampilkan hasil pencarian studio (GET /studios/search).
     */
    public function search(Request $request)
    {
        $type = $request->input('type');
        $price = $request->input('price');
        $area = $request->input('area');
        $query = Studio::query();

        // Implementasi sederhana filter (seperti yang dibahas sebelumnya)
        if ($area && $area !== 'all') {
            $query->where('location', 'like', '%' . $area . '%');
        }
        // ... (tambahkan filter harga/tipe di sini)
        
        $studios = $query->get();

        // TELAH DIUBAH ke 'studios.index'
        return view('studios.index', compact('studios', 'type', 'price', 'area'));
    }

    /**
     * Tampilkan detail studio tertentu (GET /studio/{studio}).
     */
    public function show(Studio $studio)
    {
        // View Path Studio Detail
        return view('studios.show', compact('studio')); 
    }

    // =======================================================
    // ADMIN CRUD METHODS
    // (Tidak ada perubahan, sudah benar merujuk ke admin.studios.X)
    // =======================================================

    /**
     * Tampilkan daftar semua studio untuk Admin (GET /admin/studios).
     */
    public function adminIndex()
    {
        $studios = Studio::orderBy('name')->get(); 
        return view('admin.studios.index', compact('studios')); 
    }

    // ... (method create, store, edit, update, destroy lainnya tetap sama)
}