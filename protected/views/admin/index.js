window.onload = function () {



    /*    $.ajax({
            url: 'turnosProgramados',
            date: {q: 1},
            type: 'post',
            dataType: 'json',
            success: function (data) {
                console.log(data);
            }
        });

        $('#calendar').fullCalendar({F
            header: {
                left: 'prev,next',
                center: 'title',
                right: ''
            },
            //Random default events
            events: [
                {
                    title: 'Brian Oroño',
                    start: '2017-08-14T22:45',
                    backgroundColor: "#f56954", //red
                    borderColor: "#f56954" //red
                },
            ],
            timeFormat: 'H(:mm)'
        });*/
    var date = new Date();
    var hoy = moment(date).format('YYYY-MM-DD');

    $('#calendar').fullCalendar({
        lang: 'es',
        hiddenDays: [0, 7],
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'month,agendaWeek,agendaDay'
        },
        slotDuration: '00:30:00',
        defaultTimedEventDuration: '00:30:00',
        eventLimit: true, // for all non-agenda views
        eventLimitText: "Turnos",
        views: {
            month: {
                eventLimit: 5
            }
        },
        events: function (start, end, timezone, callback) {
            $.ajax({
                url: '/turnosProgramados',
                data: {
                    fde: hoy,//start.format(),
                    fha: end.format()
                },
                type: 'post',
                dataType: 'json',
                success: function (doc) {
                    var events = [];
                    $.each(doc, function (key, value) {
                        events.push({
                            title: value.usu,
                            start: value.fec + 'T' + value.hor,
                            backgroundColor: value.col,
                            med: value.med,
                            esp: value.esp,
                            hor: value.hor,
                            fec: value.fec,
                        });
                    });
                    callback(events);
                    $('.fc-event-container').css('cursor', 'pointer');
                    $('.fc-event-container').attr('title', 'Click para más info');
                }
            });
        },
        eventClick: function (event, jsEvent, view) {
            $('#txt-pac').html(event.title);
            $('#txt-pro').html(event.med);
            $('#txt-esp').html(event.esp);
            $('#txt-hor').html(event.hor);
            $('#txt-fec').html(event.fec);
            $('#mdl-tur').modal();
            /*$('#modalTitle').html(event.title);
            $('#modalBody').html(event.description);
            $('#eventUrl').attr('href',event.url);*/
        },
        timeFormat: 'H:mm',
    });

    /*    function formatDate(date) {
            var d = new Date(date),
                month = '' + (d.getMonth() + 1),
                day = '' + d.getDate(),
                year = d.getFullYear();

            if (month.length < 2) month = '0' + month;
            if (day.length < 2) day = '0' + day;

            return [day, month, year].join('/');
        }*/

    /*$('#mdl-tur').modal();*/

};