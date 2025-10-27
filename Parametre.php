<?php 
    include('backend/security/secure.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Paramètre</title>
    <link rel="stylesheet" href="parametre.css">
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
            <h1 class="welcome-text">PARAMÈTRE</h1>
            <p class="subtitle">Tableau de bord - Module Paramètre</p>
        </div>
        
        <div class="parametre-container">
            <!-- Section À PROPOS -->
            <div class="about-section">
                <div class="about-card">
                    <h2 class="about-title">À PROPOS</h2>
                    <div class="about-content">
                        <p>Ce logiciel répond à un des besoins exprimés par la direction générale en vue d'optimiser la gestion immobilière en facilitant le suivi des contrats et les relances des locataires.</p>
                        <p>Le logiciel étant encore en construction, toutes les remarques et suggestions dans l'optique d'en corriger les insuffisances et/ou les défaillances sont attendues à l'adresse ci-dessous.</p>
                        <div class="contact-info">
                            <strong>Contact :</strong> support@schirogersoft.com
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sections inférieures -->
            <div class="bottom-sections">
                <!-- Section COMPTE ADMIN -->
                <div class="admin-section">
                    <div class="feature-card">
                        <div class="feature-icon">👤</div>
                        <h3 class="feature-title">COMPTE ADMIN</h3>
                        <p class="feature-description">Gestion du compte administrateur et des paramètres système</p>
                        <button class="feature-btn">ACCÉDER</button>
                    </div>
                </div>
                
                <!-- Section JOURNAL D'UTILISATION -->
                <div class="journal-section">
                    <div class="feature-card">
                        <div class="feature-icon">📋</div>
                        <h3 class="feature-title">JOURNAL D'UTILISATION</h3>
                        <p class="feature-description">Consultation des logs et historique des activités</p>
                        <button class="feature-btn">ACCÉDER</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="parametre.js"></script>
</body>
</html>