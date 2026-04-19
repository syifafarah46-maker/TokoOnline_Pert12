<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class anggota extends Model
{
    public $timestamps = true; 
    protected $table = "anggota"; 
    // protected $fillable = ['nama','hp']; 
    protected $guarded = ['id']; 
    // use HasFactory;
}
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController; 
 
Route::get('/', function () { 
    return view('welcome'); 
}); 
 
Route::resource('anggota', AnggotaController::class);