<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boucles</title>
</head>

<body>
    <h1>Les boucles</h1>
    <h2>Exercice 2</h2>

    <h3>while + structure html</h3>

    <ol>
        <?php
        $nb = 1;
        while ($nb < 14) { ?>
            <li>février</li>
        <?php
            $nb++;
        } ?>
        <li>février : <b>St Valentin</b></li>
    </ol>

</body>

</html>