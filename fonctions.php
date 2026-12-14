<?php

function echapper($texte)
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
