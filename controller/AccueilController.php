<?php

class AccueilController
{
    static function showPage(): void
    {
        require __DIR__ . '/../view/pageAccueil.php';
    }
}