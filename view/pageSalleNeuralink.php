<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/css/footer.css">
    <link rel="stylesheet" href="view/css/banniere.css">
    <link rel="stylesheet" href="view/css/style.css">
    <title>Salle Neuralink</title>
</head>
<body>
    <?php require 'view/bases/banniere.php'; ?>
    <?php
    $dialoguePath = 'mascotte/dialogues/salleNeuralink.json';
    $positionMascotte = 'right';
    require 'view/bases/mascotte.php';
    ?>
    <div class="content">
        <div class="texte">
            <h2>Salle 4 — Salle Neuralink</h2>
            <div class="insideContent">
                <div class="cartouches-container">
                    <?php foreach ($reussitesSalleNeuralink as $reussite): ?>
                        <article class="cartouche">
                            <div class="cartouche-image">
                                <img
                                    src="img/<?= htmlspecialchars($reussite->getPhoto()) ?>"
                                    alt="<?= htmlspecialchars($reussite->getTitre()) ?>"
                                >
                            </div>
                            <div class="cartouche-infos">
                                <h3><?= htmlspecialchars($reussite->getTitre()) ?></h3>
                                <p class="cartouche-auteur">
                                    <strong>Inventeur :</strong> <?= htmlspecialchars($reussite->getInventeur()) ?>
                                </p>
                                <p class="cartouche-legende">
                                    <?= htmlspecialchars($reussite->getLegende()) ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
                                    
                
<div class="porte-connectee">

    <h2>🚪 Porte connectée</h2>

    <p>
        Découvrez notre porte intelligente capable de reconnaître
        les personnes et d'analyser les passages.
    </p>

    <div class="porte-infos">

        <div class="porte-carte">
            <h3>Identification</h3>
            <p>Reconnaissance biométrique des personnes.</p>
        </div>

        <div class="porte-carte">
            <h3>Compteur de passages</h3>
            <p>Nombre de personnes ayant utilisé la porte.</p>
        </div>

        <div class="porte-carte">
            <h3>Analyse du tirage</h3>
            <p>Mesure de la force exercée sur la poignée.</p>
        </div>

    </div>

    <div class="jeu-porte">

        <h2>Le défi de la porte mystère</h2>
        <p>Alors, faut-il tirer ou pousser ? À toi de découvrir !</p>

        <?php
        $porteManager = new PorteManager();
        $tirageManager = new TirageManager();
        $personneManager = new PersonneManager();

        $portes = $porteManager->getPortes();
        $personnes = $personneManager->getPersonnes();

        if (!empty($portes)) :
            $porte = $portes[0];
            $nombreTrolles = $tirageManager->compterPersonnesTrollees();
        ?>

            <form method="POST"
                  action="<?= BASE_URL ?>/index.php?controller=Porte&action=jouer">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <label for="personne">Qui tente sa chance ?</label>

                <select name="id_personne" id="personne" required>
                    <option value="">Choisir une personne</option>

                    <?php foreach ($personnes as $personne) : ?>
                        <option value="<?= (int) $personne['id'] ?>">
                            <?= htmlspecialchars($personne['prenom'] . ' ' . $personne['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="porte-image">
                    <img src="<?= BASE_URL ?>/view/image/porte.png"
                         alt="Porte mystère">

                    <button type="submit" name="sensTirage" value="tirer"
                            class="bouton-porte bouton-tirer">
                        TIRER
                    </button>

                    <button type="submit" name="sensTirage" value="pousser"
                            class="bouton-porte bouton-pousser">
                        POUSSER
                    </button>
                </div>

            </form>

            <p class="compteur-troll">
                Personnes trollées : <?= (int) $nombreTrolles ?>
            </p>

        <?php else : ?>
            <p>Aucune porte n'est enregistrée dans la base de données.</p>
        <?php endif; ?>

    </div>

    <div class="porte-actions">
        <a href="<?= BASE_URL ?>/index.php?controller=Personne&action=afficherPersonnes">
            Gestion des personnes
        </a>

        <a href="<?= BASE_URL ?>/index.php?controller=Porte&action=afficherPortes">
            Gestion des portes
        </a>

        <a href="<?= BASE_URL ?>/index.php?controller=Tirage&action=afficherTirages">
            Historique des passages
        </a>
    </div>

</div>


        </div>
    </div>
    <?php require 'view/bases/footer.php'; ?>
</body>
</html>