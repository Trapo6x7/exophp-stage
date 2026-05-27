<?php

// Exercice 7
echo "Exercice 7 : " . "<br>";

$departements = [02 => 'Aisne', 59 => 'Nord', 60 => 'Oise',62 => 'PDC', 80 => 'Somme'];
$departements[51] = 'Marne';
var_dump($departements);

// Exercice 9

$months = ["janvier", "fevrier", "mars", "avril", "mai", "juin", "juillet", "aout", "septembre", "octobre", "novembre", "decembre"] ;

foreach($months as $month){
    echo "<br>" . $month . "<br>";
}

// Exercice 9

foreach($departements as $departement){
echo"{$departement} <br>";

}





// Exercice10
$tableau = [02 => 'Aisne', 59 => 'Nord', 60 => 'Oise',62 => 'PDC', 80 => 'Somme'];


foreach($tableau as $codeDepartement => $nomDepartement){
    echo "<br> Le département : $codeDepartement; <br> Le nom du département: $nomDepartement";
}


