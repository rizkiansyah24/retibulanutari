// Smooth scroll untuk navbar
const navLinks = document.querySelectorAll('.menu a');

navLinks.forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();

        const targetId = this.getAttribute('href');
        const target = document.querySelector(targetId);

        target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });
});

// Efek muncul saat section terlihat
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        }
    });
}, {
    threshold: 0.15
});

const hiddenElements = document.querySelectorAll(
    '.section-title, .about-card, .task-card, .contact-card, .hero-text, .hero-image'
);

hiddenElements.forEach(el => {
    el.classList.add('hidden');
    observer.observe(el);
});

// Efek navbar berubah saat discroll
const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        navbar.classList.add('navbar-scroll');
    } else {
        navbar.classList.remove('navbar-scroll');
    }
});

// Efek parallax ringan pada foto profil
const heroImage = document.querySelector('.hero-image img');

window.addEventListener('mousemove', (e) => {
    const x = (window.innerWidth / 2 - e.pageX) / 40;
    const y = (window.innerHeight / 2 - e.pageY) / 40;

    heroImage.style.transform = `translate(${x}px, ${y}px)`;
});

// Animasi tulisan mengetik
const text = 'Mahasiswa Teknik Informatika & Pecinta AI';
const typingElement = document.createElement('p');
typingElement.classList.add('typing-text');

document.querySelector('.hero-text').appendChild(typingElement);

let i = 0;
function typeWriter() {
    if (i < text.length) {
        typingElement.innerHTML += text.charAt(i);
        i++;
        setTimeout(typeWriter, 50);
    }
}

setTimeout(typeWriter, 800);