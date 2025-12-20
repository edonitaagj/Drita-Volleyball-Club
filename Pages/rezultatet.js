document.addEventListener('DOMContentLoaded', () => {

    // --- 1. MENUJA MOBILE (Kodi standard) ---
    const menu = document.getElementById("menu");
    const nav = document.getElementById("navLinks");
    const header = document.querySelector("header");

    if (menu && nav) {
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
    }

    // --- 2. LOGJIKA E MODALIT TE REZULTATEVE ---
    const modal = document.getElementById('matchModal');
    const closeModal = document.getElementById('closeModal');

    // Elementet brenda modalit qe do ndryshojme
    const modalTeams = document.getElementById('modalTeams');
    const modalScore = document.getElementById('modalScore');
    const modalSets = document.getElementById('modalSets');
    const modalLocation = document.getElementById('modalLocation');
    const modalDate = document.getElementById('modalDate');

    // Funksioni Global per hapjen e modalit
    window.shikoDetajet = function(ekipi1, ekipi2, rezultati, setet, lokacioni, data) {
        
        // Mbushim te dhenat
        modalTeams.innerText = `${ekipi1} vs ${ekipi2}`;
        modalScore.innerText = rezultati;
        modalSets.innerText = setet;
        modalLocation.innerText = lokacioni;
        modalDate.innerText = data;

        // Shfaqim modalin
        modal.style.display = 'flex';
    };

    // Mbyllja e modalit
    if(closeModal) {
        closeModal.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }

    // Mbyllja nese klikon jashte
    window.addEventListener('click', (e) => {
        if (e.target == modal) {
            modal.style.display = 'none';
        }
    });

});