
document.addEventListener('DOMContentLoaded', async function () {
    const token = localStorage.getItem('borrowhub_token') ||
        sessionStorage.getItem('borrowhub_token');

    const errorBox = document.getElementById('profile-error');

    if (!token) {
        window.location.href = '/login';
        return;
    }

    try {
        const response = await fetch('/api/me', {
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${token}`
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal mengambil profil.');
        }

        const user = result.data || result.user || result;

        document.getElementById('profile-name').textContent =
            user.name || '-';

        document.getElementById('profile-detail-name').textContent =
            user.name || '-';

        document.getElementById('profile-nim').textContent =
            user.nim || '-';

        document.getElementById('profile-email').textContent =
            user.email || '-';

        document.getElementById('profile-phone').textContent =
            user.phone_number || '-';

        const role = user.role === 'admin'
            ? 'Administrator'
            : 'Peminjam';

        document.getElementById('profile-role').textContent = role;
        document.getElementById('profile-account-type').textContent = role;

    } catch (error) {
        console.error('Gagal memuat profil:', error);
        errorBox.textContent = error.message;
        errorBox.hidden = false;
    }
});
