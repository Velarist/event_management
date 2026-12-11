<?php

namespace Tests\Feature;

use Database\Seeders\FestivalEventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FestivalEventSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_consolidates_legacy_event_and_preserves_registration_and_schedule(): void
    {
        $now = now();
        $legacyId = DB::table('events')->insertGetId([
            'name_en' => 'Legacy Summit',
            'name_id' => 'Legacy Summit',
            'slug' => 'kongres',
            'type' => 'congress',
            'start_date' => '2026-11-21',
            'end_date' => '2026-11-21',
            'is_published' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('events')->insert([
            'name_en' => 'Legacy Expo',
            'name_id' => 'Legacy Expo',
            'slug' => 'expo',
            'type' => 'expo',
            'start_date' => '2026-11-20',
            'end_date' => '2026-11-22',
            'is_published' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('registrations')->insert([
            'event_id' => $legacyId,
            'registration_code' => 'LEGACY-001',
            'name' => 'Festival Visitor',
            'email' => 'visitor@example.test',
            'phone' => '08123456789',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('agenda_sessions')->insert([
            'event_id' => $legacyId,
            'title_en' => 'Legacy welcome',
            'title_id' => 'Sambutan lama',
            'session_date' => '2026-11-21',
            'start_time' => '07:30',
            'end_time' => '08:30',
            'location' => 'Legacy venue',
            'is_published' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->seed(FestivalEventSeeder::class);

        $festivalId = DB::table('registrations')
            ->where('registration_code', 'LEGACY-001')
            ->value('event_id');
        $this->assertDatabaseCount('events', 1);
        $this->assertDatabaseMissing('events', ['slug' => 'kongres']);
        $this->assertDatabaseHas('events', [
            'id' => $festivalId,
            'slug' => 'expo',
            'type' => 'expo',
        ]);
        $this->assertSame(
            '2027-03-04',
            substr(DB::table('events')->where('id', $festivalId)->value('start_date'), 0, 10),
        );
        $this->assertSame(
            '2027-03-04',
            substr(DB::table('events')->where('id', $festivalId)->value('end_date'), 0, 10),
        );
        $this->assertDatabaseHas('agenda_sessions', [
            'event_id' => $festivalId,
            'title_en' => 'Festival Registration and Welcome',
        ]);
        $sessionDate = DB::table('agenda_sessions')
            ->where('event_id', $festivalId)
            ->where('title_en', 'Festival Registration and Welcome')
            ->value('session_date');
        $this->assertSame('2027-03-04', substr($sessionDate, 0, 10));
        $this->assertDatabaseCount('agenda_sessions', 7);

        $this->seed(FestivalEventSeeder::class);
        $this->assertDatabaseCount('events', 1);
        $this->assertDatabaseCount('agenda_sessions', 7);
    }
}
