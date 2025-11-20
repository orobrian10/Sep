window.onload = function () {
    var table = $('#tabla-socios').dataTable({
        "pageLength": 25,
        "processing": true,
        "serverSide": true,
        "order": [[ 5, "desc" ]],
        "ajax": {
            "url": "GetTablaSocios",
            "data": function ( d ) {
                d.loadTbl = 1;
                d.doc_tipo = $('#filtro-doc-tipo').val();
                d.doc_nro = $('#filtro-doc-nro').val();
                d.tipo_pago = $('#filtro-pago').val();
                d.estado = $('#filtro-estado').val();
                d.fecha_desde = $('#filtro-fecha-desde').val();
                d.fecha_hasta = $('#filtro-fecha-hasta').val();
            },
            "type": "POST"
        },
        "columnDefs": [
            { "orderable": false, "targets": 8 }
        ],
        "language": {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }
        }
    });

    $('#filtro-doc-tipo, #filtro-doc-nro, #filtro-pago, #filtro-estado, #filtro-fecha-desde, #filtro-fecha-hasta').on('change keyup', function() {
        table.api().ajax.reload();
    });

    $('body').delegate('.btn-detalle', 'click', function (e) {
        var id = $(this).data('id');
        $('#mdl-detalle-socio').modal('show');
        $('#modal-body-detalle').html('<div class="text-center"><i class="fa fa-spinner fa-spin fa-3x"></i></div>');

        $.ajax({
            url: 'GetSocioDetalle',
            data: {id: id},
            type: 'POST',
            success: function(data) {
                $('#modal-body-detalle').html(data);
            },
            error: function() {
                $('#modal-body-detalle').html('<div class="alert alert-danger">Error al cargar los detalles.</div>');
            }
        });
    });
};
