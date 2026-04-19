<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location'); // PASTIKAN KOLOM INI ADA!
            $table->text('description');
            $table->unsignedInteger('hourly_rate');
            $table->string('size')->nullable(); // PASTIKAN KOLOM INI ADA!
            $table->text('equipment')->nullable(); // PASTIKAN KOLOM INI ADA!
            $table->string('image')->nullable(); // PASTIKAN KOLOM INI ADA!
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};