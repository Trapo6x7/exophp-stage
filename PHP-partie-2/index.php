<?php

// EXERCICE 1

echo "EXERCICE 1 : <br>";

$age = 14;

if ($age >= 18) {
    echo "Vous êtes majeur ";
} else {
    echo "Vous êtes mineur ";
}

// EXERCICE 2

echo "<br>";
echo "<br>";
echo "EXERCICE 2";
echo "<br>";

$isEasy = true;

if ($isEasy) {
    echo "C'est facile!!";
} else {
    echo "C'est difficile!!";
}

// Bonus

echo "<br>";
echo "<br>";
echo "Version bonus";
echo "<br>";

echo $isEasy ? "C'est facile!!" : "C'est difficile";


// Exercice 3
echo "<br>";
echo "<br>";
echo "Exercice 3";
echo "<br>";

$age = 16;
$genre = "femme";

if ($genre == "homme") {
    echo "vous etes un homme ";
} else {
    echo "vous etes une femme ";
}
if ($age < 18) {
    echo "vous etes mineur";
} else {
    echo "vous etes majeur";
}



// Exo 4


$magnitude = 7;


// Exercice 6
echo "<br>";
echo "<br>";
echo "Exercice 5";
echo "<br>";

//echo ($age >= 18) ? 'Tu es majeur' : 'Tu n\'es pas majeur';
$result;

if($age >= 18) {
    $result =  "Tu es majeur";
}else {
    $result =  'Tu n\'es pas majeur';
};

// Exercice 5
echo "<br>";
echo "<br>";
echo "Exercice 5";
echo "<br>";

$gender = "Homme";

echo ($gender != 'Homme') ? 'C\'est une développeuse !!!' : 'C\'est un développeur !!!';

$result2;

if($gender != 'Homme') {
    $result2 =  'C\'est une développeuse !!!';
}else {
    $result2 =  'C\'est un développeur !!!';
};

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <div class="Exo4">
        <h2>
            Exo 4
        </h2>
        <p>
            <?php
            switch ($magnitude) {
                case 1:
                    echo "	Micro-séisme impossible à ressentir.";
                    break;
                case 2:
                    echo " Micro-séisme impossible à ressentir mais enregistrable par les sismomètres.";
                    break;
                case 3:
                    echo " Ne cause pas de dégats mais commence à pouvoir être légèrement ressenti.";
                    break;
                case 4:
                    echo " Séisme capable de faire bouger des objets mais ne causant généralement pas de dégats.";
                    break;
                case 5:
                    echo " 	Séisme capable d'engendrer des dégats importants sur de vieux bâtiments ou bien des bâtiments présentants des défauts de construction. Peu de dégats sur des bâtiments modernes.";
                    break;
                case 6:
                    echo " Fort séisme capable d'engendrer des destructions majeures sur une large distance (180 km) autour de l'épicentre.";
                    break;
                case 7:
                    echo " Séisme capable de destructions majeures à modérées sur une très large zone en fonction de la distance.";
                    break;
                case 8:
                    echo " Séisme capable de destructions majeures sur une très large zone de plusieurs centaines de kilomètres.";
                    break;
                case 9:
                    echo " Séisme capable de tout détruire sur une très vaste zone.";
                    break;
            }
            ?>
        </p>
    </div>
    <div class="Exo6">
        <h2>
            Exo 6
            </h2>
            <p>
            <?= // print the result 
            $result;
            ?>
        </p>
    </div>

    <div class="Exo5">
        <h2>
            Exo 5
            </h2>
            <p>
            <?= // print the result 
            $result2;
            ?>
        </p>
    </div>
</body>

</html>