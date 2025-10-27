<?php 
    include('backend/security/secure.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Location</title>
    <link rel="stylesheet" href="location.css">
</head>
<body>
    <!-- Menu latéral -->
    <div class="sidebar">
        <div class="user-profile">
            <div class="avatar">
                <span class="avatar-icon">👤</span>
            </div>
            <div class="username"><?php echo ''.$_SESSION['role'] ?></div>
        </div>
        
        <div class="nav-menu">
            <a href="accueil.php" class="nav-item active">
                <span class="nav-icon">🏠</span>
                <span class="nav-text">ACCUEIL</span>
            </a>
            <a href="reporting.php" class="nav-item">
                <span class="nav-icon">📊</span>
                <span class="nav-text">REPORTING</span>
            </a>
            <a href="structure.php" class="nav-item">
                <span class="nav-icon">🧱</span>
                <span class="nav-text">STRUCTURE</span>
            </a>
            <a href="location.php" class="nav-item">
                <span class="nav-icon">🏢</span>
                <span class="nav-text">LOCATION</span>
            </a>
            <a href="achat.php" class="nav-item">
                <span class="nav-icon">🛒</span>
                <span class="nav-text">ACHAT</span>
            </a>
            <a href="parametre.php" class="nav-item">
                <span class="nav-icon">⚙️</span>
                <span class="nav-text">PARAMÈTRE</span>
            </a>
        </div>
        
        <div class="logout">
            <form action="backend/logout.php" method="post">
                <input type="submit" value="🚪 SE DÉCONNECTER"  name="ok">
                <!--<button class="logout-btn" id="logout-btn" >
                    <span class="nav-icon">🚪</span>
                    <span class="nav-text">SE DÉCONNECTER</span>
                </button>-->
            </form>
        </div>
    </div>
    
    <!-- Zone de contenu principal -->
    <div class="main-content">
        <div class="header">
            <h1 class="welcome-text">GESTION DES LOCATIONS</h1>
            <p class="subtitle">Tableau de bord - Module Location</p>
        </div>
        
        <div class="location-container">
            <!-- Première ligne -->
            <div class="cards-row">
                <div class="location-card">
                    <div class="card-icon">📝</div>
                    <h3 class="card-title">ENREGISTRER UN CONTRAT</h3>
                    <p class="card-description">Créer un nouveau contrat de location</p>
                    <button class="card-btn">Accéder</button>
                </div>
                
                <div class="location-card">
                    <div class="card-icon">✏️</div>
                    <h3 class="card-title">MODIFIER UN CONTRAT</h3>
                    <p class="card-description">Modifier un contrat existant</p>
                    <button class="card-btn">Accéder</button>
                </div>
                
                <div class="location-card">
                    <div class="card-icon">🔚</div>
                    <h3 class="card-title">RÉSILIATION D'UN CONTRAT</h3>
                    <p class="card-description">Gérer la fin d'un contrat</p>
                    <button class="card-btn">Accéder</button>
                </div>
            </div>
            
            <!-- Deuxième ligne -->
            <div class="cards-row">
                <div class="location-card">
                    <div class="card-icon">💰</div>
                    <h3 class="card-title">ENREGISTRER UN VERSEMENT</h3>
                    <p class="card-description">Saisir un nouveau paiement</p>
                    <button class="card-btn">Accéder</button>
                </div>
                
                <div class="location-card">
                    <div class="card-icon">🖨️</div>
                    <h3 class="card-title">IMPRIMER LE REÇU CONTRAT</h3>
                    <p class="card-description">Générer un reçu de contrat</p>
                    <button class="card-btn">Accéder</button>
                </div>
                
                <div class="location-card">
                    <div class="card-icon">🧾</div>
                    <h3 class="card-title">IMPRIMER UN VERSEMENT</h3>
                    <p class="card-description">Éditer un reçu de versement</p>
                    <button class="card-btn">Accéder</button>
                </div>
            </div>
        </div>
    </div>

    <script src="location.js"></script>
</body>
</html>