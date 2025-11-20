<style type="text/css">

</style>
<page style="width: 100%;font-size: 12px;">
    <table style="width: 100%;">
        <tr>
            <td style="width: 100%;text-align: center;">
                <img width="250" src="img/logo.jpg">
            </td>
        </tr>
        <tr>
            <td style="width: 100%;text-align: center;font-weight: bold;font-size: 22px;">
                Historia Clínica
            </td>
        </tr>
    </table>
    <table style="width: 100%;border: 1px solid #000;">
        <tr>
            <td colspan="4" style="text-align: center;border-bottom: 1px solid #000;">DATOS PERSONALES</td>
        </tr>
        <tr>
            <td colspan="2">Fecha: <?php echo $res['Fec_Hce'] ?></td>
            <td colspan="1">Fecha de fin: <?php echo $res['Ffi_Hce'] ?></td>
            <td colspan="1" style="text-align: right;padding-right: 10px;">Nro.: <?php echo str_pad($res['Id_Hce'], 6, "0", STR_PAD_LEFT); ?></td>
        </tr>
        <tr>
            <td style="width: 30%">Paciente: <?php echo $res['Nom_Hce'] ?></td>
            <td style="width: 10%">Edad: <?php echo ($res['Ano_Hce']) ? $res['Ano_Hce'] : '-' ?></td>
            <td style="width: 20%">N# de Socio: <?php echo ($res['Soc_Hce']) ? $res['Soc_Hce'] : '-' ?></td>
            <td style="width: 30%;text-align: right;padding-right: 10px;">Obra Social: <?php echo ($res['Obs_Hce']) ? $res['Obs_Hce'] : '-' ?></td>
        </tr>
        <tr>
            <td colspan="2">Teléfono: <?php echo $res['Tel_Hce'] ?></td>
            <td colspan="2" style="text-align: right;padding-right: 10px;">Domicilio: <?php echo $res['Dom_Hce']; ?></td>
        </tr>
        <tr>
            <td colspan="4" style="width: 100%;" align="center"></td>
        </tr>
    </table>
    <br><br>
    <table style="width: 100%;border: 1px solid #000;">
        <tr>
            <td colspan="4" style="width: 100%;text-align: center;border-bottom: 1px solid #000;">CONSULTA</td>
        </tr>
        <tr>
            <td colspan="4">Motivo de consulta: <?php echo $res['Nom_Mot'] ?></td>
        </tr>
        <tr>
            <td colspan="4"><?php echo $res['MotivoDes_Hce'] ?></td>
        </tr>
        <tr>
            <td colspan="4">Antecedentes: <?php echo $res['Nom_Ant'] ?></td>
        </tr>
        <tr>
            <td colspan="4"><?php echo $res['AntecedentesDes_Hce'] ?></td>
        </tr>
        <tr>
            <td colspan="4">Medicación: <?php echo $res['Des_Medicacion'] ?></td>
        </tr>
        <tr>
            <td colspan="4"><?php echo $res['MedicacionDes_Hce'] ?></td>
        </tr>
        <tr>
            <td style="width: 40%"></td>
            <td style="width: 20%"></td>
            <td style="width: 20%"></td>
            <td style="width: 20%"></td>
        </tr>
    </table>
    <br><br>
    <table style="width: 100%;border: 1px solid #000;">
        <tr>
            <td colspan="5" style="width: 100%;text-align: center;border-bottom: 1px solid #000;">EXÁMEN FÍSICO
            </td>
        </tr>
        <tr>
            <td style="width: 20%;" align="center"><strong>T.A</strong>: <?php echo ($res['Ta_Hce'] != 'null') ? $res['Ta_Hce'] : '' ?></td>
            <td style="width: 20%;" align="center"><strong>OX</strong>: <?php echo $res['Ox_Hce'] ?></td>
            <td style="width: 20%;" align="center"><strong>Temperatura</strong>: <?php echo $res['Tem_Hce'] ?></td>
            <td style="width: 20%;" align="center"><strong>F. Cardíaca</strong>: <?php echo $res['FCard_Hce'] ?></td>
            <td style="width: 20%;" align="center"><strong>T. Respiratoria</strong>: <?php echo $res['FResp_Hce'] ?>
            </td>
        </tr>
        <tr>
            <td colspan="5">Descripción: <?php echo $res['ExamenFisicoDes_Hce'] ?></td>
        </tr>
    </table>

    <br><br>
    <table style="width: 100%;border: 1px solid #000;">
        <tr>
            <td colspan="5" style="width: 100%;text-align: center;border-bottom: 1px solid #000;">DIAGNÓSTICO
            </td>
        </tr>

        <tr>
            <td colspan="5">Diagnóstico: <?php echo $res['Nom_Diagnostico'] ?></td>
        </tr>
        <?php if (trim($res['DiagnosticoOtro_Hce']) != ''): ?>
        <tr>
            <td colspan="5">Diagnóstico: <?php echo $res['DiagnosticoOtro_Hce'] ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td colspan="5">Exámen Complementario: <?php echo $res['DiagnosticoComplementario_Hce'] ?></td>
        </tr>
        <tr>
            <td colspan="5">Interconsulta: <?php echo $res['Nom_Esp'] ?></td>
        </tr>
        <tr>
            <td colspan="5">Derivación: <?php echo $res['Nom_Derivacion'] ?></td>
        </tr>
        <tr>
            <td style="width: 100%;" align="center"></td>
        </tr>
    </table>

    <br><br>
    <table style="width: 100%;border: 1px solid #000;">
        <tr>
            <td colspan="5" style="width: 100%;text-align: center;border-bottom: 1px solid #000;">TRATAMIENTO
            </td>
        </tr>

        <?php if (trim($res['Tratamiento_Hce']) != ''): ?>
        <tr>
            <td colspan="5"><?php echo $res['Tratamiento_Hce'] ?></td>
        </tr>
        <?php else: ?>
            <tr>
                <td colspan="5">-</td>
            </tr>
        <?php endif; ?>
        <tr>
            <td style="width: 100%;" align="center"></td>
        </tr>
    </table>

    <br><br>
    <?php if (file_exists('signature/' . $res['SignaturePac_Hce'] . '.jpeg') || file_exists('signature/' . $res['SignaturePro_Hce'] . '.jpeg')): ?>
        <table style="width: 100%;border: 1px solid #000;">
            <tr>
                <td colspan="4" style="width: 100%;text-align: center;border-bottom: 1px solid #000;">FIRMAS</td>
            </tr>
            <tr>
                <td style="width: 25%;"></td>
                <td style="width: 25%;"></td>
                <td style="width: 25%;"></td>
                <td style="width: 25%;"></td>
            </tr>
            <tr>
                <?php if (file_exists('signature/' . $res['SignaturePac_Hce'] . '.jpeg')): ?>
                    <td colspan="2">Firma Paciente</td>
                <?php endif; ?>
                <?php if (file_exists('signature/' . $res['SignaturePro_Hce'] . '.jpeg')): ?>
                    <td colspan="2">Firma Médico</td>
                <?php endif; ?>
            </tr>
            <tr>
                <?php if (file_exists('signature/' . $res['SignaturePac_Hce'] . '.jpeg')): ?>
                    <td colspan="2" align="center"><img width="350"
                                                        src="signature/<?php echo $res['SignaturePac_Hce'] ?>.jpeg">
                    </td>
                <?php endif; ?>
                <?php if (file_exists('signature/' . $res['SignaturePro_Hce'] . '.jpeg')): ?>
                    <td colspan="2" align="center"><img
                                width="350" src="signature/<?php echo $res['SignaturePro_Hce'] ?>.jpeg"></td>
                <?php endif; ?>
            </tr>
            <tr>
                <td align="center" colspan="2">
                    <?php echo $res['Nom_Hce']; ?>
                </td>
                <td align="center" colspan="2">
                    <?php
                    $prof = Consultas::getUsuarioId($res['Profesional_Hce']);
                    $prof = $prof['Nom_Usu'] . ' ' . $prof['Ape_Usu'];
                    echo $prof;
                    ?>
                </td>
            </tr>



            <tr>
                <?php if (file_exists('signature/' . $res['SignatureMedHos_Hce'] . '.jpeg')): ?>
                    <td colspan="2">Firma Médico Receptor</td>
                <?php endif; ?>
                <?php if (file_exists('signature/' . $res['SignatureEnf_Hce'] . '.jpeg')): ?>
                    <td colspan="2">Firma Enfermero</td>
                <?php endif; ?>
            </tr>
            <tr>
                <?php if (file_exists('signature/' . $res['SignatureMedHos_Hce'] . '.jpeg')): ?>
                    <td colspan="2" align="center"><img width="350"
                                                        src="signature/<?php echo $res['SignatureMedHos_Hce'] ?>.jpeg">
                    </td>
                <?php endif; ?>
                <?php if (file_exists('signature/' . $res['SignatureEnf_Hce'] . '.jpeg')): ?>
                    <td colspan="2" align="center"><img
                                width="350" src="signature/<?php echo $res['SignatureEnf_Hce'] ?>.jpeg"></td>
                <?php endif; ?>
            </tr>
        </table>
    <?php endif; ?>


</page>