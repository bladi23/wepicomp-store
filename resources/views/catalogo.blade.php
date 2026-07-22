<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WepiComp Store - Catálogo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-10">Catálogo de WepiComp</h1>

        @if($productos->isEmpty())
            <div class="bg-white rounded-lg shadow-md p-8 text-center text-gray-600">
                No hay productos disponibles en el catálogo.
            </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($productos as $producto)
            <div class="bg-white rounded-lg shadow-md p-6">
                <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" class="w-full h-48 object-cover rounded mb-4">

                <h2 class="text-xl font-semibold text-gray-800">{{ $producto->nombre }}</h2>
                <p class="text-gray-500 text-sm mb-2">Categoría: <span class="capitalize">{{ $producto->categoria }}</span></p>

                <div class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded inline-block mb-4">
                    Socket: {{ $producto->socket ?? 'N/A' }} | RAM: {{ $producto->tipo_ram ?? 'N/A' }}
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-2xl font-bold text-blue-600">${{ $producto->precio }}</span>
                    <span class="text-sm font-medium {{ $producto->stock > 0 ? 'text-green-500' : 'text-red-500' }}">
                        Stock: {{ $producto->stock }}
                    </span>
                </div>

                <button type="button" @disabled($producto->stock <= 0) class="mt-4 w-full rounded py-2 font-bold text-white transition {{ $producto->stock > 0 ? 'bg-blue-600 hover:bg-blue-700' : 'cursor-not-allowed bg-gray-400' }}">
                    Añadir al Carrito
                </button>
            </div>
            @endforeach

        </div>
        @endif
    </div>

</body>
</html>
