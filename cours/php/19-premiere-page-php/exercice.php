<?php
// Fourni : informations sur un joueur de l'équipe Blue Horizon
$prenomJoueur = "Quill";
$scoreSaison = 1870;
$nombreDeMatchs = 12;
$scoreMoyen = $scoreSaison / $nombreDeMatchs;

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Compétition e-sport</title>
</head>
<body>
  <h1>Score du joueur</h1>
  <p>Pseudo : <?php echo $prenomJoueur; ?></p>
  <p>Score de la saison : <?php echo $scoreSaison; ?></p>
  <p>Nombre de matchs : <?php echo $nombreDeMatchs; ?></p>
  <p>Score moyen : <?php echo $scoreMoyen; ?></p>
  <?php
  if ($scoreSaison > 3000) {
    echo "<p> Saison au-dessus de la moyenne </p>";
  }
  else {
    echo "<p> Saison en-dessous de la moyenne </p>";
  }
  ?>
</body>
</html>
