<?php

// ===================================================================================
// 1. BLOC DE CONFIGURATION ET D'INITIALISATION
// ===================================================================================

// Définition des constantes pour la configuration du jeu
const LONGUEUR_CODE = 4;
const MAX_TENTATIVES = 12;

// Tableaux indexés des couleurs disponibles
// NOTE: Les deux tableaux doivent avoir le même ordre pour maintenir la correspondance !
$initialesCouleurs = ['R', 'V', 'B', 'J', 'P', 'N']; // Les initiales que le joueur saisit
$emojisCouleurs = ['🔴', '🟢', '🔵', '🟡', '🟣', '⚫']; // Les emojis pour l'affichage

// Emojis pour les indices
const CLE_BIEN_PLACE = '🔑';
const PION_MAL_PLACE = '⚪';

echo "
================================================================
           MASTERMIND EN CONSOLE PHP (BTS SIO 1)
================================================================
Objectif : Deviner la combinaison secrète de " . LONGUEUR_CODE . " pions en " . MAX_TENTATIVES . " tentatives maximum.
Couleurs disponibles : ";

// Affichage des options de couleur pour le joueur
for ($indice=0;$indice < count($initialesCouleurs);$indice++) {
    echo $emojisCouleurs[$indice]." "."(".$initialesCouleurs[$indice].")"."\n";
}
echo "================================================================";


// ===================================================================================
// 2. GÉNÉRATION DE LA COMBINAISON SECRÈTE
// ===================================================================================

$combinaisonSecrete = [] ; 
for($i=0;$i < LONGUEUR_CODE;$i++) {
    $combinaisonSecrete[] = $initialesCouleurs[array_rand($initialesCouleurs)];
    //print_r($combinaisonSecrete); 
}


// ===================================================================================
// 3. BOUCLE PRINCIPALE DU JEU
// ===================================================================================

$victoire = false;

// La boucle tourne tant que le joueur n'a pas gagné ET que le nombre max de tentatives n'est pas atteint
for ($tentative = 1; $tentative <= MAX_TENTATIVES; $tentative++) {
    echo "\n--- Tentative $tentative / " . MAX_TENTATIVES . " ---\n";

    // -------------------------------------------------------------------------------
    // 3.1. BLOC DE SAISIE ET VALIDATION
    // -------------------------------------------------------------------------------
    $valide = false ;
    while($valide == false){
        $propositionJoueur = strtoupper(readline("Entrez votre proposition"));
        $proposition = [];
        for ($indiceProposition = 0; $indiceProposition <= 3; $indiceProposition++) {
            $proposition[] = substr($propositionJoueur, $indiceProposition, 1);
    }
        if (strlen($propositionJoueur) != 4) {
            echo "La longueur de la proposition doit être de 4 caractères".PHP_EOL;
            $propositionJoueur = strtoupper(readline("Entrez votre proposition"));
        } else {
            $valide = true;
        }
    }

   
    // VOTRE CODE ICI

    // -------------------------------------------------------------------------------
    // 3.2. BLOC D'ANALYSE (ALGORITHME MASTERMIND)
    // -------------------------------------------------------------------------------

    $bienPlace = 0;
    $malPlace = 0;
    
    // On sauvegarde la proposition pour l'affichage (elle sera modifiée pendant les calculs)
    $propositionAffichage = $proposition;

    // On fait une copie de la combinaison secrète pour pouvoir marquer (mettre à null) les pions
    // qui ont déjà été utilisés sans modifier l'original, ce qui permet de respecter
    // la règle du compte unique de Mastermind.
    // NOTE: $proposition peut être modifiée directement car elle est réinitialisée à chaque tentative.
    $secreteTravail = $combinaisonSecrete;

    // ÉTAPE 1 : CALCUL DES BIEN PLACÉ (Clés Noires 🔑)
    // On utilise un simple "for" pour comparer position par position.

    for($i = 0 ; $i <= LONGUEUR_CODE - 1 ; $i ++ ){

        if($propositionAffichage[$i] === $secreteTravail[$i]) {
            $bienPlace ++ ; 
            $secreteTravail[$i] = NULL ; 
            $secreteTravail[$i] = NULL;
        // ÉTAPE 2 : CALCUL DES MAL PLACÉ (Pions Blancs ⚪)
        // On compare les éléments non NULL restants.
        } elseif ($propositionAffichage[$i] !== $secreteTravail[$i]) {

            for ($a = 0; $a <= 3; $a++) {

                if ($propositionAffichage[$i] === $secreteTravail[$a] and ($secreteTravail[$i] != NULL and $secreteTravail[$i] != NULL )) {

                    $malPlace++ ;
                }
            } 
        }
    }
    //echo PHP_EOL.PHP_EOL.PHP_EOL.$bienPlace."-".$malPlace.PHP_EOL.PHP_EOL.PHP_EOL ;


    // -------------------------------------------------------------------------------
    // 3.3. BLOC D'AFFICHAGE ET GESTION DE LA FIN DE PARTIE
    // -------------------------------------------------------------------------------

    // Affichage de la proposition du joueur en emojis
    $stringprop = '' ;
    foreach($propositionAffichage as $prop ){
        if ($prop == "R") {
            $stringprop = $stringprop.'🔴' ;
        } elseif ($prop == "V") {
            $stringprop = $stringprop.'🟢' ;
        } elseif ($prop == "B") {
            $stringprop = $stringprop.'🔵' ;
        } elseif ($prop == "J") {
            $stringprop = $stringprop.'🟡' ;
        } elseif ($prop == "P") {
            $stringprop = $stringprop.'🟣' ;
        } else {
            $stringprop = $stringprop.'⚫' ;
        }
        
    }

    // Affichage des indices
    echo "Proposition" . $stringprop.PHP_EOL.PHP_EOL;
    echo "Indice : " ; 
    for ($bienPlace; $bienPlace >= 0; $bienPlace -= 1) {
        echo "🔑";
    }
    for ($malPlace; $malPlace >= 0; $malPlace -= 1) {
        echo "⚪";
    } 
    $nbVrais = 0;
    for ($indiceFin = 0; $indiceFin < count($combinaisonSecrete); $indiceFin ++) {
        if ($propositionAffichage[$indiceFin] == $combinaisonSecrete[$indiceFin]) {
            $nbVrais ++;
        }
    }
    if ($nbVrais == 4) {
        break;
    }
    $tentatives = $tentative;
}// Fin de la boucle principale
// ===================================================================================
// 4. BLOC DE RÉSULTAT FINAL
// ===================================================================================

// Affichage de la combinaison secrète à la fin (Victoire ou Défaite)
if ($nbVrais == 4) {
        echo "Bravo, vous avez gagné en ".$tentatives." tentatives!";
} else {
    echo "😭 DOMMAGE ! Vous avez atteint la limite de 12 tentatives. \n";
    $stringprop2 = '' ;
    foreach($combinaisonSecrete as $indicess){
        if ($indicess == "R") {
            $stringprop2 = $stringprop2.'🔴' ;
        } elseif ($prop == "V") {
            $stringprop2 = $stringprop2.'🟢' ;
        } elseif ($prop == "B") {
            $stringprop2 = $stringprop2.'🔵' ;
        } elseif ($prop == "J") {
            $stringprop2 = $stringprop2.'🟡' ;
        } elseif ($prop == "P") {
            $stringprop2 = $stringprop2.'🟣' ;
        } else {
            $stringprop2 = $stringprop2.'⚫' ;
        }      

    }
    echo "La combinaison secrete etait ".$stringprop2;

}
// VOTRE CODE ICI

?>