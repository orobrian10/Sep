window.onload = function () {

    $('#btn-mdl-rec-pass').click(function () {
        $('#mdl-rec-pass').modal();
    });

    //RecoveryPassword

    $('#btn-rec-pass').click(function () {
        if ($("#dni-rec").val().trim() == '') {
            showError("#dni-rec", "El D.N.I. ingresado no esta registrado");
            return false;
        }
        $('#laod-mail').slideDown(200);
        $('#frm-rec-pass').slideUp(200);
        $.ajax({
            url: 'RecoveryPassword',
            data: {dni: $('#dni-rec').val()},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (!data) {
                    hideAllErrors();
                    $('#laod-mail').slideUp(200);
                    $('#frm-rec-pass').slideDown(200);
                    showError("#dni-rec", "El D.N.I. ingresado no esta registrado");
                    return false;
                } else {
                    hideAllErrors();
                    $('#mdl-rec-pass').modal('hide');
                }
            }
        });
    });

    $('input').click(function () {
        hideAllErrors();
    });

    $('input').bind('keypress', function (e) {
        if (e.keyCode == 13) {
            $('#btn-aceptar').trigger('click');
        }
    });

    $('#btn-aceptar').click(function () {
        form = $('#frm-log').serialize();
        $.ajax({
            url: 'validaLogin',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    $('#frm-log').submit();
                }
            }
        });
    });

    $('#btn-can-tur').click(function () {
        $('#mdl-cancelar-turno').modal({backdrop: 'static'});
    });

    $('input').click(function () {
        hideAllErrors();
    });

    $('#btn-cancelar-turno').click(function (e) {
        if ($('#dni-can').val().trim() == '') {
            showError('#dni-can', 'Ingrese su número de documento');
            return false;
        }
        if ($('#cod-can').val().trim() == '') {
            showError('#cod-can', 'Ingrese el código de su turno');
            return false;
        }
        dni = $('#dni-can').val();
        cod = $('#cod-can').val();
        $.ajax({
            url: 'getTurno',
            data: {dni: dni, cod: cod},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data != false) {
                    var txt = confirm('Señor/a ' + data.Nom_Usu + ' ' + data.Ape_Usu + ' esta seguro que desea cancelar el turno del día ' + data.Fec_Tur + ' a las' + data.Nro_Hor + 'hs., especialidad: ' + data.Nom_Esp + ' con el profesional ' + data.Nom_Med);
                    if (txt == true) {
                        cancelarTurno(cod);
                    }
                } else {
                    showError('#cod-can', 'El turno ingresado no existe.');
                }
            }
        });
        e.preventDefault();
    });

    function cancelarTurno(cod) {
        $.ajax({
            url: 'CancelarTurno',
            data: {cod: cod},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                alert('El turno fue cancelado.');
                location.reload();
            }
        });
    }

};