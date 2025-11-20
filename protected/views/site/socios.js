window.onload = function () {
    var familiarIndex = 0;

    // Payment type toggle
    $('#soc-tipo_pago').change(function () {
        var tipoPago = $(this).val();
        
        if (tipoPago === 'cbu') {
            $('#campos-cbu').show();
            $('#campos-credito').hide();
        } else if (tipoPago === 'credito') {
            $('#campos-cbu').hide();
            $('#campos-credito').show();
        } else {
            $('#campos-cbu').hide();
            $('#campos-credito').hide();
        }
    });

    // Add family member
    $('#btn-add-familiar').click(function () {
        var familiarHtml = `
        <div class="panel panel-default familiar-panel" data-index="${familiarIndex}">
            <div class="panel-heading">
                <strong><i class="fa fa-user"></i> Familiar #${familiarIndex + 1}</strong>
                <button type="button" class="btn btn-danger btn-xs pull-right btn-remove-familiar" data-index="${familiarIndex}">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Parentesco</label>
                            <input type="text" class="form-control" name="grupo_familiar[${familiarIndex}][parentesco]" >
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Cód. Emp.</label>
                            <input type="text" class="form-control" name="grupo_familiar[${familiarIndex}][cod_emp]">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Apellido y Nombre</label>
                            <input type="text" class="form-control" name="grupo_familiar[${familiarIndex}][apellido_nombre]" >
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tipo Doc.</label>
                            <select class="form-control" name="grupo_familiar[${familiarIndex}][doc_tipo]" >
                                <option value="">Seleccione...</option>
                                <option value="DNI">DNI</option>
                                <option value="LE">LE</option>
                                <option value="LC">LC</option>
                                <option value="CI">CI</option>
                                <option value="DU">DU</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Nro. Doc.</label>
                            <input type="text" class="form-control" name="grupo_familiar[${familiarIndex}][doc_numero]" >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Sexo</label>
                            <select class="form-control" name="grupo_familiar[${familiarIndex}][sexo]" >
                                <option value="">Seleccione...</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Fecha Nac.</label>
                            <input type="text" class="form-control" name="grupo_familiar[${familiarIndex}][fecha_nacimiento]" placeholder="dd/mm/aaaa" >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

        $('#grupo-familiar-container').append(familiarHtml);
        familiarIndex++;
    });

    // Remove family member
    $(document).on('click', '.btn-remove-familiar', function () {
        var index = $(this).data('index');
        $(`.familiar-panel[data-index="${index}"]`).remove();
    });

    // Form submission
    $('#form-socios').on('submit', function (e) {
        e.preventDefault();
        e.stopPropagation();

        $('#error-messages').hide();
        $('#success-message').hide();

        // Validar tipo de pago
        var tipoPago = $('#soc-tipo_pago').val();
        if (!tipoPago) {
            $('#error-messages').html('<p>Debe seleccionar un tipo de pago.</p>').show();
            return false;
        }

        // Validar archivo solo para CBU
        if (tipoPago === 'cbu') {
            var fileInput = $('#soc-archivo-cbu')[0];
            if (fileInput.files.length === 0) {
                $('#error-messages').html('<p>Debe adjuntar la constancia de CBU.</p>').show();
                return false;
            }

            var file = fileInput.files[0];
            var maxSize = 5 * 1024 * 1024; // 5MB
            var allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];

            if (file.size > maxSize) {
                $('#error-messages').html('<p>El archivo no puede superar los 5MB.</p>').show();
                return false;
            }

            if (!allowedTypes.includes(file.type)) {
                $('#error-messages').html('<p>Formato de archivo no permitido. Use PDF, JPG o PNG.</p>').show();
                return false;
            }
        }

        $('#btn-submit').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Enviando...');

        // Crear FormData para enviar archivos
        var formData = new FormData(this);

        $.ajax({
            url: 'AjaxValidaSocio',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                if (response.error) {
                    var errorHtml = '<ul>';
                    $.each(response.info, function (field, errors) {
                        $.each(errors, function (index, error) {
                            errorHtml += '<li>' + error + '</li>';
                        });
                    });
                    errorHtml += '</ul>';
                    $('#error-messages').html(errorHtml).show();
                    $('#btn-submit').prop('disabled', false).html('<i class="fa fa-check"></i> Enviar Solicitud');
                } else {
                    $('#success-message').show();
                    $('#form-socios')[0].reset();
                    $('#grupo-familiar-container').empty();
                    $('#campos-cbu').hide();
                    $('#campos-credito').hide();
                    familiarIndex = 0;
                    $('#btn-submit').prop('disabled', false).html('<i class="fa fa-check"></i> Enviar Solicitud');

                    // Scroll to success message
                    $('html, body').animate({
                        scrollTop: $('#success-message').offset().top - 100
                    }, 500);
                }
            },
            error: function () {
                $('#error-messages').html('<p>Ocurrió un error al procesar su solicitud. Por favor, intente nuevamente.</p>').show();
                $('#btn-submit').prop('disabled', false).html('<i class="fa fa-check"></i> Enviar Solicitud');
            }
        });

        return false;
    });
};