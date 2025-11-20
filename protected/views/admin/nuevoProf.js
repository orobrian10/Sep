window.onload = function () {

    /*   $('#btn-med').click(function () {

       });*/

    $('[tag=checkObs]').click(function () {
        var listaObs = '';
        $('[tag=checkObs]').each(function () {
            if (this.checked) {
                idObs = $(this).attr('idObs') + ',';
                listaObs += idObs;
            }
        });
        $('#listaObs').val(listaObs);
    });

    activoCheckObs();

    function activoCheckObs() {
        listaObs = $('#listaObs').val().split(',');
        $(listaObs).each(function (key, val) {
            if (val) {
                $('[tag=checkObs][idObs=' + val + ']').attr('checked', true);
            }
        });
    }

    $('#ate').change(function () {
        val = $(this).val();

        // Turnos normales
        if (val == 1) {
            $('.divHor').slideDown(200);
            $('.divTat').slideUp(200);
        }

        // Orden de llegado
        if (val == 2) {
            $('.divHor').slideUp(200);
            $('.divTat').slideDown(200);
        }

        // Turnos desde ADM
        if (val == 3) {
            $('.divHor').slideDown(200);
            $('.divTat').slideDown(200);
        }


    });

    upd = $("#upd").val();
    esp = $("#espNro").val();
    esp2 = $("#espNro2").val();
    ate = $("#ateNro").val();

    $('#ate').val(ate);
    $('#ate').trigger('change');

    $('#esp').val(esp);
    $('#esp2').val(esp2);

    $('.checkHor').attr('disabled', true);

    activoCheck();

    function activoCheck() {
        $('[tag=checkDia]').each(function () {
            if (this.checked) {
                dia = $(this).attr('dia');
                if (dia == 'Lun') {
                    $('[tag=checkHorLun]').attr('disabled', false);
                    lunes = $('#horLun').val().split(',');
                    $(lunes).each(function (key, val) {
                        $('[tag=checkHorLun][idHor=' + val + ']').attr('checked', true);
                    });
                }
                if (dia == 'Mar') {
                    $('[tag=checkHorMar]').attr('disabled', false);
                    martes = $('#horMar').val().split(',');
                    $(martes).each(function (key, val) {
                        $('[tag=checkHorMar][idHor=' + val + ']').attr('checked', true);
                    });
                }

                if (dia == 'Mie') {
                    $('[tag=checkHorMie]').attr('disabled', false);
                    mierc = $('#horMie').val().split(',');
                    $(mierc).each(function (key, val) {
                        $('[tag=checkHorMie][idHor=' + val + ']').attr('checked', true);
                    });
                }

                if (dia == 'Jue') {
                    $('[tag=checkHorJue]').attr('disabled', false);
                    jueves = $('#horJue').val().split(',');
                    $(jueves).each(function (key, val) {
                        $('[tag=checkHorJue][idHor=' + val + ']').attr('checked', true);
                    });
                }

                if (dia == 'Vie') {
                    $('[tag=checkHorVie]').attr('disabled', false);
                    vier = $('#horVie').val().split(',');
                    $(vier).each(function (key, val) {
                        if (val) {
                            $('[tag=checkHorVie][idHor=' + val + ']').attr('checked', true);
                        }
                    });
                }

                if (dia == 'Sab') {
                    $('[tag=checkHorSab]').attr('disabled', false);
                    sab = $('#horSab').val().split(',');
                    $(sab).each(function (key, val) {
                        if (val) {
                            $('[tag=checkHorSab][idHor=' + val + ']').attr('checked', true);
                        }
                    });
                }
            }
        });
    }

    $('[tag=checkDia]').click(function () {
        dia = $(this).attr('dia');
        if (dia == 'Lun') {
            if (this.checked) {
                $('[tag=checkHorLun]').attr('disabled', false);
            } else {
                $('[tag=checkHorLun]').attr('disabled', true);
            }
        }
        if (dia == 'Mar') {
            if (this.checked) {
                $('[tag=checkHorMar]').attr('disabled', false);
            } else {
                $('[tag=checkHorMar]').attr('disabled', true);
            }
        }
        if (dia == 'Mie') {
            if (this.checked) {
                $('[tag=checkHorMie]').attr('disabled', false);
            } else {
                $('[tag=checkHorMie]').attr('disabled', true);
            }
        }
        if (dia == 'Jue') {
            if (this.checked) {
                $('[tag=checkHorJue]').attr('disabled', false);
            } else {
                $('[tag=checkHorJue]').attr('disabled', true);
            }
        }
        if (dia == 'Vie') {
            if (this.checked) {
                $('[tag=checkHorVie]').attr('disabled', false);
            } else {
                $('[tag=checkHorVie]').attr('disabled', true);
            }
        }
        if (dia == 'Sab') {
            if (this.checked) {
                $('[tag=checkHorSab]').attr('disabled', false);
            } else {
                $('[tag=checkHorSab]').attr('disabled', true);
            }
        }
    });

    $('[tag=checkHorLun]').click(function () {
        var horas = '';
        $('[tag=checkHorLun]').each(function () {
            if (this.checked) {
                idHor = $(this).attr('idHor') + ',';
                horas += idHor;
            }
        });
        $('#horLun').val(horas);
    });

    $('[tag=checkHorMar]').click(function () {
        var horas = '';
        $('[tag=checkHorMar]').each(function () {
            if (this.checked) {
                idHor = $(this).attr('idHor') + ',';
                horas += idHor;
            }
        });
        $('#horMar').val(horas);
    });

    $('[tag=checkHorMie]').click(function () {
        var horas = '';
        $('[tag=checkHorMie]').each(function () {
            if (this.checked) {
                idHor = $(this).attr('idHor') + ',';
                horas += idHor;
            }
        });
        $('#horMie').val(horas);
    });

    $('[tag=checkHorJue]').click(function () {
        var horas = '';
        $('[tag=checkHorJue]').each(function () {
            if (this.checked) {
                idHor = $(this).attr('idHor') + ',';
                horas += idHor;
            }
        });
        $('#horJue').val(horas);
    });

    $('[tag=checkHorVie]').click(function () {
        var horas = '';
        $('[tag=checkHorVie]').each(function () {
            if (this.checked) {
                idHor = $(this).attr('idHor') + ',';
                horas += idHor;
            }
        });
        $('#horVie').val(horas);
    });

    $('[tag=checkHorSab]').click(function () {
        var horas = '';
        $('[tag=checkHorSab]').each(function () {
            if (this.checked) {
                idHor = $(this).attr('idHor') + ',';
                horas += idHor;
            }
        });
        $('#horSab').val(horas);
    });

    $('#tbl-med').dataTable();

    $('#frm-med').click(function () {
        hideAllErrors()
    });

    $('#btn-med').click(function () {
        form = $('#frm-med').serialize();
        $('#btn-med').attr('disabled', true);
        nom = $('#nom').val().trim();
        $.ajax({
            url: '/validaProfesional',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-med').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    $('#txt-pro').html('<strong>' + nom + '</strong>');
                    $('#pro-agregado').slideDown(300);
                    $('input').val('');
                    $('select').val('');
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                }
            }
        });
    });

    $('[tag=lnk-eliminar]').click(function () {
        nom = $(this).attr('nom').trim();
        txt = confirm('¿Esta seguro que desea eliminar el profesional ' + nom + ' ?');
        if (txt == true) {
            $.ajax({
                url: '/eliminarProfesional',
                data: {id: $(this).attr('id')},
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    location.reload();
                }
            });
        }
    });

};