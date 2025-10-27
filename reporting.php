<?php 
    include('backend/security/secure.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Reporting</title>
    <link rel="stylesheet" href="reporting.css">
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
            <h1 class="welcome-text">GESTION DES REPORTING</h1>
            <p class="subtitle">Tableau de bord - Module Reporting</p>
        </div>
        
        <div class="reporting-container">
            <!-- Liste des fonctionnalités -->
            <div class="reporting-list">
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">📋</span>
                        <span class="item-title">Listing des locataires</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
                
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">📄</span>
                        <span class="item-title">Listing des contrats en cours</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
                
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">⏰</span>
                        <span class="item-title">Contrats en expiration</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
                
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">🔚</span>
                        <span class="item-title">Contrats résiliés</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
                
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">🏠</span>
                        <span class="item-title">Appartements occupés</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
                
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">🆓</span>
                        <span class="item-title">Appartements libres</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
                
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">📈</span>
                        <span class="item-title">Suivi des contrats</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
                
                <div class="reporting-item">
                    <div class="item-text">
                        <span class="item-icon">💰</span>
                        <span class="item-title">Historique des versements</span>
                    </div>
                    <button class="action-btn">Ouvrir</button>
                </div>
            </div>
        </div>
    </div>

    <script src="reporting.js"></script>
</body>
</html>