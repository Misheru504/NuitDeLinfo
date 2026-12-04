<?php

class SalleEspaceController
{
    public static function showPage(): void
    {

        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleEspace = [
            $lesReussites[1], // ID 2 : Fusées
            $lesReussites[5], // ID 6 : Premiers pas de l'Homme sur Mars
        ];
        require __DIR__ . '/../view/pageSalleEspace.php';
    }
    public static function showPageCurl(): void
    {

        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleEspace = [
            $lesReussites[1], // ID 2 : Fusées
            $lesReussites[5], // ID 6 : Premiers pas de l'Homme sur Mars
        ];
        require __DIR__ . '/../view/curl/pageSalleEspace.php';
    }
}