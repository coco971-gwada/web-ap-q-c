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

if (isset($_GET['pseudo'])) {
    $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
    $message = 'Pseudo demandé : ' . $pseudoJoueur;
} else {
    $message = 'Aucun pseudo demandé pour le moment.';
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Exercice</title>
    <?php
    if (isset($_GET['pseudo'])) {
        $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
        $message = 'Pseudo demandé : ' . $pseudoJoueur;
    } else {
        $message = 'Aucun pseudo demandé pour le moment.';
    }

    $titrePage = 'Fiche joueur';
    include 'entete.php';
    ?>
    <h1>Fiche du joueur</h1>
    <p><?php echo $message; ?></p>
    <?php include 'pied.php'; ?>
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
    <h1>Compétition e-sport</h1>
    <p><?php echo $message; ?></p>
    <ul>
        <li><a href="fiche-joueur.php?pseudo=Nyx">Nyx</a></li>
        <li><a href="fiche-joueur.php?pseudo=Ashen">Ashen</a></li>
        <li><a href="fiche-joueur.php?pseudo=Serpent">Serpent</a></li>
    </ul>
</body>

</html>
