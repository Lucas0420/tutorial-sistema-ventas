@extends('layouts/app')
@section('titulo', 'Mi perfil')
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
@section('content')

    @if (request('ok') === '1')
        <div class="alert alert-success mx-3" id="alerta-perfil">Imagen actualizada correctamente</div>
    @elseif (request('ok') === '0')
        <div class="alert alert-danger mx-3" id="alerta-perfil">Error al actualizar la imagen</div>
    @elseif (request('ok') === '2')
        <div class="alert alert-warning mx-3" id="alerta-perfil">
            @error('foto') {{ $message }} @enderror
        </div>
    @elseif (request('ok') === '3')
        <div class="alert alert-success mx-3" id="alerta-perfil">Imagen eliminada correctamente</div>
    @elseif (request('ok') === '4')
        <div class="alert alert-danger mx-3" id="alerta-perfil">Error al eliminar la imagen</div>
    @endif

    @if (request()->has('ok'))
        <script>
            setTimeout(function () {
                var alerta = document.getElementById('alerta-perfil');
                if (alerta) {
                    alerta.style.transition = 'opacity 0.5s ease';
                    alerta.style.opacity = '0';
                    setTimeout(function () { alerta.remove(); }, 500);
                }
            }, 3000);
        </script>
    @endif


    <h4 class="text-center text-secondary">MI PERFIL</h4>

    @foreach ($datos as $item)
        <div class="contenedor">
            <div>
                @if ($item->foto != null)
                    <img class="img" src="{{ asset("storage/fotos-perfil-usuario/$item->foto") }}?v={{ time() }}" alt="">
                @else
                    <img class="img" src="{{ asset("images/usuario.png") }}" alt="">
                @endif
            </div>

            <div class="">
                <h6><b>Modificar imagen</h6>
                <form action="{{ route('perfil.actualizarIMG') }}" method="POST" enctype="multipart/form-data">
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
                        <button type="button" id="btn-eliminar-foto" class="btn btn-danger btn-rounded">Eliminar foto</button>
                    </div>
                </form>
                <form action="{{ route('perfil.eliminarFotoPerfil') }}" id="eliminarFoto" method="POST">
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

        @if(session('mensaje'))
            <div class="alert alert-success mx-3 alerta-datos">{{ session('mensaje') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mx-3 alerta-datos">{{ session('error') }}</div>
        @endif
        <script>
            setTimeout(function () {
                document.querySelectorAll('.alerta-datos').forEach(function (el) {
                    el.style.transition = 'opacity 0.5s ease';
                    el.style.opacity = '0';
                    setTimeout(function () { el.remove(); }, 500);
                });
            }, 2000);
        </script>

        <form action="{{ route("perfil.actualizarDatos") }}" method="POST" class="btn-white p-3">
            <div class="row">
                {{-- <div class="fl-flex-label col-12 col-lg-6 mb-4">
                    <input type="number" class="input input__text" placeholder="DNI" value="{{ $item->dni  }}">
                </div> --}}
                @method("put")

                @csrf

                <div class="fl-flex-label col-12 col-lg-6 mb-4">
                    <input type="text" class="input input__text" placeholder="Nombre" value="{{$item->nombre}}" name="nombre">
                    @error('nombre')
                        <small class="text-danger mt-1 d-block fw-bold">{{$message}}</small>
                    @enderror

                </div>

                <div class="fl-flex-label col-12 col-lg-6 mb-4">
                    <input type="text" class="input input__text" placeholder="Apellido" value="{{$item->apellido}}"
                        name="apellido">
                    @error('apellido')
                        <small class="text-danger mt-1 d-block fw-bold">{{$message}}</small>
                    @enderror
                </div>


                <div class="fl-flex-label col-12 col-lg-6 mb-4">
                    <input type="text" class="input input__text" placeholder="Usuario" value="{{$item->usuario}}"
                        name="usuario">
                    @error('usuario')
                        <small class="text-danger mt-1 d-block fw-bold">{{$message}}</small>
                    @enderror
                </div>

                <div class="fl-flex-label col-12 col-lg-6 mb-4">
                    <input type="number" class="input input__text" placeholder="Teléfono" value="{{$item->telefono}}"
                        name="telefono">
                </div>
                <div class="fl-flex-label col-12 col-lg-6 mb-4">
                    <input type="text" class="input input__text" placeholder="Direción" value="{{$item->direccion}}"
                        name="direccion">
                </div>
                <div class="fl-flex-label col-12 col-lg-6 mb-4">
                    <input type="email" class="input input__text" placeholder="Correo" value="{{$item->correo}}" name="correo">
                    @error('correo')
                        <small class="text-danger mt-1 d-block fw-bold">{{$message}}</small>
                    @enderror
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-primary btn-rounded">Guardar</button>
                </div>
            </div>
        </form>

    @endforeach
@endsection