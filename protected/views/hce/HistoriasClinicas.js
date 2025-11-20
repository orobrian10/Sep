window.onload = function () {

    $('input').click(function(){
        hideAllErrors();
    });

    table = $('#tbl-hce').dataTable({
        pageLength: 25,
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "GetTablaHce",
            "data": {loadTbl: 1},
            "type": "POST",
        }
    });

};