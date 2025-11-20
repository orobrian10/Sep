<?php
$nodoTur = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.generarTurno') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/generarTurno.js') : null;
?>


<div class="container pt-30">
    <div class="row">
        <div class="col-lg-12">

            <div class="panel panel-default border-panel card-view panel-refresh">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Nuevo Turno</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="row">
                            <form name="frm-tur" id="frm-tur">
                                <input type="text" name="id" id="id" style="display:none;">
                                <div class="col-lg-4">
				<div class="col-xs-9">
                                        <div class="form-group">
                                            <label for="pac">DNI Paciente</label>
                                            <input type="text"
                                                   name="dni-pac"
                                                   id="dni-pac" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-xs-9">
                                        <div class="form-group">
                                            <label for="pac">Paciente</label>
                                            <input type="text"
                                                   name="pac"
                                                   id="pac" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-xs-3 text-center">
                                        <div class="form-group">
                                            <label for="pac" style="
    font-size: 10px;
">nuevo usuario</label>
                                            <button class="btn btn-default" id="lnk-reg" type="button"><i
                                                        class="fa fa-user fa-lg"></i>
                                            </button>
                                        </div>
                                    </div>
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
                                                <?php /* foreach ($pla as $p): */ ?><!--
                                            <option value="<?php /* echo $p['Id_Pla']; */ ?>"><?php /* echo $p['Nom_Pla']; */ ?></option>
                                            --><?php /* endforeach; */ ?>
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
                                                <?php /* foreach ($med as $m): */ ?><!--
                                                <option value="<?php /* echo $m['Id_Med']; */ ?>"><?php /* echo $m['Nom_Med']; */ ?></option>
                                            --><?php /* endforeach; */ ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 div-pre-fec text-center" style="display: none;">
                                    <br><br>
                                    <i class="fa fa-spinner fa-spin" style="font-size:30px"></i>
                                </div>
                                <div class="col-lg-4 div-fec">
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
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button class="btn btn-success" id="btn-con-tur">Confirmar Turno</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="mdl-reg" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Registrar Usuario</h4>
            </div>
            <div class="modal-body">
                <form name="frm-reg" id="frm-reg" autocomplete="off">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="Nombre">Nombre</label>
                                <input id="reg-nom" name="reg-nom" type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="ape">Apellido</label>
                                <input id="reg-ape" name="reg-ape" type="text" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="dni">D.N.I.</label>
                                <input id="reg-dni" name="reg-dni" type="text"
                                       class="form-control js-entero">
                            </div>
                        </div>
                        <div class="col-lg-2 av">
                            <div class="form-group">
                                <label for="reg-nac">Fecha de Nacimiento</label>
                                <input id="reg-nac" value="01/01/1990" style="text-align:center;"
                                       name="reg-nac"
                                       type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="psw">Contraseña</label>
                                <input id="reg-psw" value="1" name="reg-psw" type="password"
                                       class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="cps">Confirme Contraseña</label>
                                <input id="reg-cps" value="1" name="reg-cps" type="password"
                                       class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="eml">Email</label>
                                <input id="reg-eml" value="sep@sep.com.ar" name="reg-eml" type="email"
                                       class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="cem">Confirme Email</label>
                                <input id="reg-cem" value="sep@sep.com.ar" name="reg-cem" type="email"
                                       class="form-control">
                            </div>
                        </div>
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="tel">Teléfono</label>
                                <input id="reg-tel" value="" name="reg-tel" type="text"
                                       class="form-control js-entero">
                            </div>
                        </div>
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="cel">Celular</label>
                                <input id="reg-cel" value="1" name="reg-cel" type="text"
                                       class="form-control js-entero">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="prov">Provincia</label>
                                <select id="reg-prov" name="reg-prov" class="form-control">
                                    <option value="">Seleccione una opción</option>
                                    <?php
                                    $pro = Consultas::getProvincias();
                                    foreach ($pro as $p):
                                        ?>
                                        <option value="<?php echo $p['Id_Pro']; ?>"><?php echo $p['Nom_Pro']; ?></option>
                                    <?php
                                    endforeach;
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 av">
                            <div class="form-group">
                                <label for="ciu">Localidad</label>
                                <select id="reg-ciu" name="reg-ciu" class="form-control">
                                    <option value="">Seleccione una opción</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 av" id="vis">
                            <div class="form-group">
                                <label for="dir">Dirección</label>
                                <input id="reg-dir" value="-" name="reg-dir" type="text"
                                       class="form-control">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-lg-4 text-left">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                    </div>
                    <div class="col-lg-4 text-center">
                        <button type="button" id="btn-av" class="btn btn-info">Mostrar campos avanzados
                        </button>
                    </div>
                    <div class="col-lg-4 text-right">
                        <button class="btn btn-success" id="btn-registro">Confirmar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.generarTurno') . '.js') ?>">
</script>