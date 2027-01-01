<?php

namespace App\Services\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LocalCaptchaService
{
    private const SESSION_KEY = 'auth.local_captcha';

    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const CODE_LENGTH = 5;

    private const TTL_SECONDS = 300;

    public function shouldUseLocalCaptcha(): bool
    {
        return ! (config('captcha.enabled', true) && filled(config('captcha.sitekey')));
    }

    /**
     * Generate a fresh single-use visual CAPTCHA challenge, store its digest in session,
     * and return a base64 SVG data URI ready for `<img src="...">`.
     */
    public function generateDataUri(Request $request, string $scope = 'login'): string
    {
        $code = $this->randomCode();

        $request->session()->put($this->sessionKey($scope), [
            'hash' => $this->digest($code),
            'expires_at' => now()->addSeconds(self::TTL_SECONDS)->timestamp,
        ]);

        return 'data:image/svg+xml;base64,' . base64_encode($this->renderSvg($code));
    }

    /**
     * Verify user input in constant time and immediately consume the challenge (single-use).
     */
    public function verify(Request $request, string $input, string $scope = 'login'): bool
    {
        $stored = $request->session()->pull($this->sessionKey($scope));

        if (! is_array($stored) || empty($stored['hash']) || empty($stored['expires_at'])) {
            return false;
        }

        if (now()->timestamp > (int) $stored['expires_at']) {
            return false;
        }

        $normalized = Str::upper(preg_replace('/\s+/', '', $input) ?? '');

        if ($normalized === '') {
            return false;
        }

        return hash_equals((string) $stored['hash'], $this->digest($normalized));
    }

    private function sessionKey(string $scope): string
    {
        return $scope === 'login' ? self::SESSION_KEY : self::SESSION_KEY . '.' . $scope;
    }

    private function randomCode(): string
    {
        $max = strlen(self::ALPHABET) - 1;
        $code = '';

        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= self::ALPHABET[random_int(0, $max)];
        }

        return $code;
    }

    private function digest(string $code): string
    {
        return hash_hmac('sha256', Str::upper($code), (string) config('app.key'));
    }

    private function renderSvg(string $code): string
    {
        $width = 180;
        $height = 52;

        // Subtle background grid & distortion curves (blocks simple OCR, crisp for humans)
        $lines = '';

        for ($i = 0; $i < 5; $i++) {
            $x1 = random_int(0, 35);
            $y1 = random_int(4, $height - 4);
            $cx = random_int(60, 120);
            $cy = random_int(4, $height - 4);
            $x2 = random_int($width - 35, $width);
            $y2 = random_int(4, $height - 4);
            $stroke = $i % 2 === 0 ? '#F5B818' : '#7E93BF';
            $opacity = $i % 2 === 0 ? '0.32' : '0.26';
            $lines .= sprintf(
                '<path d="M %d %d Q %d %d %d %d" fill="none" stroke="%s" stroke-width="1.3" stroke-opacity="%s" />',
                $x1,
                $y1,
                $cx,
                $cy,
                $x2,
                $y2,
                $stroke,
                $opacity
            );
        }

        $dots = '';

        for ($i = 0; $i < 24; $i++) {
            $cx = random_int(6, $width - 6);
            $cy = random_int(6, $height - 6);
            $r = random_int(10, 18) / 10;
            $fill = $i % 3 === 0 ? '#F5B818' : '#FFFFFF';
            $dots .= sprintf('<circle cx="%d" cy="%d" r="%.1f" fill="%s" fill-opacity="0.22" />', $cx, $cy, $r, $fill);
        }

        $chars = '';
        $step = 30;
        $startX = 24;

        for ($i = 0; $i < strlen($code); $i++) {
            $ch = htmlspecialchars($code[$i], ENT_XML1, 'UTF-8');
            $x = $startX + ($i * $step) + random_int(-3, 3);
            $y = 35 + random_int(-4, 4);
            $angle = random_int(-14, 14);
            $size = random_int(23, 27);
            $fill = $i % 2 === 0 ? '#FFFFFF' : '#F8D46B';

            $chars .= sprintf(
                '<text x="%d" y="%d" font-family="ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace" font-size="%d" font-weight="700" fill="%s" transform="rotate(%d %d %d)">%s</text>',
                $x,
                $y,
                $size,
                $fill,
                $angle,
                $x,
                $y,
                $ch
            );
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$width}" height="{$height}" viewBox="0 0 {$width} {$height}" role="img" aria-label="Kode keamanan">
    <rect width="{$width}" height="{$height}" rx="8" fill="#1E2B4B" />
    <rect x="0" y="0" width="4" height="{$height}" fill="#F5B818" />
    {$lines}
    {$dots}
    {$chars}
</svg>
SVG;
    }
}
