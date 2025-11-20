window.onload = function () {

    $('#btn-bus-tur').click(function () {
        $('#frm-bus-tur').submit();
    });

    $('#pac').autocomplete({
        minLength: 4,
        maxResults: 10,
        source: function (request, response) {
            $.ajax({
                url: "/AjaxSugerirUsuarios",
                data: {q: request.term, jui: 0},
                dataType: 'json',
                type: 'get',
                success: function (data) {
                    response(data);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    if(xhr.status == 403){
                        alert('Su sesión ha expirado, inicie sesión nuevamente.')
                    }
                }
            });
        },
        select: function (event, ui) {
            $('#dni').val(ui.item.dni);
        },
        change: function (event, ui) {
            if (ui.item == null) {
                $('#pac').val('');
                $('#dni').val('');
            }
        }
    });

    $('#fde').datepicker();
    $('#fha').datepicker();

    $('#tbl-turnos').dataTable({
        dom: 'Bfrtip',
        pageLength: 50,
        buttons: [
            {
                extend: 'pdfHtml5',
                orientation: 'portrait',
                pageSize: 'A4',
                exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6]
                },
                customize: function (doc) {
                    doc.defaultStyle.fontSize = 10;
                    doc.content[0].text = 'Turnos: ' + $( "#med option:selected" ).text();
                    doc.content[1].table.widths = ['16.6%', '10%', '23%', '16.6%', '16.6%', '16.6%'];
                }
            }
        ]
    });

    $('[tag=btn-cancelaTurno]').click(function (e) {
        var r = confirm("¿Esta seguro que desea cancelar el turno de " + $(this).attr('nom') + " ?");
        if (r == true) {
            $.ajax({
                url: '/CancelarTurno',
                data: {cod: $(this).attr('cod')},
                type: 'post',
                dataType: 'json',
                success: function (data) {
                    location.reload();
                }
            });
        }
        e.preventDefault();
    });


};