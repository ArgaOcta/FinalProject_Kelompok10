
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('user-profile-toggle');
    const menu = document.getElementById('user-profile-menu');
    const logoutButton = document.getElementById('user-logout');

    const token = localStorage.getItem('borrowhub_token') ||
        sessionStorage.getItem('borrowhub_token');

    // Ambil informasi akun yang sedang login
    async function loadUser() {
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

            if (!response.ok) {
                throw new Error('Sesi login tidak valid.');
            }

            const result = await response.json();
            const user = result.data || result.user || result;

            document.getElementById('navbar-user-name').textContent =
                user.name || 'Pengguna';

            document.getElementById('navbar-user-role').textContent =
                user.role === 'admin' ? 'Administrator' : 'Peminjam';

        } catch (error) {
            console.error('Gagal mengambil profil:', error);
        }
    }

    // Buka dan tutup dropdown profil
    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            menu.hidden = !menu.hidden;
            toggle.setAttribute('aria-expanded', String(!menu.hidden));
        });

        document.addEventListener('click', function (event) {
            if (!toggle.contains(event.target) && !menu.contains(event.target)) {
                menu.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Logout
    if (logoutButton) {
        logoutButton.addEventListener('click', async function () {
            logoutButton.disabled = true;

            try {
                if (token) {
                    await fetch('/api/logout', {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                            Authorization: `Bearer ${token}`
                        }
                    });
                }
            } catch (error) {
                console.error('Logout API gagal:', error);
            } finally {
                localStorage.removeItem('borrowhub_token');
                sessionStorage.removeItem('borrowhub_token');
                window.location.href = '/login';
            }
        });
    }

    loadUser();
});
