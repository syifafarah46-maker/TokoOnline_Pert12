<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Anggota; 
class DatabaseSeeder extends Seeder
{
   
    public function run(): void
    {
        Anggota :: create([
            'nama'=> 'Kim Mingyu',
            'hp' => '081223450978',
        ]);
        Anggota :: create([
            'nama'=> 'Kwon Hoshi',
            'hp' => '085778566543',
        ]);
        Anggota :: create([
            'nama'=> 'Joshua Hong',
            'hp' => '081324347888',
        ]);
       
    }
}
