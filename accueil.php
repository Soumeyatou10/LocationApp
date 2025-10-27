<?php 
    include('backend/security/secure.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Accueil</title>
    <link rel="stylesheet" href="accueil.css">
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
            <h1 class="welcome-text">BIENVENUE CHEZ SCHIROGERSOFT</h1>
            <p class="subtitle">Tableau de bord principal</p>
        </div>
        
        <div class="main-banner">
            <div class="banner-img">
                <div class="banner-overlay">
                    <h2>Gérez votre entreprise efficacement</h2>
                    <p>Solutions complètes pour votre gestion d'entreprise</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-section">
            <div class="dashboard-card">
                <h2 class="card-title">ÉTATS DU SUIVI</h2>
                <div class="card-content">
                    <div class="card-icon">📈</div>
                    <p>Consultez les états de suivi de vos activités</p>
                    <form action="services/serviceetat.php" method="post">
                        <input type="submit" class="card-link" value="Cliquez-ici" name="okEtat">
                    </form>
                </div>
            </div>
            
            <div class="dashboard-card">
                <h2 class="card-title">ÉTATS FINANCIERS</h2>
                <div class="card-content">
                    <div class="card-icon">💰</div>
                    <p>Accédez à vos états financiers détaillés</p>
                    <input type="submit" class="card-link" value="Cliquez-ici" name="okFinance">
                </div>
            </div>
        </div>
    </div>

    <script src="accueil.js"></script>
    <script>
        function confirmerDette() {
            if (confirm("La dette a t'elle réellement réglé ?")) {
                return true;
            }else{
                return false;
            }
        }
    </script>
</body>
</html>