window.onload = function () {

    $('#btn-anu').click(function () {
        $('[data-action=verifica1]').trigger('click');
        validoFirma1 = $('[data-action=verifica1]').attr('empty');

        $('[data-action=verifica2]').trigger('click');
        validoFirma2 = $('[data-action=verifica2]').attr('empty');

        $('[data-action=verifica3]').trigger('click');
        validoFirma3 = $('[data-action=verifica3]').attr('empty');

        $('[data-action=verifica4]').trigger('click');
        validoFirma4 = $('[data-action=verifica4]').attr('empty');

        nomPac = 'Pac-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignaturePac').val(nomPac);

        nomPro = 'Pro-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignaturePro').val(nomPro);

        nomPro = 'MedHos-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignatureMedHos').val(nomPro);

        nomPro = 'Enf-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignatureEnf').val(nomPro);

        $('#btn-con').attr('disabled');
        frm = $('#frm-hce').serialize();
        frm = frm + '&estado=2';
        $.ajax({
            url: 'InsertarHce',
            data: frm,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-con').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    if (validoFirma1 != 'true') {
                        $('[data-action=save1]').trigger('click');
                    }
                    if (validoFirma2 != 'true') {
                        $('[data-action=save2]').trigger('click');
                    }
                    if (validoFirma3 != 'true') {
                        $('[data-action=save3]').trigger('click');
                    }
                    if (validoFirma4 != 'true') {
                        $('[data-action=save4]').trigger('click');
                    }
                    setTimeout(function () {
                        $('#frm-hce').submit();
                    }, 300);
                }
            }
        });
        return false;
    });

    $('#btn-con').click(function () {
        $('[data-action=verifica1]').trigger('click');
        validoFirma1 = $('[data-action=verifica1]').attr('empty');
        if (validoFirma1 == 'true') {
            alert('Complete la firma del paciente')
            return false;
        }
        $('[data-action=verifica2]').trigger('click');
        validoFirma2 = $('[data-action=verifica2]').attr('empty');
        if (validoFirma2 == 'true') {
            alert('Complete la firma del profesional');
            return false;
        }

        nomPac = 'Pac-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignaturePac').val(nomPac);

        nomPro = 'Pro-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignaturePro').val(nomPro);

        nomPro = 'MedHos-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignatureMedHos').val(nomPro);

        nomPro = 'Enf-' + $('#datosFecha').html() + '' + $('#Nom_Hce').val();
        $('#nomSignatureEnf').val(nomPro);

        $('#btn-con').attr('disabled');
        frm = $('#frm-hce').serialize();
        frm = frm + '&estado=1';
        $.ajax({
            url: 'InsertarHce',
            data: frm,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-con').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    $('[data-action=save1]').trigger('click');
                    $('[data-action=save2]').trigger('click');

                    $('[data-action=verifica3]').trigger('click');
                    validoFirma3 = $('[data-action=verifica3]').attr('empty');
                    if (validoFirma3 != 'true') {
                        $('[data-action=save3]').trigger('click');
                    }

                    $('[data-action=verifica4]').trigger('click');
                    validoFirma4 = $('[data-action=verifica4]').attr('empty');
                    if (validoFirma4 != 'true') {
                        $('[data-action=save4]').trigger('click');
                    }

                    email = $('#Email_Hce').val();

                    if (email.trim() != '') {
                        $('.divButton').hide();
                        $('.divSend').slideDown(300);
                        setTimeout(function () {
                            sendEmail(data.id, email);
                        }, 900);
                    } else {
                        setTimeout(function () {
                            $('#frm-hce').submit();
                        }, 300);
                    }

                    /*setTimeout(function () {
                        if (email.trim() != '') {
                            sendEmail(data.id, email);
                        } else {
                            $('#frm-hce').submit();
                        }
                    }, 300);*/
                }
            }
        });
        return false;
    });

    $('#Diagnostico_Hce').change(function () {
        val = $(this).val();
        if (val == 1 && val != '') {
            $('#DivDiagnosticoOtro_Hce').slideDown(200);
        } else {
            $('#DivDiagnosticoOtro_Hce').slideUp(200);
        }
    });

    $('input').click(function () {
        hideAllErrors();
    });

    $('select').click(function () {
        hideAllErrors();
    });

    $('textarea').click(function () {
        hideAllErrors();
    });

    function sendEmail(id, email) {
        $.ajax({
            url: 'sendFile',
            data: {id: id, email: email},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $('#frm-hce').submit();
            }
        });
    }

};