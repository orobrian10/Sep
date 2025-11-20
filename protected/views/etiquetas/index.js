$(function () {

    $('#Sca_Mue').change(function () {
        val = $(this).val();
        getSubSubcategorias(val);
    });

    function getSubSubcategorias(Sca_Ssc) {
        $("#Ssc_Mue").html('');
        $("#Ssc_Mue").append('<option value="">Seleccione una opción</option>');
        $.ajax({
            url: '../site/GetSubSubcategorias',
            data: {Sca_Ssc: Sca_Ssc},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data) {
                    for (var i = 0; i < data.length; i++) {
                        $("#Ssc_Mue").append('<option value=' + data[i].Id_Ssc + '>' + data[i].Nom_Ssc + '</option>');
                    }
                }
            }
        })
    }

    $('#Cat_Mue').change(function () {
        $("#Sca_Mue").html('');
        $("#Ssc_Mue").html('');
        val = $(this).val();
        if (!$('#Id_Mue').val()) {
            getSubcategorias(val);
        }
    });

    function getSubcategorias(Id_Cat) {
        $("#Sca_Mue").html('');
        $("#Ssc_Mue").html('');
        $("#Sca_Mue").append('<option value="">Seleccione una opción</option>');
        $("#Ssc_Mue").append('<option value="">Seleccione una opción</option>');
        $.ajax({
            url: '../site/GetSubcategorias',
            data: {Id_Cat: Id_Cat},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data) {
                    for (var i = 0; i < data.length; i++) {
                        $("#Sca_Mue").append('<option value=' + data[i].Id_Sub + '>' + data[i].Nom_Sub + '</option>');
                    }
                }
            }
        })
    }

    $('#btn-aum').click(function () {
        var Categoria = $('#Cat_Mue').val();
        var Subcategoria = $('#Sca_Mue').val();
        var Subsubcategoria = $('#Ssc_Mue').val();

        hideAllErrors();

        if (!Categoria) {
            showError('#Cat_Mue', 'Seleccione una categoría');
            return false;
        }

        $('#frm-imp').submit();
    });


});