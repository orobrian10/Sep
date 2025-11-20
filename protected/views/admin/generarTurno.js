window.onload = function () {

    av = 1;
    $('.av').hide();

    $('#btn-av').click(function () {
        if (av == 0) {
            $('.av').hide();
            $(this).html('Mostrar campos avanzados');
            av = 1;
        } else {
            $('.av').show();
            $(this).html('Ocultar campos avanzados');
            av = 0;
        }
    });

    $('#dni-pac').autocomplete({
        minLength: 4,
        source: function (request, response) {
            $.ajax({
                url: "/AjaxSugerirUsuarios",
                data: {q: request.term, jui: 0, tipo: 2},
                dataType: 'json',
                type: 'get',
                success: function (data) {
                    response(data);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if (xhr.status == 403) {
                        alert('Su sesión ha expirado, inicie sesión nuevamente.')
                    }
                }
            });
        },
        select: function (event, ui) {
            $('#id').val(ui.item.id);
            $('#pac').val(ui.item.nombre);
            $('#dni-pac').val(ui.item.dni);
        },
        change: function (event, ui) {
            if (ui.item == null) {
                $('#pac').val('');
                $('#id').val('');
                $('#dni-pac').val('');
            }
        }
    });

    $('#pac').autocomplete({
        minLength: 2,
        source: function (request, response) {
            $.ajax({
                url: "/AjaxSugerirUsuarios",
                data: {q: request.term, jui: 0},
                dataType: 'json',
                type: 'get',
                success: function (data) {
                    response(data);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if (xhr.status == 403) {
                        alert('Su sesión ha expirado, inicie sesión nuevamente.')
                    }
                }
            });
        },
        select: function (event, ui) {
            $('#id').val(ui.item.id);
            $('#dni-pac').val(ui.item.dni);
        },
        change: function (event, ui) {
            if (ui.item == null) {
                $('#pac').val('');
                $('#id').val('');
                $('#dni-pac').val('');
            }
        }
    });


    $('#obs').change(function () {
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
            url: '/GetVacaciones',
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
                minDate: '0d',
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
            $('.div-pre-fec').hide();
            $('.div-fec').slideDown(300);
            cargarDatePicker();
        } else {
            $('.div-fec').slideUp(300);
        }
    });

    $('#lnk-reg').click(function () {
        $('#mdl-reg').modal({backdrop: 'static'});
    });

    $('#btn-con-tur').click(function () {
        if ($('#id').val() != '') {
            $('#btn-con-tur').attr('disabled', 'disabled');
            obs = $('#obs').val();
            pla = $('#pla').val();
            esp = $('#esp').val();
            med = $('#med').val();
            hor = $('.hor-active').attr('nroId');
            fec = $('#fec').val();
            id = $('#id').val();
            var tip = 2;
            $.ajax({
                url: '/AjaxValidaTurno',
                data: {obs: obs, pla: pla, esp: esp, med: med, hor: hor, fec: fec, tip: tip, id:id},
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    if (data.error) {
                        $('#btn-con-tur').removeAttr('disabled');
                        hideAllErrors();
                        k = Object.keys(data.info)[0];
                        if (k == 'hor') {
                            $('.div-hor').prepend('<div class="tooltip-inner">Seleccione un horario</div>');
                        }
                        showError("#" + k, data.info[k]);
                    } else {
                        alert('Alta de turno exitoso');
                        location.reload();
                    }
                }
            });
        } else {
            showError('#pac', 'Debe ingresar un paciente');
        }
    });


    function validaFecha() {
        res = '';
        $.ajax({
            url: '/validafecha',
            data: {med: $('#med').val()},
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
            url: '/GetDiasLaborales',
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
            url: '/gethorarios',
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
            url: '/GetProfesionales',
            data: {esp: esp, obs: obs},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $("#med").append('<option value=' + '' + '>' + 'Selecciones una opciÃ³n' + '</option>');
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
            url: '/GetPlanes',
            data: {obs: obs},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $("#pla").append('<option value=' + '' + '>' + 'Selecciones una opciÃ³n' + '</option>');
                for (var i = 0; i < data.length; i++) {
                    $("#pla").append('<option value=' + data[i].id + '>' + data[i].pla + '</option>');
                }
            }
        });
    }

    $('#frm-tur').click(function () {
        hideAllErrors();
    });


    /*
    Generar nuevo usuario
     */

    $('#reg-nac').datepicker({dateFormat: 'dd/mm/yy', changeMonth: true, changeYear: true, yearRange: '-100:+0'});

    $('input').click(function () {
        hideAllErrors();
    });

    $('#btn-registro').click(function () {
        $(this).attr('disabled', true);
        form = $('#frm-reg').serialize();
        $.ajax({
            url: '/validaRegistro',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-registro').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#reg-" + k, data.info[k]);
                } else {
                    $('#mdl-reg').modal('hide');
                }
            }
        });
    });

    $('#reg-prov').change(function () {
        if ($(this).val() != '') {
            getLocalidades($(this).val());
        }
    });

    $('#reg-prov').val(6);
    $('#reg-prov').trigger('change');

    function getLocalidades(pro) {
        $('#reg-ciu').empty();
        var select = document.getElementById("reg-ciu");
        $.ajax({
            url: '/GetLocalidades',
            data: {pro: pro},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $("#reg-ciu").append('<option value=' + '' + '>' + 'Selecciones una opciÃ³n' + '</option>');
                for (var i = 0; i < data.length; i++) {
                    sel = '';
                    if (pro == 6) {
                        sel = (data[i].id == 473) ? 'selected="selected"' : '';
                    }
                    $("#reg-ciu").append('<option ' + sel + ' value=' + data[i].id + '>' + data[i].loc + '</option>');
                }
            }
        });
    }

};