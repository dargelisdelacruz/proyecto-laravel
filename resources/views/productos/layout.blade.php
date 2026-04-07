<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Dargeclean | Product Management</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&amp;family=Public_Sans:wght@300;400;500;600;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-primary-fixed": "#001b3c",
                        "on-primary-container": "#799dd6",
                        "background": "#f7fafc",
                        "surface-tint": "#3a5f94",
                        "on-tertiary-fixed": "#002020",
                        "primary": "#001e40",
                        "on-error-container": "#93000a",
                        "primary-container": "#003366",
                        "on-primary": "#ffffff",
                        "surface": "#f7fafc",
                        "on-surface-variant": "#43474f",
                        "secondary-fixed-dim": "#76d6d5",
                        "secondary-container": "#90efef",
                        "on-error": "#ffffff",
                        "tertiary-container": "#003a3a",
                        "on-background": "#181c1e",
                        "tertiary": "#002323",
                        "on-tertiary": "#ffffff",
                        "surface-bright": "#f7fafc",
                        "surface-container-high": "#e5e9eb",
                        "on-tertiary-fixed-variant": "#004f4f",
                        "surface-container-highest": "#e0e3e5",
                        "secondary-fixed": "#93f2f2",
                        "surface-container": "#ebeef0",
                        "surface-container-low": "#f1f4f6",
                        "on-secondary-fixed-variant": "#004f4f",
                        "outline-variant": "#c3c6d1",
                        "surface-container-lowest": "#ffffff",
                        "inverse-surface": "#2d3133",
                        "error": "#ba1a1a",
                        "surface-dim": "#d7dadc",
                        "error-container": "#ffdad6",
                        "on-tertiary-container": "#5fa7a7",
                        "outline": "#737780",
                        "tertiary-fixed-dim": "#8ad3d2",
                        "on-surface": "#181c1e",
                        "primary-fixed": "#d5e3ff",
                        "primary-fixed-dim": "#a7c8ff",
                        "inverse-on-surface": "#eef1f3",
                        "inverse-primary": "#a7c8ff",
                        "secondary": "#006a6a",
                        "surface-variant": "#e0e3e5",
                        "on-secondary": "#ffffff",
                        "tertiary-fixed": "#a6efef",
                        "on-secondary-container": "#006e6e",
                        "on-primary-fixed-variant": "#1f477b",
                        "on-secondary-fixed": "#002020"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Public Sans"],
                        "label": ["Public Sans"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Public Sans', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: 'Manrope', sans-serif;
        }
    </style>
    <style>
        body {
            min-height: max(884px, 100dvh);
        }
    </style>
</head>

<body class="bg-surface text-on-background min-h-screen flex flex-col">
    <!-- TopAppBar -->

    <header
        class="fixed top-0 w-full z-50 bg-[#f7fafc]/80 dark:bg-[#181c1e]/80 backdrop-blur-md flex justify-between items-center px-8 h-20 max-w-full">
        <div class="flex items-center gap-3">
            <img alt="Dargeclean Logo" class="h-10 w-10 object-contain"
                data-alt="Modern minimalist logo for Dargeclean, featuring a stylized droplet and shield in deep navy and teal on a clean white background."
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAtzeiWP178LylV7ouPZ1rMXKBGuqdEpbcxHPMlX1aznE1sL6Tv0FN_wpAvWiZ6qJChCBmpJmvWQpn0j9x5AbVE_RJPkh5F0iJUSV6q7Pvvfk5lem2baZ_AmcEl7NQpt1Ug4fnIx3qgfiN0QHI-CVSDwOCKqEi9Y0Go4W_R5j73JSI-3b_8HYYaE58BbUfD7BLWQvLkbie9ZEDNaCLEbpd6RceXN8UlOcEH6l6dFPZfwhDCcQDbVEfRBZ5zukoF_zkiQaTrDGsMqjbs" />
            <span class="text-2xl font-extrabold tracking-tighter text-[#001e40] dark:text-[#ffffff]">Dargeclean</span>
        </div>
        <div class="flex items-center gap-6">
            <nav class="hidden md:flex gap-8">
                <a class="text-[#001e40] dark:text-[#ffffff] border-b-2 border-[#001e40] dark:border-[#ffffff] font-['Manrope'] tracking-tight font-bold py-1"
                    href="#">Inventory</a>
                <a class="text-[#43474f] dark:text-[#c3c6d1] font-['Manrope'] tracking-tight font-bold py-1 hover:bg-[#ebeef0] dark:hover:bg-[#2d3135] transition-colors duration-200"
                    href="#">Analytics</a>
                <a class="text-[#43474f] dark:text-[#c3c6d1] font-['Manrope'] tracking-tight font-bold py-1 hover:bg-[#ebeef0] dark:hover:bg-[#2d3135] transition-colors duration-200"
                    href="#">Orders</a>
            </nav>
            <div
                class="h-10 w-10 rounded-full bg-primary-container flex items-center justify-center overflow-hidden border-2 border-outline-variant/15">
                <img alt="Admin Profile"
                    data-alt="Professional headshot of a clean-cut manager in a modern office setting, soft natural lighting, high-end editorial style."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCWFDNxlJKEBvYG1NCvPnzOPLjcX_vD3fcRKScMZFwb_6rSlWgd4Kt8z4qPpyFfljiqbC8EtL7YNzfEmkvg1hU6f0ubP_ixC7SiNJBAlrX0tH_8p1ujCG7MSUR1bVelBH7ecNvTWfLUKujCYj1k1Oqh5oDcI-sMfsZ9SOpf0QdbmPAtpDxrLKs85ljkZqcb3D5zXr-a6EcIuCECjqbbJOpWAKO83ewqz0neZ5KZgA6Rk350K00DMtabgOcoBORFf15L7Ht2vnYuMFfy" />
            </div>
        </div>
    </header>

    <main class="flex-grow pt-28 pb-12 px-6 md:px-12 max-w-7xl mx-auto w-full">
        <!-- Header Section -->
        <section class="mb-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-primary tracking-tight mb-2">Producto de
                        Limpieza</h1>
                    <p class="text-on-surface-variant text-lg max-w-xl"> "Hogar limpio, vida feliz"</p>
                </div>
                <div class="flex gap-2 p-1 bg-surface-container rounded-lg overflow-x-auto whitespace-nowrap">
                    <button
                        class="px-6 py-2 rounded-md bg-primary text-on-primary font-bold shadow-sm transition-all">All
                        Products</button>
                    <button
                        class="px-6 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-high transition-all">General</button>
                    <button
                        class="px-6 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-high transition-all">Cocina</button>
                    <button
                        class="px-6 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-high transition-all">Baño</button>
                </div>
            </div>
        </section>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Product Grid -->
            <div class="lg:col-span-8 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Product Card 1 -->
                  
<div class="overflow-x-auto max-w-screen-xl mx-auto">
    
    <table class="min-w-full table-auto bg-white rounded-lg shadow text-center">
        <!-- Encabezado -->
        <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
            <tr>
                <th class="py-3 px-4">Nombre</th>
                <th class="py-3 px-4">Precio ($)</th>
                <th class="py-3 px-4">Stock</th>
                <th class="py-3 px-4">Categoría</th>
                <th class="py-3 px-4">Descripción</th>
                <th class="py-3 px-4">Acciones</th>
            </tr>
        </thead>

        <!-- Cuerpo -->
        <tbody>
            @foreach ($productos as $producto)
                <tr class="border-t hover:bg-gray-50">
                    <td class="py-3 px-4 font-semibold">{{ $producto->nombre_producto }}</td>
                    <td class="py-3 px-4">${{ number_format($producto->precio, 2) }}</td>
                    <td class="py-3 px-4">{{ $producto->stock }}</td>
                    <td class="py-3 px-4">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                    <td class="py-3 px-4">{{ $producto->descripcion }}</td>
                    <td class="py-3 px-4 flex justify-center gap-2">
                        <!-- Editar -->
                        <a href="{{ route('productos.edit', $producto->id) }}"
                           class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                            Editar
                        </a>

                        <!-- Eliminar -->
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

    </table>

                <!-- Sidebar Form -->
                @yield('content')

            </div>
    </main>
    <!-- NavigationDrawer (Mobile Only) -->
    <nav
        class="md:hidden fixed bottom-0 left-0 w-full bg-[#f7fafc] dark:bg-[#181c1e] flex justify-around items-center h-16 z-50 px-4">
        <button
            class="flex flex-col items-center gap-1 bg-[#ebeef0] dark:bg-[#2d3135] text-[#001e40] dark:text-[#ffffff] font-bold px-4 py-2 rounded-xl">
            <span class="material-symbols-outlined">inventory_2</span>
            <span class="text-[10px] uppercase font-bold">Inventory</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-[#43474f] dark:text-[#c3c6d1] px-4 py-2">
            <span class="material-symbols-outlined">monitoring</span>
            <span class="text-[10px] uppercase font-bold">Analytics</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-[#43474f] dark:text-[#c3c6d1] px-4 py-2">
            <span class="material-symbols-outlined">local_shipping</span>
            <span class="text-[10px] uppercase font-bold">Orders</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-[#43474f] dark:text-[#c3c6d1] px-4 py-2">
            <span class="material-symbols-outlined">settings</span>
            <span class="text-[10px] uppercase font-bold">Settings</span>
        </button>
    </nav>
    <!-- Footer -->
    <footer
        class="w-full py-12 mt-auto bg-[#ebeef0] dark:bg-[#001e40] flex flex-col md:flex-row justify-between items-center px-12 border-t border-[#c3c6d1]/15">
        <p
            class="font-['Public_Sans'] text-xs uppercase tracking-widest text-[#43474f] dark:text-[#c3c6d1] mb-6 md:mb-0">
            © 2024 Dargeclean Professional. All rights reserved.
        </p>
        <div class="flex gap-8">
            <a class="font-['Public_Sans'] text-xs uppercase tracking-widest text-[#43474f] dark:text-[#c3c6d1] hover:text-[#001e40] dark:hover:text-[#ffffff] transition-opacity"
                href="#">Privacy Policy</a>
            <a class="font-['Public_Sans'] text-xs uppercase tracking-widest text-[#43474f] dark:text-[#c3c6d1] hover:text-[#001e40] dark:hover:text-[#ffffff] transition-opacity"
                href="#">Support</a>
            <a class="font-['Public_Sans'] text-xs uppercase tracking-widest text-[#43474f] dark:text-[#c3c6d1] hover:text-[#001e40] dark:hover:text-[#ffffff] transition-opacity"
                href="#">Terms of Service</a>
        </div>
    </footer>
</body>

</html>
