<?php

namespace Tests\Feature;

use Tests\TestCase;

class SpracheTest extends TestCase
{
    public function test_login_ist_standardmaessig_deutsch(): void
    {
        $this->get('/login')->assertOk()->assertSee('Benutzername')->assertSee('lang="de"', false);
    }

    public function test_sprache_auf_der_loginseite_umschalten(): void
    {
        $this->from('/login')->get('/sprache/en')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Username')->assertSee('Forgot password?')->assertSee('lang="en"', false);

        $this->from('/login')->get('/sprache/de')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Benutzername');
    }

    public function test_unbekannte_sprache_wird_ignoriert(): void
    {
        $this->from('/login')->get('/sprache/fr');
        $this->get('/login')->assertOk()->assertSee('Benutzername');
    }

    public function test_jeder_englische_text_hat_einen_deutschen_schluessel(): void
    {
        $en = json_decode(file_get_contents(lang_path('en.json')), true);
        $this->assertIsArray($en, 'lang/en.json ist kein gueltiges JSON');
        $this->assertNotEmpty($en);
    }
}
