<?php

namespace App\Http\Requests\Auth;

use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Check if account is locked
        $user = User::where('email', $this->string('email'))->first();

        if ($user && $user->isLocked()) {
            $this->logAttempt($user->id, 'locked');

            $minutes = $user->locked_until->diffInMinutes(now()) + 1;

            throw ValidationException::withMessages([
                'email' => "الحساب مقفل مؤقتاً. حاول مرة أخرى بعد {$minutes} دقيقة.",
            ]);
        }

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Increment failed attempts
            if ($user) {
                $user->increment('failed_login_attempts');

                // Lock account after 5 consecutive failures
                if ($user->failed_login_attempts >= 5) {
                    $user->update(['locked_until' => now()->addMinutes(15)]);
                    $this->logAttempt($user->id, 'locked');

                    throw ValidationException::withMessages([
                        'email' => 'تم قفل الحساب مؤقتاً بسبب محاولات دخول فاشلة متعددة. حاول بعد 15 دقيقة.',
                    ]);
                }
            }

            $this->logAttempt($user?->id, 'failed');

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Successful login — reset counters
        if ($user) {
            $user->update([
                'failed_login_attempts' => 0,
                'locked_until' => null,
            ]);
        }

        $this->logAttempt($user?->id, 'success');

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Log a login attempt.
     */
    protected function logAttempt(?int $userId, string $status): void
    {
        LoginAttempt::create([
            'user_id'      => $userId,
            'email'        => $this->string('email'),
            'ip_address'   => $this->ip(),
            'status'       => $status,
            'user_agent'   => Str::limit($this->userAgent(), 255),
            'attempted_at' => now(),
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
