<?php

//extendemos la clase CFileLogRoute para hacer el log de errores
class MyFileLogRoute extends CFileLogRoute {

    protected function formatLogMessage($message, $level, $category, $time) {

        $id = sistema::get_nuevo_id_error();
        //  echo $id; exit();
        $usuario = $_SERVER["REMOTE_ADDR"];
        if (isset(Yii::app()->session['USU'])):
            $usuario .= ' - ' . trim(Yii::app()->session['USU']['Nom_Usu']);
        endif;
        if ($category == "exception.CHttpException.403"):
            $level = "info";
        endif;
        if (substr($message, 41, 27) == 'Inicio de sesi�n necesario'):
            return '';
        endif;

        $asunto = 'Id: ' . $id . ' - ' . $level . ' | ' . $category;
        $mensaje = '<strong>Id:</strong> ' . $id . "<br>" . "<strong>Fecha:</strong> " . @date('d/m/Y H:i:s', $time) . "<br><strong>Usuario:</strong> $usuario <br> <strong>Nivel:</strong> $levelCategoria: $category <br> <strong>Detalle:</strong> $message <br>";
        if ($category != "exception.CHttpException.404"):
            sistema::enviar_email_log($asunto, $mensaje);
        endif;

        $message = str_replace("\n", "<br>", $message);
        return $id . "\t" . @date('d/m/Y H:i:s', $time) . "\t$usuario\t$level\t$category\t$message\n";
    }

}
