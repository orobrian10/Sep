<?php
$grupoFamiliar = json_decode($socio['Grupo_Familiar_Soc'], true);
?>
<div class="row">
    <div class="col-md-6">
        <h4>Datos Personales</h4>
        <table class="table table-bordered">
            <tr><th>Nombre</th><td><?php echo ucwords($socio['Nombre_Soc']); ?></td></tr>
            <tr><th>Apellido</th><td><?php echo ucwords($socio['Apellido_Soc']); ?></td></tr>
            <tr><th>Documento</th><td><?php echo $socio['Doc_Tipo_Soc'] . ' ' . $socio['Doc_Numero_Soc']; ?></td></tr>
            <tr><th>Fecha Nacimiento</th><td><?php echo $socio['Fecha_Nacimiento_Soc']; ?></td></tr>
            <tr><th>Email</th><td><?php echo $socio['Email_Soc']; ?></td></tr>
            <tr><th>Teléfono</th><td><?php echo $socio['Telefono_Soc']; ?></td></tr>
        </table>
    </div>
    <div class="col-md-6">
        <h4>Domicilio</h4>
        <table class="table table-bordered">
            <tr><th>Dirección</th><td><?php echo $socio['Domicilio_Soc'] . ' ' . $socio['Nro_Soc']; ?></td></tr>
            <tr><th>Piso/Depto</th><td><?php echo $socio['Piso_Soc'] . ' ' . $socio['Departamento_Soc']; ?></td></tr>
            <tr><th>Localidad</th><td><?php echo $socio['Localidad_Soc']; ?></td></tr>
            <tr><th>CP</th><td><?php echo $socio['Cod_Postal_Soc']; ?></td></tr>
        </table>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <h4>Datos de Pago</h4>
        <table class="table table-bordered">
            <tr><th>Tipo Pago</th><td><?php echo strtoupper($socio['Tipo_Pago_Soc']); ?></td></tr>
            <?php if ($socio['Tipo_Pago_Soc'] == 'cbu'): ?>
                <tr><th>CBU</th><td><?php echo $socio['CBU_Soc']; ?></td></tr>
            <?php elseif ($socio['Tipo_Pago_Soc'] == 'credito'): ?>
                <tr><th>Titular</th><td><?php echo $socio['Titular_Nombre_Soc'] . ' ' . $socio['Titular_Apellido_Soc']; ?></td></tr>
                <tr><th>Tarjeta</th><td><?php echo $socio['Tarjeta_Numero_Soc']; ?> (Vence: <?php echo $socio['Tarjeta_Vencimiento_Soc']; ?>)</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php if (!empty($grupoFamiliar)): ?>
<div class="row">
    <div class="col-md-12">
        <h4>Grupo Familiar</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Parentesco</th>
                    <th>Nombre y Apellido</th>
                    <th>Documento</th>
                    <th>Fecha Nac.</th>
                    <th>Sexo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grupoFamiliar as $familiar): ?>
                <tr>
                    <td><?php echo isset($familiar['parentesco']) ? ucwords($familiar['parentesco']) : ''; ?></td>
                    <td><?php echo isset($familiar['apellido_nombre']) ? ucwords($familiar['apellido_nombre']) : ''; ?></td>
                    <td><?php echo (isset($familiar['doc_tipo']) ? $familiar['doc_tipo'] : '') . ' ' . (isset($familiar['doc_numero']) ? $familiar['doc_numero'] : ''); ?></td>
                    <td><?php echo isset($familiar['fecha_nacimiento']) ? $familiar['fecha_nacimiento'] : ''; ?></td>
                    <td><?php echo isset($familiar['sexo']) ? $familiar['sexo'] : ''; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
