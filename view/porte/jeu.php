
<?php
// Vérification des données nécessaires
if (!isset($porte, $personnes, $nombreTrolles, $message)) {
    die("Données du jeu manquantes.");
}
?>

<link rel="stylesheet" href="<?= BASE_URL ?>/view/css/porte.css">

<div class="jeu-porte">

    <h1>La porte mystère</h1>
    <p>Cette porte est-elle faite pour être tirée ou poussée ?</p>

    <?php if (!empty($message)) : ?>
        <div class="message-jeu">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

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
            <img src="<?= BASE_URL ?>/view/img/porte.jpg" alt="Porte mystère">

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

</div>
