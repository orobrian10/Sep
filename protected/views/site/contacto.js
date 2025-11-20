window.onload = function () {

    $('input').click(function () {
        hideAllErrors();
    });

    $('#btn-mensaje').click(function () {
        if ($('#nom').val().trim() == '') {
            showError('#nom', 'Debe ingresar su nombre');
            return false;
        }
        if ($('#ape').val().trim() == '') {
            showError('#ape', 'Debe ingresar su apellido');
            return false;
        }
        if($('#dni').val().trim() == ''){
            showError('#dni','Debe ingresar su número documento');
            return false;
        }
        if($('#cel').val().trim() == ''){
            showError('#cel','Debe ingresar su número de celular');
            return false;
        }
        if($('#eml').val().trim() == ''){
            showError('#eml','Debe ingresar su email');
            return false;
        }
        if($('#asu').val().trim() == ''){
            showError('#asu','Debe ingresar un asunto');
            return false;
        }
        if($('#men').val().trim() == ''){
            showError('#men','Debe ingresar un mensaje');
            return false;
        }
        form = $('#frm-con').serialize();
        $('#btn-mensaje').attr('disabled', 'disabled');
        $.ajax({
            url: 'AjaxEnviarContacto',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data) {
                    $('#div-contacto').slideUp(300);
                    $('#contacto-correcto').slideDown(300);
                    $('#btn-mensaje').hide();
                } else {
                    $('#btn-mensaje').removeAttr('disabled');
                }
            }
        });
    })

};