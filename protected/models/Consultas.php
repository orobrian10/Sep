<?php

class Consultas
{

    public static function eliminar_simbolos($string)
    {

        $string = trim($string);

        $string = str_replace(
            array(
                "\\",
                "¨",
                "''",
                "'",
                "-",
                ";",
                " "
            ),
            ' ',
            $string
        );

        return $string;
    }

    public static function getHorasLaborales()
    {
        $sql = "Select * From hor_tbl";
        return sistema::getFilas($sql);
    }

    public static function getProfesional($id)
    {
        $sql = "Select * From med_tbl where Id_Med = $id";
        return sistema::getFila($sql);
    }

    public static function getProfesionales()
    {
        $sql = "Select * From med_tbl";
        return sistema::getFilas($sql);
    }

    public static function getRecoveryPassword($dni)
    {
        $sql = "Select Nom_Usu,Psw_Usu,Eml_Usu From usu_tbl Where Dni_Usu = $dni";
        return sistema::getFila($sql);
    }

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
            . "And Est_Med = 1 And Est_Obs = 1 ";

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
        $fde = new DateTime($fde);
        $fha = new DateTime($fha);
        $fecd = $fde->format('Ymd');
        $fech = $fha->format('Ymd');
        $sql = "Select * From tur_tbl "
            . "Left Join usu_tbl on usu_tur = id_usu "
            . "Left Join med_tbl on med_tur = id_med "
            . "Left Join obs_tbl on obs_tur = id_obs "
            . "Left Join pla_tbl on pla_tur = id_pla "
            . "Left Join esp_tbl on esp_tur = id_esp "
            . "Left Join hor_tbl on hor_tur = id_hor "
            . "Where Est_Med = 1 And Fec_Tur Between $fecd And $fech And Est_Tur = 1 And Est_Obs = 1 "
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
                'med' => $d['Nom_Med'],
                'esp' => $d['Nom_Esp'],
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
            . "Where Fec_Tur = $hoy And Est_Med = 1 And Est_Tur = 1  And Est_Obs = 1 "
            . "Order by Nom_Med, Hor_Tur asc ";
        return sistema::getFilas($sql);
    }

    public static function getMedicos($esp = '')
    {
        $sql = "Select * From med_tbl Where Est_Med = 1 ";

        if ($esp):
            $sql .= "And (Esp_Med = $esp or Es2_Med = $esp) ";
        endif;

        return sistema::getFilas($sql);
    }

    public static function getMedicosEsp()
    {
        $sql = "Select * From med_tbl "
            . "Left Join esp_tbl on esp_med = id_esp "
            . "Where est_med = 1 order by nom_esp, nom_med";
        return sistema::getFilas($sql);
    }

    public static function getPlanes($pla = '')
    {
        $sql = "Select * From pla_tbl  Where Est_Pla = 1 ";

        if ($pla):
            $sql .= "And Obs_Pla = $pla ";
        endif;

        return sistema::getFilas($sql);
    }

    public static function getObraSocial()
    {
        $sql = "Select * From obs_tbl Where Est_Obs = 1 ";
        return sistema::getFilas($sql);
    }

    public static function getObraSocialPlanes()
    {
        $sql = "Select * From obs_tbl "
            . "Left Join pla_tbl On Id_Obs = Obs_Pla "
            . "Where Est_Obs = 1 And Est_Pla = 1 "
            . "Order By Id_Obs ASC ";
        return sistema::getFilas($sql);
    }

    public static function getHorariosLaborales($med, $day)
    {
        if ($day == 'Mon'):
            $sql = "Select Lun_Med as Day From med_tbl Where Id_Med = $med";
        endif;
        if ($day == 'Tue'):
            $sql = "Select Mar_Med as Day From med_tbl Where Id_Med = $med";
        endif;
        if ($day == 'Wed'):
            $sql = "Select Mie_Med as Day From med_tbl Where Id_Med = $med";
        endif;
        if ($day == 'Thu'):
            $sql = "Select Jue_Med as Day From med_tbl Where Id_Med = $med";
        endif;
        if ($day == 'Fri'):
            $sql = "Select Vie_Med as Day From med_tbl Where Id_Med = $med";
        endif;
        if ($day == 'Sat'):
            $sql = "Select Sab_Med as Day From med_tbl Where Id_Med = $med";
        endif;
        $res = sistema::getFila($sql);
        return $res['Day'];
    }

    public static function getDiasLaborales($med)
    {
        $sql = "Select Lun_Med,Mar_Med,Mie_Med,Jue_Med,Vie_Med,Sab_Med From med_tbl Where Id_Med = $med";
        $res = sistema::getFila($sql);
        $dias = array(
            'Lun' => ($res['Lun_Med'] != 0 && $res['Lun_Med'] != null) ? '1,' : '',
            'Mar' => ($res['Mar_Med'] != 0 && $res['Mar_Med'] != null) ? '2,' : '',
            'Mie' => ($res['Mie_Med'] != 0 && $res['Mie_Med'] != null) ? '3,' : '',
            'Jue' => ($res['Jue_Med'] != 0 && $res['Jue_Med'] != null) ? '4,' : '',
            'Vie' => ($res['Vie_Med'] != 0 && $res['Vie_Med'] != null) ? '5,' : '',
            'Sab' => ($res['Sab_Med'] != 0 && $res['Sab_Med'] != null) ? '6' : '',
        );
        $str = $dias['Lun'] . $dias['Mar'] . $dias['Mie'] . $dias['Jue'] . $dias['Vie'] . $dias['Sab'];
        return $str;
    }


    public static function getHorarios($fec, $med)
    {
        $fec = sistema::fecha_a_numero($fec);
        $diaFec = date("D", strtotime($fec));
        $horariosDisp = self::getHorariosLaborales($med, $diaFec);
        $horOut = self::HorasConfirmadas($fec, $med);
        $sql = "Select * From (Select * From hor_tbl Where Id_Hor IN ($horariosDisp)) as x Where Id_Hor NOT IN ($horOut) Order By Id_Hor Asc";
        $x = sistema::getFilas($sql);
        return sistema::getFilas($sql);
    }

    public static function HorasConfirmadas($fec, $med)
    {
        $venc = date("Y-m-d H:i:s");
        $sql = "Select Hor_Tur,Tie_Tur,Est_Tur From hor_tbl "
            . "join tur_tbl On Id_Hor = Hor_Tur "
            . "Where Fec_Tur = $fec "
            . "And Med_Tur = $med "
            . "And (Est_Tur = 1 OR Tie_Tur > '$venc') "
            . "Order by Hor_Tur Asc ";
        $db = sistema::getFilas($sql);
        $res = array();
        if (count($db) > 0):
            foreach ($db as $d):
                $res[] += $d['Hor_Tur'];
            endforeach;
            $res = implode(',', $res);
        else:
            $res = 0;
        endif;
        /* $res = 0;
          if (count($db) > 0):
          $res = array();
          foreach ($db as $d):
          if ($d['Est_Tur'] == 1 || strtotime($d['Tie_Tur']) > strtotime(date("Y-m-d H:i:s"))):
          $res[] += $d['Hor_Tur'];
          endif;
          endforeach;
          if ($res):
          $res = implode(',', $res);
          endif;
          endif; */
        return $res;
    }

    public static function getTurnos()
    {
        $sql = "Select * From tur_tbl";
        return sistema::getFilas($sql);
    }

    public static function getTurnosUsuario()
    {
        $id = Yii::app()->session['USU']['Id_Usu'];
        $hoy = sistema::fecha_a_numero(date('d/m/Y'));

        if ($id && $hoy):

            $sql = "Select * From tur_tbl "
                . "Left Join usu_tbl on usu_tur = id_usu "
                . "Left Join med_tbl on med_tur = id_med "
                . "Left Join obs_tbl on obs_tur = id_obs "
                . "Left Join pla_tbl on pla_tur = id_pla "
                . "Left Join esp_tbl on esp_tur = id_esp "
                . "Left Join hor_tbl on hor_tur = id_hor "
                . "Where Est_Tur = 1 And Usu_Tur = $id And Fec_Tur >= $hoy "
                . "And Est_Med = 1 And Est_Obs = 1 ";

            return sistema::getFilas($sql);

        endif;
    }


    public static function getEspecialidades()
    {
        $sql = "Select * From esp_tbl order by Nom_Esp asc";
        return sistema::getFilas($sql);
    }

    public static function insert($id, $obs, $pla, $esp, $med, $fec, $hor, $cod, $tip)
    {
        $fec = sistema::fecha_a_numero($fec);
        $tie = date('Y-m-d H:i:s', (strtotime("+2 Hours")));
        $est = ($tip == 2) ? 1 : 2;
        $gen = Yii::app()->session['USU']['Id_Usu'];
        $fge = date('Y-m-d H:i:s');
        //$cod = $id . $obs . $pla . $esp . $fec . $hor;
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
            . "Cod_Tur,"
            . "Gen_Tur,"
            . "Fge_Tur"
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
            . "$est,"
            . "'$cod',"
            . "$gen,"
            . "'$fge'"
            . ")";

        $command = Yii::app()->db->createCommand($sql);
        $results = $command->execute();
        return $results;
    }

    public static function getTurnosSinActivar()
    {
        $fec = date("Y-m-d H:i:s");
        $sql = "Select * From tur_tbl Where Est_Tur = 2 And Tie_Tur > '$fec'";
        return sistema::getFilas($sql);
    }

    public static function getTiempoActivacion($cod)
    {
        $sql = "Select * From tur_tbl Where Cod_Tur = '$cod'";
        $db = sistema::getFila($sql);
        return $db;
    }

    public static function getUltimoTurno()
    {
        $sql = "Select Id_Tur From tur_tbl Order by id_tur desc LIMIT 1";
        $db = sistema::getFila($sql);
        $res = $db['Id_Tur'] + 1;
        return $res;
    }

    public static function getNovedad()
    {
        $sql = "Select * From nov_tbl Order by id_nov desc LIMIT 1";
        return sistema::getFila($sql);
    }

    public static function activarTurno($cod)
    {
        $sql = "Update tur_tbl Set "
            . "Est_Tur = 1 "
            . "Where Cod_Tur = '$cod' ";
        return sistema::execute($sql);
    }


    public static function getHorariosDiarios($med)
    {
        $sql = "Select Lun_Med,Mar_Med,Mie_Med,Jue_Med,Vie_Med,Sab_Med From med_tbl Where Id_Med = $med";
        $res = sistema::getFila($sql);
        $lun = count(explode(',', $res['Lun_Med']));
        $mar = count(explode(',', $res['Mar_Med']));
        $mie = count(explode(',', $res['Mie_Med']));
        $jue = count(explode(',', $res['Jue_Med']));
        $vie = count(explode(',', $res['Vie_Med']));
        $sab = count(explode(',', $res['Sab_Med']));
        $dias = array(
            'Lun' => $lun,
            'Mar' => $mar,
            'Mie' => $mie,
            'Jue' => $jue,
            'Vie' => $vie,
            'Sab' => $sab,
        );
        return $dias;
    }

    public static function getTipoAtencion($med)
    {
        $sql = "Select Ate_Med, Tat_Med From med_tbl Where Id_Med = $med";
        $res = sistema::getFila($sql);
        $arr = array(
            'ate' => $res['Ate_Med'],
            'tat' => $res['Tat_Med'],
        );
        return $arr;
    }

    public static function validaFecha($med, $per)
    {
        $tipo = self::getTipoAtencion($med);
        if ($tipo['ate'] == 2 || $tipo['ate'] == 3 && $per == 1):
            return $tipo['tat'];
        endif;

        $hoy = date('Ymd');
        $mes = strtotime('+2 month', strtotime($hoy));
        $mes = date('Ymd', $mes);
        $venc = date("Y-m-d H:i:s");
        $dias = self::getHorariosDiarios($med);
        $sql = "Select Fec_Tur as fec, Count(Hor_Tur) as cantidad From tur_tbl "
            . "left join hor_tbl On Id_Hor = Hor_Tur "
            . "Where Fec_Tur >= $hoy "
            . "And Med_Tur = $med "
            . "And (Est_Tur = 1 OR Tie_Tur > '$venc') "
            . "Group By Fec_Tur ";

        $db = sistema::getFilas($sql);
        $canLun = $dias['Lun'];
        $canMar = $dias['Mar'];
        $canMie = $dias['Mie'];
        $canJue = $dias['Jue'];
        $canVie = $dias['Vie'];
        $canSab = $dias['Sab'];
        $res = array();
        foreach ($db as $d):
            $diaFec = date("D", strtotime($d['fec']));
            switch ($diaFec):
                case 'Mon':
                    $can = $canLun;
                    break;
                case 'Tue':
                    $can = $canMar;
                    break;
                case 'Wed':
                    $can = $canMie;
                    break;
                case 'Thu':
                    $can = $canJue;
                    break;
                case 'Fri':
                    $can = $canVie;
                    break;
                case 'Sat':
                    $can = $canSab;
                    break;
            endswitch;
            if ($d['cantidad'] >= $can):
                $res[] = array(
                    'fecOut' => str_replace('/', '-', sistema::numero_a_fecha($d['fec']))
                );
            endif;
        endforeach;
        //        $res[] = array(
//            'tip' => $tipo['ate'],
//            'txt' => $tipo['tat']
//        );
        return $res;
    }

    public static function wsValidaFecha($med, $per)
    {
        $tipo = self::getTipoAtencion($med);
        if ($tipo['ate'] == 2 || $tipo['ate'] == 3 && $per == 1):
            return $tipo['tat'];
        endif;

        $hoy = date('Ymd');
        $mes = strtotime('+2 month', strtotime($hoy));
        $mes = date('Ymd', $mes);
        $venc = date("Y-m-d H:i:s");
        $dias = self::getHorariosDiarios($med);
        $sql = "Select Fec_Tur as fec, Count(Hor_Tur) as cantidad From tur_tbl "
            . "left join hor_tbl On Id_Hor = Hor_Tur "
            . "Where Fec_Tur >= $hoy "
            . "And Med_Tur = $med "
            . "And (Est_Tur = 1 OR Tie_Tur > '$venc') "
            . "Group By Fec_Tur ";

        $db = sistema::getFilas($sql);
        $canLun = $dias['Lun'];
        $canMar = $dias['Mar'];
        $canMie = $dias['Mie'];
        $canJue = $dias['Jue'];
        $canVie = $dias['Vie'];
        $canSab = $dias['Sab'];
        $res = array();
        $res[] = array(
            'year' => (int) date("Y"),
            'month' => (int) date("m"),
            'day' => (int) date("d"),
        );
        foreach ($db as $d):
            $diaFec = date("D", strtotime($d['fec']));
            switch ($diaFec):
                case 'Mon':
                    $can = $canLun;
                    break;
                case 'Tue':
                    $can = $canMar;
                    break;
                case 'Wed':
                    $can = $canMie;
                    break;
                case 'Thu':
                    $can = $canJue;
                    break;
                case 'Fri':
                    $can = $canVie;
                    break;
                case 'Sat':
                    $can = $canSab;
                    break;
            endswitch;
            if ($d['cantidad'] >= $can):
                $res[] = array(
                    'year' => (int) date("Y", strtotime($d['fec'])),
                    'month' => (int) date("m", strtotime($d['fec'])),
                    'day' => (int) date("d", strtotime($d['fec'])),
                );

            endif;
        endforeach;
        return $res;
    }

    public static function updateMedico($id, $nom, $esp, $esp2, $tel, $mat, $col, $ate, $tat, $lun, $mar, $mie, $jue, $vie, $sab, $obs)
    {
        $sql = "Update med_tbl Set "
            . "Nom_Med = '$nom',"
            . "Esp_Med = '$esp',"
            . "Es2_Med = '$esp2',"
            . "Tel_Med = '$tel',"
            . "Mat_Med = '$mat',"
            . "Col_Med = '$col',"
            . "Ate_Med = $ate,"
            . "Tat_Med = '$tat',"
            . "Lun_Med = '$lun',"
            . "Mar_Med = '$mar',"
            . "Mie_Med = '$mie',"
            . "Jue_Med = '$jue',"
            . "Vie_Med = '$vie',"
            . "Sab_Med = '$sab',"
            . "Obs_Med = '$obs' "
            . "Where Id_Med = $id ";

        return sistema::execute($sql);
    }

    public static function insertMedico($nom, $esp, $esp2, $tel, $mat, $col, $ate, $tat, $lun, $mar, $mie, $jue, $vie, $sab, $obs)
    {
        $sql = "Insert into med_tbl "
            . "("
            . "Nom_Med,"
            . "Esp_Med,"
            . "Es2_Med,"
            . "Tel_Med,"
            . "Mat_Med,"
            . "Col_Med,"
            . "Est_Med,"
            . "Va2_Med,"
            . "Ate_Med,"
            . "Tat_Med,"
            . "Lun_Med,"
            . "Mar_Med,"
            . "Mie_Med,"
            . "Jue_Med,"
            . "Vie_Med,"
            . "Sab_Med,"
            . "Obs_Med"
            . ") "
            . "VALUES "
            . "("
            . "'$nom',"
            . "$esp,"
            . "$esp2,"
            . "'$tel',"
            . "$mat,"
            . "'$col',"
            . "1,"
            . "0,"
            . "$ate,"
            . "'$tat',"
            . "'$lun',"
            . "'$mar',"
            . "'$mie',"
            . "'$jue',"
            . "'$vie',"
            . "'$sab',"
            . "'$obs'"
            . ")";
        return sistema::execute($sql);
    }

    public static function insertNovedad($tit, $txt)
    {
        $usu = Yii::app()->session['USU']['Id_Usu'];
        $sql = "Insert into nov_tbl "
            . "("
            . "Tit_Nov,"
            . "Txt_Nov,"
            . "Usu_Nov,"
            . "Va1_Nov"
            . ") "
            . "VALUES "
            . "("
            . "'$tit',"
            . "'$txt',"
            . "$usu,"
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

    public static function updateUsuario($id, $eml, $tel, $cel, $nom, $ape)
    {
        $sql = "Update usu_tbl set "
            . "Eml_Usu = '$eml',"
            . "Tel_Usu = '$tel',"
            . "Nom_Usu = '$nom',"
            . "Ape_Usu = '$ape',"
            . "Cel_Usu = '$cel' "
            . "Where Id_Usu = $id";
        return sistema::execute($sql);
    }

    public static function insertUsuario($nom, $ape, $dni, $psw, $eml, $tel, $cel, $pro, $ciu, $dir, $nac, $per = '')
    {
        $nac = sistema::fecha_a_numero($nac);
        $per = ($per) ? $per : 0;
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
            . "Per_Usu,"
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
            . "'$tel',"
            . "'$cel',"
            . "$pro,"
            . "$ciu,"
            . "'$dir',"
            . "$per,"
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
        $sql = "Select * From usu_tbl Where Dni_Usu = '$dni' And Est_Usu = 1";
        return sistema::getFilas($sql);
    }

    public static function getUsuarioId($id)
    {
        $sql = "Select * From usu_tbl Where Id_Usu = $id";
        return sistema::getFila($sql);
    }

    public static function getNombreUsuarioId($id)
    {
        $sql = "Select Nom_Usu,Ape_Usu From usu_tbl Where Id_Usu = $id";
        $res = sistema::getFila($sql);
        $dato = $res['Nom_Usu'] . ' ' . $res['Ape_Usu'];
        return $dato;
    }

    public static function getValidaTurno($fec, $med, $hor)
    {
        $fec = sistema::fecha_a_numero($fec);
        $venc = date("Y-m-d H:i:s");
        $sql = "Select * From tur_tbl Where Fec_Tur = $fec And Med_Tur = $med And Hor_Tur = $hor And (Est_Tur = 1 OR Tie_Tur > '$venc')";
        return sistema::getFilas($sql);
    }

    public static function getUsuarios($txt = '')
    {
        $sql = "Select * From usu_tbl ";

        if ($txt):
            $sql .= "Where Est_Usu = 1 And CONCAT(Nom_Usu, \" \", Ape_Usu) Like '%$txt%'";
        else:
            $sql .= "Where Est_Usu = 1 ";
        endif;
        return sistema::getFilas($sql);
    }

    public static function getUsuariosDNI($dni = '')
    {
        $sql = "Select * From usu_tbl ";

        if ($dni):
            $sql .= "Where Est_Usu = 1 And Dni_Usu Like '$dni%' ";
        endif;
        return sistema::getFilas($sql);
    }

    public static function getCuenta($dni, $psw)
    {
        $dni = self::eliminar_simbolos($dni);
        $psw = self::eliminar_simbolos($psw);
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
        $sql = "Select Nom_Obs From obs_tbl Where Id_Obs = $id And Est_Obs = 1 ";
        $db = sistema::getFila($sql);
        return $db['Nom_Obs'];
    }

    public static function getCampoPlan($id)
    {
        $sql = "Select Nom_Pla From pla_tbl Where Id_Pla = $id And Est_Pla = 1";
        $db = sistema::getFila($sql);
        return $db['Nom_Pla'];
    }

    public static function getCampoPaciente($id)
    {
        $sql = "Select Nom_Usu,Ape_Usu From usu_tbl Where Id_Usu = $id";
        $db = sistema::getFila($sql);
        $txt = $db['Nom_Usu'] . ' ' . $db['Ape_Usu'];
        return $txt;
    }

    public static function getTurno($dni, $cod)
    {
        $sql = "Select Nom_Esp,Nom_Med,Nro_Hor,Fec_Tur,Nom_Usu,Ape_Usu From tur_tbl "
            . "Left Join usu_tbl on usu_tur = id_usu "
            . "Left Join med_tbl on med_tur = id_med "
            . "Left Join obs_tbl on obs_tur = id_obs "
            . "Left Join pla_tbl on pla_tur = id_pla "
            . "Left Join esp_tbl on esp_tur = id_esp "
            . "Left Join hor_tbl on hor_tur = id_hor "
            . "Where Est_Tur = 1 "
            . "And Est_Med = 1 "
            . "And Est_Obs = 1 "
            . "And Cod_Tur = '$cod' "
            . "And Dni_Usu = $dni ";
        return sistema::getFila($sql);
    }

    public static function cancelarTurno($cod)
    {
        $venc = date("Y-m-d");
        $sql = "Update tur_tbl Set "
            . "Est_Tur = 3,"
            . "Tie_Tur = '$venc' "
            . "Where Cod_Tur = '$cod'";
        return sistema::execute($sql);
    }

    public static function insertObraSocial($nom)
    {
        $nom = strtoupper($nom);
        $sql = "Insert Into obs_tbl "
            . "("
            . "Nom_Obs,"
            . "Va1_Obs,"
            . "Va2_Obs,"
            . "Est_Obs"
            . ") "
            . "VALUES "
            . "("
            . "'$nom',"
            . "0,"
            . "'0',"
            . "1"
            . ")";
        return sistema::execute($sql);
    }

    public static function insertVacaciones($med, $fde, $fha)
    {
        $fha = str_replace('/', '-', $fha);
        $fde = str_replace('/', '-', $fde);
        $fha = new DateTime($fha);
        $fde = new DateTime($fde);
        $fech = $fha->format('Y-m-d');
        $fecd = $fde->format('Y-m-d');
        $sql = "Insert Into vac_tbl "
            . "("
            . "Med_Vac,"
            . "Fde_Vac,"
            . "Fha_Vac,"
            . "Va1_Vac"
            . ") "
            . "VALUES "
            . "("
            . "'$med',"
            . "'$fecd',"
            . "'$fech',"
            . "0"
            . ")";
        return sistema::execute($sql);
    }

    public static function insertPlan($nom, $obs)
    {
        $nom = ucwords($nom);
        $sql = "Insert Into pla_tbl "
            . "("
            . "Nom_Pla,"
            . "Obs_Pla,"
            . "Va1_Pla,"
            . "Va2_Pla,"
            . "Est_Pla"
            . ") "
            . "VALUES "
            . "("
            . "'$nom',"
            . "$obs,"
            . "0,"
            . "'0',"
            . "1"
            . ")";
        return sistema::execute($sql);
    }

    public static function anulaObraSocial($id)
    {
        $sql = "Update obs_tbl Set Est_Obs = 2 Where Id_Obs = $id";
        return $sql;
    }

    public static function anulaPlanes($id)
    {
        $sql = "Update pla_tbl Set Est_Pla = 2 Where Obs_Pla = $id";
        return $sql;
    }

    public static function getVacaciones($med)
    {
        $hoy = date('Ymd');
        $sql = "Select * From vac_tbl Where Med_Vac = $med and Fha_Vac > $hoy";
        return sistema::getFilas($sql);
    }

    public static function getListaVacaciones()
    {
        $hoy = date('Ymd');
        $sql = "Select * From vac_tbl Where Fha_Vac > $hoy";
        return sistema::getFilas($sql);
    }

    public static function deleteVacaciones($id)
    {
        $sql = "Delete From vac_tbl Where Id_Vac = $id";
        return sistema::execute($sql);
    }

    // Socios methods
    public static function getSocioByDocumento($tipo, $numero)
    {
        $sql = "Select * From soc_tbl Where Doc_Tipo_Soc = '$tipo' And Doc_Numero_Soc = '$numero' And Est_Soc = 1";
        return sistema::getFila($sql);
    }

    public static function insertSocio($nombre, $apellido, $domicilio, $nro, $piso, $departamento, $telefono, $cod_postal, $localidad, $email, $doc_tipo, $doc_numero, $fecha_nacimiento, $grupo_familiar, $acepta_terminos, $archivo_nombre = '', $tipo_pago = '', $cbu = '', $titular_nombre = '', $titular_apellido = '', $tarjeta_numero = '', $tarjeta_vencimiento = '', $tarjeta_codigo = '')
    {
        $fecha_nacimiento = sistema::fecha_a_numero($fecha_nacimiento);
        $grupo_familiar_json = json_encode($grupo_familiar);
        $fecha_registro = date('Y-m-d H:i:s');

        $sql = "Insert into soc_tbl "
            . "("
            . "Nombre_Soc,"
            . "Apellido_Soc,"
            . "Domicilio_Soc,"
            . "Nro_Soc,"
            . "Piso_Soc,"
            . "Departamento_Soc,"
            . "Telefono_Soc,"
            . "Cod_Postal_Soc,"
            . "Localidad_Soc,"
            . "Email_Soc,"
            . "Doc_Tipo_Soc,"
            . "Doc_Numero_Soc,"
            . "Fecha_Nacimiento_Soc,"
            . "Grupo_Familiar_Soc,"
            . "Acepta_Terminos_Soc,"
            . "Archivo_Soc,"
            . "Tipo_Pago_Soc,"
            . "CBU_Soc,"
            . "Titular_Nombre_Soc,"
            . "Titular_Apellido_Soc,"
            . "Tarjeta_Numero_Soc,"
            . "Tarjeta_Vencimiento_Soc,"
            . "Tarjeta_Codigo_Soc,"
            . "Fecha_Registro_Soc,"
            . "Est_Soc"
            . ") "
            . "VALUES "
            . "("
            . "'$nombre',"
            . "'$apellido',"
            . "'$domicilio',"
            . "'$nro',"
            . "'$piso',"
            . "'$departamento',"
            . "'$telefono',"
            . "'$cod_postal',"
            . "'$localidad',"
            . "'$email',"
            . "'$doc_tipo',"
            . "'$doc_numero',"
            . "$fecha_nacimiento,"
            . "'$grupo_familiar_json',"
            . "$acepta_terminos,"
            . "'$archivo_nombre',"
            . "'$tipo_pago',"
            . "'$cbu',"
            . "'$titular_nombre',"
            . "'$titular_apellido',"
            . "'$tarjeta_numero',"
            . "'$tarjeta_vencimiento',"
            . "'$tarjeta_codigo',"
            . "'$fecha_registro',"
            . "1"
            . ")";
        return sistema::execute($sql);
    }

    public static function getSocios()
    {
        $sql = "Select * From soc_tbl Where Est_Soc = 1 Order By Fecha_Registro_Soc DESC";
        return sistema::getFilas($sql);
    }

    public static function getSocioPorId($id)
    {
        $sql = "Select * From soc_tbl Where Id_Soc = $id";
        return sistema::getFila($sql);
    }

}
