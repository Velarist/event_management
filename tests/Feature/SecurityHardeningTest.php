<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_redirect_rejects_backslash_open_redirect_payload(): void
    {
        $this->from('/dashboard')
            ->get(route('lang.switch', [
                'locale' => 'en',
                'redirect' => '/\\evil.com',
            ]))
            ->assertRedirect('/dashboard');
    }

    public function test_unknown_email_resend_returns_generic_success_response(): void
    {
        $this->from(route('verify-email.show'))
            ->post(route('verify-email.resend'), [
                'email' => 'unknown@gmail.com',
            ])
            ->assertRedirect(route('verify-email.show'))
            ->assertSessionHas('resend_success', 'Jika email terdaftar dan menunggu verifikasi, kode baru telah dikirim.')
            ->assertSessionMissing('errors');
    }
}
