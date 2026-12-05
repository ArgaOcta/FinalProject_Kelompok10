
document.addEventListener('DOMContentLoaded', () => {

    // Ambil tombol logout admin
    const logoutButton = document.getElementById('admin-logout');

    // Jika tombol tidak ditemukan, hentikan proses
    if (!logoutButton) return;

    // Proses logout ketika tombol ditekan
    logoutButton.addEventListener('click', async () => {

        // Konfirmasi logout
        const confirmed = confirm('Yakin ingin logout dari BorrowHub?');

        if (!confirmed) return;

        // Ambil token autentikasi
        const token =
            localStorage.getItem('borrowhub_token') ||
            sessionStorage.getItem('borrowhub_token');

        try {

            // Kirim permintaan logout ke API
            if (token) {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
            }

        } catch (error) {

            console.error('Gagal menghubungi API logout:', error);

        } finally {

            // Hapus token dari penyimpanan browser
            localStorage.removeItem('borrowhub_token');
            sessionStorage.removeItem('borrowhub_token');

            // Kembali ke halaman login
            window.location.href = '/login';
        }
    });
});
