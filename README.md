🌐 Nemesus World UCP (User Control Panel) für FiveM (GTA 5) 🌐

**(This UCP currently supports multiple languages: German and English. Additional languages can easily be added at any time.)**

Dies ist das UCP für den Nemesus World Gamemode (FiveM/GTA 5), basierend auf Laravel 13 / PHP >= 8.3

**Auf der Suche nach einem günstigen Plesk Webspace? ZAP-Hosting: https://bit.ly/3OXqYb9 und mit dem Gutschein: Nsus-a-3805 noch kräftig sparen! (Werbung)**

Hier und da gibt es natürlich noch ein paar Unschönheiten, Bugs und Unklarheiten. Diese dürfte man aber mit relativ wenig Zeit entfernen können und natürlich ist das UCP nicht zu 100% fertig gestellt!

Info zur SQL Datei: Sofern Ihr das UCP und den Server verwendet, nutzt bitte die SQL Datei aus dem FiveM Server Repo!

(Euch gefällt das UCP? Dann lasst doch gerne hier bei dem Repo einen Stern da ;))

Nemesus World: https://nemesus-world.com

Test UCP: https://ucp.nemesus-world.de

Youtube: https://yt.nemesus.de

Forum: https://forum.nemesus.de

Discord: https://discord.nemesus.de

## Installation

Voraussetzungen: PHP 8.3 oder neuer (pdo_mysql, mbstring, gd, intl), Composer und die Datenbank des Gameservers.

1. `composer install --no-dev --optimize-autoloader`
2. `.env.example` nach `.env` kopieren und die Datenbank eintragen (dieselbe wie beim Gameserver), `APP_URL` anpassen
3. `php artisan key:generate`
4. Webserver auf den Ordner `public` zeigen lassen - oder zum Testen `php artisan serve`
5. Cronjob für das tägliche Aufräumen der Logs: `* * * * * php /pfad/zum/ucp/artisan schedule:run`

`php artisan migrate` wird nicht gebraucht, alle Tabellen kommen aus der SQL Datei des Servers. Der Pepper im LoginController muss derselbe sein wie im Servercode (`Helper.Pepper`).

Optional in der `.env`: `DISCORD_TICKET_WEBHOOK` (neue Tickets melden), `DISCORD_CHANGELOG_WEBHOOK` (Changelogs posten), `FORUM_CONNECT_URL` und `FORUM_CONNECT_KEY` (Forum-Anbindung). Leer bedeutet aus.

### Sprachen (Deutsch/Englisch)

Die Sprache wählt man auf der Loginseite (oben rechts DE/EN) oder unter Einstellungen. Sie wird in `users.language` gespeichert, dieselbe Spalte nutzt der Gameserver.
Bestehende Datenbanken brauchen die Spalte einmalig: `fivem/sql/mehrsprachigkeit.sql` aus dem Server-Repo einspielen (ohne sie läuft das UCP weiter, nur auf Deutsch).

Deutsch ist der Ausgangstext im Code, die englischen Übersetzungen stehen in `lang/en.json`. Ein Text ohne Eintrag dort erscheint einfach auf Deutsch.
Neue Texte im Code mit `{{ __('Deutscher Text') }}` (Blade) bzw. `__('Deutscher Text')` (PHP) schreiben und in `lang/en.json` ergänzen.

### Umstieg von der alten Version (Laravel 8)

Die vorhandene `.env` behalten, vor allem den `APP_KEY` - damit sind die Zwei-Faktor-Schlüssel der Spieler verschlüsselt. Danach `composer install` und `php artisan optimize:clear` ausführen und die optionalen Werte von oben ergänzen.

Das UCP bietet einige Features, unter anderem:

    Login/Multicharakter System
    Statseinsicht/Account Einstellungen/Accountlogs
    Onlinebanking
    Fahrzeugübersicht/verwaltung
    Fraktionsverwaltung/logs/einstellungen
    Firmen/Gruppierungsverwaltung/logs/einstellungen
    Häuser/Businessverwaltung
    Rechnungen/Gehaltsabrechnungen/Bilder
    Ticketsystem
    Magische Miesmuschel
    Statistiken
    Avatar Generator
    Vollständiges Adminsystem
    und vieles mehr ...
    
☕ Ihr wollt uns unterstützen? https://ko-fi.com/nemesustv ☕

Beachtet bitte die ToDos im Code und die Installationsanleitung auf meinem Youtube Kanal!

Weitere Infos gibt es auf https://nemesus.de
