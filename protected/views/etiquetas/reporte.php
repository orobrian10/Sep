<style>
    .col {
        display: inline-block;
        margin-bottom: 4px;
    }
</style>
<?php
$width = 190;
$height = 54;
$quality = 100;
$text = 1;
Yii::import("application.extensions.barcode.*");
foreach ($prd as $key => $p):
    if ($tipo == 1):
        $cod = substr($p["Cod_Mue"], 0, 7);
    else:
        $cod = substr($p["Cod_Mad"], 0, 7);
    endif;
    $cod = str_pad($cod, 7, "0", STR_PAD_LEFT);
    $location = Yii::getPathOfAlias("webroot") . '/img/' . $cod . ".jpg";
    barcode::Barcode39($cod, $width, $height, $quality, $text, $location);
    if ($key == 63): ?>
        <img class="col" src="<?= $location ?>">
    <?php else: ?>
        <img class="col" src="<?= $location ?>" style="margin-bottom: 13.2px;margin-right: 2px;">
    <?php
    endif;
endforeach;
?>