<?php
$nodoTur = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.turnos') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/turnos.js') : null;
?>


<div class="container pt-30">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default border-panel card-view panel-refresh">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Buscar Turnos</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <form name="frm-bus-tur" id="frm-bus-tur" action="turnos" method="post">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label mb-10">D.N.I.</label>
                                    <input type="text" autocomplete="false"
                                           class="form-control js-entero"
                                           value="<?php echo (isset($pac)) ? $dni : ''; ?>" id="dni"
                                           name="dni">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label mb-10">Paciente</label>
                                    <input type="text" class="form-control"
                                           value="<?php echo (isset($pac)) ? $pac : ''; ?>" id="pac"
                                           name="pac">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label mb-10">Profesional</label>
                                    <select type="text" class="form-control" id="med" name="med">
                                        <option value="">Todos</option>
                                        <?php
                                        $med = Consultas::getMedicos();
                                        foreach ($med as $m): ?>
                                            <option <?php echo (isset($medX) && $m['Id_Med'] == $medX) ? 'selected' : '' ?>
                                                    value="<?php echo $m['Id_Med']; ?>"><?php echo $m['Nom_Med']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label mb-10">Especialidad</label>
                                    <select type="text" class="form-control" id="esp" name="esp">
                                        <option value="">Todas</option>
                                        <?php
                                        $esp = Consultas::getEspecialidades();
                                        foreach ($esp as $e): ?>
                                            <option <?php echo (isset($espX) && $e['Id_Esp'] == $espX) ? 'selected' : '' ?>
                                                    value="<?php echo $e['Id_Esp']; ?>"><?php echo $e['Nom_Esp']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label mb-10">Obra Social</label>
                                    <select type="text" class="form-control" value="1"
                                            id="obs"
                                            name="obs">
                                        <option value="">Todas</option>
                                        <?php
                                        $obs = Consultas::getObraSocial();
                                        foreach ($obs as $o): ?>
                                            <option <?php echo (isset($obsX) && $o['Id_Obs'] == $obsX) ? 'selected' : '' ?>
                                                    value="<?php echo $o['Id_Obs']; ?>"><?php echo $o['Nom_Obs']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label mb-10">Fecha desde</label>
                                    <input type="text" class="form-control text-center"
                                           value="<?php echo $fde; ?>"
                                           id="fde" name="fde">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label mb-10">Fecha hasta</label>
                                    <input type="text" class="form-control text-center"
                                           value="<?php echo $fha; ?>"
                                           id="fha" name="fha">
                                </div>
                            </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer">
                <button class="btn btn-success" id="btn-bus-tur"><i
                            class="fa fa-search"></i>
                    Buscar
                </button>
            </div>
        </div>
    </div>
</div>

<?php if (isset($tur)): ?>
<div class="container pt-30">
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default border-panel card-view panel-refresh">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Buscar Turnos</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-responsive table-striped table-bordered"
                               id="tbl-turnos">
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
                                <th>Otorgó</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($tur as $t): ?>
                                <tr>
                                    <td class="text-center">
                                        <?php if ($t['Fec_Tur'] >= date('Ymd')): ; ?>
                                            <a title="Cancelar Turno"
                                               nom="<?php echo ucwords($t['Nom_Usu'] . ' ' . $t['Ape_Usu']); ?>"
                                               cod="<?php echo $t['Cod_Tur']; ?>" href="#"
                                               tag="btn-cancelaTurno"><i class="fa fa-trash-o"></i></a>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?php echo sistema::numero_a_fecha($t['Fec_Tur']); ?></td>
                                    <td class="text-center"><?php echo $t['Nro_Hor']; ?></td>
                                    <td class="text-left"><?php echo ucwords($t['Nom_Usu'] . ' ' . $t['Ape_Usu']); ?></td>
                                    <td class="text-left"><?php echo $t['Nom_Obs']; ?></td>
                                    <td class="text-left"><?php echo $t['Nom_Pla']; ?></td>
                                    <td class="text-left"><?php echo $t['Nom_Med']; ?></td>
                                    <td class="text-left"><?php echo $t['Nom_Esp']; ?></td>
                                    <td class="text-left"><?php echo ($t['Gen_Tur']) ? Consultas::getNombreUsuarioId($t['Gen_Tur']) : ''; ?>
                                        - <?php echo ($t['Fge_Tur']) ? $t['Fge_Tur'] : ''; ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-lg-12">
                        <a href="turnos" class="btn btn-primary"><i class="fa fa-undo"></i> Reiniciar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.turnos') . '.js') ?>">
</script>