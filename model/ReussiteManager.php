<?php

class ReussitesManager
{
    private array $reussites;

    public function getReussites(): array
    {
        if (empty($this->reussites)) {
            $this->reussites[] = new Reussite(1, "Smartphone a écran tactile", "Téléphone portable avec écran tactile, permettant de communiquer par texte (SMS) ou par voix (appel), ainsi que d'utiliser des applications via une connexion minitel nouvelle génération (internet)", "Smartphone.png", "Lucky-Goldstar", new DateTime("2007-01-09"), "États-Unis", ["Paragraphe 1"], ["Mini-réussite 1"]);
            $this->reussites[] = new Reussite(2, "Lanceurs de fusées réutilisables", "lanceur utilisé pour placer en orbite un engin spatial et qui peut être réutilisé en totalité ou en partie après son retour sur Terre.", "Lanceurs de fusées réutilisables.png", "NASA", new DateTime("2010-06-04"), "États-Unis", ["Paragraphe 2"], ["Mini-réussite 2"]);
            $this->reussites[] = new Reussite(3, "Intelligence Artificielle Générative", "Système d'Intelligence artificielle pouvant interagir en générant du texte, des images, des vidéos, des réponses vocales, et autres types de médias, en réponse a des requêtes appelés prompts", "Intelligence Artificielle Générative.png", "OpenAI", new DateTime("2022-11-01"), "États-Unis", ["Paragraphe 3"], ["Mini-réussite 3"]);
            $this->reussites[] = new Reussite(4, "Titre 4", "Légende 4", "photo4.png", "Inventeur 4", new DateTime("2023-04-01"), "Lieu 4", ["Paragraphe 4"], ["Mini-réussite 4"]);
            $this->reussites[] = new Reussite(5, "Titre 5", "Légende 5", "photo5.png", "Inventeur 5", new DateTime("2023-05-01"), "Lieu 5", ["Paragraphe 5"], ["Mini-réussite 5"]);
            $this->reussites[] = new Reussite(6, "Titre 6", "Légende 6", "photo6.png", "Inventeur 6", new DateTime("2023-06-01"), "Lieu 6", ["Paragraphe 6"], ["Mini-réussite 6"]);
            $this->reussites[] = new Reussite(7, "Titre 7", "Légende 7", "photo7.png", "Inventeur 7", new DateTime("2023-07-01"), "Lieu 7", ["Paragraphe 7"], ["Mini-réussite 7"]);
            $this->reussites[] = new Reussite(8, "Titre 8", "Légende 8", "photo8.png", "Inventeur 8", new DateTime("2023-08-01"), "Lieu 8", ["Paragraphe 8"], ["Mini-réussite 8"]);
        }
        return $this->reussites;
    }

    public function getReussiteById(int $id): ?Reussite
    {
        $reussiteRechercher = null;
        foreach ($this->reussites as $reussite) {
            if ($reussite->getId() === $id) {
                $reussiteRechercher = $reussite;
            }
        }
        return $reussiteRechercher; // Retourne la réussite trouvée ou null si aucune réussite avec l'ID donné n'est trouvée
    }




}