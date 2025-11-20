<?php
$nodoConHC = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.configuracion') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.hce') . '/configuracion.js') : null;
?>


<div class="page-wrapper">
    <?php if (Yii::app()->session['USU']['Per_Usu'] == 5): ?>
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <strong>Usuarios Registrados</strong>
                </div>
                <div class="panel-body">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-responsive table-striped">
                                <thead>
                                <tr>
                                    <th>Acc.</th>
                                    <th>D.N.I</th>
                                    <th>Usuario</th>
                                    <th>Permisos</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($usu as $u): ?>
                                    <tr>
                                        <td class="text-center">
                                            <a href="#" psw="<?php echo $u['Psw_Usu']; ?>"
                                               per="<?php echo $u['Per_Usu']; ?>" dni="<?php echo $u['Dni_Usu']; ?>"
                                               nom="<?php echo $u['Nom_Usu']; ?>" ape="<?php echo $u['Ape_Usu']; ?>"
                                               nroId="<?php echo $u['Id_Usu']; ?>" tag="lnk-edit-usu"><i
                                                        class="fa fa-edit"></i></a>
                                        </td>
                                        <td><?php echo $u['Dni_Usu']; ?></td>
                                        <td><?php echo $u['Nom_Usu'] . ' ' . $u['Ape_Usu']; ?></td>
                                        <td>
                                            <?php if ($u['Per_Usu'] == 3): ?>
                                                Turnos
                                            <?php endif; ?>
                                            <?php if ($u['Per_Usu'] == 4): ?>
                                                Historias Clinicas
                                            <?php endif; ?>
                                            <?php if ($u['Per_Usu'] == 5): ?>
                                                Todo
                                            <?php endif; ?>
                                            <?php if ($u['Per_Usu'] == 6): ?>
                                                Ver Historias Clinicas
                                            <?php endif; ?>
                                            <?php if ($u['Per_Usu'] == 7): ?>
                                                Historias Clinicas y Turnos
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-lg-12 text-right">
                            <a href="#" tag="lnk-usu">Nuevo Usuario <i class="fa fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <strong>Modulos de Consultas</strong>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <strong>Motivos</strong>
                            </div>
                            <div class="panel-body">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-responsive table-striped">
                                            <thead>
                                            <tr>
                                                <th>Detalle</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($mot as $m): ?>
                                                <tr>
                                                    <td><?php echo $m['Nom_Mot']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-footer">
                                <div class="row">
                                    <div class="col-lg-12 text-right">
                                        <a href="#" tag="lnk-mot">Nuevo Motivo <i class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <strong>Antecedentes</strong>
                            </div>
                            <div class="panel-body">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-responsive table-striped">
                                            <thead>
                                            <tr>
                                                <th>Detalle</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($ant as $a): ?>
                                                <tr>
                                                    <td><?php echo $a['Nom_Ant']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-footer">
                                <div class="row">
                                    <div class="col-lg-12 text-right">
                                        <a href="#" tag="lnk-ant">Nuevo Antecedente <i class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <strong>Medicaciones</strong>
                            </div>
                            <div class="panel-body">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-responsive table-striped">
                                            <thead>
                                            <tr>
                                                <th>Detalle</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($med as $m): ?>
                                                <tr>
                                                    <td><?php echo $m['Des_Medicacion']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-footer">
                                <div class="row">
                                    <div class="col-lg-12 text-right">
                                        <a href="#" tag="lnk-med">Nuevo Medicación <i class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel panel-default">
            <div class="panel-heading">
                <strong>Modulo Exámen Físico</strong>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <strong>T.A</strong>
                            </div>
                            <div class="panel-body">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-responsive table-striped">
                                            <thead>
                                            <tr>
                                                <th>Detalle</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($ta as $t): ?>
                                                <tr>
                                                    <td><?php echo $t['Nom_ExamenFisicoTa']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-footer">
                                <div class="row">
                                    <div class="col-lg-12 text-right">
                                        <a href="#" tag="lnk-ta">Nuevo T.A <i class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel panel-default">
            <div class="panel-heading">
                <strong>Modulo Diagonostico</strong>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <strong>Diagnosticos</strong>
                            </div>
                            <div class="panel-body">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-responsive table-striped">
                                            <thead>
                                            <tr>
                                                <th>Detalle</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($dia as $d): ?>
                                                <tr>
                                                    <td><?php echo $d['Nom_Diagnostico']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-footer">
                                <div class="row">
                                    <div class="col-lg-12 text-right">
                                        <a href="#" tag="lnk-dia">Nuevo Diagnostico <i class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <strong>Derivación</strong>
                            </div>
                            <div class="panel-body">
                                <div class="col-lg-12">
                                    <div class="table-responsive">
                                        <table class="table table-responsive table-striped">
                                            <thead>
                                            <tr>
                                                <th>Detalle</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($der as $d): ?>
                                                <tr>
                                                    <td><?php echo $d['Nom_Derivacion']; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="panel-footer">
                                <div class="row">
                                    <div class="col-lg-12 text-right">
                                        <a href="#" tag="lnk-der">Nuevo Derivación <i class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div id="mdl-add" class="modal fade" role="dialog">
        <div class="modal-dialog modal-md">
            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Registrar <span id="txt"></span></h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" class="form-control" value="" id="tipReg" name="tipReg">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Detallle</label>
                                <input type="text" class="form-control" maxlength="70" id="det" name="det">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-lg-12 text-right">
                            <button id="btn-reg" class="btn btn-success">Confirmar</button>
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
                        <input id="tip" name="tip" type="hidden">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="Nombre">Nombre</label>
                                    <input id="reg-nom" name="reg-nom" type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="ape">Apellido</label>
                                    <input id="reg-ape" name="reg-ape" type="text" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="dni">D.N.I.</label>
                                    <input id="reg-dni" name="reg-dni" type="text" class="form-control js-entero">
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="reg-nac">Permiso</label>
                                    <select class="form-control" id="reg-per" name="reg-per">
                                        <option value="0">Seleccione una opción</option>
                                        <option value="3">Turnos</option>
                                        <option value="4">Historias Clínicas</option>
                                        <option value="6">Ver Historias Clínicas</option>
                                        <option value="7">H. Clínicas y Turnos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="psw">Contraseña</label>
                                    <input id="reg-psw" value="" name="reg-psw" type="password"
                                           class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cps">Confirme Contraseña</label>
                                    <input id="reg-cps" value="" name="reg-cps" type="password"
                                           class="form-control">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <div class="row">
                        <div class="col-lg-8 text-left">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        </div>
                        <div class="col-lg-4 text-right">
                            <button class="btn btn-success" id="btn-registro">Confirmar</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</div>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.configuracion') . '.js') ?>">
</script>
