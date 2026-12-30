<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_melihat_halaman_beranda(): void
    {
        $this->withoutVite()->get('/')->assertOk()->assertSee('Sahabat sehat');
    }
}
