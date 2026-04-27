document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('popUpID');
    const mbyllPopUpID = document.getElementById('mbyllPopUpID');
    const popUpTitulli = document.getElementById('popUpTitulli');
    const popUpCmimi = document.getElementById('popUpCmimi');
    const popUpFoto = document.getElementById('popUpFoto');

    const inputHiddenID = document.getElementById('inputProduktiId');

    const cardForm = document.getElementById('meKartel');
    const paypalForm = document.getElementById('mePayPal');

    let selectedMethod = 'cash';

    window.hapModalin = function(id, titulli, cmimi, fotoSrc) {

        popUpTitulli.innerText = titulli;
        popUpCmimi.innerText = cmimi + " €";
        popUpFoto.src = fotoSrc;

        if (inputHiddenID) {
            inputHiddenID.value = id;
        }

        selectedMethod = 'cash';
        ndryshoMetoden('cash', document.getElementById('btnCash'));

        modal.style.display = 'flex';
    };

    if (mbyllPopUpID) {
        mbyllPopUpID.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }

    window.ndryshoMetoden = function(metoda, element) {

        document.querySelectorAll('.paguaj-buton')
            .forEach(btn => btn.classList.remove('selected'));

        if (element) element.classList.add('selected');

        cardForm?.classList.add('hidden');
        paypalForm?.classList.add('hidden');

        if (metoda === 'card') {
            cardForm?.classList.remove('hidden');
        } 
        else if (metoda === 'paypal') {
            paypalForm?.classList.remove('hidden');
        }

        selectedMethod = metoda;
    };

    window.konfirmoBlerjen = function() {

        if (selectedMethod === 'card') {
            let numri = document.getElementById('cardNumber')?.value || '';
            let cvc = document.getElementById('cardCvc')?.value || '';

            if (numri.length < 16 || cvc.length < 3) {
                alert("Gabim: Kontrollo të dhënat e kartës!");
                return;
            }
        } 
        else if (selectedMethod === 'paypal') {
            let email = document.getElementById('paypalEmail')?.value || '';

            if (!email.includes('@')) {
                alert("Gabim: Email nuk është valid!");
                return;
            }
        }

        const forma = document.getElementById('formaBlerjes');

        if (forma) {
            forma.submit();
        } else {
            const prodID = inputHiddenID?.value;
            window.location.href = "shop.php?produkt_id=" + prodID;
        }
    };

});