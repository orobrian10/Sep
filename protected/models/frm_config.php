<?php

class frm_config extends CFormModel
{

    public $det;
    public $tipReg;

    public function rules()
    {
        return array(
            array('det', 'required'),
            array('det', 'length', 'max' => 70),

            array('tipReg', 'required'),
            array('tipReg', 'length', 'max' => 1),
        );
    }

    public function attributeLabels()
    {
        return array(
            'det' => 'Detalle',
        );
    }

    /* public function encoding($attribute) {
         if (sistema::validar_encoding($this->$attribute) == false):
             $this->addError($attribute, $this->getAttributeLabel($attribute) . ' contiene caracteres no válidos.');
         endif;
     }*/

}
