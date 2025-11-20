<?php
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.socios') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.site') . '/socios.js') : null;
require Yii::getPathOfAlias('application.views.layouts.header') . '.php';
?>

<style>
    .form-socios-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px 0;
    }

    .section-header {
        background-color: #f5f5f5;
        padding: 10px 15px;
        margin: 0px 0 0px 0;
        border-left: 4px solid #061a3a;
    }

    .section-header h4 {
        margin: 0;
        color: #061a3a;
    }

    .form-group {
        margin-bottom: 0px;
    }

    .btn-remove-familiar {
        width: 20px;
        height: 20px;
        padding-top: 0px !important;
        padding-bottom: 0px !important;
        padding-left: 7px !important;
    }

    .panel-socios {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .familiar-panel {
        margin-bottom: 0px;
        border-left: 3px solid #5cb85c;
    }

    .familiar-panel .panel-heading {
        background-color: #f9f9f9;
    }

    #btn-submit {
        min-width: 200px;
        padding: 12px 30px;
        font-size: 16px;
    }

    .alert {
        margin-top: 20px;
    }
</style>

<div class="row">
    <div class="col-lg-12 contenido">
        <div class="form-socios-container">
            <div class="panel panel-default panel-socios">
                <div class="panel-heading text-center" style="background-color: #061a3a; color: white;">
                    <h3 class="panel-title" style="font-size: 24px; padding: 10px 0;"><strong>Formulario de
                            Asociación</strong></h3>
                </div>

                <div class="panel-body" style="padding: 30px;">
                    <form id="form-socios" class="form-horizontal">

                        <!-- Personal Information Section -->
                        <div class="section-header">
                            <h4><i class="fa fa-user"></i> Datos Personales</h4>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Nombre <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="soc-nombre" name="soc-nombre"
                                    maxlength="50">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Apellido <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="soc-apellido" name="soc-apellido"
                                    maxlength="50">
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="section-header">
                            <h4><i class="fa fa-home"></i> Domicilio Particular</h4>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Domicilio <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="soc-domicilio" name="soc-domicilio"
                                    maxlength="100">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Número <span class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" id="soc-nro" name="soc-nro" maxlength="10">
                            </div>
                            <label class="col-sm-2 control-label">Piso</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" id="soc-piso" name="soc-piso" maxlength="10">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Departamento</label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" id="soc-departamento" name="soc-departamento"
                                    maxlength="10">
                            </div>
                            <label class="col-sm-2 control-label">Teléfono <span class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" id="soc-telefono" name="soc-telefono"
                                    maxlength="20">
                            </div>
                        </div>

                        <!-- Location Section -->
                        <div class="section-header">
                            <h4><i class="fa fa-map-marker"></i> Ubicación</h4>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Código Postal <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" id="soc-cod_postal" name="soc-cod_postal"
                                    maxlength="10">
                            </div>
                            <label class="col-sm-2 control-label">Localidad <span class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" id="soc-localidad" name="soc-localidad"
                                    maxlength="100">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Email <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="email" class="form-control" id="soc-email" name="soc-email"
                                    maxlength="100">
                            </div>
                        </div>

                        <!-- Document Section -->
                        <div class="section-header">
                            <h4><i class="fa fa-id-card"></i> Documento</h4>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Tipo de Documento <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <select class="form-control" id="soc-doc_tipo" name="soc-doc_tipo">
                                    <option value="">Seleccione...</option>
                                    <option value="DNI">DNI</option>
                                    <option value="LE">LE</option>
                                    <option value="LC">LC</option>
                                    <option value="CI">CI</option>
                                    <option value="DU">DU</option>
                                </select>
                            </div>
                            <label class="col-sm-2 control-label">Número <span class="text-danger">*</span></label>
                            <div class="col-sm-3">
                                <input type="text" class="form-control" id="soc-doc_numero" name="soc-doc_numero"
                                    maxlength="15">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Fecha de Nacimiento <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="soc-fecha_nacimiento"
                                    name="soc-fecha_nacimiento" placeholder="dd/mm/aaaa">
                            </div>
                        </div>

                        <!-- Family Group Section -->
                        <div class="section-header">
                            <h4><i class="fa fa-users"></i> Grupo Familiar</h4>
                        </div>

                        <div id="grupo-familiar-container">
                            <!-- Family members will be added here dynamically -->
                        </div>

                        <div class="form-group">
                            <div class="col-sm-12 text-center">
                                <button type="button" class="btn btn-success" id="btn-add-familiar">
                                    <i class="fa fa-plus"></i> Agregar Familiar
                                </button>
                            </div>
                        </div>

                        <!-- Payment Section -->
                        <div class="section-header">
                            <h4><i class="fa fa-credit-card"></i> Información de Pago</h4>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-4 control-label">Tipo de Pago <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <select class="form-control" id="soc-tipo_pago" name="soc-tipo_pago">
                                    <option value="">Seleccione...</option>
                                    <option value="cbu">CBU</option>
                                    <option value="credito">Tarjeta de Crédito</option>
                                </select>
                            </div>
                        </div>

                        <!-- Campos para CBU -->
                        <div id="campos-cbu" style="display: none;">
                            <div class="form-group">
                                <label class="col-sm-4 control-label">CBU <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="soc-cbu" name="soc-cbu" maxlength="22"
                                        placeholder="22 dígitos">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Constancia de CBU <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="file" class="form-control" id="soc-archivo-cbu" name="soc-archivo"
                                        accept=".pdf,.jpg,.jpeg,.png">
                                    <p class="help-block" style="margin-top: 5px; font-size: 12px;">
                                        <i class="fa fa-info-circle"></i> Formatos permitidos: PDF, JPG, PNG. Tamaño
                                        máximo: 5MB
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Campos para Tarjeta de Crédito -->
                        <div id="campos-credito" class="section-header" style="display: none;">
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Nombre del Titular <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="soc-titular_nombre"
                                        name="soc-titular_nombre" maxlength="100"
                                        placeholder="Como figura en la tarjeta">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Apellido del Titular <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="soc-titular_apellido"
                                        name="soc-titular_apellido" maxlength="100"
                                        placeholder="Como figura en la tarjeta">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Número de Tarjeta <span
                                        class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="soc-tarjeta_numero"
                                        name="soc-tarjeta_numero" maxlength="19" placeholder="1234 5678 9012 3456">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-sm-8 control-label">Vencimiento <span
                                                class="text-danger">*</span></label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" id="soc-tarjeta_vencimiento"
                                                name="soc-tarjeta_vencimiento" maxlength="5" placeholder="MM/AA">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-sm-8 control-label">Código de Seguridad <span
                                                class="text-danger">*</span></label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" id="soc-tarjeta_codigo"
                                                name="soc-tarjeta_codigo" maxlength="4" placeholder="CVV">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="section-header">
                            <h4><i class="fa fa-file-text"></i> Términos y Condiciones</h4>
                            <div style="margin-top: 10px;" class="form-group">
                                <div class="col-sm-12">
                                    <div class="panel panel-default" style="border: 2px solid #ddd;">
                                        <div class="panel-body"
                                            style="max-height: 300px; overflow-y: auto; padding: 20px; background-color: #fafafa;">

                                            <h5><strong>A) CONDICIONES Y REQUISITOS PARA EL INGRESO</strong></h5>
                                            <p>El interesado y sus familiares deberán llenar la pertinente solicitud
                                                cuyos datos tienen un alcance de declaración jurada, por consiguiente,
                                                toda omisión que de ser conocido por el socio hubiera impedido su
                                                ingreso, hace nulo el mismo y lo responsabiliza por los daños y
                                                perjuicios que se pudieran producir. SEP considerará cada solicitud en
                                                forma individual, y declarará su aprobación. La carencia para la
                                                utilización del servicio de Emergencia, Urgencia, traslado de Urgencia y
                                                médico a domicilio es de 72 horas.</p>

                                            <p><strong>1 - ASOCIADOS TITULARES:</strong> puede incorporarse toda persona
                                                mayor de edad cuya solicitud de ingreso sea aprobada por SEP.</p>

                                            <p><strong>COMPONENTES DEL GRUPO FAMILIAR:</strong> Tendrán derecho a las
                                                prestaciones de la misma forma que el titular, los componentes del grupo
                                                familiar que acrediten relación y/o parentesco.</p>

                                            <p><strong>2 - DECLARACIÓN JURADA DE LA SALUD:</strong> Será de cumplimiento
                                                imprescindible en todos los casos sin excepciones la confección por
                                                parte del asociado de la declaración de la salud requisito sin el cual
                                                no se dará curso favorable a la solicitud de ingreso de SEP. La falsedad
                                                e incumplimiento facultará a SEP a tomar las determinaciones necesarias.
                                            </p>

                                            <p><strong>3 - RESCISIÓN DEL CONVENIO:</strong> El convenio suscripto entre
                                                el beneficiario titular y SEP podrá ser rescindido en cualquier momento
                                                por cualquiera de las partes sin corresponder por este hecho
                                                indemnización. No obstante ello SEP sugiere mencionar las causas. Tanto
                                                SEP como el socio, deberán comunicar por escrito dicha rescisión a la
                                                otra parte (con un mínimo de 20 días de anticipación teniendo en cuenta
                                                que la baja se hará efectiva a partir del primer día hábil del mes
                                                siguiente, contado a partir de la finalización de dicho plazo). El socio
                                                deberá entregar con su renuncia, su credencial y la de los integrantes
                                                de su grupo familiar, abonando las cuotas correspondientes hasta la
                                                fecha de entrega. El socio titular será responsable de la utilización
                                                del sistema por medio de credenciales no devueltas.</p>

                                            <h5><strong>B) ACCESO A LOS BENEFICIOS</strong></h5>

                                            <p><strong>1 - CARNET:</strong> A partir de los 160 días deberá ser exhibido
                                                el carnet junto con el Documento de Identidad y los recibos de pago de
                                                cuota al día, toda vez que se requieran los servicios de SEP. El carnet
                                                es de uso personal e intransferible, siendo el beneficiario titular
                                                directo responsable del uso indebido del mismo. Su robo o pérdida debe
                                                ser comunicada a SEP de forma inmediata.</p>

                                            <p><strong>2 - CUOTA:</strong> Deben ser abonadas mensualmente mediante la
                                                forma o lugar que se halla indicado en la solicitud de ingreso. El monto
                                                de las cuotas será determinable, modificable y reajustable a criterio de
                                                SEP tomando como base la variación de aranceles médicos y/o costo de
                                                vida, ajustándose a las mismas de acuerdo a los componentes del grupo
                                                familiar y al plan elegido por el asociado. La falta de pago en término
                                                de las mismas hace perder los derechos adquiridos por el beneficiario
                                                facultando a SEP para proceder a la suspensión del uso de los servicios,
                                                durante los periodos que SEP determine. El servicio de cobranza
                                                domiciliaria que presta SEP es una comodidad más que brinda. Cualquier
                                                inconveniente con el mismo deberá hacerse saber de inmediato; siendo de
                                                exclusiva responsabilidad del asociado mantener la cuota al día. Las
                                                cuotas que no fueron abonadas hasta el último día hábil del mes en
                                                curso, sufrirán un recargo por mora a criterio de SEP o podrá esta
                                                notificar la resolución del convenio.</p>

                                            <p><strong>3 - RESOLUCIÓN DE CONVENIO:</strong> SEP podrá resolver el
                                                presente ante los siguientes incumplimientos por parte del beneficiario
                                                titular y/o adherentes:</p>
                                            <ul>
                                                <li>3.1) Falta de pago de dos cuotas consecutivas.</li>
                                                <li>3.2) Falta de pago de coseguros.</li>
                                                <li>3.3) Falsedad u omisión de datos en la confección de la Declaración
                                                    Jurada de la Salud.</li>
                                                <li>3.4) Uso indebido y/o excesivo de los servicios que brinda.</li>
                                            </ul>
                                            <p>Detectados tales incumplimientos SEP notificará al asociado de la
                                                resolución acontecida, la que operará a partir del 1º día hábil del mes
                                                siguiente de su comunicación.</p>

                                            <p><strong>4 - VIGENCIA:</strong> Las obligaciones asumidas por SEP para con
                                                el asociado mantendrá su vigencia hasta el último día del mes aportado.
                                                A partir del 1º día del mes siguiente quedarán interrumpidas todas y
                                                cada una de las prestaciones, reservándose SEP el derecho de exigir la
                                                cancelación de deudas por cuotas impagas y/o cualquier otro concepto que
                                                correspondiese.</p>

                                            <p><strong>5 - UTILIZACIÓN INDEBIDA DE LOS SERVICIOS:</strong> Quién
                                                indebidamente utiliza los servicios de SEP se hará pasible de las
                                                sanciones civiles y penales que corresponda sin perjuicios de la
                                                restitución del costo de aquellos daños y perjuicios que ocasionare. La
                                                negativa parcial o total de suministrar información, falsedad en la
                                                declaración, la simulación, el fraude o el uso indebido/excesivo de los
                                                servicios tanto para el titular como para los integrantes del grupo
                                                familiar darán lugar a las sanciones que pudieran corresponder, sin
                                                perjuicio del derecho de SEP a la resolución del contrato.</p>

                                            <p><strong>6 - MODIFICACIÓN DE LOS PLANES:</strong> SEP podrá modificar
                                                total o parcialmente los planes de servicio, puntualizando las causas
                                                que las justifiquen y entrarán en vigencia a partir de la fecha de
                                                modificación a los asociados.</p>

                                            <hr>
                                            <p style="text-align: center; margin-top: 20px;"><em>SEP - Servicio de
                                                    Emergencias Privado</em></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h6> -</h6>
                        </div>
                        <div style="margin-top: 10px;" class="form-group">
                            <div class="col-sm-12 text-center">
                                <div class="checkbox" style="display: inline-block;">
                                    <label style="font-size: 16px; font-weight: 500;">
                                        <input type="checkbox" id="soc-acepta_terminos" name="soc-acepta_terminos"
                                            style="transform: scale(1.3); margin-right: 8px;">
                                        He leído y acepto los términos y condiciones <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Error Messages -->
                        <div class="form-group">
                            <div class="col-sm-12">
                                <div id="error-messages" class="alert alert-danger" style="display:none;"></div>
                                <div id="success-message" class="alert alert-success" style="display:none;">
                                    <i class="fa fa-check-circle"></i> ¡Su solicitud de asociación ha sido enviada
                                    exitosamente!
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group">
                            <div class="col-sm-12 text-center" style="margin-top: 30px;">
                                <button type="submit" style="background: #5cb85c;" class="btn btn-success btn-lg"
                                    id="btn-submit">
                                    <i class="fa fa-check"></i> Enviar Solicitud
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

                <div class="panel-footer text-center" style="background-color: #f9f9f9;">
                    <a class="btn btn-primary" style="margin-top: 10px;" href="index"><i class="fa fa-undo"
                            aria-hidden="true"></i> Volver a
                        inicio</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require Yii::getPathOfAlias('application.views.layouts.footer') . '.php';
?>
<script type="text/javascript"
    src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.site.socios') . '.js') ?>">
    </script>