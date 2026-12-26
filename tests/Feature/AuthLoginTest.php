<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    public function test_login_page_has_password_visibility_control_and_traceability_flow(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke TracePack')
            ->assertSee('Alur traceability')
            ->assertSee('Produksi')
            ->assertSee('Packing')
            ->assertSee('id="password"', false)
            ->assertSee('type="password"', false)
            ->assertSee('id="toggle-password"', false)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('aria-controls="password"', false)
            ->assertSee('autocomplete="current-password"', false);
    }
}
