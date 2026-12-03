<?php

/**
 * La classe réussites représente une réussite avec ses attributs et méthodes associées.
 * 
 * Classe réussites qui on pour champs : id, titre, legende, photo, inventeur, date, lieu, liste de paragraphes, liste de minireussites 
 */

class Réussite
{
    private int $id;
    private string $titre;
    private string $legende;
    private string $photo;
    private string $inventeur;
    private DateTime $date;
    private string $lieu;
    private array $paragraphes;
    private array $minireussites;

    public function __construct(int $id, string $titre, string $legende, string $photo, string $inventeur, DateTime $date, string $lieu, array $paragraphes, array $minireussites)
    {
        $this->id = $id;
        $this->titre = $titre;
        $this->legende = $legende;
        $this->photo = $photo;
        $this->inventeur = $inventeur;
        $this->date = $date;
        $this->lieu = $lieu;
        $this->paragraphes = $paragraphes;
        $this->minireussites = $minireussites;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getLegende(): string
    {
        return $this->legende;
    }

    public function setLegende(string $legende): void
    {
        $this->legende = $legende;
    }

    public function getPhoto(): string
    {
        return $this->photo;
    }

    public function setPhoto(string $photo): void
    {
        $this->photo = $photo;
    }

    public function getInventeur(): string
    {
        return $this->inventeur;
    }

    public function setInventeur(string $inventeur): void
    {
        $this->inventeur = $inventeur;
    }

    public function getDate(): DateTime
    {
        return $this->date;
    }

    public function setDate(DateTime $date): void
    {
        $this->date = $date;
    }

    public function getLieu(): string
    {
        return $this->lieu;
    }

    public function setLieu(string $lieu): void
    {
        $this->lieu = $lieu;
    }

    public function getParagraphes(): array
    {
        return $this->paragraphes;
    }

    public function setParagraphes(array $paragraphes): void
    {
        $this->paragraphes = $paragraphes;
    }

    public function getMinireussites(): array
    {
        return $this->minireussites;
    }

    public function setMinireussites(array $minireussites): void
    {
        $this->minireussites = $minireussites;
    }

    public function ajoutParagraphe(string $paragraphe): void
    {
        $this->paragraphes[]->add($paragraphe);
    }

    public function ajoutMiniReussite(string $miniReussite): void
    {
        $this->minireussites[]->add($miniReussite);
    }

    public function suppParagraphe(string $paragraphe): void
    {
        $index = array_search($paragraphe, $this->paragraphes);
        if ($index !== false) {
            unset($this->paragraphes[$index]);
            $this->paragraphes = array_values($this->paragraphes); // Réindexer le tableau
        }
    }

    public function suppMiniReussite(string $miniReussite): void
    {
        $index = array_search($miniReussite, $this->minireussites);
        if ($index !== false) {
            unset($this->minireussites[$index]);
            $this->minireussites = array_values($this->minireussites); // Réindexer le tableau
        }
    }

}