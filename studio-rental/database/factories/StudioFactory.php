<?php

namespace Database\Factories;

use App\Models\Studio;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudioFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Studio::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Data yang harus dibuat secara otomatis oleh Faker
        return [
            'name' => 'Studio ' . $this->faker->unique()->company,
            'location' => $this->faker->city,
            'description' => $this->faker->paragraph(3),
            'hourly_rate' => $this->faker->numberBetween(100000, 500000), // Harga antara 100rb - 500rb
            'size' => $this->faker->numberBetween(15, 60) . ' SQ.FT',
            'equipment' => 'Mixer ' . $this->faker->word . ', ' . $this->faker->word . ' Microphone',
            // Gunakan gambar dummy default jika tidak ada gambar yang di-upload
            'image' => 'studios/default_studio.jpg', 
        ];
    }
}