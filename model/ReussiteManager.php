<?php

class ReussitesManager
{
    private array $reussites;

    public function getReussites(): array
    {
        if (empty($this->reussites)) {
            $this->reussites[] = new Reussite(1, "Smartphone a écran tactile", "Téléphone portable avec écran tactile, permettant de communiquer par texte (SMS) ou par voix (appel), ainsi que d'utiliser des applications via une connexion minitel nouvelle génération (internet)", "smartphone.png", "Lucky-Goldstar", new DateTime("2007-01-09"), "États-Unis", ["Paragraphe 1"], ["Mini-réussite 1"]);
            $this->reussites[] = new Reussite(2, "Lanceurs de fusées réutilisables", "lanceur utilisé pour placer en orbite un engin spatial et qui peut être réutilisé en totalité ou en partie après son retour sur Terre.", "lanceurs_de_fusées_réutilisables.png", "NASA", new DateTime("2010-06-04"), "États-Unis", ["Paragraphe 2"], ["Mini-réussite 2"]);
            $this->reussites[] = new Reussite(3, "Intelligence Artificielle Générative", "Système d'Intelligence artificielle pouvant interagir en générant du texte, des images, des vidéos, des réponses vocales, et autres types de médias, en réponse a des requêtes appelés prompts", "intelligence_artificielle_générative.png", "OpenAI", new DateTime("2022-11-01"), "États-Unis", ["Paragraphe 3"], ["Mini-réussite 3"]);
            $this->reussites[] = new Reussite(4, "Porte connecté", "Porte intelligent connectée permettant de contrôler l'accès à un espace sécurisé via une application mobile.", "porte_connecté.png", "Yanis OUADAH 4", new DateTime("2030-04-01"), "Europe", ["Paragraphe 4"], ["Mini-réussite 4"]);
            $this->reussites[] = new Reussite(5, "Vaccins à ARN messager", "Vaccins innovants utilisant l'ARN messager pour stimuler une réponse immunitaire contre des pathogènes spécifiques.", "vaccins_à_arn_messager.png", "Pfizer-BioNTech", new DateTime("2020-01-01"), "États-Unis", ["Paragraphe 5"], ["Mini-réussite 5"]);
            $this->reussites[] = new Reussite(6, "Premier pas de l'homme sur Mars", "Arrivé de l'homme sur Mars et y effectue les premiers pas ", "premier_pas_de_l_homme_sur_mars.png", "SpaceX / NASA / CNSA", new DateTime("2035-06-01"), "Mars", ["Paragraphe 6"], ["Mini-réussite 6"]);
            $this->reussites[] = new Reussite(7, "Réacteur thermonucléaire", "comme le deutérium et le tritium, deux isotopes de l'hydrogène, chauffés à très haute température (environ 150 millions de degrés Celsius)", "réacteur_thermonucléaire.png", "Union Européenne", new DateTime("2045-07-01"), "France", ["Paragraphe 7"], ["Mini-réussite 7"]);
            $this->reussites[] = new Reussite(8, "Neuralink N1", "Un implant qui capte avec des fils fins, l'activité neuronale, permettant à une personne paralysé de déplacer un curseur par la pensée", "neuralink_n1.png", "Neuralink", new DateTime("2024-01-01"), "États-Unis", ["Paragraphe 8"], ["Mini-réussite 8"]);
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