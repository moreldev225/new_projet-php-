<?php

$serveur = "localhost";
$login = "root";
$pass = "root";

try {
    $connexion = new PDO(
        "mysql:host=$serveur;dbname=projet;charset=utf8", $login, $pass );
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}

 catch (PDOException $e) {
    echo 'Erreur : ' . $e->getMessage();
    exit;
}

if (isset($_POST["inscription"])) {

    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $pseudo = trim($_POST["pseudo"]);
    $email = trim($_POST["email"]);
    $mdp = trim($_POST["mdp"]);

   

    // Vérification si l'email existe
    $check = $connexion->prepare("SELECT id FROM inscrit WHERE email = :email");
    $check->execute(['email' => $email]);

    if ($check->rowCount() > 0) {
        include 'echoz.php'; // email existe déjà
        exit;
    }

    // Hash du mot de passe
    $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

    // Insertion
    $requete = $connexion->prepare(
        "INSERT INTO inscrit (nom, prenom, pseudo, email, mdp)
         VALUES (:nom, :prenom, :pseudo, :email, :mdp)"
    );

    $requete->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'pseudo' => $pseudo,
        'email' => $email,
        'mdp' => $mdp_hash
    ]);

    include 'echoa.php'; // inscription validée
}
?>
