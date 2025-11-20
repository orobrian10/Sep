<?php
$nodoObs = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.obrasSociales') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/obrasSociales.js') : null;
?>

<div class="container pt-30">
    <?php if (isset($tip) && ($tip == 1 || $tip == 2)): ?>
        <div class="col-lg-12">
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-success">
                        <strong>Correcto!</strong> Has
                        agregado <?php echo ($tip == 1) ? 'una nueva Obra Social' : 'un nuevo Plan para la Obra Social: ' . Consultas::getCampoObraSocial($obs); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="col-lg-6">
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default border-panel card-view panel-refresh">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <strong>Registrar una nueva obra social</strong>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-body">
                        <form name="frm-obs" id="frm-obs" action="NuevaObraSocial" method="post">
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-lg-12">
                                        <label for="nom"> Nombre</label>
                                        <input type="text" id="nom" name="nom" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button class="btn btn-success" id="btn-obs"><i class="fa fa-check"></i> Confirmar
                                </button>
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
                            <strong>Registrar plan</strong>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-body">
                        <form name="frm-pla" id="frm-pla" action="NuevoPlan" method="post">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="nom"> Obra Social </label>
                                        <select id="obspla" name="obspla" class="form-control">
                                            <option value=""> Seleccione una Obra Social</option>
                                            <?php
                                            $obs = Consultas::getObraSocial();
                                            foreach ($obs as $o): ?>
                                                <option <?php echo (isset($obsX) && $o['Id_Obs'] == $obsX) ? 'selected' : '' ?>
                                                        value="<?php echo $o['Id_Obs']; ?>"><?php echo $o['Nom_Obs']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="nompla">Nombre del Plan</label>
                                        <input type="text" id="nompla" name="nompla" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button class="btn btn-success" id="btn-pla"><i class="fa fa-check"></i> Confirmar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $res = Consultas::getObraSocialPlanes(); ?>
    <div class="col-lg-6">
        <div class="panel panel-default border-panel card-view panel-refresh">
            <div class="panel-heading">
                <div class="pull-left">
                    <strong>Obras Sociales / Planes</strong>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-responsive table-bordered" id="tbl-obs">
                        <thead>
                        <tr>
                            <th style="width: 5%;">Acc.</th>
                            <th>Obra Social / Plan</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $obs = $res[0]['Nom_Obs']; ?>
                        <tr class="success" style="font-weight: bold;">
                            <td class="text-center"><a tag="lnk-eliminar" id="<?php echo $res[0]['Id_Obs']; ?>"
                                                       nom="<?php echo $res[0]['Nom_Obs']; ?>" href="#"><i
                                            class="fa fa-trash-o"></i></a></td>
                            <td><?php echo $obs; ?></td>
                        </tr>
                        <?php foreach ($res as $m):
                            if ($obs == $m['Nom_Obs']): ?>
                                <tr>
                                    <td></td>
                                    <td><?php echo $m['Nom_Pla']; ?></td>
                                </tr>
                            <?php else: ?>
                                <tr class="success" style="font-weight: bold;">
                                    <td class="text-center"><a tag="lnk-eliminar" id="<?php echo $m['Id_Obs']; ?>"
                                                               nom="<?php echo $m['Nom_Obs']; ?>" href="#"><i
                                                    class="fa fa-trash-o"></i></a></td>
                                    <td><?php echo $m['Nom_Obs']; ?></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td><?php echo $m['Nom_Pla']; ?></td>
                                </tr>
                            <?php endif;
                            $obs = $m['Nom_Obs'];
                        endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.obrasSociales') . '.js') ?>">
</script>
