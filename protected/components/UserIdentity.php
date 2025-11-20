<?php

class UserIdentity extends CUserIdentity
{

    public function authenticate()
    {
        $res = Consultas::getCuenta($this->username, $this->password);
        if ($res):
            Yii::app()->session['USU'] = $res;
           // $dispositivo = sistema::detectarDispositivo();
          //  Yii::app()->session['DISPOSITIVO'] = $dispositivo;
            Yii::app()->session['DISPOSITIVO'] = 'tablet';

            //10/04/2017 RJJ Si se desea que las claves expiren segun la fecha descomentar las lineas:
            //if ($res['USU_FEX'] == 0 or $res['USU_FEX'] >= date('Ymd')):
//            Adus_Tbl_Asysusua::set_ingreso(Yii::app()->session['usuario']['USU_IDE']);
//            Adus_Tbl_Asylog::set_log('LGIN');

            return $this->errorCode = self::ERROR_NONE;
//            else:
//
//                Adus_Tbl_Asylog::set_log('PWEX');
//                return 'Su contrase�a ha expirado.';
//            endif;

        else:
            //Adus_Tbl_Asylog::set_log('PWER', $this->username);
            return 'El usuario y/o contraseña no son válidos.';

        endif;
    }

}
