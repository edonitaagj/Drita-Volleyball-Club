document.addEventListener('DOMContentLoaded', () => {


//  menu ne responsive
    const menuIcon = document.getElementById("menu");
    const navLinks = document.getElementById("navLinks");
    const header = document.querySelector("header");

    // Kur klikon mbi 3 vijat
    menuIcon.addEventListener("click", (e) => {
        e.stopPropagation(); 
        navLinks.classList.toggle("show");   
        menuIcon.classList.toggle("active"); 
    });

    document.addEventListener("click", (e) => {
        if (!navLinks.contains(e.target) && !menuIcon.contains(e.target)) {
            navLinks.classList.remove("show");
            menuIcon.classList.remove("active");
        }
    });

    // Mbyll menunë kur klikon mbi ndonjë link
    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove("show");
            menuIcon.classList.remove("active");
        });
    });


    // funksionimi i abonimit  
    const btnBashkohu = document.querySelector('.btn-bashkohu');
    const inputEmail = document.querySelector('.email-input');

    if(btnBashkohu) {
        btnBashkohu.addEventListener('click', () => {
            const val = inputEmail.value;
            if(val === "" || !val.includes('@')) {
                alert("Ju lutem shkruani një email të saktë!");
            } else {
                alert("Faleminderit! U abonuam me sukses: " + val);
                inputEmail.value = "";
            }
        });
    }


    // counter
    function filloNumerimin() {
        const numeruesit = document.querySelectorAll('.numri');
        numeruesit.forEach(numerues => { 
            const tekstNr = numerues.innerText.replace(/,/g, '');
            const NrFinal = parseInt(tekstNr);
            
            let number = 0;
            const perditesoNumrimin = () => { 
                const increment = NrFinal / 100; 
                if (number < NrFinal) { 
                    number += increment;
                    numerues.innerText = Math.ceil(number).toLocaleString(); 
                    setTimeout(perditesoNumrimin, 20); 
                } else {
                    numerues.innerText = NrFinal.toLocaleString();
                }
            };
            numerues.innerText = '0';
            perditesoNumrimin();
        });
    }

    const counterSection = document.querySelector('.num1');
    let kaFilluar = false; 

    if (counterSection) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !kaFilluar) {
                    filloNumerimin(); 
                    kaFilluar = true;
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(counterSection);
    }
});

