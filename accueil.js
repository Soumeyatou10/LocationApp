// Script pour gérer la navigation et la déconnexion
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la déconnexion
    function deconnecter() {
        document.getElementById('logout-btn').addEventListener('submit', function(e) {
            e.preventDefault();
            if(confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                return true;
                // Redirection vers la page de connexion ou fermeture de l'application
                //window.location.href = 'backend/logout.php'; // Remplacez par votre page de login
                // Ou pour fermer complètement l'application :
                // window.close(); // Note: cela ne fonctionne que pour les fenêtres ouvertes par script
            }
        });
    }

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
});