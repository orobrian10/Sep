<?php
$misturnos = true;
require Yii::getPathOfAlias('application.views.layouts.header') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.verTurnos') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.site') . '/verTurnos.js') : null;
?>

<div class="head pt-30 pb-20">
    <div class="container">
        <ul class="bread-crumb">
            <li><a href="index">Inicio</a></li>
            <li><a href="verTurnos">Mis turnos</a></li>
        </ul>
        <h3 class="text-uppercase">Mis Turnos</h3>
    </div>
</div>

<section class="style-res">
    <div class="container">
        <div class="row">
            <div class="col-sm-offset-2 col-sm-8">
                <div class="row">
                    <?php if (count($res) == 0): ?>
                        <div class="alert alert-info" role="alert">
                            Actualmente no tienes ningún turno. <a href="turnos"><strong>Solicitar
                                    turno</strong></a>
                        </div>
                    <?php else: ?>
                        <div class="blog-post bg-white">
                            <div class="pad">
                                <div class="table-responsive">
                                    <table class="table table-responsive table-striped">
                                        <thead>
                                        <tr>
                                            <th>Profesional</th>
                                            <th>Especialidad</th>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Acciones</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($res as $r): ?>
                                            <tr>
                                                <td><?php echo $r['Nom_Med']; ?></td>
                                                <td><?php echo $r['Nom_Esp']; ?></td>
                                                <td><?php echo sistema::numero_a_fecha($r['Fec_Tur']); ?></td>
                                                <td><?php echo $r['Nro_Hor']; ?></td>
                                                <td class="text-center">
                                                    <a title="Cancelar Turno" href="#" nomMed="<?php echo $r['Nom_Med']; ?>"
                                                       nomEsp="<?php echo $r['Nom_Esp']; ?>"
                                                       horTur="<?php echo $r['Nro_Hor']; ?>"
                                                       fecTur="<?php echo sistema::numero_a_fecha($r['Fec_Tur']); ?>"
                                                       nomUsu="<?php echo $r['Nom_Usu']; ?>"
                                                       apeUsu="<?php echo $r['Ape_Usu']; ?>"
                                                       cod="<?php echo $r['Cod_Tur']; ?>"
                                                       dni="<?php echo $r['Dni_Usu']; ?>"
                                                       tag="delTur"><i class="fa fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require Yii::getPathOfAlias('application.views.layouts.footer') . '.php';
?>
<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.verTurnos') . '.js') ?>">
</script>
