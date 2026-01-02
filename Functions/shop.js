document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector("header");
    const menu = document.getElementById("menu");
    const nav = document.getElementById("navLinks");
    // menuja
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
    // pjesa e dyqanit
    const modal = document.getElementById('popUpID');
    const mbyllPopUpID = document.getElementById('mbyllPopUpID');
    const popUpTitulli = document.getElementById('popUpTitulli');
    const popUpCmimi = document.getElementById('popUpCmimi');
    const popUpFoto = document.getElementById('popUpFoto');

    const cardForm = document.getElementById('meKartel');
    const paypalForm = document.getElementById('mePayPal');
    
    let selectedMethod = 'cash';

    window.hapModalin = function(titulli, cmimi, fotoSrc) {
        
        popUpTitulli.innerText = titulli;
        popUpCmimi.innerText = cmimi + " €";
        popUpFoto.src = fotoSrc;

        selectedMethod = 'cash';
        ndryshoMetoden('cash', document.getElementById('btnCash'));

        modal.style.display = 'flex';
    };

    if(mbyllPopUpID) {
        mbyllPopUpID.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target == modal) {
            modal.style.display = 'none';
        }
    });

    window.ndryshoMetoden = function(metoda, butoniKlikuar) {
        selectedMethod = metoda;

        const butonat = document.querySelectorAll('.paguaj-buton');
        butonat.forEach(btn => btn.classList.remove('selected'));
  
        if(butoniKlikuar) butoniKlikuar.classList.add('selected');

        // nese osht cash kto dyja jon hidden
        cardForm.classList.add('hidden');
        paypalForm.classList.add('hidden');

        if (metoda === 'card') {
            cardForm.classList.remove('hidden');
        } else if (metoda === 'paypal') {
            paypalForm.classList.remove('hidden');
        }

    };

    //konfirmimi i blerjes
    window.konfirmoBlerjen = function() {
        
        if (selectedMethod === 'card') {

            let numri = document.getElementById('cardNumber').value;
            let cvc = document.getElementById('cardCvc').value;


            if (numri.length < 16 || cvc.length < 3) {
                alert("Gabim: Ju lutem kontrolloni te dhenat e karteles!");
                return; // Ndalo ketu
            }
        } 
        else if (selectedMethod === 'paypal') {
            let email = document.getElementById('paypalEmail').value;
            if (!email.includes('@')) {
                alert("Gabim: Email nuk eshte valid!");
                return;
            }
        }

        alert("Blerja u krye me sukses per: " + popUpTitulli.innerText + "\nMetoda: " + selectedMethod.toUpperCase() + "\nJu faleminderit që zgjodhët KV Drita");
        modal.style.display = 'none';
    };

});