<?php 
    include('backend/security/secure.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Structure</title>
    <link rel="stylesheet" href="structure.css">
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
        <!-- Même en-tête que la page Location -->
        <div class="header">
            <h1 class="welcome-text">STRUCTURE ORGANISATIONNELLE</h1>
            <p class="subtitle">Tableau de bord - Module Structure</p>
        </div>
        
        <div class="structure-container">
            
            <div class="diagram-flow">
                <!-- Niveau 1 -->
                <div class="level">
                    <div class="node-trio">
                        <div class="node">
                            <span class="node-icon">🏙️</span>
                            <div class="node-title">GESTION DES VILLES</div>
                            <div class="node-content">Organisation des zones urbaines</div>
                            <button class="node-btn">Accéder</button>
                        </div>
                        <div class="node">
                            <span class="node-icon">🏘️</span>
                            <div class="node-title">GESTION DES QUARTIERS</div>
                            <div class="node-content">Administration des secteurs</div>
                            <button class="node-btn">Accéder</button>
                        </div>
                        <div class="node">
                            <span class="node-icon">🏢</span>
                            <div class="node-title">GESTION DES IMMEUBLES</div>
                            <div class="node-content">Supervision des bâtiments</div>
                            <button class="node-btn">Accéder</button>
                        </div>
                    </div>
                </div>
                
                <!-- Niveau 2 -->
                <div class="level">
                    <div class="node-trio">
                        <div class="node">
                            <span class="node-icon">🏠</span>
                            <div class="node-title">GESTION DES APPARTEMENTS</div>
                            <div class="node-content">Administration des unités</div>
                            <button class="node-btn">Accéder</button>
                        </div>
                        <div class="node">
                            <span class="node-icon">👥</span>
                            <div class="node-title">GESTION DES REPRÉSENTANTS</div>
                            <div class="node-content">Coordination des responsables</div>
                            <button class="node-btn">Accéder</button>
                        </div>
                        <div class="node">
                            <span class="node-icon">👨‍👩‍👧‍👦</span>
                            <div class="node-title">GESTION DES LOCATAIRES</div>
                            <div class="node-content">Administration des résidents</div>
                            <button class="node-btn">Accéder</button>
                        </div>
                    </div>
                </div>
                
                <!-- Niveau 3 -->
                <div class="level">
                    <div class="node-single">
                        <div class="node">
                            <span class="node-icon">📋</span>
                            <div class="node-title">AUTRES QUESTIONNAIRES</div>
                            <div class="node-content">Évaluations complémentaires</div>
                            <button class="node-btn">Accéder</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="structure.js"></script>
</body>
</html>