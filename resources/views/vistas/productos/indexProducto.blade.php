@extends('layouts/app')
@section('titulo', 'Lista de Productos')

@section('content')


    @push('scripts')
        @if (session('CORRECTO'))
            <script>
                $(function () {
                    new PNotify({
                        title: "CORRECTO",
                        type: "success",
                        text: "{{ session('CORRECTO') }}",
                        styling: "bootstrap3"
                    });
                });
            </script>
        @endif
        @if (session('INCORRECTO'))
            <script>
                $(function () {
                    new PNotify({
                        title: "INCORRECTO",
                        type: "error",
                        text: "{{ session('INCORRECTO') }}",
                        styling: "bootstrap3"
                    });
                });
            </script>
        @endif
        <script>
            $(function () {
                $(document).on('submit', '.formulario-eliminar-foto', function (e) {
                    e.preventDefault();
                    let form = this;
                    Swal.fire({
                        title: '¿Eliminar foto?',
                        text: 'Esta acción no se puede deshacer.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });

                $(document).on('submit', '.formulario-elimina', function (e) {
                    e.preventDefault();
                    let form = this;
                    Swal.fire({
                        title: '¿Eliminar producto?',
                        text: 'Esta acción no se puede deshacer.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endpush

    <h5 class="text-center text-secondary">LISTA DE PRODUCTOS</h5>
    <a href="{{ route("productos.create") }}" class="btn btn-primary mb-3">Registrar nuevo producto</a>



    <section class="card mb-3">
        <div class="card-block">
            <form action="" id="formBuscar" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-9">
                        <input type="text" name="buscar" id="buscar" class="form-control"
                            placeholder="Ingrese el código o nombre del producto">
                    </div>
                    <div class="col-12 col-md-3 mt-2 mt-md-0">
                        <button class="btn btn-success w-100" type="submit">Buscar</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="overflow-auto">
            {{-- Tabla producto de la busqueda --}}
            <table id="" class="display table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoria</th>
                        <th>Foto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                </tbody>
            </table>
        </div>

    </section>

    <section class="card">
        <div class="card-block">
            {{-- Tabla productos general --}}
            <table id="example2" class="display table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoria</th>
                        <th>Foto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datos as $item)
                        <tr>
                            <td>{{ $item->codigo }}</td>
                            <td>{{ $item->nombre }}</td>
                            <td>{{ $item->descripcion }}</td>
                            <td>{{ $item->precio }}</td>
                            <td>{{ $item->stock }}</td>
                            <td>{{ $item->categoria}}</td>
                            <td>
                                @if ($item->foto == null || $item->foto == '')
                                    <a href="" class="btn btn-smbtn-primary" data-toggle="modal"
                                        data-target="#editar{{ $item->codigo }}">Agregar foto</a>
                                @else
                                    <a href="" class="btn btn-sm btn-primary" data-toggle="modal"
                                        data-target="#exampleModal{{$item->codigo}}">Ver foto</a>
                                @endif
                            </td>
                            <td>
                                <a href="" class="btn btn-warning btn-sm" data-toggle="modal"
                                    data-target="#editModal{{ $item->codigo }}"><i class="fas fa-edit"></i></a>
                             {{-- <ahref=""class="btn btn-dangerbtn-sm"><iclass="fasfa-trash"></i></a> --}}
                             <form action="{{ route("productos.destroy",$item->codigo)}}" class="formulario-elimina d-inline" method="POST">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-trash"></i></button>
                             </form>
                            </td>
                        </tr>
                        <!-- Modal de ver foto del producto-->
                        <div class="modal fade" id="exampleModal{{ $item->codigo }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title w-100">Foto del producto</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <img src="{{ asset('storage/foto-productos/' . $item->foto) }}"
                                            class="img-fluid" alt="{{ $item->nombre }}">
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('producto.eliminar') }}" method="POST" class="formulario-eliminar-foto d-inline">
                                            @csrf
                                            @method('delete')
                                            <input type="hidden" name="txtid" value="{{ $item->id_producto }}">
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash"></i> Eliminar foto
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal de editar datos del producto-->
                        <div class="modal fade" id="editModal{{ $item->codigo }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title w-100" id="exampleModalLabel">Modificar datos del producto</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <form action="{{ route("productos.update", $item->id_producto) }}" method="POST">
                                        @csrf
                                        @method('put')
                                        <div class="fl flex-label col-12  mb-3 px-2">
                                            <select required name="txtcategoria" id="" class="input input__select">
                                                <option value="">Seleccionar categoria...</option>
                                                @foreach ($categoria as $itemCat)
                                                    <option {{-- {{ ( $itemCat->id_categoria == $item->id_categoria ? "selected" :
                                                        '' }} --}}
                                                        @selected($itemCat->id_categoria == $item->id_categoria)
                                                        value="{{ $itemCat->id_categoria }}">{{ $itemCat->nombre }}</option>
                                                @endforeach
                                            </select>
                                            @error('txtcategoria')
                                                <small class="mensaje">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="fl-flex-label col-12  mb-3 px-2">
                                            <input required type="text" class="input input__text"
                                                placeholder="Código del producto" name="txtcodigoproducto"
                                                value="{{ $item->codigo }}">
                                            @error('txtcodigoproducto')
                                                <small class="mensaje">{{ $message }}</small>
                                            @enderror
                                        </div>



                                        <div class="fl-flex-label col-12  mb-3 px-2">
                                            <input required type="text" class="input input__text"
                                                placeholder="Nombre del producto" name="txtnombreproducto"
                                                value="{{ $item->nombre }}">
                                            @error('txtnombreproducto')
                                                <small class="mensaje">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="fl-flex-label col-12  mb-3 px-2">
                                            <input required type="number" class="input input__text"
                                                placeholder="Precio del producto" name="txtprecioproducto" step="0.01"
                                                value="{{ $item->precio }}">
                                            @error('txtprecioproducto')
                                                <small class="mensaje">{{ $message }}</small>
                                            @enderror
                                        </div>



                                        <div class="fl-flex-label col-12  mb-3 px-2">
                                            <input required type="number" class="input input__text"
                                                placeholder="Stock del producto" name="txtstock" value="{{ $item->stock }}">
                                            @error('txtstock')
                                                <small class="mensaje">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="fl-flex-label col-12  mb-3 px-2">
                                            <textarea name="txtdescripcion" id="" cols="30" rows="2"
                                                placeholder="Descripción del producto"
                                                class="input input__text">{{ $item->descripcion }}</textarea>
                                        </div>


                                        <div class="text-right p-4">
                                            <button type="submit" class="btn btn-primary ">Guardar</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                        <!-- Modal de agregar foto del producto-->
                        <div class="modal fade" id="editar{{ $item->codigo }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title w-100" id="exampleModalLabel">Foto del producto</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <form action="{{ route("producto.registrarFotoProducto") }}"
                                            id="guardar{{ $item->id_producto }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" value="{{$item->id_producto}}" name="txtid">
                                            <input class="input input__text" type="file" name="foto" accept=".jpg,.png,.jpeg">
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                        <button type="submit" class="btn btn-primary"
                                            form="guardar{{ $item->id_producto }}">Guardar</button>

                                    </div>
                                </div>
                            </div>
                        </div>

                    @endforeach
                </tbody>
            </table>


            <div class="text-right">
                {{ $datos->links("pagination::bootstrap-4") }}
                Mostrando {{ $datos->firstItem()}} - {{ $datos->lastItem()}} de {{ $datos->total()}} resultados
            </div>

        </div>
    </section>

    <script>
        let formBuscar = document.getElementById("formBuscar")
        formBuscar.addEventListener("submit", buscarDatos)
        formBuscar.addEventListener("keyup", buscarDatos)
        formBuscar.addEventListener("blur", buscarDatos)

        function buscarDatos(e) {
            e.preventDefault();
            let datos = $(this).serialize();
            $.ajax({
                url: "{{ route('producto.buscar') }}",
                type: "post",
                data: datos,
                success: function (res) {
                    let tbody = document.getElementById("tbody")
                    let tr = "";
                    res.dato.forEach(function (item, index) {
                        tr += `
                                                        <tr>
                                                            <td>${item.codigo}</td>
                                                            <td>${item.nombre}</td>
                                                            <td>${item.descripcion}</td>
                                                            <td>${item.precio}</td>
                                                            <td>${item.stock}</td>
                                                            <td>${item.cate}</td>
                                                            <td>${item.foto}</td>
                                                            <td><a href="productos/${item.id_producto}" class="btn btn-primary btn-sm p-2"><i class="fas fa-eye p-1"></i>Ver</a></td>
                                                        </tr>
                                                        `
                    });
                    tbody.innerHTML = tr;
                },
                error: function () {
                    let tbody = document.getElementById("tbody")
                    tbody.innerHTML = ""
                }
            })
            console.log(datos)
        }
    </script>
@endsection