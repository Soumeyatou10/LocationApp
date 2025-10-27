// Script pour gérer la navigation et la déconnexion
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la déconnexion
    document.getElementById('logout-btn').addEventListener('click', function(e) {
        e.preventDefault();
        if(confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
            // Redirection vers la page de connexion
            window.location.href = 'login.html'; // Remplacez par votre page de login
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

    // Gestion des boutons des nodes
    document.querySelectorAll('.node-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const nodeTitle = this.closest('.node').querySelector('.node-title').textContent;
            alert(`Ouverture de: ${nodeTitle}`);
            // Ici, normalement, on redirigerait vers la fonctionnalité correspondante
            // Exemple:
            // if (nodeTitle === 'GESTION DES VILLES') {
            //     window.location.href = 'gestion-villes.html';
            // } else if (nodeTitle === 'GESTION DES QUARTIERS') {
            //     window.location.href = 'gestion-quartiers.html';
            // }
        });
    });
});