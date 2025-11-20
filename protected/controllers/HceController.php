<?php

class HceController extends Controller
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
        //phpinfo(); exit();
        //session.cookie_lifetime = 2592000
        //metodo usado por el filtro 'accessControl'
        return array(
            //TODOS TIENEN ACCESO A LA ACCION LOGIN, ERROR
            array('allow',
                'actions' => array(
                    ''
                ),
                'users' => array('*'),
            ),
            //TODAS LAS ACCIONES CON ACCESO PARA TODOS LOS USUARIOS LOGGEADOS //
            array('allow',
                'actions' => array(
                    'InsertarHce',
                    'HistoriasClinicas',
                    'InsertConfig',
                    'VerHistoriaClinica',
                    'GetTablaHce',
                    'GeneraPdfHC',
                    'SendFile'
                ),
                'expression' => "Yii::app()->session['USU']['Per_Usu']==4 || Yii::app()->session['USU']['Per_Usu'] == 5 || Yii::app()->session['USU']['Per_Usu'] == 7",
            ),
            array('allow',
                'actions' => array(
                    'Configuracion',
                    'Index',
                ),
                'expression' => "Yii::app()->session['USU']['Per_Usu']==4 || Yii::app()->session['USU']['Per_Usu'] == 5 || Yii::app()->session['USU']['Per_Usu'] == 7",
            ),
            array('allow',
                'actions' => array(
                    'AjaxValidaRegistro',
                    'AjaxUpdateUsuario',
                ),
                'expression' => "Yii::app()->session['USU']['Per_Usu'] == 5",
            ),
            array('allow',
                'actions' => array(
                    'HistoriasClinicas',
                    'VerHistoriaClinica',
                    'GeneraPdfHC',
                    'GetTablaHce'
                ),
                'expression' => "Yii::app()->session['USU']['Per_Usu'] == 6",
            ),
            array('allow',
                'actions' => array(),
                'expression' => "",
            ),
            //NEGAMOS TODOS LOS USUARIOS
            array('deny',
                'users' => array('*'),
            ),
        );
    }

    public function actionGeneraPdfHC()
    {
        ini_set('max_execution_time', 99999);
        ini_set('memory_limit', '1024M');


        if (Yii::app()->request->getParam('id')):

            $id = Yii::app()->request->getParam('id');
            $res = ConsultasHce::getHistoriaClinica($id);
            $html2pdf = Yii::app()->ePdf->HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(10, 10, 10, 10));
            $html2pdf->setDefaultFont('Arial');
            $html = $this->renderPartial('historiaClinicaPDF', array('res' => $res), true);
            $html2pdf->WriteHTML($html);
            $filename = 'HC-' . $id . '.pdf';
            $res = $html2pdf->Output($filename, 'D');
            echo CJSON::encode($res);
            Yii::app()->end();
        endif;
    }

    public function actionAjaxValidaRegistro()
    {
        $model = new frm_registro();

        $model->nom = (Yii::app()->request->getParam('reg-nom')) ? Yii::app()->request->getParam('reg-nom') : '';
        $model->ape = (Yii::app()->request->getParam('reg-ape')) ? Yii::app()->request->getParam('reg-ape') : '';
        $model->psw = (Yii::app()->request->getParam('reg-psw')) ? Yii::app()->request->getParam('reg-psw') : '';
        $model->cps = (Yii::app()->request->getParam('reg-cps')) ? Yii::app()->request->getParam('reg-cps') : '';
        $model->dni = (Yii::app()->request->getParam('reg-dni')) ? Yii::app()->request->getParam('reg-dni') : '';
        $per = (Yii::app()->request->getParam('reg-per')) ? Yii::app()->request->getParam('reg-per') : 0;

        $model->eml = (Yii::app()->request->getParam('reg-eml')) ? Yii::app()->request->getParam('reg-eml') : 'sep@sep.com.ar';
        $model->cem = (Yii::app()->request->getParam('reg-cem')) ? Yii::app()->request->getParam('reg-cem') : 'sep@sep.com.ar';
        $model->nac = (Yii::app()->request->getParam('reg-nac')) ? Yii::app()->request->getParam('reg-nac') : date('d/m/Y');
        $model->tel = (Yii::app()->request->getParam('reg-tel')) ? Yii::app()->request->getParam('reg-tel') : '1';
        $model->cel = (Yii::app()->request->getParam('reg-cel')) ? Yii::app()->request->getParam('reg-cel') : '1';
        $model->prov = (Yii::app()->request->getParam('reg-prov')) ? Yii::app()->request->getParam('reg-prov') : '1';
        $model->ciu = (Yii::app()->request->getParam('reg-ciu')) ? Yii::app()->request->getParam('reg-ciu') : '1';
        $model->dir = (Yii::app()->request->getParam('reg-dir')) ? Yii::app()->request->getParam('reg-dir') : '1';

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            Consultas::insertUsuario($model->nom, $model->ape, $model->dni, $model->psw, $model->eml, $model->tel, $model->cel, $model->prov, $model->ciu, $model->dir, $model->nac, $per);
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }


    public function actionAjaxUpdateUsuario()
    {
        $model = new frm_update_user();

        $tip = (Yii::app()->request->getParam('tip')) ? Yii::app()->request->getParam('tip') : 0;
        $model->psw = (Yii::app()->request->getParam('reg-psw')) ? Yii::app()->request->getParam('reg-psw') : '';
        $model->cps = (Yii::app()->request->getParam('reg-cps')) ? Yii::app()->request->getParam('reg-cps') : '';
        $model->dni = (Yii::app()->request->getParam('reg-dni')) ? Yii::app()->request->getParam('reg-dni') : '';
        $model->per = (Yii::app()->request->getParam('reg-per')) ? Yii::app()->request->getParam('reg-per') : 0;

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            ConsultasHce::updateUsuario($model->per, $model->psw, $tip);
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actionGetTablaHce()
    {
        if (Yii::app()->request->getParam('loadTbl')):

            $requestData = $_REQUEST;

            $columns = array(
                0 => 'Id_Hce',
                1 => 'Nom_Hce',
                2 => 'Ano_Hce',
                3 => 'Obs_Hce',
                4 => 'Fec_Hce',
                5 => 'Ffi_Hce',
                6 => 'Profesional_Hce',
                7 => 'Estado_Hce',
            );

            $query = "select COUNT(*) tot from hce_tbl join usu_tbl on Id_Usu = Profesional_Hce ";
            $rec = sistema::getFila($query);
            $totalData = $rec['tot'];
            $totalFiltered = $totalData;

            if (!empty($requestData['search']['value'])) {
                $sql = "select * from hce_tbl join usu_tbl on Id_Usu = Profesional_Hce "
                    . "where ";
                $array_search_terms = explode(" ", $requestData['search']['value']);

                $value = $requestData['search']['value'];
                $sql .= " (Nom_Hce like '%" . $value . "%' or CONCAT(Nom_Usu,' ',Ape_Usu) like '%" . $value . "%' or  Ano_Hce like '%" . $value . "%' or Obs_Hce like '%" . $value . "%' or Fec_Hce like '%" . $value . "%') ";

                $totalData = count($query);
                $totalFiltered = $totalData;

                $sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir']
                    . " LIMIT " . $requestData['length'] . " OFFSET " . $requestData['start'];

                $query = sistema::getFilas($sql);
            } else {
                $sql = "select * from hce_tbl join usu_tbl on Id_Usu = Profesional_Hce  "
                    . " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir']
                    . " LIMIT " . $requestData['length'] . " OFFSET " . $requestData['start'];

                $query = sistema::getFilas($sql);
            }

            $data = array();
            foreach ($query as $u):
                $data[] = array(
                    '<a href="verHistoriaClinica?id=' . $u['Id_Hce'] . '"><i
                                                        class="fa fa-binoculars"></i></a>
                                            <a href="GeneraPdfHC?id=' . $u['Id_Hce'] . '"><i class="fa fa-file-pdf-o"></i></a>',
                    ucwords($u['Nom_Hce']),
                    $u['Ano_Hce'],
                    $u['Obs_Hce'],
                    $u['Fec_Hce'],
                    $u['Ffi_Hce'],
                    $u['Nom_Usu'] . ' ' . $u['Ape_Usu'],
                    ($u['Estado_Hce'] == 1) ? 'CERRADO' : 'ANULADO'
                );
            endforeach;

            $json_data = array(
                "draw" => $requestData['draw'],   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw.
                "recordsTotal" => intval($totalData),  // total number of records
                "recordsFiltered" => intval($totalFiltered), // total number of records after searching, if there is no searching then totalFiltered = totalData
                "data" => $data   // total data array
            );

            echo CJSON::encode($json_data);
            Yii::app()->end();
        endif;
    }


    public function actionVerHistoriaClinica()
    {
        if (Yii::app()->request->getParam('id')):
            $id = Yii::app()->request->getParam('id');
            $res = ConsultasHce::getHistoriaClinica($id);
            $this->render('verHistoriaClinica', array('res' => $res));
        endif;
    }

    public function actionConfiguracion()
    {
        $mot = ConsultasHce::getMotivosConsultas();
        $ant = ConsultasHce::getAntecedentesConsultas();
        $med = ConsultasHce::getMedicacionConsultas();
        $ta = ConsultasHce::getExamenFisicosTa();
        $dia = ConsultasHce::getDiagonisticos();
        $der = ConsultasHce::getDerivacion();
        $usu = ConsultasHce::getUsuariosAdm();
        $this->render('configuracion', array('mot' => $mot, 'ant' => $ant, 'med' => $med, 'dia' => $dia, 'ta' => $ta, 'der' => $der, 'usu' => $usu));
    }

    public function actionHistoriasClinicas()
    {
        $this->render('HistoriasClinicas');
    }

    public function actionIndex()
    {
        $mot = ConsultasHce::getMotivosConsultas();
        $ant = ConsultasHce::getAntecedentesConsultas();
        $med = ConsultasHce::getMedicacionConsultas();
        $ta = ConsultasHce::getExamenFisicosTa();
        $dia = ConsultasHce::getDiagonisticos();
        $esp = Consultas::getEspecialidades();
        $der = ConsultasHce::getDerivacion();
        $this->render('index', array('mot' => $mot, 'ant' => $ant, 'med' => $med, 'ta' => $ta, 'dia' => $dia, 'esp' => $esp, 'der' => $der));
    }

    public function actionInsertarHce()
    {
        if (isset($_POST['imageData'])) {
            $imgData = base64_decode($_POST['imageData']);
            $paciente = $_POST['nomPac'];
            $image_name = str_replace('ñ', 'n', $paciente);
            $image_name = str_replace(' ', '', $image_name);

            $filePath = 'signature/' . $image_name . '.jpeg';

            $file = fopen($filePath, 'w');
            fwrite($file, $imgData);
            fclose($file);
        } else {
            $model = new frm_hce();

            $model->Nom_Hce = (Yii::app()->request->getParam('Nom_Hce')) ? Yii::app()->request->getParam('Nom_Hce') : '';
            $model->Fec_Hce = (Yii::app()->request->getParam('Fec_Hce')) ? Yii::app()->request->getParam('Fec_Hce') : '';
            $model->Ano_Hce = (Yii::app()->request->getParam('Ano_Hce')) ? Yii::app()->request->getParam('Ano_Hce') : null;
            $model->Soc_Hce = (Yii::app()->request->getParam('Soc_Hce')) ? Yii::app()->request->getParam('Soc_Hce') : null;
            $model->Obs_Hce = (Yii::app()->request->getParam('Obs_Hce')) ? Yii::app()->request->getParam('Obs_Hce') : null;

            $model->Tel_Hce = (Yii::app()->request->getParam('Tel_Hce')) ? Yii::app()->request->getParam('Tel_Hce') : null;
            $model->Dom_Hce = (Yii::app()->request->getParam('Dom_Hce')) ? Yii::app()->request->getParam('Dom_Hce') : null;

            $model->Motivo_Hce = (Yii::app()->request->getParam('Motivo_Hce')) ? Yii::app()->request->getParam('Motivo_Hce') : '';

            $model->MotivoDes_Hce = (Yii::app()->request->getParam('MotivoDes_Hce')) ? Yii::app()->request->getParam('MotivoDes_Hce') : null;
            $model->Antecedentes_Hce = (Yii::app()->request->getParam('Antecedentes_Hce')) ? Yii::app()->request->getParam('Antecedentes_Hce') : null;
            $model->AntecedentesDes_Hce = (Yii::app()->request->getParam('AntecedentesDes_Hce')) ? Yii::app()->request->getParam('AntecedentesDes_Hce') : null;
            $model->Medicacion_Hce = (Yii::app()->request->getParam('Medicacion_Hce')) ? Yii::app()->request->getParam('Medicacion_Hce') : null;
            $model->MedicacionDes_Hce = (Yii::app()->request->getParam('MedicacionDes_Hce')) ? Yii::app()->request->getParam('MedicacionDes_Hce') : null;
            $model->Ta_Hce = (Yii::app()->request->getParam('Ta_Hce')) ? Yii::app()->request->getParam('Ta_Hce') : null;
            $model->Ox_Hce = (Yii::app()->request->getParam('Ox_Hce')) ? Yii::app()->request->getParam('Ox_Hce') : null;
            $model->Tem_Hce = (Yii::app()->request->getParam('Tem_Hce')) ? Yii::app()->request->getParam('Tem_Hce') : null;
            $model->FCard_Hce = (Yii::app()->request->getParam('FCard_Hce')) ? Yii::app()->request->getParam('FCard_Hce') : null;
            $model->FResp_Hce = (Yii::app()->request->getParam('FResp_Hce')) ? Yii::app()->request->getParam('FResp_Hce') : null;
            $model->ExamenFisicoDes_Hce = (Yii::app()->request->getParam('ExamenFisicoDes_Hce')) ? Yii::app()->request->getParam('ExamenFisicoDes_Hce') : null;
            $model->Diagnostico_Hce = (Yii::app()->request->getParam('Diagnostico_Hce')) ? Yii::app()->request->getParam('Diagnostico_Hce') : null;
            $model->DiagnosticoOtro_Hce = (Yii::app()->request->getParam('DiagnosticoOtro_Hce')) ? Yii::app()->request->getParam('DiagnosticoOtro_Hce') : null;
            $model->DiagnosticoComplementario_Hce = (Yii::app()->request->getParam('DiagnosticoComplementario_Hce')) ? Yii::app()->request->getParam('DiagnosticoComplementario_Hce') : null;
            $model->Tratamiento_Hce = (Yii::app()->request->getParam('Tratamiento_Hce')) ? Yii::app()->request->getParam('Tratamiento_Hce') : null;
            $model->Interconsulta_Hce = (Yii::app()->request->getParam('Interconsulta_Hce')) ? Yii::app()->request->getParam('Interconsulta_Hce') : null;
            $model->Derivacion_Hce = (Yii::app()->request->getParam('Derivacion_Hce')) ? Yii::app()->request->getParam('Derivacion_Hce') : null;
            $SignaturePac_Hce = (Yii::app()->request->getParam('nomSignaturePac')) ? Yii::app()->request->getParam('nomSignaturePac') : '';
            $SignaturePro_Hce = (Yii::app()->request->getParam('nomSignaturePro')) ? Yii::app()->request->getParam('nomSignaturePro') : '';
            $SignatureMedHos_Hce = (Yii::app()->request->getParam('nomSignatureMedHos')) ? Yii::app()->request->getParam('nomSignatureMedHos') : '';
            $SignatureEnf_Hce = (Yii::app()->request->getParam('nomSignatureEnf')) ? Yii::app()->request->getParam('nomSignatureEnf') : '';

            $SignaturePro_Hce = str_replace('ñ', 'n', $SignaturePro_Hce);
            $SignaturePro_Hce = str_replace(' ', '', $SignaturePro_Hce);

            $SignaturePac_Hce = str_replace('ñ', 'n', $SignaturePac_Hce);
            $SignaturePac_Hce = str_replace(' ', '', $SignaturePac_Hce);

            $SignatureMedHos_Hce = str_replace('ñ', 'n', $SignatureMedHos_Hce);
            $SignatureMedHos_Hce = str_replace(' ', '', $SignatureMedHos_Hce);

            $SignatureEnf_Hce = str_replace('ñ', 'n', $SignatureEnf_Hce);
            $SignatureEnf_Hce = str_replace(' ', '', $SignatureEnf_Hce);

            $Estado = (Yii::app()->request->getParam('estado')) ? Yii::app()->request->getParam('estado') : '';

            if ($model->validate()):
                $id = ConsultasHce::insertHce($model->Nom_Hce,$model->Fec_Hce, $model->Ano_Hce, $model->Soc_Hce, $model->Obs_Hce, $model->Tel_Hce, $model->Dom_Hce, $model->Motivo_Hce, $model->MotivoDes_Hce, $model->Antecedentes_Hce, $model->AntecedentesDes_Hce, $model->Medicacion_Hce, $model->MedicacionDes_Hce, $model->Ta_Hce, $model->Ox_Hce, $model->Tem_Hce, $model->FCard_Hce, $model->FResp_Hce, $model->ExamenFisicoDes_Hce, $model->Diagnostico_Hce, $model->DiagnosticoOtro_Hce, $model->DiagnosticoComplementario_Hce, $model->Interconsulta_Hce, $model->Derivacion_Hce, $SignaturePac_Hce, $SignaturePro_Hce, $SignatureMedHos_Hce, $SignatureEnf_Hce, $Estado, $model->Tratamiento_Hce);
                $id = $id['LAST_INSERT_ID()'];
                $res = array(
                    'error' => false,
                    'id' => $id
                );

            /*$email = (Yii::app()->request->getParam('Email_Hce')) ? Yii::app()->request->getParam('Email_Hce') : '';
            if (trim($email) != ''):
                self::actionSendFile($id, $email);
            endif;*/
            else:
                $res = array(
                    'error' => true,
                    'info' => $model->errors,
                );
            endif;
            echo CJSON::encode($res);
        }
    }

    public function actionInsertConfig()
    {
        $model = new frm_config();

        $model->det = (Yii::app()->request->getParam('det')) ? Yii::app()->request->getParam('det') : '';
        $model->tipReg = (Yii::app()->request->getParam('tipReg')) ? Yii::app()->request->getParam('tipReg') : '';

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            if ($model->tipReg == 1):
                ConsultasHce::insertMotivosConsultas($model->det);
            endif;
            if ($model->tipReg == 2):
                ConsultasHce::insertAntecendetesConsultas($model->det);
            endif;
            if ($model->tipReg == 3):
                ConsultasHce::insertMedicacionConsultas($model->det);
            endif;
            if ($model->tipReg == 4):
                ConsultasHce::insertTA($model->det);
            endif;
            if ($model->tipReg == 5):
                ConsultasHce::insertDiagnostico($model->det);
            endif;
            if ($model->tipReg == 6):
                ConsultasHce::insertDerivacion($model->det);
            endif;
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actionSendFile()
    {
        ini_set('max_execution_time', 99999);
        ini_set('memory_limit', '1024M');

        $id = (Yii::app()->request->getParam('id')) ? Yii::app()->request->getParam('id') : '';
        $email = (Yii::app()->request->getParam('email')) ? Yii::app()->request->getParam('email') : '';

        $res = ConsultasHce::getHistoriaClinica($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF('P', 'A4', 'en', true, 'UTF-8', array(10, 10, 10, 10));
        $html2pdf->setDefaultFont('Arial');
        $html = $this->renderPartial('historiaClinicaPDF', array('res' => $res), true);
        $html2pdf->WriteHTML($html);
        $filename = 'HC-' . $id . '.pdf';
        $pdf = $html2pdf->Output('signature/' . $filename, 'F');

        //variables para los campos
        $nombre = 'Brian'; // required
        $email_from = 'turnos@sepweb.net';

        $nombrearchivo = 'signature/' . $filename;
        $archivo = file_get_contents($nombrearchivo);

        $message_texte = 'Historia Clínica de1 ' . $res['Nom_Hce'];

//-----------------------------------------------
        //GENERE LA FRONTIERE DU MAIL ENTRE TEXTE ET HTML
        //-----------------------------------------------
        $frontiere = '-----=' . md5(uniqid(mt_rand()));
        //-----------------------------------------------
        //HEADERS DU MAIL
        //-----------------------------------------------
        $headers = 'From: "Sep HC" <' . $email_from . '>' . "\n";
        $headers .= 'Return-Path: <' . $email_from . '>' . "\n";
        $headers .= 'MIME-Version: 1.0' . "\n";
        $headers .= 'Content-Type: multipart/mixed; boundary="' . $frontiere . '"';
        //-----------------------------------------------
        //MESSAGE TEXTE
        //-----------------------------------------------
        $message = 'This is a multi-part message in MIME format.' . "\n\n";
        $message .= '--' . $frontiere . "\n";
        $message .= 'Content-Type: text/plain; charset="iso-8859-1"' . "\n";
        $message .= 'Content-Transfer-Encoding: 8bit' . "\n\n";
        $message .= $message_texte . "\n\n";
        //-----------------------------------------------
        //MESSAGE HTML
        //-----------------------------------------------
        $message .= '--' . $frontiere . "\n";
        $message .= 'Content-Type: text/html; charset="iso-8859-1"' . "\n";
        $message .= 'Content-Transfer-Encoding: 8bit' . "\n\n";
        $message .= $message_texte . "\n\n";
        $message .= '--' . $frontiere . "\n";
        //-----------------------------------------------
        //PIECE JOINTE
        //-----------------------------------------------
        $message .= 'Content-Type: application/pdf; name="' . $filename . '"' . "\n";
        $message .= 'Content-Transfer-Encoding: base64' . "\n";
        $message .= 'Content-Disposition:attachement; filename="' . $filename . '"' . "\n\n";
        $message .= chunk_split(base64_encode(file_get_contents($nombrearchivo))) . "\n";


        //enviamos el email
        if (mail($email, 'Historia Clínica - Sep ', $message, $headers)):
            unlink($nombrearchivo);
            echo "true";
        else:
            echo "false";
        endif;

    }

}