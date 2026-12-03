<?php

class ReussitesManager
{
    private array $reussites;

    public function getReussites(): array
    {
        if (empty($this->reussites)) {
            $this->reussites[] = new Reussite(1, "Titre 1", "Légende 1", "photo1.jpg", "Inventeur 1", new DateTime("2023-01-01"), "Lieu 1", ["Paragraphe 1"], ["Mini-réussite 1"]);
            $this->reussites[] = new Reussite(2, "Titre 2", "Légende 2", "photo2.jpg", "Inventeur 2", new DateTime("2023-02-01"), "Lieu 2", ["Paragraphe 2"], ["Mini-réussite 2"]);
            $this->reussites[] = new Reussite(3, "Titre 3", "Légende 3", "photo3.jpg", "Inventeur 3", new DateTime("2023-03-01"), "Lieu 3", ["Paragraphe 3"], ["Mini-réussite 3"]);
            $this->reussites[] = new Reussite(4, "Titre 4", "Légende 4", "photo4.jpg", "Inventeur 4", new DateTime("2023-04-01"), "Lieu 4", ["Paragraphe 4"], ["Mini-réussite 4"]);
            $this->reussites[] = new Reussite(5, "Titre 5", "Légende 5", "photo5.jpg", "Inventeur 5", new DateTime("2023-05-01"), "Lieu 5", ["Paragraphe 5"], ["Mini-réussite 5"]);
            $this->reussites[] = new Reussite(6, "Titre 6", "Légende 6", "photo6.jpg", "Inventeur 6", new DateTime("2023-06-01"), "Lieu 6", ["Paragraphe 6"], ["Mini-réussite 6"]);
            $this->reussites[] = new Reussite(7, "Titre 7", "Légende 7", "photo7.jpg", "Inventeur 7", new DateTime("2023-07-01"), "Lieu 7", ["Paragraphe 7"], ["Mini-réussite 7"]);
            $this->reussites[] = new Reussite(8, "Titre 8", "Légende 8", "photo8.jpg", "Inventeur 8", new DateTime("2023-08-01"), "Lieu 8", ["Paragraphe 8"], ["Mini-réussite 8"]);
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