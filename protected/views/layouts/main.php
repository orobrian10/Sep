<?php /* @var $this Controller */ ?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="description" content="">
    <meta content="yes" name="apple-mobile-web-app-capable"/>
    <meta name="viewport" content="minimum-scale=1.0, width=device-width, maximum-scale=1, user-scalable=no"/>

    <?php
    $action = Yii::app()->controller;
    $name = $action->id;
    if ($name == 'site'): ?>



    <link href='http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,800' rel='stylesheet'
          type='text/css'>

    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/jquery-ui.min.css">

    <link href="<?php echo Yii::app()->request->baseUrl; ?>/css/dataTables.bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="<?php echo Yii::app()->request->baseUrl; ?>/css/buttons.dataTables.min.css">

    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/flexslider.css">
    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/animations.css">
    <link rel="stylesheet" type="text/css"
          href="<?php echo Yii::app()->request->baseUrl; ?>/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/jquery.flickr.css">
    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/prettyPhoto.css">

    <link rel="stylesheet" type="text/css"
          href="<?php echo Yii::app()->request->baseUrl; ?>/css/fullcalendarmin.css">
    <link rel="stylesheet" type="text/css"
          href="<?php echo Yii::app()->request->baseUrl; ?>/css/fullcalendarprint.css"
          media="print">

    <link rel="stylesheet" href="<?php echo Yii::app()->request->baseUrl; ?>/css/main.css">


        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/modernizr-2.6.2-respond-1.1.0.min.js"></script>

    <?php else: ?>


        <link href="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/datatables/media/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>



    <link rel="stylesheet" type="text/css" href="<?php echo Yii::app()->request->baseUrl; ?>/css/jquery-ui.min.css">



        <!-- Custom CSS -->
    <link href="<?php echo Yii::app()->request->baseUrl; ?>/assetsAdmin/css/style.css" rel="stylesheet" type="text/css">

    <link href="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/fullcalendar/dist/fullcalendar.css" rel="stylesheet" type="text/css"/>


    <?php endif; ?>

    <title><?php echo CHtml::encode($this->pageTitle); ?></title>
</head>

<body>

<?php if ($name == 'hce'): ?>
    <!-- Preloader-->
    <div class="preloader-it">
        <div class="la-anim-1"></div>
    </div>
    <!-- /Preloader -->
    <div class="wrapper theme-2-active navbar-top-light horizontal-nav" style="padding-top: 0px;">

        <div class="page-wrapper" style="padding-bottom: 0px;padding-top: 0px;min-height: 620px">

            <?php echo $content; ?>

        </div>


    </div>
<?php endif; ?>
<?php if ($name == 'site'): ?>
<div class="offsetWrap">

    <div class="offsetMaker">

        <?php echo $content; ?>

    </div><!-- page -->
    <?php endif; ?>

    <?php if ($name == 'admin'): ?>

        <!-- Preloader-->
        <div class="preloader-it">
            <div class="la-anim-1"></div>
        </div>
        <!-- /Preloader -->
        <div class="wrapper theme-2-active navbar-top-light horizontal-nav">

            <div class="page-wrapper" style="min-height: 620px">

            <?php echo $content; ?>

            </div>

<footer class="footer pl-30 pr-30">
				<div class="container">
					<div class="row">
						<div class="col-sm-6">
							<p>SoftTurn v2.0 - Desarrollado por Brian Oroño</p>
						</div>
						<div class="col-sm-6 text-right">
							
							<a href="#"><i class="fa fa-whatsapp"></i></a><p> (341)-6762400</p>
													</div>
					</div>
				</div>
			</footer>


        </div>


    <?php endif; ?>

    <?php if ($name == 'site'): ?>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/jquery.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/jquery-ui.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/bootstrap.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/css3-animate-it.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/jquery.flexslider-min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/jquery.sticky.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/jquery.waitforimages.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/jflickrfeed.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/lib/jquery.prettyPhoto.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/app/main.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/moment.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/jquery.dataTables.min.js"></script>


        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/fullcalendar.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/locale-all.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/dataTables.buttons.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/pdfmake.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/vfs_fonts.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/buttons.html5.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/function.js"></script>

    <?php endif; ?>

    <?php if ($name == 'admin'): ?>

        <!-- jQuery -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/jquery/dist/jquery.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/jquery-ui.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/function.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

        <!-- Data table JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.flash.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>


        <!-- Slimscroll JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/assetsAdmin/js/jquery.slimscroll.js"></script>

        <!-- Init JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/assetsAdmin/js/init.js"></script>


        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/moment.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/fullcalendar/dist/lang-all.js"></script>

    <?php endif; ?>

 <?php if ($name == 'hce'): ?>

        <!-- jQuery -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/jquery/dist/jquery.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/jquery-ui.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/function.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

        <!-- Data table JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/dataTables.buttons.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.flash.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>


        <!-- Slimscroll JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/assetsAdmin/js/jquery.slimscroll.js"></script>

        <!-- Init JavaScript -->
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/assetsAdmin/js/init.js"></script>


        <script src="<?php echo Yii::app()->request->baseUrl; ?>/js/moment.min.js"></script>

        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
        <script src="<?php echo Yii::app()->request->baseUrl; ?>/vendors/bower_components/fullcalendar/dist/lang-all.js"></script>

    <?php endif; ?>

    <script>
        $.extend(true, $.fn.dataTable.defaults, {
            sPaginationType: "full_numbers",
            language: {
                decimal: ",",
                thousands: ".",
                emptyTable: "No hay datos para mostrar.",
                info: "_START_-_END_ de _TOTAL_",
                infoEmpty: " ",
                infoFiltered: "(filtrado sobre _MAX_)",
                infoPostFix: "",
                lengthMenu: "_MENU_ por página",
                loadingRecords: "Cargando...",
                processing: "Procesando...",
                search: "Buscar:",
                zeroRecords: "No hay registros coincidentes encontrados.",
                paginate: {
                    first: "<<",
                    last: ">>",
                    next: ">",
                    previous: "<"
                },
                aria: {
                    sortAscending: ": orden ascendente",
                    sortDescending: ": orden descendente"
                }
            },
            // Esto se ejecuta siempre que se dibuja una dataTable
            // y evita que se creen dos header cuando se activa el scroll
            drawCallback: function () {
                //Si la tabla tiene un atributo nofix no se aplica la corrección
                if (typeof $('.dataTables_scrollBody thead').parent().attr('nofix') === 'undefined') {
                    $('.dataTables_scrollBody thead tr').eq(0).css({display: 'none'});
                } else {
                    $('.dataTables_scrollBody thead').eq(0).css({display: 'contents'});
                }


            }
        });

        $.datepicker.regional['es'] = {
            closeText: 'Cerrar',
            prevText: '<Ant',
            nextText: 'Sig>',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Juv', 'Vie', 'Sáb'],
            dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
            weekHeader: 'Sm',
            dateFormat: 'dd/mm/yy',
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        };
        $.datepicker.setDefaults($.datepicker.regional['es']);

        $.widget.bridge('uibutton', $.ui.button);
    </script>

</body>
</html>

