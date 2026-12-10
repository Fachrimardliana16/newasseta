<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * Left null by default so X-Forwarded-* headers are ignored unless the app
     * explicitly runs behind a known proxy (set TRUSTED_PROXIES). Trusting all
     * proxies lets a client spoof its IP and bypass IP based rate limiting.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies;

    /**
     * The headers that should be used to detect proxies.
     *
     * HEADER_X_FORWARDED_AWS_ELB and the Forge/Vapor auto-detection are
     * deliberately excluded: they let the Host header influence which proxy is
     * trusted, which is an IP spoofing vector.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO;

    public function __construct()
    {
        $trusted = env('TRUSTED_PROXIES');

        if (is_string($trusted) && $trusted !== '') {
            $this->proxies = array_map('trim', explode(',', $trusted));
        }
    }
}
