window.onload = function () {

    $('[tag=lnk-usu]').click(function () {
        $('#frm-reg input').attr('readonly', false);
        $('#frm-reg input').val('');
        $('#frm-reg select').val(0);
        $('#mdl-reg').modal();
    });

    $('[tag=lnk-edit-usu]').click(function () {
        nroId = $(this).attr('nroId');
        nom = $(this).attr('nom');
        ape = $(this).attr('ape');
        dni = $(this).attr('dni');
        per = $(this).attr('per');
        psw = $(this).attr('psw');

        $('#tip').val(nroId);
        $('#reg-nom').val(nom);
        $('#reg-nom').attr('readonly', true);
        $('#reg-ape').val(ape);
        $('#reg-ape').attr('readonly', true);
        $('#reg-dni').val(dni);
        $('#reg-dni').attr('readonly', true);
        $('#reg-per').val(per);
        $('#reg-psw').val(psw);
        $('#reg-cps').val(psw);
        $('#mdl-reg').modal();
    });

    $('#btn-registro').click(function () {
        tip = $('#tip').val();
        $(this).attr('disabled', true);
        form = $('#frm-reg').serialize();
        $.ajax({
            url: (tip.trim() != '') ? '/AjaxUpdateUsuario' : '/HceAjaxValidaRegistro',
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
                    location.reload();
                }
            }
        });
    });

    $('input').click(function () {
        hideAllErrors();
    });

    $('select').click(function () {
        hideAllErrors();
    });

    $('[tag=lnk-mot]').click(function (e) {
        $('#txt').html('motivo');
        $('#tipReg').val(1);
        $('#mdl-add').modal();
        e.preventDefault();
    });

    $('[tag=lnk-ant]').click(function (e) {
        $('#txt').html('antecedente');
        $('#tipReg').val(2);
        $('#mdl-add').modal();
        e.preventDefault();
    });

    $('[tag=lnk-med]').click(function (e) {
        $('#txt').html('medicación');
        $('#tipReg').val(3);
        $('#mdl-add').modal();
        e.preventDefault();
    });

    $('[tag=lnk-ta]').click(function (e) {
        $('#txt').html('T.A');
        $('#tipReg').val(4);
        $('#mdl-add').modal();
        e.preventDefault();
    });

    $('[tag=lnk-dia]').click(function (e) {
        $('#txt').html('diagnóstico');
        $('#tipReg').val(5);
        $('#mdl-add').modal();
        e.preventDefault();
    });

    $('[tag=lnk-der]').click(function (e) {
        $('#txt').html('derivación');
        $('#tipReg').val(6);
        $('#mdl-add').modal();
        e.preventDefault();
    });

    $('#btn-reg').click(function (e) {
        $('#btn-reg').attr('disabled');
        det = $('#det').val();
        tipReg = $('#tipReg').val();
        $.ajax({
            url: 'InsertConfig',
            data: {det: det, tipReg: tipReg},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-reg').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    $('#mdl-add').modal('hide');
                    location.reload();
                }
            }
        });
        e.preventDefault();
    });

};