
<?php

require_once __DIR__ . '/fonctions.php';

$quiz = [
    [
        'id' => 'capitales-facile',
        'titre' => 'Les capitales du monde - Niveau facile',
        'description' => 'Teste tes connaissances sur les capitales les plus connues.',
        'questions' => 5
    ],
    [
        'id' => 'capitales-intermediaire',
        'titre' => 'Les capitales du monde - Niveau intermédiaire',
        'description' => 'Découvre si tu connais les capitales du monde entier.',
        'questions' => 5
    ]
];

require __DIR__ . '/fragments/header.php';

?>

<h2>Bienvenue sur Quizzeo</h2>

<p>
    Teste tes connaissances sur les capitales du monde
    grâce à nos quiz.
</p>

<h2>Nos quiz disponibles</h2>

<ul>

    <?php foreach ($quiz as $unQuiz): ?>

        <li>
            <h3><?= echapper($unQuiz['titre']) ?></h3>

            <p><?= echapper($unQuiz['description']) ?></p>

            <p><?= $unQuiz['questions'] ?> questions</p>

            <a href="quiz.php?id=<?= echapper($unQuiz['id']) ?>">
                Commencer le quiz
            </a>
        </li>

    <?php endforeach; ?>

</ul>

<p>
    <a href="creer.php">Créer un quiz</a>
</p>

<?php require __DIR__ . '/fragments/footer.php'; ?>
