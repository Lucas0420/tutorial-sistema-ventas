<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function index()
    {
        $idUsuario = Auth::user()->id_usuario;
        //return $idUsuario; me muestra en pantalla el id logeado
        //consulta 
        $datos = DB::select("select * from usuario where id_usuario= $idUsuario");
        return view('vistas.perfil', compact('datos'));
    }

    public function actualizarIMG(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            "foto" => "required|image|mimes:jpeg,png,svg,gif|max:2048"
        ]);

        if ($validator->fails()) {
            return redirect()->route("usuario.perfil", ['ok' => 2])
                ->withErrors($validator);
        }

        $file = $request->file("foto");
        $idUsuario = Auth::user()->id_usuario;
        $nombreArchivo = $idUsuario . "." . strtolower($file->getClientOriginalExtension());
        $carpeta = storage_path("app/public/fotos-perfil-usuario");

        $verificarFoto = DB::select(" select foto from usuario where id_usuario=$idUsuario");
        $verificarFoto = $verificarFoto[0]->foto;
        $nombreFotoAnterior = $verificarFoto;



        if ($verificarFoto = !null) {
            $rutaFotoAnterior = storage_path("app/public/fotos-perfil-usuario/$nombreFotoAnterior");
            try {
                unlink($rutaFotoAnterior);
            } catch (\Throwable $th) {

            }

        }

        $res = $file->move($carpeta, $nombreArchivo);

        if ($res) {
            DB::update("update usuario set foto='$nombreArchivo' where id_usuario=$idUsuario");
            return redirect()->route("usuario.perfil", ['ok' => 1]);
        } else {
            return redirect()->route("usuario.perfil", ['ok' => 0]);
        }
    }

    public function eliminarFotoPerfil()
    {
        $idUsuario = Auth::user()->id_usuario;

        try {
            $usuario = DB::select("select foto from usuario where id_usuario = $idUsuario");
            $nombreFoto = $usuario[0]->foto ?? null;

            if (!$nombreFoto) {
                return redirect()->route("usuario.perfil", ['ok' => 4]);
            }

            $ruta = storage_path("app/public/fotos-perfil-usuario/$nombreFoto");
            if (!file_exists($ruta)) {
                return redirect()->route("usuario.perfil", ['ok' => 4]);
            }

            unlink($ruta);
            DB::update("update usuario set foto = null where id_usuario = $idUsuario");
            return redirect()->route("usuario.perfil", ['ok' => 3]);
        } catch (\Throwable $th) {
            return redirect()->route("usuario.perfil", ['ok' => 4]);
        }
    }

    public function actualizarDatos(Request $request)
    {
        $request->validate([
            "nombre" => "required",
            "apellido" => "required",
            "correo" => "required|email",
            "usuario" => "required",
        ]);

        $idUsuario = Auth::user()->id_usuario;
        try {
            $modificar = DB::update(" update usuario set nombre=?, apellido=?, usuario=?, telefono=?, direccion=?, correo=? where id_usuario= $idUsuario", [
                $request->nombre,
                $request->apellido,
                $request->usuario,
                $request->telefono,
                $request->direccion,
                $request->correo,
            ]);
            $modificar = true;
        } catch (\Throwable $th) {
            $modificar = false;
        }
        if ($modificar) {
            return back()->with("mensaje", "Datos actualzados correctamente");
        } else {
            return back()->with("error", "Error al actualizar los datos");
        }

    }
    public function cambiarClave()
    {
        return view("vistas.cambiarClave");
    }

    public function actualizarClave(Request $request)
    {
        $request->validate([
            "claveActual" => "required",
            "claveNueva" => "required",
        ]);

        $claveActual = $request->claveActual;
        $claveNueva = $request->claveNueva;

        $idUsuario = Auth::user()->id_usuario;
        $verificarClave = DB::select("select password from usuario where id_usuario=$idUsuario ");
        $verificarClave = $verificarClave[0]->password;

        if (Hash::check($claveActual, $verificarClave)) {

            $claveNueva=Hash::make($claveNueva);

            try {
                $actualizar =DB::update("update usuario set password=? where id_usuario=$idUsuario",
                [$claveNueva]);
                $actualizar=true;
            } catch (\Throwable $th) {
                $actualizar=false;
            }

            if ($actualizar) {
            return back()->with("CORRECTO","Clave actualizada correctamente");

         } else {
            return back()->with("INCORRECTO","Error al actualizar la clave");
        }
            }else{
                return back()->with("INCORRECTO","Error la clave actual no es correcta");
            }
}
}