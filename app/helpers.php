<?php

use Illuminate\Support\Carbon;

if (! function_exists('datum')) {
    /** Unix-Zeitstempel in der Sprache des UCPs, z. B. "20. Dez. 2026 - 18:30:00" oder "Dec 20, 2026 - 18:30:00". */
    function datum($timestamp, bool $zeit = true): string
    {
        $timestamp = is_numeric($timestamp) ? (int) $timestamp : (strtotime((string) $timestamp) ?: 0);
        if ($timestamp <= 0) {
            return 'n/A';
        }
        $sprache = app()->getLocale() === 'en' ? 'en' : 'de';
        $c = Carbon::createFromTimestamp($timestamp, config('app.timezone'))->locale($sprache);
        $format = $sprache === 'en' ? 'MMM D, YYYY' : 'D. MMM YYYY';

        return $c->isoFormat($zeit ? $format.' - HH:mm:ss' : $format);
    }

    /** Nur die Uhrzeit, z. B. "18:30:00". */
    function uhrzeit($timestamp): string
    {
        return Carbon::createFromTimestamp((int) $timestamp, config('app.timezone'))->format('H:i:s');
    }
}

if (! function_exists('sauber')) {
    /** HTML aus dem Ticket-Editor: Formatierung bleibt, Skripte und Ereignisse fliegen raus. */
    function sauber(?string $html): string
    {
        static $filter = null;
        $filter ??= new \Symfony\Component\HtmlSanitizer\HtmlSanitizer(
            (new \Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig())
                ->allowSafeElements()
                ->allowLinkSchemes(['http', 'https', 'mailto'])
                ->allowMediaSchemes(['http', 'https', 'data'])
                ->allowRelativeLinks()
                ->forceAttribute('a', 'rel', 'noopener noreferrer')
                ->withMaxInputLength(200000)
        );

        return $filter->sanitize((string) $html);
    }
}
