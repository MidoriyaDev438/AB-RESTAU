<?php
require_once "config/database.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nom = htmlspecialchars($_POST["nom"]);
    $prix = $_POST["prix"];

    $image = $_FILES["image"];

    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
 
    $nomImage = time() . "_" . basename($_FILES["image"]["name"]);

    $destination = $uploadDir . $nomImage;
    move_uploaded_file(
        $image["tmp_name"],
        $destination
    );

    if(move_uploaded_file($_FILES["image"]["tmp_name"], $destination)){
        echo "Image enregistrée avec succès";
    }else{
        echo "Erreur lors de l'upload";
    }

    $sql = "INSERT INTO menus (nom, prix, image) VALUES (:nom, :prix, :image)";
    $requete = $pdo->prepare($sql);

    $requete->execute([
        "nom" => $nom,
        "prix" => $prix,
        "image" => $destination
    ]);

    header("Location: dashboard.php");
    exit();
}
?>