// NWlaundry - Main JavaScript Application
document.addEventListener('DOMContentLoaded', () => {
    // 1. Navbar scroll effect
    const navbar = document.getElementById('main-navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 30) {
                navbar.classList.add('bg-[#FDFBF7]/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-[#E7E5E4]');
                navbar.classList.remove('bg-transparent');
            } else {
                navbar.classList.remove('bg-[#FDFBF7]/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-[#E7E5E4]');
                navbar.classList.add('bg-transparent');
            }
        });
    }

    // 2. Intersection Observer for Scroll Reveals
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    if ('IntersectionObserver' in window && revealElements.length > 0) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-active');
                    entry.target.classList.remove('opacity-0', 'translate-y-6');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(el => {
            el.classList.add('transition-all', 'duration-700', 'ease-out', 'opacity-0', 'translate-y-6');
            revealObserver.observe(el);
        });
    } else {
        revealElements.forEach(el => {
            el.classList.remove('opacity-0', 'translate-y-6');
        });
    }

    // 3. Stats Count-Up animation
    const counterElements = document.querySelectorAll('.counter-value');
    if ('IntersectionObserver' in window && counterElements.length > 0) {
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.getAttribute('data-target') || el.innerText.replace(/[^0-9]/g, ''), 10);
                    if (!isNaN(target)) {
                        let count = 0;
                        const duration = 1200;
                        const stepTime = 20;
                        const steps = duration / stepTime;
                        const increment = target / steps;
                        const timer = setInterval(() => {
                            count += increment;
                            if (count >= target) {
                                count = target;
                                clearInterval(timer);
                            }
                            el.innerText = Math.floor(count).toLocaleString('id-ID');
                        }, stepTime);
                    }
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.3 });

        counterElements.forEach(el => counterObserver.observe(el));
    }
});
