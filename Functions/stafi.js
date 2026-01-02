window.onload = function() {

    if(window.location.hash) {
        // Gjen elementin me ate ID
        const el = document.querySelector(window.location.hash);
        if(el) {
           
            el.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'nearest', 
                inline: 'center' 
            });
           
            el.style.borderColor = '#ffcc00';
            setTimeout(() => {
                el.style.borderColor = 'rgba(255,255,255,0.1)';
            }, 2000);
        }
    }
}