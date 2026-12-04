<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/css/style.css">
    <link rel="stylesheet" href="view/css/footer.css">
    <link rel="stylesheet" href="view/css/banniere.css">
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
                                    
                
<h2 class="titre-porte"> La porte mystère</h2>
    
<div class="jeu-porte">

    <h2>🚪 La porte mystère</h2>

    <div class="contenu-porte">

        <!-- Image de la porte -->
        <div class="porte-image">
            <img src="view/image/porte.png" alt="Porte mystère">
        </div>

        <!-- Choix du joueur et boutons -->
        <div class="commandes-porte">

            <form method="POST" action="<?= BASE_URL ?>/index.php?controller=Porte&action=jouer">

                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <label for="id_personne">Choisir un joueur :</label>

                <select name="id_personne" id="id_personne" required>
                    <option value="">Choisir un joueur</option>

                    <?php foreach ($personnes as $personne) : ?>
                        <option value="<?= (int) $personne['id'] ?>">
                            <?= htmlspecialchars($personne['prenom'] . ' ' . $personne['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="boutons-porte">
                    <button type="submit" name="sensTirage" value="tirer">
                        TIRER
                    </button>

                    <button type="submit" name="sensTirage" value="pousser">
                        POUSSER
                    </button>
                </div>

            </form>

        </div>

    </div>

    <!-- Résultat -->
    <?php if (!empty($message)) : ?>
        <p class="message-jeu">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <!-- Compteur -->
    <p class="compteur-troll">
        😈 Personnes trollées : <?= (int) ($nombreTrolles ?? 0) ?>
    </p>

</div>


        </div>
    </div>
    <?php require 'view/bases/footer.php'; ?>
</body>
</html>