<?php

class Consultas_Lgc
{

    public static function anularObraSocial($id)
    {
        /* $conn = sistema::conectar();

         try {
             $conn->autocommit(FALSE); // i.e., start transaction
             $x = Consultas::anulaObraSocial($id);
             $a = Consultas::anulaPlanes($id);

             $res = $conn->commit();
             $conn->autocommit(TRUE); // i.e., end transaction
         } catch (Exception $e) {
             $conn->rollback();
             $conn->autocommit(TRUE); // i.e., end transaction
         }*/

        $db = mysqli_connect('localhost', 'SepConsultorio', 'Pa$$w0rd', 'sep_turnos');

        $error = 0; //variable para detectar error

        mysqli_query($db, "BEGIN"); // Inicio de Transacción

        $sql1 = Consultas::anulaObraSocial($id);
        $res1 = mysqli_query($db, $sql1);
        if (!$res1):
            $error = true;
        endif;


        $sql2 = Consultas::anulaPlanes($id);
        $res2 = mysqli_query($db, $sql2);
        if (!$res2):
            $error = true;
        endif;


        if ($error) {
            mysqli_query($db, "ROLLBACK");
            $res = false;
        } else {
            mysqli_query($db, "COMMIT");
            $res = true;
        }
        return $res;

    }


}
