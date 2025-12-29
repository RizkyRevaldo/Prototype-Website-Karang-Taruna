// Toggle class active untuk hamburger menu
const navbarNav = document.querySelector('.navbar');
const hamburger = document.querySelector('#menu-button');

// Ketika hamburger menu diklik
hamburger.onclick = (e) => {
    navbarNav.classList.toggle('active');
    e.preventDefault(); 
};

// Klik di luar elemen untuk menghilangkan nav
document.addEventListener('click', function (e) {
    if (!hamburger.contains(e.target) && !navbarNav.contains(e.target)) {
        navbarNav.classList.remove('active');
    }
});

// Inisialisasi Feather Icons
feather.replace();

// Memanggil file aktivitas.html secara otomatis
fetch('aktivitas.html')
    .then(response => response.text())
    .then(data => {
        document.getElementById('activities-placeholder').innerHTML = data;
    })

// Memanggil Section anggota
fetch('anggota.html')
    .then(response => response.text())
    .then(data => {
        document.getElementById('anggota-placeholder').innerHTML = data;
    })
    .catch(err => console.warn('Gagal memuat file anggota.html',err));