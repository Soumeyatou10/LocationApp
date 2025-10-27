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

    // Gestion des boutons des cartes
    document.querySelectorAll('.card-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const cardTitle = this.closest('.location-card').querySelector('.card-title').textContent;
            alert(`Ouverture de: ${cardTitle}`);
            // Ici, normalement, on redirigerait vers la fonctionnalité correspondante
            // Exemple:
            // if (cardTitle === 'ENREGISTRER UN CONTRAT') {
            //     window.location.href = 'enregistrer-contrat.html';
            // } else if (cardTitle === 'MODIFIER UN CONTRAT') {
            //     window.location.href = 'modifier-contrat.html';
            // }
        });
    });
});