<?php 

//on definit la fonction de décomposition des adresse email
function decomposeCourriel($courriel) 
{    /* coupe le string en fonction du signe arobase */
    $elements = explode("@", $courriel);
    
    /* donne une clé aux composants */
    $composants = array(
           "pseudo"    =>    $elements[0],
           "domaine"    =>    $elements[1]
        );

    return $composants;
}