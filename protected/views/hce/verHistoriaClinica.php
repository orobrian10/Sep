<?php
$nodoHc = true;
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.verHistoriaClinica') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.hce') . '/verHistoriaClinica.js') : null;
?>


<div class="page-wrapper">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-lg-12">
                        Datos Personales
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label>Fecha/Hora</label>
                                <input type="text" class="form-control text-center" readonly
                                       value="<?php echo $res['Fec_Hce'] ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Nombre Paciente</label>
                                <input type="text" class="form-control" name="Nom_Hce" id="Nom_Hce" readonly
                                       value="<?php echo $res['Nom_Hce'] ?>">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label>Edad</label>
                                <input type="text" class="form-control js-entero" maxlength="3" name="Ano_Hce"
                                       id="Ano_Hce" readonly
                                       value="<?php echo ($res['Ano_Hce']) ? $res['Ano_Hce'] : '' ?>">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label>Socio</label>
                                <input type="text" readonly
                                       value="<?php echo ($res['Soc_Hce']) ? $res['Soc_Hce'] : '' ?>"
                                       class="form-control js-entero"
                                       name="Soc_Hce" id="Soc_Hce">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label>Obra Social</label>
                                <input type="text" readonly
                                       value="<?php echo ($res['Obs_Hce']) ? $res['Obs_Hce'] : '' ?>"
                                       class="form-control" name="Obs_Hce"
                                       id="Obs_Hce">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" name="Tel_Hce" id="Tel_Hce" readonly
                                       value="<?php echo $res['Tel_Hce'] ?>">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Domicilio</label>
                                <input type="text" class="form-control" name="Dom_Hce" id="Dom_Hce" readonly
                                       value="<?php echo $res['Dom_Hce'] ?>">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="form-group">
                                <label>Fecha de fin</label>
                                <input type="text" class="form-control text-center" readonly
                                       value="<?php echo $res['Ffi_Hce'] ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-lg-12">
                        Módulo Consulta
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading"><strong>Motivo de
                                        Consulta</strong>: <?php echo $res['Nom_Mot'] ?></div>
                                <div class="panel-body"><?php echo $res['MotivoDes_Hce'] ?></div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading"><strong>Antecedentes</strong>: <?php echo $res['Nom_Ant'] ?>
                                </div>
                                <div class="panel-body"><?php echo $res['AntecedentesDes_Hce'] ?></div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <strong>Medicación</strong>: <?php echo $res['Des_Medicacion'] ?></div>
                                <div class="panel-body"><?php echo $res['MedicacionDes_Hce'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-lg-12">
                        Módulo Examen Físico
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <strong>T.A</strong>: <?php echo ($res['Ta_Hce'] != 'null') ? $res['Ta_Hce'] : ''; ?> |
                                    <strong>OX</strong>: <?php echo $res['Ox_Hce'] ?> |
                                    <strong>Temperatura</strong>: <?php echo $res['Tem_Hce'] ?> |
                                    <strong>F. Cardíaca</strong>: <?php echo $res['FCard_Hce'] ?> |
                                    <strong>T. Respiratoria</strong>: <?php echo $res['FResp_Hce'] ?>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading"><strong>Descripción</strong></div>
                                <div class="panel-body"><?php echo $res['ExamenFisicoDes_Hce'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-lg-12">
                        Modulo Diagonostico
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <strong>Diagnóstico</strong>: <?php echo $res['Nom_Diagnostico'] ?>
                                </div>
                                <?php if (trim($res['DiagnosticoOtro_Hce']) != ''): ?>
                                    <div class="panel-body"><?php echo $res['DiagnosticoOtro_Hce'] ?></div>
                                <?php endif; ?>
                                <div class="panel-heading">
                                    <strong>Exámen Complementario</strong>
                                </div>
                                <div class="panel-body"><?php echo $res['DiagnosticoComplementario_Hce'] ?></div>
                                <div class="panel-heading">
                                    <strong>Interconsulta</strong>: <?php echo $res['Nom_Esp'] ?>
                                </div>
                                <div class="panel-heading">
                                    <strong>Derivación</strong>: <?php echo $res['Nom_Derivacion'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-lg-12">
                        Modulo Tratamiento
                    </div>
                </div>
            </div>
            <div class="panel-body">
                <div class="col-lg-12">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <strong>Tratamiento</strong>
                                </div>
                                <?php if (trim($res['Tratamiento_Hce']) != ''): ?>
                                    <div class="panel-body"><?php echo $res['Tratamiento_Hce'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (file_exists('signature/' . $res['SignaturePac_Hce'] . '.jpeg') || file_exists('signature/' . $res['SignaturePro_Hce'] . '.jpeg')): ?>
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-lg-12">
                            Firmas
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="col-lg-12">
                        <div class="row">
                            <?php if (file_exists('signature/' . $res['SignaturePac_Hce'] . '.jpeg')): ?>
                                <div class="col-lg-6">
                                    <label>Firma Paciente</label>
                                    <div class="panel panel-default">
                                        <img src="signature/<?php echo $res['SignaturePac_Hce'] ?>.jpeg"
                                             class="img-responsive">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (file_exists('signature/' . $res['SignaturePro_Hce'] . '.jpeg')): ?>
                                <div class="col-lg-6">
                                    <label>Firma Médico</label>
                                    <div class="panel panel-default">
                                        <img src="signature/<?php echo $res['SignaturePro_Hce'] ?>.jpeg"
                                             class="img-responsive">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (file_exists('signature/' . $res['SignatureMedHos_Hce'] . '.jpeg')): ?>
                                <div class="col-lg-6">
                                    <label>Firma Médico Receptor</label>
                                    <div class="panel panel-default">
                                        <img src="signature/<?php echo $res['SignatureMedHos_Hce'] ?>.jpeg"
                                             class="img-responsive">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if (file_exists('signature/' . $res['SignatureEnf_Hce'] . '.jpeg')): ?>
                                <div class="col-lg-6">
                                    <label>Firma Enfermero</label>
                                    <div class="panel panel-default">
                                        <img src="signature/<?php echo $res['SignatureEnf_Hce'] ?>.jpeg"
                                             class="img-responsive">
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="col-lg-12 text-right" style="padding-bottom: 10px;">
        <a href="HistoriasClinicas" class="btn btn-info">Volver <i class="fa fa-undo"></i></a>
    </div>

</div>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.hce.verHistoriaClinica') . '.js') ?>">
</script>
