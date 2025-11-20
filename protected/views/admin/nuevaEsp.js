window.onload = function () {

    $('#frm-esp').click(function () {
        hideAllErrors()
    });

    $('#btn-esp').click(function () {
        form = $('#frm-esp').serialize();
        $('#btn-esp').attr('disabled');
        esp = $('#nom').val().trim();
        $.ajax({
            url: '/ValidaEspecialidad',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-esp').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    $('#txt-esp').html('<strong>' + esp + '</strong>');
                    $('#esp-agregada').slideDown(300);
                    $('input').val('');
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                }
            }
        });
    });

    /*$('[tag=lnk-eliminar]').click(function () {
        nom = $(this).attr('nom').trim();
        txt = confirm('¿Esta seguro que desea eliminar el profesional ' + nom + ' ?');
        if (txt == true) {
            $.ajax({
                url: 'eliminarProfesional',
                data: {id: $(this).attr('id')},
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    location.reload();
                }
            });
        }
    });*/

};