<?php
$nodoEsp = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.nuevaEsp') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/nuevaEsp.js') : null;
?>

<div class="container pt-30">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default border-panel card-view panel-refresh">
                <div class="panel-heading">
                    <div class="pull-left">
                        <strong>Registrar una nueva Especialidad</strong>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <div id="esp-agregada" style="display: none;">
                        <div class="col-lg-12">
                            <div class="alert alert-success text-center">
                                ¡ La especialidad <span id="txt-esp"></span> fue agregada con éxito !
                            </div>
                        </div>
                    </div>
                    <form name="frm-med" id="frm-esp" action="NuevaEspecialidad" method="post">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label mb-10">Nombre</label>
                                    <input type="text" autocomplete="false"
                                           class="form-control"
                                           id="nom"
                                           name="nom">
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
                            <button class="btn btn-success" id="btn-esp"><i class="fa fa-check"></i> Confirmar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default border-panel card-view panel-refresh">
                <div class="panel-heading">
                    <div class="pull-left">
                        <strong>Especialidades</strong>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-responsive table-bordered table-striped" id="tbl-esp">
                            <thead>
                            <tr>
                                <th>Tipo</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($esp as $e): ?>
                                <tr>
                                    <td><?php echo $e['Nom_Esp']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.nuevaEsp') . '.js') ?>">
</script>
