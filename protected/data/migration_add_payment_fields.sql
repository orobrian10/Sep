-- Migración para agregar campos de tipo de pago a la tabla soc_tbl
-- Ejecutar este script después de haber creado la tabla soc_tbl con schema_socios.sql

-- Agregar columna para el archivo adjunto (si no existe)
ALTER TABLE soc_tbl ADD COLUMN IF NOT EXISTS Archivo_Soc VARCHAR(255) DEFAULT '' AFTER Acepta_Terminos_Soc;

-- Eliminar la columna antigua Tarjeta_Cbu_Soc si existe
ALTER TABLE soc_tbl DROP COLUMN IF EXISTS Tarjeta_Cbu_Soc;

-- Agregar columnas para tipo de pago
ALTER TABLE soc_tbl ADD COLUMN Tipo_Pago_Soc VARCHAR(10) DEFAULT '' AFTER Archivo_Soc;

-- Agregar columnas para CBU
ALTER TABLE soc_tbl ADD COLUMN CBU_Soc VARCHAR(22) DEFAULT '' AFTER Tipo_Pago_Soc;

-- Agregar columnas para tarjeta de crédito
ALTER TABLE soc_tbl ADD COLUMN Titular_Nombre_Soc VARCHAR(100) DEFAULT '' AFTER CBU_Soc;
ALTER TABLE soc_tbl ADD COLUMN Titular_Apellido_Soc VARCHAR(100) DEFAULT '' AFTER Titular_Nombre_Soc;
ALTER TABLE soc_tbl ADD COLUMN Tarjeta_Numero_Soc VARCHAR(19) DEFAULT '' AFTER Titular_Apellido_Soc;
ALTER TABLE soc_tbl ADD COLUMN Tarjeta_Vencimiento_Soc VARCHAR(5) DEFAULT '' AFTER Tarjeta_Numero_Soc;
ALTER TABLE soc_tbl ADD COLUMN Tarjeta_Codigo_Soc VARCHAR(4) DEFAULT '' AFTER Tarjeta_Vencimiento_Soc;
