<?php

namespace App\Services\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

use App\Models\LoginLog;
use App\Models\User;

class AuthSecurityService
{
    public const MAX_ATTEMPTS_COMBO = 5;

    public const MAX_ATTEMPTS_USERNAME = 10;

    public const MAX_ATTEMPTS_IP = 15;

    /**
     * Progressive lockout durations in seconds for repeated lockouts: 5 min -> 15 min -> 30 min.
     *
     * @var array<int, int>
     */
    private const LOCKOUT_STEPS = [300, 900, 1800];

    /**
     * Precomputed bcrypt hash used for constant-time timing mitigation when a username does not exist.
     */
    private const DUMMY_HASH = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    /**
     * Check all 3 throttle layers (username+IP, IP-wide spray protection, username-wide distributed protection).
     *
     * @return array{locked: bool, seconds: int, layer: string|null}
     */
    public function checkLockout(Request $request, string $username): array
    {
        $layers = [
            'combo' => [$this->comboKey($username, $request->ip()), self::MAX_ATTEMPTS_COMBO],
            'ip' => [$this->ipKey($request->ip()), self::MAX_ATTEMPTS_IP],
            'username' => [$this->usernameKey($username), self::MAX_ATTEMPTS_USERNAME],
        ];

        $maxSeconds = 0;
        $lockedLayer = null;

        foreach ($layers as $layer => [$key, $limit]) {
            if (RateLimiter::tooManyAttempts($key, $limit)) {
                $available = RateLimiter::availableIn($key);

                if ($available > $maxSeconds) {
                    $maxSeconds = $available;
                    $lockedLayer = $layer;
                }
            }
        }

        if ($lockedLayer !== null) {
            event(new Lockout($request));
            $this->recordLog($request, $username, 'locked', 'rate_limit_' . $lockedLayer);

            Log::warning('Auth lockout triggered', [
                'layer' => $lockedLayer,
                'username' => Str::lower($username),
                'ip' => $request->ip(),
                'retry_after_seconds' => $maxSeconds,
            ]);

            return [
                'locked' => true,
                'seconds' => $maxSeconds,
                'layer' => $lockedLayer,
            ];
        }

        return [
            'locked' => false,
            'seconds' => 0,
            'layer' => null,
        ];
    }

    /**
     * Record a failed login attempt across all 3 rate-limit layers with progressive lockout decay.
     *
     * @return array{remaining: int, locked_now: bool, seconds: int}
     */
    public function recordFailure(Request $request, string $username, string $reason = 'invalid_credentials'): array
    {
        $ip = (string) $request->ip();
        $comboKey = $this->comboKey($username, $ip);
        $ipKey = $this->ipKey($ip);
        $userKey = $this->usernameKey($username);

        $decay = $this->resolveProgressiveDecay($comboKey);

        RateLimiter::hit($comboKey, $decay);
        RateLimiter::hit($ipKey, 900);
        RateLimiter::hit($userKey, 900);

        $remaining = RateLimiter::remaining($comboKey, self::MAX_ATTEMPTS_COMBO);
        $lockedNow = $remaining <= 0;

        if ($lockedNow) {
            $escalationKey = $comboKey . '|escalations';
            $level = (int) Cache::get($escalationKey, 0);
            Cache::put($escalationKey, min($level + 1, count(self::LOCKOUT_STEPS) - 1), now()->addHours(2));
        }

        $this->recordLog($request, $username, 'failed', $reason);

        Log::notice('Auth login failed', [
            'username' => Str::lower($username),
            'ip' => $ip,
            'reason' => $reason,
            'remaining_attempts' => max(0, $remaining),
        ]);

        return [
            'remaining' => max(0, $remaining),
            'locked_now' => $lockedNow,
            'seconds' => $lockedNow ? RateLimiter::availableIn($comboKey) : 0,
        ];
    }

    /**
     * Clear combo & escalation limiters after a valid login and store an audit record.
     */
    public function recordSuccess(Request $request, User $user): void
    {
        $ip = (string) $request->ip();
        $comboKey = $this->comboKey($user->username, $ip);

        RateLimiter::clear($comboKey);
        RateLimiter::clear($this->usernameKey($user->username));
        Cache::forget($comboKey . '|escalations');

        $this->recordLog($request, $user->username, 'success', 'authenticated', $user->id);
    }

    /**
     * Equalize response timing when user is missing or inactive to mitigate user enumeration.
     */
    public function mitigateTimingAttack(string $plainPassword): void
    {
        Hash::check($plainPassword, self::DUMMY_HASH);
    }

    /**
     * Persist login audit event inside a transaction without breaking login if table is not yet migrated.
     */
    public function recordLog(
        Request $request,
        string $username,
        string $status,
        ?string $reason = null,
        ?int $userId = null
    ): void {
        try {
            DB::transaction(function () use ($request, $username, $status, $reason, $userId) {
                LoginLog::create([
                    'user_id' => $userId,
                    'username' => Str::limit(trim($username), 100, ''),
                    'ip_address' => (string) $request->ip(),
                    'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
                    'status' => $status,
                    'reason' => $reason,
                    'created_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Failed to persist login audit log: ' . $e->getMessage());
        }
    }

    private function resolveProgressiveDecay(string $comboKey): int
    {
        $level = (int) Cache::get($comboKey . '|escalations', 0);

        return self::LOCKOUT_STEPS[min($level, count(self::LOCKOUT_STEPS) - 1)];
    }

    private function comboKey(string $username, ?string $ip): string
    {
        return 'login:combo:' . Str::transliterate(Str::lower(trim($username))) . '|' . ($ip ?? '0.0.0.0');
    }

    private function ipKey(?string $ip): string
    {
        return 'login:ip:' . ($ip ?? '0.0.0.0');
    }

    private function usernameKey(string $username): string
    {
        return 'login:user:' . Str::transliterate(Str::lower(trim($username)));
    }
}
