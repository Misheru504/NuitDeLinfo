<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/css/footer.css">
    <link rel="stylesheet" href="view/css/banniere.css">
    <link rel="stylesheet" href="view/css/style.css">
    <title>Salle Santé & Énergie</title>
</head>
<body>
    <?php require 'view/bases/banniere.php'; ?>
    <?php
    $dialoguePath = 'mascotte/dialogues/salleSanteEnergie.json';
    $positionMascotte = 'right';
    require 'view/bases/mascotte.php';
    ?>

    <div class="content">
        <div class="texte">
            <h2>Salle 3 — Salle Santé & Énergie</h2>
            <div class="insideContent">
                <div class="cartouches-container">
                    <?php foreach ($reussitesSalleSanteEnergie as $reussite): ?>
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
        </div>
    </div>

    <?php require 'view/bases/footer.php'; ?>
</body>
</html>