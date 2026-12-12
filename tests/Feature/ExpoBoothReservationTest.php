<?php

namespace Tests\Feature;

use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ExpoBoothReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function createExpoEvent(): int
    {
        return DB::table('events')->insertGetId([
            'name_en' => 'Fashion & F&B Festival 2027',
            'name_id' => 'Fashion & F&B Festival 2027',
            'slug' => 'expo',
            'type' => 'expo',
            'description_en' => 'Expo',
            'description_id' => 'Expo',
            'venue_en' => 'Blok M Hub, Jakarta Selatan',
            'venue_id' => 'Blok M Hub, Jakarta Selatan',
            'start_date' => '2027-03-04',
            'end_date' => '2027-03-04',
            'is_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_exhibitor_submission_records_the_flat_booth_total_price(): void
    {
        $this->createExpoEvent();

        $response = $this->post(route('register.expo.store'), [
            'name' => 'Asep Rahman',
            'email' => 'asep@gmail.com',
            'phone' => '081234567890',
            'company_name' => 'PT Hijau Mandiri',
            'registration_type' => 'exhibitor',
            'booth_interest_qty' => 2,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
            'privacy' => '1',
        ]);

        $response->assertRedirect(route('verify-email.show'));

        $registration = Registration::query()->where('email', 'asep@gmail.com')->firstOrFail();

        $this->assertSame(15800000, (int) $registration->booth_unit_price);
        $this->assertSame(31600000, (int) $registration->total_price);
    }

    public function test_exhibitor_submission_can_defer_booth_selection_until_after_verification(): void
    {
        $this->createExpoEvent();

        $response = $this->post(route('register.expo.store'), [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@gmail.com',
            'phone' => '081234567892',
            'company_name' => 'PT Lestari Hijau',
            'registration_type' => 'exhibitor',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
            'privacy' => '1',
        ]);

        $response->assertRedirect(route('verify-email.show'));

        $registration = Registration::query()->where('email', 'dewi@gmail.com')->firstOrFail();

        $this->assertSame(0, (int) $registration->total_price);
    }

    public function test_unverified_email_can_retry_registration(): void
    {
        Mail::fake();
        $eventId = $this->createExpoEvent();

        Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'EXPO-2026-00004',
            'name' => 'Pending Exhibitor',
            'email' => 'pending@gmail.com',
            'phone' => '081234567893',
            'company_name' => 'Pending Company',
            'registration_type' => 'exhibitor',
            'status' => 'pending',
            'password' => 'secret123',
        ]);

        $response = $this->post(route('register.expo.store'), [
            'name' => 'Retry Exhibitor',
            'email' => 'pending@gmail.com',
            'phone' => '081234567894',
            'company_name' => 'Retry Company',
            'registration_type' => 'exhibitor',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
            'privacy' => '1',
        ]);

        $response->assertRedirect(route('verify-email.show'));
    }

    public function test_paid_exhibitor_booking_appears_as_booked_on_floor_plan_using_buyer_name(): void
    {
        $eventId = $this->createExpoEvent();

        Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'EXPO-2026-00001',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567891',
            'company_name' => 'PT Bumi Sejahtera',
            'booth_numbers' => [12],
            'booth_unit_price' => 15800000,
            'total_price' => 15800000,
            'registration_type' => 'exhibitor',
            'status' => 'confirmed',
            'email_verified_at' => now(),
            'password' => 'secret123',
        ]);

        $response = $this->get(route('floorplan.index'));

        $response->assertOk();
        $response->assertSee('Booth 12');
        $response->assertSee('Sudah dipesan a.n. Budi Santoso');
        $response->assertSee('data-id="30"', false);
        $response->assertDontSee('data-id="31"', false);
        $response->assertDontSee('PT Bumi Sejahtera');
    }

    public function test_exhibitor_cannot_book_a_booth_outside_the_thirty_booth_layout(): void
    {
        $eventId = $this->createExpoEvent();

        $registration = Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'EXPO-2026-00005',
            'name' => 'Verified Exhibitor',
            'email' => 'verified@example.com',
            'phone' => '081234567895',
            'company_name' => 'Verified Company',
            'registration_type' => 'exhibitor',
            'status' => 'verified',
            'email_verified_at' => now(),
            'password' => 'secret123',
        ]);

        $response = $this->withSession([
            'participant_registration_id' => $registration->id,
        ])->post(route('expo.booking.reserve', ['boothNumber' => 31]));

        $response->assertStatus(422);
    }

    public function test_exhibitor_can_book_the_last_booth_in_the_layout(): void
    {
        $eventId = $this->createExpoEvent();

        $registration = Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'EXPO-2026-00006',
            'name' => 'Verified Exhibitor',
            'email' => 'verified-last-booth@example.com',
            'phone' => '081234567896',
            'company_name' => 'Verified Company',
            'registration_type' => 'exhibitor',
            'status' => 'verified',
            'email_verified_at' => now(),
            'password' => 'secret123',
        ]);

        $response = $this->withSession([
            'participant_registration_id' => $registration->id,
        ])->post(route('expo.booking.reserve', ['boothNumber' => 30]));

        $response->assertOk()->assertJson([
            'status' => 'ok',
            'booth_number' => 30,
        ]);
        $this->assertSame([30], $registration->fresh()->booth_numbers);
    }

    public function test_exhibitor_cannot_book_a_booth_already_reserved_by_another_verified_registration(): void
    {
        $eventId = $this->createExpoEvent();

        Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'EXPO-2026-00002',
            'name' => 'Existing Exhibitor',
            'email' => 'existing@example.com',
            'phone' => '081234567890',
            'company_name' => 'Existing Company',
            'booth_number' => 12,
            'booth_numbers' => [12],
            'registration_type' => 'exhibitor',
            'status' => 'verified',
            'email_verified_at' => now(),
            'password' => 'secret123',
        ]);

        $requestingRegistration = Registration::create([
            'event_id' => $eventId,
            'registration_code' => 'EXPO-2026-00003',
            'name' => 'Another Exhibitor',
            'email' => 'requesting@example.com',
            'phone' => '081234567891',
            'company_name' => 'Requesting Company',
            'registration_type' => 'exhibitor',
            'status' => 'verified',
            'email_verified_at' => now(),
            'password' => 'secret123',
        ]);

        $response = $this->withSession([
            'participant_registration_id' => $requestingRegistration->id,
        ])->post(route('expo.booking.reserve', ['boothNumber' => 12]));

        $response->assertStatus(409);
        $response->assertJson(['message' => 'Booth sudah dipesan exhibitor lain.']);
    }
}
