<?php
    session_start();
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $host = 'localhost';
        $user = 'root';
        $pwd = '';
        $dbname = 'bail';
        //Etablissons la connexion à la bd
        $conn = mysqli_connect($host,$user,$pwd,$dbname);
        if(!$conn){
            echo ('Connexion impossible à la base de données : '.mysqli_connect_error($conn));
        }else {
            //recuperons les saisies de l'utilisateur
            $mail = $_POST['user_id'];
            $pwd = $_POST['password'];
            //Evitons les injections sql
            $mail = mysqli_real_escape_string($conn,$mail);
            $pwd = mysqli_real_escape_string($conn,$pwd);
            //Requete de verification de l'exixtence de l'utilisateur dans la bd
            $sql = "SELECT * FROM users WHERE mail='".$mail."' AND pwd='".$pwd."'";
            $res = mysqli_query($conn,$sql);
            //verifions le resultat de la recherche
            if(mysqli_num_rows($res)>0){
                $user = mysqli_fetch_assoc($res);
                if($user['etat']==='active'){
                    $_SESSION['mail'] = $user['mail'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['tel'] = $user['tel'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['etat'] = $user['etat'];
                    $_SESSION['connecte'] = true;
                    header("location:../accueil.php");
                    exit();
                }else {
                    echo '<script>
                        alert("Vous n\'avez plus les droits d\'utilisation de cette application");
                        window.location.href = "../index.php";
                    </script>';
                }
            }else {
                echo '<script>
                        alert("Cet utilisateur n\'existe pas la base de données");
                        window.location.href = "../index.php";
                    </script>';
            }
        }
    }
?>