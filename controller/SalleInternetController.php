<?php

class SalleInternetController
{
    public static function showPage(array $params = []): void
    {
        require __DIR__ . '/../view/pageSalleInternet.php';
    }
}