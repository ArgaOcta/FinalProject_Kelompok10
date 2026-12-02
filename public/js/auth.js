
// Mengganti tampilan antara login dan register
function switchAuthMode(mode) {
    const viewLogin = document.getElementById('view-login');
    const viewRegister = document.getElementById('view-register');

    const tabLogin = document.getElementById('tab-login');
    const tabRegister = document.getElementById('tab-register');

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
}

// Menampilkan atau menyembunyikan password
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

// Mengecek kekuatan password
function checkStrength(val) {
    const bar = document.getElementById('strength-bar');
    const text = document.getElementById('strength-text');

    if (!bar || !text) return;

    if (!val || val.length === 0) {
        bar.style.width = '0%';
        text.textContent = 'Kekuatan: -';
        text.className = 'font-label-sm text-label-sm text-on-surface-variant font-medium';

    } else if (val.length < 6) {
        bar.style.width = '25%';
        bar.className = 'h-full bg-error transition-all duration-300';

        text.textContent = 'Kekuatan: Lemah';
        text.className = 'font-label-sm text-label-sm text-error font-medium';

    } else if (val.length < 10) {
        bar.style.width = '65%';
        bar.className = 'h-full bg-primary transition-all duration-300';

        text.textContent = 'Kekuatan: Sedang';
        text.className = 'font-label-sm text-label-sm text-primary font-medium';

    } else {
        bar.style.width = '100%';
        bar.className = 'h-full bg-secondary transition-all duration-300';

        text.textContent = 'Kekuatan: Sangat Kuat';
        text.className = 'font-label-sm text-label-sm text-secondary font-medium';
    }
}
