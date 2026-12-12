<?php

namespace Tests\Feature;

use App\Models\AgendaSession;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ParticipantDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createFestivalEvent(): int
    {
        $eventDate = now()->addDays(3)->toDateString();

        return DB::table('events')->insertGetId([
            'name_en' => 'Fashion & F&B Festival 2027',
            'name_id' => 'Fashion & F&B Festival 2027',
            'slug' => 'expo',
            'type' => 'expo',
            'description_en' => 'Fashion and F&B exhibitions.',
            'description_id' => 'Pameran Fashion dan F&B.',
            'venue_en' => 'Blok M Hub',
            'venue_id' => 'Blok M Hub',
            'location' => 'Blok M Hub, Jakarta Selatan',
            'location_address' => 'Blok M, Jakarta Selatan',
            'start_date' => $eventDate,
            'end_date' => $eventDate,
            'is_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createFestivalRegistration(int $eventId): Registration
    {
        return Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'FNF2027-00001',
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'phone' => '081234567890',
            'category' => 'islamic_org',
            'registration_type' => 'participant',
            'status' => 'verified',
            'email_verified_at' => now(),
            'password' => 'secret123',
        ]);
    }

    public function test_new_festival_registrations_use_the_festival_code_prefix(): void
    {
        $registration = Registration::create([
            'event_id' => $this->createFestivalEvent(),
            'name' => 'Style Founder',
            'email' => 'founder@example.com',
            'phone' => '081234567890',
            'registration_type' => 'participant',
            'status' => 'pending',
            'password' => 'secret123',
        ]);

        $this->assertStringStartsWith('FNF2027-', $registration->registration_code);
    }

    private function createFestivalSchedule(int $eventId): void
    {
        AgendaSession::create([
            'event_id' => $eventId,
            'title_en' => 'Registration and Welcome Coffee',
            'title_id' => 'Registrasi dan Welcome Coffee',
            'description_en' => 'Participant registration.',
            'description_id' => 'Registrasi exhibitor.',
            'session_date' => '2027-03-04',
            'start_time' => '07:30',
            'end_time' => '08:30',
            'location' => 'Main Entrance, Blok M Hub',
            'is_published' => true,
        ]);
    }

    public function test_verified_participant_can_see_dashboard_identity_and_qr_code(): void
    {
        $registration = $this->createFestivalRegistration($this->createFestivalEvent());

        $this->withSession(['participant_registration_id' => $registration->id])
            ->get(route('participant.dashboard'))
            ->assertOk()
            ->assertSee('Siti Rahma')
            ->assertSee('FNF2027-00001')
            ->assertSee(route('participant.qrcode'), false);
    }

    public function test_logged_in_festival_participant_is_redirected_to_dashboard_from_homepage(): void
    {
        $registration = $this->createFestivalRegistration($this->createFestivalEvent());

        $this->withSession(['participant_registration_id' => $registration->id])
            ->get(route('home'))
            ->assertRedirect(route('participant.dashboard'));
    }

    public function test_festival_participant_stays_on_dashboard_when_switching_to_english(): void
    {
        $eventId = $this->createFestivalEvent();
        $this->createFestivalSchedule($eventId);
        $registration = $this->createFestivalRegistration($eventId);

        $this->withSession(['participant_registration_id' => $registration->id])
            ->from(route('participant.dashboard'))
            ->get(route('lang.switch', 'en'))
            ->assertRedirect(route('participant.dashboard', ['lang' => 'en']));

        $this->assertSame('en', session('locale'));

        $this->withSession([
            'participant_registration_id' => $registration->id,
            'locale' => 'en',
        ])
            ->get(route('participant.dashboard'))
            ->assertSee('Festival Agenda')
            ->assertSee('Exhibitor Menu')
            ->assertSee('Registration and Welcome Coffee')
            ->assertSee('Chefs & Culinary')
            ->assertSee('Exhibitor Dashboard');

        $this->withSession(['participant_registration_id' => $registration->id])
            ->get(route('lang.switch', ['locale' => 'en', 'redirect' => route('participant.dashboard'), 'lang' => 'en']))
            ->assertRedirect(route('participant.dashboard', ['lang' => 'en']));

        $this->assertSame('en', session('locale'));

        $this->withSession(['participant_registration_id' => $registration->id])
            ->get(route('participant.dashboard', ['lang' => 'en']))
            ->assertSee('Festival Agenda')
            ->assertSee('Registration and Welcome Coffee');
    }

    public function test_dashboard_language_query_switches_dashboard_content_directly(): void
    {
        $eventId = $this->createFestivalEvent();
        $this->createFestivalSchedule($eventId);
        $registration = $this->createFestivalRegistration($eventId);

        $this->withSession(['participant_registration_id' => $registration->id])
            ->get(route('participant.dashboard', ['lang' => 'en']))
            ->assertOk()
            ->assertSee('Festival Agenda')
            ->assertSee('Registration and Welcome Coffee');
    }

    public function test_track_capacity_cannot_be_overbooked(): void
    {
        $eventId = $this->createFestivalEvent();
        $track = AgendaSession::create([
            'event_id' => $eventId,
            'title_en' => 'Fashion Retail Strategy',
            'title_id' => 'Strategi Retail Fashion',
            'session_date' => '2027-03-04',
            'start_time' => '13:30',
            'end_time' => '15:30',
            'location' => 'Grand Ballroom',
            'track_group' => 'afternoon',
            'capacity' => 1,
            'is_published' => true,
        ]);

        $firstParticipant = $this->createFestivalRegistration($eventId);
        $secondParticipant = Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'FNF2027-00002',
            'name' => 'Rahma Putri',
            'email' => 'rahma@example.com',
            'phone' => '081234567891',
            'category' => 'islamic_org',
            'registration_type' => 'participant',
            'status' => 'verified',
            'email_verified_at' => now(),
            'password' => 'secret123',
        ]);

        $firstParticipant->update(['selected_track_id' => $track->id]);

        $this->withSession(['participant_registration_id' => $secondParticipant->id])
            ->post(route('participant.track.select'), ['track_id' => $track->id])
            ->assertStatus(422)
            ->assertSee('Kuota track sudah penuh.');

        $this->assertNull($secondParticipant->fresh()->selected_track_id);
    }

    public function test_verified_participant_can_download_an_e_ticket_pdf(): void
    {
        $registration = $this->createFestivalRegistration($this->createFestivalEvent());

        $response = $this->withSession(['participant_registration_id' => $registration->id])
            ->get(route('participant.e-ticket'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertGreaterThan(10000, strlen($response->getContent()));
    }

    public function test_participant_without_check_in_cannot_download_certificate(): void
    {
        $registration = $this->createFestivalRegistration($this->createFestivalEvent());

        $this->withSession(['participant_registration_id' => $registration->id])
            ->get(route('participant.certificate'))
            ->assertForbidden();
    }
}
