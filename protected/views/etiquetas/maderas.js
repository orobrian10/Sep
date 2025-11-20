$(function () {

    $('#Sub_Mad').change(function () {
        val = $(this).val();
        getSubcategorias(val);
    });

    function getSubcategorias(Id_Sma) {
        $("#Ssc_Mad").html('');
        $("#Ssc_Mad").append('<option value="">Seleccione una opción</option>');
        $.ajax({
            url: '../maderas/GetSubSubcategorias',
            data: {Id_Sma: Id_Sma},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data) {
                    for (var i = 0; i < data.length; i++) {
                        $("#Ssc_Mad").append('<option value=' + data[i].Id_Ssm + '>' + data[i].Nom_Ssm + '</option>');
                    }
                }
            }
        })
    }

    $('#btn-aum').click(function () {
        var Subcategoria = $('#Sub_Mad').val();
        var Subsubcategoria = $('#Ssc_Mad').val();

        hideAllErrors();

        if (!Subcategoria) {
            showError('#Sub_Mad', 'Seleccione una categoría');
            return false;
        }

        $('#frm-imp').submit();

    });


});