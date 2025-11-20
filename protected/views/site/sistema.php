<?php

class sistema
{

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

    public static function enviar_email($hs, $fec, $med, $esp, $obs, $pla, $hor)
    {
        $cabeceras = 'MIME-Version: 1.0' . "\r\n";
        $cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
        $cabeceras .= 'From: Consultorios Gaete<info@consultoriosgaete.com>';

        $titulo = 'TURNOS CONSULTORIOS GAETE';
        $cod = Yii::app()->session['USU']['Id_Usu'] . $obs . $pla . $esp . sistema::fecha_a_numero($fec) . $hor;
        $nombre = Yii::app()->session['USU']['Nom_Usu'] . ' ' . Yii::app()->session['USU']['Ape_Usu'];
        $email = Yii::app()->session['USU']['Eml_Usu'];
        $dni = Yii::app()->session['USU']['Dni_Usu'];
        $tfijo = Yii::app()->session['USU']['Tel_Usu'];
        $cel = Yii::app()->session['USU']['Cel_Usu'];
        $dom = Yii::app()->session['USU']['Dir_Usu'];
        $nac = sistema::numero_a_fecha(Yii::app()->session['USU']['Nac_Usu']);
        $ciu = Consultas::getLocalidad(Yii::app()->session['USU']['Ciu_Usu']);
        $hor = Consultas::getCampoHora($hs);
        $med = Consultas::getCampoProfesional($med);
        $esp = Consultas::getCampoEspecialidad($esp);
        $obs = Consultas::getCampoObraSocial($obs);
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
            . 'Para CONFIRMAR la solicitud del turno, por favor siga el siguiente enlace: <a href="http://charruaafull.com.ar/clinicagaete/ConfirmarTurno?id=' . $cod . '">Confirmar</a>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Ha solicitado su turno para el día ' . $day . ' ' . $fec . ' a las ' . $hor . ' hs.'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Especialidad: </strong> ' . $esp
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Médico: </strong> ' . $med
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Obra Social: </strong> ' . $obs
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Lugar de Atención: </strong> ESPAÑA 321'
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
            . '<strong>Teléfono Fijo: </strong>' . $tfijo
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Teléfono Movil: </strong>' . $cel
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<span style="color:red;font-weight: bold;">IMPORANTE: Tiene 2 horas para confirmar el turno, de lo contrario será anulado.</span>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Saludos,'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Consultorios Gaete'
            . '</td>'
            . '</tr>'
            . '</table>'
            . '</body>'
            . '</html>';

        $res = mail($email, $titulo, $mensaje, $cabeceras);
        return $res;
    }

    public static function mail_turno_confirmado($hs, $fec, $med, $esp, $obs, $pla, $hor)
    {
        $cabeceras = 'MIME-Version: 1.0' . "\r\n";
        $cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
        $cabeceras .= 'From: Consultorios Gaete<info@consultoriosgaete.com>';

        $titulo = 'TURNOS CONSULTORIOS GAETE';
        $fec = sistema::numero_a_fecha($fec);
        $cod = Yii::app()->session['USU']['Id_Usu'] . $obs . $pla . $esp . sistema::fecha_a_numero($fec) . $hor;
        $nombre = Yii::app()->session['USU']['Nom_Usu'] . ' ' . Yii::app()->session['USU']['Ape_Usu'];
        $email = Yii::app()->session['USU']['Eml_Usu'];
        $dni = Yii::app()->session['USU']['Dni_Usu'];
        $tfijo = Yii::app()->session['USU']['Tel_Usu'];
        $cel = Yii::app()->session['USU']['Cel_Usu'];
        $dom = Yii::app()->session['USU']['Dir_Usu'];
        $nac = sistema::numero_a_fecha(Yii::app()->session['USU']['Nac_Usu']);
        $ciu = Consultas::getLocalidad(Yii::app()->session['USU']['Ciu_Usu']);
        $hor = Consultas::getCampoHora($hs);
        $med = Consultas::getCampoProfesional($med);
        $esp = Consultas::getCampoEspecialidad($esp);
        $obs = Consultas::getCampoObraSocial($obs);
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
            . '<h2>Turno Confirmado</h2>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<h4>Estimado/a: ' . $nombre . '</h4>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'La solicitud del turno fue confirmada de forma correcta. Lo/a esperamos el el día ' . $day . ' ' . $fec . ' a las ' . $hor . ' hs.'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Lugar de Atención: </strong> ESPAÑA 321'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Especialidad: </strong> ' . $esp
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Médico: </strong> ' . $med
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Obra Social: </strong> ' . $obs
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
            . '<strong>Teléfono Fijo: </strong>' . $tfijo
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<strong>Teléfono Movil: </strong>' . $cel
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<span style="font-weight: bold;">En caso de no poder asistir a la cita con su médico, por favor no olvide cancelar su turno por esta misma vía. Hay otros pacientes que lo necesitan.</span>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . '<br>'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Saludos,'
            . '</td>'
            . '</tr>'
            . '<tr>'
            . '<td>'
            . 'Consultorios Gaete'
            . '</td>'
            . '</tr>'
            . '</table>'
            . '</body>'
            . '</html>';

        $res = mail($email, $titulo, $mensaje, $cabeceras);
        return $res;
    }

}
