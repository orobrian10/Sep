<?php

class frm_turnos extends CFormModel
{

    public $obs;
    public $pla;
    public $esp;
    public $med;
    public $hor;
    public $fec;

    public function rules()
    {
        return array(
            array('obs', 'required'),
            array('obs', 'length', 'max' => 20),
            ///
            array('pla', 'required'),
            array('pla', 'length', 'max' => 4),
            ///
            array('esp', 'required'),
            array('esp', 'length', 'max' => 10),
            ///
            array('med', 'required'),
            array('med', 'length', 'max' => 30),
            ///
            array('fec', 'required'),
            array('fec', 'length', 'max' => 10),
            ///
            array('hor', 'required'),
            array('hor', 'length', 'max' => 8),
            array('hor', 'validaTurno')
        );
    }

    public function attributeLabels()
    {
        return array(
            'obs' => 'Obra Social',
            'pla' => 'Plan',
            'esp' => 'Especialidad',
            'med' => 'Profesional',
            'hor' => 'Hora',
            'fec' => 'Fecha',
        );
    }

    public function validaTurno($attribute)
    {
        if ($this->fec && $this->hor && $this->esp):
            $res = Consultas::getValidaTurno($this->fec, $this->med, $this->hor);
            if (count($res) > 0):
                $this->addError($attribute, ' El turno no se encuentra disponible.');
            endif;
        endif;
    }

}
