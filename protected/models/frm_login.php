<?php

class frm_login extends CFormModel {

    public $dni;
    public $psw;
    private $_identity;
    private $rememberMe;

    public function rules() {

        return array(
            array('dni', 'required'),
            array('dni', 'length', 'max' => 9),
            array('psw', 'required'),
            array('psw', 'authenticate'),
        );
    }

    public function attributeLabels() {

        return array(
            'dni' => 'D.N.I.',
            'psw' => 'Contraseña',
        );
    }

    public function authenticate($attribute, $params) {

        if (!$this->hasErrors()) {
            $this->_identity = new UserIdentity($this->dni, $this->psw);
            if ($mensaje = $this->_identity->authenticate())
                $this->addError('psw', 'Contraseña Invalida');
            $this->psw = '';
        }
    }

    public function login() {
        if ($this->_identity === null) {
            $this->_identity = new UserIdentity($this->dni, $this->psw);
            $this->_identity->authenticate();
        }
        if ($this->_identity->errorCode === UserIdentity::ERROR_NONE) {
            $duration = $this->rememberMe ? 3600 * 24 * 30 : 0; // 30 days
            Yii::app()->user->login($this->_identity, $duration);
            return true;
        } else
            return false;
    }

}
