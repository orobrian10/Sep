window.onload = function () {

    $('#reg-nac').datepicker({dateFormat: 'dd/mm/yy', changeMonth: true, changeYear: true, yearRange: '-100:+0'});


    $('input').click(function () {
        hideAllErrors();
    });

    $('#btn-registro').click(function () {
        $(this).attr('disabled', true);
        form = $('#frm-reg').serialize();
        $.ajax({
            url: 'validaRegistro',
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
                    $('#div-reg').slideUp(300);
                    $('#con-registro').slideDown(300);
                    $('#btn-registro').hide();
                    $('#btn-return').show();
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
            url: 'GetLocalidades',
            data: {pro: pro},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                $("#reg-ciu").append('<option value=' + '' + '>' + 'Selecciones una opción' + '</option>');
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