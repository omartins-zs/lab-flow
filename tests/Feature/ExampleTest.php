<?php

declare(strict_types=1);

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_login_response(): void
    {
        // Alterado de '/' para '/login' pois a home requer autenticação (middleware)
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}
