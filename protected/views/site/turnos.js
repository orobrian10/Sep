window.onload = function () {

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

    $('#frm-tur').click(function () {
        hideAllErrors();
    });

    $('#obs').change(function () {
        $('#esp').val('');
        $('#esp').trigger('change');
        $('.div-esp').slideUp(300);
        if ($(this).val() != '') {
            getPlanes($(this).val());
            $('.div-pla').slideDown(300);
        } else {
            $('.div-pla').slideUp(300);
        }
    });
    $('#pla').change(function () {
        if ($(this).val() != '') {
            $('.div-esp').slideDown(300);
        } else {
            $('.div-esp').slideUp(300);
        }
    });
    $('#esp').change(function () {
        $('.div-fec').slideUp(300);
        $('.div-hor').slideUp(300);
        if ($(this).val() != '') {
            getProfesionales($(this).val(), $('#obs').val());
            $('.div-med').slideDown(300);
        } else {
            $('.div-med').slideUp(300);
        }
    });

    function getFecVacaciones(med) {
        res = false;
        $.ajax({
            url: 'GetVacaciones',
            data: {med: med},
            async: false,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                res = data;
            }
        });
        return res;
    }

    var array;
    var feriados = ["18-11-2019", "25-05-2018", "20-06-2018", "20-08-2018", "09-07-2018", "21-09-2018", "15-10-2018", "19-11-2018", "01-01-2019", "21-09-2019", "15-10-2019"];

    function cargarDatePicker() {
        $('#fec').html('');
        $('#fec').datepicker('destroy');
        array = validaFecha();
        if (!Array.isArray(array)) {
            $('#btn-con-tur').show();
            flavia = getDiasLaborales();
            vacaciones = getFecVacaciones($('#med').val());
            diasNoHab = flavia.split(',');
            dayLun = (flavia.indexOf(1) == -1) ? 1 : -1;
            dayMar = (flavia.indexOf(2) == -1) ? 2 : -1;
            dayMie = (flavia.indexOf(3) == -1) ? 3 : -1;
            dayJue = (flavia.indexOf(4) == -1) ? 4 : -1;
            dayVie = (flavia.indexOf(5) == -1) ? 5 : -1;
            daySab = (flavia.indexOf(6) == -1) ? 6 : -1;
            $('#fec').datepicker({
                minDate: '1d',
                maxDate: '+15d',
                beforeShowDay: function (date) {
                    var string = jQuery.datepicker.formatDate('dd-mm-yy', date);
                    //  return [array.indexOf(string) == -1]*/
                    var day = date.getDay();
                    //day != dayLun && day != dayMar && day != dayMie && day != dayJue && day != dayVie &&
                    return [(daySab != day && day != 0 && day != dayLun && day != dayMar && day != dayMie && day != dayJue && day != dayVie && feriados.indexOf(string) == -1 && array.indexOf(string) == -1 && vacaciones.indexOf(string) == -1), ''];
                },
                onClose: function (selectedDate) {
                    $(this).datepicker('destroy');
                },
                onSelect: function (date) {
                    fillCombo($(this).val(), $('#med').val());
                    $('.div-hor').slideDown(300);
                }
            });
        } else {
            $('.div-pre-fec').hide();
            $('#btn-con-tur').hide();
            $('#fec').html(array[1]);
            return false;
        }
    }

    $('#med').change(function () {
        $('.div-fec').hide();
        $('.div-pre-fec').show();
        $('.div-hor').slideUp(300);
        if ($(this).val() != '') {
            $('#hor').empty();
            $('.div-fec').slideDown(300);
            cargarDatePicker();
        } else {
            $('.div-fec').slideUp(300);
        }
    });

    $('#btn-con-tur').click(function () {
        $('#btn-con-tur').attr('disabled', 'disabled');
        obs = $('#obs').val();
        pla = $('#pla').val();
        esp = $('#esp').val();
        med = $('#med').val();
        hor = $('.hor-active').attr('nroId');
        fec = $('#fec').val();
        $.ajax({
            url: 'AjaxValidaTurno',
            data: {obs: obs, pla: pla, esp: esp, med: med, hor: hor, fec: fec},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-con-tur').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    if (k == 'hor') {
                        $('.div-hor').after('<div class="tooltip-inner">Seleccione un horario</div>');
                    }
                    showError("#" + k, data.info[k]);
                } else {
                    $('.tooltip-inner').hide();
                    $('#btn-con-tur').hide();
                    $('#btn-can-tur').hide();
                    $('#div-frm').slideUp(300);
                    $('#tur-confirmado').slideDown(300);
                }
            }
        });
    });

    function validaFecha() {
        res = '';
        $.ajax({
            url: 'validafecha',
            data: {med: $('#med').val(), per: 1},
            async: false,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                arr = Array.isArray(data);
                if (arr) {
//                    console.log(data[0].tip);
//                    if(data[0].tip == 3){
//                        res = [true, data[0].txt];
//                    }else{
                    $.each(data, function (key, value) {
                        res += data[key].fecOut + ',';
                    });
                    res += '2040-12-12';
                    $('.div-fec').show();
                    $('.div-pre-fec').hide();
//                }
                } else {
                    res = [true, data];
                }
            }
        });
        return res;
    }

    function getDiasLaborales() {
        res = '';
        $.ajax({
            url: 'GetDiasLaborales',
            data: {med: $('#med').val()},
            async: false,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                res = data;
            }
        });
        return res;
    }


    function fillCombo(fec, med) {
        $('[tag=hor]').remove();
        $.ajax({
            url: 'gethorarios',
            data: {fec: fec, med: med},
            async: false,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $.each(data, function (key, value) {
                    $('.div-hor').append('<button tag="hor" nroId="' + value.Id_Hor + '" class="btn-hora">' + value.Nro_Hor + '</button>');
                });
            }
        });
    }

    $("body").delegate("[tag=hor]", "click", function (e) {
        $('.tooltip-inner').hide();
        $('[tag=hor]').removeClass('hor-active');
        $(this).addClass('hor-active');
        e.preventDefault();
    });

    function getProfesionales(esp, obs) {
        $('#med').empty();
        var select = document.getElementById("med");
        $.ajax({
            url: 'GetProfesionales',
            data: {esp: esp, obs: obs},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $("#med").append('<option value=' + '' + '>' + 'Selecciones una opción' + '</option>');
                for (var i = 0; i < data.length; i++) {
                    $("#med").append('<option value=' + data[i].id + '>' + data[i].pro + '</option>');
                }
            }
        });
    }

    function getPlanes(obs) {
        $('#pla').empty();
        var select = document.getElementById("pla");
        $.ajax({
            url: 'GetPlanes',
            data: {obs: obs},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $("#pla").append('<option value=' + '' + '>' + 'Selecciones una opción' + '</option>');
                for (var i = 0; i < data.length; i++) {
                    $("#pla").append('<option value=' + data[i].id + '>' + data[i].pla + '</option>');
                }
            }
        });
    }

};