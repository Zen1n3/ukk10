import './bootstrap';

/* Blok interaksi login: role tab (Siswa/Admin) dan tombol tampilkan password. */
document.addEventListener('DOMContentLoaded', () => {
    const roleInput = document.getElementById('roleInput');
    const roleHint = document.getElementById('roleHint');
    const roleTabs = document.querySelectorAll('.role-tab');
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.querySelector('[data-toggle-password]');

    if (roleTabs.length > 0 && roleInput && roleHint) {
        roleTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const selectedRole = tab.dataset.role || 'siswa';

                roleTabs.forEach((item) => item.dataset.active = 'false');
                tab.dataset.active = 'true';
                roleInput.value = selectedRole;

                roleHint.textContent = selectedRole === 'admin'
                    ? 'Login sebagai Admin menggunakan email akun petugas.'
                    : 'Login sebagai Siswa menggunakan email akun terdaftar.';
            });
        });
    }

    if (togglePasswordButton && passwordInput) {
        togglePasswordButton.addEventListener('click', () => {
            const shouldShowPassword = passwordInput.type === 'password';
            passwordInput.type = shouldShowPassword ? 'text' : 'password';
            togglePasswordButton.setAttribute(
                'aria-label',
                shouldShowPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    }
});
