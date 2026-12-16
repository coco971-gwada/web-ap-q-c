<?php
define('DOSSIER_LOGOS', '../../assets/images/logos/');

try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}
                    
$equipes = $pdo->query('SELECT nom, logo FROM equipe ORDER BY nom')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des équipes et de leurs logos</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>
    <h1>Équipes</h1>
    <ul>
        <?php foreach ($equipes as $equipe) : ?>
            <li>
                <?php echo htmlspecialchars($equipe['nom']); ?>
                <img
                    src="<?php echo DOSSIER_LOGOS . htmlspecialchars($equipe['logo'] ?? ''); ?>"
                    alt="Logo de <?php echo htmlspecialchars($equipe['nom']); ?>"
                    class="logo-equipe">
            </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>
