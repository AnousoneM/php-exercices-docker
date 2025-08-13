<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boucles</title>
</head>

<body>
    <h1>Les boucles</h1>
    <h2>Exercice 3</h2>

    <h3>for</h3>

    <?php

    for ($i = 2000; $i <= 2025; $i++) {
        echo $i . ' / ';
    }

    echo '<hr>';

    for ($i = 100; $i >= 0; $i--) {
        echo $i . ' | ';
    }

    echo '<hr>';

        for ($i = 1; $i <= 99; $i+=2) {
        echo $i . ' / ';
    }

    ?>

</body>

</html>