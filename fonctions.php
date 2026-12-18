<?php

function echapper($texte)
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

require_once __DIR__ . '/config.php';

function lireQuizCrees()
{
    if (!file_exists(FICHIER_QUIZ)) {
        return [];                              
    }

    $texte = file_get_contents(FICHIER_QUIZ);    
    $liste = json_decode($texte, true);          

    if (!is_array($liste)) {
        exit('Erreur : le fichier quiz.json est abîmé.');
    }
    return $liste;
}


function enregistrerQuiz($quiz)
{
    if (!is_dir(DOSSIER_DATA) && !mkdir(DOSSIER_DATA)) {
        return false;
    }

    $liste = lireQuizCrees();                    

    $id = uniqid('quiz_');                       
    $quiz['id'] = $id;
    $liste[$id] = $quiz;                        

    $texte = json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); 
    if ($texte === false) {
        return false;
    }

    if (file_put_contents(FICHIER_QUIZ, $texte) === false) {  
        return false;
    }
    return $id;
}
