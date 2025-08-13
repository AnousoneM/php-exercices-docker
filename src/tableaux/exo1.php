<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LES VARIABLES</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.css">
</head>

<body>

    <div class="container">

        <body>

            <h1>Les Tableaux</h1>
            <h2>Exercice 1</h2>

            <?php
            // 1 creation
            // ---------------------------------------
            $prenoms = ["Alice", "Bob", "Charlie", "David", "Emma"];
            var_dump($prenoms);

            // 2 - ajout fin
            // ---------------------------------------
            array_push($prenoms, "Gérard");
            $prenoms[] = "Janna";
            var_dump($prenoms);

            // 3 - ajout début
            // ---------------------------------------
            array_unshift($prenoms, "Sakura");
            var_dump($prenoms);

            // 4 - supprimer un prénom dans le tableau
            // ---------------------------------------

            // Méthode 1
            // on souhaite supprimer 'Bob' en index 2
            // array_splice($prenoms, 2, 1);

            // Méthode 2
            // on souhaite supprimer 'Bob', on cherche son index à l'aide de array_search
            array_splice($prenoms, array_search("Bob", $prenoms), 1);

            // attention, avec un unset() nous perdons la cohérence de l'indexation
            // unset($prenoms[2]);

            var_dump($prenoms);

            // 5 - afficher tous les éléménts du tableau
            // -----------------------------------------

            // boucle for en utilisant les index
            // for ($i = 0; $i < count($prenoms); $i++){
            //     echo $prenoms[$i] . ' / ';
            // }

            // boucle forEach
            foreach($prenoms as $value){
                echo $value . ' / ';
            }

            // 6 - Afficher le nombre total de valeurs dans un tableau
            // -------------------------------------------------------
            echo "<br>";
            echo "Il y a : " . count($prenoms) . " prénom(s)";

            // 

            ?>



        </body>

</html>