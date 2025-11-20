<?php

class frm_update_user extends CFormModel
{

    public $psw;
    public $cps;
    public $dni;
    public $per;

    public function rules()
    {

        return array(
            array('dni', 'required'),
            array('dni', 'numerical', 'integerOnly' => true),
            array('dni', 'length', 'max' => 10),
            //  array('ape', 'encoding'),
            array('psw', 'required'),
            array('psw', 'length', 'max' => 15),
            array('psw', 'encodingString'),
            array('cps', 'required'),
            array('cps', 'compare', 'compareAttribute' => 'psw'),
            array('cps', 'encodingString'),
            ///
            ///
            array('per', 'required'),
            array('per', 'length', 'max' => 1),
        );
    }

    public function attributeLabels()
    {
        return array(
            'psw' => 'Contraseña',
            'cps' => 'Repetir Contraseña',
            'dni' => 'D.N.I.',
            'per' => 'Permiso'
        );
    }

    public function encoding($attribute)
    {
        if (sistema::encodingSimbolos($this->$attribute) == false):
            $this->addError($attribute, $this->getAttributeLabel($attribute) . ' contiene caracteres no válidos.');
        endif;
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
