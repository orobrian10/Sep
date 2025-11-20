<?php
$nodoProf = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.nuevoProf') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/nuevoProf.js') : null;
?>


<div class="container pt-30">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default border-panel card-view panel-refresh">
                <div class="panel-heading">
                    <div class="pull-left">
                        <?php $prof = ($upd) ? Consultas::getProfesional($upd) : ''; ?>
                        <strong><?php echo ($upd) ? 'Modificar profesional: ' . $prof['Nom_Med'] : 'Registrar un nuevo Profesional'; ?></strong>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <form name="frm-med" id="frm-med" action="NuevoProfesional" method="post">
                    <div class="panel-body">
                        <div id="pro-agregado" style="display: none;">
                            <div class="col-lg-12">
                                <div class="alert alert-success text-center">
                                    <?php if ($upd): ?>
                                        ¡ El profesional <span id="txt-pro"></span> fue modificado con éxito !
                                    <?php else: ?>
                                        ¡ El profesional <span id="txt-pro"></span> fue agregado con éxito !
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <input type="hidden" name="upd" id="upd" value="<?php echo ($upd) ? $upd : ''; ?>">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nom">Nombre y Apellido</label>
                                    <input type="text" id="nom" name="nom"
                                           value="<?php echo ($upd) ? trim($prof['Nom_Med']) : '' ?>"
                                           class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="esp">Especialidad</label>
                                    <select id="esp" name="esp" class="form-control">
                                        <option value=""></option>
                                        <?php foreach ($esp as $e): ?>
                                            <option value="<?php echo $e['Id_Esp']; ?>"><?php echo $e['Nom_Esp']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="hidden" id="espNro"
                                           value="<?php echo ($upd) ? $prof['Esp_Med'] : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="esp">Segunda Especialidad</label>
                                    <select id="esp2" name="esp2" class="form-control">
                                        <option value="0">No tiene</option>
                                        <?php foreach ($esp as $e): ?>
                                            <option value="<?php echo $e['Id_Esp']; ?>"><?php echo $e['Nom_Esp']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="hidden" id="espNro2"
                                           value="<?php echo ($upd) ? $prof['Es2_Med'] : '0' ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="mat">Tipo de Atención</label>
                                    <select type="text" id="ate" name="ate" class="form-control">
                                        <option value="1">Turnos</option>
                                        <option value="2">Orden de llegada</option>
                                        <option value="3">Turnos solo administración</option>
                                    </select>
                                    <input type="hidden" id="ateNro"
                                           value="<?php echo ($upd) ? $prof['Ate_Med'] : '1' ?>">
                                </div>
                            </div>
                            <div class="col-lg-12 divTat" style="display: none;">
                                <div class="form-group">
                                    <label for="mat">Detalle horarios en los que atiende por orden de
                                        llegada</label>
                                    <input type="text" id="tat" value="<?php echo ($upd) ? $prof['Tat_Med'] : '' ?>"
                                           name="tat" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-9">
                                    <label for="tel">Teléfono de Contacto</label>
                                    <input type="text" id="tel" name="tel"
                                           value="<?php echo ($upd) ? $prof['Tel_Med'] : '' ?>"
                                           class="form-control js-entero">
                                </div>
                                <div class="col-md-3">
                                    <label for="col">Color de ref.</label>
                                    <input type="color" id="col" name="col"
                                           value="<?php echo ($upd) ? $prof['Col_Med'] : '' ?>"
                                           class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="divObs">
                        <div class="panel-heading">
                            <strong>Obras Sociales</strong>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <?php foreach ($obs as $o): ?>
                                            <div class="col-lg-3">
                                                <table>
                                                    <tr>
                                                        <td style="width: 100%;">
                                                            <label><?php echo $o['Nom_Obs']; ?></label></td>
                                                        <td style="width: 10%;"><input type="checkbox"
                                                                                       class="checkObs"
                                                                                       tag="checkObs"
                                                                                       idObs="<?php echo $o['Id_Obs']; ?>">
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        <?php endforeach; ?>
                                        <input type="hidden" name="listaObs" id="listaObs"
                                               value="<?php echo ($upd) ? trim($prof['Obs_Med']) : '0' ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="divHor">
                        <div class="panel-heading">
                            <strong>Días Laborales</strong>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <table class="table table-responsive">
                                            <thead>
                                            <tr>
                                                <th style="width: 20%;">Día</th>
                                                <th style="width: 80%;">Hora</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td><input type="checkbox" <?php
                                                    if ($upd):
                                                        if (trim($prof['Lun_Med']) != '0' || $prof['Lun_Med']):
                                                            echo 'checked="true"';
                                                        endif;
                                                    endif; ?> tag="checkDia" dia="Lun">
                                                    Lunes
                                                </td>
                                                <td>
                                                    <?php foreach ($hor as $h): ?>
                                                        <label><?php echo $h['Nro_Hor']; ?></label>
                                                        <input type="checkbox" class="checkHor" tag="checkHorLun"
                                                               idHor="<?php echo $h['Id_Hor']; ?>">
                                                    <?php endforeach; ?>
                                                    <input value="<?php echo ($upd) ? trim($prof['Lun_Med']) : '' ?>"
                                                           type="hidden" name="horLun" id="horLun" value="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><input type="checkbox" tag="checkDia" <?php
                                                    if ($upd):
                                                        if (trim($prof['Mar_Med']) != '0' || $prof['Mar_Med']):
                                                            echo 'checked="true"';
                                                        endif;
                                                    endif; ?> dia="Mar">
                                                    Martes
                                                </td>
                                                <td>
                                                    <?php foreach ($hor as $h): ?>
                                                        <label><?php echo $h['Nro_Hor']; ?></label>
                                                        <input type="checkbox" class="checkHor" tag="checkHorMar"
                                                               idHor="<?php echo $h['Id_Hor']; ?>">
                                                    <?php endforeach; ?>
                                                    <input value="<?php echo ($upd) ? trim($prof['Mar_Med']) : '' ?>"
                                                           type="hidden" name="horMar" id="horMar" value="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><input type="checkbox" tag="checkDia" <?php
                                                    if ($upd):
                                                        if (trim($prof['Mie_Med']) != '0' || $prof['Mie_Med']):
                                                            echo 'checked="true"';
                                                        endif;
                                                    endif; ?> dia="Mie">
                                                    Miércoles
                                                </td>
                                                <td>
                                                    <?php foreach ($hor as $h): ?>
                                                        <label><?php echo $h['Nro_Hor']; ?></label>
                                                        <input type="checkbox" class="checkHor" tag="checkHorMie"
                                                               idHor="<?php echo $h['Id_Hor']; ?>">
                                                    <?php endforeach; ?>
                                                    <input value="<?php echo ($upd) ? trim($prof['Mie_Med']) : '' ?>"
                                                           type="hidden" name="horMie" id="horMie" value="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><input type="checkbox" tag="checkDia" <?php
                                                    if ($upd):
                                                        if (trim($prof['Jue_Med']) != '0' || $prof['Jue_Med']):
                                                            echo 'checked="true"';
                                                        endif;
                                                    endif; ?> dia="Jue">
                                                    Jueves
                                                </td>
                                                <td>
                                                    <?php foreach ($hor as $h): ?>
                                                        <label><?php echo $h['Nro_Hor']; ?></label>
                                                        <input type="checkbox" class="checkHor" tag="checkHorJue"
                                                               idHor="<?php echo $h['Id_Hor']; ?>">
                                                    <?php endforeach; ?>
                                                    <input value="<?php echo ($upd) ? trim($prof['Jue_Med']) : '' ?>"
                                                           type="hidden" name="horJue" id="horJue" value="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><input type="checkbox" tag="checkDia" <?php
                                                    if ($upd):
                                                        if (trim($prof['Vie_Med']) != '0' || $prof['Vie_Med']):
                                                            echo 'checked="true"';
                                                        endif;
                                                    endif; ?> dia="Vie">
                                                    Viernes
                                                </td>
                                                <td>
                                                    <?php foreach ($hor as $h): ?>
                                                        <label><?php echo $h['Nro_Hor']; ?></label>
                                                        <input type="checkbox" class="checkHor" tag="checkHorVie"
                                                               idHor="<?php echo $h['Id_Hor']; ?>">
                                                    <?php endforeach; ?>
                                                    <input value="<?php echo ($upd) ? trim($prof['Vie_Med']) : '' ?>"
                                                           type="hidden" name="horVie" id="horVie" value="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><input type="checkbox" tag="checkDia" <?php
                                                    if ($upd):
                                                        if (trim($prof['Sab_Med']) != '0' || $prof['Sab_Med']):
                                                            echo 'checked="true"';
                                                        endif;
                                                    endif; ?> dia="Sab">
                                                    Sábado
                                                </td>
                                                <td>
                                                    <?php foreach ($hor as $h): ?>
                                                        <label><?php echo $h['Nro_Hor']; ?></label>
                                                        <input type="checkbox" class="checkHor" tag="checkHorSab"
                                                               idHor="<?php echo $h['Id_Hor']; ?>">
                                                    <?php endforeach; ?>
                                                    <input value="<?php echo ($upd) ? trim($prof['Sab_Med']) : '' ?>"
                                                           type="hidden" name="horSab" id="horSab" value="0">
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-lg-6 col-xs-6">
                            <button class="btn btn-default"><i class="fa fa-undo"></i> Reiniciar</button>
                        </div>
                        <div class="col-lg-6 col-xs-6 text-right">
                            <button class="btn btn-success" id="btn-med"><i class="fa fa-check"></i> Confirmar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="row">
            <div class="panel panel-default border-panel card-view panel-refresh">
                <div class="panel-heading">
                    <div class="pull-left">
                        <strong>Profesionales Activos</strong>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-responsive table-bordered table-striped" id="tbl-med">
                            <thead>
                            <tr>
                                <th>Acc.</th>
                                <th>Nombre y Apellido</th>
                                <th>Teléfono de contacto</th>
                                <th>Tipo de Atención</th>
                                <th>Especialidad</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($med as $m): ?>
                                <tr>
                                    <td class="text-center"><a style="color:#000;" tag="lnk-eliminar"
                                                               id="<?php echo $m['Id_Med']; ?>"
                                                               nom="<?php echo $m['Nom_Med']; ?>"
                                                               title="Eliminar profesional" href="#"><i
                                                    class="fa fa-trash-o"></i></a> <a style="color:#000;"
                                                                                      title="Editar Profesional"
                                                                                      href="?upd=<?php echo $m['Id_Med']; ?>"><i
                                                    class="fa fa-edit"></i></a></td>
                                    <td><?php echo $m['Nom_Med']; ?></td>
                                    <td><?php echo $m['Tel_Med']; ?></td>
                                    <td><?php
                                        if ($m['Ate_Med'] == 1):
                                            echo "Turnos";
                                        endif;
                                        if ($m['Ate_Med'] == 2):
                                            echo "Orden de llegada";
                                        endif;
                                        if ($m['Ate_Med'] == 3):
                                            echo "Turnos desde Administración";
                                        endif;
                                        ?></td>
                                    <td><?php echo $m['Nom_Esp']; ?></td>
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
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.nuevoProf') . '.js') ?>">
</script>
