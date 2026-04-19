<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Impor Model User
use App\Models\Studio; // Impor Model Studio
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. DATA PENGGUNA (USER SEEDER)
        
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin1@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin', 
        ]);

        // User Biasa / Pengunjung
        User::create([
            'name' => 'Mingyu',
            'email' => 'mingyu@gmail.com',
            'password' => Hash::make('mingyubaksu'),
            'role' => 'user', 
        ]);
        
        // User Dummy
        User::factory()->count(3)->create();

        // 2. DATA STUDIO (STUDIO SEEDER)
        
        Studio::create([
            'name' => 'Studio A - The Masterpiece',
            'location' => 'Jakarta Selatan',
            'description' => 'Studio recording premium dengan akustik kelas dunia dan peralatan analog terbaik.',
            'hourly_rate' => 350000,
            'size' => '30 SQ.FT',
            'equipment' => 'Neve Console, U87 Mic',
            'image' => 'studios/studio_masterpiece.jpg', 
        ]);

        Studio::create([
            'name' => 'Studio B - Vocal Booth',
            'location' => 'Jakarta Barat',
            'description' => 'Ruang khusus untuk perekaman vokal dan podcast. Sangat terisolasi.',
            'hourly_rate' => 200000,
            'size' => '15 SQ.FT',
            'equipment' => 'Apollo Interface, Rode NT1',
            'image' => 'studios/studio_vocal.jpg', 
        ]);
        
        Studio::create([
            'name' => 'Studio C - Rehearsal Room',
            'location' => 'Bandung',
            'description' => 'Ruang latihan band yang luas dan nyaman dengan backline lengkap.',
            'hourly_rate' => 150000,
            'size' => '45 SQ.FT',
            'equipment' => 'Drum Kit, Guitar Amps, PA System',
            'image' => 'studios/studio_rehearsal.jpg', 
        ]);

        // Studio Dummy
        Studio::factory()->count(2)->create();
    }
}