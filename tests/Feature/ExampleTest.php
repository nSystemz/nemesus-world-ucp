<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_gaeste_landen_beim_login(): void
    {
        foreach (['/', '/home', '/selectBank', '/adminDashboard', '/invoices'] as $seite) {
            $this->get($seite)->assertRedirect('/login');
        }
    }

    public function test_login_und_passwort_vergessen_werden_angezeigt(): void
    {
        $this->get('/login')->assertOk()->assertSee('User Control Panel');
        $this->get('/passwordForget')->assertOk();
    }
}
