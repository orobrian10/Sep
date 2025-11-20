<?php
$nodoUsu = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.usuariosReg') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/usuariosReg.js') : null;
?>

<div class="container pt-30">
    <div class="col-lg-12">
        <div class="panel panel-default border-panel card-view panel-refresh">
            <div class="panel-heading">
                <div class="pull-left">
                    <strong>Uusarios registrados</strong>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-responsive table-bordered table-striped" id="tbl-reg">
                        <thead>
                        <tr>
                            <th>Acc.</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Teléfono</th>
                            <th>Celular</th>
                            <th>Provincia</th>
                            <th>Localidad</th>
                            <th>Dirección</th>
                            <th>Email</th>
                            <th>Usuario</th>
                            <th>Contraseña</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php /*foreach ($usu as $u): */?><!--
                            <tr>
                                <td class="text-center"><a style="color:#000;" tag="lnk-eliminar" id="<?php /*echo $u['Id_Usu']; */?>" nom="<?php /*echo $u['Nom_Usu']; */?>" title="Eliminar Usuario" href="#"><i class="fa fa-trash-o"></i></a> <a style="color:#000;" tag="lnk-upd" nom="<?php /*echo ucwords($u['Nom_Usu']); */?>" ape="<?php /*echo ucwords($u['Ape_Usu']); */?>" tel="<?php /*echo $u['Tel_Usu']; */?>" cel="<?php /*echo $u['Cel_Usu']; */?>" pro="<?php /*echo $u['Pro_Usu']; */?>" loc="<?php /*echo $u['Ciu_Usu']; */?>" eml="<?php /*echo $u['Eml_Usu']; */?>" dir="<?php /*echo $u['Dir_Usu']; */?>" id="<?php /*echo $u['Id_Usu']; */?>" title="Editar Profesional" href="#"><i class="fa fa-edit"></i></a></td>
                                <td><?php /*echo ucwords($u['Nom_Usu']); */?></td>
                                <td><?php /*echo ucwords($u['Ape_Usu']); */?></td>
                                <td><?php /*echo $u['Tel_Usu']; */?></td>
                                <td><?php /*echo $u['Cel_Usu']; */?></td>
                                <td><?php /*echo Consultas::getProvincia($u['Pro_Usu']); */?></td>
                                <td><?php /*echo Consultas::getLocalidad($u['Ciu_Usu']); */?></td>
                                <td><?php /*echo ucwords($u['Dir_Usu']); */?></td>
                                <td><?php /*echo $u['Eml_Usu']; */?></td>
                            </tr>
                        --><?php /*endforeach; */?>
                        </tbody>
                    </table>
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
                        <h4 class="modal-title">Modificar Usuario</h4>
                    </div>
                    <div class="modal-body">
                        <form name="frm-reg" id="frm-reg" autocomplete="off">
                            <input id="reg-id" style="display:none;" readonly name="reg-id" type="text" class="form-control">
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
                            <div class="row" style="display:none;">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label for="dni">D.N.I.</label>
                                        <input id="reg-dni" readonly name="reg-dni" type="text" class="form-control js-entero">
                                    </div>
                                </div>
                                <div class="col-lg-2 av">
                                    <div class="form-group">
                                        <label for="reg-nac">Fecha de Nacimiento</label>
                                        <input id="reg-nac" readonly value="01/01/1990" style="text-align:center;" name="reg-nac"
                                               type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-3 av">
                                    <div class="form-group">
                                        <label for="psw">Contraseña</label>
                                        <input id="reg-psw" readonly value="1" name="reg-psw" type="password"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-3 av">
                                    <div class="form-group">
                                        <label for="cps">Confirme Contraseña</label>
                                        <input id="reg-cps" readonly value="1" name="reg-cps" type="password"
                                               class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 av">
                                    <div class="form-group">
                                        <label for="eml">Email</label>
                                        <input id="reg-eml" name="reg-eml" type="email"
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
                            <div class="row" style="display:none;">
                                <div class="col-lg-3 av">
                                    <div class="form-group">
                                        <label for="prov">Provincia</label>
                                        <select id="reg-prov" readonly name="reg-prov" class="form-control">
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
                                        <select id="reg-ciu" readonly name="reg-ciu" class="form-control">
                                            <option value="">Seleccione una opción</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 av" id="vis">
                                    <div class="form-group">
                                        <label for="dir">Dirección</label>
                                        <input id="reg-dir" readonly value="-" name="reg-dir" type="text" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <div class="row">
                            <div class="col-lg-6 text-left">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                            </div>
                            <div class="col-lg-6 text-right">
                                <button class="btn btn-success" id="btn-upd">Modificar</button>
                            </div>
                        </div>
                    </div>
                </div>


</div>
</div>

<script type="text/javascript" src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.usuariosReg') . '.js') ?>">
</script>
