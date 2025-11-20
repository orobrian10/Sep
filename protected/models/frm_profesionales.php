<?php

class frm_profesionales extends CFormModel
{

    public $nom;
    public $esp;
    public $mat;
    public $tel;
    public $col;
    public $ate;
    public $tat;

    public function rules()
    {
        return array(
            array('nom', 'required'),
            array('nom', 'length', 'max' => 20),
            ///
            array('esp', 'required'),
            array('esp', 'length', 'max' => 2),
            ///
            array('mat', 'required'),
            array('mat', 'length', 'max' => 10),
            ///
            array('tel', 'required'),
            array('tel', 'length', 'max' => 30),
            ///
            array('col', 'required'),
            array('col', 'length', 'max' => 8),
            ///
            array('ate', 'required'),
            array('ate', 'length', 'max' => 1),
            ///
            array('tat', 'length', 'max' => 300),
        );
    }

    public function attributeLabels()
    {
        return array(
            'nom' => 'Nombre',
            'esp' => 'Especialidad',
            'mat' => 'Matrícula',
            'tel' => 'Teléfono',
            'col' => 'Color de referencia',
            'ate' => 'Tipo de atención',
            'tat' => 'Detalle horarios',
        );
    }

    /* public function encoding($attribute) {
         if (sistema::validar_encoding($this->$attribute) == false):
             $this->addError($attribute, $this->getAttributeLabel($attribute) . ' contiene caracteres no válidos.');
         endif;
     }*/

}
