<?php

class frm_novedades extends CFormModel
{

    public $tit;
    public $txt;

    public function rules()
    {
        return array(
            array('tit', 'required'),
            array('tit', 'length', 'max' => 100),
            ///
            array('txt', 'required'),
            array('txt', 'length', 'max' => 10000),
        );
    }

    public function attributeLabels()
    {
        return array(
            'tit' => 'Titulo',
            'txt' => 'Texto',
        );
    }

    /* public function encoding($attribute) {
         if (sistema::validar_encoding($this->$attribute) == false):
             $this->addError($attribute, $this->getAttributeLabel($attribute) . ' contiene caracteres no válidos.');
         endif;
     }*/

}
