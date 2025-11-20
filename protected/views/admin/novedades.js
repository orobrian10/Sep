window.onload = function () {

    $('#frm-nov').click(function(){hideAllErrors()});

    $('#btn-nov').click(function () {
        form = $('#frm-nov').serialize();
        $('#btn-nov').attr('disabled');
        $.ajax({
            url: '/AjaxValidaNovedad',
            data: form,
            type: 'post',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    $('#btn-nov').removeAttr('disabled');
                    hideAllErrors();
                    k = Object.keys(data.info)[0];
                    showError("#" + k, data.info[k]);
                } else {
                    location.reload();
                }
            }
        });
    });

};