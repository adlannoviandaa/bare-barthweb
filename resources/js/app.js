import './bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';

// Inisialisasi Animasi AOS
AOS.init({
    duration: 1000, // Durasi animasi 1 detik
    once: true,     // Animasi hanya berjalan sekali
    offset: 50,     // Jarak scroll sebelum animasi muncul
});
