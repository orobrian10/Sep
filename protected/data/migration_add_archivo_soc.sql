-- Agregar columna para almacenar el nombre del archivo adjunto
ALTER TABLE soc_tbl ADD COLUMN Archivo_Soc VARCHAR(255) DEFAULT '' AFTER Acepta_Terminos_Soc;
