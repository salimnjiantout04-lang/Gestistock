<?php

namespace Tests\Feature;

use Tests\TestCase;

class GoogleAuthRedirectTest extends TestCase
{
    public function test_google_redirect_forces_account_selection(): void
    {
        $response = $this->getJson('/api/auth/google');

        $response->assertOk();

        parse_str(parse_url($response->json('url'), PHP_URL_QUERY), $query);

        $this->assertSame('select_account', $query['prompt'] ?? null);
    }
}
