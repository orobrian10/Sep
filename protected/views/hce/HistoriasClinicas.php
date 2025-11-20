<?php
$nodoHc = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.HistoriasClinicas') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.hce') . '/HistoriasClinicas.js') : null;
?>


<div class="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <strong>Historias Clínicas Electronica</strong>
                </div>
                <div class="panel-body">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table id="tbl-hce" class="table table-responsive table-striped">
                                <thead>
                                <tr>
                                    <th>Acc.</th>
                                    <th>Nombre de Paciente</th>
                                    <th>Edad</th>
                                    <th>Obra Social</th>
                                    <th>Fecha inicio</th>
                                    <th>Fecha fin</th>
                                    <th>Profesional</th>
                                    <th>Estado</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php /*foreach ($hce as $h): */ ?><!--
                                    <tr>
                                        <td class="text-center">
                                            <a href="verHistoriaClinica?id=<?php /*echo $h['Id_Hce']; */ ?>"><i
                                                        class="fa fa-binoculars"></i></a>
                                            <i class="fa fa-file-pdf-o"></i>
                                        </td>
                                        <td><?php /*echo $h['Nom_Hce']; */ ?></td>
                                        <td><?php /*echo $h['Ano_Hce']; */ ?></td>
                                        <td><?php /*echo $h['Obs_Hce']; */ ?></td>
                                        <td><?php /*echo $h['Fec_Hce']; */ ?></td>
                                    </tr>
                                --><?php /*endforeach; */ ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-lg-12 text-right">
                            <?php if ((Yii::app()->session['USU']['Per_Usu'] == 4 && Yii::app()->session['DISPOSITIVO'] == 'tablet') || Yii::app()->session['USU']['Per_Usu'] == 5 || Yii::app()->session['USU']['Per_Usu'] == 7): ?>
                                <a href="hce" class="btn btn-success">Nueva Historia Clinica <i class="fa fa-plus"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.HistoriasClinicas') . '.js') ?>">
</script>
