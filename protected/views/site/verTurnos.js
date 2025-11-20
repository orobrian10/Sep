window.onload = function () {

    $('[tag=delTur]').click(function (e) {
        dni = $(this).attr('dni');
        cod = $(this).attr('cod');
        nomUsu = $(this).attr('nomUsu');
        apeUsu = $(this).attr('apeUsu');
        fecTur = $(this).attr('fecTur');
        horTur = $(this).attr('horTur');
        nomEsp = $(this).attr('nomEsp');
        nomMed = $(this).attr('nomMed');
        var txt = confirm('Señor/a ' + nomUsu + ' ' + apeUsu + ' esta seguro que desea cancelar el turno del día ' + fecTur + ' a las' + horTur + 'hs., especialidad: ' + nomEsp + ' con el profesional ' + nomMed);
        if (txt == true) {
            cancelarTurno(cod);
        }
        e.preventDefault();
    });

    function cancelarTurno(cod) {
        $.ajax({
            url: 'CancelarTurno',
            data: {cod: cod},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                alert('El turno fue cancelado.');
                location.reload();
            }
        });
    }

};