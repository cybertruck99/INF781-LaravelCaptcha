<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_responde_correctamente(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}
