// Dialog konfirmasi untuk form yang punya data-judul
let formAktif;
const dialog = document.getElementById('konfirmasi');

document.querySelectorAll('form[data-judul]').forEach(form => {
    form.addEventListener('submit', e => {
        e.preventDefault();
        formAktif = form;
        document.getElementById('k-judul').textContent = form.dataset.judul;
        document.getElementById('k-pesan').textContent = form.dataset.pesan;
        document.getElementById('k-ya').textContent = form.dataset.tombol;
        document.getElementById('k-ya').className = 'btn ' + (form.dataset.warna || 'merah');
        dialog.showModal();
    });
});
document.getElementById('k-ya')?.addEventListener('click', () => formAktif.submit());

// Filter: dropdown dan tanggal langsung terkirim
document.querySelectorAll('.filter [data-kirim]').forEach(el => {
    el.addEventListener('change', () => el.form.submit());
});
