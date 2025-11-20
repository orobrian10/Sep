<?php
$nodoNov = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.novedades') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/novedades.js') : null;
?>


<div class="page-wrapper">
    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong>Nueva novedad</strong>
                    </div>
                    <div class="panel-body">
                        <form name="frm-nov" id="frm-nov" action="NuevaNovedad" method="post">
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-lg-12">
                                        <label for="tit">Titulo</label>
                                        <input type="text" id="tit" name="tit" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-lg-12">
                                        <label for="txt">Texto</label>
                                        <textarea id="txt" name="txt" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-lg-6 col-xs-6">
                                <button class="btn btn-default"><i class="fa fa-undo"></i> Reiniciar</button>
                            </div>
                            <div class="col-lg-6 col-xs-6 text-right">
                                <button class="btn btn-success" id="btn-nov"><i class="fa fa-check"></i> Confirmar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.novedades') . '.js') ?>">
</script>
