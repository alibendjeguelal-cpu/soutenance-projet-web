<?php

require_once __DIR__ . '/fonctions.php';

$quizId = $_GET['id'] ?? null;

if ($quizId === 'capitales-facile') {
    header('Location: quizz1.php?id=capitales-facile');
} elseif ($quizId === 'capitales-intermediaire') {
    header('Location: quizz2.php?id=capitales-intermediaire');
} elseif (is_string($quizId) && isset(lireQuizCrees()[$quizId])) {
    // AJOUT : un quiz créé s'affiche avec quizz1.php
    header('Location: quizz1.php?id=' . urlencode($quizId));
} else {
    header('Location: index.php');
}
exit;
