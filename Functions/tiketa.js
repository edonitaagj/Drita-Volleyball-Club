document.addEventListener('DOMContentLoaded', function() {
  
    const ticketButtons = document.querySelectorAll('.btn-select');
    const selectedType = document.getElementById('selected-type');
    const selectedPrice = document.getElementById('selected-price');
    const totalPrice = document.getElementById('total-price');
    const quantitySelect = document.getElementById('quantity');
    const ticketForm = document.getElementById('ticketForm');
    
    
    const ticketPrices = {
        'single': 10,
        'season': 80,
        'family': 25
    };
    
    
    const ticketNames = {
        'single': 'Tiketë e Vetme',
        'season': 'Abonimi Sezonal',
        'family': 'Paketa Familjare'
    };
    
  
    let selectedTicket = null;
    let currentQuantity = 1;
    
   
    function calculateTotal() {
        if (!selectedTicket) return 0;
        
        const price = ticketPrices[selectedTicket];
        return price * currentQuantity;
    }
    
   
    function updateDisplay() {
        if (selectedTicket) {
            selectedType.textContent = `${ticketNames[selectedTicket]} x ${currentQuantity}`;
            
            const pricePerTicket = ticketPrices[selectedTicket];
            selectedPrice.textContent = `€${pricePerTicket}`;
            
            const total = calculateTotal();
            totalPrice.textContent = `€${total}`;
        }
    }
    
   
    ticketButtons.forEach(button => {
        button.addEventListener('click', function() {
            
            ticketButtons.forEach(btn => {
                btn.textContent = 'Zgjidh Këtë';
                btn.style.background = '';
                btn.style.color = '';
            });
            
        
            this.textContent = '✓ E Zgjedhur';
            this.style.background = 'var(--accent-yellow)';
            this.style.color = 'var(--bg-main)';
            
            
            selectedTicket = this.getAttribute('data-type');
            
         
            updateDisplay();
            
            
            document.getElementById('checkout').scrollIntoView({ 
                behavior: 'smooth' 
            });
        });
    });
    
    
    quantitySelect.addEventListener('change', function() {
        currentQuantity = parseInt(this.value);
        if (selectedTicket) {
            updateDisplay();
        }
    });
    
    
    ticketForm.addEventListener('submit', function(event) {
        event.preventDefault();
        
        if (!selectedTicket) {
            alert('Ju lutemi zgjidhni një lloj bilete përpara se të vazhdoni!');
            return;
        }
        
        
        const name = document.getElementById('fullname').value;
        const email = document.getElementById('email').value;
        const total = calculateTotal();
        
        
        alert(`Faleminderit ${name}!\n\nPorosia juaj për ${ticketNames[selectedTicket]} (x${currentQuantity}) është konfirmuar.\n\nTotali: €${total}\n\nNjë email konfirmimi është dërguar në ${email}`);
        
        
        ticketForm.reset();
        
        
        ticketButtons.forEach(btn => {
            btn.textContent = 'Zgjidh Këtë';
            btn.style.background = '';
            btn.style.color = '';
        });
        
        selectedTicket = null;
        selectedType.textContent = 'Asnjë opsion i zgjedhur';
        selectedPrice.textContent = '€0';
        totalPrice.textContent = '€0';
        quantitySelect.value = '1';
    });
    

    console.log('Faqja e tiketimeve është gati!');
});