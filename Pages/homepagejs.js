//  menu ne responsive
document.addEventListener('DOMContentLoaded', () => {

    const header = document.querySelector("header");
    const menu = document.getElementById("menu");
    const nav = document.getElementById("navLinks");

    menu.addEventListener("click", (e) => {
        e.stopPropagation(); 
        menu.classList.toggle("active");
        nav.classList.toggle("show");
    });

    document.addEventListener("click", (e) => {
        if (!header.contains(e.target)) {
            nav.classList.remove("show");
            menu.classList.remove("active");
        }
    });

    nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            nav.classList.remove("show");
            menu.classList.remove("active");
        });
    });

    nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 740) {
                nav.classList.remove("show");
                menu.classList.remove("active"); 
            }
        });
    });


    // 2. Funksioni i Numërimit
    function filloNumerimin() {
        const numeruesit = document.querySelectorAll('.numri');
        numeruesit.forEach(numerues => { 
            const tekstNr = numerues.innerText.replace(/,/g, '');
            const NrFinal = parseInt(tekstNr);
            
            let number = 0;
            const perditesoNumrimin = () => { 
                const increment = NrFinal / 200; 
                if (number < NrFinal) { 
                    number += increment;
                    numerues.innerText = Math.ceil(number).toLocaleString(); 
                    setTimeout(perditesoNumrimin, 1); 
                } else {
                    numerues.innerText = numerues.getAttribute('data-target');
                }
            };

            numerues.setAttribute('data-target', numerues.innerText);
            numerues.innerText = '0';
            perditesoNumrimin();
        });
    }
    const counterSection = document.querySelector('.num1');
    let fillimiNumerimit = false; 

    if (counterSection) {
        const vezhgues = new IntersectionObserver(hyrjet => {
            hyrjet.forEach(hyrja => {
                if (hyrja.isIntersecting && !fillimiNumerimit) {
                    filloNumerimin(); 
                    fillimiNumerimit = true;
                    vezhgues.unobserve(counterSection); 
                }
            });
        }, {
            threshold: 0.5 
        });

        vezhgues.observe(counterSection); 
    }
});