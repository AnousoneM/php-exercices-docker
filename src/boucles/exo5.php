<?php
$month = "Février";
$totalDays = 28;
$specialDay = 14;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Les Boucles - PHP</title>
    <link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.css">

    <style>
        .calendar-template {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }

        .dimanche {
            background-color: grey;
            color: white;
        }

        .special {
            padding: 0 3px;
            background-color: #077080;
            border-radius: 2px;
        }

        .day {
            background-color: salmon;
        }
    </style>

</head>

<body>
    <h1 class="text-center">CALENDRIER</h1>

    <h2 class="text-center"><?= $month ?></h2>

    <div class="col-8 mx-auto">

        <div class="calendar-template">

            <div class="border p-2 day">L</div>
            <div class="border p-2 day">M</div>
            <div class="border p-2 day">M</div>
            <div class="border p-2 day">J</div>
            <div class="border p-2 day">V</div>
            <div class="border p-2 day">S</div>
            <div class="border p-2 day">D</div>

            <?php for ($i = 1; $i <= $totalDays; $i++) { ?>

                <div class="border p-2 <?= ($i % 7 == 0 || $i % 7 == 6) ? "dimanche" : "" ?>">
                    <span class="<?= $i == $specialDay ? "special" : "" ?>"><?= $i ?><span>
                </div>

            <?php } ?>

        </div>
    </div>



</body>

</html>