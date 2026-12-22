// Perpustakaan — skrip kecil untuk tampilan (tanpa dependensi)
document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;

    // Buka / tutup sidebar di layar kecil
    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => body.classList.toggle('sidebar-open'));
    });
    document.querySelectorAll('[data-sidebar-close]').forEach((el) => {
        el.addEventListener('click', () => body.classList.remove('sidebar-open'));
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') body.classList.remove('sidebar-open');
    });

    // Flash message sukses hilang otomatis setelah 5 detik
    document.querySelectorAll('.alert[data-autohide]').forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = 'opacity .3s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});
