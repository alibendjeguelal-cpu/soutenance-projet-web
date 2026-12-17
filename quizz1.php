<?php
include_once __DIR__ . '/fonctions.php';

$quizId = $_GET['id'] ?? null;

if (!$quizId) {
    header('Location: index.php');
    exit;
}

$quiz = [
    'id' => 'capitales-facile',
    'titre' => 'Les capitales du monde - Niveau facile',
    'description' => 'Teste tes connaissances sur les capitales les plus connues.',
    'questions' => [
        [
            'id' => 1,
            'libelle' => 'Quelle est la capitale de la France ?',
            'reponses' => [
                'Marseille',
                'Lille',
                'Paris',
                'Lyon'
            ],
            'bonneReponse' => 2
        ],
        [
            'id' => 2,
            'libelle' => 'Quelle est la capitale de l\'Allemagne ?',
            'reponses' => [
                'Berlin',
                'Munich',
                'Hambourg',
                'Francfort'
            ],
            'bonneReponse' => 0
        ],
        [
            'id' => 3,
            'libelle' => 'Quelle est la capitale de l\'Italie ?',
            'reponses' => [
                'Milan',
                'Naples',
                'Palerme',
                'Rome'
            ],
            'bonneReponse' => 3
        ],
        [
            'id' => 4,
            'libelle' => 'Quelle est la capitale de l\'Espagne ?',
            'reponses' => [
                'Barcelone',
                'Madrid',
                'Valence',
                'Séville'
            ],
            'bonneReponse' => 1
        ],
        [
            'id' => 5,
            'libelle' => 'Quelle est la capitale du Royaume-Uni ?',
            'reponses' => [
                'Manchester',
                'Birmingham',
                'Londres',
                'Liverpool'
            ],
            'bonneReponse' => 2
        ]

    ]
];
// AJOUT : si ce n'est pas le quiz facile, on va chercher le quiz créé
if ($quizId !== 'capitales-facile') {
    $quizCrees = lireQuizCrees();

    if (!is_string($quizId) || !isset($quizCrees[$quizId])) {
        header('Location: index.php');
        exit;
    }
    $quiz = $quizCrees[$quizId];
}

require __DIR__ . '/fragments/header.php';
?>
<h2><?= echapper($quiz['titre']) ?></h2>
<p><?= echapper($quiz['description']) ?></p>

<form method="post" action="correction.php">
    <input type="hidden" name="quiz_id" value="<?= echapper($quiz['id']) ?>">
    <?php foreach ($quiz['questions'] as $question): ?>
        <fieldset>
            <legend><?= echapper($question['libelle']) ?></legend>
            <?php foreach ($question['reponses'] as $index => $reponse): ?>
                <label>
                    <input type="radio" name="reponse_<?= $question['id'] ?>" value="<?= $index ?>" required>
                    <?= echapper($reponse) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>
    <?php endforeach; ?>
    <button type="submit">Valider</button>
</form>

<?php require __DIR__ . '/fragments/footer.php'; ?>
