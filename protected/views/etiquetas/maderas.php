<?php
!(@dir(Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.etiquetas.subcategorias') . '.js'))) ? Yii::app()->assetManager->publish(Yii::getPathOfAlias('application.views.etiquetas') . '/maderas.js') : null;
?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                Imprimir Etiquetas Sección Maderas
            </div>
            <div class="card-body">
                <div class="row msgSuccess" style="display: none;">
                    <div class="col-lg-12">
                        <div class="alert alert-success">
                            La etiqueta se generó correctamente
                        </div>
                    </div>
                </div>
                <form id="frm-imp" method="get" action="ImprimirMaderas">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>SubCategoría</label>
                                <select class="form-control" id="Sub_Mad" name="Sub_Mad">
                                    <option value="">Seleccione una opción</option>
                                    <?php foreach ($subcat as $sc): ?>
                                        <option <?php echo (isset($pro) && $sc['Id_Sma'] == $_GET['Sub_Mad']) ? 'selected' : ''; ?>
                                                value="<?php echo $sc['Id_Sma']; ?>"><?php echo $sc['Nom_Sma']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label>Sub - Subcategoría</label>
                                <select class="form-control js-entero" id="Ssc_Mad" name="Ssc_Mad">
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
        src="<?php echo Yii::app()->assetManager->getPublishedUrl(Yii::getPathOfAlias('application.views.etiquetas.maderas') . '.js') ?>">
</script>