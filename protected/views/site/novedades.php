<?php
require Yii::getPathOfAlias('application.views.layouts.header') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.novedades') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.site') . '/novedades.js') : null;
?>

<div class="row">
    <div class="col-lg-12 contenido">
        <div class="panel panel-default">
            <div class="panel-heading">
                <img src="img/novedades-header.png" class="img-responsive hidden-xs hidden-sm">
                <span class="hidden-lg hidden-md"><strong>Novedades</strong></span>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">
                        <strong><?php echo $res['Tit_Nov']; ?></strong>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-lg-12">
                        <?php echo $res['Txt_Nov']; ?>
                    </div>
                </div>
            </div>
            <div class="panel-footer text-right">
                <div class="row">
                    <div class="col-lg-12 text-right">
                        <a class="btn btn-info" href="index"><i class="fa fa-undo" aria-hidden="true"></i> Volver a inicio</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require Yii::getPathOfAlias('application.views.layouts.footer') . '.php';
?>

<script type="text/javascript" src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.novedades') . '.js') ?>">
</script>
