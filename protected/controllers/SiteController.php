<?php

class SiteController extends Controller
{

    public function filters()
    {
        //filtros para todos los actions
        return array(
            'accessControl',
        );
    }

    public function accessRules()
    {
        //phpinfo(); exit();
        //session.cookie_lifetime = 2592000
        //metodo usado por el filtro 'accessControl'
        return array(
            //TODOS TIENEN ACCESO A LA ACCION LOGIN, ERROR
            array(
                'allow',
                'actions' => array(
                    'Index',
                    'Registro',
                    'GetDiasLaborales',
                    'AjaxValidaRegistro',
                    'ValidaFecha',
                    'ValidaHora',
                    'GetHorarios',
                    'Error',
                    'Login',
                    'AjaxValidaLogin',
                    'Logout',
                    'GetProfesionales',
                    'AjaxValidaTurno',
                    'GetPlanes',
                    'GetLocalidades',
                    'ConfirmarTurno',
                    'GetTurno',
                    'CancelarTurno',
                    'Novedades',
                    'Contacto',
                    'AjaxEnviarContacto',
                    'MailSend',
                    'RecoveryPassword',
                    'Servicios',
                    'Emergencias',
                    'Socios',
                    'AjaxValidaSocio',
                    'GetVacaciones',
                    'CreateDateRange',
                ),
                'users' => array('*'),
            ),
            //TODAS LAS ACCIONES CON ACCESO PARA TODOS LOS USUARIOS LOGGEADOS //
            array(
                'allow',
                'actions' => array(
                    'Turnos',
                    'NuevoTurno',
                    'VerTurnos',
                ),
                'users' => array('@'),
            ),
            array(
                'allow',
                'actions' => array(

                ),
                'expression' => "Yii::app()->session['USU']['Per_Usu']==1",
            ),
            //NEGAMOS TODOS LOS USUARIOS
            array(
                'deny',
                'users' => array('*'),
            ),
        );
    }

    public function actionVerTurnos()
    {
        $res = Consultas::getTurnosUsuario();
        $this->render('verTurnos', array('res' => $res));
    }


    public function actionRecoveryPassword()
    {
        $res = false;
        $dni = Yii::app()->request->getParam('dni');
        $psw = Consultas::getRecoveryPassword($dni);
        if ($psw):
            $pass = $psw['Psw_Usu'];
            $username = $psw['Nom_Usu'];
            $email = trim($psw['Eml_Usu']);
            $asunto = 'Recuperar Clave';
            $res = self::actionMailSend($username, $pass, $asunto, $email);
        endif;
        echo CJSON::encode($res);
    }

    public function actionMailSend($username, $psw, $asunto, $email)
    {
        $from = 'sep@.com.ar';
        $to = $email;
        $message = self::bodyMessage($username, $psw);
        $mail = Yii::app()->Smtpmail;
        $mail->SetFrom($from, 'Sep.com.ar');
        $mail->Subject = $asunto;
        $mail->MsgHTML($message);
        $mail->AddAddress($to, "");
        if (!$mail->Send()) {
            return false;
        } else {
            return true;
        }
    }

    public function bodyMessage($username, $psw)
    {
        $mensaje = '<html>'
            . '<head>'
            . '<title>aa</title>'
            . '<style type="text/css">'
            . '/* ------------------------------------- 
		GLOBAL 
------------------------------------- */
* { 
	margin:0;
	padding:0;
}
* { font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif; }

img { 
	max-width: 100%; 
}
.collapse {
	margin:0;
	padding:0;
}
body {
	-webkit-font-smoothing:antialiased; 
	-webkit-text-size-adjust:none; 
	width: 100%!important; 
	height: 100%;
}


/* ------------------------------------- 
		ELEMENTS 
------------------------------------- */
a { color: #2BA6CB;}

.btn {
	text-decoration:none;
	color: #FFF;
	background-color: #666;
	padding:10px 16px;
	font-weight:bold;
	margin-right:10px;
	text-align:center;
	cursor:pointer;
	display: inline-block;
}

p.callout {
	padding:15px;
	background-color:#f5a1a1;
	margin-bottom: 15px;
}

p.callout2 {
	padding:15px;
	background-color:#ecf8ff;
	margin-bottom: 15px;
}

.callout a {
	font-weight:bold;
	color: #2BA6CB;
}

table.social {
/* 	padding:15px; */
	background-color: #ebebeb;
	
}
.social .soc-btn {
	padding: 3px 7px;
	font-size:12px;
	margin-bottom:10px;
	text-decoration:none;
	color: #FFF;font-weight:bold;
	display:block;
	text-align:center;
}
a.fb { background-color: #3B5998!important; }
a.tw { background-color: #1daced!important; }
a.gp { background-color: #DB4A39!important; }
a.ms { background-color: #000!important; }

.sidebar .soc-btn { 
	display:block;
	width:100%;
}

/* ------------------------------------- 
		HEADER 
------------------------------------- */
table.head-wrap { width: 100%;}

.header.container table td.logo { padding: 15px; }
.header.container table td.label { padding: 15px; padding-left:0px;}


/* ------------------------------------- 
		BODY 
------------------------------------- */
table.body-wrap { width: 100%;}


/* ------------------------------------- 
		FOOTER 
------------------------------------- */
table.footer-wrap { width: 100%;	clear:both!important;
}
.footer-wrap .container td.content  p { border-top: 1px solid rgb(215,215,215); padding-top:15px;}
.footer-wrap .container td.content p {
	font-size:10px;
	font-weight: bold;
	
}


/* ------------------------------------- 
		TYPOGRAPHY 
------------------------------------- */
h1,h2,h3,h4,h5,h6 {
font-family: "HelveticaNeue-Light", "Helvetica Neue Light", "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif; line-height: 1.1; margin-bottom:15px; color:#000;
}
h1 small, h2 small, h3 small, h4 small, h5 small, h6 small { font-size: 60%; color: #6f6f6f; line-height: 0; text-transform: none; }

h1 { font-weight:200; font-size: 44px;}
h2 { font-weight:200; font-size: 37px;}
h3 { font-weight:500; font-size: 27px;}
h4 { font-weight:500; font-size: 23px;}
h5 { font-weight:900; font-size: 17px;}
h6 { font-weight:900; font-size: 17px; text-transform: uppercase; color:#444;}

.collapse { margin:0!important;}

p, ul { 
	margin-bottom: 10px; 
	font-weight: normal; 
	font-size:14px; 
	line-height:1.6;
}
p.lead { font-size:17px; }
p.last { margin-bottom:0px;}

ul li {
	margin-left:5px;
	list-style-position: inside;
}

/* ------------------------------------- 
		SIDEBAR 
------------------------------------- */
ul.sidebar {
	background:#ebebeb;
	display:block;
	list-style-type: none;
}
ul.sidebar li { display: block; margin:0;}
ul.sidebar li a {
	text-decoration:none;
	color: #666;
	padding:10px 16px;
/* 	font-weight:bold; */
	margin-right:10px;
/* 	text-align:center; */
	cursor:pointer;
	border-bottom: 1px solid #777777;
	border-top: 1px solid #FFFFFF;
	display:block;
	margin:0;
}
ul.sidebar li a.last { border-bottom-width:0px;}
ul.sidebar li a h1,ul.sidebar li a h2,ul.sidebar li a h3,ul.sidebar li a h4,ul.sidebar li a h5,ul.sidebar li a h6,ul.sidebar li a p { margin-bottom:0!important;}



/* --------------------------------------------------- 
		RESPONSIVENESS
		Nuke it from orbit. It\'s the only way to be sure. 
------------------------------------------------------ */

/* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
.container {
	display:block!important;
	max-width:600px!important;
	margin:0 auto!important; /* makes it centered */
	clear:both!important;
}

/* This should also be a block element, so that it will fill 100% of the .container */
.content {
	padding:15px;
	max-width:600px;
	margin:0 auto;
	display:block; 
}

/* Let\'s make sure tables in the content area are 100% wide */
.content table { width: 100%; }


/* Odds and ends */
.column {
	width: 300px;
	float:left;
}
.column tr td { padding: 15px; }
.column-wrap { 
	padding:0!important; 
	margin:0 auto; 
	max-width:600px!important;
}
.column table { width:100%;}
.social .column {
	width: 280px;
	min-width: 279px;
	float:left;
}

/* Be sure to place a .clear element after each set of columns, just to be safe */
.clear { display: block; clear: both; }


/* ------------------------------------------- 
		PHONE
		For clients that support media queries.
		Nothing fancy. 
-------------------------------------------- */
@media only screen and (max-width: 600px) {
	
	a[class="btn"] { display:block!important; margin-bottom:10px!important; background-image:none!important; margin-right:0!important;}

	div[class="column"] { width: auto!important; float:none!important;}
	
	table.social div[class="column"] {
		width:auto!important;
	}

}'
            . '</style>'
            . '</head>'
            . '<body bgcolor="#FFFFFF">

<!-- HEADER -->
<table class="head-wrap" bgcolor="#1b1e29" style="color:white;">
	<tr>
		<td></td>
		<td class="header container">
			
				<div class="content">
					<table>
					<tr>
						<td><!--<img src="http://placehold.it/200x50/" />--></td>
						<td align="right"><h6 class="collapse" style="color:white;">SEP.COM.AR</h6></td>
					</tr>
				</table>
				</div>
				
		</td>
		<td></td>
	</tr>
</table><!-- /HEADER -->


<!-- BODY -->
<table class="body-wrap">
	<tr>
		<td></td>
		<td class="container" bgcolor="#FFFFFF">

			<div class="content">
			<table>
				<tr>
					<td>
						
						<h3>Hola, ' . $username . ' </h3 >
						<p class="lead" >Ha recibido este e-mail por que se efectuó una solicitud para recuperar la contraseña de su usuario en Sep.com.ar</p >
						
						<!--Callout Panel-->
						<p class="callout" > Si usted no solicitó el cambio, puede ignorar este mensaje. </p ><!-- /Callout Panel-->
						
						<p class="callout2" > Su contraseña es:
						 ' . $psw . '
						 </p ><!-- /Callout Panel-->
						
						<!--social & contact-->
						<table class="social" width = "100%" >
							<tr >
								<td >
									
									
									
									<!--- column 2-->
									<table align = "left" class="column" >
										<tr >
											<td >				
																			
												<h5 class="" > Sep.com.ar</h5 >												
                Contacto: <strong ><a href = "emailto:info@optimum.com" > Sep@Sep.com.ar </a ></strong ></p >
                
											</td >
										</tr >
									</table ><!-- /column 2-->
									
									<span class="clear" ></span >	
									
								</td >
							</tr >
						</table ><!-- /social & contact-->
					
					
					</td >
				</tr >
			</table >
			</div >
									
		</td >
		<td ></td >
	</tr >
</table ><!-- /BODY-->

</body > '
            . '</html > ';

        return $mensaje;
    }

    public function actionConfirmarTurno()
    {
        if (Yii::app()->request->getParam('id')):
            $id = trim(Yii::app()->request->getParam('id'));
            $tur = Consultas::getTiempoActivacion($id);
            $tiempo = $tur['Tie_Tur'];
            $estado = $tur['Est_Tur'];
            $hor = $tur['Hor_Tur'];
            $fec = $tur['Fec_Tur'];
            $med = $tur['Med_Tur'];
            $esp = $tur['Esp_Tur'];
            $obs = $tur['Obs_Tur'];
            $pla = $tur['Pla_Tur'];
            $usu = $tur['Usu_Tur'];
            $cod = $tur['Cod_Tur'];
            if (count($tiempo) > 0):
                if ($estado == 2):
                    if (strtotime($tiempo) > strtotime(date("Y-m-d H:i:s"))):
                        $res = Consultas::activarTurno($id);
                        sistema::mail_turno_confirmado($hor, $fec, $med, $esp, $obs, $pla, $hor, $usu, $cod);
                        echo "<span style='color:green'>Turno activado correctamente.</span>";
                        Yii::app()->end();
                    else:
                        echo "<span style='color:red'>Este turno ya expiró.</span>";
                        Yii::app()->end();
                    endif;
                else:
                    echo "<span style='color:green'>El turno ya ha sido activado o eliminado.</span>";
                    Yii::app()->end();
                endif;
            else:
                echo "<span style='color:red'>El turno no existe.</span>";
                Yii::app()->end();
            endif;
        endif;
    }

    public function actionGetTurno()
    {
        if (Yii::app()->request->getParam('dni') && Yii::app()->request->getParam('cod')):
            $dni = Yii::app()->request->getParam('dni');
            $cod = Yii::app()->request->getParam('cod');
            $res = Consultas::getTurno($dni, $cod);
            $res = ($res) ? $res : false;
            echo CJSON::encode($res);
        endif;
    }

    public function actionCancelarTurno()
    {
        if (Yii::app()->request->getParam('cod')):
            $cod = Yii::app()->request->getParam('cod');
            $res = Consultas::cancelarTurno($cod);
            echo CJSON::encode($res);
        endif;
    }

    public function actionIndex()
    {
        $this->render('index');
    }

    public function actionServicios()
    {
        $this->render('servicios');
    }

    public function actionEmergencias()
    {
        $this->render('emergencias');
    }

    public function actionSocios()
    {
        $model = new frm_socios();
        $this->render('socios', array('model' => $model));
    }

    public function actionAjaxValidaSocio()
    {
        $model = new frm_socios();

        $model->nombre = (Yii::app()->request->getParam('soc-nombre')) ? Yii::app()->request->getParam('soc-nombre') : '';
        $model->apellido = (Yii::app()->request->getParam('soc-apellido')) ? Yii::app()->request->getParam('soc-apellido') : '';
        $model->domicilio = (Yii::app()->request->getParam('soc-domicilio')) ? Yii::app()->request->getParam('soc-domicilio') : '';
        $model->nro = (Yii::app()->request->getParam('soc-nro')) ? Yii::app()->request->getParam('soc-nro') : '';
        $model->piso = (Yii::app()->request->getParam('soc-piso')) ? Yii::app()->request->getParam('soc-piso') : '';
        $model->departamento = (Yii::app()->request->getParam('soc-departamento')) ? Yii::app()->request->getParam('soc-departamento') : '';
        $model->telefono = (Yii::app()->request->getParam('soc-telefono')) ? Yii::app()->request->getParam('soc-telefono') : '';
        $model->cod_postal = (Yii::app()->request->getParam('soc-cod_postal')) ? Yii::app()->request->getParam('soc-cod_postal') : '';
        $model->localidad = (Yii::app()->request->getParam('soc-localidad')) ? Yii::app()->request->getParam('soc-localidad') : '';
        $model->email = (Yii::app()->request->getParam('soc-email')) ? Yii::app()->request->getParam('soc-email') : '';
        $model->doc_tipo = (Yii::app()->request->getParam('soc-doc_tipo')) ? Yii::app()->request->getParam('soc-doc_tipo') : '';
        $model->doc_numero = (Yii::app()->request->getParam('soc-doc_numero')) ? Yii::app()->request->getParam('soc-doc_numero') : '';
        $model->fecha_nacimiento = (Yii::app()->request->getParam('soc-fecha_nacimiento')) ? Yii::app()->request->getParam('soc-fecha_nacimiento') : '';
        $model->acepta_terminos = (Yii::app()->request->getParam('soc-acepta_terminos')) ? 1 : 0;

        // Get family group array
        $grupo_familiar = (Yii::app()->request->getParam('grupo_familiar')) ? Yii::app()->request->getParam('grupo_familiar') : array();
        $model->grupo_familiar = $grupo_familiar;

        // Get payment type and set scenario
        $tipo_pago = (Yii::app()->request->getParam('soc-tipo_pago')) ? Yii::app()->request->getParam('soc-tipo_pago') : '';
        $model->tipo_pago = $tipo_pago;

        // Set validation scenario based on payment type
        if ($tipo_pago === 'cbu') {
            $model->setScenario('cbu');
            $model->cbu = (Yii::app()->request->getParam('soc-cbu')) ? Yii::app()->request->getParam('soc-cbu') : '';
        } elseif ($tipo_pago === 'credito') {
            $model->setScenario('credito');
            $model->titular_nombre = (Yii::app()->request->getParam('soc-titular_nombre')) ? Yii::app()->request->getParam('soc-titular_nombre') : '';
            $model->titular_apellido = (Yii::app()->request->getParam('soc-titular_apellido')) ? Yii::app()->request->getParam('soc-titular_apellido') : '';
            $model->tarjeta_numero = (Yii::app()->request->getParam('soc-tarjeta_numero')) ? Yii::app()->request->getParam('soc-tarjeta_numero') : '';
            $model->tarjeta_vencimiento = (Yii::app()->request->getParam('soc-tarjeta_vencimiento')) ? Yii::app()->request->getParam('soc-tarjeta_vencimiento') : '';
            $model->tarjeta_codigo = (Yii::app()->request->getParam('soc-tarjeta_codigo')) ? Yii::app()->request->getParam('soc-tarjeta_codigo') : '';
        }

        // Handle file upload (only required for CBU)
        $archivo_nombre = '';
        if ($tipo_pago === 'cbu') {
            if (isset($_FILES['soc-archivo']) && $_FILES['soc-archivo']['error'] == 0) {
                $file = $_FILES['soc-archivo'];
                $allowed_types = array('application/pdf', 'image/jpeg', 'image/jpg', 'image/png');
                $max_size = 5 * 1024 * 1024; // 5MB

                if (!in_array($file['type'], $allowed_types)) {
                    $res = array(
                        'error' => true,
                        'info' => array('archivo' => array('Formato de archivo no permitido. Use PDF, JPG o PNG.')),
                    );
                    echo CJSON::encode($res);
                    return;
                }

                if ($file['size'] > $max_size) {
                    $res = array(
                        'error' => true,
                        'info' => array('archivo' => array('El archivo no puede superar los 5MB.')),
                    );
                    echo CJSON::encode($res);
                    return;
                }

                // Create uploads directory if it doesn't exist
                $upload_dir = Yii::getPathOfAlias('webroot') . '/uploads/socios/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                // Generate unique filename
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $archivo_nombre = 'socio_' . $model->doc_numero . '_' . time() . '.' . $extension;
                $upload_path = $upload_dir . $archivo_nombre;

                // Move uploaded file
                if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $res = array(
                        'error' => true,
                        'info' => array('archivo' => array('Error al guardar el archivo. Intente nuevamente.')),
                    );
                    echo CJSON::encode($res);
                    return;
                }
            } else {
                // File is required for CBU
                $res = array(
                    'error' => true,
                    'info' => array('archivo' => array('Debe adjuntar la constancia de CBU.')),
                );
                echo CJSON::encode($res);
                return;
            }
        }

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            Consultas::insertSocio(
                $model->nombre,
                $model->apellido,
                $model->domicilio,
                $model->nro,
                $model->piso,
                $model->departamento,
                $model->telefono,
                $model->cod_postal,
                $model->localidad,
                $model->email,
                $model->doc_tipo,
                $model->doc_numero,
                $model->fecha_nacimiento,
                $model->grupo_familiar,
                $model->acepta_terminos,
                $archivo_nombre,
                $model->tipo_pago,
                $model->cbu,
                $model->titular_nombre,
                $model->titular_apellido,
                $model->tarjeta_numero,
                $model->tarjeta_vencimiento,
                $model->tarjeta_codigo
            );
        else:
            // If validation fails, delete uploaded file
            if ($archivo_nombre && file_exists($upload_dir . $archivo_nombre)) {
                unlink($upload_dir . $archivo_nombre);
            }
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }


    public function actionContacto()
    {
        $this->render('contacto');
    }

    public function actionNovedades()
    {
        $res = Consultas::getNovedad();
        $this->render('novedades', array('res' => $res));
    }

    public function actionRegistro()
    {
        if (!isset(Yii::app()->session['USU'])):
            $this->render('registro');
        else:
            $this->redirect('index');
        endif;
    }

    public function actionAjaxValidaRegistro()
    {
        $model = new frm_registro();

        $model->nom = (Yii::app()->request->getParam('reg-nom')) ? Yii::app()->request->getParam('reg-nom') : '';
        $model->ape = (Yii::app()->request->getParam('reg-ape')) ? Yii::app()->request->getParam('reg-ape') : '';
        $model->psw = (Yii::app()->request->getParam('reg-psw')) ? Yii::app()->request->getParam('reg-psw') : '';
        $model->cps = (Yii::app()->request->getParam('reg-cps')) ? Yii::app()->request->getParam('reg-cps') : '';
        $model->eml = (Yii::app()->request->getParam('reg-eml')) ? Yii::app()->request->getParam('reg-eml') : '';
        $model->cem = (Yii::app()->request->getParam('reg-cem')) ? Yii::app()->request->getParam('reg-cem') : '';
        $model->dni = (Yii::app()->request->getParam('reg-dni')) ? Yii::app()->request->getParam('reg-dni') : '';
        $model->nac = (Yii::app()->request->getParam('reg-nac')) ? Yii::app()->request->getParam('reg-nac') : '';
        $model->tel = (Yii::app()->request->getParam('reg-tel')) ? Yii::app()->request->getParam('reg-tel') : '';
        $model->cel = (Yii::app()->request->getParam('reg-cel')) ? Yii::app()->request->getParam('reg-cel') : '';
        $model->prov = (Yii::app()->request->getParam('reg-prov')) ? Yii::app()->request->getParam('reg-prov') : '';
        $model->ciu = (Yii::app()->request->getParam('reg-ciu')) ? Yii::app()->request->getParam('reg-ciu') : '';
        $model->dir = (Yii::app()->request->getParam('reg-dir')) ? Yii::app()->request->getParam('reg-dir') : '';

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            Consultas::insertUsuario($model->nom, $model->ape, $model->dni, $model->psw, $model->eml, $model->tel, $model->cel, $model->prov, $model->ciu, $model->dir, $model->nac);
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actionTurnos()
    {
        //$tur = Consultas::getTurnos();
        $obs = Consultas::getObraSocial();
        // $pla = Consultas::getPlanes();
        $esp = Consultas::getEspecialidades();
        //  $med = Consultas::getMedicos();
        //$hor = Consultas::getHorarios();
        $this->render('turnos', array('obs' => $obs, 'esp' => $esp));
    }

    public function actionGetProfesionales()
    {
        $esp = Yii::app()->request->getParam('esp');
        $obs = Yii::app()->request->getParam('obs');
        $res = Consultas::getMedicos($esp);
        $pro = array();
        $obs = $obs . ',';
        foreach ($res as $r):
            $obsMed = $r['Obs_Med'] . ',';
            $x = strpos($obsMed, $obs);
            $x = (string) $x;
            if (trim($x) != ''):
                $pro[] = array(
                    'id' => $r['Id_Med'],
                    'pro' => $r['Nom_Med']
                );
            endif;
        endforeach;
        echo CJSON::encode($pro);
    }

    public function CreateDateRange($startDate, $endDate, $format = "d-m-Y")
    {
        $begin = new DateTime($startDate);
        $end = new DateTime($endDate);

        $interval = new DateInterval('P1D'); // 1 Day
        $dateRange = new DatePeriod($begin, $interval, $end);

        $range = [];
        foreach ($dateRange as $date) {
            $range[] = $date->format($format);
        }

        return $range;
    }

    public function actionGetVacaciones()
    {
        $med = Yii::app()->request->getParam('med');
        $res = Consultas::getVacaciones($med);
        $fec = array();
        foreach ($res as $r):
            $fec = array_merge($fec, self::CreateDateRange($r['Fde_Vac'], $r['Fha_Vac']));
        endforeach;
        /*$fde = $res['Fde_Vac'];
        $fha = $res['Fha_Vac'];
        $fec = self::CreateDateRange($fde, $fha);*/
        echo CJSON::encode($fec);
    }

    public function actionGetPlanes()
    {
        $obs = Yii::app()->request->getParam('obs');
        $res = Consultas::getPlanes($obs);
        $pla = array();
        foreach ($res as $r):
            $pla[] = array(
                'id' => $r['Id_Pla'],
                'pla' => $r['Nom_Pla']
            );
        endforeach;
        echo CJSON::encode($pla);
    }

    public function actionGetLocalidades()
    {
        $pro = Yii::app()->request->getParam('pro');
        $prov = Consultas::getLocalidades($pro);
        $pla = array();
        foreach ($prov as $p):
            $pla[] = array(
                'id' => $p['Id_Loc'],
                'loc' => $p['Nom_Loc']
            );
        endforeach;
        echo CJSON::encode($pla);
    }

    public function actionAjaxValidaTurno()
    {
        $model = new frm_turnos();

        $model->obs = (Yii::app()->request->getParam('obs')) ? Yii::app()->request->getParam('obs') : '';
        $model->pla = (Yii::app()->request->getParam('pla')) ? Yii::app()->request->getParam('pla') : '';
        $model->esp = (Yii::app()->request->getParam('esp')) ? Yii::app()->request->getParam('esp') : '';
        $model->med = (Yii::app()->request->getParam('med')) ? Yii::app()->request->getParam('med') : '';
        $model->fec = (Yii::app()->request->getParam('fec')) ? Yii::app()->request->getParam('fec') : '';
        $model->hor = (Yii::app()->request->getParam('hor')) ? Yii::app()->request->getParam('hor') : '';
        $tip = (Yii::app()->request->getParam('tip')) ? Yii::app()->request->getParam('tip') : 1;

        if ($model->validate()):
            $res = self::actionNuevoTurno();
            if ($res):
                $res = array(
                    'error' => false,
                );
            endif;
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actionNuevoTurno()
    {
        $obs = Yii::app()->request->getParam('obs');
        $pla = Yii::app()->request->getParam('pla');
        $esp = Yii::app()->request->getParam('esp');
        $med = Yii::app()->request->getParam('med');
        $fec = Yii::app()->request->getParam('fec');
        $hor = Yii::app()->request->getParam('hor');
        $tip = (Yii::app()->request->getParam('tip')) ? Yii::app()->request->getParam('tip') : 1;
        $id = (Yii::app()->request->getParam('id')) ? Yii::app()->request->getParam('id') : Yii::app()->session['USU']['Id_Usu'];
        $id_tur = Consultas::getUltimoTurno();
        $cod = $id . $obs . $pla . $esp . sistema::fecha_a_numero($fec) . $hor . $id_tur;
        $resDB = Consultas::insert($id, $obs, $pla, $esp, $med, $fec, $hor, $cod, 2);
        /*if ($tip == 1 && $res == 1):
            $res = sistema::enviar_email($hor, $fec, $med, $esp, $obs, $pla, $hor, $cod);
        endif;*/
        if ($tip == 1 && $resDB == 1):
            $res = sistema::mail_turno_confirmado($hor, $fec, $med, $esp, $obs, $pla, $hor, $id, $cod);
        endif;
        return $resDB;
    }

    public function actionValidaFecha()
    {
        $med = Yii::app()->request->getParam('med');
        $per = (Yii::app()->request->getParam('per')) ? Yii::app()->request->getParam('per') : 2;
        $res = Consultas::validaFecha($med, $per);
        echo CJSON::encode($res);
    }

    public function actionGetDiasLaborales()
    {
        $med = Yii::app()->request->getParam('med');
        $res = Consultas::getDiasLaborales($med);
        echo CJSON::encode($res);
    }

    public function actionValidaHora()
    {
        $res = Consultas::validaHora(1);
        echo CJSON::encode($res);
    }

    public function actionGetHorarios()
    {
        $fec = Yii::app()->request->getParam('fec');
        $med = Yii::app()->request->getParam('med');
        $res = Consultas::getHorarios($fec, $med);
        echo CJSON::encode($res);
    }

    /**
     * This is the action to handle external exceptions.
     */
    public function actionError()
    {
        if ($error = Yii::app()->errorHandler->error) {
            if (Yii::app()->request->isAjaxRequest)
                echo $error['message'];
            else
                $this->render('error', $error);
        }
    }

    /**
     * Displays the contact page
     */
    public function actionAjaxEnviarContacto()
    {
        $nom = Yii::app()->request->getParam('nom');
        $ape = Yii::app()->request->getParam('ape');
        $dni = Yii::app()->request->getParam('dni');
        $cel = Yii::app()->request->getParam('cel');
        $eml = Yii::app()->request->getParam('eml');
        $asu = Yii::app()->request->getParam('asu');
        $men = Yii::app()->request->getParam('men');
        $res = sistema::mail_contacto($nom, $ape, $dni, $cel, $eml, $asu, $men);
        echo CJSON::encode($res);
    }

    /**
     * Displays the login page
     */
    public function actionLogin()
    {
        if (Yii::app()->request->getParam('dni') && Yii::app()->request->getParam('psw')):
            $model = new frm_login;

            $model->dni = Yii::app()->request->getParam('dni');
            $model->psw = Yii::app()->request->getParam('psw');

            if ($model->validate() && $model->login()):
                if (Yii::app()->session['USU']['Per_Usu'] == 2 || Yii::app()->session['USU']['Per_Usu'] == 3 || Yii::app()->session['USU']['Per_Usu'] == 7):
                    $this->redirect('admin');
                else:
                    if (Yii::app()->session['USU']['Per_Usu'] == 4 || Yii::app()->session['USU']['Per_Usu'] == 5 || Yii::app()->session['USU']['Per_Usu'] == 6):
                        $this->redirect('admin');
                    else:
                        $this->redirect('index');
                    endif;
                endif;
            endif;
        else:
            $this->render('login');
        endif;
    }

    public function actionAjaxValidaLogin()
    {
        $model = new frm_login();

        $model->dni = Yii::app()->request->getParam('dni');
        $model->psw = Yii::app()->request->getParam('psw');


        if ($model->validate()):
            $res = array(
                'error' => false,
            );
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;

        echo CJSON::encode($res);
    }

    /**
     * Logs out the current user and redirect to homepage.
     */
    public function actionLogout()
    {
        Yii::app()->user->logout();
        $this->redirect(Yii::app()->homeUrl);
    }

}
