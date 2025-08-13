<?php
    require_once 'assets/products.php';
    var_dump($produits);
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3</title>
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.css">
</head>

<body>
    <h1>Exercice 3</h1>

    <?php
    $fmt = new NumberFormatter('fr_FR', NumberFormatter::CURRENCY);
    echo $fmt->formatCurrency($produits[0]["prix"], "EUR") . "\n";
    ?>
</body>

</html>