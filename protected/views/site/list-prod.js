$(function () {
    $('[name=inicio]').addClass('active');


    $('#tbl-prod').DataTable({
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'pdfHtml5',
                orientation: 'landscape',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                },
                customize: function (doc) {
                    doc.content[1].table.widths =
                        Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                }
            }
        ],
    });

    $('.dt-button').addClass('btn btn-success');
    $('#tbl-prod_length').css('width', '15%');
    $('#tbl-prod_length').css('float', 'left');
    $('div.dt-buttons').css('width', '30%');
    $('div.dt-buttons').css('float', 'left');

    $('#Cod_Mue').autocomplete({
        minLength: 2,
        source: function (request, response) {
            $.ajax({
                url: "AjaxSugerirCodigos",
                data: {q: request.term, jui: 0},
                dataType: 'json',
                type: 'get',
                success: function (data) {
                    response(data);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if (xhr.status == 403) {
                        alert('Su sesiÃ³n ha expirado, inicie sesiÃ³n nuevamente.')
                    }
                }
            });
        },
        select: function (event, ui) {
            $('#Cod_Mue').val(ui.item.cod);
            $('#Nom_Mue').val(ui.item.nom);
            $('#Id_Mue').val(ui.item.id);
        },
        change: function (event, ui) {
            if (ui.item == null) {
                $('#Cod_Mue').val('');
                $('#Nom_Mue').val('');
                $('#Id_Mue').val('');
            }
        }
    });

    $('#Nom_Mue').autocomplete({
        minLength: 2,
        source: function (request, response) {
            $.ajax({
                url: "AjaxSugerirNombres",
                data: {q: request.term, jui: 0},
                dataType: 'json',
                type: 'get',
                success: function (data) {
                    response(data);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if (xhr.status == 403) {
                        alert('Su sesiÃ³n ha expirado, inicie sesiÃ³n nuevamente.')
                    }
                }
            });
        },
        select: function (event, ui) {
            $('#Cod_Mue').val(ui.item.cod);
            $('#Id_Mue').val(ui.item.id);
            $('#Id_Prov').val('');
            $('#Pro_Mue').val('');
        },
        change: function (event, ui) {
            if (ui.item == null) {
                $('#Cod_Mue').val('');
                $('#Id_Mue').val('');
                $('#Id_Prov').val('');
            }
        }
    });

    $('#Pro_Mue').autocomplete({
        minLength: 2,
        source: function (request, response) {
            $.ajax({
                url: "AjaxSugerirProveedores",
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
            $('#Id_Prov').val(ui.item.id);
            $('#Nom_Mue').val('');
            $('#Cod_Mue').val('');
            $('#Id_Mue').val('');
        },
        change: function (event, ui) {
            if (ui.item == null) {
                $('#Cod_Mue').val('');
                $('#Nom_Mue').val('');
                $('#Id_Mue').val('');
            }
        }
    });

    $('[tag=lnk-img]').click(function () {
        lnk = $(this).attr('lnk');
        nom = $(this).attr('nom');
        nro = $(this).attr('nro');
        $('.modal-title').html(nom + ' - Imágen: ' + nro);
        $('#img-mod').attr('src', lnk);
        $('#myModal').modal();
    });

    $('[tag=lnk-del]').click(function () {
        Id_Mue = $(this).attr('nroId');
        nom = $(this).attr('nom');
        if (window.confirm("¿Desea eliminar el producto " + nom + "?")) {
            $.ajax({
                url: 'EliminarProducto',
                data: {Id_Mue: Id_Mue},
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    if (data) {
                        location.reload();
                    }
                }
            })
        }
    });

    $('#btn-search').click(function () {
        $('#frm-search').submit();
    });

});