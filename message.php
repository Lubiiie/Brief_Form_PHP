<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des messages</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<div class="container">
    <?php
    $fichier = "messages.txt";

    if (file_exists($fichier) && filesize($fichier) > 0) {
        $Message = file($fichier, FILE_IGNORE_NEW_LINES);

        echo "<ul>";
        foreach ($Message as $ligne) {
            $infos = explode(" | ", $ligne);

            if (count($infos) >= 3) {
                echo "<li>";
                echo "<strong>" . htmlspecialchars($infos[0]) . "</strong> (" . htmlspecialchars($infos[1]) . ")<br>";
                echo "<em>" . htmlspecialchars($infos[2]) . "</em>";
                echo "</li>";
            }
        }
        echo "</ul>";
    } else {
        echo "<p>Aucun message enregistré.</p>";
    }
    ?>
    <br>
    <a href="index.php">Retour au formulaire</a>
</div>
</body>
</html>