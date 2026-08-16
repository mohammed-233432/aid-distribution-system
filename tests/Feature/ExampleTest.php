<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_requires_authentication(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }
}
