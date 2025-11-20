<?php
$contacto = true;
require Yii::getPathOfAlias('application.views.layouts.header') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.contacto') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.site') . '/contacto.js') : null;
?>
<script src="https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=false"></script>

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2928.9090613738526!2d-65.03572928453075!3d-42.76912847916147!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xbe024a9e7e078e45%3A0xb6d7ad54472de88e!2sSarmiento+125%2C+U9120+Puerto+Madryn%2C+Chubut!5e0!3m2!1ses!2sar!4v1565450177442!5m2!1ses!2sar" width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe>

<section class="">
    <div class="container">
        <div class="row">
            <div class="col-md-9 col-sm-8 no-pad">
                <div class="contact-form bg-white">
                    <div class="pad">
                        <div class="reply-wrapper">
                            <h3 class="text-uppercase color-blue">Contactanos</h3>
                            <p>
                            <p><strong>SEP - Servicio de Emergencias Privado</strong></p>
                            <p>Sarmiento 125 -  Puerto Madryn, Chubut</p>
                            <p>
                                SEP cuenta con tres líneas telefónicas para que puedas realizar cualquier consulta acerca de los
                                beneficios de ser socio ó sacar turno para los consultorios.<br>
                                Los teléfonos son:<br> <i class="fa fa-phone" aria-hidden="true"></i> <strong>(0280) 4454-444, 4450-700 y 4470-111 – INTERNOS 210 y 209</strong><br>
                                Para la solicitud del servicio de urgencia dispones de un número exclusivo las 24 horas los 365 días del año 4454445.
                            </p>
                            Para más información, pedir presupuestos o dejarnos tu CV podes escribirnos a:
                            <p><i class="fa fa-envelope" aria-hidden="true"></i> <strong>sep@sep.com.ar</strong></p>

                            </p>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 color-white no-pad">
                <div class="contact-box bg-blue1">
                    <h5 class="text-bold">Servicio de Emergencias Privado</h5>
                    <p>Teléfonos: (0280)<br>
                        4454-444<br>
                        4450-700<br>
                        4470-111<br>
                        INTERNOS 210 y 209<br>
                        Email : sep@sep.com.ar<br>
                        Sarmiento 125 - Puerto Madryn</p>
                </div>

                <div class="contact-box bg-blue3">
                    <h5 class="text-bold">A tu servicio las 24hs</h5>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require Yii::getPathOfAlias('application.views.layouts.footer') . '.php';
?>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.contacto') . '.js') ?>">
</script>
