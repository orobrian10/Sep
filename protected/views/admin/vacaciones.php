<?php
$nodoVac = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.vacaciones') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/vacaciones.js') : null;
?>


<div class="container pt-30">
    <div class="col-lg-6">
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default border-panel card-view panel-refresh">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <strong>Anular fechas por vacaciones</strong>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-body">
                        <form name="frm-vac" id="frm-vac" action="NuevasVacaciones" method="post">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="med"> Profesional</label>
                                        <select name="med" id="med" class="form-control">
                                            <option value="">Seleccione una opción</option>
                                            <?php foreach ($med as $m): ?>
                                                <option value="<?php echo $m['Id_Med'] ?>"><?php echo $m['Nom_Med'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fde">Fecha desde</label>
                                        <input type="text" autocomplete="off" name="fde" id="fde" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fha">Fecha Hasta</label>
                                        <input type="text" autocomplete="off" name="fha" id="fha" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-lg-6 col-xs-6"></div>
                            <div class="col-lg-6 col-xs-6 text-right">
                                <button class="btn btn-success" id="btn-vac"><i class="fa fa-check"></i> Confirmar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel panel-default border-panel card-view panel-refresh">
            <div class="panel-heading">
                <div class="pull-left">
                    <strong>Próximas vacaciones</strong>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-body">
                <table class="table table-responsive table-bordered table-striped" id="tbl-obs">
                    <thead>
                    <tr>
                        <th style="width: 5%;">Acc.</th>
                        <th>Profesional</th>
                        <th>Desde</th>
                        <th>Hasta</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($vac as $v): ?>
                        <?php $nomMed = Consultas::getCampoProfesional($v['Med_Vac']); ?>
                        <tr>
                            <td><a href="#" id="<?php echo $v['Id_Vac'] ?>" nom="<?php echo $nomMed; ?>"
                                   tag="lnk-eliminar"><i
                                            class="fa fa-trash-o"></a></td>
                            <td><?php echo $nomMed;; ?></td>
                            <td><?php echo $v['Fde_Vac']; ?></td>
                            <td><?php echo $v['Fha_Vac']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script type="text/javascript"
            src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.vacaciones') . '.js') ?>">
    </script>
