<?php

require_once __DIR__ . '/fonctions.php';

$erreurs = [];
$titre = '';
$description = '';
$questions = [];
$lien = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($titre === '') {
        $erreurs[] = 'Le titre est obligatoire.';
    }
    if ($description === '') {
        $erreurs[] = 'La description est obligatoire.';
    }

    for ($i = 0; $i < 5; $i++) {          
        $numero = $i + 1;
        $libelle = trim($_POST['libelle'][$i] ?? '');
        $bonne = $_POST['bonne'][$i] ?? '';
        $reponses = [];

        if ($libelle === '') {
            $erreurs[] = "Question $numero : l'énoncé est obligatoire.";
        }

        for ($j = 0; $j < 3; $j++) {      
            $reponses[$j] = trim($_POST['choix'][$i][$j] ?? '');
            if ($reponses[$j] === '') {
                $erreurs[] = "Question $numero : le choix " . ($j + 1) . " est obligatoire.";
            }
        }

        if ($bonne !== '0' && $bonne !== '1' && $bonne !== '2') {
            $erreurs[] = "Question $numero : sélectionne la bonne réponse parmi les 3 choix.";
        }

        $questions[$i] = [
            'id' => $numero,
            'libelle' => $libelle,
            'reponses' => $reponses,
            'bonneReponse' => $bonne
        ];
    }
   
    if (count($erreurs) === 0) {
        $aEnregistrer = $questions;
        for ($i = 0; $i < 5; $i++) {

            $aEnregistrer[$i]['bonneReponse'] = (int) $aEnregistrer[$i]['bonneReponse'];
        }

        $id = enregistrerQuiz([
            'titre' => $titre,
            'description' => $description,
            'questions' => $aEnregistrer
        ]);

        if ($id === false) {
            $erreurs[] = "Le quiz n'a pas pu être enregistré.";
        } else {
            $lien = 'quiz.php?id=' . $id;
        }
    }
}
