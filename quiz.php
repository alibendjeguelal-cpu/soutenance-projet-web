<?php

$quizId = $_GET['id'] ?? null;

if ($quizId === 'capitales-facile') {
    header('Location: quizz1.php?id=capitales-facile');
} elseif ($quizId === 'capitales-intermediaire') {
    header('Location: quizz2.php?id=capitales-intermediaire');
} else {
    header('Location: index.php');
}
exit;
