<?php

class ConsultasHce
{


    public static function insertHce($Nom_Hce, $Fec_Hce, $Ano_Hce, $Soc_Hce, $Obs_Hce, $Tel_Hce, $Dom_Hce, $Motivo_Hce, $MotivoDes_Hce, $Antecedentes_Hce, $AntecedentesDes_Hce, $Medicacion_Hce, $MedicacionDes_Hce, $Ta_Hce, $Ox_Hce, $Tem_Hce, $FCard_Hce, $FResp_Hce, $ExamenFisicoDes_Hce, $Diagnostico_Hce, $DiagnosticoOtro_Hce, $DiagnosticoComplementario_Hce, $Interconsulta_Hce, $Derivacion_Hce, $SignaturePac_Hce, $SignaturePro_Hce, $SignatureMedHos_Hce, $SignatureEnf_Hce, $Estado, $Tratamiento_Hce)
    {
        $Ano_Hce = (is_null($Ano_Hce)) ? 'null' : $Ano_Hce;
        $Soc_Hce = (is_null($Soc_Hce)) ? 'null' : $Soc_Hce;
        $Obs_Hce = (is_null($Obs_Hce)) ? ' ' : $Obs_Hce;
        $Tel_Hce = (is_null($Tel_Hce)) ? ' ' : $Tel_Hce;
        $Dom_Hce = (is_null($Dom_Hce)) ? ' ' : $Dom_Hce;
        $MotivoDes_Hce = (is_null($MotivoDes_Hce)) ? ' ' : $MotivoDes_Hce;
        $Antecedentes_Hce = (is_null($Antecedentes_Hce)) ? 'null' : $Antecedentes_Hce;
        $AntecedentesDes_Hce = (is_null($AntecedentesDes_Hce)) ? ' ' : $AntecedentesDes_Hce;
        $Medicacion_Hce = (is_null($Medicacion_Hce)) ? 'null' : $Medicacion_Hce;
        $MedicacionDes_Hce = (is_null($MedicacionDes_Hce)) ? ' ' : $MedicacionDes_Hce;
        $Ta_Hce = (is_null($Ta_Hce)) ? 'null' : $Ta_Hce;
        $Ox_Hce = (is_null($Ox_Hce)) ? 'null' : $Ox_Hce;
        $Tem_Hce = (is_null($Tem_Hce)) ? 'null' : $Tem_Hce;
        $FCard_Hce = (is_null($FCard_Hce)) ? 'null' : $FCard_Hce;
        $FResp_Hce = (is_null($FResp_Hce)) ? 'null' : $FResp_Hce;
        $ExamenFisicoDes_Hce = (is_null($ExamenFisicoDes_Hce)) ? ' ' : $ExamenFisicoDes_Hce;
        $Diagnostico_Hce = (is_null($Diagnostico_Hce)) ? 'null' : $Diagnostico_Hce;
        $DiagnosticoOtro_Hce = (is_null($DiagnosticoOtro_Hce)) ? ' ' : $DiagnosticoOtro_Hce;
        $DiagnosticoComplementario_Hce = (is_null($DiagnosticoComplementario_Hce)) ? ' ' : $DiagnosticoComplementario_Hce;
        $Interconsulta_Hce = (is_null($Interconsulta_Hce)) ? 'null' : $Interconsulta_Hce;
        $Derivacion_Hce = (is_null($Derivacion_Hce)) ? 'null' : $Derivacion_Hce;
        $Profesional_Hce = Yii::app()->session['USU']['Id_Usu'];
        $Tratamiento_Hce = (is_null($Tratamiento_Hce)) ? ' ' : $Tratamiento_Hce;

        $Fec_Hce = str_replace('/', '-', $Fec_Hce);
        $date = new DateTime($Fec_Hce);
        $Fec_Hce = $date->format('Y-m-d H:i:s');

        $Ffi_Hce = date('Y-m-d H:i:s');
        $sql = "Insert into hce_tbl " .
            "(" .
            "Fec_Hce," .
            "Ffi_Hce," .
            "Nom_Hce," .
            "Ano_Hce," .
            "Soc_Hce," .
            "Obs_Hce," .
            "Tel_Hce," .
            "Dom_Hce," .
            "Motivo_Hce," .
            "MotivoDes_Hce," .
            "Antecedentes_Hce," .
            "AntecedentesDes_Hce," .
            "Medicacion_Hce," .
            "MedicacionDes_Hce," .
            "Ta_Hce," .
            "Ox_Hce," .
            "Tem_Hce," .
            "FCard_Hce," .
            "FResp_Hce," .
            "ExamenFisicoDes_Hce," .
            "Diagnostico_Hce," .
            "DiagnosticoOtro_Hce," .
            "DiagnosticoComplementario_Hce," .
            "Interconsulta_Hce," .
            "Derivacion_Hce," .
            "SignaturePac_Hce," .
            "SignaturePro_Hce," .
            "SignatureMedHos_Hce," .
            "SignatureEnf_Hce," .
            "Profesional_Hce," .
            "Tratamiento_Hce," .
            "Estado_Hce" .
            ") " .
            "VALUES " .
            "(" .
            "'$Fec_Hce'," .
            "'$Ffi_Hce'," .
            "'$Nom_Hce'," .
            "$Ano_Hce," .
            "$Soc_Hce," .
            "'$Obs_Hce'," .
            "'$Tel_Hce'," .
            "'$Dom_Hce'," .
            "$Motivo_Hce," .
            "'$MotivoDes_Hce'," .
            "$Antecedentes_Hce," .
            "'$AntecedentesDes_Hce'," .
            "$Medicacion_Hce," .
            "'$MedicacionDes_Hce'," .
            "'$Ta_Hce'," .
            "$Ox_Hce," .
            "$Tem_Hce," .
            "$FCard_Hce," .
            "$FResp_Hce," .
            "'$ExamenFisicoDes_Hce'," .
            "$Diagnostico_Hce," .
            "'$DiagnosticoOtro_Hce'," .
            "'$DiagnosticoComplementario_Hce'," .
            "$Interconsulta_Hce," .
            "$Derivacion_Hce," .
            "'$SignaturePac_Hce'," .
            "'$SignaturePro_Hce'," .
            "'$SignatureMedHos_Hce'," .
            "'$SignatureEnf_Hce'," .
            "$Profesional_Hce," .
            "'$Tratamiento_Hce'," .
            "$Estado" .
            ") ";

        $res = sistema::execute($sql);

        $sql = "SELECT LAST_INSERT_ID();";
        return sistema::getFila($sql);
    }

    public static function getHistoriaClinica($id)
    {
        $sql = "Select * From hce_tbl " .
            "left join mot_tbl On Motivo_Hce = Id_Mot " .
            "left join ant_tbl On Antecedentes_Hce = Id_Ant " .
            "left join medicacion_tbl On Medicacion_Hce = Id_Medicacion " .
            "left join diagnostico_tbl On Diagnostico_Hce = Id_Diagnostico " .
            "left join derivacion_tbl On Derivacion_Hce = Id_Derivacion " .
            "left join esp_tbl On Interconsulta_Hce = Id_Esp " .
            "Where Id_Hce = $id";
        return sistema::getFila($sql);
    }

    public static function getDerivacion()
    {
        $sql = "Select * From derivacion_tbl";
        return sistema::getFilas($sql);
    }

    public static function getHce()
    {
        $sql = "Select * From hce_tbl";
        return sistema::getFilas($sql);
    }

    public static function getMotivosConsultas()
    {
        $sql = "Select * From mot_tbl";
        return sistema::getFilas($sql);
    }

    public static function insertMotivosConsultas($nom)
    {
        $sql = "Insert Into mot_tbl " .
            "( " .
            "Nom_Mot" .
            ") " .
            "VALUES " .
            "(" .
            "'$nom'" .
            ")";
        return sistema::execute($sql);
    }

    public static function getAntecedentesConsultas()
    {
        $sql = "Select * From ant_tbl";
        return sistema::getFilas($sql);
    }

    public static function insertAntecendetesConsultas($nom)
    {
        $sql = "Insert Into ant_tbl " .
            "( " .
            "Nom_Ant" .
            ") " .
            "VALUES " .
            "(" .
            "'$nom'" .
            ")";
        return sistema::execute($sql);
    }

    public static function getMedicacionConsultas()
    {
        $sql = "Select * From medicacion_tbl";
        return sistema::getFilas($sql);
    }

    public static function insertMedicacionConsultas($nom)
    {
        $sql = "Insert Into medicacion_tbl " .
            "( " .
            "Des_Medicacion" .
            ") " .
            "VALUES " .
            "(" .
            "'$nom'" .
            ")";
        return sistema::execute($sql);
    }

    public static function getExamenFisicosTa()
    {
        $sql = "Select * From examenfisicota_tbl";
        return sistema::getFilas($sql);
    }

    public static function insertTA($nom)
    {
        $sql = "Insert Into examenfisicota_tbl " .
            "( " .
            "Nom_ExamenFisicoTa" .
            ") " .
            "VALUES " .
            "(" .
            "'$nom'" .
            ")";
        return sistema::execute($sql);
    }

    public static function getDiagonisticos()
    {
        $sql = "Select * From diagnostico_tbl";
        return sistema::getFilas($sql);
    }

    public static function insertDiagnostico($nom)
    {
        $sql = "Insert Into diagnostico_tbl " .
            "( " .
            "Nom_Diagnostico" .
            ") " .
            "VALUES " .
            "(" .
            "'$nom'" .
            ")";
        return sistema::execute($sql);
    }

    public static function insertDerivacion($nom)
    {
        $sql = "Insert Into derivacion_tbl " .
            "( " .
            "Nom_Derivacion" .
            ") " .
            "VALUES " .
            "(" .
            "'$nom'" .
            ")";
        return sistema::execute($sql);
    }

    public static function getUsuariosAdm()
    {
        $sql = "Select * from usu_tbl where Per_Usu <> 0";
        return sistema::getFilas($sql);
    }

    public static function updateUsuario($per, $psw, $id)
    {
        $sql = "Update usu_tbl Set Per_Usu = $per, Psw_Usu = '$psw' Where Id_Usu = $id";
        return sistema::execute($sql);
    }

}
