<?php
require __DIR__ . '/enregistrer.php';
require __DIR__ . '/fragments/header.php';
?>

<?php if ($lien !== ''): ?>

    <h2>Quiz enregistré !</h2>
    <p>Lien du quiz : <a href="<?= echapper($lien) ?>"><?= echapper($lien) ?></a></p>
    <p><a href="index.php">Retour aux quiz</a></p>

<?php else: ?>

    <h2>Créer un quiz</h2>

    <?php foreach ($erreurs as $erreur): ?>
        <p style="color: red;"><?= echapper($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post" action="creer.php">
        <p>
            <label>Titre<br>
                <input type="text" name="titre" value="<?= echapper($titre) ?>">
            </label>
        </p>
        <p>
            <label>Description<br>
                <textarea name="description"><?= echapper($description) ?></textarea>
            </label>
        </p>

        <?php for ($i = 0; $i < 5; $i++): ?>
            <fieldset>
                <legend>Question <?= $i + 1 ?></legend>

                <p>
                    <label>Énoncé<br>
                        <input type="text" name="libelle[<?= $i ?>]" value="<?= echapper($questions[$i]['libelle'] ?? '') ?>">
                    </label>
                </p>

                <?php for ($j = 0; $j < 3; $j++): ?>
                    <p>
                        <label>Choix <?= $j + 1 ?><br>
                            <input type="text" name="choix[<?= $i ?>][<?= $j ?>]" value="<?= echapper($questions[$i]['reponses'][$j] ?? '') ?>">
                        </label>
                    </p>
                <?php endfor; ?>

                <p>Bonne réponse :</p>
                <?php for ($j = 0; $j < 3; $j++): ?>
                    <label>
                        <input type="radio" name="bonne[<?= $i ?>]" value="<?= $j ?>"
                            <?php if (($questions[$i]['bonneReponse'] ?? '') === (string) $j) echo 'checked'; ?>>
                        Choix <?= $j + 1 ?>
                    </label>
                <?php endfor; ?>
            </fieldset>
        <?php endfor; ?>

        <button type="submit">Enregistrer</button>
    </form>

<?php endif; ?>

<?php require __DIR__ . '/fragments/footer.php'; ?>

