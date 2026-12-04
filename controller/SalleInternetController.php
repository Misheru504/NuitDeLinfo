<?php

class SalleInternetController
{
    public static function showPage(array $params = []): void
    {

        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleInternet = [
            $lesReussites[0], // ID 1 : Smartphone à écran tactile
            $lesReussites[2], // ID 3 : Intelligence Artificielle Générative
        ];
        require __DIR__ . '/../view/pageSalleInternet.php'; //accès à la page : http://localhost/NuitDeLinfo/index.php?controller=salleInternet&action=showPage
    }
    public static function showPageCurl(array $params = []): void
    {

        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleInternet = [
            $lesReussites[0], // ID 1 : Smartphone à écran tactile
            $lesReussites[2], // ID 3 : Intelligence Artificielle Générative
        ];
        require __DIR__ . '/../view/curl/pageSalleInternet.php'; //accès à la page : http://localhost/NuitDeLinfo/index.php?controller=salleInternet&action=showPage
    }
}