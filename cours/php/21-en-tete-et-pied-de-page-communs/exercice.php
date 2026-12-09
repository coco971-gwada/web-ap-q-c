<?php
if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $messageAccueil = '<p>Bienvenue, ' . $pseudoSaisi . ' !</p>';
} else if (isset($_POST['equipe']) && !empty($_POST['equipe'])) {
    $equipeSaisi = htmlspecialchars($_POST['equipe']);
    $messageAccueil = '<p>Voici l\'équipe , ' . $equipeSaisi . ' !</p>';
} else {
    $messageAccueil = '';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Exercice</title>
</head>

<body>
    <h1>Rejoindre la compétition</h1>
    <?php echo $messageAccueil; ?>
    <form method="post" action="exercice.php">
        <label for="pseudo">Choisir un pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" required>
        <button type="submit">Valider</button>
    </form>
    <form method="post" action="exercice.php">
        <label for="equipe">Choisir une equipe :</label>
        <input type="text" id="equipe" name="equipe" required>
        <button type="submit">Valider</button>
    </form>
</body>

</html>
