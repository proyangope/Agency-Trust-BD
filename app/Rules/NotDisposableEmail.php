<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class NotDisposableEmail implements ValidationRule
{
    /**
     * Disposable and temporary email domains blocked during registration.
     *
     * @var list<string>
     */
    public const BLOCKED_DOMAINS = [
        'tempmail.com',
        'temp-mail.org',
        '10minutemail.com',
        'guerrillamail.com',
        'yopmail.com',
        'mailinator.com',
        'trashmail.com',
        'getnada.com',
        'dispostable.com',
        'fakeinbox.com',
        'sharklasers.com',
        'maildrop.cc',
        'tempmailo.com',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! str_contains($value, '@')) {
            return;
        }

        $domain = strtolower(trim(Str::afterLast($value, '@')));

        foreach (self::BLOCKED_DOMAINS as $blocked) {
            if ($domain === $blocked || str_ends_with($domain, '.' . $blocked)) {
                $fail('Temporary or disposable email addresses are not allowed. Please use a permanent personal or institutional email.');

                return;
            }
        }
    }
}
