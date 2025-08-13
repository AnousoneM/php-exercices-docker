<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3</title>
</head>
<body>
    <h1>Exercice 3</h1>

<?php

    $myString = 'Hello World';
    $myInt = 85;
    $myFloat = 3.14;
    $myBoolean = false;

    echo 'valeur : ' . $myString . '<br>';
    echo 'type : ' . gettype($myString);
    echo '<br>';
    echo 'valeur : ' . $myInt . '<br>';
    echo 'type : ' . gettype($myInt);
    echo '<br>';
    echo 'valeur : ' . $myFloat . '<br>';
    echo 'type : ' . gettype($myFloat);
    echo '<br>';
    echo 'valeur : ' . $myBoolean . '<br>';
    echo 'type : ' . gettype($myBoolean);

    var_dump($myString);
    var_dump($myInt);
    var_dump($myFloat);
    var_dump($myBoolean);


?>
    
</body>
</html>