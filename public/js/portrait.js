// Charakterfotos im Breitformat (aeltere Fotos, Standardbild) auf Kopf und Schultern zuschneiden, wie im Spiel unter F2.
// Neue Fotos sind schon quadratisch und bleiben, wie sie sind.
(function () {
    const LEER = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
    const zuschneiden = img => {
        if (img.naturalWidth < img.naturalHeight * 1.4) return;
        img.style.backgroundImage = `url("${encodeURI(decodeURI(img.src))}")`;
        img.classList.add('nw-zuschnitt');
        img.src = LEER;
    };
    document.querySelectorAll('img.profile-user-img').forEach(img => {
        if (img.complete && img.naturalWidth) zuschneiden(img);
        else img.addEventListener('load', () => zuschneiden(img), { once: true });
    });
})();
