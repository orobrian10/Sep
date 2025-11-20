<?php
require Yii::getPathOfAlias('application.views.layouts.header') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.login') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.site') . '/login.js') : null;
?>

<div class="head pt-30 pb-20">
    <div class="container">
        <ul class="bread-crumb">
            <li><a href="index">Inicio</a></li>
            <li><a href="servicios">Iniciar Sesión</a></li>
        </ul>
        <h3 class="text-uppercase">Ingresa para solicitar tu turno</h3>
    </div>
</div>

<section class="style-res">
    <div class="container">
        <div class="row">
            <div class="col-md-offset-2 col-md-8 col-sm-7">
                <div class="blog-post bg-white">
                    <div class="pad">
                        <form name="frm-log" id="frm-log" action="Login">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="dni">D.N.I.</label>
                                        <input id="dni" name="dni" type="text" class="form-control js-entero">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="psw">Contraseña</label>
                                        <input id="psw" name="psw" type="password" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <ul>
                                    <a href="registro"><li class="col-md-8"><i class="fa fa-user-plus"></i>Registrate</li></a>
                                    <li class="text-right"><span id="btn-mdl-rec-pass"
                                              style="cursor: pointer;"><i class="fa fa-user-secret"></i>Recuperar contraseña</span></li>
                                </ul>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-lg-6 col-xs-6 text-left">
                            </div>
                            <div class="col-lg-6 col-xs-6 text-right">
                                <button id="btn-aceptar" class="btn btn-primary">Ingresar</button>
                            </div>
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
                            <input id="cod-can" name="cod-can" type="text" maxlength="30"
                                   class="form-control js-entero">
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
                        <button type="button" id="btn-cancelar-turno" class="btn btn-danger">Confirmar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!--Modal para Recuperar Contraseña-->
<div id="mdl-rec-pass" class="modal fade" role="dialog">
    <div class="modal-dialog modal-xs">
        <div class="modal-content">
            <div class="modal-header">
                <strong>Recuperar contraseña</strong>
            </div>
            <div class="modal-body">
                <div class="row" id="laod-mail" style="display: none;">
                    <div class="col-lg-12 text-center">
                        <i class="fa fa-spinner fa-spin" style="font-size:30px"></i><br><br>
                        Cuando se cierre esta ventana, revise su correo.
                    </div>
                </div>
                <div class="row" id="frm-rec-pass">
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for="dni-rec">D.N.I.</label>
                            <input id="dni-rec" name="dni-rec" type="text" class="form-control js-entero">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="row">
                    <div class="col-lg-3 col-xs-6 text-left">
                        <button type="button" class="btn btn-default btn-block" data-dismiss="modal">Cerrar</button>
                    </div>
                    <div class="col-lg-6 hidden-xs"></div>
                    <div class="col-lg-3 col-xs-6 text-right">
                        <button type="button" id="btn-rec-pass" class="btn btn-success btn-block">Confirmar</button>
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
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.login') . '.js') ?>">
</script>
