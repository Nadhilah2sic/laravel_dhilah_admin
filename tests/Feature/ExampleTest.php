<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_alamat_root_diarahkan_ke_login_admin(): void
    {
        $this->get('/')->assertRedirect(route('admin.login'));
    }
}
