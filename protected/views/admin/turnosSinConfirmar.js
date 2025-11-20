window.onload = function () {

    $('#tbl-reg').dataTable();

    $('[tag=lnk-eliminar]').click(function () {
        nom = $(this).attr('nom').trim();
        txt = confirm('¿Esta seguro que desea eliminar el usuario ' + nom + ' ?');
        if (txt == true) {
            $.ajax({
                url: '/eliminarUsuario',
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