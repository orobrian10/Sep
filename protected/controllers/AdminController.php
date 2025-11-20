<?php

class AdminController extends Controller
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
            array(
                'allow',
                'actions' => array(
                    ''
                ),
                'users' => array('*'),
            ),
            //TODAS LAS ACCIONES CON ACCESO PARA TODOS LOS USUARIOS LOGGEADOS //
            array(
                'allow',
                'actions' => array(
                    ''
                ),
                'users' => array('@'),
            ),
            array(
                'allow',
                'actions' => array(
                    'Index',
                    'Especialidad',
                    'AjaxValidaEspecialidad',
                    'NuevoProfesional',
                    'AjaxValidaProfesional',
                    'EliminarProfesional',
                    'Turnos',
                    'UsuariosRegistrados',
                    'EliminarUsuario',
                    'TurnosProgramados',
                    'AjaxSugerirUsuarios',
                    'ObraSocial',
                    'NuevaObraSocial',
                    'NuevoPlan',
                    'AnularObraSocial',
                    'Novedades',
                    'AjaxValidaNovedad',
                    'generarTurno',
                    'NuevasVacaciones',
                    'Vacaciones',
                    'AnularVacaciones',
                    'TurnosSinConfirmar',
                    'AjaxModificaUsuario',
                    'GetTablaUsuariosRegistrados',
                    'VerTurnos',
                    'ReporteSocios',
                    'GetTablaSocios',
                    'GetSocioDetalle'
                ),
                'expression' => "Yii::app()->session['USU']['Per_Usu']==3 || Yii::app()->session['USU']['Per_Usu']==5 || Yii::app()->session['USU']['Per_Usu']==7",
            ),
            //NEGAMOS TODOS LOS USUARIOS
            array(
                'deny',
                'users' => array('*'),
            ),
        );
    }

    public function actionVerTurnos()
    {
        $res = Consultas::getTurnosUsuario();
        $this->render('verTurnos', array('res' => $res));
    }


    public function actionGetTablaUsuariosRegistrados()
    {
        if (Yii::app()->request->getParam('loadTbl')):

            $requestData = $_REQUEST;

            $columns = array(
                0 => 'Id_Usu',
                1 => 'Nom_Usu',
                2 => 'Ape_Usu',
                3 => 'Tel_Usu',
                4 => 'Cel_Usu',
                5 => 'Pro_Usu',
                6 => 'Ciu_Usu',
                7 => 'Dir_Usu',
                8 => 'Eml_Usu',
                9 => 'Dni_Usu',
                10 => 'Psw_Usu',
            );

            $sql = "select * from usu_tbl where Est_Usu  = 1 ";
            $query = sistema::getFilas($sql);
            $totalFiltered = count($query);

            if (!empty($requestData['search']['value'])) {
                $sql = "select * from usu_tbl "
                    . "where Est_Usu  = 1 and ";
                $array_search_terms = explode(" ", $requestData['search']['value']);

                $value = $requestData['search']['value'];
                $sql .= " (Nom_Usu like '%" . $value . "%' or  Ape_Usu like '%" . $value . "%' or Tel_Usu like '%" . $value . "%' or Cel_Usu like '%" . $value . "%' or CONCAT(Nom_Usu,' ',Ape_Usu) like '%" . $value . "%' or Dni_Usu like '%" . $value . "%')";

                $sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir']
                    . " LIMIT " . $requestData['length'] . " OFFSET " . $requestData['start'];

                $query = sistema::getFilas($sql);

                $totalData = count($query);
            } else {
                $sql = "select * from usu_tbl where Est_Usu = 1 "
                    . " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir']
                    . " LIMIT " . $requestData['length'] . " OFFSET " . $requestData['start'];

                $query = sistema::getFilas($sql);
                $totalData = count($query);
            }

            $data = array();
            foreach ($query as $u):
                $data[] = array(
                    '<a style="color:#000;" tag="lnk-eliminar" id="' . $u['Id_Usu'] . '" nom="' . $u['Nom_Usu'] . '" title="Eliminar Usuario" href="#"><i class="fa fa-trash-o"></i></a> <a style="color:#000;" tag="lnk-upd" nom="' . ucwords($u['Nom_Usu']) . '" ape="' . ucwords($u['Ape_Usu']) . '" tel="' . $u['Tel_Usu'] . '" cel="' . $u['Cel_Usu'] . '" pro="' . $u['Pro_Usu'] . '" loc="' . $u['Ciu_Usu'] . '" eml="' . $u['Eml_Usu'] . '" dir="' . $u['Dir_Usu'] . '" id="' . $u['Id_Usu'] . '" title="Editar Profesional" href="#"><i class="fa fa-edit"></i></a>',
                    ucwords($u['Nom_Usu']),
                    ucwords($u['Ape_Usu']),
                    $u['Tel_Usu'],
                    $u['Cel_Usu'],
                    Consultas::getProvincia($u['Pro_Usu']),
                    Consultas::getLocalidad($u['Ciu_Usu']),
                    ucwords($u['Dir_Usu']),
                    $u['Eml_Usu'],
                    $u['Dni_Usu'],
                    $u['Per_Usu'] == 0 ? $u['Psw_Usu'] : '',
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

    public function actionAjaxModificaUsuario()
    {
        $model = new frm_registro();

        $model->nom = (Yii::app()->request->getParam('reg-nom')) ? Yii::app()->request->getParam('reg-nom') : '';
        $model->ape = (Yii::app()->request->getParam('reg-ape')) ? Yii::app()->request->getParam('reg-ape') : '';
        $model->psw = (Yii::app()->request->getParam('reg-psw')) ? Yii::app()->request->getParam('reg-psw') : '1';
        $model->cps = (Yii::app()->request->getParam('reg-cps')) ? Yii::app()->request->getParam('reg-cps') : '1';

        $id = (Yii::app()->request->getParam('reg-id')) ? Yii::app()->request->getParam('reg-id') : '';
        $model->eml = (Yii::app()->request->getParam('reg-eml')) ? Yii::app()->request->getParam('reg-eml') : '';
        $model->cem = (Yii::app()->request->getParam('reg-cem')) ? Yii::app()->request->getParam('reg-cem') : '';
        $model->tel = (Yii::app()->request->getParam('reg-tel')) ? Yii::app()->request->getParam('reg-tel') : '';
        $model->cel = (Yii::app()->request->getParam('reg-cel')) ? Yii::app()->request->getParam('reg-cel') : '';

        $model->dni = (Yii::app()->request->getParam('reg-dni')) ? Yii::app()->request->getParam('reg-dni') : '1';
        $model->nac = (Yii::app()->request->getParam('reg-nac')) ? Yii::app()->request->getParam('reg-nac') : '10/10/1998';
        $model->prov = (Yii::app()->request->getParam('reg-prov')) ? Yii::app()->request->getParam('reg-prov') : '1';
        $model->ciu = (Yii::app()->request->getParam('reg-ciu')) ? Yii::app()->request->getParam('reg-ciu') : '1';
        $model->dir = (Yii::app()->request->getParam('reg-dir')) ? Yii::app()->request->getParam('reg-dir') : '1';
        $model->tip = 2;

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            Consultas::updateUsuario($id, $model->eml, $model->tel, $model->cel, $model->nom, $model->ape);
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actiongenerarTurno()
    {
        //$tur = Consultas::getTurnos();
        $obs = Consultas::getObraSocial();
        // $pla = Consultas::getPlanes();
        $esp = Consultas::getEspecialidades();
        //  $med = Consultas::getMedicos();
        //$hor = Consultas::getHorarios();
        $this->render('generarTurno', array('obs' => $obs, 'esp' => $esp));
    }

    public function actionTurnosSinConfirmar()
    {
        $tur = Consultas::getTurnosSinActivar();
        $this->render('turnosSinConfirmar', array('tur' => $tur));
    }


    public function actionIndex()
    {
        $tur = Consultas::getTurnosHoy();
        $cant = count($tur);
        $med = Consultas::getMedicosEsp();
        $this->render('index', array('med' => $med, 'cant' => $cant, 'tur' => $tur));
    }

    public function actionAjaxValidaNovedad()
    {
        $model = new frm_novedades();

        $model->tit = (Yii::app()->request->getParam('tit')) ? Yii::app()->request->getParam('tit') : '';
        $model->txt = (Yii::app()->request->getParam('txt')) ? Yii::app()->request->getParam('txt') : '';

        if ($model->validate()):
            $res = Consultas::insertNovedad($model->tit, $model->txt);
            $res = true;
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actionNovedades()
    {
        $this->render('novedades');
    }

    public function actionEspecialidad()
    {
        $esp = Consultas::getEspecialidades();
        $this->render('nuevaEsp', array('esp' => $esp));
    }

    public function actionAjaxValidaEspecialidad()
    {
        $model = new frm_especialidad();

        $model->nom = (Yii::app()->request->getParam('nom')) ? Yii::app()->request->getParam('nom') : '';

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            Consultas::insertEspecialidad($model->nom);
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actionNuevoProfesional()
    {
        $med = Consultas::getMedicosEsp();
        $esp = Consultas::getEspecialidades();
        $hor = Consultas::getHorasLaborales();
        $obs = Consultas::getObraSocial();
        $upd = (Yii::app()->request->getParam('upd')) ? Yii::app()->request->getParam('upd') : 0;
        $this->render('nuevoProf', array('med' => $med, 'esp' => $esp, 'hor' => $hor, 'upd' => $upd, 'obs' => $obs));
    }

    public function actionObraSocial()
    {
        $this->render('obrasSociales');
    }

    public function actionNuevaObraSocial()
    {
        $tip = 0;
        if (Yii::app()->request->getParam('nom')):
            $nom = Yii::app()->request->getParam('nom');
            $res = Consultas::insertObraSocial($nom);
            $tip = 1;
        endif;
        $this->render('obrasSociales', array('tip' => $tip));
    }

    public function actionVacaciones()
    {
        $med = Consultas::getProfesionales();
        $vac = Consultas::getListaVacaciones();
        $this->render('vacaciones', array('med' => $med, 'vac' => $vac));
    }

    public function actionAnularVacaciones()
    {
        if (Yii::app()->request->getParam('id')):
            $id = Yii::app()->request->getParam('id');
            $res = Consultas::deleteVacaciones($id);
            echo CJSON::encode($res);
        endif;
    }

    public function actionNuevasVacaciones()
    {
        if (Yii::app()->request->getParam('med') && Yii::app()->request->getParam('fde') && Yii::app()->request->getParam('fha')):
            $med = Yii::app()->request->getParam('med');
            $fde = Yii::app()->request->getParam('fde');
            $fha = Yii::app()->request->getParam('fha');
            $res = Consultas::insertVacaciones($med, $fde, $fha);
            $this->redirect('vacaciones');
        endif;
    }

    public function actionNuevoPlan()
    {
        $tip = 0;
        if (Yii::app()->request->getParam('nompla') && Yii::app()->request->getParam('obspla')):
            $nom = Yii::app()->request->getParam('nompla');
            $obs = Yii::app()->request->getParam('obspla');
            $res = Consultas::insertPlan($nom, $obs);
            $tip = 2;
        endif;
        $this->render('obrasSociales', array('tip' => $tip, 'obs' => $obs));
    }

    public function actionAjaxValidaProfesional()
    {
        $model = new frm_profesionales();

        $model->nom = (Yii::app()->request->getParam('nom')) ? Yii::app()->request->getParam('nom') : '';
        $model->esp = (Yii::app()->request->getParam('esp')) ? Yii::app()->request->getParam('esp') : '';
        $model->mat = (Yii::app()->request->getParam('mat')) ? Yii::app()->request->getParam('mat') : '1';
        $model->tel = (Yii::app()->request->getParam('tel')) ? Yii::app()->request->getParam('tel') : '';
        $model->col = (Yii::app()->request->getParam('col')) ? Yii::app()->request->getParam('col') : '';
        $model->ate = (Yii::app()->request->getParam('ate')) ? Yii::app()->request->getParam('ate') : '';
        $model->tat = (Yii::app()->request->getParam('tat')) ? Yii::app()->request->getParam('tat') : '';

        $esp2 = (Yii::app()->request->getParam('esp2')) ? Yii::app()->request->getParam('esp2') : 0;


        $id = (Yii::app()->request->getParam('upd') != 0 && Yii::app()->request->getParam('upd')) ? Yii::app()->request->getParam('upd') : 1;
        $lun = (Yii::app()->request->getParam('horLun') != 0) ? Yii::app()->request->getParam('horLun') : 0;
        $mar = (Yii::app()->request->getParam('horMar') != 0) ? Yii::app()->request->getParam('horMar') : 0;
        $mie = (Yii::app()->request->getParam('horMie') != 0) ? Yii::app()->request->getParam('horMie') : 0;
        $jue = (Yii::app()->request->getParam('horJue') != 0) ? Yii::app()->request->getParam('horJue') : 0;
        $vie = (Yii::app()->request->getParam('horVie') != 0) ? Yii::app()->request->getParam('horVie') : 0;
        $sab = (Yii::app()->request->getParam('horSab') != 0) ? Yii::app()->request->getParam('horSab') : 0;

        $obs = (Yii::app()->request->getParam('listaObs') != 0) ? Yii::app()->request->getParam('listaObs') : 0;

        $lun = (substr($lun, -1) == ',') ? substr($lun, 0, -1) : $lun;
        $mar = (substr($mar, -1) == ',') ? substr($mar, 0, -1) : $mar;
        $mie = (substr($mie, -1) == ',') ? substr($mie, 0, -1) : $mie;
        $jue = (substr($jue, -1) == ',') ? substr($jue, 0, -1) : $jue;
        $vie = (substr($vie, -1) == ',') ? substr($vie, 0, -1) : $vie;
        $sab = (substr($sab, -1) == ',') ? substr($sab, 0, -1) : $sab;
        $obs = (substr($obs, -1) == ',') ? substr($obs, 0, -1) : $obs;

        if ($model->validate()):
            $res = array(
                'error' => false,
            );
            if ($id != 1):
                Consultas::updateMedico($id, $model->nom, $model->esp, $esp2, $model->tel, $model->mat, $model->col, $model->ate, $model->tat, $lun, $mar, $mie, $jue, $vie, $sab, $obs);
            else:
                Consultas::insertMedico($model->nom, $model->esp, $esp2, $model->tel, $model->mat, $model->col, $model->ate, $model->tat, $lun, $mar, $mie, $jue, $vie, $sab, $obs);
            endif;
        else:
            $res = array(
                'error' => true,
                'info' => $model->errors,
            );
        endif;
        echo CJSON::encode($res);
    }

    public function actionEliminarProfesional()
    {
        $id = Yii::app()->request->getParam('id');
        $res = Consultas::deleteMedico($id);
        echo CJSON::encode($res);
    }

    public function actionAnularObraSocial()
    {
        if (Yii::app()->request->getParam('id')):
            $id = Yii::app()->request->getParam('id');
            $res = Consultas_Lgc::anularObraSocial($id);
            echo CJSON::encode($res);
        endif;
    }

    public function actionTurnos()
    {
        if (Yii::app()->request->getParam('fde') && Yii::app()->request->getParam('fha')):
            $fde = Yii::app()->request->getParam('fde');
            $fha = Yii::app()->request->getParam('fha');
            $dni = Yii::app()->request->getParam('dni');
            $pac = Yii::app()->request->getParam('pac');
            $med = Yii::app()->request->getParam('med');
            $obs = Yii::app()->request->getParam('obs');
            $esp = Yii::app()->request->getParam('esp');
            $tur = Consultas::getTurnosConfirmados($fde, $fha, $dni, $med, $obs, $esp);
            $this->render('turnos', array('tur' => $tur, 'fde' => $fde, 'fha' => $fha, 'dni' => $dni, 'pac' => $pac, 'medX' => $med, 'obsX' >= $obs, 'espX' => $esp));
            Yii::app()->end();
        endif;
        $fha = date('d/m/Y', strtotime("+1 month"));
        $fde = date('d/m/Y');
        $this->render('turnos', array('fde' => $fde, 'fha' => $fha));
    }

    public function actionUsuariosRegistrados()
    {
        $usu = Consultas::getUsuarios();
        $this->render('usuariosReg', array('usu' => $usu));
    }

    public function actionEliminarUsuario()
    {
        $id = Yii::app()->request->getParam('id');
        $res = Consultas::deleteUsuario($id);
        echo CJSON::encode($res);
    }

    public function actionTurnosProgramados()
    {
        $fde = Yii::app()->request->getParam('fde');
        $fha = Yii::app()->request->getParam('fha');
        $res = Consultas::getTurnosProgramados($fde, $fha);
        echo CJSON::encode($res);
    }

    public function actionAjaxSugerirUsuarios()
    {
        if (Yii::app()->request->isAjaxRequest && isset($_GET['q'])):
            $tipo = 1;
            if (isset($_GET['tipo']) && $_GET['tipo'] == 2):
                $tipo = 2;
                $pacientes = Consultas::getUsuariosDNI($_GET['q']);
            else:
                $pacientes = Consultas::getUsuarios($_GET['q']);
            endif;

            if (isset($_GET['jui'])):
                $res = array();
                foreach ($pacientes as $p):
                    $res[] = array(
                        'value' => ($tipo == 1) ? strtoupper($p['Nom_Usu'] . ' ' . $p['Ape_Usu']) : $p['Dni_Usu'],
                        'nombre' => strtoupper($p['Nom_Usu'] . ' ' . $p['Ape_Usu']),
                        'dni' => $p['Dni_Usu'],
                        'id' => $p['Id_Usu']
                    );
                endforeach;
                echo CJSON::encode($res);
            endif;
        endif;
    }
    public function actionReporteSocios()
    {
        $this->render('reporteSocios');
    }

    public function actionGetTablaSocios()
    {
        if (Yii::app()->request->getParam('loadTbl')):

            $requestData = $_REQUEST;

            $columns = array(
                0 => 'Nombre_Soc',
                1 => 'Apellido_Soc',
                2 => 'Doc_Numero_Soc',
                3 => 'Email_Soc',
                4 => 'Telefono_Soc',
                5 => 'Fecha_Registro_Soc',
                6 => 'Tipo_Pago_Soc',
                7 => 'Archivo_Soc',
            );

            $sql = "select * from soc_tbl where 1=1 ";

            // Filtros
            // Estado
            $estado = isset($requestData['estado']) ? $requestData['estado'] : '';
            if ($estado !== '') {
                $sql .= " AND Est_Soc = '" . $estado . "' ";
            }

            // Tipo Doc
            if (!empty($requestData['doc_tipo'])) {
                var_dump($requestData['doc_tipo']);
                exit();
                $sql .= " AND Doc_Tipo_Soc = '" . $requestData['doc_tipo'] . "' ";
            }

            // Nro Doc
            if (!empty($requestData['doc_nro'])) {
                $sql .= " AND Doc_Numero_Soc LIKE '%" . $requestData['doc_nro'] . "%' ";
            }

            // Tipo Pago
            if (!empty($requestData['tipo_pago'])) {
                $sql .= " AND Tipo_Pago_Soc = '" . $requestData['tipo_pago'] . "' ";
            }

            // Fechas
            if (!empty($requestData['fecha_desde'])) {
                $sql .= " AND Fecha_Registro_Soc >= '" . $requestData['fecha_desde'] . " 00:00:00' ";
            }
            if (!empty($requestData['fecha_hasta'])) {
                $sql .= " AND Fecha_Registro_Soc <= '" . $requestData['fecha_hasta'] . " 23:59:59' ";
            }

            // Busqueda General
            if (!empty($requestData['search']['value'])) {
                $value = $requestData['search']['value'];
                $sql .= " AND (Nombre_Soc like '%" . $value . "%' or Apellido_Soc like '%" . $value . "%' or Doc_Numero_Soc like '%" . $value . "%' or Email_Soc like '%" . $value . "%' or CONCAT(Nombre_Soc,' ',Apellido_Soc) like '%" . $value . "%')";
            }

            // Obtener total filtrado antes del limit
            $queryTotal = sistema::getFilas($sql);
            $totalFiltered = count($queryTotal);
            $totalData = $totalFiltered;

            $sql .= " ORDER BY " . $columns[$requestData['order'][0]['column']] . " " . $requestData['order'][0]['dir']
                . " LIMIT " . $requestData['length'] . " OFFSET " . $requestData['start'];

            $query = sistema::getFilas($sql);

            $data = array();
            foreach ($query as $s):
                $archivo = '';
                if (!empty($s['Archivo_Soc'])) {
                    $archivo = '<a href="' . Yii::app()->baseUrl . '/uploads/socios/' . $s['Archivo_Soc'] . '" target="_blank" class="btn btn-xs btn-info"><i class="fa fa-download"></i> Descargar</a>';
                } else {
                    $archivo = '<span class="label label-default">Sin archivo</span>';
                }

                $tipoPago = '';
                if ($s['Tipo_Pago_Soc'] == 'cbu') {
                    $tipoPago = '<span class="label label-primary">CBU</span>';
                } elseif ($s['Tipo_Pago_Soc'] == 'credito') {
                    $tipoPago = '<span class="label label-success">Crédito</span>';
                }

                $data[] = array(
                    ucwords($s['Nombre_Soc']),
                    ucwords($s['Apellido_Soc']),
                    $s['Doc_Numero_Soc'],
                    $s['Email_Soc'],
                    $s['Telefono_Soc'],
                    date('d/m/Y H:i', strtotime($s['Fecha_Registro_Soc'])),
                    $tipoPago,
                    $archivo,
                    '<button class="btn btn-xs btn-default btn-detalle" data-id="' . $s['Id_Soc'] . '"><i class="fa fa-eye"></i></button>'
                );
            endforeach;

            $json_data = array(
                "draw" => intval($requestData['draw']),
                "recordsTotal" => intval($totalData),
                "recordsFiltered" => intval($totalFiltered),
                "data" => $data
            );

            echo CJSON::encode($json_data);
            Yii::app()->end();
        endif;
    }

    public function actionGetSocioDetalle()
    {
        $id = Yii::app()->request->getParam('id');
        $socio = Consultas::getSocioPorId($id);
        $this->renderPartial('_detalleSocio', array('socio' => $socio));
    }
}
