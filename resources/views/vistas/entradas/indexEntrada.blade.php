@extends('layouts.app')
@section('titulo', 'Lista de Entradas')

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
            $(document).on('submit', '.formulario-elimina', function (e) {
                e.preventDefault();
                let form = this;
                Swal.fire({
                    title: '¿Eliminar categoría?',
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

@section('content')

    <h5 class="text-center text-secondary">LISTA DE ENTRADAS</h5>
    <a href="{{ route("categorias.create") }}" class="btn btn-primary mb-3">Registrar nueva entrada</a>

    <section class="card">
        <div class="card-block">
            <table id="example" class="display table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Proveedor</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                   @foreach ($datos as $item)
                        <tr>
                            <td>{{ $item->id_entrada }}</td>
                            <td>{{ $item->nomProducto }}</td>
                            <td>{{ $item->nomProveedor }} {{ $item->apellido}}</td>
                            <td>{{ $item->cantidad}}</td>
                            <td>{{ $item->precio }}</td>
                            <td>{{ $item->fecha }}</td>

                            <td>
                                <a href="" class="btn btn-warning btn-sm" data-toggle="modal"
                                    data-target="#editModal{{ $item->id_entrada }}"><i class="fas fa-edit"></i></a>
                                <form action="{{ route("categorias.destroy", $item->id_entrada) }}"
                                    class="formulario-elimina d-inline" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal modificar datos de la  entrada-->
                        <div class="modal fade" id="editModal{{ $item->id_entrada }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title w-100">Modificar datos de la entrada</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route("entradas.update", $item->id_entrada) }}" method="POST">
                                        @csrf
                                        @method('put')

                                        <div class="modal-body">
                                            <div class="fl-flex-label col-12 mb-3 px-2">
                                                {{-- selector nombre del producto --}}
                                                <label for="id_prodcuto">Producto</label>
                                                <select name="id_producto" class="input input__select">
                                                    @foreach ($producto as $prod)
                                                        <option {{ $item->id_producto == $prod->id_producto ? 'selected' : '' }}
                                                            value="{{ $prod->id_producto }}">{{ $prod->nombre }}</option>
                                                    @endforeach
                                                </select>
                                                @error('id_producto')
                                                    <small class="mensaje">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            {{-- selector nombre del proveedor --}}
                                            <div class="fl-flex-label col-12 mb-3 px-2">
                                                <label for="id_proveedor">Proveedor</label>
                                                <select name="id_proveedor" class="input input__select">
                                                    @foreach ($proveedor as $prov)
                                                        <option {{ $item->id_proveedor == $prov->id_proveedor ? 'selected' : '' }}
                                                            value="{{ $prov->id_proveedor }}">{{ $prov->nombre }} {{ $prov->apellido }}</option>
                                                    @endforeach
                                                </select>
                                                @error('id_proveedor')
                                                    <small class="mensaje">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            {{-- -Cantidad --}}
                                             <div class="fl-flex-label col-12 mb-3 px-2">
                                                <input required type="number" class="input input__text"
                                                    placeholder="Cantidad de la entrada" name="cantidad"
                                                    value="{{$item->cantidad  }}">
                                                @error('cantidad')
                                                    <small class="mensaje">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            {{-- -Precio --}}
                                             <div class="fl-flex-label col-12 mb-3 px-2">
                                                <input required type="number" class="input input__text"
                                                    placeholder="Precio de la entrada" name="precio"
                                                    value="{{$item->precio  }}">
                                                @error('precio')
                                                    <small class="mensaje">{{ $message }}</small>
                                                @enderror
                                            </div>
                                               {{-- -Fecha --}}
                                             <div class="fl-flex-label col-12 mb-3 px-2">
                                                <input required type="date" class="input input__text"
                                                    placeholder="Fecha de la entrada" name="fecha"
                                                    value="{{$item->fechaEntrada  }}">
                                                @error('fecha')
                                                    <small class="mensaje">{{ $message }}</small>
                                                @enderror
                                            </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div> 
                    @endforeach 
                </tbody>
            </table>
        </div>
    </section>

@endsection