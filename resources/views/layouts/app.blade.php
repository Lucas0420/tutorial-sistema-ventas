<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <head lang="es">
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1, user-scalable=no" name="viewport">
        <meta content="ie=edge" http-equiv="x-ua-compatible">
        <title>
            @yield('titulo', "inicio")
        </title>

        {{-- token --}}
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link href="{{asset('app/publico/css/lib/font-awesome/font-awesome.min.css')}}" rel="stylesheet">
        <link href="{{asset('bootstrap5/css/bootstrap.min.css')}}" rel="stylesheet"
            integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">

        <link rel="stylesheet" href="{{asset('app/publico/css/lib/lobipanel/lobipanel.min.css')}}">
        <link rel="stylesheet" href="{{asset('app/publico/css/separate/vendor/lobipanel.min.css')}}">
        <link rel="stylesheet" href="{{asset('app/publico/css/lib/jqueryui/jquery-ui.min.css')}}">
        <link rel="stylesheet" href="{{asset('app/publico/css/separate/pages/widgets.min.css')}}">

        {{-- font awesome --}}
        <link rel="stylesheet" href="{{asset('fontawesome/css/all.min.css')}}">
        <link rel="stylesheet" href="{{asset('fontawesome/css/fontawesome.min.css')}}">

        {{-- datatables --}}
        <link rel="stylesheet" href="{{asset('app/publico/css/lib/datatables-net/datatables.min.css')}}">
        <link rel="stylesheet" href="{{asset('app/publico/css/separate/vendor/datatables-net.min.css')}}">
        <link rel="stylesheet" href="{{asset('app/publico/css/lib/datatables-net/responsive-2.1.0/css/responsive.bootstrap.min.css')}}">

        <link href="{{asset('app/publico/css/lib/bootstrap/bootstrap.min.css')}}" rel="stylesheet">
        <link href="{{asset('app/publico/css/main.css')}}" rel="stylesheet">
        <link href="{{asset('app/publico/css/mis_estilos/estilos.css')}}" rel="stylesheet">

        {{-- form --}}
        <link rel="stylesheet" type="text/css"
            href="{{asset('app/publico/css/lib/jquery-flex-label/jquery.flex.label.css')}}"> <!-- Original -->

        {{-- mis estilos --}}
        <link href="{{asset('principal/css/estilos.css')}}" rel="stylesheet">

        {{-- pNotify --}}
        <link href="{{asset('pnotify/css/pnotify.css')}}" rel="stylesheet" />
        <link href="{{asset('pnotify/css/pnotify.buttons.css')}}" rel="stylesheet" />
        <link href="{{asset('pnotify/css/custom.min.css')}}" rel="stylesheet" />

        {{-- google fonts --}}
        <link href="https://fonts.gstatic.com" rel="preconnect">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">


        {{-- alpine js --}}
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>

        {{-- chart js --}}
        <script src="{{asset('chart/chart.js')}}"></script>

        <style>
            .marca {
                width: 100%;
                background: rgb(13, 39, 48);
                position: fixed;
                bottom: 0;
                z-index: 999;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 10px;
            }

            .marca__parrafo {
                margin: 0 !important;
                color: white;
            }

            .marca__texto {
                color: rgb(0, 162, 255);
                text-decoration: underline;
            }

            .marca__parrafo span {
                color: red;
            }

            .mensaje{
                color: red;
            }
        </style>
        @laravelPWA

    </head>
</head>

<body class="with-side-menu">
    <div id="app">

        <header class="site-header">
            <div class="container-fluid" style="padding-left: 40px;">

                <a href="#" class="site-logo">

                </a>

                <button id="show-hide-sidebar-toggle" class="show-hide-sidebar menu">
                    <span>toggle menu</span>
                </button>

                <button class="hamburger hamburger--htla">
                    <span>toggle menu</span>
                </button>
                <div class="site-header-content">
                    <div class="site-header-content-in">
                        <div class="site-header-shown">

                            <div class="dropdown dropdown-notification">
                                <h6 class="mt-2 nomTipo">
                                    @if (Auth::user()->tipo_usuario === 1)
                                        Administrador
                                    @else
                                        Usuario
                                    @endif
                                </h6>
                            </div>

                            <div class="dropdown user-menu">
                                <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    @if (Auth::user()->foto == null)
                                        <img src="{{asset('app/publico/img/user.svg')}}" alt="">
                                    @else
                                        <img src="{{ asset('storage/fotos-perfil-usuario/' . Auth::user()->foto) }}?v={{ time() }}"
                                            alt="">
                                    @endif
                                </button>
                                <div class="dropdown-menu dropdown-menu-right pt-0" aria-labelledby="dd-user-menu">

                                    <h5 class="p-2 text-center nomInfo">
                                        {{Auth::user()->nombre . ' ' . Auth::user()->apellido }}
                                    </h5>
                                    <a class="dropdown-item" href="{{ route('usuario.perfil') }}"><span
                                            class="font-icon glyphicon glyphicon-user"></span>Perfil</a>
                                    <a class="dropdown-item" href="{{ route('usuario.cambiarClave') }}"><span
                                            class="font-icon glyphicon glyphicon-lock"></span>Cambiar contraseña</a>

                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                        <span class="font-icon glyphicon glyphicon-log-out"></span>salir
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!--.site-header-shown-->

                        <div class="mobile-menu-right-overlay"></div>
                        <div class="site-header-collapsed">

                        </div>
                        <!--.site-header-collapsed-->
                    </div>
                    <!--site-header-content-in-->
                </div>
                <!--.site-header-content-->
            </div>
            <!--.container-fluid-->
        </header>

        <div class="mobile-menu-left-overlay">
        </div>
        <nav class="side-menu">

            <ul class="side-menu-list p-0">
                <li class="red">
                    <a href="{{route('home')}}" class="{{ Request::is('home*') ? 'activo' : ''}}">
                        <img src="{{asset('img-inicio/iconHomeGrey.png')}}" class="img-inicio" alt="">
                        {{-- <i class="fas fa-house-user"></i> --}}
                        <span class="lbl">INICIO</span>
                    </a>
                </li>

                <li class="grey with-sub {{ Request::is('productos*','categorias*','usuario*','entradas*') ? 'opened' : ''}}">
                    <span>
                        <img src="{{asset('img-inicio/iconPlusGrey.png')}}" class="img-inicio" alt="">
                        {{-- <i class="fas fa-sort-amount-up-alt"></i> --}}
                        <span class="lbl">REGISTROS</span>
                    </span>
                    <ul>
                        {{-- Registro Usuarios --}}
                        <li>
                            <a href="{{ route('usuario.index') }}" class="{{ Request::is('usuario*') ? 'activo' : ''}}">
                                <i class="fas fa-user-plus icono-submenu"></i>
                                <span class="lbl">Usuario</span>
                            </a>
                        </li>
                        {{-- Registro Clientes --}}
                        <li>
                            <a href="" class="{{ Request::is('cita-create*') ? 'activo' : ''}}">
                                <i class="fas fa-user-tie icono-submenu"></i>
                                <span class="lbl">Cliente</span>
                            </a>
                        </li>
                        {{-- Registro Categoria --}}
                         <li>
                            <a href="{{ route("categorias.index") }}"
                                class="{{ Request::routeIs('categorias*') ? 'activo' : ''}}">
                                <i class="fas fa-boxes icono-submenu"></i>
                                <span class="lbl">Categorias</span>
                            </a>
                        </li>
                        {{-- Registro Productos--}}
                        <li>
                            <a href="{{ route("productos.index") }}"
                                class="{{ Request::routeIs('productos*') ? 'activo' : ''}}">
                                <i class="fas fa-th-list icono-submenu"></i>
                                <span class="lbl">Productos</span>
                            </a>
                        </li>

                    </ul>
                </li>


                <li class="grey with-sub {{ Request::is('cita*') ? 'opened' : ''}}">
                    <span>
                        <img src="{{asset('img-inicio/iconCarritoGrey.png')}}" class="img-inicio" alt="">
                        {{-- <i class="fas fa-sort-amount-up-alt"></i> --}}
                        <span class="lbl">VENTAS</span>
                    </span>
                    <ul>
                        <li>
                            <a href="" class="{{ Request::is('cita-create*') ? 'activo' : ''}}">
                                <i class="fas fa-plus-square icono-submenu"></i>
                                <span class="lbl">Registrar cita</span>
                            </a>
                        </li>
                        <li>
                            <a href="" class="{{ Request::is('cita-index*') ? 'activo' : ''}}">
                                <i class="fas fa-th-list icono-submenu"></i>
                                <span class="lbl">Lista de citas</span>
                            </a>
                        </li>
                    </ul>
                </li>



                <li class="grey with-sub {{ Request::is('entradas*','categoria*') ? 'opened' : ''}}">
                    <span>                  
                        <i class="fas fa-chart-bar icono-submenu"></i>
                        <span class="lbl">ENTRADAS</span>
                    </span>
                    <ul>
                        <li>
                            <a href="" class="{{ Request::is('cita-create*') ? 'activo' : ''}}">
                                <i class="fas fa-user-plus icono-submenu"></i>
                                <span class="lbl">Registrar entrada</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('entradas.index') }}" class="{{ Request::is('entradas*') ? 'activo' : ''}}">
                                <i class="fas fa-user-tie icono-submenu"></i>
                                <span class="lbl">Lista de entradas</span>
                            </a>
                        </li>
                       
                      

                    </ul>
                </li>

                <li class="grey with-sub {{ Request::is('cita*') ? 'opened' : ''}}">
                    <span>
                        <img src="{{asset('img-inicio/iconGraficoGrey.png')}}" class="img-inicio" alt="">
                        {{-- <i class="fas fa-sort-amount-up-alt"></i> --}}
                        <span class="lbl">REPORTE</span>
                    </span>
                    <ul>
                        <li>
                            <a href="" class="{{ Request::is('cita-create*') ? 'activo' : ''}}">
                                <i class="fas fa-user-plus icono-submenu"></i>
                                <span class="lbl">Usuario</span>
                            </a>
                        </li>
                        <li>
                            <a href="" class="{{ Request::is('cita-create*') ? 'activo' : ''}}">
                                <i class="fas fa-user-tie icono-submenu"></i>
                                <span class="lbl">Cliente</span>
                            </a>
                        </li>
                        <li>
                            <a href="" class="{{ Request::is('cita-create*') ? 'activo' : ''}}">
                                <i class="fas fa-tags icono-submenu"></i>
                                <span class="lbl">Categoria</span>
                            </a>
                        </li>
                        <li>
                            <a href="" class="{{ Request::is('cita-create*') ? 'activo' : ''}}">
                                <i class="fas fa-box-open icono-submenu"></i>
                                <span class="lbl">Producto</span>
                            </a>
                        </li>

                    </ul>
                </li>



                <li class="red">
                    <a href="{{route('empresa.index')}}" class="{{ Request::is('empresa*') ? 'activo' : ''}}">
                        <img src="{{asset('img-inicio/iconAboutGrey.png')}}" class="img-inicio" alt="">
                        {{-- <i class="fas fa-exclamation"></i> --}}
                        <span class="lbl">ACERCA DE</span>
                    </a>
                </li>




            </ul>
        </nav>



        <div class="page-content mt-5">
            @yield('content')
        </div>
    </div>










    <script src="{{asset('bootstrap5/js/popper.min.js')}}"
        integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous">
        </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js"
        integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous">
        </script>


    <script src="{{asset('app/publico/js/lib/jquery/jquery.min.js')}}">
    </script>
    <script src="{{asset('app/publico/js/lib/tether/tether.min.js')}}">
    </script>
    <script src="{{asset('app/publico/js/lib/bootstrap/bootstrap.min.js')}}">
    </script>
    <script src="{{asset('app/publico/js/plugins.js')}}">
    </script>

    {{-- datatables --}}
    <script src="{{asset('app/publico/js/lib/datatables-net/datatables.min.js')}}"></script>
    <script src="{{asset('app/publico/js/lib/datatables-net/responsive-2.1.0/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('app/publico/js/lib/datatables-net/responsive-2.1.0/js/responsive.bootstrap.min.js')}}"></script>



    {{-- pNotify --}}
    <script src="{{asset('pnotify/js/pnotify.js')}}"></script>
    <script src="{{asset('pnotify/js/pnotify.buttons.js')}}"></script>

    {{-- sweet alert --}}
    <script src="{{asset('sweet/js/sweetalert2.js')}}"></script>
    <script src="{{asset('sweet/js/sweet.js')}}"></script>

    @stack('scripts')


    <script>
        $(function () {
            try {
                $('#example').DataTable({
                    responsive: false,
                    "language": {
                        "sProcessing": "Procesando...",
                        "sLengthMenu": "Mostrar _MENU_ registros",
                        "sZeroRecords": "No se encontraron resultados",
                        "sEmptyTable": "Ningún dato disponible en esta tabla =(",
                        "sInfo": "Registros del _START_ al _END_ de _TOTAL_ registros",
                        "sInfoEmpty": "Registros del 0 al 0 de 0 registros",
                        "sInfoFiltered": "-",
                        "sInfoPostFix": "",
                        "sSearch": "Buscar:",
                        "sUrl": "",
                        "sInfoThousands": ",",
                        "sLoadingRecords": "Cargando...",
                        "oPaginate": {
                            "sFirst": "Primero",
                            "sLast": "Último",
                            "sNext": "Siguiente",
                            "sPrevious": "Anterior"
                        },
                        "oAria": {
                            "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                        },
                        "buttons": {
                            "copy": "Copiar",
                            "colvis": "Visibilidad"
                        }
                    }
                });
            } catch(e) {}
        });
    
    $(function() {
        try {
            $('#example2').DataTable({
                responsive: true,
                "lengthChange": false,
                "searching": false,
                "paging": false,
                "info": false,
                "language": {
                    "sProcessing": "Procesando...",
                    "sZeroRecords": "No se encontraron resultados",
                    "sEmptyTable": "Ningún dato disponible en esta tabla =(",
                    "sInfo": "Registros del _START_ al _END_ de _TOTAL_ registros",
                    "sInfoEmpty": "Registros del 0 al 0 de 0 registros",
                    "sInfoFiltered": "-",
                    "sInfoPostFix": "",
                    "sSearch": "Buscar:",
                    "sUrl": "",
                    "sInfoThousands": ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst": "Primero",
                        "sLast": "Último",
                        "sNext": "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    }
                }
            });
        } catch(e) {}
    });

    </script>


    <script type="text/javascript" src="{{asset('app/publico/js/lib/jqueryui/jquery-ui.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('app/publico/js/lib/lobipanel/lobipanel.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('app/publico/js/lib/match-height/jquery.matchHeight.min.js')}}">
    </script>
    <script type="text/javascript" src="{{asset('loader/loader.js')}}"></script>

    <script>
        $(document).ready(function () {

            $('.panel').lobiPanel({
                sortable: true
            });
            $('.panel').on('dragged.lobiPanel', function (ev, lobiPanel) {
                $('.dahsboard-column').matchHeight();
            });
        });
    </script>
    <script src="{{asset('app/publico/js/app.js')}}">
    </script>

    <script>
        $(document).ready(function () {
            $('.hamburger').off('click').on('click', function () {
                if ($('body').hasClass('menu-left-opened')) {
                    $(this).removeClass('is-active');
                    $('body').removeClass('menu-left-opened');
                    $('html').css('overflow', 'auto');
                } else {
                    $(this).addClass('is-active');
                    $('body').addClass('menu-left-opened');
                    $('html').css('overflow', 'hidden');
                }
            });

            $('.mobile-menu-left-overlay').off('click').on('click', function () {
                $('.hamburger').removeClass('is-active');
                $('body').removeClass('menu-left-opened');
                $('html').css('overflow', 'auto');
            });

            $('#show-hide-sidebar-toggle').off('click').on('click', function () {
                $('body').toggleClass('sidebar-hidden');
            });
        });
    </script>

    {{-- form --}}
    <script src="{{asset('app/publico/js/lib/jquery-flex-label/jquery.flex.label.js')}}"></script>

    <script type="application/javascript">
        (function ($) {
            $(document).ready(function () {
                $('.fl-flex-label').flexLabel();
            });
        })(jQuery);
    </script>






</body>

</html>