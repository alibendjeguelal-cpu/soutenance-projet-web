<?php
// Le fichier où les quiz créés sont enregistrés.
// dirname(__DIR__) = le dossier au-dessus du projet, donc hors du dossier servi.
define('DOSSIER_DATA', dirname(__DIR__) . '/quizzeo-data');
define('FICHIER_QUIZ', DOSSIER_DATA . '/quiz.json');
