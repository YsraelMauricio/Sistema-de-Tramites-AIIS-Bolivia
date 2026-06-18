
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="/aiis/web/theme/plugins/images/favicon.png">
    <title>  AIIS </title>
    
    <!-- Bootstrap Core CSS -->
    <link href="/aiis/web/theme/plantilla/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/aiis/web/theme/plugins/bower_components/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <!-- Menu CSS -->
    <link href="/aiis/web/theme/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.css" rel="stylesheet">
    <!-- wysihtml5 CSS -->
    <link rel="stylesheet" href="/aiis/web/theme/plugins/bower_components/html5-editor/bootstrap-wysihtml5.css" />
    <link rel="stylesheet" href="/aiis/web/theme/plugins/bower_components/x-editable/dist/inputs-ext/wysihtml5/bootstrap-wysihtml5-0.0.2/wysiwyg-color.css" />
    <!-- toast CSS -->
    <link href="/aiis/web/theme/plugins/bower_components/toast-master/css/jquery.toast.css" rel="stylesheet">
    <!-- morris CSS -->
       <!-- chartist CSS -->
    <link href="/aiis/web/theme/plugins/bower_components/chartist-js/dist/chartist.min.css" rel="stylesheet">
    <link href="/aiis/web/theme/plugins/bower_components/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css" rel="stylesheet">
    <!-- Calendar CSS -->
    <link href="/aiis/web/theme/plugins/bower_components/calendar/dist/fullcalendar.css" rel="stylesheet" />
    <!-- animation CSS -->
    <link href="/aiis/web/theme/plantilla/css/animate.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/aiis/web/theme/plantilla/css/style.css" rel="stylesheet">
    <!-- color CSS -->
    <link href="/aiis/web/theme/plantilla/css/colors/megna-dark.css" id="theme" rel="stylesheet">
    <!-- Page plugins css -->
    <link href="/aiis/web/theme/plugins/bower_components/clockpicker/dist/jquery-clockpicker.min.css" rel="stylesheet">
    <!-- Color picker plugins css -->
    <link href="/aiis/web/theme/plugins/bower_components/jquery-asColorPicker-master/css/asColorPicker.css" rel="stylesheet">
    <!-- Date picker plugins css -->
    <link href="/aiis/web/theme/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
    <!-- Daterange picker plugins css -->
    <link href="/aiis/web/theme/plugins/bower_components/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
    <link href="/aiis/web/theme/plugins/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->


    <style>
        .dt-buttons a:nth-child(1){
            background-color: black;
        }
        .dt-buttons a:nth-child(2){
            background-color: black;
        }
        .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background-color: black !important;
        }
    </style>

</head>

<body class="fix-header">
    <!-- ============================================================== -->
    <!-- Preloader -->
    <!-- ============================================================== -->
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
        </svg>
    </div>
    <!-- ============================================================== -->
    <!-- Wrapper -->
    <!-- ============================================================== -->
    <div id="wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <nav class="navbar navbar-default navbar-static-top m-b-0">
            <div class="navbar-header">
                <div class="top-left-part">
                    <!-- Logo -->
                    <a class="logo" href="/aiis/web/">
                        <!-- Logo icon image, you can use font-icon also --><b>
                        <!--This is dark logo icon-->
                        <img src="/aiis/web/theme/plugins/images/admin-logo-dark.png" alt="home" class="dark-logo" />
                        <!--This is light logo icon-->
                        <img src="/aiis/web/theme/plugins/images/admin-logo-dark.png" alt="home" class="light-logo" />
                     </b>
                        <!-- Logo text image you can use text also --><span class="hidden-xs">
                        <!--This is dark logo text-->
                        <img src="/aiis/web/theme/plugins/images/admin-text-dark.png" alt="home" class="dark-logo" />
                        <!--This is light logo text-->
                        <img src="/aiis/web/theme/plugins/images/admin-text-dark.png" alt="home" class="light-logo" />
                     </span> </a>
                </div>
                <!-- /Logo -->
                <!-- Search input and Toggle icon -->
                <ul class="nav navbar-top-links navbar-left">
                    <li><a href="javascript:void(0)" class="open-close waves-effect waves-light"><i class="ti-menu"></i></a></li>
                    <!-- .Megamenu -->
                    <!-- /.Megamenu -->
                </ul>
                <ul class="nav navbar-top-links navbar-right pull-right">
                    <li class="dropdown">
                        <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#"> <img src="/aiis/web/foto/1669854153.jpeg" alt="user-img" width="36" class="img-circle"><b class="hidden-xs">ADMIN</b><span class="caret"></span> </a>
                        <ul class="dropdown-menu dropdown-user animated flipInY">
                            <li>
                                <div class="dw-user-box">
                                    <div class="u-img"><img src="/aiis/web/foto/1669854153.jpeg" alt="user" /></div>
                                    <div class="u-text">
                                        <h4> ADMIN</h4>
                                        <p class="text-muted">ADMIN@gmail.com</p>
                                                                                    <a href="/aiis/web/usuario/20/edit" class="btn btn-rounded btn-danger btn-sm">editar Perfil</a>
                                        
                                    </div>
                                </div>
                            </li>
                            <li role="separator" class="divider"></li>
                            <li><a href="/aiis/web/usuario/20/show"><i class="ti-user"></i> Mi Perfil</a></li>
                            <li role="separator" class="divider"></li>
                            <li><a href="/aiis/web/logout"><i class="fa fa-power-off"></i> Salir</a></li>
                        </ul>
                        <!-- /.dropdown-user -->
                    </li>
                    <!-- /.dropdown -->
                </ul>
            </div>
        </nav>
        <!-- End Top Navigation -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav slimscrollsidebar">
                <div class="sidebar-head">
                    <h3><span class="fa-fw open-close"><i class="ti-close ti-menu"></i></span> <span class="hide-menu">Navigation</span></h3> </div>
                <ul class="nav" id="side-menu">
                    <li class="user-pro">
                        <a href="#" class="waves-effect"><img src="/aiis/web/foto/1669854153.jpeg" alt="1669854153.jpeg" class="img-circle"> <span class="hide-menu"> ADMIN ADMIN</span>
                        </a>

                    </li>

                                        <li> <a href="index.html" class="waves-effect"><i class="mdi mdi-account-settings-variant fa-fw" data-icon="v"></i> <span class="hide-menu"> Administración <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                                                            <li> <a href="/aiis/web/usuario/"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Usuarios Sistema</span></a> </li>
                                <li> <a href="/aiis/web/usuario/new"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Nuevo Personal</span></a> </li>
                            
                                                            <li> <a href="/aiis/web/usuario/newcliente"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Nuevo Cliente</span></a> </li>
                                <li> <a href="/aiis/web/tipoempresa/"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Nueva Empresa</span></a> </li>
                            
                                                            <li> <a href="/aiis/web/tramite/"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Tipo Tramite</span></a> </li>
                                                    </ul>
                    </li>
                    

                    <li> <a href="index.html" class="waves-effect"><i class="mdi mdi-av-timer fa-fw" data-icon="v"></i> <span class="hide-menu"> Tramites <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                                                            <li> <a href="/aiis/web/solicitud/"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Solicitud</span></a> </li>
                            
                                                            <li> <a href="/aiis/web/trabajo/"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Asignación Tramitador</span></a> </li>
                                                                                        <li> <a href="/aiis/web/sustitucion/"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Sustituciones</span></a> </li>
                                <li> <a href="/aiis/web/trabajo/trabajos"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Tramites a Concluir</span></a> </li>
                                <li> <a href="/aiis/web/material/"><i class=" fa-fw">Ꚛ</i><span class="hide-menu">Tramites Concluidos</span></a> </li>
                                                    </ul>
                    </li>

                </ul>

            </div>
             <!-- ============================================================== -->
             <!-- IMPORTANTE. no tocar se descofigura todo el tema -->
                      <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- fin del menu lateral -->
        <!-- ============================================================== -->
        <div id="page-wrapper">

            <div class="container-fluid">

                    <!-- col-md-3 -->
                                      
                    <!-- /col-md-3 -->
        
                <!-- /.row -->
                <!-- ============================================================== -->
                <!-- contenido de las ventanas -->
                <!-- ============================================================== -->
                <div class="row">
                            
                    
<div class="x_panel">
<center><h2>Inicio del Sistema de soporte para tramitaciones</h2></center>


<ul>
        <a href="/aiis/web/paso/new" class="btn btn-default btn-rounded"><i class="fa fa-child m-right-xs"></i> Nuevo Paso</a>
</ul>


<?php
// Creador: Ysrael Mauricio Lopez Rossel
$servername = "localhost";
$username = "juanquimon";
$password = "123456";
$dbname = "bd_service";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM pasito";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id"]. " - Nombre: " . $row["nombre"]. " " . $row["sigla"]. "<br>";
  }
} else {
  echo "0 results";
}
$conn->close();
?>




  <div class="x_title">
<div class="x_content">
<div class="row">
</div>
</div>
</div>
</div>
  
                </div>
            <!-- /.container-fluid -->
            <footer class="footer text-center"> 2022 &copy; Sistema de soporte para tramitaciones </footer>
        </div>
        <!-- ============================================================== -->
        <!-- fin del contenido de las paginas-->
        <!-- ============================================================== -->
    </div>
    </div>
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
            <script>

        </script>

    <script src="/aiis/web/theme/plugins/bower_components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="/aiis/web/theme/plantilla/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Menu Plugin JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js"></script>
    <script src="/aiis/web/theme/plantilla/js/jquery.PrintArea.js" type="text/JavaScript"></script>
    <!--slimscroll JavaScript -->
    <script src="/aiis/web/theme/plantilla/js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="/aiis/web/theme/plantilla/js/waves.js"></script>
    <!--Counter js -->
    <script src="/aiis/web/theme/plugins/bower_components/waypoints/lib/jquery.waypoints.js"></script>
    <script src="/aiis/web/theme/plugins/bower_components/counterup/jquery.counterup.min.js"></script>
    <!--Morris JavaScript -->
       <!-- chartist chart -->
    <script src="/aiis/web/theme/plugins/bower_components/chartist-js/dist/chartist.min.js"></script>
    <script src="/aiis/web/theme/plugins/bower_components/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js"></script>
    <!-- Calendar JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/moment/moment.js"></script>
    <script src='/aiis/web/theme/plugins/bower_components/calendar/dist/fullcalendar.min.js'></script>
    <script src="/aiis/web/theme/plugins/bower_components/calendar/dist/cal-init.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="/aiis/web/theme/plantilla/js/custom.min.js"></script>
    <script src="/aiis/web/theme/plantilla/js/jasny-bootstrap.js"></script>
       <script src="/aiis/web/theme/plugins/bower_components/datatables/jquery.dataTables.min.js"></script>
    <!-- Custom tab JavaScript -->
    <script src="/aiis/web/theme/plantilla/js/cbpFWTabs.js"></script>
    <!-- Plugin JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/moment/moment.js"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/clockpicker/dist/jquery-clockpicker.min.js"></script>
    <!-- Color Picker Plugin JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/jquery-asColorPicker-master/libs/jquery-asColor.js"></script>
    <script src="/aiis/web/theme/plugins/bower_components/jquery-asColorPicker-master/libs/jquery-asGradient.js"></script>
    <script src="/aiis/web/theme/plugins/bower_components/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/timepicker/bootstrap-timepicker.min.js"></script>
    <script src="/aiis/web/theme/plugins/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- start - This is for export functionality only -->
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
    <!-- end - This is for export functionality only -->
    <!-- wysuhtml5 Plugin JavaScript -->
    <script src="/aiis/web/theme/plugins/bower_components/html5-editor/wysihtml5-0.3.0.js"></script>
    <script src="/aiis/web/theme/plugins/bower_components/html5-editor/bootstrap-wysihtml5.js"></script>
    <script>
    $(document).ready(function() {
        $('.textarea_editor').wysihtml5();
    });
    </script>
    <!--Style Switcher -->
    <script src="/aiis/web/theme/plugins/bower_components/styleswitcher/jQuery.style.switcher.js"></script>
    <!--condigo para que funcione la fecha -->

    <script type="text/javascript">
    (function() {
        [].slice.call(document.querySelectorAll('.sttabs')).forEach(function(el) {
            new CBPFWTabs(el);
        });
    })();
    </script>
    <!-- codigo para poder mandar a imprimir -->
    <script>
    $(document).ready(function() {
        $("#print").click(function() {
            var mode = 'iframe'; //popup
            var close = mode == "popup";
            var options = {
                mode: mode,
                popClose: close
            };
            $("div.printableArea").printArea(options);
        });
    });
    </script>

    <script>
    $(document).ready(function() {
        $('#myTable').DataTable();
        $(document).ready(function() {
            var table = $('#example').DataTable({
                "columnDefs": [{
                    "visible": false,
                    "targets": 2
                }],
                "order": [
                    [2, 'asc']
                ],
                "displayLength": 25,
                "drawCallback": function(settings) {
                    var api = this.api();
                    var rows = api.rows({
                        page: 'current'
                    }).nodes();
                    var last = null;
                    api.column(2, {
                        page: 'current'
                    }).data().each(function(group, i) {
                        if (last !== group) {
                            $(rows).eq(i).before('<tr class="group"><td colspan="5">' + group + '</td></tr>');
                            last = group;
                        }
                    });
                }
            });
            // Order by the grouping
            $('#example tbody').on('click', 'tr.group', function() {
                var currentOrder = table.order()[0];
                if (currentOrder[0] === 2 && currentOrder[1] === 'asc') {
                    table.order([2, 'desc']).draw();
                } else {
                    table.order([2, 'asc']).draw();
                }
            });
        });
    });
    $('#example23').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });
    </script>
    <script src="/aiis/web/theme/plugins/bower_components/toast-master/js/jquery.toast.js"></script>
    <!--Style Switcher -->
    <script src="/aiis/web/theme/plugins/bower_components/styleswitcher/jQuery.style.switcher.js"></script>
    
</body>

</html>
