<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustHosts as Middleware;

class TrustHosts extends Middleware
{
    /**
     * Get the host patterns that should be trusted.
     *
     * @return array<int, string|null>
     */
    public function hosts(): array
    {
        $hosts = [$this->allSubdomainsOfApplicationUrl()];

        foreach (explode(',', (string) env('TRUSTED_HOSTS', '')) as $host) {
            $host = trim($host);

            if ($host !== '') {
                $hosts[] = $host;
            }
        }

        return $hosts;
    }
}
