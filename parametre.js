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

    // Gestion des boutons "ACCÉDER"
    document.querySelectorAll('.feature-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const featureTitle = this.closest('.feature-card').querySelector('.feature-title').textContent;
            alert(`Ouverture de: ${featureTitle}`);
            // Ici, normalement, on redirigerait vers la fonctionnalité correspondante
            // Exemple:
            // if (featureTitle === 'COMPTE ADMIN') {
            //     window.location.href = 'compte-admin.html';
            // } else if (featureTitle === 'JOURNAL D\'UTILISATION') {
            //     window.location.href = 'journal.html';
            // }
        });
    });
});