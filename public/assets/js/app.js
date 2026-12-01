document.addEventListener('DOMContentLoaded', () => {
    const codeEl = document.getElementById('session-code');
    const countdownEl = document.getElementById('token-countdown');

    if (!codeEl) return;

    const sessionId = codeEl.getAttribute('data-session-id');

    async function refreshToken() {
        try {
            const res = await fetch(`/aslab/sessions/token?id=${encodeURIComponent(sessionId)}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.token) {
                codeEl.textContent = data.token;
            }
            if (countdownEl && typeof data.remaining === 'number') {
                countdownEl.textContent = `Berubah otomatis dalam ${data.remaining} detik`;
            }
        } catch (err) {
            // Abaikan error jaringan sesaat
        }
    }

    refreshToken();
    setInterval(refreshToken, 1000);
});