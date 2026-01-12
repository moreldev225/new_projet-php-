<?php
$serveur ="localhost";
$login= "root";
$pass = "root";

$error_msg = "";

try {
    $connexion = new PDO("mysql:host=$serveur;dbname=projet;charset=utf8", $login, $pass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $email = trim($_POST["email"]);
    $mdp = trim($_POST["mdp"]);

    if ($email != "" && $mdp != "") {

      $token = bin2hex(random_bytes(32));
        // Sécuriser la requête
        $requete = $connexion->prepare(
            "SELECT * FROM inscrit WHERE email = :email AND mdp = :mdp"
        );

        $requete->execute( 
            array(
                ':email' => $email,
                ':mdp' => $mdp

            )
        );
        $connexion->exec("UPDATE inscrit SET token ='$token' WHERE email ='$email' AND mdp = '$mdp'  ");
        
        $reponse = $requete->fetch(PDO::FETCH_ASSOC);

        if ($reponse) {
          echo 'vous etres connecté !';
        } else { 
            $error_msg = "Email ou mot de passe incorrect.";
        }
    }
   
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>page de connexion</title>
    <link rel="stylesheet" href="connexion.css ">
</head>
<body>

<form action="" method="POST">

<div class="nav" >

<h1 class="haut"> connexion</h1>
<div class="box" >
    <label for="email">entrez votre email</label>
    <input type="email" name="email" id="email" placeholder="votre email" required><br>
    
    <label for="mdp">entrez votre mot de passe</label>
    <input type="password" name="mdp" id="mdp" placeholder="votre mot de passe" required><br>

     <label for=""><div class="remenber-forgot"><input type="checkbox" name="" id=""> se souvenir de moi   </label>
     <a href="#">Mot de passe oublié ?</a>
     </div>

    <div class="btn">
    <input type="submit" value="Se connecter" name="Se connecter"> </div>

    <div class="compte"><p>Pas de compte  <a href="inscription">s'inscrire</a></p></div>
</div>
    <?php if ($error_msg != ""): ?>
        <p style="color:red;"><?php echo $error_msg; ?></p>
    <?php endif; ?>

</div>
</form>

</body>
</html>
