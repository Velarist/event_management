<?php

namespace Database\Factories;

use App\Models\Sponsor;
use Illuminate\Database\Eloquent\Factories\Factory;

class SponsorFactory extends Factory
{
    protected $model = Sponsor::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'logo' => 'sponsors/placeholder.png',
            'url' => $this->faker->url(),
            'is_active' => true,
            'order' => $this->faker->numberBetween(0, 100),
        ];
    }
}
