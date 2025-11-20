window.onload = function () {

    $('#tbl-obs').dataTable({
        ordering: false,
    });

    $('#frm-obs').click(function () {
        hideAllErrors()
    });

    $('#frm-pla').click(function () {
        hideAllErrors()
    });

    $('#btn-obs').click(function () {
        hideAllErrors()
        if ($('#nom').val() != '') {
            $('#btn-obs').attr('disabled');
            $('#frm-obs').submit();
        } else {
            showError('#nom', 'Debe ingresar un valor');
        }
    });

    $('#btn-pla').click(function () {
        hideAllErrors()
        if ($('#obspla').val() != '') {
            if ($('#nompla').val() != '') {
                $('#btn-pla').attr('disabled');
                $('#frm-pla').submit();
            } else {
                showError('#nompla', 'Debe ingresar un nombre');
                return false;
            }
        } else {
            showError('#obspla', 'Debe seleccionar una obra social');
            return false;
        }
    });

    $('body').delegate('[tag=lnk-eliminar]', 'click', function (e) {
        nom = $(this).attr('nom').trim();
        txt = confirm('¿Esta seguro que desea eliminar la obra social ' + nom + ' ?');
        if (txt == true) {
            $.ajax({
                url: '/AnularObraSocial',
                data: {id: $(this).attr('id')},
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    location.reload();
                }
            });
        }
        e.preventDefault();
    });


    /*  $('[tag=lnk-eliminar]').click(function () {
          alert('a');*/
    /*
    */
    /* });*/

};