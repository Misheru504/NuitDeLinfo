<?php

class SalleSanteEnergieController
{
    public static function showPage(): void
    {
        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleSanteEnergie = [
            $lesReussites[4], // ID 5 : Vaccins à ARN messager
            $lesReussites[6], // ID 7 : Réacteur thermonucléaire
        ];
        require __DIR__ . '/../view/pageSalleSanteEnergie.php';
    }
    public static function showPageCurl(): void
    {
        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleSanteEnergie = [
            $lesReussites[4], // ID 5 : Vaccins à ARN messager
            $lesReussites[6], // ID 7 : Réacteur thermonucléaire
        ];
        require __DIR__ . '/../view/curl/pageSalleSanteEnergie.php';
    }
}