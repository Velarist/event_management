<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        DB::table('events')->insert([
            'name_en' => 'Fashion & F&B Festival 2027',
            'name_id' => 'Fashion & F&B Festival 2027',
            'slug' => 'expo',
            'type' => 'expo',
            'description_en' => 'One festival with Fashion and F&B exhibitions.',
            'description_id' => 'Satu festival dengan pameran Fashion dan F&B.',
            'venue_en' => 'Blok M Hub, South Jakarta',
            'venue_id' => 'Blok M Hub, Jakarta Selatan',
            'location' => 'Blok M Hub, Jakarta Selatan',
            'start_date' => '2027-03-04',
            'end_date' => '2027-03-04',
            'is_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Fashion & F&B Festival 2027')
            ->assertSee('0811-2222-3333');
    }
}
