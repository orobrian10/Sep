<?php
$turnos = true;
require Yii::getPathOfAlias('application.views.layouts.header') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.turnos') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.site') . '/turnos.js') : null;
?>

<div class="head pt-30 pb-20">
    <div class="container">
        <ul class="bread-crumb">
            <li><a href="index">Inicio</a></li>
            <li><a href="turnos">Solicitar Turno</a></li>
        </ul>
        <h3 class="text-uppercase">Nuevo Turno</h3>
    </div>
</div>

<section class="style-res">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="row">
                    <div id="div-frm">
                        <form name="frm-tur" id="frm-tur">
                            <!--<div class="col-lg-12">
                                <div class="alert alert-info text-center">
                                    Recuerde que posterior a solicitar un turno, usted debe confirmar el mismo ingresando a su correo electrónico a través del mail que le envíaremos.
                                </div>
                            </div>-->
                            <div class="col-lg-4 col-xs-12">
                                <div class="col-xs-12">
                                    <div class="form-group">
                                        <label for="obs">Obra Social</label>
                                        <select name="obs" id="obs" class="form-control">
                                            <option value="">Seleccione una opción</option>
                                            <?php foreach ($obs as $o): ?>
                                                <option value="<?php echo $o['Id_Obs']; ?>"><?php echo $o['Nom_Obs']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 div-pla" style="display: none;">
                                    <div class="form-group">
                                        <label for="pla">Plan</label>
                                        <select name="pla" id="pla" class="form-control">
                                            <option value="">Seleccione una opción</option>
                                            <?php /*foreach ($pla as $p): */ ?><!--
                                        <option value="<?php /*echo $p['Id_Pla']; */ ?>"><?php /*echo $p['Nom_Pla']; */ ?></option>
                                    --><?php /*endforeach; */ ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 div-esp" style="display: none;">
                                    <div class="form-group">
                                        <label for="esp">Especialidad</label>
                                        <select name="esp" id="esp" class="form-control">
                                            <option value="">Seleccione una opción</option>
                                            <?php foreach ($esp as $e): ?>
                                                <option value="<?php echo $e['Id_Esp']; ?>"><?php echo $e['Nom_Esp']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xs-12 div-med" style="display: none;">
                                    <div class="form-group">
                                        <label for="med">Medico</label>
                                        <select name="med" id="med" class="form-control">
                                            <option value="">Seleccione una opción</option>
                                            <?php /*foreach ($med as $m): */ ?><!--
                                            <option value="<?php /*echo $m['Id_Med']; */ ?>"><?php /*echo $m['Nom_Med']; */ ?></option>
                                        --><?php /*endforeach; */ ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xs-12 div-pre-fec text-center" style="display: none;">
                                <br><br>
                                <i class="fa fa-spinner fa-spin" style="font-size:30px"></i>
                            </div>
                            <div class="col-lg-4 col-xs-12 div-fec">
                                <div class="col-lg-1 hidden-xs"></div>
                                <div class="col-lg-10 div-fec" style="display:none;">
                                    <label for="fec">Fecha</label>
                                    <div id="fec"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xs-12">
                                <div class="col-xs-12 div-hor" style="display: none;">
                                    <div class="form-group">
                                        <label for="hor">Horarios Disponibles</label>
                                        <!--<select class="form-control" name="hor" id="hor">
                                            <option value="">Seleccione una opción</option>
                                        </select>
                                        <select id="hor" class="form-control" name="hor" size="9">
                                            <option value="">Seleccione una opción</option>
                                        </select>-->
                                    </div>
                                </div>
                            </div>
                    </div>
                    </form>
                </div>
                <div id="tur-confirmado" style="display: none;">
                    <div class="col-lg-12">
                        <div class="alert alert-success text-center">
                            ¡ Su turno fue asignado con éxito ! <strong>Puede ver el detalle en la sección "Mis Turnos" del menú superior</strong>
                            <!--<strong>Recuerde que tiene <strong>dos horas</strong> para confirmar el mismo a través del email que le envíamos.</strong>-->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <div class="col-lg-6 col-xs-6">

                        </div>
                        <div class="col-lg-6 col-xs-6 text-right">
                            <button class="btn btn-success" id="btn-con-tur">Confirmar Turno</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Modal para Cancelar Turno-->
<div id="mdl-cancelar-turno" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xs">
        <div class="modal-content">
            <div class="modal-header">
                <strong>Cancelar Turno</strong>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="dni-can">D.N.I.</label>
                            <input id="dni-can" name="dni-can" type="text" class="form-control js-entero">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="cod-can">Código de Turno</label>
                            <input id="cod-can" name="cod-can" type="text" maxlength="40" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-lg-6 col-xs-6 text-left">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                    </div>
                    <div class="col-lg-6 col-xs-6 text-right">
                        <button type="button" id="btn-cancelar-turno" class="btn btn-danger">Confirmar Cancelación
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require Yii::getPathOfAlias('application.views.layouts.footer') . '.php';
?>
<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.turnos') . '.js') ?>">
</script>
