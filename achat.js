// Script pour gérer la navigation et la déconnexion
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la déconnexion
    document.getElementById('logout-btn').addEventListener('click', function(e) {
        e.preventDefault();
        if(confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
            // Redirection vers la page de connexion ou fermeture de l'application
            window.location.href = 'index.html'; // Remplacez par votre page de login
            // Ou pour fermer complètement l'application :
            // window.close(); // Note: cela ne fonctionne que pour les fenêtres ouvertes par script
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
    document.querySelectorAll('.achat-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const achatTitle = this.closest('.achat-card').querySelector('.achat-title').textContent;
            alert(`Ouverture du module: ${achatTitle}`);
            // Ici, normalement, on redirigerait vers le module correspondant
            // Exemple:
            // if (achatTitle === 'ACHAT TERRAIN') {
            //     window.location.href = 'achat-terrain.html';
            // } else if (achatTitle === 'ACHAT MAISON') {
            //     window.location.href = 'achat-maison.html';
            // }
        });
    });
});