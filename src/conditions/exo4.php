<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions</title>
</head>

<body>
    <h1>Conditions</h1>
    <h2>Exercice 4</h2>

    <?php

    $magnitude = 2;

    switch ($magnitude) {

        case 1:
            $result = "Micro-séisme impossible à ressentir.";
            break;
        case 2:
            $result = "Ne cause pas de dégats mais commence à pouvoir être légèrement ressenti.";
            break;
        case 3:
            $result = "Séisme capable de faire bouger des objets mais ne causant généralement pas de dégâts.";
            break;
        default:
            $result = "Veuillez saisir un nombre entre 1 et 3";
    }

    echo $result;

    ?>

</body>