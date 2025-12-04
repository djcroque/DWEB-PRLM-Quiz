<!-- Roque, Daryl John Clark Q.
    CYB-201 | 6DWEB
    PRELIM QUIZ - December 4, 2025 -->

<?php
$user = 'Clark';
$greet = 'Hello';

if (!($user == '')) {
    $greet = $greet.', '.$user.'!';
}

$totals = [];
$product = 'Puto Bumbong';
$cost = 10;
for ($i = 1; $i <= 15 ; $i++){
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * ($i * 4);
    $totals[$i] = $subtotal - $discount;
}
?>

        <?php require "header.php"; ?>
        <h1><?= $greet; ?></h1>
        <h2><?= $product; ?> DISCOUNTS</h2>
    <table>
        <tr>
            <th>Quantity</th>
            <th>Discounted Price</th>
        </tr>
        <?php foreach($totals as $quantity => $price) {
            ?>
            <tr>
                <td><?= $quantity; echo $quantity == 1 ? " pack" : " packs"; ?></td>
                <td><?= "Php $price"; ?></td>
            </tr>
            <?php } ?>
    </table>

    <?php include "footer.php"; ?>