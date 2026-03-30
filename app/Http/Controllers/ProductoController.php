<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Requests\ProductoRequest;
use Spatie\Permission\Middlewares\RoleMiddleware;
use Spatie\Permission\Middlewares\PermissionMiddleware;
use Illuminate\Routing\Middleware\Middleware;

class ProductoController extends Controller
{
    public static function middleware(): array
    {
        return [
            // Protección con permisos
            new Middleware(PermissionMiddleware::using('producto-listar'), only: ['index']),
            new Middleware(PermissionMiddleware::using('producto-crear'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('producto-editar'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('producto-eliminar'), only: ['destroy']),

            // Protección con roles (opcional)
            new Middleware(RoleMiddleware::using('admin'), only: ['destroy']),
        ];
 }

/**
 * Display a listing of the resource.
 */
public function index(Request $request)
{
    $texto=$request->get('texto');
    $registros=Producto::where('nombre','LIKE','%'.$texto.'%')->with('categoria')->orderBy('id','desc')->paginate(10);
    return view('producto.index', compact(['registros','texto']));
}

/**
 * Show the form for creating a new resource.
 */
public function create()
{
    $categorias=Categoria::select('id', 'nombre')->get();
    return view("producto.create",compact('categorias'));
}

/**
 * Store a newly created resource in storage.
 */
public function store(ProductoRequest $request)
{
    $registro=new Producto();
    $registro->codigo=$request->input('codigo');
    $registro->nombre=$request->input('nombre');
    $registro->descripcion=$request->input('descripcion');
    $registro->precio_venta=$request->input('precio_venta');
    $registro->categoria_id=$request->input('categoria_id');
    $registro->save();
    return redirect()->route('productos.index')->with('mensaje','Registro '.$registro->nombre.' agregado correctamente.');
}

/**
 * Display the specified resource.
 */
public function show(Producto $producto)
{
    //
}

/**
 * Show the form for editing the specified resource.
 */
public function edit($id)
{
    $categorias=Categoria::select('id', 'nombre')->get();
    $registro = Producto::with('categoria')->findOrFail($id);
    return view('producto.edit',compact(['registro','categorias']));
}

/**
 * Update the specified resource in storage.
 */
public function update(ProductoRequest $request, $id)
{
    $registro=Producto::findOrFail($id);
    $registro->codigo=$request->input('codigo');
    $registro->nombre=$request->input('nombre');
    $registro->descripcion=$request->input('descripcion');
    $registro->precio_venta=$request->input('precio_venta');
    $registro->categoria_id=$request->input('categoria_id');
    $registro->save();
    return redirect()->route('productos.index')->with('mensaje','Registro '.$registro->nombre.' actualizado correctamente.');
}

/**
 * Remove the specified resource from storage.
 */
public function destroy($id)
{
    try {
        $registro=Producto::findOrFail($id);
        $registro->delete();
        return redirect()->route('productos.index')->with('mensaje','Registro '.$registro->nombre.' eliminado correctamente.');
    } catch (\Illuminate\Database\QueryException $e) {
        return redirect()->route('productos.index')->with('error','No se puede eliminar el registro '.$registro->nombre.' porque esta siendo usado.');
    }
}
}
