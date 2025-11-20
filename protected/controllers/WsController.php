<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
header('Access-Control-Allow-Methods: GET,POST');


class WsController extends Controller
{

    public function filters()
    {
        //filtros para todos los actions
        return array(
            'accessControl',
        );
    }

    public function accessRules()
    {
        //metodo usado por el filtro 'accessControl'
        return array(
            //TODOS TIENEN ACCESO A LA ACCION LOGIN, ERROR
            array('allow',
                'actions' => array(
                    'GetEspecialidades',
                    'GetObraSocial',
                    'GetPlanes',
                    'GetEspecialidadades',
                    'GetProfesionales',
                    'GetDiasLaborales',
                    'GetVacaciones',
                    'ValidaFecha',
                    'GetHorarios'
                ),
                'users' => array('*'),
            ),
            //TODAS LAS ACCIONES CON ACCESO PARA TODOS LOS USUARIOS LOGGEADOS //
            array('allow',
                'actions' => array(
                    ''
                ),
                'users' => array('@'),
            ),
            array('allow',
                'actions' => array(
                    '',
                ),
                'expression' => "",
            ),
            //NEGAMOS TODOS LOS USUARIOS
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    public function actionGetEspecialidades()
    {
        $res = Consultas::getEspecialidades();
        echo json_encode($res);
    }

    public function actionGetObraSocial()
    {
        $res = Consultas::getObraSocial();
        echo json_encode($res);
    }

    public function actionGetPlanes()
    {
        $obs = Yii::app()->getRequest()->getParam('obs');
        if ($obs) {
            $res = Consultas::getPlanes($obs);
            echo json_encode($res);
        }
    }

    public function actionGetEspecialidadades()
    {
        $res = Consultas::getEspecialidades();
        echo json_encode($res);
    }

    public function actionGetProfesionales()
    {
        $esp = Yii::app()->request->getParam('esp');
        $obs = Yii::app()->request->getParam('obs');
        $res = Consultas::getMedicos($esp);
        $pro = array();
        $obs = $obs . ',';
        foreach ($res as $r):
            $obsMed = $r['Obs_Med'] . ',';
            $x = strpos($obsMed, $obs);
            $x = (string)$x;
            if (trim($x) != ''):
                $pro[] = array(
                    'id' => $r['Id_Med'],
                    'pro' => $r['Nom_Med']
                );
            endif;
        endforeach;
        echo CJSON::encode($pro);
    }

    public function actionGetDiasLaborales()
    {
        $med = Yii::app()->request->getParam('med');
        if ($med) {
            $res = Consultas::getDiasLaborales($med);
            $res = substr($res, 0, -1);
            $res = explode(',', $res);
            $arr = '';
            for ($i = 1; $i <= 6; $i++):
                $resDia = array_search($i, $res);
                if (is_bool($resDia)):
                    if ($i == 1):
                        $arr .= "mo,";
                    elseif ($i == 2):
                        $arr .= "tu,";
                    elseif ($i == 3):
                        $arr .= "we,";
                    elseif ($i == 4):
                        $arr .= "th,";
                    elseif ($i == 5):
                        $arr .= "fr,";
                    elseif ($i == 6):
                        $arr .= "sa,";
                    endif;
                endif;
            endfor;
            $res = $arr . "su";
            $res = explode(',', $res);
            echo CJSON::encode($res);
        }
    }

    public function actionGetVacaciones()
    {
        $med = Yii::app()->request->getParam('med');
        $res = Consultas::getVacaciones($med);
        if ($res):
            $fde = array(
                'year' => (int)date("Y", strtotime($res[0]['Fde_Vac'])),
                'month' => (int)date("m", strtotime($res[0]['Fde_Vac'])),
                'day' => (int)date("d", strtotime($res[0]['Fde_Vac'])),
            );

            $year = gmdate('Y', strtotime('-1 days', strtotime($res[0]['Fha_Vac'])));
            $month = gmdate('m', strtotime('-1 days', strtotime($res[0]['Fha_Vac'])));
            $day = gmdate('d', strtotime('-1 days', strtotime($res[0]['Fha_Vac'])));
            $fha = array(
                'year' => (int)$year,
                'month' => (int)$month,
                'day' => (int)$day,
            );

            $res[0] = array(
                'begin' => $fde,
                'end' => $fha
            );

            echo CJSON::encode($res);
        endif;
    }

    public function actionValidaFecha()
    {
        $med = Yii::app()->request->getParam('med');
        $per = (Yii::app()->request->getParam('per')) ? Yii::app()->request->getParam('per') : 2;
        $res = Consultas::wsValidaFecha($med, $per);
        echo CJSON::encode($res);
    }

    public function actionGetHorarios()
    {
        $fec = Yii::app()->request->getParam('fec');
        $med = Yii::app()->request->getParam('med');
        $res = Consultas::getHorarios($fec, $med);
        echo CJSON::encode($res);
    }

}
