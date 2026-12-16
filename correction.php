<?php

require_once __DIR__ . '/fonctions.php';

$bonnesReponses = [
    1 => 2,
    2 => 0,
    3 => 3,
    4 => 1,
    5 => 2
];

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
