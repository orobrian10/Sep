<header class="bg-white doc-header">
    <div class="head-contact clearfix">
        <div class="container">
            <ul class="nav-top pull-left">

            </ul>

            <ul class="contact pull-right">
                <li><a href="#"><i class="fa fa-phone"></i>Emergencias <span style="color:red;font-weight: bold;">445-4445</span></a></li>
                <li><a href="#"><i class="fa fa-envelope"></i>administracion@sep.com.ar</a></li>
		<li><a href="#"><i class="fa fa-envelope"></i>sep@sep.com.ar</a></li>
                <?php if (isset(Yii::app()->session['USU']['Nom_Usu'])): ?>
                    <li><i class="fa fa-user"></i>Bienvenido <?php echo Yii::app()->session['USU']['Nom_Usu'] ?></li>
                    <li><i class="fa fa-list-alt"></i><a href="verTurnos">Mis turnos</a></li>
                    <li><i class="fa fa-close"></i><a href="logout">Salir</a></li>
                <?php else: ?>
<!--                <li><a href="login"><i class="fa fa-sign-in" aria-hidden="true"></i>Ingresar</a></li>-->
                <?php endif; ?>
            </ul>

        </div>
    </div>


    <nav id="sticktop">
        <div class="container">

            <a href="index" class="text-left logo"><img src="img/logo.jpg" alt=""></a>
            <ul class="socials">
                <li><a href="#" class="fb"><i class="fa fa-facebook-f"></i></a></li>
                <li><a href="#" class="twitter"><i class="fa fa-twitter"></i></a></li>
            </ul>
            <a href="#" class="nav-triger"><span class="fa fa-navicon"></span></a>
            <ul class="main-menu">
                <li class="<?php echo (isset($inicio) && $inicio) ? 'active' : ''; ?>"><a href="index">Inicio</a></li>
<!--                --><?php //if (!isset(Yii::app()->session['USU'])):  ?>
<!--                <li class="--><?php //echo (isset($registro) && $registro) ? 'active' : ''; ?><!--"><a href="registro">Registrate</a></li>-->
<!--                --><?php //endif;  ?>
                <li class="<?php echo (isset($servicios) && $servicios) ? 'active' : ''; ?>"><a href="servicios">Servicios</a></li>
                <li class="<?php echo (isset($turnos) && $turnos) ? 'active' : ''; ?>"><a href="turnos">SOLICITAR TURNO</a></li>
                <li class="<?php echo (isset($contacto) && $contacto) ? 'active' : ''; ?>"><a href="contacto">Contacto</a></li>
            </ul>
        </div>
    </nav>
</header>