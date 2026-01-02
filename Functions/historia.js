
const observerOptions = { threshold: 0.15 };
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
        }
    });
}, observerOptions);

document.querySelectorAll('.animate-scroll').forEach(el => {
    el.style.opacity = "0";
    el.style.transform = "translateY(50px)";
    el.style.transition = "all 0.8s ease-out";
    observer.observe(el);
});

const counterSection = document.querySelector('#trophy-section');
const counters = document.querySelectorAll('.counter-wrapper');
let started = false; 

const counterObserver = new IntersectionObserver((entries) => {
    if (entries[0].isIntersecting && !started) {
        started = true;
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const duration = 1500; 
            const increment = target / (duration / 30); 
            
            let current = 0;
            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.innerText = Math.ceil(current);
                    setTimeout(updateCounter, 30);
                } else {
                    counter.innerText = target;
                }
            };
            updateCounter();
        });
    }
}, { threshold: 0.3 });

counterObserver.observe(counterSection);