import './bootstrap';
import AOS from 'aos';
import 'aos/dist/aos.css';
import { createIcons, icons } from 'lucide';
import gsap from 'gsap';

window.gsap = gsap;

document.addEventListener('DOMContentLoaded', () => {
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 50,
    });

    // Initialize Lucide Icons
    createIcons({ icons });

    // GSAP animations for Hero if present
    const heroTitle = document.querySelector('.hero-animate-title');
    if (heroTitle) {
        gsap.from('.hero-animate-badge', { opacity: 0, y: -20, duration: 0.6, delay: 0.1 });
        gsap.from('.hero-animate-title', { opacity: 0, y: 30, duration: 0.8, delay: 0.3 });
        gsap.from('.hero-animate-desc', { opacity: 0, y: 20, duration: 0.8, delay: 0.5 });
        gsap.from('.hero-animate-cta', { opacity: 0, scale: 0.9, duration: 0.6, delay: 0.7 });
    }
});

