
<?php
include_once __DIR__ . '/fonctions.php';

$quizId = $_GET['id'] ?? null;

if ($quizId !== 'capitales-intermediaire') {
    header('Location: index.php');
    exit;
}

$quiz = [
    'id' => 'capitales-intermediaire',
    'titre' => 'Les capitales du monde - Niveau intermédiaire',
    'description' => 'Découvre si tu connais les capitales du monde entier.',
    'questions' => [
        [
            'id' => 1,
            'libelle' => 'Quelle est la capitale du Mexique ?',
            'reponses' => [
                'Mexico',
                'Guadalajara',
                'Tacubaya',
                'Monterrey'
            ],
            'bonneReponse' => 0
        ],
        [
            'id' => 2,
            'libelle' => 'Quelle est la capitale du Maroc ?',
            'reponses' => [
                'Casablanca',
                'Rabat',
                'Marrakech',
                'Fès'
            ],
            'bonneReponse' => 1
        ],
        [
            'id' => 3,
            'libelle' => 'Quelle est la capitale de l\'Australie ?',
            'reponses' => [
                'Sydney',
                'Melbourne',
                'Canberra',
                'Perth'
            ],
            'bonneReponse' => 2
        ],
        [
            'id' => 4,
            'libelle' => 'Quelle est la capitale du Canada ?',
            'reponses' => [
                'Toronto',
                'Vancouver',
                'Ottawa',
                'Montréal'
            ],
            'bonneReponse' => 2
        ],
        [
            'id' => 5,
            'libelle' => 'Quelle est la capitale du Brésil ?',
            'reponses' => [
                'Rio de Janeiro',
                'São Paulo',
                'Salvador',
                'Brasília'
            ],
            'bonneReponse' => 3
        ]
    ]
];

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
