<!-- Roque, Daryl John Clark Q.
    CYB-201 | 6DWEB
    PRELIM QUIZ - December 4, 2025 -->

<?php
$user = 'Clark';
$pagbati = 'Hello, '.$user.'!';
$offer = [
    'item' => 'Puto Bumbong',
    'quantity' => 4,
    'norm_price' => 79,
    'disc_price' => 59,
];

$reg_price = $offer['quantity'] * $offer['norm_price'];
$offer_price = $offer['quantity'] * $offer['disc_price'];
$saving = $reg_price - $offer_price;
?>

 <?php require "header.php"; ?>
    <h1><?= $pagbati; ?></h1>
    <div class="circle">
        <strong><?= "SAVE PHP $saving!"; ?></strong>
    </div>
    <p>Buy <strong><?=$offer['quantity']; ?> pieces of <?= $offer['item']; ?></strong>
    to get a discount of <strong><?="Php $saving!"; ?></strong></p>
    <h2><?= "Discounted Price: Php $offer_price";?></h2>
    <h2><?= "Usual Price: Php $reg_price";?></h2>

        <?php include "footer.php"; ?>