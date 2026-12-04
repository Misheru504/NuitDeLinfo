<?php

class SalleNeuralinkController
{
    public static function showPage(): void
    {
        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleNeuralink = [
            $lesReussites[7], // ID 8 : Neuralink N1
        ];
        require __DIR__ . '/../view/pageSalleNeuralink.php';
    }
    public static function showPageCurl(): void
    {
        $leManagerReussite = new ReussitesManager();
        $lesReussites = $leManagerReussite->getReussites();

        $reussitesSalleNeuralink = [
            $lesReussites[7], // ID 8 : Neuralink N1
        ];
        require __DIR__ . '/../view/curl/pageSalleNeuralink.php';
    }
}