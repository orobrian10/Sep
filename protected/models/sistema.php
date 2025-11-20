<?php

class sistema
{

    public static function get_nuevo_id_error()
    {

        $pathErrores = sistema::get_path_runtime() . 'application.log';

        $idError = 1;
        if (file_exists($pathErrores)):
            $archivo = file($pathErrores);
            foreach ($archivo as $n => $linea):
                $a = explode("\t", $linea);
            endforeach;
            $idError = $a[0] + 1;
        endif;

        return $idError;
    }

    public static function get_path_runtime()
    {

        return Yii::app()->basePath . '/runtime/';
    }

    public static function enviar_email_log($asunto, $mensaje)
    {
        $para = 'orobrian10@gmail.com';

// Para enviar un correo HTML, debe establecerse la cabecera Content-type
        $cabeceras = 'MIME-Version: 1.0' . "\r\n";
        $cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

        $cabeceras .= 'From: Error Sep.com.ar <info@sep.com.ar>' . "\r\n";

// Enviarlo
        mail($para, $asunto, $mensaje, $cabeceras);
    }

    public static function conectar()
    {
        $conn = new mysqli('localhost', 'SepConsultorio', 'Pa$$w0rd', 'sep_turnos');
        return $conn;
    }

    public static function getFilas($sql)
    {
        $command = Yii::app()->db->createCommand($sql);
        $results = $command->queryAll();
        return $results;
    }

    public static function getFila($sql)
    {
        $command = Yii::app()->db->createCommand($sql);
        $results = $command->queryRow();
        return $results;
    }

    public static function getCampo($sql)
    {
        $command = Yii::app()->db->createCommand($sql);
        $results = $command->queryAll();
        return $results[0];
    }

    public static function execute($sql)
    {
        $command = Yii::app()->db->createCommand($sql);
        $results = $command->execute();
        return $results[0];
    }

    public static function fecha_a_numero($fec)
    {

        if (!$fec)
            return 0;

        $fec = str_replace("/", "", $fec);
        return substr($fec, 4, 4) . substr($fec, 2, 2) . substr($fec, 0, 2);
    }

    public static function numero_a_fecha($nro, $fto = false)
    {

        if ($nro == 0 || strlen(trim($nro)) == 0)
            return "";

        $nro = str_replace('-', '', $nro);

        $d = substr($nro, 6, 2);
        $m = substr($nro, 4, 2);
        $Y = substr($nro, 0, 4);

        switch ($fto):
            case 'Ymd':
                return "$Y/$m/$d";
                break;
            default:
                return "$d/$m/$Y";
                break;
        endswitch;
    }

    public static function validar_email($string)
    {
        if (preg_match('/^[a-zA-Z0-9_\-]+([.][a-zA-Z0-9_]+)*[@][a-zA-Z0-9_\-]+([.][a-zA-Z0-9_]+)*[.][a-zA-Z]{2,4}$/', $string))
            return true;
    }

    public static function validar_encoding($string, $replace = true)
    {

        if ($replace):
            //reemplazamos las vocales mayusculas acentuadas
            $string = str_replace("Á", "A", $string);
            $string = str_replace("É", "E", $string);
            $string = str_replace("Í", "I", $string);
            $string = str_replace("Ó", "O", $string);
            $string = str_replace("Ú", "U", $string);
        endif;

        //modificamos el string si vino de un input multilinea
        $arr = explode("\n", $string);
        if (count($arr) > 0):
            $string = "";
            foreach ($arr as $a):
                $string .= trim($a);
            endforeach;
        endif;

        //chequeamos el string
        $cp437 = dbfranco::get_coding();
        for ($i = 0; $i < strlen($string); $i++):
            if (strpos($cp437, substr($string, $i, 1)) === false):
                $res = false;
            endif;
        endfor;
        if (!isset($res))
            $res = true;

        return $res;
    }

    public static function encoding($txt)
    {
        if ($txt):
            $txt = str_replace("Á", "&Aacute;", $txt);
            $txt = str_replace("É", "&Eacute;", $txt);
            $txt = str_replace("Í", "&Iacute;", $txt);
            $txt = str_replace("Ó", "&Oacute;", $txt);
            $txt = str_replace("Ú", "&Uacute;", $txt);

            $txt = str_replace("á", "&aacute;", $txt);
            $txt = str_replace("é", "&eacute;", $txt);
            $txt = str_replace("í", "&iacute;", $txt);
            $txt = str_replace("ó", "&oacute;", $txt);
            $txt = str_replace("ú", "&uacute;", $txt);

            $txt = str_replace("ñ", "&ntilde;", $txt);
        endif;

        return $txt;
    }

    public static function enviar_email($hs, $fec, $med, $esp, $obs, $pla, $hor, $cod)
    {
        $cabeceras = 'MIME-Version: 1.0' . "\r\n";
        $cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
        // $cabeceras .= 'From: Consultorios Gaete<info@consultoriosgaete.com>';

        $titulo = 'TURNOS SEP';
        //$cod = Yii::app()->session['USU']['Id_Usu'] . $obs . $pla . $esp . sistema::fecha_a_numero($fec) . $hor;
        $nombre = self::encoding(Yii::app()->session['USU']['Nom_Usu']) . ' ' . self::encoding(Yii::app()->session['USU']['Ape_Usu']);
        $email = Yii::app()->session['USU']['Eml_Usu'];
        $dni = Yii::app()->session['USU']['Dni_Usu'];
        $tfijo = Yii::app()->session['USU']['Tel_Usu'];
        $cel = Yii::app()->session['USU']['Cel_Usu'];
        $dom = self::encoding(Yii::app()->session['USU']['Dir_Usu']);
        $nac = sistema::numero_a_fecha(Yii::app()->session['USU']['Nac_Usu']);
        $ciu = self::encoding(Consultas::getLocalidad(Yii::app()->session['USU']['Ciu_Usu']));
        $hor = Consultas::getCampoHora($hs);
        $med = self::encoding(Consultas::getCampoProfesional($med));
        $esp = self::encoding(Consultas::getCampoEspecialidad($esp));
        $obs = self::encoding(Consultas::getCampoObraSocial($obs));
        $fec = str_replace('/', '-', $fec);
        $fecha = date("Y-m-d", strtotime($fec));
        $dias = array('Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado');
        $day = $dias[date('N', strtotime($fecha))];
        $fec = str_replace('-', '/', $fec);

        $mensaje = '<html>'
            . '<head>'
            . '<title>aa</title>'
            . '</head>'
            . '<body style="margin: 0; padding: 0;">'
            . '<table border="0" cellpadding="0" cellspacing="0" width="100%">'
            . '<tr>'
            . '<td style = "padding: 10px 10px 10px 10px;">'
            . '<table align = "center" border = "0" cellpadding = "0" cellspacing = "0" width = "600" style = "border: 1px solid #cccccc; border-collapse: collapse;">'
            . '<tr>'
            . '<td>'
            . '<h3>Solicitud de turno</h3>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<h4>Estimado/a: ' . $nombre . '</h4>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . 'Si no puede abrir el link, copie y pegue la siguiente direcci&oacute;n en tu navegador: <span style="color:red;font-weight: bold;font-size: 20px;">' . $_SERVER['HTTP_HOST'] . '/ConfirmarTurno?id=' . $cod . '</span>'
            . '<br>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Para CONFIRMAR la solicitud del turno, por favor siga el siguiente enlace: <a href="' . $_SERVER['HTTP_HOST'] . '/ConfirmarTurno?id=' . $cod . '">Confirmar</a>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Ha solicitado su turno para el d&iacute;a ' . $day . ' ' . $fec . ' a las ' . $hor . ' hs.'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Especialidad: </strong> ' . $esp
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>M&eacute;dico: </strong> ' . $med
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Obra Social: </strong> ' . $obs
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Lugar de Atenci&oacute;n: </strong> SARMIENTO 125'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>DNI: </strong> ' . $dni
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Fecha de nacimiento: </strong> ' . $nac
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Ciudad: </strong>' . $ciu
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Domicilio: </strong>' . $dom
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Tel&eacute;fono Fijo: </strong>' . $tfijo
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Tel&eacute;fono Movil: </strong>' . $cel
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<span style="color:red;font-weight: bold;">IMPORANTE: Tiene 2 horas para confirmar el turno, de lo contrario ser&aacute; anulado.</span>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Saludos,'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Sep - Consultorio de Especialidades'
            . '</td>'
            . '</tr>'
            . '</table>'
            . '</body>'
            . '</html>';

        $res = self::actionMailSendTurno($email, $titulo, $mensaje, $cabeceras);
        //$res = mail($email, $titulo, $mensaje, $cabeceras);
        return $res;
        //  echo CJSON::encode($res);
    }

    public static function actionMailSendTurno($email, $titulo, $body)
    {
        $from = 'sep@sep.com.ar';
        $to = $email;
        $mail = Yii::app()->Smtpmail;
        $mail->SetFrom($from, 'Sep.com.ar');
        $mail->Subject = $titulo;
        $mail->MsgHTML($body);
        $mail->AddAddress($to, "");
        if (!$mail->Send()) {
            return false;
        } else {
            return true;
        }
    }

    public static function mail_turno_confirmado($hs, $fec, $med, $esp, $obs, $pla, $hor, $usu, $cod)
    {
        $usuario = Yii::app()->session['USU'];
        $email = $usuario['Eml_Usu'];
        $nombre = self::encoding($usuario["Nom_Usu"]) . ' ' . self::encoding($usuario['Ape_Usu']);
        $mensaje = "<h2>Turno confirmado</h2>";
        $mensaje .= "<h4>Hola " . $nombre . " su turno fue confirmado con éxito.</h4>";
        $mensaje .= "<h4>Lo esperamos !</h4>";
        $mensaje .= "<h4>Sep - Consultorio de Especialidades</h4>";

        $mail = Yii::app()->Smtpmail;
        $mail->SetFrom('sep@sep.com.ar', 'Sep.com.ar');
        $mail->Subject = 'CONFIRMACION DE TURNO - SEP';
        $mail->MsgHTML($mensaje);
        $mail->AddAddress($email);
        if (!$mail->Send()) {
            return false;
        } else {
            return true;
        }

        //sleep(3);
        //$res = mail($email, $titulo, $mensaje, $cabeceras);
        //$res = self::actionMailSendTurno($email, $titulo, $mensaje);
        //return $res;
    }

    public static function mail_contacto($nom, $ape, $dni, $cel, $eml, $asu, $men)
    {
        $cabeceras = 'MIME-Version: 1.0' . "\r\n";
        $cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
        $cabeceras .= 'From: Consultorios Gaete<info@consultoriosgaete.com>';

        $titulo = 'CONTACTO - CONSULTORIOS GAETE';

        $mensaje = '<html>'
            . '<head>'
            . '<title>aa</title>'
            . '</head>'
            . '<body style="margin: 0; padding: 0;">'
            . '<table border="0" cellpadding="0" cellspacing="0" width="100%">'
            . '<tr>'
            . '<td style = "padding: 10px 10px 10px 10px;">'
            . '<table align = "center" border = "0" cellpadding = "0" cellspacing = "0" width = "900" style = "border: 1px solid #cccccc; border-collapse: collapse;">'
            . '<tr>'
            . '<td>'
            . '<h4>Email de Contacto</h4>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Nombre:</strong> ' . $nom
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Apellido:</strong> ' . $ape
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Dni:</strong> ' . $dni
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Celular:</strong> ' . $cel
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Email:</strong> ' . $eml
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Asunto:</strong> ' . $asu
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Mensaje:</strong> ' . $men
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '</table>'
            . '</body>'
            . '</html>';

        $res = mail(Yii::app()->params['adminEmail'], $titulo, $mensaje, $cabeceras);
        return $res;
    }

}
