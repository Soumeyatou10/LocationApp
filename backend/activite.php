<?php
    header('Content-Type:application/json');
    $ville = $_POST['ville'];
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
    $conn = connect();
    $sql = "SELECT COUNT(*) AS nbI FROM immeubles WHERE immeubles.nomVille = '$ville';";
    $resnumImmeuble = mysqli_query($conn,$sql);
    $nbItab = mysqli_fetch_assoc($resnumImmeuble);
    $nbI = $nbItab['nbI'];

    $sql2 = "SELECT COUNT(*) as nbA FROM appartements,immeubles WHERE appartements.id_IM = immeubles.id_IM AND immeubles.nomVille = '$ville' AND appartements.etat = 'libre';";
    $resnbappart = mysqli_query($conn,$sql2);
    $nbAtab = mysqli_fetch_assoc($resnbappart);
    $nbA = $nbAtab['nbA'];

    $sql3 = "SELECT COUNT(*) AS nbLoc FROM locataires,immeubles,appartements,contrats
            WHERE immeubles.id_IM=appartements.id_IM AND
            contrats.idAppart=appartements.idAppart AND
            locataires.cnilocataire=contrats.cnilocataire AND 
            immeubles.nomVille = 'Douala';";
    $resLocataire = mysqli_query($conn,$sql3);
    $nblocTab = mysqli_fetch_assoc($resLocataire);
    $nbLoc = $nblocTab['nbLoc'];

    mysqli_close($conn);
    $data = [
        "appartements" => $nbA,
        "immeuble" => $nbI,
        "locataire" =>$nbLoc,
    ];
    echo json_encode($data);
?>