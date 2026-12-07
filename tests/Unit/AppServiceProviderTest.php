<?php

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

final class AppServiceProviderTest extends TestCase
{
    public function test_api_rate_limit_uses_sixty_attempts_per_minute_and_the_request_ip(): void
    {
        $request = Request::create('/api/test', 'GET', [], [], [], [
            'REMOTE_ADDR' => '192.0.2.25',
        ]);

        $limit = RateLimiter::limiter('api')($request);

        self::assertInstanceOf(Limit::class, $limit);
        self::assertSame(60, $limit->maxAttempts);
        self::assertSame(60, $limit->decaySeconds);
        self::assertSame('192.0.2.25', $limit->key);
    }

    public function test_api_rate_limit_uses_the_authenticated_user_id_when_available(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->setUserResolver(fn () => (object) ['id' => 42]);

        $limit = RateLimiter::limiter('api')($request);

        self::assertSame(42, $limit->key);
    }
}
