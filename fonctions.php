<?php

function echapper($texte)
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

require_once __DIR__ . '/config.php';

// LIRE : renvoie tous les quiz créés avec le formulaire
function lireQuizCrees()
{
    if (!file_exists(FICHIER_QUIZ)) {
        return [];                               // aucun quiz créé pour l'instant
    }

    $texte = file_get_contents(FICHIER_QUIZ);    // 1. on lit le texte
    $liste = json_decode($texte, true);          // 2. texte -> tableau PHP

    if (!is_array($liste)) {
        exit('Erreur : le fichier quiz.json est abîmé.');
    }
    return $liste;
}

// ÉCRIRE : ajoute un quiz et renvoie son identifiant (ou false si ça échoue)
function enregistrerQuiz($quiz)
{
    if (!is_dir(DOSSIER_DATA) && !mkdir(DOSSIER_DATA)) {
        return false;
    }

    $liste = lireQuizCrees();                    // 1. on lit les anciens

    $id = uniqid('quiz_');                       // 2. on crée un identifiant
    $quiz['id'] = $id;
    $liste[$id] = $quiz;                         // 3. on ajoute le nouveau

    $texte = json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); // 4. tableau -> texte
    if ($texte === false) {
        return false;
    }

    if (file_put_contents(FICHIER_QUIZ, $texte) === false) {  // 5. on écrit
        return false;
    }
    return $id;
}
