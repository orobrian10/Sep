-- SQL Schema for Socios (Members) Table
-- Execute this SQL in your MySQL database

CREATE TABLE IF NOT EXISTS soc_tbl (
    Id_Soc INT AUTO_INCREMENT PRIMARY KEY,
    Nombre_Soc VARCHAR(50) NOT NULL,
    Apellido_Soc VARCHAR(50) NOT NULL,
    Domicilio_Soc VARCHAR(100) NOT NULL,
    Nro_Soc VARCHAR(10) NOT NULL,
    Piso_Soc VARCHAR(10),
    Departamento_Soc VARCHAR(10),
    Telefono_Soc VARCHAR(20) NOT NULL,
    Cod_Postal_Soc VARCHAR(10) NOT NULL,
    Localidad_Soc VARCHAR(100) NOT NULL,
    Email_Soc VARCHAR(100) NOT NULL,
    Doc_Tipo_Soc VARCHAR(10) NOT NULL,
    Doc_Numero_Soc VARCHAR(15) NOT NULL,
    Fecha_Nacimiento_Soc INT NOT NULL,
    Grupo_Familiar_Soc TEXT,
    Tarjeta_Cbu_Soc VARCHAR(50) NOT NULL,
    Acepta_Terminos_Soc TINYINT(1) NOT NULL DEFAULT 1,
    Fecha_Registro_Soc DATETIME NOT NULL,
    Est_Soc TINYINT(1) NOT NULL DEFAULT 1,
    INDEX idx_doc (Doc_Tipo_Soc, Doc_Numero_Soc),
    INDEX idx_estado (Est_Soc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
