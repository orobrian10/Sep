<?php

class frm_hce extends CFormModel
{

    public $Nom_Hce;
    public $Fec_Hce;
    public $Ano_Hce;
    public $Soc_Hce;
    public $Obs_Hce;
    public $Tel_Hce;
    public $Dom_Hce;
    public $Motivo_Hce;
    public $MotivoDes_Hce;
    public $Antecedentes_Hce;
    public $AntecedentesDes_Hce;
    public $Medicacion_Hce;
    public $MedicacionDes_Hce;
    public $Ta_Hce;
    public $Ox_Hce;
    public $Tem_Hce;
    public $FCard_Hce;
    public $FResp_Hce;
    public $ExamenFisicoDes_Hce;
    public $Diagnostico_Hce;
    public $DiagnosticoOtro_Hce;
    public $DiagnosticoComplementario_Hce;
    public $Tratamiento_Hce;
    public $Interconsulta_Hce;
    public $Derivacion_Hce;


    public function rules()
    {
        return array(
            array('Nom_Hce', 'required'),
            array('Nom_Hce', 'length', 'max' => 70),
            array('Nom_Hce', 'encodingString'),

            array('Fec_Hce', 'required'),
            array('Fec_Hce', 'encodingString'),

            ///
            /*array('Ano_Hce', 'required'),*/
            array('Ano_Hce', 'length', 'max' => 2),
            array('Ano_Hce', 'numerical', 'integerOnly' => true),
            array('Ano_Hce', 'encodingString'),

            ///
            /*array('Soc_Hce', 'required'),*/
            array('Soc_Hce', 'length', 'max' => 11),
            array('Soc_Hce', 'numerical', 'integerOnly' => true),
            array('Soc_Hce', 'encodingString'),
            ///
            /*array('Obs_Hce', 'required'),*/
            array('Obs_Hce', 'length', 'max' => 50),
            array('Obs_Hce', 'encodingString'),
            ///
            array('Tel_Hce', 'length', 'max' => 20),
            array('Tel_Hce', 'numerical', 'integerOnly' => true),
            array('Tel_Hce', 'encodingString'),
            ///
            array('Dom_Hce', 'length', 'max' => 50),
            array('Dom_Hce', 'encodingString'),
            ///
            array('Motivo_Hce', 'required'),
            array('Motivo_Hce', 'length', 'max' => 4),
            array('Motivo_Hce', 'numerical', 'integerOnly' => true),
            array('Motivo_Hce', 'encodingString'),

            /*array('MotivoDes_Hce', 'required'),*/
            array('MotivoDes_Hce', 'length', 'max' => 1000),
            array('MotivoDes_Hce', 'encodingString'),
            ///
            /*array('Antecedentes_Hce', 'required'),*/
            array('Antecedentes_Hce', 'length', 'max' => 4),
            array('Antecedentes_Hce', 'numerical', 'integerOnly' => true),
            array('Antecedentes_Hce', 'encodingString'),

            /*array('AntecedentesDes_Hce', 'required'),*/
            array('AntecedentesDes_Hce', 'length', 'max' => 1000),
            array('AntecedentesDes_Hce', 'encodingString'),
            ///
            array('Medicacion_Hce', 'length', 'max' => 4),
            /*array('Medicacion_Hce', 'required'),*/
            array('Medicacion_Hce', 'numerical', 'integerOnly' => true),
            array('Medicacion_Hce', 'encodingString'),

            array('MedicacionDes_Hce', 'length', 'max' => 1000),
            /*array('MedicacionDes_Hce', 'required'),*/
            array('MedicacionDes_Hce', 'encodingString'),

            array('Ta_Hce', 'length', 'max' => 6),
            /*array('Ta_Hce', 'required'),*/
            array('Nom_Hce', 'encodingString'),

            array('Ox_Hce', 'length', 'max' => 4),
            /*array('Ox_Hce', 'required'),*/
            array('Ox_Hce', 'numerical', 'integerOnly' => true),
            array('Ox_Hce', 'encodingString'),

            array('Tem_Hce', 'length', 'max' => 4),
            /*array('Tem_Hce', 'required'),*/
            array('Tem_Hce', 'encodingString'),

            array('FCard_Hce', 'length', 'max' => 4),
            /*array('FCard_Hce', 'required'),*/
            array('FCard_Hce', 'numerical', 'integerOnly' => true),
            array('FCard_Hce', 'encodingString'),

            array('FResp_Hce', 'length', 'max' => 4),
            /*array('FResp_Hce', 'required'),*/
            array('FResp_Hce', 'numerical', 'integerOnly' => true),
            array('FResp_Hce', 'encodingString'),

            array('ExamenFisicoDes_Hce', 'length', 'max' => 1000),
            /*array('ExamenFisicoDes_Hce', 'required'),*/
            array('ExamenFisicoDes_Hce', 'encodingString'),

            array('Diagnostico_Hce', 'length', 'max' => 2),
            /*array('Diagnostico_Hce', 'required'),*/
            array('Diagnostico_Hce', 'numerical', 'integerOnly' => true),
            array('Diagnostico_Hce', 'encodingString'),

            array('DiagnosticoOtro_Hce', 'length', 'max' => 1000),
            array('DiagnosticoOtro_Hce', 'encodingString'),

            array('DiagnosticoComplementario_Hce', 'length', 'max' => 1000),
            /*array('DiagnosticoComplementario_Hce', 'required'),*/
            array('DiagnosticoComplementario_Hce', 'encodingString'),

            array('Tratamiento_Hce', 'length', 'max' => 1000),
            array('Tratamiento_Hce', 'encodingString'),

            array('Interconsulta_Hce', 'length', 'max' => 3),
            /*array('Interconsulta_Hce', 'required'),*/
            array('Interconsulta_Hce', 'numerical', 'integerOnly' => true),
            array('Interconsulta_Hce', 'encodingString'),

            array('Derivacion_Hce', 'length', 'max' => 3),
            /*array('Derivacion_Hce', 'required'),*/
            array('Derivacion_Hce', 'numerical', 'integerOnly' => true),
            array('Derivacion_Hce', 'encodingString'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'Nom_Hce' => 'Nombre Paciente',
            'Ano_Hce' => 'Edad',
            'Soc_Hce' => 'Nro. Socio',
            'Obs_Hce' => 'Obra Social',
            'Motivo_Hce' => 'Motivo de Consulta',
            'Antecedentes_Hce' => 'Antecedentes',
            'Medicacion_Hce' => 'Medicacion',
            'ExamenFisico_Hce' => 'Tipo de Exámen Físico',
            'ExamenFisicoDes_Hc' => 'Descripción de Exámen Físico',
            'Diagonostico_Hce' => 'Tipo de Diagnóstico',
            'DiagnosticoDes_Hce' => 'Descripción de Diagnostico',
            'Tratamiento_Hce' => 'Tratamiento'
        );
    }

    public function encodingString($attribute)
    {
        if ($this->$attribute != ''):
            //$val = strpos($this->$attribute, "'");
            $val = (preg_match('/"/i', $this->$attribute)) ? 1 : 0;
            if ($val):
                $this->addError($attribute, ' El campo no puede contener comillas.');
            endif;
            //$val = strpos($this->$attribute, '"');
            $val = (preg_match("/'/i", $this->$attribute)) ? 1 : 0;
            if ($val):
                $this->addError($attribute, ' El campo no puede contener comillas.');
            endif;
        endif;
    }

}
