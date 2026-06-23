<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios Médicos - Panel de Control</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite integration) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="h-full text-slate-800 flex flex-col">

    <!-- Top Glow Header Banner -->
    <header class="bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-800 text-white shadow-lg relative overflow-hidden">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] opacity-20"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-cyan-400 rounded-full filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-pink-500 rounded-full filter blur-3xl opacity-15"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 shadow-inner inline-flex">
                            <!-- Medical Cross Icon -->
                            <svg class="w-6 h-6 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 10.5V20a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-9.5m14 0V9a2 2 0 0 0-2-2h-3.5m5 3.5h-5M5 10.5V9a2 2 0 0 1 2-2h3.5m-5 3.5h5m0-3.5V4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3m-7 0h7m-7 3.5v5m0 0h5m-5 0H7m5 0v3.5m0-3.5h3.5"></path>
                            </svg>
                        </span>
                        <h1 class="text-3xl font-bold tracking-tight">Servicios Médicos</h1>
                    </div>
                    <p class="text-blue-100 mt-2 text-sm md:text-base font-light">Panel de gestión y administración de catálogo de servicios</p>
                </div>
                <div>
                    <button onclick="openModal('createModal')" class="inline-flex items-center gap-2 px-5 py-3 bg-white text-indigo-700 hover:bg-cyan-50 font-semibold rounded-xl shadow-md transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                        <!-- Plus Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Nuevo Servicio
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-200 bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex gap-6 text-sm font-semibold">
            <a href="/servicios" class="py-4 border-b-2 border-indigo-600 text-indigo-600">
                Servicios Clínicos
            </a>
            <a href="/autorizaciones" class="py-4 border-b-2 border-transparent text-slate-500 hover:text-indigo-600 hover:border-slate-300 transition-colors">
                Autorizaciones Médicas
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Alerts Block -->
        @if (session('success'))
            <div id="successAlert" class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl shadow-sm flex items-start gap-3 transition-all duration-300 transform hover:scale-[1.01]">
                <span class="p-1 bg-emerald-100 rounded-full text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
                <div class="flex-grow">
                    <h3 class="text-sm font-semibold text-emerald-800">Operación Exitosa</h3>
                    <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
                </div>
                <button onclick="document.getElementById('successAlert').remove()" class="text-emerald-400 hover:text-emerald-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div id="errorAlert" class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl shadow-sm flex items-start gap-3">
                <span class="p-1 bg-rose-100 rounded-full text-rose-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </span>
                <div class="flex-grow">
                    <h3 class="text-sm font-semibold text-rose-800">Por favor corrige los siguientes errores:</h3>
                    <ul class="list-disc list-inside text-xs text-rose-700 mt-1 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button onclick="document.getElementById('errorAlert').remove()" class="text-rose-400 hover:text-rose-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Filters Section -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-8">
            <h2 class="text-base font-semibold text-slate-800 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 8.293A1 1 0 013 7.586V4z"></path>
                </svg>
                Filtros de Búsqueda
            </h2>
            <form action="{{ route('servicios.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Search term -->
                <div class="flex flex-col gap-1.5">
                    <label for="search" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Buscar</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Código o nombre..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 pl-10 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                        <span class="absolute left-3.5 top-3.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Estado filter -->
                <div class="flex flex-col gap-1.5">
                    <label for="estado" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado</label>
                    <select name="estado" id="estado" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                        <option value="">Todos los estados</option>
                        <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>

                <!-- Autorización filter -->
                <div class="flex flex-col gap-1.5">
                    <label for="requiereAutorizacion" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Autorización</label>
                    <select name="requiereAutorizacion" id="requiereAutorizacion" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                        <option value="">Todos</option>
                        <option value="1" {{ request('requiereAutorizacion') === '1' ? 'selected' : '' }}>Requiere Autorización</option>
                        <option value="0" {{ request('requiereAutorizacion') === '0' ? 'selected' : '' }}>No Requiere Autorización</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-grow bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl px-4 py-2.5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Filtrar
                    </button>
                    @if (request()->hasAny(['search', 'estado', 'requiereAutorizacion']))
                        <a href="{{ route('servicios.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl px-4 py-2.5 transition-all flex items-center justify-center gap-1.5">
                            Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <!-- Services List (Table) -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Código</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Nombre del Servicio</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Precio</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Autorización</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($servicios as $servicio)
                            <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-500">
                                    #{{ $servicio->id }}
                                </td>
                                <td class="px-6 py-4 text-sm font-mono font-medium text-slate-700">
                                    {{ $servicio->codigo }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-slate-800 line-clamp-1" title="{{ $servicio->nombre }}">
                                        {{ $servicio->nombre }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-indigo-600">
                                    ${{ number_format($servicio->precio, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($servicio->estado)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Activo
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($servicio->requiereAutorizacion)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Sí requiere
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            No requiere
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    <div class="inline-flex gap-2">
                                        <!-- Edit button -->
                                        <button 
                                            onclick="openEditModal(this)"
                                            data-id="{{ $servicio->id }}"
                                            data-codigo="{{ $servicio->codigo }}"
                                            data-nombre="{{ $servicio->nombre }}"
                                            data-precio="{{ $servicio->precio }}"
                                            data-estado="{{ $servicio->estado ? 1 : 0 }}"
                                            data-requiere-autorizacion="{{ $servicio->requiereAutorizacion ? 1 : 0 }}"
                                            class="p-2 text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors cursor-pointer"
                                            title="Editar servicio"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                            </svg>
                                        </button>

                                        <!-- Delete button -->
                                        <button 
                                            onclick="confirmDelete('{{ $servicio->id }}', '{{ $servicio->nombre }}')"
                                            class="p-2 text-rose-600 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors cursor-pointer"
                                            title="Eliminar servicio"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center gap-3">
                                        <span class="p-4 bg-slate-50 text-slate-400 rounded-full">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </span>
                                        <div class="text-sm font-semibold text-slate-500">No se encontraron servicios</div>
                                        <p class="text-xs text-slate-400 max-w-xs">Intenta ajustar los filtros de búsqueda o agrega un nuevo servicio clínico al catálogo.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($servicios->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $servicios->links() }}
                </div>
            @endif
        </section>
    </main>

    <!-- Create Modal -->
    <div id="createModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div onclick="closeModal('createModal')" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        
        <!-- Content -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 max-w-lg w-full overflow-hidden transform transition-all duration-300 scale-95 relative z-10">
            <div class="bg-gradient-to-r from-indigo-600 to-violet-700 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-bold">Nuevo Servicio Clínico</h3>
                <button onclick="closeModal('createModal')" class="text-white/80 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('servicios.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1 flex flex-col gap-1">
                        <label for="create_codigo" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Código *</label>
                        <input type="text" name="codigo" id="create_codigo" required max="10" placeholder="SERV001" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                    </div>
                    
                    <div class="col-span-2 flex flex-col gap-1">
                        <label for="create_nombre" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nombre del Servicio *</label>
                        <input type="text" name="nombre" id="create_nombre" required max="500" placeholder="Consulta General..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="create_precio" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Precio ($) *</label>
                    <input type="number" name="precio" id="create_precio" required min="0" step="0.01" placeholder="45000.00" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                </div>

                <div class="grid grid-cols-2 gap-4 pt-2">
                    <!-- Estado Switch -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-700">Estado</span>
                            <span class="text-xxs text-slate-400">¿El servicio está activo?</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="estado" value="1" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                    </div>

                    <!-- Requiere Autorizacion Switch -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-700">Autorización</span>
                            <span class="text-xxs text-slate-400">¿Requiere autorización?</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="requiereAutorizacion" value="1" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('createModal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition-all cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div onclick="closeModal('editModal')" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        
        <!-- Content -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 max-w-lg w-full overflow-hidden transform transition-all duration-300 scale-95 relative z-10">
            <div class="bg-gradient-to-r from-indigo-600 to-violet-700 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-bold">Editar Servicio Clínico</h3>
                <button onclick="closeModal('editModal')" class="text-white/80 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1 flex flex-col gap-1">
                        <label for="edit_codigo" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Código *</label>
                        <input type="text" name="codigo" id="edit_codigo" required max="10" placeholder="SERV001" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                    </div>
                    
                    <div class="col-span-2 flex flex-col gap-1">
                        <label for="edit_nombre" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nombre del Servicio *</label>
                        <input type="text" name="nombre" id="edit_nombre" required max="500" placeholder="Consulta General..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="edit_precio" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Precio ($) *</label>
                    <input type="number" name="precio" id="edit_precio" required min="0" step="0.01" placeholder="45000.00" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                </div>

                <div class="grid grid-cols-2 gap-4 pt-2">
                    <!-- Estado Switch -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-700">Estado</span>
                            <span class="text-xxs text-slate-400">¿El servicio está activo?</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="estado" id="edit_estado" value="1" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                    </div>

                    <!-- Requiere Autorizacion Switch -->
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-700">Autorización</span>
                            <span class="text-xxs text-slate-400">¿Requiere autorización?</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="requiereAutorizacion" id="edit_requiere_autorizacion" value="1" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('editModal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition-all cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                        Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Hidden Delete Form -->
    <form id="deleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-6 text-center text-xs text-slate-400 mt-auto">
        <p>&copy; {{ date('Y') }} Servicios Médicos S.A. Catálogo de Servicios Clínicos.</p>
    </footer>

    <!-- JavaScript Interaction Logic -->
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.querySelector('.bg-white').classList.remove('scale-95');
                modal.querySelector('.bg-white').classList.add('scale-100');
            }, 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.querySelector('.bg-white').classList.remove('scale-100');
            modal.querySelector('.bg-white').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 150);
        }

        function openEditModal(button) {
            // Retrieve data attributes
            const id = button.getAttribute('data-id');
            const codigo = button.getAttribute('data-codigo');
            const nombre = button.getAttribute('data-nombre');
            const precio = button.getAttribute('data-precio');
            const estado = button.getAttribute('data-estado');
            const requiereAutorizacion = button.getAttribute('data-requiere-autorizacion');

            // Populate form
            document.getElementById('edit_codigo').value = codigo;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_precio').value = precio;
            
            // Checkboxes / Switches
            document.getElementById('edit_estado').checked = parseInt(estado) === 1;
            document.getElementById('edit_requiere_autorizacion').checked = parseInt(requiereAutorizacion) === 1;

            // Set Form action URL dynamically
            document.getElementById('editForm').action = `/servicios/${id}`;

            // Open modal
            openModal('editModal');
        }

        function confirmDelete(id, name) {
            if (confirm(`¿Estás seguro de que deseas eliminar el servicio "${name}"? Esta acción no se puede deshacer.`)) {
                const deleteForm = document.getElementById('deleteForm');
                deleteForm.action = `/servicios/${id}`;
                deleteForm.submit();
            }
        }
    </script>
</body>
</html>
