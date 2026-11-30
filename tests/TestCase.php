<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Database admin (koneksi "admin") dipisah dari database pelanggan,
        // jadi tabelnya perlu dimigrasikan sendiri di setiap test.
        Artisan::call('migrate', [
            '--database' => 'admin',
            '--path' => 'database/migrations/admin',
            '--force' => true,
        ]);
    }
}
