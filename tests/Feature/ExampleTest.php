<?php

namespace Tests\Feature;

use Database\Seeders\ModulTesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dapat_dibuka(): void
    {
        $this->seed(ModulTesSeeder::class);

        $this->get('/')->assertStatus(200);
    }
}
