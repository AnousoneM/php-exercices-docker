<?php
$user = [
    'nom' => 'TORIYAMA',
    'prenom' => 'Akira',
    'age' => 56,
    'ville' => 'Tokyo',
    'hobbies' => ['lecture', 'jeux videos', 'musique']
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les Tableaux</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.css">
</head>

<body>

    <?php

    // 1 - Créer un tableau associatif
    var_dump($user);
    echo '<hr>';

    // 2 - Ajouter une profession
    $user['profession'] = 'mangaka';
    var_dump($user);
    echo '<hr>';

    // 3 - Changer la ville
    $user['ville'] = 'Paris';
    var_dump($user);
    echo '<hr>';

    // 4 - Ajouter un nouvel hobby
    array_push($user['hobbies'], 'basket');
    // $user['hobbies'][] = 'basket';
    var_dump($user);
    echo '<hr>';

    // 5 - Supprimer la clé age
    unset($user['age']);
    var_dump($user);
    echo '<hr>';

    // 6 - Rechercher si la clé profession existe, si oui on l'affiche dans un message, sinon on indique pas de profession
    if (array_key_exists('profession', $user)) {
        echo "La personne exerce la profession de " . $user['profession'];
    } else {
        echo "la personne n’a pas de profession";
    }
    echo '<hr>';
    ?>

    <!-- 7 - Afficher toutes les infos du user -->
    <p class="h1">Informations V1 :</p>
    <ul>
        <?php foreach ($user as $key => $value) {
            if (is_array($value)) { ?>
                <li><b><?= $key ?> : </b><?= implode(', ', $value) ?></li>
            <?php } else { ?>
                <li><b><?= $key ?> : </b><?= $value ?></li>
        <?php }
        } ?>
    </ul>

    <hr>

    <!-- 8 - Afficher toutes les infos du user : hobbies rangés par ordre alphabétique -->
    <p class="h1">Informations V2 :</p>
    <ul>
        <?php foreach ($user as $key => $value) {
            if (is_array($value)) {
                sort($value) ?>
                <li><b><?= $key ?> : </b><?= implode(' / ', $value) ?></li>
            <?php } else { ?>
                <li><b><?= $key ?> : </b><?= $value ?></li>
        <?php }
        } ?>
    </ul>

    <?php

    // - Compter toutes les valeurs du tableau
    var_dump($user);
    $total = count($user, COUNT_RECURSIVE);
    foreach ($user as $value) {
        if (is_array($value)) {
            $total--;
        }
    }
    var_dump($total);

    ?>

</body>

</html>