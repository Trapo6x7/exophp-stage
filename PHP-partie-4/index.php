<?php 

// EXERCICE 4 

// echo "Exercice 4: <br>";


// function isBigger(int $int1, int $int2){
//     if($int1 > $int2){
//         return "Le premier nombre est plus grand.";
//     } else if ($int1 < $int2){
//         return "Le premier nombre est plus petit.";
//     } else {
//         return "Les deux nombres sont identiques.";
//     }
// }
// $var1 = 15;
// $var2 = 7;
// echo isBigger($var1, $var2);


// // exo 5
// echo "<br>";
// echo "<br>";
// echo "Exercice 5";
// echo "<br>";

// function  exo5 (int $exo5var1, string $exo5var2){
//     return $exo5var1 . " " . $exo5var2; 
// }

// $resultatexo5 = exo5(29, "ans");

// echo $resultatexo5;

// echo "<br>";
// echo "<br>";
// echo "Exercice 6";
// echo "<br>";

// function welcomeMessage(string $lastname, string $firstname, int $age) {
//     return "Bonjour {$lastname} {$firstname}, tu as {$age} ans;";
// }

// echo welcomeMessage("AL-OBEIDI", "Ahmed", 29);

// echo "<br>";
// echo "<br>";
// echo "EXERCICE 7";
// echo "<br>";

// function handleGender(string $genre, int $age){

//     $genre = strtoupper($genre);
//     $result = "";
    
//     if ($genre === "HOMME"){
//         $result .= "Vous êtes un homme";
//     } else {
//         $result .= "Vous etes une femme";
//     }
//     if ($age >= 18){
//         $result .= " et vous êtes majeur.e.";
//     } else {
//         $result .= " et vous etes mineur.e.";
//     }
//    return $result;
// }

// echo handleGender("homme", 32);

// EXERCICE 8 

echo "Exercice 8: <br>";

function somme (int $number1 = 1, int $number2 = 2, int $number3 =3) {
   
    return $number1 + $number2 + $number3;
};

echo somme(15, 10, 4);

// valeur par défaut sans arguments quand on appelle VS les arguments remplacent la valeur par défaut