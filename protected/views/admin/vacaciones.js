window.onload = function () {

    /*  $('#fde').datepicker();
      $('#fha').datepicker();
  */
    $("#fde").datepicker(
        {
            minDate: new Date(),
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function (selectedDate) {
                $("#fha").datepicker("option", "minDate", selectedDate);
            }
        });

    $("#fha").datepicker(
        {
            minDate: new Date(),
            changeMonth: true,
            numberOfMonths: 1,
            onClose: function (selectedDate) {
                $("#fde").datepicker("option", "maxDate", selectedDate);
            }
        });

    $('#frm-vac').click(function () {
        hideAllErrors()
    });

    $('#btn-vac').click(function () {
        hideAllErrors()
        if ($('#med').val() != '') {
            if ($('#fde').val() == '') {
                showError('#fde', 'Complete fecha desde');
                return false;
            }
            if ($('#fha').val() == '') {
                showError('#fha', 'Complete fecha hasta');
                return false;
            }
            $('#btn-vac').attr('disabled');
            $('#frm-vac').submit();
        } else {
            showError('#med', 'Debe seleccionar un profesional');
        }
    });

    $('body').delegate('[tag=lnk-eliminar]', 'click', function (e) {
        nom = $(this).attr('nom').trim();
        txt = confirm('¿Esta seguro que desea anular las vacaciones del profesional: ' + nom + ' ?');
        if (txt == true) {
            $.ajax({
                url: '/AnularVacaciones',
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

};