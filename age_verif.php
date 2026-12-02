<?php

$age = 22;
if ($age < 18){
    echo "Accès interdit!\n";
    $autorisation = "non";
}else{
    echo "Bonjour, bienvenue sur mon site \n";
    $autorisation = "oui";
}
echo "Avez-vous l'autorisation d'entrer? La réponse est : $autorisation\n";