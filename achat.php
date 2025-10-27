<?php 
    include('backend/security/secure.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Achat</title>
    <link rel="stylesheet" href="achat.css">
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
        <!-- En-tête -->
        <div class="header">
            <h1 class="welcome-text">GESTION DES ACHATS</h1>
            <p class="subtitle">Tableau de bord - Module Achat</p>
        </div>
        
        <div class="achat-container">
            <!-- Première section : Achat Terrain -->
            <div class="achat-section">
                <div class="achat-card">
                    <div class="achat-icon">🏞️</div>
                    <h2 class="achat-title">ACHAT TERRAIN</h2>
                    <p class="achat-description">Gestion des acquisitions de terrains et parcelles</p>
                    <button class="achat-btn">ACCÉDER</button>
                </div>
            </div>
            
            <!-- Deuxième section : Achat Maison -->
            <div class="achat-section">
                <div class="achat-card">
                    <div class="achat-icon">🏠</div>
                    <h2 class="achat-title">ACHAT MAISON</h2>
                    <p class="achat-description">Gestion des acquisitions de maisons et propriétés</p>
                    <button class="achat-btn">ACCÉDER</button>
                </div>
            </div>
        </div>
    </div>

    <script src="achat.js"></script>
</body>
</html>