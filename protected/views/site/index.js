window.onload = function () {

    $('input').click(function () {
        hideAllErrors();
    });

    $('input').bind('keypress', function (e) {
        if (e.keyCode == 13) {
            $('#btn-aceptar').trigger('click');
        }
    });

    $('#btn-aceptar').click(function () {
        form = $('#frm-log').serialize();
        $.ajax({
            url: 'AjaxValidaLogin',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    $('#frm-log').submit();
                }
            }
        });
        return false;
    });


    $('input').click(function () {
        hideAllErrors();
    });

};