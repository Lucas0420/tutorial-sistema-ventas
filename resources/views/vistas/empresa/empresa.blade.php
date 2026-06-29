@extends('layouts/app')
<style>
    .contenedor {
        background: white;
        padding: 15px;
        display: flex;
        justify-content: space-around;
        gap: 20px;
        align-items: center;
    }

    .img {
        width: 130px;
        height: 130px;
        border-radius: 130px;
    }

    @media screen and (max-width:600px) {
        .contenedor {
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }
    }
</style>
@section('titulo', 'empresa')
@section('content')


    {{-- notificaciones --}}


    @if (session('CORRECTO'))
        <script>
            $(function notificacion() {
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
            $(function notificacion() {
                new PNotify({
                    title: "INCORRECTO",
                    type: "error",
                    text: "{{ session('INCORRECTO') }}",
                    styling: "bootstrap3"
                });
            });
        </script>
    @endif

    <h4 class="text-center text-secondary">DATOS DE LA EMPRESA</h4>





    <div class="mb-0 col-12 bg-white p-5">
        @foreach ($sql as $item)

            <div class="contenedor">
                <div>
                    @if($item->foto !=null)
                         <img class="img" src="{{ asset("storage/empresa/$item->foto") }}" alt="">
                    @else
                     <img class="img" src="{{ asset("images/sin_imagen.png") }}" alt="">
                    @endif

                   
                </div>

                <div class="">
                    <h6><b>Modificar imagen</h6>
                    <form action="{{ route('empresa.actualizarLogo') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="alert alert-secondary">
                            Seleccione una imagen no muy pesada y en un formato valido...! </div>
                        <div>
                            <input type="file" class="input form-control-file mb-3" name="foto" accept="image/*">
                            @error('foto')
                                <span class="text-danger">{{$message}}</span>
                            @enderror

                        </div>
                        <div class="text-right">
                            <button type="submit" class="btn btn-success btn-rounded">Modificar</button>
                            <button type="button" id="btn-eliminar-foto" class="btn btn-danger btn-rounded">Eliminar
                                foto</button>
                        </div>
                    </form>
                    <form action="{{ route('empresa.eliminarLogo') }}" id="eliminarFoto" method="POST">
                        @csrf
                        @method('DELETE')
                    </form>

                    <script>
                        document.getElementById('btn-eliminar-foto').addEventListener('click', function () {
                            Swal.fire({
                                title: '¿Eliminar foto de perfil?',
                                text: 'Se quitará tu foto y se mostrará la imagen por defecto.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#d33',
                                cancelButtonColor: '#6c757d',
                                confirmButtonText: 'Sí, eliminar',
                                cancelButtonText: 'Cancelar'
                            }).then(function (result) {
                                if (result.isConfirmed) {
                                    document.getElementById('eliminarFoto').submit();
                                }
                            });
                        });
                    </script>
                </div>
            </div>

            <form action="{{ route('empresa.update', $item->id_empresa) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="fl-flex-label mb-4 col-12 col-lg-6">
                        <input type="text" name="nombre" class="input input__text" id="nombre" placeholder="Nombre"
                            value="{{ $item->nombre }}">

                    </div>
                    <div class="fl-flex-label mb-4 col-12 col-lg-6">
                        <input type="text" name="telefono" class="input input__text" id="telefono" placeholder="Teléfono"
                            value="{{ $item->telefono }}">
                    </div>
                    <div class="fl-flex-label mb-4 col-12 col-lg-6">
                        <input type="text" name="ubicacion" class="input input__text" placeholder="Dirección *"
                            value="{{ old('ubicacion', $item->ubicacion) }}">

                    </div>





                    <div class="fl-flex-label mb-4 col-12 col-lg-6">
                        <input type="text" name="ruc" class="input input__text" placeholder="RFC *"
                            value="{{ old('ruc', $item->ruc) }}">

                    </div>

                    <div class="fl-flex-label mb-4 col-12 col-lg-6">
                        <input type="text" name="correo" class="input input__text" placeholder="Correo *"
                            value="{{ old('correo', $item->correo) }}">

                    </div>

                    <div class="text-right mt-0">
                        <button type="submit" class="btn btn-rounded btn-primary">Guardar</button>
                    </div>
                </div>

            </form>
        @endforeach
    </div>

@endsection