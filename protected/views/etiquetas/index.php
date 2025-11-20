<?php
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.etiquetas.index') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.etiquetas') . '/index.js') : null;
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                Imprimir Etiquetas Sección Artículos
            </div>
            <div class="card-body">
                <div class="row msgSuccess" style="display: none;">
                    <div class="col-lg-12">
                        <div class="alert alert-success">
                            La etiqueta se generó correctamente
                        </div>
                    </div>
                </div>
                <form id="frm-imp" method="get" action="ImprimirArticulos">
                    <input type="hidden" name="Id_Sma" id="Id_Sma" readonly
                           value="<?php echo (isset($sma)) ? $sma['Id_Sma'] : ''; ?>">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Categoría</label>
                                <select class="form-control" id="Cat_Mue" name="Cat_Mue">
                                    <option value="">Todas</option>
                                    <option value="1">Muebles</option>
                                    <option value="2">Ferretería</option>
                                    <option value="3">Herrajes</option>
                                    <option value="4">Escaleras</option>
                                    <option value="5">Pinturas</option>
                                    <option value="6">Placas de yeso</option>
                                    <option value="7">Aberturas</option>
                                    <option value="8">Pisos</option>
                                    <option value="9">Molduras</option>
                                </select>
                                <script>
                                    $('#Cat_Mue').val('<?php echo (isset($_GET['Cat_Mue'])) ? $_GET['Cat_Mue'] : ''; ?>');
                                </script>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Subcategoría</label>
                                <select class="form-control" id="Sca_Mue" name="Sca_Mue">
                                    <option value="">-</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Sub-Subcategoría</label>
                                <select class="form-control" id="Ssc_Mue" name="Ssc_Mue">
                                    <option value="">-</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-lg-12 text-right">
                        <button id="btn-aum" class="btn btn-success">Confirmar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript"
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.etiquetas.index') . '.js') ?>">
</script>