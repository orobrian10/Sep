<?php

class frm_registro extends CFormModel
{

    public $nom;
    public $ape;
    public $psw;
    public $cps;
    public $eml;
    public $cem;
    public $dni;
    public $nac;
    public $tel;
    public $cel;
    public $prov;
    public $ciu;
    public $dir;
    public $tip = 1;

    public function rules()
    {

        return array(
            array('nom', 'required'),
            array('nom', 'length', 'max' => 20),
            array('nom', 'encodingString'),
            //  array('nom', 'encoding'),
            ///
            array('ape', 'required'),
            array('ape', 'length', 'max' => 20),
            array('ape', 'encodingString'),
            ///
            array('dni', 'required'),
            array('dni', 'numerical', 'integerOnly' => true),
            array('dni', 'length', 'max' => 10),
            array('dni', 'validaUsuario'),
            //  array('ape', 'encoding'),
            array('nac', 'required'),
            array('nac', 'date', 'allowEmpty' => true, 'format' => 'dd/MM/yyyy'),
            ///
            array('psw', 'required'),
            array('psw', 'length', 'max' => 15),
            array('psw', 'encodingString'),
            array('cps', 'required'),
            array('cps', 'compare', 'compareAttribute' => 'psw'),
            array('cps', 'encodingString'),
            ///
            array('eml', 'required'),
            array('eml', 'email'),
            array('eml', 'length', 'max' => 40),
            array('eml', 'encodingString'),
            ///
            array('cem', 'required'),
            array('cem', 'email'),
            array('cem', 'compare', 'compareAttribute' => 'eml'),
            array('cem', 'encodingString'),
            ///
            //  array('tel', 'required'),
            array('tel', 'length', 'max' => 20),
            ///
            array('cel', 'required'),
            array('cel', 'length', 'max' => 20),
            ///
            array('prov', 'required'),
            array('prov', 'length', 'max' => 2),
            ///
            array('ciu', 'required'),
            array('ciu', 'length', 'max' => 4),
            ///
            array('dir', 'required'),
            array('dir', 'length', 'max' => 40),
            array('dir', 'encodingString'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'nom' => 'Nombre',
            'ape' => 'Apellido',
            'psw' => 'Contraseña',
            'cps' => 'Repetir Contraseña',
            'eml' => 'Email',
            'cem' => 'Confirmar Email',
            'dni' => 'D.N.I.',
            'nac' => 'Fecha de nacimiento',
            'tel' => 'Teléfono',
            'cel' => 'Celular',
            'prov' => 'Provincia',
            'ciu' => 'Ciudad',
            'dir' => 'Dirección'
        );
    }

    public function encoding($attribute)
    {
        if (sistema::encodingSimbolos($this->$attribute) == false):
            $this->addError($attribute, $this->getAttributeLabel($attribute) . ' contiene caracteres no válidos.');
        endif;
    }

    public function validaUsuario($attribute)
    {
        if ($this->$attribute != '' && $this->tip == 1):
            $tot = Consultas::getUsuario($this->$attribute);
            if ($tot):
                $this->addError($attribute, ' El DNI ingresado ya se encuentra registrado.');
            endif;
        endif;
    }

    public function encodingString($attribute)
    {
        if ($this->nom != ''):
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
