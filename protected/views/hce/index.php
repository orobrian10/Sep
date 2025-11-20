<?php
$nodoHc = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.index') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.hce') . '/index.js') : null;
?>


<div class="page-wrapper">
    <div class="row">
        <form name="frm-hce" action="HistoriasClinicas" method="post" id="frm-hce">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong>Generar Historia Clínica Electronica</strong>
                    </div>
                    <div class="panel-body" style="margin-bottom: 0px;">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i><strong>Módulo Recepción</strong></i>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>Fecha/Hora</label>
                                                    <input type="text" id="Fec_Hce" name="Fec_Hce" class="form-control text-center"
                                                           readonly
                                                           value="<?php echo date('d/m/Y H:i'); ?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Nombre Paciente</label>
                                                    <input type="text" class="form-control" name="Nom_Hce" id="Nom_Hce">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>Edad</label>
                                                    <input type="text" class="form-control js-entero" maxlength="3"
                                                           name="Ano_Hce" id="Ano_Hce">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>Socio</label>
                                                    <input type="text" class="form-control js-entero" name="Soc_Hce"
                                                           id="Soc_Hce">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>Obra Social</label>
                                                    <input type="text" class="form-control" name="Obs_Hce" id="Obs_Hce">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>Teléfono</label>
                                                    <input type="text" class="form-control" name="Tel_Hce" id="Tel_Hce">
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label>Domicilio</label>
                                                    <input type="text" class="form-control" name="Dom_Hce" id="Dom_Hce">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i><strong>Módulo de Consulta</strong></i>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <div class="form-group">
                                                            <label>Motivo de Consulta</label>
                                                            <select name="Motivo_Hce" id="Motivo_Hce"
                                                                    class="form-control">
                                                                <option value="0">Seleccione una opción</option>
                                                                <?php foreach ($mot as $m): ?>
                                                                    <option value="<?php echo $m['Id_Mot']; ?>"><?php echo $m['Nom_Mot']; ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <div class="form-group">
                                                            <label>Descripción</label>
                                                            <textarea name="MotivoDes_Hce" id="MotivoDes_Hce"
                                                                      class="form-control"
                                                                      style="resize: none;"
                                                                      rows="4"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <div class="form-group">
                                                            <label>Antecedentes</label>
                                                            <select name="Antecedentes_Hce" id="Antecedentes_Hce"
                                                                    class="form-control">
                                                                <option value="0">Seleccione una opción</option>
                                                                <?php foreach ($ant as $a): ?>
                                                                    <option value="<?php echo $a['Id_Ant']; ?>"><?php echo $a['Nom_Ant']; ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <div class="form-group">
                                                            <label>Descripción Antecedentes</label>
                                                            <textarea name="AntecedentesDes_Hce"
                                                                      id="AntecedentesDes_Hce" class="form-control"
                                                                      style="resize: none;"
                                                                      rows="4"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <div class="form-group">
                                                            <label>Medicación actual</label>
                                                            <select name="Medicacion_Hce" id="Medicacion_Hce"
                                                                    class="form-control">
                                                                <option value="0">Seleccione una opción</option>
                                                                <?php foreach ($med as $m): ?>
                                                                    <option value="<?php echo $m['Id_Medicacion']; ?>"><?php echo $m['Des_Medicacion']; ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <div class="form-group">
                                                            <label>Descripción de Medicación actual</label>
                                                            <textarea name="MedicacionDes_Hce" id="MedicacionDes_Hce"
                                                                      class="form-control"
                                                                      style="resize: none;"
                                                                      rows="4"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i><strong>Módulo Examen Físico</strong></i>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>T.A</label>
                                                    <input type="text" name="Ta_Hce" id="Ta_Hce" maxlength="8"
                                                           class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>OX</label>
                                                    <select name="Ox_Hce" id="Ox_Hce"
                                                            class="form-control">
                                                        <option value=""></option>
                                                        <?php for ($i = 85; $i <= 100; $i++): ?>
                                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>Temperatura</label>
                                                    <select name="Tem_Hce" id="Tem_Hce"
                                                            class="form-control">
                                                        <option value=""></option>
                                                        <option value="35">35</option>
                                                        <option value="35.5">35.5</option>
                                                        <option value="36">36</option>
                                                        <option value="36.5">36.5</option>
                                                        <option value="37">37</option>
                                                        <option value="37.5">37.5</option>
                                                        <option value="38">38</option>
                                                        <option value="38.5">38.5</option>
                                                        <option value="39">39</option>
                                                        <option value="39.5">39.5</option>
                                                        <option value="40">40</option>
                                                        <option value="40.5">40.5</option>
                                                        <option value="41">41</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>F. Cardíaca</label>
                                                    <select name="FCard_Hce" id="FCard_Hce"
                                                            class="form-control">
                                                        <option value=""></option>
                                                        <?php for ($i = 30; $i <= 180; $i++): ?>
                                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label>F. Respiratoria</label>
                                                    <select name="FResp_Hce" id="FResp_Hce"
                                                            class="form-control">
                                                        <option value=""></option>
                                                        <?php for ($i = 8; $i <= 42; $i++): ?>
                                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Descripción</label>
                                                    <textarea name="ExamenFisicoDes_Hce"
                                                              id="ExamenFisicoDes_Hce"
                                                              class="form-control"
                                                              style="resize: none;"
                                                              rows="4"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i><strong>Modulo Diagonostico</strong></i>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Diagnóstico</label>
                                                    <select id="Diagnostico_Hce" name="Diagnostico_Hce"
                                                            class="form-control">
                                                        <option value="">Seleccione una opción</option>
                                                        <?php foreach ($dia as $d): ?>
                                                            <option value="<?php echo $d['Id_Diagnostico']; ?>"><?php echo $d['Nom_Diagnostico']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12" id="DivDiagnosticoOtro_Hce" style="display: none;">
                                                <div class="form-group">
                                                    <label>Descripción</label>
                                                    <textarea name="DiagnosticoOtro_Hce"
                                                              id="DiagnosticoOtro_Hce"
                                                              class="form-control"
                                                              style="resize: none;"
                                                              rows="4"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Exámen Complementario</label>
                                                    <textarea name="DiagnosticoComplementario_Hce"
                                                              id="DiagnosticoComplementario_Hce"
                                                              class="form-control"
                                                              style="resize: none;"
                                                              rows="4"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Interconsulta</label>
                                                    <select id="Interconsulta_Hce" name="Interconsulta_Hce"
                                                            class="form-control">
                                                        <option value="">Seleccione una opción</option>
                                                        <?php foreach ($esp as $e): ?>
                                                            <option value="<?php echo $e['Id_Esp']; ?>"><?php echo $e['Nom_Esp']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Derivación</label>
                                                    <select id="Derivacion_Hce" name="Derivacion_Hce"
                                                            class="form-control">
                                                        <option value="">Seleccione una opción</option>
                                                        <?php foreach ($der as $d): ?>
                                                            <option value="<?php echo $d['Id_Derivacion']; ?>"><?php echo $d['Nom_Derivacion']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i><strong>Modulo Tratamiento</strong></i>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Tratamiento</label>
                                                    <textarea name="Tratamiento_Hce"
                                                              id="Tratamiento_Hce"
                                                              class="form-control"
                                                              style="resize: none;"
                                                              rows="4"></textarea>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
<!--                        <div class="row">-->
<!--                            <div class="col-lg-12">-->
<!--                                <div class="panel panel-default">-->
<!--                                    <div class="panel-heading">-->
<!--                                        <i><strong>Firmas</strong></i>-->
<!--                                    </div>-->
<!--                                    <div class="panel-body">-->
<!--                                        <div class="row">-->
<!--                                            <div class="col-lg-6" style="height: 260px;">-->
<!--                                                <label>Firma Paciente</label>-->
<!--                                                <span id="datosFecha"-->
<!--                                                      style="display: none;">--><?php //echo date('YmdHis') . '-'; ?><!--</span>-->
<!--                                                <input type="hidden" name="nomSignaturePac"-->
<!--                                                       id="nomSignaturePac">-->
<!--                                                <div id="signature-pad" class="signature-pad">-->
<!--                                                    <div class="signature-pad--body">-->
<!--                                                        <canvas></canvas>-->
<!--                                                    </div>-->
<!--                                                    <div class="signature-pad--footer">-->
<!--                                                        <div class="signature-pad--actions">-->
<!--                                                            <div>-->
<!---->
<!--                                                                <button type="button" class="btn btn-primary"-->
<!--                                                                        data-action="clear1">-->
<!--                                                                    Limpiar-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="save1">Save as JPG-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="verifica1">Save as JPG-->
<!--                                                                </button>-->
<!--                                                            </div>-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                            <div class="col-lg-6" style="height: 260px;">-->
<!--                                                <label>Firma Profesional</label>-->
<!--                                                <input type="hidden"-->
<!--                                                       name="nomSignaturePro" id="nomSignaturePro">-->
<!--                                                <div id="signature-pad2" class="signature-pad">-->
<!--                                                    <div class="signature-pad--body">-->
<!--                                                        <canvas></canvas>-->
<!--                                                    </div>-->
<!--                                                    <div class="signature-pad--footer">-->
<!--                                                        <div class="signature-pad--actions">-->
<!--                                                            <div>-->
<!--                                                                <button type="button" class="btn btn-primary"-->
<!--                                                                        data-action="clear2">-->
<!--                                                                    Limpiar-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="save2">Save as JPG-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="verifica2">Save as JPG-->
<!--                                                                </button>-->
<!--                                                            </div>-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <br><br>-->
<!--                                        <div class="row">-->
<!--                                            <div class="col-lg-6" style="height: 260px;">-->
<!--                                                <label>Firma Médico Hospital</label>-->
<!--                                                <input type="hidden" name="nomSignatureMedHos"-->
<!--                                                       id="nomSignatureMedHos">-->
<!--                                                <div id="signature-pad3" class="signature-pad">-->
<!--                                                    <div class="signature-pad--body">-->
<!--                                                        <canvas></canvas>-->
<!--                                                    </div>-->
<!--                                                    <div class="signature-pad--footer">-->
<!--                                                        <div class="signature-pad--actions">-->
<!--                                                            <div>-->
<!---->
<!--                                                                <button type="button" class="btn btn-primary"-->
<!--                                                                        data-action="clear3">-->
<!--                                                                    Limpiar-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="save3">Save as JPG-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="verifica3">Save as JPG-->
<!--                                                                </button>-->
<!--                                                            </div>-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                            <div class="col-lg-6" style="height: 260px;">-->
<!--                                                <label>Firma Enfermero</label>-->
<!--                                                <input type="hidden"-->
<!--                                                       name="nomSignatureEnf" id="nomSignatureEnf">-->
<!--                                                <div id="signature-pad4" class="signature-pad">-->
<!--                                                    <div class="signature-pad--body">-->
<!--                                                        <canvas></canvas>-->
<!--                                                    </div>-->
<!--                                                    <div class="signature-pad--footer">-->
<!--                                                        <div class="signature-pad--actions">-->
<!--                                                            <div>-->
<!--                                                                <button type="button" class="btn btn-primary"-->
<!--                                                                        data-action="clear4">-->
<!--                                                                    Limpiar-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="save4">Save as JPG-->
<!--                                                                </button>-->
<!--                                                                <button type="button"-->
<!--                                                                        style="display:none;"-->
<!--                                                                        data-action="verifica4">Save as JPG-->
<!--                                                                </button>-->
<!--                                                            </div>-->
<!--                                                        </div>-->
<!--                                                    </div>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!---->
<!---->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i><strong>Enviar por Correo Electrónico</strong></i>
                                    </div>
                                    <div class="panel-body">
                                        <div class="col-lg-12">
                                            <label>Email</label>
                                            <input type="text" name="Email_Hce" id="Email_Hce" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer text-center divSend" style="display: none;">
                        <strong>Enviando por Correo Electrónico... Aguarde un momento por favor</strong>
                    </div>
                    <div class="panel-footer text-right divButton">
                        <div class="row">
                            <div class="col-lg-6 text-left">
                                <button class="btn btn-danger" id="btn-anu">Anular</button>
                            </div>
                            <div class="col-lg-6 text-right">
                                <button class="btn btn-success" id="btn-con">Confirmar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </form>
</div>
</div>


<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.index') . '.js') ?>">
</script>
