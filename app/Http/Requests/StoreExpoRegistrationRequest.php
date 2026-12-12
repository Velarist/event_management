<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpoRegistrationRequest extends FormRequest
{
    /**
     * Named error bag so validation errors land under $errors->expo
     * and don't clash with the Congress / Contact forms on the same one-page view.
     */
    protected $errorBag = 'expo';

    // Congress and Expo share this limited email-domain whitelist.
    const ALLOWED_EMAIL_PATTERN = '/^[a-zA-Z0-9._%+\-]+@(gmail\.com|yahoo\.com|yahoo\.co\.id|outlook\.com|hotmail\.com|icloud\.com|live\.com|[a-zA-Z0-9\-]+\.ac\.id|[a-zA-Z0-9\-]+\.go\.id)$/i';

    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'name'              => 'required|string|max:255',
            'email'             => ['required', 'email', 'max:255', 'regex:' . self::ALLOWED_EMAIL_PATTERN, Rule::unique('registrations', 'email')
                ->whereNull('deleted_at')
                ->whereNotNull('email_verified_at')],
            'password'          => 'required|string|min:8|confirmed',
            'phone'             => 'required|string|max:50',
            'company_name'      => 'required|string|max:255',
            'registration_type' => 'required|in:exhibitor',
            'booth_interest_qty' => ['nullable', 'integer', 'min:1'],
            'booth_number'     => 'nullable|integer|between:1,46',
            'notes'             => 'nullable|string',
            'terms'             => 'required|accepted',
            'privacy'           => 'required|accepted',
        ];
    }

    public function messages(): array {
        return [
            'email.regex' => 'Email harus menggunakan Gmail, Yahoo, Outlook, Hotmail, iCloud, Live, atau email institusi (.ac.id / .go.id).',
            'email.unique' => 'Email ini sudah terverifikasi. Silakan gunakan email lain atau masuk ke dashboard exhibitor.',
        ];
    }
}
