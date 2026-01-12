
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>inscription</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <form action="traite.php" method="POST">

    <div class="nav">
      <h1 class="heading">INSCRIPTION</h1>

      <div class="box">
        <label for="nom">Entrez votre nom</label>
        <input type="text" name="nom" id="nom" placeholder="votre nom" required>

        <label for="prenom">Entrez votre prenom</label>
        <input type="text" name="prenom" id="prenom" placeholder="votre prenom" required>

        <label for="pseudo">Entrez votre pseudo</label>
        <input type="text" name="pseudo" id="pseudo" placeholder="votre pseudo" required>

        <label for="email">Entrez votre email</label>
        <input type="email" name="email" id="email" placeholder="votre email" required>

        <label for="mdp">Entrez votre mot de passe</label>
        <input type="password" name="mdp" id="mdp" placeholder="votre password" required>
      </div>

      <div class="btn"><input type="submit" name="inscription" value="inscription"></div>
      <div class="compte"><p>j'ai déjà un compte <a href="connexion.php">Connexion</a></p></div>
    </div>

  </form>

  

</body>
</html>
