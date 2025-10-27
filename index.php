<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Utilisateur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-container">
        <div class="login-box">
            <div class="avatar">
                <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="Icône utilisateur">
            </div>
            <h2>Connexion Utilisateur</h2>
            
            <form action="backend/connexion.php" method="post">
                <div class="form-group">
                    <label for="user_id">Adresse E-Mail</label>
                    <div class="input-container">
                        <input type="text" id="user_id" name="user_id" placeholder="Entrez votre adresse mail" required>
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <div class="input-container">
                        <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                
                <button type="submit" class="btn">SE CONNECTER</button>
                
                <div class="options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember">
                        <label for="remember">Se souvenir de moi</label>
                    </div>
                    <a href="#" class="forgot">Mot de passe oublié?</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>