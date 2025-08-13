<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boucles</title>
</head>

<body>

    <h1>Les boucles</h1>
    <h2>Exercice 1</h2>

    <h3>while</h3>

    <?php

    $nb = 1;

    while ($nb <= 20) {
        echo $nb . " / ";
        $nb++;
    }

    echo '<hr>';

    $nombre = 10;

    while ($nombre >= 0) {
        echo $nombre . " | ";
        $nombre--;
    }


    ?>

</body>

</html>