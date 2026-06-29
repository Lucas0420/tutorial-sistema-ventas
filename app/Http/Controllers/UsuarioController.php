<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datos = DB::select("select usuario.*, tipo_usuario.tipo from usuario
        inner join tipo_usuario ON usuario.tipo_usuario=tipo_usuario.id_tipo");

        $tipos=DB::select("SELECT * FROM tipo_usuario");
        return view("vistas.usuario.indexUsuario", compact("datos","tipos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Consulta para obtener los tipos de usuario
        $tipos = DB::select("select * from tipo_usuario");
        return view("vistas.usuario.registroUsuario", compact("tipos"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "tipo_usuario" => "required",
            "nombre" => "required",
            "apellido" => "required",
            "usuario" => "required |unique:usuario,usuario",
            "password" => "required|min:1",
            "correo" => "required |unique:usuario,correo",
            "foto" => "mimes:jpg,png,jpeg,gif|max:2048"
        ]);

        //Registramos el usuario
        $id_registro = DB::table("usuario")->insertGetId([
            "tipo_usuario" => $request->tipo_usuario,
            "nombre" => $request->nombre,
            "apellido" => $request->apellido,
            "usuario" => $request->usuario,
            "password" => bcrypt( $request->password ),
            "telefono"=> $request->telefono,
            "direccion"=>$request->direccion,
            "correo" => $request->correo,
        ]);
        //RegistraR la foto
        try {
            $foto=$request->file("foto");
            $nombreFoto="usuario_".$id_registro.".".$foto->getClientOriginalExtension();
            $ruta=storage_path("app/public/fotos-perfil-usuario/".$nombreFoto);
            copy($foto, $ruta);
        } catch (\Throwable $th) {
           $nombreFoto= "";
        }
        //Actualizar el registro con la foto
       $actualizar= DB::update("update usuario set foto=? where id_usuario=?",[$nombreFoto,$id_registro]);
      
       if ($id_registro>=1 and $actualizar==1) {
        return redirect()->route('usuario.index')->with("CORRECTO","Usuario agregado correctamente");
       } else {
        return redirect()->route('usuario.index')->with("INCORRECTO","Error al registrar el usuario");
       }
       
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      $request->validate([
        "txttipo"=>"required|integer",
        "txtnombre"=> "required",
        "txtapellido"=>"required",
        "txtusuario"=> "required|unique:usuario,usuario,". $id . ",id_usuario",
        "txttelefono"=>"required",
        "txtdireccion"=>"required",
        "txtcorreo"=>"required|unique:usuario,correo,". $id . ",id_usuario",
      ]);

      

      try {
        $actualizar=DB::update("UPDATE usuario SET tipo_usuario=?,nombre=?,apellido=?,usuario=?, telefono=?,direccion=?,correo=? WHERE
        id_usuario=?",
        [
            $request->txttipo,
            $request->txtnombre,
            $request->txtapellido,
            $request->txtusuario,
            $request->txttelefono,
            $request->txtdireccion,
            $request->txtcorreo,
            $id,
        ]);
      } catch (\Throwable $th) {
        $actualizar=0;
      }

      if ($actualizar >= 0) {
        return redirect()->route('usuario.index')->with("CORRECTO","Datos del usuario actualizado correctamente");
    }   else {
        return redirect()->route('usuario.index')->with("INCORRECTO","Error al actualizar los datos del usuario");
    }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $validar= DB::select("SELECT COUNT(*) AS total FROM usuario WHERE id_usuario=?",[$id]);
        if ($validar[0]->total<=0) {
           return redirect()->route('usuario.index')->with("INCORRECTO","Error el usuario no existe");  
        } 
        try {
          $eliminar= DB::delete("DELETE FROM usuario WHERE id_usuario=$id ");

        } catch (\Throwable $th) {
           $eliminar= 0;
        }
        if ($eliminar==1){
            return redirect()->route('usuario.index')->with("CORRECTO","Usuario eliminado correctamente");
        }else{
            return redirect()->route('usuario.index')->with("INCORRECTO","Error al eliminar el usuario");
        }
        
    }

    public function registrarFotoUsuario(Request $request){
     $request->validate([
        "foto" => "required|mimes:jpg,png,jpeg,gif|max:2048",
        "txtid"=> "required|integer"
     ]);
     $id_usuario=$request->txtid;

     //RegistraR la foto
        try {
            $foto=$request->file("foto");
            $nombreFoto = "usuario_".$id_usuario.".".$foto->getClientOriginalExtension();
            $ruta=storage_path("app/public/fotos-perfil-usuario/".$nombreFoto);
            copy($foto, $ruta);
        } catch (\Throwable $th) {
           $nombreFoto= "";
        }
        //Actualizar el registro con la foto
        $actualizar = DB::update("update usuario set foto=? where id_usuario=?",[$nombreFoto,$id_usuario]);

        if ($nombreFoto !="" and $actualizar >0) {
            return redirect()->route('usuario.index')->with("CORRECTO","Foto actualizada correctamente");
        } else {
            return redirect()->route('usuario.index')->with("INCORRECTO","Error al actualizar la foto");
        }
    }
    
    public function eliminarUsuario(Request $request){
     $request->validate([
        "txtid"=> "required|integer"
     ]);
     $id_usuario=$request->txtid;
     $resultado = DB::select("SELECT foto from usuario WHERE id_usuario=?",[$id_usuario]);
     $foto = $resultado[0]->foto ?? '';

     if (empty($foto)) {
        return redirect()->route('usuario.index')->with("INCORRECTO","Este usuario no tiene foto registrada");
     }

     $rutaFoto = storage_path("app/public/fotos-perfil-usuario/".$foto);

     try {
         $eliminar = file_exists($rutaFoto) ? unlink($rutaFoto) : true;
         $actualizarCampo = DB::update("UPDATE usuario SET foto='' WHERE id_usuario=?",[$id_usuario]);
     } catch (\Throwable $th) {
        $eliminar = false;
        $actualizarCampo = false;
     }
     if ($eliminar == true and $actualizarCampo > 0) {
        return redirect()->route('usuario.index')->with("CORRECTO","Foto del usuario eliminada correctamente");
     } else {
         return redirect()->route('usuario.index')->with("INCORRECTO","Error al eliminar la foto del usuario ");
     }
     
    }
    }
