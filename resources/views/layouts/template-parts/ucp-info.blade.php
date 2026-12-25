<!-- Info-Fenster: erscheint beim ersten Oeffnen des UCPs (pro Browser), danach ueber das Info-Symbol in der Navbar -->
<div class="modal fade" id="ucpInfoModal" tabindex="-1" role="dialog" aria-labelledby="ucpInfoTitel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ucpInfoTitel">
                    <img src="/images/logoklein.png" alt="" height="28" class="mr-2">{{ __('Willkommen im Nemesus World UCP') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="{{ __('Schließen') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>
                    {{ __('Im User Control Panel verwaltest du deinen Account und deine Charaktere: Fahrzeuge, Häuser, Businesses, Onlinebanking, Fraktionen und Gruppierungen, Rechnungen, Tickets und vieles mehr.') }}
                </p>

                <h6 class="mt-4"><i class="fas fa-gamepad mr-2"></i>{{ __('Nemesus World') }}</h6>
                <p>
                    {{ __('Nemesus World ist ein frei verfügbarer Roleplay-Gamemode für GTA 5, samt diesem UCP. Download, Neuigkeiten und Infos gibt es auf') }}
                    <a href="https://nemesus-world.de" target="_blank" rel="noopener">{{ __('nemesus-world.de') }}</a>.
                </p>

                <h6 class="mt-4"><i class="fas fa-user-cog mr-2"></i>{{ __('Über den Ersteller') }}</h6>
                <p>
                    {{ __('Gamemode und UCP wurden von') }} <a href="https://nemesus.de" target="_blank" rel="noopener">{{ __('Nemesus.de') }}</a> {{ __('entwickelt. Dort findest du weitere Projekte und Kontaktmöglichkeiten. Fragen gerne an') }}
                    <a href="mailto:info@nemesus.de">info@nemesus.de</a>.
                </p>
                <p class="mb-0">
                    <a class="btn btn-sm btn-outline-secondary mr-1 mb-1" href="https://discord.nemesus.de" target="_blank" rel="noopener"><i class="fab fa-discord mr-1"></i>{{ __('Discord') }}</a>
                    <a class="btn btn-sm btn-outline-secondary mr-1 mb-1" href="https://yt.nemesus.de" target="_blank" rel="noopener"><i class="fab fa-youtube mr-1"></i>{{ __('YouTube') }}</a>
                    <a class="btn btn-sm btn-outline-secondary mr-1 mb-1" href="https://forum.nemesus.de" target="_blank" rel="noopener"><i class="fas fa-comments mr-1"></i>{{ __('Forum') }}</a>
                </p>

                <h6 class="mt-4"><i class="fas fa-mug-hot mr-2"></i>{{ __('Projekt unterstützen') }}</h6>
                <p>{{ __('Dir gefällt das Projekt? Über ein kleines Trinkgeld freuen wir uns sehr.') }}</p>
                <a href="https://ko-fi.com/T6T8FKVVO" target="_blank" rel="noopener">
                    <img height="36" style="border:0;height:36px;" src="https://storage.ko-fi.com/cdn/kofi1.png?v=3" alt="{{ __('Buy Me a Coffee at ko-fi.com') }}">
                </a>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">{{ __('Los geht\'s') }}</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(function () {
        var schluessel = 'nw-ucp-info-gesehen';
        var modal = $('#ucpInfoModal');
        modal.on('hidden.bs.modal', function () {
            try { localStorage.setItem(schluessel, '1'); } catch (e) {}
        });
        $('[data-ucp-info]').on('click', function (e) {
            e.preventDefault();
            modal.modal('show');
        });
        var gesehen = false;
        try { gesehen = localStorage.getItem(schluessel) === '1'; } catch (e) {}
        if (!gesehen) {
            modal.modal('show');
        }
    });
</script>
