
// ==========================================
// KONFIGURASI API
// ==========================================
const API_URL = '/api';

// ==========================================
// MENGGANTI TAMPILAN LOGIN DAN REGISTER
// ==========================================
function switchAuthMode(mode) {
    const viewLogin = document.getElementById('view-login');
    const viewRegister = document.getElementById('view-register');

    const tabLogin = document.getElementById('tab-login');
    const tabRegister = document.getElementById('tab-register');

    if (!viewLogin || !viewRegister || !tabLogin || !tabRegister) return;

    if (mode === 'login') {
        viewLogin.classList.remove('hidden');
        viewRegister.classList.add('hidden');

        tabLogin.className =
            'w-1/2 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 text-center flex items-center justify-center gap-2 bg-surface-container-lowest text-on-surface shadow-sm';

        tabRegister.className =
            'w-1/2 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 text-center flex items-center justify-center gap-2 text-on-surface-variant hover:text-on-surface';
    } else {
        viewLogin.classList.add('hidden');
        viewRegister.classList.remove('hidden');

        tabRegister.className =
            'w-1/2 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 text-center flex items-center justify-center gap-2 bg-surface-container-lowest text-on-surface shadow-sm';

        tabLogin.className =
            'w-1/2 py-2.5 rounded-full font-label-md text-label-md transition-all duration-200 text-center flex items-center justify-center gap-2 text-on-surface-variant hover:text-on-surface';
    }

    clearAuthMessage();
}

// ==========================================
// MENAMPILKAN / MENYEMBUNYIKAN PASSWORD
// ==========================================
function togglePasswordVisibility(fieldId, btn) {
    const input = document.getElementById(fieldId);
    const icon = btn.querySelector('.material-symbols-outlined');

    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}

// ==========================================
// MENGECEK KEKUATAN PASSWORD
// ==========================================
function checkStrength(val) {
    const bar = document.getElementById('strength-bar');
    const text = document.getElementById('strength-text');

    if (!bar || !text) return;

    if (!val || val.length === 0) {
        bar.style.width = '0%';
        text.textContent = 'Kekuatan: -';
        text.className =
            'font-label-sm text-label-sm text-on-surface-variant font-medium';

    } else if (val.length < 6) {
        bar.style.width = '25%';
        bar.className = 'h-full bg-error transition-all duration-300';

        text.textContent = 'Kekuatan: Lemah';
        text.className =
            'font-label-sm text-label-sm text-error font-medium';

    } else if (val.length < 10) {
        bar.style.width = '65%';
        bar.className = 'h-full bg-primary transition-all duration-300';

        text.textContent = 'Kekuatan: Sedang';
        text.className =
            'font-label-sm text-label-sm text-primary font-medium';

    } else {
        bar.style.width = '100%';
        bar.className = 'h-full bg-secondary transition-all duration-300';

        text.textContent = 'Kekuatan: Sangat Kuat';
        text.className =
            'font-label-sm text-label-sm text-secondary font-medium';
    }
}

// ==========================================
// MENAMPILKAN PESAN LOGIN / REGISTER
// ==========================================
function showAuthMessage(message, type = 'error') {
    const messageElement = document.getElementById('auth-message');

    if (!messageElement) {
        alert(message);
        return;
    }

    messageElement.textContent = message;
    messageElement.classList.remove('hidden');

    if (type === 'success') {
        messageElement.className =
            'mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700';
    } else {
        messageElement.className =
            'mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700';
    }
}

// ==========================================
// MENGHAPUS PESAN LOGIN / REGISTER
// ==========================================
function clearAuthMessage() {
    const messageElement = document.getElementById('auth-message');

    if (!messageElement) return;

    messageElement.textContent = '';
    messageElement.classList.add('hidden');
}

// ==========================================
// MENGAMBIL PESAN ERROR DARI LARAVEL
// ==========================================
function getApiError(responseData) {
    if (responseData.errors) {
        const firstError = Object.values(responseData.errors)[0];

        if (firstError && firstError.length > 0) {
            return firstError[0];
        }
    }

    return responseData.message ||
        'Terjadi kesalahan. Silakan coba lagi.';
}

// ==========================================
// MENYIMPAN TOKEN LOGIN
// ==========================================
function saveAuthSession(token, user, remember = false) {
    localStorage.removeItem('borrowhub_token');
    localStorage.removeItem('borrowhub_user');

    sessionStorage.removeItem('borrowhub_token');
    sessionStorage.removeItem('borrowhub_user');

    const storage = remember ? localStorage : sessionStorage;

    storage.setItem('borrowhub_token', token);
    storage.setItem('borrowhub_user', JSON.stringify(user));
}

// ==========================================
// MENGAMBIL TOKEN LOGIN
// ==========================================
function getAuthToken() {
    return localStorage.getItem('borrowhub_token') ||
        sessionStorage.getItem('borrowhub_token');
}

// ==========================================
// PROSES LOGIN
// ==========================================
async function handleLogin(event) {
    event.preventDefault();

    clearAuthMessage();

    const button = document.getElementById('login-button');

    const identifier =
        document.getElementById('login-email').value.trim();

    const password =
        document.getElementById('login-password').value;

    const originalText = button ? button.textContent : '';

    if (button) {
        button.disabled = true;
        button.textContent = 'Memproses...';
    }

    try {
        // Mengirim data login ke backend
        const response = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                identifier: identifier,
                password: password
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(getApiError(result));
        }

        const token = result.data?.token;
        const user = result.data?.user;

        if (!token || !user) {
            throw new Error('Respons login dari server tidak lengkap.');
        }

        // Menyimpan token dan data pengguna
        const remember =
            document.getElementById('remember-me')?.checked || false;

        saveAuthSession(token, user, remember);

        // Mengambil data pengguna terbaru dari backend
        const profileResponse = await fetch(`${API_URL}/me`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`
            }
        });

        const profileResult = await profileResponse.json();

        if (!profileResponse.ok) {
            throw new Error(getApiError(profileResult));
        }

        const authenticatedUser = profileResult.data?.user ||
            profileResult.data ||
            user;

        // Memperbarui data pengguna yang tersimpan
        const storage = remember ? localStorage : sessionStorage;

        storage.setItem(
            'borrowhub_user',
            JSON.stringify(authenticatedUser)
        );

        // Redirect berdasarkan role pengguna
        if (authenticatedUser.role === 'admin') {
            window.location.href = '/admin/dashboard';

        } else if (authenticatedUser.role === 'peminjam') {
            window.location.href = '/user/dashboard';

        } else {
            throw new Error(
                `Role "${authenticatedUser.role}" tidak dikenali.`
            );
        }

    } catch (error) {
        showAuthMessage(error.message);

        // Hapus sesi jika proses autentikasi gagal
        localStorage.removeItem('borrowhub_token');
        localStorage.removeItem('borrowhub_user');

        sessionStorage.removeItem('borrowhub_token');
        sessionStorage.removeItem('borrowhub_user');

    } finally {
        if (button) {
            button.disabled = false;
            button.textContent = originalText;
        }
    }
}

// ==========================================
// PROSES REGISTER
// ==========================================
async function handleRegister(event) {
    event.preventDefault();

    clearAuthMessage();

    const button = document.getElementById('register-button');

    const name = document.getElementById('reg-name').value.trim();
    const nim = document.getElementById('reg-nim').value.trim();
    const email = document.getElementById('reg-email').value.trim();
    const phone = document.getElementById('reg-phone').value.trim();
    const password = document.getElementById('reg-password').value;

    const passwordConfirmation =
        document.getElementById('reg-password-confirmation').value;

    const originalText = button ? button.textContent : '';

    if (password !== passwordConfirmation) {
        showAuthMessage('Konfirmasi password tidak cocok.');
        return;
    }

    if (button) {
        button.disabled = true;
        button.textContent = 'Memproses...';
    }

    try {
        const response = await fetch(`${API_URL}/register`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                name: name,
                nim: nim,
                email: email,
                phone_number: phone || null,
                password: password,
                password_confirmation: passwordConfirmation
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(getApiError(result));
        }

        // Mengisi identifier login dengan NIM yang baru didaftarkan
        document.getElementById('login-email').value = nim;

        // Kembali ke tampilan login
        switchAuthMode('login');

        showAuthMessage(
            'Registrasi berhasil! Silakan masuk menggunakan NIM atau email dan password.',
            'success'
        );

        document.getElementById('register-form').reset();

    } catch (error) {
        showAuthMessage(error.message);

    } finally {
        if (button) {
            button.disabled = false;
            button.textContent = originalText;
        }
    }
}

// ==========================================
// MENGAKTIFKAN FORM SAAT HALAMAN DIMUAT
// ==========================================
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }

    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
});
