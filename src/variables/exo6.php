<?php

$gameName = "Call Of Duty";
$gameDescription = "Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aliquam, minima.";
$gameUrl = "https://fakeLink.fr";
$gameImg = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQBYd_cGSBSCyyKV8uzXvNLE-s2LzpRUC-w4A&s";

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 6</title>
    <!-- Compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body>
    <div class="row">

        <div class="col m3 offset-m4">

            <div class="card">
                <div class="card-image waves-effect waves-block waves-light">
                    <img class="activator" src="<?php echo $gameImg ?>">
                </div>
                <div class="card-content">
                    <span class="card-title activator grey-text text-darken-4"><?= $gameName ?><i class="material-icons right">more_vert</i></span>
                    <p><a href="<?= $gameName ?>">Lien vers le jeu</a></p>
                </div>
                <div class="card-reveal">
                    <span class="card-title grey-text text-darken-4"><?= $gameName ?><i class="material-icons right">close</i></span>
                    <p><?= $gameDescription ?></p>
                </div>
            </div>

        </div>

    </div>

    <!-- Compiled and minified JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>

</html>