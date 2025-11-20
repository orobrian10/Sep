window.onload = function () {
    
    $('#btn-upd').click(function () {
        $(this).attr('disabled', true);
        form = $('#frm-reg').serialize();
        $.ajax({
            url: '/ModificarUsuario',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-upd').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#reg-" + k, data.info[k]);
                } else {
                    $('#mdl-reg').modal('hide');
                    var table = $('#tbl-reg').DataTable();
                    table.ajax.reload(null, false);
                    $('#btn-upd').removeAttr('disabled');
                    //location.reload();
                }
            }
        });
    });
    
    $('input').click(function(){
        hideAllErrors();
    });

    /*$('[tag=lnk-upd]').click(function () {*/
    $('body').delegate('[tag=lnk-upd]', 'click', function (e) {
        id = $(this).attr('id');
        nom = $(this).attr('nom');
        ape = $(this).attr('ape');
        eml = $(this).attr('eml');
        tel = $(this).attr('tel');
        cel = $(this).attr('cel');
        pro = $(this).attr('pro');
        loc = $(this).attr('loc');
        dir = $(this).attr('dir');
        $('#reg-id').val(id);
        $('#reg-nom').val(nom);
        $('#reg-ape').val(ape);
        $('#reg-eml').val(eml);
        $('#reg-cem').val(eml);
        $('#reg-tel').val(tel);
        $('#reg-cel').val(cel);
        $('#reg-pro').val(pro);
        $('#reg-loc').val(loc);
        $('#reg-dir').val(dir);
        $('#mdl-reg').modal();
    });

    table = $('#tbl-reg').dataTable({
        pageLength: 25,
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "GetTablaUsuariosRegistrados",
            "data": {loadTbl: 1},
            "type": "POST",
        }
    });

    $('body').delegate('[tag=lnk-eliminar]', 'click', function (e) {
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