<?php

class frm_socios extends CFormModel
{
    // Personal Information
    public $nombre;
    public $apellido;
    public $domicilio;
    public $nro;
    public $piso;
    public $departamento;
    public $telefono;
    public $cod_postal;
    public $localidad;
    public $email;

    // Document Information
    public $doc_tipo;
    public $doc_numero;

    // Birth Date
    public $fecha_nacimiento;

    // Family Group (array)
    public $grupo_familiar = array();

    // Payment Information
    public $tipo_pago;
    public $cbu;
    public $titular_nombre;
    public $titular_apellido;
    public $tarjeta_numero;
    public $tarjeta_vencimiento;
    public $tarjeta_codigo;

    // Terms and Conditions
    public $acepta_terminos;

    public function rules()
    {
        return array(
            // Required fields - Personal Information
            array('nombre', 'required', 'message' => 'Ingrese su nombre.'),
            array('nombre', 'length', 'max' => 50, 'tooLong' => 'El nombre no puede tener más de 50 caracteres.'),
            array('nombre', 'encodingString'),

            array('apellido', 'required', 'message' => 'Ingrese su apellido.'),
            array('apellido', 'length', 'max' => 50, 'tooLong' => 'El apellido no puede tener más de 50 caracteres.'),
            array('apellido', 'encodingString'),

            array('domicilio', 'required', 'message' => 'Ingrese su domicilio.'),
            array('domicilio', 'length', 'max' => 100, 'tooLong' => 'El domicilio no puede tener más de 100 caracteres.'),
            array('domicilio', 'encodingString'),

            array('nro', 'required', 'message' => 'Ingrese el número de su domicilio.'),
            array('nro', 'length', 'max' => 10, 'tooLong' => 'El número no puede tener más de 10 caracteres.'),

            // Optional address fields
            array('piso', 'length', 'max' => 10, 'tooLong' => 'El piso no puede tener más de 10 caracteres.'),
            array('departamento', 'length', 'max' => 10, 'tooLong' => 'El departamento no puede tener más de 10 caracteres.'),

            array('telefono', 'required', 'message' => 'Ingrese su número de teléfono.'),
            array('telefono', 'length', 'max' => 20, 'tooLong' => 'El teléfono no puede tener más de 20 caracteres.'),

            array('cod_postal', 'required', 'message' => 'Ingrese su código postal.'),
            array('cod_postal', 'length', 'max' => 10, 'tooLong' => 'El código postal no puede tener más de 10 caracteres.'),

            array('localidad', 'required', 'message' => 'Ingrese su localidad.'),
            array('localidad', 'length', 'max' => 100, 'tooLong' => 'La localidad no puede tener más de 100 caracteres.'),
            array('localidad', 'encodingString'),

            array('email', 'required', 'message' => 'Ingrese su dirección de email.'),
            array('email', 'email', 'message' => 'Ingrese un email válido (ejemplo: usuario@ejemplo.com).'),
            array('email', 'length', 'max' => 100, 'tooLong' => 'El email no puede tener más de 100 caracteres.'),

            // Document Information
            array('doc_tipo', 'required', 'message' => 'Seleccione el tipo de documento.'),
            array('doc_tipo', 'in', 'range' => array('DNI', 'LE', 'LC', 'CI', 'DU'), 'message' => 'Seleccione un tipo de documento válido.'),

            array('doc_numero', 'required', 'message' => 'Ingrese su número de documento.'),
            array('doc_numero', 'numerical', 'integerOnly' => true, 'message' => 'El número de documento debe contener solo números.'),
            array('doc_numero', 'length', 'max' => 15, 'tooLong' => 'El número de documento no puede tener más de 15 dígitos.'),
            array('doc_numero', 'validaDocumento'),

            // Birth Date
            array('fecha_nacimiento', 'required', 'message' => 'Ingrese su fecha de nacimiento.'),
            array('fecha_nacimiento', 'date', 'allowEmpty' => false, 'format' => 'dd/MM/yyyy', 'message' => 'Ingrese una fecha válida en formato dd/mm/aaaa (ejemplo: 15/03/1990).'),

            // Payment Type
            array('tipo_pago', 'required', 'message' => 'Seleccione un tipo de pago.'),
            array('tipo_pago', 'in', 'range' => array('cbu', 'credito'), 'message' => 'Tipo de pago inválido.'),

            // CBU fields (required only if tipo_pago is 'cbu')
            array('cbu', 'required', 'on' => 'cbu', 'message' => 'Ingrese su CBU.'),
            array('cbu', 'length', 'is' => 22, 'on' => 'cbu', 'tooShort' => 'El CBU debe tener 22 dígitos.', 'tooLong' => 'El CBU debe tener 22 dígitos.'),
            array('cbu', 'numerical', 'on' => 'cbu', 'message' => 'El CBU solo puede contener números.'),

            // Credit card fields (required only if tipo_pago is 'credito')
            array('titular_nombre', 'required', 'on' => 'credito', 'message' => 'Ingrese el nombre del titular.'),
            array('titular_nombre', 'length', 'max' => 100, 'tooLong' => 'El nombre del titular no puede tener más de 100 caracteres.'),
            array('titular_nombre', 'encodingString'),

            array('titular_apellido', 'required', 'on' => 'credito', 'message' => 'Ingrese el apellido del titular.'),
            array('titular_apellido', 'length', 'max' => 100, 'tooLong' => 'El apellido del titular no puede tener más de 100 caracteres.'),
            array('titular_apellido', 'encodingString'),

            array('tarjeta_numero', 'required', 'on' => 'credito', 'message' => 'Ingrese el número de tarjeta.'),
            array('tarjeta_numero', 'length', 'min' => 13, 'max' => 19, 'tooShort' => 'El número de tarjeta debe tener entre 13 y 19 dígitos.', 'tooLong' => 'El número de tarjeta debe tener entre 13 y 19 dígitos.'),
            array('tarjeta_numero', 'match', 'pattern' => '/^[0-9\s]+$/', 'message' => 'El número de tarjeta solo puede contener números y espacios.'),

            array('tarjeta_vencimiento', 'required', 'on' => 'credito', 'message' => 'Ingrese el vencimiento de la tarjeta.'),
            array('tarjeta_vencimiento', 'match', 'pattern' => '/^(0[1-9]|1[0-2])\/[0-9]{2}$/', 'message' => 'El vencimiento debe tener el formato MM/AA.'),

            array('tarjeta_codigo', 'required', 'on' => 'credito', 'message' => 'Ingrese el código de seguridad.'),
            array('tarjeta_codigo', 'length', 'min' => 3, 'max' => 4, 'tooShort' => 'El código debe tener 3 o 4 dígitos.', 'tooLong' => 'El código debe tener 3 o 4 dígitos.'),
            array('tarjeta_codigo', 'numerical', 'message' => 'El código solo puede contener números.'),

            // Terms and Conditions
            array('acepta_terminos', 'required', 'message' => 'Debe aceptar los términos y condiciones para continuar.'),
            array('acepta_terminos', 'boolean'),
            array(
                'acepta_terminos',
                'compare',
                'compareValue' => 1,
                'operator' => '==',
                'message' => 'Debe marcar la casilla para aceptar los términos y condiciones.'
            ),

            // Family Group (optional but validated if provided)
            array('grupo_familiar', 'validaGrupoFamiliar'),
        );
    }

    public function attributeLabels()
    {
        return array(
            'nombre' => 'Nombre',
            'apellido' => 'Apellido',
            'domicilio' => 'Domicilio Particular',
            'nro' => 'Número',
            'piso' => 'Piso',
            'departamento' => 'Departamento',
            'telefono' => 'Teléfono',
            'cod_postal' => 'Código Postal',
            'localidad' => 'Localidad',
            'email' => 'Email',
            'doc_tipo' => 'Tipo de Documento',
            'doc_numero' => 'Número de Documento',
            'fecha_nacimiento' => 'Fecha de Nacimiento',
            'grupo_familiar' => 'Grupo Familiar',
            'tarjeta_cbu' => 'Tarjeta / CBU',
            'acepta_terminos' => 'Acepto los términos y condiciones',
        );
    }

    public function encodingString($attribute)
    {
        if ($this->$attribute != ''):
            $val = (preg_match('/"/i', $this->$attribute)) ? 1 : 0;
            if ($val):
                $this->addError($attribute, 'No utilice comillas en este campo.');
            endif;
            $val = (preg_match("/'/i", $this->$attribute)) ? 1 : 0;
            if ($val):
                $this->addError($attribute, 'No utilice comillas en este campo.');
            endif;
        endif;
    }

    public function validaDocumento($attribute)
    {
        if ($this->$attribute != ''):
            $tot = Consultas::getSocioByDocumento($this->doc_tipo, $this->$attribute);
            if ($tot):
                $this->addError($attribute, 'Este documento ya está registrado en nuestro sistema. Si cree que esto es un error, contáctenos.');
            endif;
        endif;
    }

    public function validaGrupoFamiliar($attribute)
    {
        if (!empty($this->$attribute) && is_array($this->$attribute)):
            foreach ($this->$attribute as $index => $familiar):
                $numeroFamiliar = $index + 1;

                // Validate each family member has required fields
                if (empty($familiar['parentesco'])):
                    $this->addError($attribute, "Complete el parentesco del familiar #{$numeroFamiliar}.");
                endif;

                if (empty($familiar['apellido_nombre'])):
                    $this->addError($attribute, "Ingrese el apellido y nombre del familiar #{$numeroFamiliar}.");
                endif;

                if (empty($familiar['doc_tipo'])):
                    $this->addError($attribute, "Seleccione el tipo de documento del familiar #{$numeroFamiliar}.");
                endif;

                if (empty($familiar['doc_numero'])):
                    $this->addError($attribute, "Ingrese el número de documento del familiar #{$numeroFamiliar}.");
                elseif (!is_numeric($familiar['doc_numero'])):
                    $this->addError($attribute, "El número de documento del familiar #{$numeroFamiliar} debe contener solo números.");
                endif;

                if (empty($familiar['sexo'])):
                    $this->addError($attribute, "Seleccione el sexo del familiar #{$numeroFamiliar}.");
                endif;

                if (empty($familiar['fecha_nacimiento'])):
                    $this->addError($attribute, "Ingrese la fecha de nacimiento del familiar #{$numeroFamiliar}.");
                endif;
            endforeach;
        endif;
    }
}
