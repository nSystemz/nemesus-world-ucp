<?php

namespace App\Support;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\ResponseInterface;

/**
 * Anbindung an das Forum (forumConnect.php). Adresse und Schluessel stehen in der .env (FORUM_CONNECT_URL, FORUM_CONNECT_KEY).
 * Ohne Adresse, oder wenn das Forum nicht antwortet, lautet die Antwort "0" - das UCP laeuft dann einfach ohne Forum weiter.
 */
class Forum
{
    public static function aktiv(): bool
    {
        return ! empty(config('services.forum.url'));
    }

    public function get(string $query): ResponseInterface
    {
        if (! self::aktiv()) {
            return new Response(200, [], '0');
        }
        parse_str($query, $parameter);
        try {
            return (new Client(['timeout' => 8]))->get(rtrim(config('services.forum.url'), '/').'/forumConnect.php', [
                'query' => ['id' => config('services.forum.key')] + $parameter,
            ]);
        } catch (GuzzleException $e) {
            report($e);

            return new Response(200, [], '0');
        }
    }
}
