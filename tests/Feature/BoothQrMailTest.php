<?php

namespace Tests\Feature;

use App\Mail\BoothQrMail;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class BoothQrMailTest extends TestCase
{
    use RefreshDatabase;

    private function exhibitor(): Registration
    {
        $event = Event::create([
            'name_en' => 'Festival', 'name_id' => 'Festival', 'slug' => 'expo', 'type' => 'expo',
            'description_en' => '-', 'description_id' => '-', 'venue_en' => '-', 'venue_id' => '-',
            'location' => '-', 'location_address' => '-', 'start_date' => now()->addMonth(),
            'end_date' => now()->addMonth(), 'is_published' => true,
        ]);

        return Registration::create([
            'event_id' => $event->id, 'name' => 'Exhibitor', 'email' => 'booth@example.com',
            'phone' => '081234567890', 'registration_type' => 'exhibitor', 'status' => 'verified',
            'email_verified_at' => now(), 'password' => 'secret123',
        ]);
    }

    public function test_booking_and_confirming_a_booth_each_send_the_qr_email(): void
    {
        Mail::fake();
        $registration = $this->exhibitor();

        $this->withSession(['participant_registration_id' => $registration->id])
            ->postJson(route('expo.booking.reserve', 7))
            ->assertOk();
        Mail::assertSent(BoothQrMail::class, 1);

        $registration->refresh()->update(['status' => 'confirmed']);
        Mail::assertSent(BoothQrMail::class, 2);

        $registration->update(['phone' => '081200000000']);
        Mail::assertSent(BoothQrMail::class, 2);
    }

    public function test_qr_email_renders_with_a_png_image(): void
    {
        $registration = $this->exhibitor();
        $registration->booth_numbers = [7];

        $this->assertStringStartsWith("\x89PNG", $registration->qrPng());
        $html = (new BoothQrMail($registration))->render();
        $this->assertStringContainsString('Booth Anda', $html);
        $this->assertStringContainsString('<img', $html);
        $this->assertStringContainsString($registration->registration_code, $html);
        $this->assertStringContainsString('/qr/' . $registration->id . '?signature=', $html);
    }

    public function test_qr_link_opens_without_login_but_cannot_be_tampered_with(): void
    {
        $registration = $this->exhibitor();

        $this->get($registration->qrUrl())->assertOk()->assertSee($registration->registration_code);
        $this->get('/qr/' . $registration->id)->assertForbidden();
        $other = $registration->replicate(['registration_code', 'qr_code']);
        $other->email = 'other@example.com';
        $other->save();
        $this->get(str_replace('/qr/' . $registration->id . '?', '/qr/' . $other->id . '?', $registration->qrUrl()))->assertForbidden();
    }

    public function test_visitor_registration_no_longer_exists(): void
    {
        $this->assertFalse(Route::has('register.visitor.store'));
        $this->post('/register/visitor')->assertNotFound();
    }

    public function test_admin_can_log_in_to_the_checkin_scanner(): void
    {
        \Spatie\Permission\Models\Role::create(['name' => 'admin', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::create(['name' => 'staff', 'guard_name' => 'web']);
        $admin = \App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => bcrypt('secret123')]);
        $admin->assignRole('admin');

        $this->post(route('staff.login.submit'), ['email' => 'admin@example.com', 'password' => 'secret123'])
            ->assertRedirect(route('staff.checkin'));
    }
}
