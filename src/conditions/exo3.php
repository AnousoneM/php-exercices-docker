<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions</title>
</head>

<body>
    <h1>Conditions</h1>
    <h2>Exercice 3</h2>

    <?php

    $gender = "femme";
    $age = 19;

    if ($gender == "homme" && $age >= 18) {
        $message = "Vous êtes un homme majeur";
    } elseif ($gender == "homme" && $age < 18) {
        $message = "Vous êtes un homme mineur";
    } elseif ($gender == "femme" && $age >= 18) {
        $message = "Vous êtes une femme majeure";
    } else {
        $message = "Vous êtes une femme mineure";
    }

    echo $message;

    ?>

</body>