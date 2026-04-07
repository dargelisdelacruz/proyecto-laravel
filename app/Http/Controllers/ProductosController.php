<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductosController extends Controller
{
  public function index()
    {
        $productos = Producto::with('categoria')->get();

        return view('productos/index', ['productos' => $productos ]);
    }
    
    
 public function store(Request $request)
{
    // Validar los datos recibidos del formulario
    $request->validate([
        'nombre_producto' => 'required|string|max:255',
        'precio' => 'required|numeric|min:0',
        'descripcion' => 'nullable|string',
        'stock' => 'required|integer|min:0',
        'id_categoria' => 'required|integer',
    ]);

    
    Producto::create([
        'nombre_producto' => $request->input('nombre_producto'),
        'precio' => $request->input('precio'),
        'descripcion' => $request->input('descripcion'),
        'stock' => $request->input('stock'),
        'id_categoria' => $request->input('id_categoria'),
    ]);

  
    return redirect('/productos')->with('success', 'Producto creado correctamente.');
}
  
public function edit($id)
{
    $producto = Producto::findOrFail($id);
    $productos = Producto::all(); 
    return view('productos.index', compact('producto', 'productos'));
}
   
public function update(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'precio' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'id_categoria' => 'required|integer',
        'descripcion' => 'nullable|string',
    ]);

    $producto = Producto::findOrFail($id);

    $producto->update([
        'nombre_producto' => $request->nombre,
        'precio' => $request->precio,
        'stock' => $request->stock,
        'id_categoria' => $request->id_categoria,
        'descripcion' => $request->descripcion,
    ]);

    return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
}
   
public function destroy($id)
{
    $producto = Producto::findOrFail($id);
    $producto->delete();

    return redirect()->route('productos.index')->with('success', 'Producto eliminado correctamente.');

}
        
   public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }  
 

}