<?php

// uncomment the following to define a path alias
// Yii::setPathOfAlias('local','path/to/local-folder');
// This is the main Web application configuration. Any writable
// CWebApplication properties can be configured here.
return array(
    'basePath' => dirname(__FILE__) . DIRECTORY_SEPARATOR . '..',
    'name' => 'SEP - Servicio de Emergencias Privado',
    // preloading 'log' component
    'preload' => array('log'),
    // autoloading model and component classes
    'import' => array(
        'application.models.*',
        'application.components.*',
    ),
    'modules' => array(
    ),
    // application components
    'components' => array(
        'user' => array(
            'loginUrl' => array('login'),
            'allowAutoLogin' => true,
        ),
        'ePdf' => array(
            'class' => 'ext.yii-pdf.EYiiPdf',
            'params' => array(
                'HTML2PDF' => array(
                    'librarySourcePath' => 'application.vendor.html2pdf.*',
                    'classFile' => 'html2pdf.class.php', // For adding to Yii::$classMap
                )
            ),
        ),
        'Smtpmail' => array(
            'class' => 'application.extensions.smtpmail.PHPMailer',
            'Host' => "smtpout.secureserver.net",
            'Username' => 'sep@sep.com.ar',
            'Password' => 'Romancito10!',
            'Mailer' => 'SMTP',
            'Port' => 465,
            'SMTPAuth' => true,
        ),
        // uncomment the following to enable URLs in path-format
        'urlManager' => array(
            'urlFormat' => 'path',
            'showScriptName' => false,
            'caseSensitive' => false,
            'rules' => array(
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
                'turnos' => 'site/turnos',
                'nuevoturno' => 'site/nuevoturno',
                'validafecha' => 'site/validafecha',
                'validahora' => 'site/validahora',
                'gethorarios' => 'site/gethorarios',
                'registro' => 'site/registro',
                'validaRegistro' => 'site/AjaxValidaRegistro',
                'admin' => 'admin/index',
                'panelTurnos' => 'admin/turnos',
                'novedades' => 'admin/novedades',
                'nuevoProfesional' => 'admin/nuevoProfesional',
                'validaProfesional' => 'admin/AjaxValidaProfesional',
                'eliminarProfesional' => 'admin/eliminarProfesional',
                'Especialidad' => 'admin/Especialidad',
                'validaEspecialidad' => 'admin/AjaxValidaEspecialidad',
                'AjaxValidaNovedad' => 'admin/AjaxValidaNovedad',
                'usuariosRegistrados' => 'admin/UsuariosRegistrados',
                'eliminarUsuario' => 'admin/EliminarUsuario',
                'turnosProgramados' => 'admin/TurnosProgramados',
                'login' => 'site/Login',
                'logout' => 'site/Logout',
                'index' => 'site/Index',
                'servicios' => 'site/Servicios',
                'emergencias' => 'site/Emergencias',
                'validaLogin' => 'site/AjaxValidaLogin',
                'GetProfesionales' => 'site/GetProfesionales',
                'AjaxValidaTurno' => 'site/AjaxValidaTurno',
                'AjaxValidaSocio' => 'site/AjaxValidaSocio',
                'GetPlanes' => 'site/GetPlanes',
                'GetLocalidades' => 'site/GetLocalidades',
                'ConfirmarTurno' => 'site/ConfirmarTurno',
                'GetTurno' => 'site/GetTurno',
                'CancelarTurno' => 'site/CancelarTurno',
                'Novedad' => 'site/novedades',
                'Contacto' => 'site/contacto',
                'AjaxEnviarContacto' => 'site/AjaxEnviarContacto',
                'AjaxSugerirUsuarios' => 'admin/AjaxSugerirUsuarios',
                'Mail' => 'site/mailsend',
                'RecoveryPassword' => 'site/RecoveryPassword',
                'GetDiasLaborales' => 'site/getDiasLaborales',
                'AnularObraSocial' => 'admin/AnularObraSocial',
                'Socios' => 'site/Socios',
                'GetVacaciones' => 'site/GetVacaciones',
                'NuevasVacaciones' => 'admin/NuevasVacaciones',
                'Vacaciones' => 'admin/vacaciones',
                'AnularVacaciones' => 'admin/AnularVacaciones',
                'TurnosSinConfirmar' => 'admin/TurnosSinConfirmar',
                'ModificarUsuario' => 'admin/AjaxModificaUsuario',
                'GetTablaUsuariosRegistrados' => 'admin/GetTablaUsuariosRegistrados',
                'InsertarHce' => 'hce/InsertarHce',
                'HistoriasClinicas' => 'hce/HistoriasClinicas',
                'Configuracion' => 'hce/Configuracion',
                'InsertConfig' => 'hce/InsertConfig',
                'verHistoriaClinica' => 'hce/verHistoriaClinica',
                'GetTablaHce' => 'hce/GetTablaHce',
                'HceAjaxValidaRegistro' => 'hce/AjaxValidaRegistro',
                'AjaxUpdateUsuario' => 'hce/AjaxUpdateUsuario',
                'GeneraPdfHC' => 'hce/GeneraPdfHC',
                'SendFile' => 'hce/SendFile',
                'verTurnos' => 'site/VerTurnos',
                'wsGetEspecialidades' => 'ws/GetEspecialidades',
                'wsGetObraSocial' => 'ws/GetObraSocial',
                'wsGetPlanes' => 'ws/GetPlanes',
                'wsGetEspecialidadades' => 'ws/GetEspecialidadades',
                'wsGetProfesionales' => 'ws/GetProfesionales',
                'wsGetDiasLaborales' => 'ws/GetDiasLaborales',
                'wsGetVacaciones' => 'ws/GetVacaciones',
                'wsValidaFecha' => 'ws/ValidaFecha',
                'wsGethorarios' => 'ws/Gethorarios',
            ),
        ),
        // database settings are configured in database.php
        'db' => require(dirname(__FILE__) . '/database.php'),
        'errorHandler' => array(
            // use 'site/error' action to display errors
            'errorAction' => YII_DEBUG ? null : 'site/error',
        ),
        'session' => array(
            'class' => 'CDbHttpSession',
            'timeout' => 60 * 60 * 24 * 30 * 12 * 5,
        ),
        'log' => array(
            'class' => 'CLogRouter',
            'routes' => array(
                array(
                    'class' => 'application.extensions.class.MyFileLogRoute',
                    'levels' => 'error, warning, info',
                ),
                // uncomment the following to show log messages on web pages
                /*
                  array(
                  'class'=>'CWebLogRoute',
                  ),
                 */
            ),
        ),
    ),
    // application-level parameters that can be accessed
    // using Yii::app()->params['paramName']
    'params' => array(
        // this is used in contact page
        'adminEmail' => 'charruaafull@gmail.com',
    ),
    'language' => 'es',
    'sourceLanguage' => 'es',
    'timeZone' => 'America/Argentina/Buenos_Aires',
);
