@extends('productos.layout')
@section('content')
    <div class="lg:col-span-4">
        <div class="sticky top-28 bg-surface-container-low p-8 rounded-2xl border-l-4 border-secondary">
            <div class="flex items-center gap-3 mb-8">
                <span class="material-symbols-outlined text-secondary text-3xl">add_circle</span>
                <h2 class="text-2xl font-bold text-primary">Agregar Producto</h2>
            </div>
            <form action="{{ isset($producto) ? route('productos.update', $producto->id) : route('productos.store') }}"
                method="POST" class="space-y-6">
                @csrf

                @if (isset($producto))
                    @method('PUT')
                @endif

                <div class="space-y-1">
                    <label for="nombre_producto"
                        class="text-xs font-black uppercase tracking-widest text-primary px-1">Nombre Producto</label>

                    <input type="text" name="nombre_producto" placeholder="Nombre del producto" required
                        value="{{ old('nombre_producto', isset($producto) ? $producto->nombre_producto : '') }}"
                        class="w-full bg-surface-container-highest border-b-2 border-outline px-4 py-3 text-sm" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase tracking-widest text-primary px-1">Precio
                            ($)</label>
                        <input name="precio" type="number" required step="0.01"
                            value="{{ isset($producto) ? $producto->precio : '' }}"
                            class="w-full bg-surface-container-highest border-b-2 border-outline px-4 py-3 text-sm" />
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-black uppercase tracking-widest text-primary px-1">Stock</label>
                        <input name="stock" type="number" required value="{{ isset($producto) ? $producto->stock : '' }}"
                            class="w-full bg-surface-container-highest border-b-2 border-outline px-4 py-3 text-sm" />
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-black uppercase tracking-widest text-primary px-1">
                        Categoria
                    </label>

                    <select name="id_categoria" required
                        class="w-full bg-surface-container-highest border-b-2 border-outline px-4 py-3 text-sm">

                        <option value="1" {{ isset($producto) && $producto->id_categoria == 1 ? 'selected' : '' }}>
                            General</option>
                        <option value="2" {{ isset($producto) && $producto->id_categoria == 2 ? 'selected' : '' }}>
                            Cocina</option>
                        <option value="3" {{ isset($producto) && $producto->id_categoria == 3 ? 'selected' : '' }}>Baño
                        </option>

                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-black uppercase tracking-widest text-primary px-1">Descripcion</label>
                    <textarea name="descripcion" rows="3"
                        class="w-full bg-surface-container-highest border-b-2 border-outline px-4 py-3 text-sm"
                        placeholder="Descripción...">{{ isset($producto) ? $producto->descripcion : '' }}</textarea>
                </div>
                <div class="flex items-center gap-2 mt-4">
                    <!-- Botón principal -->
                    <button type="submit"
                        class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded shadow">
                        <span class="material-symbols-outlined text-base">inventory</span>
                        {{ isset($producto) ? 'Actualizar Producto' : 'Registrar Producto' }}
                    </button>


                    @if (isset($producto))
                        <a href="{{ route('productos.index') }}"
                            class="flex items-center gap-2 bg-gray-400 hover:bg-gray-500 text-white font-bold px-4 py-2 rounded shadow">
                            Cancelar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
