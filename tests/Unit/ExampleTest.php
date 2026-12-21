<?php

namespace Tests\Unit;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_datum_auf_deutsch(): void
    {
        config(['app.timezone' => 'Europe/Berlin']);
        $this->assertSame('24. Dez 2026 - 18:30:00', datum(1798133400));
        $this->assertSame('n/A', datum(0));
    }

    public function test_ticket_text_ohne_skripte(): void
    {
        $html = sauber('<p onclick="a()">Hallo <b>Welt</b><script>alert(1)</script><a href="javascript:a()">x</a></p>');
        $this->assertStringContainsString('<b>Welt</b>', $html);
        foreach (['script', 'onclick', 'alert'] as $boese) {
            $this->assertStringNotContainsString($boese, $html);
        }
    }
}
