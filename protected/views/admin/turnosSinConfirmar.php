<?php
$nodoTurS = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.turnosSinConfirmar') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/turnosSinConfirmar.js') : null;
?>


<div class="container pt-30">
    <div class="col-lg-12">
        <div class="panel panel-default border-panel card-view panel-refresh">
            <div class="panel-heading">
                <div class="pull-left">
                    <strong>Turnos sin confirmar</strong>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-responsive table-bordered table-striped" id="tbl-reg">
                        <thead>
                        <tr>
                            <th>Acc.</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Paciente</th>
                            <th>Obra Social</th>
                            <th>Plan</th>
                            <th>Profesional</th>
                            <th>Especialidad</th>
                            <th>Expira</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($tur as $t): ?>
                            <tr>
                                <td class="text-center"><a target="_parent" href="http://www.sep.com.ar/ConfirmarTurno?id=<?php echo $t['Cod_Tur']; ?>"><i class="fa fa-check"></i></a></td>
                                <td class="text-center"><?php echo sistema::numero_a_fecha($t['Fec_Tur']); ?></td>
                                <td class="text-center"><?php echo Consultas::getCampoHora($t['Hor_Tur']); ?></td>
                                <td><?php echo Consultas::getCampoPaciente($t['Usu_Tur']); ?></td>
                                <td><?php echo Consultas::getCampoObraSocial($t['Obs_Tur']); ?></td>
                                <td><?php echo Consultas::getCampoPlan($t['Pla_Tur']); ?></td>
                                <td><?php echo Consultas::getCampoProfesional($t['Med_Tur']); ?></td>
                                <td><?php echo Consultas::getCampoEspecialidad($t['Esp_Tur']); ?></td>
                                <td class="text-center"><?php echo date('H:i', strtotime($t['Tie_Tur'])); ?></td>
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

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.turnosSinConfirmar') . '.js') ?>">
</script>
