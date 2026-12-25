<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Verfuegbare Sprachen von UCP und Gameserver. Gespeichert wird die Wahl in users.language. */
class Sprache
{
    public const STANDARD = 'de';

    /** Unverschluesselter Cookie, damit auch Fehlerseiten ohne Session die Sprache kennen (bootstrap/app.php). */
    public const COOKIE = 'nw_sprache';

    public const LISTE = [
        'de' => 'Deutsch',
        'en' => 'English',
    ];

    public static function gueltig(?string $sprache): bool
    {
        return $sprache !== null && array_key_exists($sprache, self::LISTE);
    }

    /** Ohne die Spalte (fivem/sql/mehrsprachigkeit.sql noch nicht eingespielt) laeuft das UCP weiter, nur ohne gespeicherte Sprache. */
    public static function spalteVorhanden(): bool
    {
        return (bool) Cache::remember('nw_users_language_spalte', 600, fn () => Schema::hasColumn('users', 'language'));
    }

    public static function speichern(int $userId, string $sprache): void
    {
        if (self::gueltig($sprache) && self::spalteVorhanden()) {
            DB::table('users')->where('id', $userId)->update(['language' => $sprache]);
        }
    }
}
