document.addEventListener('DOMContentLoaded', () => {
    
    // Select de toutes les cartes du plugin
    const cards = document.querySelectorAll('.m2fc-card');
    
    cards.forEach(card => {
        card.addEventListener('click', function(e) {
            
            // clic sur bouton de redirection ?
            const btn = e.target.closest('.m2fc-btn-link');
            
            if (btn) {
                // On empêche le comportement normal et stop de la propagation à la carte
                e.preventDefault();
                e.stopPropagation();
                
                // récup URL
                const url = btn.getAttribute('data-href');

                window.location.href = url;
                return;
            }
            
            this.classList.toggle('is-flipped');
        });
    });

});