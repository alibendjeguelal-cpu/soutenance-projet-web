<?php

require_once __DIR__ . '/fonctions.php';

$quizId = $_POST['quiz_id'] ?? null;
$reponsesParQuiz = [
    'capitales-facile' => [
        1 => 2,
        2 => 0,
        3 => 3,
        4 => 1,
        5 => 2
    ],
    'capitales-intermediaire' => [
        1 => 0,
        2 => 1,
        3 => 2,
        4 => 2,
        5 => 3
    ]
];

// AJOUT : on ajoute les bonnes réponses des quiz créés
foreach (lireQuizCrees() as $quizCree) {
    foreach ($quizCree['questions'] as $question) {
        $reponsesParQuiz[$quizCree['id']][$question['id']] = $question['bonneReponse'];
    }
}

if (!is_string($quizId) || !isset($reponsesParQuiz[$quizId])) {
    header('Location: index.php');
    exit;
}

$bonnesReponses = $reponsesParQuiz[$quizId];
$score = 0;
$nombreQuestions = count($bonnesReponses);

foreach ($bonnesReponses as $id => $bonneReponse) {
    if (isset($_POST['reponse_' . $id]) && (int) $_POST['reponse_' . $id] === $bonneReponse) {
        $score++;
    }
}

require __DIR__ . '/fragments/header.php';
?>

<h2>Résultat du quiz</h2>
<p>Tu as obtenu <?= $score ?> bonne(s) réponse(s) sur <?= $nombreQuestions ?>.</p>

<p><a href="index.php">Retourner aux quiz</a></p>

<?php require __DIR__ . '/fragments/footer.php'; ?>
