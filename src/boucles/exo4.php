<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boucles</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.css">
</head>

<body>
    <h1>Les boucles</h1>
    <h2>Exercice 4</h2>

    <h3>for + structure html + Bootstrap</h3>

    <div class="row justify-content-center py-3 bg-dark">

        <?php for ($i = 100; $i >= 0; $i -= 25) { ?>
            <div class="col-2 rounded border m-2 text-center py-2 bg-primary text-white opacity-<?= $i ?>"><?= $i ?> %</div>
        <?php } ?>

    </div>



</body>

</html>