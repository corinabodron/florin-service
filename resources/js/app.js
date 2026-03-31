import './bootstrap';

const navbar = document.getElementById('navbar');
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');

if (window.location.pathname !== '/') {
    navbar.classList.add('nav--scrolled');
}

window.addEventListener('scroll', () => {
    if (window.location.pathname !== '/') return;
    if (window.scrollY > 60) {
        navbar.classList.add('nav--scrolled');
    } else {
        navbar.classList.remove('nav--scrolled');
    }
});

navToggle.addEventListener('click', () => {
    navMenu.classList.toggle('nav__menu--open');
    navToggle.classList.toggle('nav__toggle--active');
});

document.querySelectorAll('.nav__link').forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('nav__menu--open');
        navToggle.classList.remove('nav__toggle--active');
    });
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        const offset = navbar.offsetHeight;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });
    });
});

const observer = new IntersectionObserver(
    entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
);

document.querySelectorAll(
    '.service-card, .team-card, .about__value, .about__media, .about__content, .contact__item'
).forEach(el => {
    el.classList.add('animate');
    observer.observe(el);
});

const programareForm = document.getElementById('programareForm');
if (programareForm) {
    programareForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const nume = document.getElementById('p-nume').value.trim();
        const tel = document.getElementById('p-tel').value.trim();
        const serviciu = document.getElementById('p-serviciu').value;
        const mesaj = document.getElementById('p-mesaj').value.trim();
        if (!nume || !tel || !serviciu) return;
        const text = [
            'Bună ziua! Doresc să fac o programare.',
            '',
            `Nume: ${nume}`,
            `Telefon: ${tel}`,
            `Serviciu: ${serviciu}`,
            mesaj ? `Mesaj: ${mesaj}` : ''
        ].filter(Boolean).join('\n');
        window.open('https://wa.me/40720794990?text=' + encodeURIComponent(text), '_blank');
    });
}
