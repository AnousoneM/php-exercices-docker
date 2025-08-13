<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conditions</title>
</head>

<body>
    <h1>Conditions</h1>
    <h2>Exercice 5</h2>

    <?php
    $myNumber = 108;

    if($myNumber & 1 ){
        echo $myNumber . ' : Impair !!';
    } else {
        echo $myNumber . ' : Pair !';
    }
 
    ?>

</body>