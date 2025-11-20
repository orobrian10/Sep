<?php
require Yii::getPathOfAlias('application.views.layouts.menuAdmin') . '.php';
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.reporteSocios') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.admin') . '/reporteSocios.js') : null;
?>

<div class="container pt-30">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Reporte de Socios</h3>
            </div>
            <div class="panel-body">
                <div class="row" style="margin-bottom: 15px;">
                    <!-- <div class="col-md-2">
                        <label>Tipo Doc.</label>
                        <select id="filtro-doc-tipo" class="form-control input-sm">
                            <option value="">Todos</option>
                            <option value="DNI">DNI</option>
                            <option value="LE">LE</option>
                            <option value="LC">LC</option>
                            <option value="CI">CI</option>
                            <option value="DU">DU</option>
                        </select>
                    </div> -->
                    <div class="col-md-2">
                        <label>Nro Doc.</label>
                        <input type="text" id="filtro-doc-nro" class="form-control input-sm" placeholder="Número">
                    </div>
                    <div class="col-md-2">
                        <label>Tipo Pago</label>
                        <select id="filtro-pago" class="form-control input-sm">
                            <option value="">Todos</option>
                            <option value="cbu">CBU</option>
                            <option value="credito">Crédito</option>
                        </select>
                    </div>
                    <!-- <div class="col-md-2">
                        <label>Estado</label>
                        <select id="filtro-estado" class="form-control input-sm">
                            <option value="1" selected>Activos</option>
                            <option value="0">Inactivos</option>
                            <option value="">Todos</option>
                        </select>
                    </div> -->
                    <div class="col-md-2">
                        <label>Fecha Desde</label>
                        <input type="date" id="filtro-fecha-desde" class="form-control input-sm">
                    </div>
                    <div class="col-md-2">
                        <label>Fecha Hasta</label>
                        <input type="date" id="filtro-fecha-hasta" class="form-control input-sm">
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="tabla-socios" class="table table-striped table-bordered table-hover" cellspacing="0"
                        width="100%">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Documento</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Fecha Registro</th>
                                <th>Tipo Pago</th>
                                <th>Archivo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detalle Socio -->
    <div class="modal fade" id="mdl-detalle-socio" tabindex="-1" role="dialog"
        aria-labelledby="mdl-detalle-socio-label">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="mdl-detalle-socio-label">Detalle del Socio</h4>
                </div>
                <div class="modal-body" id="modal-body-detalle">
                    <div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript"
    src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.admin.reporteSocios') . '.js') ?>"></script>