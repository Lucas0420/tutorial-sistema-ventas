<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $datos=DB::select("SELECT producto. * , categoria.nombre as 'categoria' FROM producto
        //                    inner join categoria ON producto.id_categoria = categoria.id_categoria");
        $categoria = DB::select("select * from categoria");
        $datos = DB::table("producto")
            ->join("categoria", "producto.id_categoria", "=", "categoria.id_categoria")
            ->select("producto.*", "categoria.nombre as categoria")
            ->paginate(10);
        return view("vistas.productos.indexProducto", compact("datos"))
            ->with("categoria", $categoria);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoria = DB::select("select * from categoria");
        return view("vistas.productos.registroProductos")->with("categoria", $categoria);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "txtcategoria" => "required",
            "txtcodigoproducto" => "required",
            "txtnombreproducto" => "required",
            "txtprecioproducto" => "required|numeric",
            "txtstock" => "required|numeric",
            "txtfoto" => "mimes:png,jpg,jpeg"
        ]);
        //validar productos duplicados
        $producto = DB::select("select count(*) as total from producto where codigo=?", [$request->txtcodigoproducto]);
        if ($producto[0]->total) {
            return back()->with("INCORRECTO", "El producto ya se encuentra registrado");
        }

        $registro = DB::table("producto")->insertGetId([
            "id_categoria" => $request->txtcategoria,
            "codigo" => $request->txtcodigoproducto,
            "nombre" => $request->txtnombreproducto,
            "precio" => $request->txtprecioproducto,
            "stock" => $request->txtstock,
            "descripcion" => $request->txtdescripcion,
            "estado" => "1",
        ]);

        $nombreFoto = "";
        try {
            $foto = $request->file("txtfoto");
            if ($foto) {
                $nombreFoto = $registro . "-" . $foto->getClientOriginalName();
                $ruta = storage_path("app/public/foto-productos/" . $nombreFoto);
                copy($foto, $ruta);
            }
        } catch (\Throwable $th) {
            $nombreFoto = "";
        }
        //actualizar la tabla producto en el campo foto
        try {
            $actualizar = DB::update("update producto set foto=? where id_producto=?", [
                $nombreFoto,
                $registro
            ]);
        } catch (\Throwable $th) {
            $actualizar = 0;
        }

        if ($registro >= 1) {
            return back()->with("CORRECTO", "El producto se registró correctamente");
        } else {
            return back()->with("INCORRECTO", "Error al registrar el producto");
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datos = DB::select("select 
            producto.*,
            categoria.nombre as categoria
            from producto 
            inner join categoria on producto.id_categoria = categoria.id_categoria 
            where id_producto=? ", [$id]);

        $categoria = DB::select("select * from categoria");

        if (count($datos) <= 0) {
            return back()->with("INCORRECTO", "El producto no existe");
        }

        return view("vistas/productos/showProducto", compact("datos", "categoria"));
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
            "txtcategoria" => "required",
            "txtcodigoproducto" => "required",
            "txtnombreproducto" => "required",
            "txtprecioproducto" => "required|numeric",
            "txtstock" => "required|numeric",
        ]);
        $duplicidadCodigo = DB::select(
            "select count(*) as total from producto where codigo=? and id_producto<>?",
            [$request->txtcodigoproducto, $id]
        );

        if ($duplicidadCodigo[0]->total > 0) {
            return back()->with("INCORRECTO", "El código ya se encuentra registrado");
        }
        $actualizar = DB::update(
            "update producto set id_categoria=?, codigo=?,nombre=?, precio=?,stock=?,descripcion=? where id_producto=?",
            [
                $request->txtcategoria,
                $request->txtcodigoproducto,
                $request->txtnombreproducto,
                $request->txtprecioproducto,
                $request->txtstock,
                $request->txtdescripcion,
                $id,
            ]
        );

        if ($actualizar == 1) {
            return back()->with("CORRECTO", "Producto actualizado corrrectamente");
        } else {
            return back()->with("INCORRECTO", "Error al actualizar el producto");
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $verificar = DB::select("select count(*) as total from producto where codigo=?", [$id]);
        if ($verificar[0]->total <= 0) {
            return back()->with("INCORRECTO", "El producto no existe");
        }

        try {
            $eliminar = DB::delete("delete from producto where codigo=?", [$id]);
        } catch (\Throwable $th) {
            $eliminar = false;
        }

        if ($eliminar == true) {
            return redirect()->route("productos.index")->with("CORRECTO", "El producto se elimino existosamente");
        } else {
            return redirect()->route("productos.index")->with("INCORRECTO", "Error al eliminar el producto");
        }

    }

    public function buscarProducto(Request $request)
    {
        $id = $request->buscar;
        if ($id == null) {
            return response()->json([
                "success" => false,
                "datos" => [],
            ], 400);
        }
        $datos = DB::select(" SELECT
        producto .*,
        categoria.nombre as cate
        FROM
        producto
        INNER JOIN categoria ON producto.id_categoria = categoria.id_categoria WHERE codigo like '%$id%' or producto.nombre
         like '%$id%' or categoria.nombre like '%$id%' limit 5
         ");

        return response()->json([
            "success" => true,
            "dato" => $datos,
        ], 200);
    }

    public function registrarFotoProducto(Request $request)
    {
        $request->validate([
            "foto" => "required | mimes:png,jpg,jpeg,webp",
            "txtid" => "required",
        ]);
        $id = $request->txtid;
        $nombreFoto = "";
        try {
            $foto = $request->file("foto");
            if ($foto) {
                $nombreFoto = $id . "-" . $foto->getClientOriginalName();
                $ruta = storage_path("app/public/foto-productos/" . $nombreFoto);
                copy($foto, $ruta);
            }
        } catch (\Throwable $th) {
            $nombreFoto = "";
        }
        //actualizar la foto en la tabla producto
        $actualizar = 0;
        try {
            $actualizar = DB::update("update producto set foto=? where id_producto=?", [$nombreFoto, $id]);
        } catch (\Throwable $th) {

        }
        if ($actualizar >= 1 || $nombreFoto != "") {
            return back()->with("CORRECTO", "Foto actualizada correctamente");
        } else {
            return back()->with("INCORRECTO", "Error al actualzar la foto");
        }

    }

    public function eliminarProducto(Request $request)
    {
        /**
        $id = $request->txtid;
            try {
                $producto = DB::table("producto")->where("id_producto", $id)->first();
                if ($producto && $producto->foto) {
                    $ruta = storage_path("app/public/foto-productos/" . $producto->foto);
                    if (file_exists($ruta)) {
                        unlink($ruta);
                    }
                }
                DB::update("update producto set foto='' where id_producto=?", [$id]);
                return redirect()->route("productos.index")->with("CORRECTO", "Foto eliminada correctamente");
            } catch (\Throwable $th) {
                return redirect()->route("productos.index")->with("INCORRECTO", "Error al eliminar la foto");
            }**/
        $request->validate([
            "txtid" => "required",
        ]);
        $id = $request->txtid;
        $nombreFoto = DB::select("select foto from producto where id_producto=?", [$id]);
        $ruta = storage_path("app/public/foto-productos/" . $nombreFoto[0]->foto);

        try {
            $eliminar = unlink($ruta);
            $actualizarCampo = DB::update("update producto set foto='' where id_producto=?", [$id]);

        } catch (\Throwable $th) {
            $eliminar = false;
            $actualizarCampo = false;
        }
        if ($eliminar == true and $actualizarCampo == true) {
            return back()->with("CORRECTO", "Foto eliminada correctamente");
        } else {
            return back()->with("INCORRECTO", "Error al eliminar la foto");
        }

    }

}
