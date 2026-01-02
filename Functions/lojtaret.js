window.onload = function() {
        if(window.location.hash) {
            const el = document.querySelector(window.location.hash);
            if(el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }
    }