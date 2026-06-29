@extends('layouts/app')
@section('titulo', 'Lista de Categorias')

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

    <h5 class="text-center text-secondary">LISTA DE CATEGORIAS</h5>
    <a href="{{ route("categorias.create") }}" class="btn btn-primary mb-3">Registrar nueva categoria</a>

    <section class="card">
        <div class="card-block">
            <table id="example" class="display table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categorias as $item)
                        <tr>
                            <td>{{ $item->id_categoria }}</td>
                            <td>{{ $item->nombre }}</td>
                            <td>
                                <a href="" class="btn btn-warning btn-sm" data-toggle="modal"
                                    data-target="#editModal{{ $item->id_categoria }}"><i class="fas fa-edit"></i></a>
                                <form action="{{ route("categorias.destroy", $item->id_categoria) }}"
                                    class="formulario-elimina d-inline" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal modificar datos de la  categoría -->
                        <div class="modal fade" id="editModal{{ $item->id_categoria }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title w-100">Modificar datos de la categoría</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route("categorias.update", $item->id_categoria) }}" method="POST">
                                        @csrf
                                        @method('put')
                                        <div class="modal-body">
                                            <div class="fl-flex-label col-12 mb-3 px-2">
                                                <input required type="text" class="input input__text"
                                                    placeholder="Nombre de la categoría" name="txtnombrecategoria"
                                                    value="{{ $item->nombre }}">
                                                @error('txtnombrecategoria')
                                                    <small class="mensaje">{{ $message }}</small>
                                                @enderror
                                            </div>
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