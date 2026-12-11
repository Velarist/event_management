<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;

class Registration extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'event_id',
        'selected_track_id',
        'registration_code',
        'name',
        'email',
        'password',
        'phone',
        'institution',
        'category',
        'position',
        'city',
        'company_name',
        'booth_number',
        'booth_numbers',
        'booth_interest_qty',
        'booth_unit_price',
        'total_price',
        'registration_type',
        'status',
        'notes',
        'locale_used',
        'checked_in_at',
        'checked_in_by',
        'certificate_number',
        // Email verification
        'email_verification_code',
        'email_verification_expires_at',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'email_verification_code',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'checked_in_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'booth_numbers' => 'array',
            'booth_unit_price' => 'integer',
            'total_price' => 'integer',
                'certificate_number' => 'string',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Registration $registration) {
            if (empty($registration->registration_code)) {
                $registration->registration_code = static::generateCode($registration);
            }

            if (empty($registration->qr_code)) {
                $registration->qr_code = $registration->registration_code;
            }
        });
    }

    public static function generateCode(Registration $registration): string
    {
        $prefix = 'FNF2027';

        // Find the next sequential number for this prefix
        $last = static::withTrashed()
            ->where('registration_code', 'like', $prefix . '-%')
            ->lockForUpdate()
            ->max('registration_code');

        if ($last) {
            $lastNum = (int) substr($last, strlen($prefix) + 1);
        } else {
            $lastNum = 0;
        }

        return $prefix . '-' . str_pad($lastNum + 1, 5, '0', STR_PAD_LEFT);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function selectedTrack()
    {
        return $this->belongsTo(AgendaSession::class, 'selected_track_id');
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public static function findByQrPayload(string $payload): ?self
    {
        return static::with('event')
            ->where(function ($query) use ($payload) {
                $query->where('qr_code', $payload)
                    ->orWhere('registration_code', $payload);
            })
            ->first();
    }

    public function markCheckedIn(?int $userId = null): void
    {
        $this->update([
            'checked_in_at' => now(),
            'checked_in_by' => $userId,
        ]);
    }

    public function isCheckedIn(): bool
    {
        return ! is_null($this->checked_in_at);
    }

    /**
     * Check a submitted plaintext password against the stored hash.
     * Used for participant login (email + password), separate from the
     * registration_code, which is now only used as the QR / e-ticket payload.
     */
    public function checkPassword(string $password): bool
    {
        return ! empty($this->password) && Hash::check($password, $this->password);
    }

    /*
    |--------------------------------------------------------------------
    | Email verification helpers
    |--------------------------------------------------------------------
    */

    /**
     * Generate a fresh 6-digit numeric verification code, valid for 15 minutes,
     * and persist it on the model.
     */
    public function generateEmailVerificationCode(): string
    {
        $code = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        $this->forceFill([
            'email_verification_code' => $code,
            'email_verification_expires_at' => now()->addMinutes(15),
        ])->save();

        return $code;
    }

    public function isEmailVerified(): bool
    {
        return ! is_null($this->email_verified_at);
    }

    public function isVerificationCodeExpired(): bool
    {
        return is_null($this->email_verification_expires_at)
            || $this->email_verification_expires_at->isPast();
    }

    /**
     * Check a submitted code against the stored one using a timing-safe comparison.
     */
    public function verificationCodeMatches(string $code): bool
    {
        return ! empty($this->email_verification_code)
            && hash_equals((string) $this->email_verification_code, (string) $code);
    }

    /**
     * Mark this registration's email as verified and clear the one-time code.
     */
    public function markEmailVerified(): void
    {
        $this->forceFill([
            'email_verified_at' => now(),
            'status' => 'verified',
            'email_verification_code' => null,
            'email_verification_expires_at' => null,
        ])->save();
    }
}
