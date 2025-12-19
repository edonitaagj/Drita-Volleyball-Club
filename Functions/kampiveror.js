document.addEventListener('DOMContentLoaded', function() {
    
    
    const burger = document.querySelector('.burger');
    const nav = document.querySelector('.nav-links');
    const navLinks = document.querySelectorAll('.nav-links li');
    const body = document.body;

    if (burger) {
        burger.addEventListener('click', () => {
           
            nav.classList.toggle('nav-active');
            body.classList.toggle('nav-active'); 

           
            navLinks.forEach((link, index) => {
                if (link.style.animation) {
                    link.style.animation = '';
                } else {
                    link.style.animation = `navLinkFade 0.5s ease forwards ${index / 7 + 0.3}s`;
                }
            });

           
            burger.classList.toggle('toggle');
        });

        
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('nav-active');
                body.classList.remove('nav-active');
                burger.classList.remove('toggle');
                navLinks.forEach(link => link.style.animation = '');
            });
        });
    }


   
    const form = document.getElementById('kampForm');
    if (form) {
        form.addEventListener('submit', function(event) {
           
            event.preventDefault();
            alert("Aplikimi juaj u dërgua me sukses! Do ju kontaktojmë së shpejti.");
            form.reset(); 
        });
    }
});