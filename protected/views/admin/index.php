<?php
$nodoIni = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.index') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/index.js') : null;
?>


<div class="container pt-30">
    <div class="row">
        <div class="col-lg-4">
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default border-panel card-view panel-refresh">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Turnos de Hoy</h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-responsive table-bordered table-striped" id="tbl-med">
                                    <thead>
                                    <tr>
                                        <th>Profesional/Paciente</th>
                                        <th>Hora</th>
                                        <th>Especialidad</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    if ($tur):
                                        $prof = $tur[0]['Nom_Med'];
                                        ?>
                                        <tr class="success">
                                            <td><strong><?php echo $prof; ?></strong></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <?php
                                        foreach ($tur as $t):
                                            if ($t['Nom_Med'] == $prof):
                                                ?>
                                                <tr>
                                                    <td><?php echo ucwords($t['Nom_Usu'] . ' ' . $t['Ape_Usu']); ?></td>
                                                    <td><?php echo $t['Nro_Hor']; ?></td>
                                                    <td><?php echo $t['Nom_Esp']; ?></td>
                                                </tr>
                                            <?php
                                            else:
                                                ?>
                                                <tr class="success">
                                                    <td><strong><?php echo $t['Nom_Med']; ?></strong></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                                <tr>
                                                    <td><?php echo ucwords($t['Nom_Usu'] . ' ' . $t['Ape_Usu']); ?></td>
                                                    <td><?php echo $t['Nro_Hor']; ?></td>
                                                    <td><?php echo $t['Nom_Esp']; ?></td>
                                                </tr>
                                            <?php
                                            endif;
                                            $prof = $t['Nom_Med'];
                                        endforeach;
                                    endif;
                                    ?>
                                    </tbody>
                                </table>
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
                                <h6 class="panel-title txt-dark">Profesionales Activos</h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-responsive table-bordered table-striped" id="tbl-med">
                                    <thead>
                                    <tr>
                                        <th>Nombre y Apellido</th>
                                        <th>Especialidad</th>
                                        <th>Ref.</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($med as $m): ?>
                                        <tr>
                                            <td><?php echo $m['Nom_Med']; ?></td>
                                            <td><?php echo $m['Nom_Esp']; ?><?php echo ($m['Es2_Med'] != 0) ? '/ ' . Consultas::getCampoEspecialidad($m['Es2_Med']) : ''; ?></td>
                                            <td style="width: 4%; background-color: <?php echo $m['Col_Med']; ?>"></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="panel panel-default">
                <div class="panel panel-default border-panel card-view panel-refresh">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Calendario de Turnos</h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="mdl-tur" class="modal fade" role="dialog">
        <div class="modal-dialog modal-xs">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Paciente: <span id="txt-pac" style="font-weight: bold;"></span></h4>
                </div>
                <div class="modal-body" style="font-size: 16px;">
                    Especialidad: <strong><span id="txt-esp"></span></strong><br>
                    Profesional: <strong><span id="txt-pro"></span></strong><br>
                    Fecha: <strong><span id="txt-fec"></span></strong><br>
                    Hora: <strong><span id="txt-hor"></span></strong><br>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-lg-12 text-right">
                            <button class="btn btn-success" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script type="text/javascript"
            src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.index') . '.js') ?>">
    </script>
