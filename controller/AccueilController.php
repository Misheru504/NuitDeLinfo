<?php

class AccueilController
{
    static function showPage(): void
    {
        require __DIR__ . '/../view/pageAccueil.php';
    }
    static function showPageCurl(): void
    {
        require __DIR__ . '/../view/curl/pageAccueil.php';
    }
}