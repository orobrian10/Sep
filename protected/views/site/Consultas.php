<?php

class Consultas
{

    public static function getTurnosConfirmados($fde, $fha, $dni = '', $med = '', $obs = '', $esp = '')
    {
        $fde = sistema::fecha_a_numero($fde);
        $fha = sistema::fecha_a_numero($fha);
        $sql = "Select * From tur_tbl "
            . "Left Join usu_tbl on usu_tur = id_usu "
            . "Left Join med_tbl on med_tur = id_med "
            . "Left Join obs_tbl on obs_tur = id_obs "
            . "Left Join pla_tbl on pla_tur = id_pla "
            . "Left Join esp_tbl on esp_tur = id_esp "
            . "Left Join hor_tbl on hor_tur = id_hor "
            . "Where Fec_Tur Between $fde And $fha And Est_Tur = 1 "
            . "And Est_Med = 1 ";

        if ($dni):
            $sql .= "And Dni_Usu = $dni ";
        endif;

        if ($med):
            $sql .= "And Id_Med = $med ";
        endif;

        if ($obs):
            $sql .= "And Id_Obs = $obs ";
        endif;

        if ($esp):
            $sql .= "And Id_Esp = $esp ";
        endif;

        $sql .= "Order by Fec_Tur, Hor_Tur asc ";
        return sistema::getFilas($sql);
    }

    public static function getTurnosProgramados($fde, $fha)
    {
        //$fde = new DateTime($fde);
        //$fha = new DateTime($fha);
        //$fecd = $fde->format('Ymd');
        //$fech = $fha->format('Ymd');
        $fecd = '20181001';
        $fech = '20181120';
        $sql = "Select * From tur_tbl "
            . "Left Join usu_tbl on usu_tur = id_usu "
            . "Left Join med_tbl on med_tur = id_med "
            . "Left Join obs_tbl on obs_tur = id_obs "
            . "Left Join pla_tbl on pla_tur = id_pla "
            . "Left Join esp_tbl on esp_tur = id_esp "
            . "Left Join hor_tbl on hor_tur = id_hor "
            . "Where Est_Med = 1 And Fec_Tur Between $fecd And $fech And Est_Tur = 1 "
            . "Order by Fec_Tur, Hor_Tur asc ";
        $db = sistema::getFilas($sql);
        $res = array();
        foreach ($db as $d):
            $fec = str_replace('/', '-', sistema::numero_a_fecha($d['Fec_Tur']));
            $date = new DateTime($fec);
            $fec = $date->format('Y-m-d');
            $res[] = array(
                'fec' => $fec,
                'hor' => $d['Nro_Hor'],
                'col' => $d['Col_Med'],
                'usu' => ucwords($d['Nom_Usu'] . ' ' . $d['Ape_Usu']),
            );
        endforeach;
        return $res;
    }

    public static function getTurnosHoy()
    {
        $hoy = date('Ymd');
        $sql = "Select * From tur_tbl "
            . "Left Join usu_tbl on usu_tur = id_usu "
            . "Left Join med_tbl on med_tur = id_med "
            . "Left Join obs_tbl on obs_tur = id_obs "
            . "Left Join pla_tbl on pla_tur = id_pla "
            . "Left Join esp_tbl on esp_tur = id_esp "
            . "Left Join hor_tbl on hor_tur = id_hor "
            . "Where Fec_Tur = $hoy And Est_Med = 1 And Est_Tur = 1 "
            . "Order by Nom_Med, Hor_Tur asc ";
        return sistema::getFilas($sql);
    }

    public static function getMedicos($esp = '')
    {
        $sql = "Select * From med_tbl Where Est_Med = 1 ";

        if ($esp):
            $sql .= "And Esp_Med = $esp ";
        endif;

        return sistema::getFilas($sql);
    }

    public static function getMedicosEsp()
    {
        $sql = "Select * From med_tbl "
            . "Left Join esp_tbl on esp_med = id_esp "
            . "Where est_med = 1";
        return sistema::getFilas($sql);
    }

    public static function getPlanes($pla = '')
    {
        $sql = "Select * From pla_tbl ";

        if ($pla):
            $sql .= "Where Obs_Pla = $pla ";
        endif;

        return sistema::getFilas($sql);
    }

    public static function getObraSocial()
    {
        $sql = "Select * From obs_tbl";
        return sistema::getFilas($sql);
    }

    public static function getHorarios($fec, $med)
    {
        $fec = sistema::fecha_a_numero($fec);
        $horOut = self::HorasConfirmadas($fec, $med);
        $sql = "Select * From hor_tbl Where Id_Hor NOT IN ($horOut) Order By Id_Hor Asc";
        return sistema::getFilas($sql);
    }

    public static function HorasConfirmadas($fec, $med)
    {
        $sql = "Select Hor_Tur,Tie_Tur,Est_Tur From hor_tbl "
            . "join tur_tbl On Id_Hor = Hor_Tur "
            . "Where Fec_Tur = $fec "
            . "And Med_Tur = $med "
            . "Order by Hor_Tur Asc ";
        $db = sistema::getFilas($sql);
        if (count($db) > 0):
            $res = '';
            foreach ($db as $d):
                if ($d['Est_Tur'] == 1 || strtotime($d['Tie_Tur']) > strtotime(date("Y-m-d H:i:s"))):
                    $res[] += $d['Hor_Tur'];
                endif;
            endforeach;
            if (count($res) > 0):
                $res = implode(',', $res);
            endif;
        else:
            $res = 0;
        endif;
        return $res;
    }

    public static function getTurnos()
    {
        $sql = "Select * From tur_tbl";
        return sistema::getFilas($sql);
    }

    public static function getEspecialidades()
    {
        $sql = "Select * From esp_tbl";
        return sistema::getFilas($sql);
    }

    public static function insert($obs, $pla, $esp, $med, $fec, $hor)
    {
        $id = Yii::app()->session['USU']['Id_Usu'];
        $fec = sistema::fecha_a_numero($fec);
        $tie = date('Y-m-d H:i:s', (strtotime("+2 Hours")));
        $cod = $id . $obs . $pla . $esp . $fec . $hor;
        $sql = "Insert into tur_tbl "
            . "("
            . "Usu_Tur,"
            . "Obs_Tur,"
            . "Pla_Tur,"
            . "Esp_Tur,"
            . "Med_Tur,"
            . "Fec_Tur,"
            . "Hor_Tur,"
            . "Tie_Tur,"
            . "Est_Tur,"
            . "Cod_Tur"
            . ") "
            . "VALUES "
            . "("
            . "$id,"
            . "$obs,"
            . "$pla,"
            . "$esp,"
            . "$med,"
            . "'$fec',"
            . "$hor,"
            . "'$tie',"
            . "2,"
            . "'$cod'"
            . ")";

        return sistema::execute($sql);
    }

    public static function getTiempoActivacion($cod)
    {
        $sql = "Select * From tur_tbl Where Cod_Tur = '$cod'";
        $db = sistema::getFila($sql);
        return $db;
    }

    public static function activarTurno($cod)
    {
        $sql = "Update tur_tbl Set "
            . "Est_Tur = 1 "
            . "Where Cod_Tur = '$cod' ";
        return sistema::execute($sql);
    }

    public static function validaFecha($med)
    {
        $hoy = date('Ymd');
        $mes = strtotime('+2 month', strtotime($hoy));
        $mes = date('Ymd', $mes);
        // var_dump($mes); exit();
        $sql = "Select Fec_Tur as fec, Count(Hor_Tur) as cantidad From tur_tbl "
            . "left join hor_tbl On Id_Hor = Hor_Tur "
            . "Where Fec_Tur >= $hoy "
            . "And Med_Tur = $med "
            . "Group By Fec_Tur ";
        $db = sistema::getFilas($sql);
        $res = array();
        foreach ($db as $d):
            if ($d['cantidad'] >= 9):
                $res[] = array(
                    'fecOut' => str_replace('/', '-', sistema::numero_a_fecha($d['fec']))
                );
            endif;
        endforeach;
        return $res;
    }

    public static function insertMedico($nom, $esp, $tel, $mat, $col)
    {
        $sql = "Insert into med_tbl "
            . "("
            . "Nom_Med,"
            . "Esp_Med,"
            . "Tel_Med,"
            . "Mat_Med,"
            . "Col_Med,"
            . "Est_Med,"
            . "Va2_Med"
            . ") "
            . "VALUES "
            . "("
            . "'$nom',"
            . "$esp,"
            . "'$tel',"
            . "$mat,"
            . "'$col',"
            . "1,"
            . "0"
            . ")";
        return sistema::execute($sql);
    }

    public static function deleteMedico($id)
    {
        $sql = "Update med_tbl Set Est_Med = 2 Where Id_Med = $id";
        return sistema::execute($sql);
    }

    public static function insertEspecialidad($nom)
    {
        $sql = "Insert into esp_tbl "
            . "("
            . "Nom_Esp,"
            . "Va1_Esp,"
            . "Va2_Esp"
            . ") "
            . "VALUES "
            . "("
            . "'$nom',"
            . "0,"
            . "'0'"
            . ")";
        return sistema::execute($sql);
    }

    public static function insertUsuario($nom, $ape, $dni, $psw, $eml, $tel, $cel, $pro, $ciu, $dir, $nac)
    {
        $nac = sistema::fecha_a_numero($nac);
        $sql = "Insert into usu_tbl "
            . "("
            . "Nom_Usu,"
            . "Ape_Usu,"
            . "Dni_Usu,"
            . "Nac_Usu,"
            . "Psw_Usu,"
            . "Eml_Usu,"
            . "Tel_Usu,"
            . "Cel_Usu,"
            . "Pro_Usu,"
            . "Ciu_Usu,"
            . "Dir_Usu,"
            . "Est_Usu"
            . ") "
            . "VALUES "
            . "("
            . "'$nom',"
            . "'$ape',"
            . "$dni,"
            . "$nac,"
            . "'$psw',"
            . "'$eml',"
            . "$tel,"
            . "$cel,"
            . "$pro,"
            . "$ciu,"
            . "'$dir',"
            . "1"
            . ")";
        return sistema::execute($sql);
    }

    public static function deleteUsuario($id)
    {
        $sql = "Update usu_tbl Set Est_Usu = 2 Where Id_Usu = $id";
        return sistema::execute($sql);
    }

    public static function getUsuario($dni)
    {
        $sql = "Select * From usu_tbl Where Dni_Usu = $dni";
        return sistema::getFilas($sql);
    }

    public static function getValidaTurno($fec, $med, $hor)
    {
        $fec = sistema::fecha_a_numero($fec);
        $sql = "Select * From tur_tbl Where Fec_Tur = $fec And Med_Tur = $med And Hor_Tur = $hor";
        return sistema::getFilas($sql);
    }

    public static function getUsuarios($txt = '')
    {
        $sql = "Select * From usu_tbl ";

        if ($txt):
            $sql .= "Where Nom_Usu Like '$txt%' or Ape_Usu Like '$txt%'";
        endif;
        return sistema::getFilas($sql);
    }

    public static function getCuenta($dni, $psw)
    {
        $sql = "Select * From usu_tbl Where Dni_Usu = $dni And Psw_Usu = '$psw'";
        return sistema::getFila($sql);
    }

    public static function getProvincias()
    {
        $sql = "Select * From pro_tbl";
        return sistema::getFilas($sql);
    }

    public static function getLocalidades($pro)
    {
        $sql = "Select * From loc_tbl where Pro_Loc = $pro";
        return sistema::getFilas($sql);
    }

    public static function getLocalidad($loc)
    {
        $sql = "Select * From loc_tbl Where Id_Loc = $loc";
        $db = sistema::getFila($sql);
        return $db['Nom_Loc'];
    }

    public static function getProvincia($prov)
    {
        $sql = "Select Nom_Pro From pro_tbl Where Id_Pro = $prov";
        $db = sistema::getFila($sql);
        return $db['Nom_Pro'];
    }

    public static function getCampoHora($id)
    {
        $sql = "Select Nro_Hor From hor_tbl Where Id_Hor = $id";
        $db = sistema::getFila($sql);
        return $db['Nro_Hor'];
    }

    public static function getCampoEspecialidad($id)
    {
        $sql = "Select Nom_Esp From esp_tbl Where Id_Esp = $id";
        $db = sistema::getFila($sql);
        return $db['Nom_Esp'];
    }

    public static function getCampoProfesional($id)
    {
        $sql = "Select Nom_Med From med_tbl Where Id_Med = $id";
        $db = sistema::getFila($sql);
        return $db['Nom_Med'];
    }

    public static function getCampoObraSocial($id)
    {
        $sql = "Select Nom_Obs From obs_tbl Where Id_Obs = $id";
        $db = sistema::getFila($sql);
        return $db['Nom_Obs'];
    }

}
