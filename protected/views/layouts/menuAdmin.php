<!-- Top Menu Items -->
<nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="nav-wrap">
        <div class="mobile-only-brand pull-left">
            <div class="nav-header pull-left">
                <div class="logo-wrap">
                    <a href="index">
                        <img class="brand-img" src="<?php echo Yii::app()->request->baseUrl; ?>/img/logo.jpg">
                        <span class="brand-text"><img src="<?php echo Yii::app()->request->baseUrl; ?>/img/logo.jpg"
                                alt="brand" /></span>
                    </a>
                </div>
            </div>
            <a id="toggle_nav_btn" class="toggle-left-nav-btn inline-block ml-20 pull-left"
                href="javascript:void(0);"><i class="zmdi zmdi-menu"></i></a>
            <a id="toggle_mobile_search" data-toggle="collapse" data-target="#search_form" class="mobile-only-view"
                href="javascript:void(0);"><i class="zmdi zmdi-search"></i></a>
            <a id="toggle_mobile_nav" class="mobile-only-view" href="javascript:void(0);"><i
                    class="zmdi zmdi-more"></i></a>
        </div>
        <div id="mobile_only_nav" class="mobile-only-nav pull-right">
            <ul class="nav navbar-right top-nav pull-right">

                <li class="dropdown alert-drp">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i
                            class="zmdi zmdi-notifications top-nav-icon"></i><span
                            class="top-nav-icon-badge"></span></a>
                    <ul class="dropdown-menu alert-dropdown" data-dropdown-in="bounceIn" data-dropdown-out="bounceOut">
                        <li>
                            <div class="notification-box-head-wrap">
                                <span class="notification-box-head pull-left inline-block">Notificaciones</span>
                                <a class="txt-danger pull-right clear-notifications inline-block"
                                    href="javascript:void(0)"> borrar </a>
                                <div class="clearfix"></div>
                                <hr class="light-grey-hr ma-0" />
                            </div>
                        </li>
                        <li>
                            <div class="streamline message-nicescroll-bar">
                                <div class="sl-item">
                                    <a href="javascript:void(0)">
                                        <div class="icon bg-green">
                                            <i class="ti-briefcase "></i>
                                        </div>
                                        <div class="sl-content">
                                            <span
                                                class="inline-block capitalize-font  pull-left truncate head-notifications">
                                                Versi�n actualizada</span>
                                            <span
                                                class="inline-block font-11  pull-right notifications-time">ahora</span>
                                            <div class="clearfix"></div>
                                            <p class="truncate">Estas disfrutando de SysTurnos v2.0</p>
                                        </div>
                                    </a>
                                </div>
                                <hr class="light-grey-hr ma-0" />
                            </div>
                        </li>
                    </ul>
                </li>
                <li class="dropdown auth-drp">
                    <a href="#" class="dropdown-toggle pr-0" data-toggle="dropdown"><span
                            class="user-auth-name inline-block">Bienvenido
                            <?php echo Yii::app()->session['USU']['Nom_Usu']; ?> <span
                                class="ti-angle-down"></span></span></a>
                    <ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX"
                        data-dropdown-out="flipOutX">
                        <li>
                            <a href="<?php echo Yii::app()->request->baseUrl; ?>/logout"><i
                                    class="zmdi zmdi-power"></i><span>Desconectar</span></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- /Top Menu Items -->

<?php

$action = Yii::app()->controller;
$name = $action->id;
if ($name == 'admin' || $name == 'hce'): ?>
    <!-- Left Sidebar Menu -->
    <div class="fixed-sidebar-left">
        <ul class="nav navbar-nav side-nav nicescroll-bar">
            <li class="navigation-header">
                <span>Main</span>
                <hr />
            </li>
            <li>
                <a class="<?php echo (isset($nodoIni) && $nodoIni == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/" data-toggle="collapse"
                    data-target="#dashboard_dr">
                    <div class="pull-left"><i class="ti-dashboard mr-20"></i><span class="right-nav-text">Inicio</span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <li>
                <a class="<?php echo (isset($nodoTur) && $nodoTur == true) ? 'active' : ''; ?>" href="javascript:void(0);"
                    data-toggle="collapse" data-target="#ecom_dr">
                    <div class="pull-left"><i class="ti-shopping-cart  mr-20"></i><span class="right-nav-text">Turnos</span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
                <ul id="ecom_dr" class="collapse collapse-level-1">
                    <li>
                        <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/generarTurno">Nuevo Turno</a>
                        <a href="<?php echo Yii::app()->request->baseUrl; ?>/admin/turnos">Consultar Turnos</a>
                    </li>
                </ul>
            </li>
            <li>
                <a class="<?php echo (isset($nodoProf) && $nodoProf == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/nuevoprofesional" data-toggle="collapse"
                    data-target="#app_dr">
                    <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Profesionales </span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <li>
                <a class="<?php echo (isset($nodoEsp) && $nodoEsp == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/especialidad" data-toggle="collapse"
                    data-target="#app_dr">
                    <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Especialidades </span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <li>
                <a class="<?php echo (isset($nodoObs) && $nodoObs == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/obrasocial" data-toggle="collapse"
                    data-target="#app_dr">
                    <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Obras Sociales </span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <li>
                <a class="<?php echo (isset($nodoVac) && $nodoVac == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/vacaciones" data-toggle="collapse"
                    data-target="#app_dr">
                    <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Vacaciones </span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <li>
                <a class="<?php echo (isset($nodoTurS) && $nodoTurS == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/turnossinconfirmar" data-toggle="collapse"
                    data-target="#app_dr">
                    <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Turnos sin confirmar
                        </span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <li>
                <a class="<?php echo (isset($nodoUsu) && $nodoUsu == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/usuariosRegistrados" data-toggle="collapse"
                    data-target="#app_dr">
                    <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Usuarios Registrados
                        </span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <li>
                <a class="<?php echo (isset($nodoUsu) && $nodoUsu == true) ? 'active' : ''; ?>"
                    href="<?php echo Yii::app()->request->baseUrl; ?>/admin/reporteSocios">
                    <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Socios
                        </span>
                    </div>
                    <div class="pull-right"><i class="ti-angle-down"></i></div>
                    <div class="clearfix"></div>
                </a>
            </li>
            <?php if (Yii::app()->session['USU']['Per_Usu'] == 4 || Yii::app()->session['USU']['Per_Usu'] == 5 || Yii::app()->session['USU']['Per_Usu'] == 7): ?>
                <li>
                    <a class="<?php echo (isset($nodoHC) && $nodoHC == true) ? 'active' : ''; ?>"
                        href="<?php echo Yii::app()->request->baseUrl; ?>/HistoriasClinicas" data-toggle="collapse"
                        data-target="#app_dr">
                        <div class="pull-left"><i class="ti-image mr-20"></i><span class="right-nav-text">Historias
                                Clinicas</span>
                        </div>
                        <div class="pull-right"><i class="ti-angle-down"></i></div>
                        <div class="clearfix"></div>
                    </a>
                </li>

                <li>
                    <a class="<?php echo (isset($nodoTur) && $nodoTur == true) ? 'active' : ''; ?>" href="javascript:void(0);"
                        data-toggle="collapse" data-target="#ecom_dr">
                        <div class="pull-left"><i class="ti-shopping-cart  mr-20"></i><span class="right-nav-text">Historias
                                Clinicas</span>
                        </div>
                        <div class="pull-right"><i class="ti-angle-down"></i></div>
                        <div class="clearfix"></div>
                    </a>
                    <ul id="ecom_dr" class="collapse collapse-level-1">
                        <li>
                            <a href="<?php echo Yii::app()->request->baseUrl; ?>/HistoriasClinicas">Ingresar</a>
                            <a href="<?php echo Yii::app()->request->baseUrl; ?>/Configuracion">Parametros</a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>
        </ul>
    </div>
    <!-- /Left Sidebar Menu -->
<?php endif; ?>


<!--<div class="row">
            <div class="col-lg-12">
                <div class="alert alert-warning" style="background:#f44336;">
                                            Sistema se desactivara por falta de pago
                        </div></div></div> -->