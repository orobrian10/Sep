<?php

class frm_especialidad extends CFormModel
{

    public $nom;

    public function rules()
    {
        return array(
            array('nom', 'required'),
            array('nom', 'length', 'max' => 40),
        );
    }

    public function attributeLabels()
    {
        return array(
            'nom' => 'Nombre',
        );
    }

    /* public function encoding($attribute) {
         if (sistema::validar_encoding($this->$attribute) == false):
             $this->addError($attribute, $this->getAttributeLabel($attribute) . ' contiene caracteres no válidos.');
         endif;
     }*/

}
