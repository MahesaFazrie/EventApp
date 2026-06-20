<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $topics = ['Laravel', 'React', 'Vue', 'UI/UX Design', 'Digital Marketing', 'Startup Pitch', 'Python Data Science', 'Cybersecurity', 'Web3 & Crypto'];
        $cities = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Bali', 'Online (Zoom)'];
        $venues = ['Coworking Space', 'Convention Center', 'Hotel', 'Campus Auditorium'];

        $topic = $this->faker->randomElement($topics);
        $city = $this->faker->randomElement($cities);
        $venue = $city === 'Online (Zoom)' ? '' : $this->faker->randomElement($venues) . ' ';

        return [
            'title' => $topic . ' ' . $this->faker->words(2, true),
            'description' => $this->faker->paragraphs(3, true),
            'date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'location' => $venue . $city,
            'capacity' => $this->faker->randomElement([0, 50, 100, 200]), // 0 means unlimited
        ];
    }
}
