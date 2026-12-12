<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTaarufInquiryRequest extends FormRequest
{
    private const MIN_SUBMIT_SECONDS = 2;

    private const MAX_FORM_AGE_SECONDS = 14400;

    /**
     * Issue an HMAC-signed timestamp token to deter instant automated submissions.
     */
    public static function issueFormToken(?int $timestamp = null): string
    {
        $ts = $timestamp ?? time();
        $signature = hash_hmac('sha256', (string) $ts, (string) config('app.key'));

        return "{$ts}.{$signature}";
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Sanitize incoming text inputs before validation.
     */
    protected function prepareForValidation(): void
    {
        $singleLineFields = [
            'sender_name',
            'sender_role',
            'candidate_name',
            'candidate_city',
            'whatsapp_number',
            'cv_link',
        ];

        $sanitized = [];

        foreach ($singleLineFields as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $cleaned = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value);
                $sanitized[$field] = trim((string) $cleaned);
            }
        }

        $message = $this->input('message');
        if (is_string($message)) {
            $cleanedMessage = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', $message);
            $normalizedNewlines = preg_replace('/\R{3,}/u', "\n\n", (string) $cleanedMessage);
            $sanitized['message'] = trim((string) $normalizedNewlines);
        }

        $this->merge($sanitized);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website_url' => ['nullable', 'max:0'],
            '_inquiry_ts' => ['required', 'string', 'max:100'],
            'sender_name' => ['required', 'string', 'min:2', 'max:120'],
            'sender_role' => ['required', 'string', 'in:Wali / Orang Tua,Perantara / Ustadz,Pihak Keluarga'],
            'candidate_name' => ['required', 'string', 'min:2', 'max:120'],
            'candidate_age' => ['nullable', 'integer', 'min:17', 'max:65'],
            'candidate_city' => ['nullable', 'string', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'cv_link' => ['nullable', 'url:http,https', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website_url.max' => 'Permintaan tidak dapat diproses.',
            '_inquiry_ts.required' => 'Token keamanan formulir tidak valid. Silakan muat ulang halaman.',
            'sender_name.required' => 'Nama pengaju atau wali wajib diisi.',
            'sender_name.min' => 'Nama pengaju minimal 2 karakter.',
            'sender_role.required' => 'Peran pengaju wajib dipilih.',
            'candidate_name.required' => 'Nama atau inisial akhwat wajib diisi.',
            'candidate_name.min' => 'Nama atau inisial akhwat minimal 2 karakter.',
            'whatsapp_number.required' => 'Nomor WhatsApp perantara/wali wajib diisi.',
            'whatsapp_number.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
            'cv_link.url' => 'Tautan CV harus berupa URL HTTP/HTTPS yang valid (contoh: https://...).',
            'message.required' => 'Pesan pengantar ta\'aruf wajib diisi.',
            'message.min' => 'Pesan pengantar minimal 10 karakter.',
        ];
    }

    /**
     * Perform cross-field and anti-bot token validation.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $validator->errors()->has('whatsapp_number')) {
                    $digits = preg_replace('/\D+/', '', (string) $this->input('whatsapp_number'));
                    $digitLength = strlen((string) $digits);
                    if ($digitLength < 8 || $digitLength > 15) {
                        $validator->errors()->add(
                            'whatsapp_number',
                            'Nomor WhatsApp harus terdiri dari 8 hingga 15 digit angka.'
                        );
                    }
                }

                if ($validator->errors()->has('_inquiry_ts')) {
                    return;
                }

                $token = (string) $this->input('_inquiry_ts');
                $parts = explode('.', $token, 2);
                if (count($parts) !== 2 || ! ctype_digit($parts[0])) {
                    $validator->errors()->add(
                        '_inquiry_ts',
                        'Token keamanan formulir tidak valid. Silakan muat ulang halaman.'
                    );

                    return;
                }

                $timestamp = (int) $parts[0];
                $expectedSignature = hash_hmac('sha256', (string) $timestamp, (string) config('app.key'));

                if (! hash_equals($expectedSignature, $parts[1])) {
                    $validator->errors()->add(
                        '_inquiry_ts',
                        'Token keamanan formulir tidak valid. Silakan muat ulang halaman.'
                    );

                    return;
                }

                $elapsed = time() - $timestamp;
                if ($elapsed < self::MIN_SUBMIT_SECONDS) {
                    $validator->errors()->add(
                        '_inquiry_ts',
                        'Pengiriman terlalu cepat. Mohon periksa kembali data sebelum mengirim.'
                    );

                    return;
                }

                if ($elapsed > self::MAX_FORM_AGE_SECONDS) {
                    $validator->errors()->add(
                        '_inquiry_ts',
                        'Sesi formulir telah kedaluwarsa. Silakan muat ulang halaman lalu kirim kembali.'
                    );
                }
            },
        ];
    }
}
