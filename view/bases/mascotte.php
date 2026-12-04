<?
/**
 * @var string $dialoguePath Chemin du dialogue
 * @var string $outfitMascotte Tenue de la mascotte
 * @var string $positionMascotte Position de la mascotte sur l'écran (right ou left)
 */
?>
<div id="mascotte" data-dialogue="<?= $dialoguePath ?>" data-outfit="<?= $outfitMascotte ?>" data-position="<?= $positionMascotte ?>"></div>
<link rel="stylesheet" href="/mascotte/assets/mascotte.css">
<script src="/mascotte/assets/mascotte.js" defer></script>