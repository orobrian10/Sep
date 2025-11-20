// Realiza el submit cuando se presiona enter en cualquier input de la pantalla
function enterSubmit(btn) {
    $(":input").on("keypress", function (e) {
        if (e.which == 13)
            $('#' + btn).trigger('click');
    });
}

function showError(input, texto) {
    $(input).parents('.form-group').addClass('has-error has-feedback');
//    if ($(input).is('input')) { //Solo mostramos el iconito en los inputs. Para los otros controles no queda bien
//        $(input).after("<span class='form-control-feedback fa fa-close fa-lg'></span>");
//    }
    if ($(input).parents('.input-group').length == 1) {
        $('span.form-control-feedback').hide();
    }

    if ($('.input-group-addon').length == 1) {
        $('span.form-control-feedback').hide();
    }

    $(input).tooltip({title: texto, trigger: "manual", placement: "bottom"});
    $(input).tooltip("show");
}

function hideError(input) {
    $(input).parents('.form-group').removeClass('has-error has-feedback');
    $('.form-control-feedback').remove();
    $(input).tooltip("destroy");
}

function hideAllErrors() {
    $('.form-group').removeClass('has-error has-feedback');
    $('.form-control').tooltip('destroy');
    $('.form-control-feedback').remove();
}

$('.js-decimal').bind('keydown keypress keyup paste input', function () {
    while (($(this).val().split(".").length - 1) > 1) {
        $(this).val($(this).val().slice(0, -1));
        if (($(this).val().split(".").length - 1) > 1) {
            continue;
        } else {
            return false;
        }
    }
    $(this).val($(this).val().replace(/[^0-9.]/g, ''));
    var int_num_allow = 7;
    var float_num_allow = 3;
    var iof = $(this).val().indexOf(".");
    if (iof != -1) {
        if ($(this).val().substring(0, iof).length > int_num_allow) {
            $(this).val('');
        }
        $(this).val($(this).val().substring(0, iof + float_num_allow + 1));
    } else {
        $(this).val($(this).val().substring(0, int_num_allow));
    }
    return true;
});

$('.js-entero').bind('keydown keypress keyup paste input', function () {
    $(this).val($(this).val().replace(/[^0-9]/g, ''));
    var int_num_allow = 15;
    var float_num_allow = 3;
    var iof = $(this).val().indexOf(".");
    if (iof != -1) {
        if ($(this).val().substring(0, iof).length > int_num_allow) {
            $(this).val('');
        }
        $(this).val($(this).val().substring(0, iof + float_num_allow + 1));
    } else {
        $(this).val($(this).val().substring(0, int_num_allow));
    }
    return true;
});

$('.js-hora').bind('keydown keypress keyup paste input', function () {
    $(this).val($(this).val().replace(/[^0-9:]/g, ''));
});

$('.js-mayusculas').bind('keyup', function (e) {
    $(this).val($(this).val().toUpperCase());
});
