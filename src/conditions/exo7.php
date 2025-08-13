<?php

$show = false;

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Conditions</title>

</head>

<body>
    <h1>Conditions</h1>
    <h2>Exercice 7</h2>

    <?php if ($show == true) { ?>

        <div class="container">
            <div id="bloc">
                <p>Je suis le bloc visible</p>
            </div>
        </div>

    <?php } else { ?>

        <div class="container">
            <p>Le bloc est caché</p>
        </div>

    <?php } ?>

</body>