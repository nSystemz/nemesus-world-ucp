@extends('layouts.master')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12 mt-1">
        <div class="card card-primary card-outline">
            <div class="card-header">{{ __('Avatar Generator') }}</div>
            <div class="card-body">
                <div class="nw-avatar">
                    <div class="nw-avatar-bild">
                        <canvas id="avatar" width="640" height="640" role="img" aria-label="{{ __('Vorschau deines Avatars') }}"></canvas>
                        <p class="text-muted mt-2 mb-0">{{ __('640 x 640 Pixel, passt auch rund zugeschnitten, zum Beispiel in Discord.') }}</p>
                    </div>
                    <div class="nw-avatar-wahl">
                        <div class="form-group">
                            <label>{{ __('Motiv') }}</label>
                            <div class="btn-group d-flex" role="group" aria-label="{{ __('Motiv') }}">
                                <button type="button" class="btn btn-primary w-100" data-motiv="logo" aria-pressed="true">{{ __('Logo') }}</button>
                                <button type="button" class="btn btn-outline-primary w-100" data-motiv="charakter" aria-pressed="false" @if (empty($character->screen)) disabled title="{{ __('Für diesen Charakter gibt es noch kein Foto') }}" @endif>{{ __('Mein Charakter') }}</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="avatarname">{{ __('Name') }}</label>
                            <select id="avatarname" class="custom-select">
                                <option>{{ Auth::user()->name }}</option>
                                @if (!empty($character->name) && $character->name != Auth::user()->name)
                                <option>{{ $character->name }}</option>
                                @endif
                                <option value="">{{ __('Kein Name') }}</option>
                            </select>
                        </div>
                        <p id="avatarinfo" class="text-muted" role="status"></p>
                        <button type="button" id="avatardownload" class="btn btn-primary btn-block">{{ __('Herunterladen') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
(function () {
    const G = 640, M = G / 2, foto = @json($character->screen ?? ''), bild = {};
    const canvas = document.getElementById('avatar'), ctx = canvas.getContext('2d'), name = document.getElementById('avatarname'), info = document.getElementById('avatarinfo');
    let motiv = 'logo';
    const laden = (url, fremd) => new Promise((ok, fehler) => {
        const i = new Image();
        if (fremd) i.crossOrigin = 'anonymous'; // sonst sperrt der Browser das Herunterladen
        i.onload = () => ok(i); i.onerror = fehler; i.src = url;
    });

    function kreis(r) { ctx.beginPath(); ctx.arc(M, M, r, 0, Math.PI * 2); }

    function zeichnen() {
        const text = name.value;
        ctx.clearRect(0, 0, G, G);
        // Skyline aus dem Login, unten rechts ist die Stadt am dichtesten
        const s = bild.stadt.naturalHeight * 0.72;
        ctx.drawImage(bild.stadt, bild.stadt.naturalWidth * 0.58, bild.stadt.naturalHeight * 0.2, s, s, 0, 0, G, G);
        let v = ctx.createRadialGradient(M, M - 30, 60, M, M, M * 1.3);
        v.addColorStop(0, 'rgba(42,147,234,.30)'); v.addColorStop(.55, 'rgba(6,18,29,.35)'); v.addColorStop(1, 'rgba(6,18,29,.9)');
        ctx.fillStyle = v; ctx.fillRect(0, 0, G, G);

        if (motiv === 'charakter' && bild.foto) {
            const f = bild.foto, w = f.naturalWidth, h = f.naturalHeight, quer = w >= h * 1.4, k = quer ? h * 0.45 : Math.min(w, h);
            ctx.save(); kreis(M - 12); ctx.clip();
            ctx.drawImage(f, (w - k) / 2, quer ? h * 0.22 : (h - k) / 2, k, k, 12, 12, G - 24, G - 24); // Kopf und Schultern
            ctx.restore();
        } else {
            const k = text ? 290 : 350, y = text ? 96 : (G - k) / 2;
            ctx.save(); ctx.shadowColor = 'rgba(42,147,234,.55)'; ctx.shadowBlur = 46;
            ctx.drawImage(bild.logo, 12, 87, 284, 284, M - k / 2, y, k, k); ctx.restore(); // nur das Zeichen, ohne Schriftzug
        }

        if (text) {
            v = ctx.createLinearGradient(0, G * .56, 0, G); v.addColorStop(0, 'rgba(6,18,29,0)'); v.addColorStop(.45, 'rgba(6,18,29,.88)'); v.addColorStop(1, 'rgba(6,18,29,.96)');
            ctx.save(); kreis(M - 12); if (motiv === 'charakter') ctx.clip(); ctx.fillStyle = v; ctx.fillRect(0, G * .56, G, G * .44); ctx.restore();
            let px = 84; const schrift = () => { ctx.font = `italic 600 ${px}px Exo, sans-serif`; };
            for (schrift(); ctx.measureText(text).width > 440 && px > 20; px -= 2, schrift());
            ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillStyle = '#fff'; ctx.fillText(text, M, 478);
            ctx.fillStyle = '#2a93ea'; ctx.fillRect(M - 46, 530, 92, 6);
        }
        ctx.lineWidth = 12; ctx.strokeStyle = '#2a93ea'; kreis(M - 12); ctx.stroke();
    }

    document.querySelectorAll('[data-motiv]').forEach(b => b.addEventListener('click', async () => {
        if (b.dataset.motiv === 'charakter' && !bild.foto) {
            info.textContent = 'Dein Foto wird geladen ...';
            try { bild.foto = await laden(foto, true); info.textContent = ''; }
            catch (e) { info.textContent = @json(__('Dein Foto lässt sich gerade nicht laden. Versuch es später noch einmal.')); return; }
        }
        motiv = b.dataset.motiv;
        document.querySelectorAll('[data-motiv]').forEach(x => { const an = x === b; x.classList.toggle('btn-primary', an); x.classList.toggle('btn-outline-primary', !an); x.setAttribute('aria-pressed', an); });
        zeichnen();
    }));
    name.addEventListener('change', zeichnen);
    document.getElementById('avatardownload').addEventListener('click', () => canvas.toBlob(b => {
        const a = document.createElement('a'); a.href = URL.createObjectURL(b); a.download = 'nemesus-world-avatar.png'; a.click(); setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    }));

    Promise.all([laden('/images/login-stadt.jpg'), laden('/images/logo.png'), document.fonts.load('italic 600 84px Exo')]).then(([stadt, logo]) => { bild.stadt = stadt; bild.logo = logo; zeichnen(); })
        .catch(() => { info.textContent = 'Der Avatar konnte nicht erstellt werden. Bitte lade die Seite neu.'; });
})();
</script>
@endpush
