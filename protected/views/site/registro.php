<?php
$registro = true;
require Yii::getPathOfAlias('application.views.layouts.header') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.registro') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.site') . '/registro.js') : null;
?>

<div class="head pt-30 pb-20">
    <div class="container">
        <ul class="bread-crumb">
            <li><a href="index">Inicio</a></li>
            <li><a href="registro">Registrate</a></li>
        </ul>
        <h3 class="text-uppercase">Registrar Usuario</h3>
    </div>
</div>

<section class="style-res">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="blog-post bg-white">
                    <div class="pad">
                        <div id="div-reg">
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
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dni">D.N.I.</label>
                                            <input id="reg-dni" name="reg-dni" type="text"
                                                   class="form-control js-entero">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="reg-nac">Fecha de Nacimiento</label>
                                            <input id="reg-nac" style="text-align:center;" name="reg-nac" type="text"
                                                   class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="psw">Contraseña</label>
                                            <input id="reg-psw" name="reg-psw" type="password" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="cps">Confirme Contraseña</label>
                                            <input id="reg-cps" name="reg-cps" type="password" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="eml">Email</label>
                                            <input id="reg-eml" name="reg-eml" type="email" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="cem">Confirme Email</label>
                                            <input id="reg-cem" name="reg-cem" type="email" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="tel">Teléfono</label>
                                            <input id="reg-tel" name="reg-tel" type="text"
                                                   class="form-control js-entero">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="cel">Celular</label>
                                            <input id="reg-cel" name="reg-cel" type="text"
                                                   class="form-control js-entero">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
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
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="ciu">Localidad</label>
                                            <select id="reg-ciu" name="reg-ciu" class="form-control">
                                                <option value="">Seleccione una opción</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="dir">Dirección</label>
                                            <input id="reg-dir" name="reg-dir" type="text" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="con-registro" style="display: none;">
                            <div class="col-lg-12">
                                <div class="alert alert-success text-center">
                                    <strong>¡ Te registraste correctamente !</strong> <a href="/login"
                                                                                         style="color: #061a3a;font-weight: bold;text-decoration: none;">click
                                        aqui para Iniciar Sesión</a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 text-right">
                                <button class="btn btn-primary" id="btn-registro">Confirmar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php require Yii::getPathOfAlias('application.views.layouts.footer') . '.php'; ?>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.registro') . '.js') ?>">
</script>
