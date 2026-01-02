document.addEventListener('DOMContentLoaded', () => {
    
    const SHOW_LIMIT = 12;

    const allSponsors = document.querySelectorAll('.sponsor-box');
    const btnLoadMore = document.getElementById('btnLoadMore');

   
    allSponsors.forEach((sponsor, index) => {
        
        if (index >= SHOW_LIMIT) {
            sponsor.style.display = 'none'; 
            sponsor.classList.add('is-hidden'); 
        }
    });

    
    if (allSponsors.length <= SHOW_LIMIT) {
        btnLoadMore.style.display = 'none';
    }

    btnLoadMore.addEventListener('click', function() {
       
        const hiddenSponsors = document.querySelectorAll('.is-hidden');
        
        hiddenSponsors.forEach((sponsor, i) => {
            
            sponsor.style.display = 'flex'; 
            sponsor.style.animation = `fadeIn 0.5s ease forwards ${i * 0.1}s`;
        });

        this.style.display = 'none';
    });
});
