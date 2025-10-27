<?php 
    session_start();

    if(!isset($_SESSION['connecte']) || $_SESSION['connecte']!==true){
        session_start();
        session_unset();
        session_destroy();
        header("location:../index.php");
        exit();
    }
    if(!isset($_SESSION['role']) || $_SESSION['role']!=="Administrateur"){
        
        header("location:../accueil.php");
        exit();
    }
    function connect(){
        $host = 'localhost';
        $user = 'root';
        $pwd = '';
        $dbname = 'bail';
        //Etablissons la connexion à la bd
        $conn = mysqli_connect($host,$user,$pwd,$dbname);
        if(!$conn){
            echo ('Connexion impossible à la base de données : '.mysqli_connect_error($conn));
        }
        return $conn;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etat du suivi</title>
    <style>
        body{
            background-color: whitesmoke;
        }
        .co{
            background-color: white;
            width: 30%;
            padding: 10px;
            margin-left: 35%;
            margin-right: 35%;
            margin-top: 1.5%;
            border-radius: 10px;
            align-items: center;
            justify-content: center;
            box-shadow: 0px 6px 12px rgb(48, 47, 47);
        }
        .lib{
            font-weight: bold;
            font-size: 18px;
        }
        .libe{
            font-weight: bold;
            font-size: 16px;
            color: rgb(61, 95, 9);
        }
        #nomVille{
            width: 90%;
            height: 50px;
            border-radius: 25px;
            margin-top: 15px;
            margin-bottom: 10px;
            margin-left: 5%;
            font-weight: bold;
        }
        #nameville{
            width: 90%;
            height: 50px;
            border-radius: 25px;
            margin-top: 15px;
            margin-bottom: 10px;
            margin-left: 5%;
            background-color: rgb(61, 95, 9);
            color: white;
            font-weight: bold;
            font-size: 18px;
            transition: transform 0.2 ease, box-shadow 0.2 ease;
        }
        #nameville.elevated{
            transform: translateY(-7px);
            box-shadow: 0px 6px 18px rgb(154, 221, 54);
        }
        .data{
            width: 30%;
            height: max-content;
            background-color: rgb(154, 221, 54,0.8);
            margin-bottom: 0.5%;
            border-radius: 10px;
            box-shadow: 0px 2px 4px rgb(199, 199, 199);
            padding: 10px;
        }
        .relativeinfos{
            align-items: center;
            justify-content: space-around;
            display: flex;
            background-color: white;
            width: 96%;
            padding: 10px;
            height: max-content;
            margin-left: 1.5%;
            margin-top: 3%;
            border-radius: 10px;
            box-shadow: 0px 6px 12px rgb(48, 47, 47);
        }
        #nbA{
            font-weight: bold;
            color: green;
            font-size: 30px;
        }
        #nbI{
            font-weight: bold;
            color: green;
            font-size: 30px;
        }
        #nbL{
            font-weight: bold;
            color: green;
            font-size: 30px;
        }
       
    </style>
</head>
<body>
    <div class="co">
        <label class="lib">Selectionnez une ville</label>
        <br>
        <div id="co-form">
                <select name="nomVille" id="nomVille" onchange = "chargerInfosVille()">
                    <option value="not">Selectionnez une ville</option>
                    <option value="Douala">Douala</option>
                    <option value="Foumban">Foumban</option>
                    <option value="Yaounde">Yaounde</option>
                </select>  
        </div>
    </div>
    <div class="relativeinfos">
        <div class="data">
            <label class="libe">Nombres d'appartements libre</label>
            <br>
            <label id="nbA">/</label>
            <br>
        </div>
        <div class="data">
            <label class="libe">Nombres d'immeubles</label>
            <br>
            <label id="nbI">/</label>
            <br>    
        </div>
        <div class="data">
            <label class="libe">Nombres total de locataire</label>
            <br>
            <label id="nbL">/</label>
            <br>    
        </div>
    </div>
    <script>
        function chargerInfosVille() {
            //let ville = document.getElementById('nomVille').value;
            document.getElementById('nomVille').addEventListener('change',(e)=>{
                let ville = e.target.value;
                let nbA = document.getElementById('nbA');
                let nbI = document.getElementById('nbI');
                let nbL = document.getElementById('nbL');
                if (ville === 'not') {
                    nbA.innerHTML = `/`;
                    nbI.innerHTML = `/`;
                    nbL.innerHTML = `/`;
                    
                }else{
                    fetch('../backend/activite.php',{
                        method:'POST',
                        headers:{
                            'Content-Type':'application/x-www-form-urlencoded',
                        },
                        body:'ville='+encodeURIComponent(ville)
                    }).then(
                        response =>response.json()
                    ).then(
                        data => {
                            nbA.textContent = data.appartements,
                            nbI.textContent = data.immeuble,
                            nbL.textContent = data.locataire
                        }
                    );
                }
                });
        }
    
    </script>

</body>
</html>