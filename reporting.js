// Script pour gérer la navigation et la déconnexion
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la déconnexion
    document.getElementById('logout-btn').addEventListener('click', function(e) {
        e.preventDefault();
        if(confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
            // Redirection vers la page de connexion
            window.location.href = 'index.html'; // Remplacez par votre page de login
        }
    });

    // Mise en évidence de l'élément de menu actif
    const currentPage = window.location.pathname.split('/').pop();
    const navItems = document.querySelectorAll('.nav-item');
    
    navItems.forEach(item => {
        const itemHref = item.getAttribute('href');
        if (itemHref === currentPage) {
            item.classList.add('active');
        } else {
            item.classList.remove('active');
        }
    });

    // Gestion des boutons "Ouvrir"
    document.querySelectorAll('.action-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const itemTitle = this.closest('.reporting-item').querySelector('.item-title').textContent;
            alert(`Ouverture du reporting: ${itemTitle}`);
            // Ici, normalement, on redirigerait vers le reporting correspondant
            // Exemple:
            // if (itemTitle === 'Listing des locataires') {
            //     window.location.href = 'listing-locataires.html';
            // } else if (itemTitle === 'Listing des contrats en cours') {
            //     window.location.href = 'contrats-cours.html';
            // }
        });
    });
});