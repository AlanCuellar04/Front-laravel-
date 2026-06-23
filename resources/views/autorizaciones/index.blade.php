<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios Médicos - Autorizaciones</title>
    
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
    <header class="bg-gradient-to-r from-purple-700 via-indigo-700 to-violet-800 text-white shadow-lg relative overflow-hidden">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] opacity-20"></div>
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-cyan-400 rounded-full filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-pink-500 rounded-full filter blur-3xl opacity-15"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="p-2.5 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 shadow-inner inline-flex">
                            <!-- Shield Check Icon -->
                            <svg class="w-6 h-6 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </span>
                        <h1 class="text-3xl font-bold tracking-tight">Autorizaciones Médicas</h1>
                    </div>
                    <p class="text-indigo-100 mt-2 text-sm md:text-base font-light">Panel de gestión, aprobación y rechazo de solicitudes médicas</p>
                </div>
                <div>
                    <button onclick="openModal('createModal')" class="inline-flex items-center gap-2 px-5 py-3 bg-white text-indigo-700 hover:bg-cyan-50 font-semibold rounded-xl shadow-md transition-all duration-300 transform hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                        <!-- Plus Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Nueva Autorización
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-200 bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex gap-6 text-sm font-semibold">
            <a href="/servicios" class="py-4 border-b-2 border-transparent text-slate-500 hover:text-indigo-600 hover:border-slate-300 transition-colors">
                Servicios Clínicos
            </a>
            <a href="/autorizaciones" class="py-4 border-b-2 border-indigo-600 text-indigo-600">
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
            <form action="{{ route('autorizaciones.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <!-- Search term -->
                <div class="flex flex-col gap-1.5">
                    <label for="search" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Buscar Afiliado / Servicio</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Nombre, documento o servicio..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 pl-10 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                        <span class="absolute left-3.5 top-3.5 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Estado filter -->
                <div class="flex flex-col gap-1.5">
                    <label for="estadoAutorizacion" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado de Autorización</label>
                    <select name="estadoAutorizacion" id="estadoAutorizacion" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                        <option value="">Todos los estados</option>
                        <option value="0" {{ request('estadoAutorizacion') === '0' ? 'selected' : '' }}>Pendiente</option>
                        <option value="1" {{ request('estadoAutorizacion') === '1' ? 'selected' : '' }}>Aprobado</option>
                        <option value="2" {{ request('estadoAutorizacion') === '2' ? 'selected' : '' }}>Rechazado</option>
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
                    @if (request()->hasAny(['search', 'estadoAutorizacion']))
                        <a href="{{ route('autorizaciones.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl px-4 py-2.5 transition-all flex items-center justify-center gap-1.5">
                            Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <!-- Authorization List (Table) -->
        <section class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Nombre del Afiliado</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Documento</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Servicio Autorizado</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Fecha de Solicitud</th>
                            <th class="px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($autorizaciones as $auth)
                            <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                                <td class="px-6 py-4 text-sm font-semibold text-slate-500">
                                    #{{ $auth->id }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-slate-800 line-clamp-1" title="{{ $auth->nombreAfiliado }}">
                                        {{ $auth->nombreAfiliado }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-600">
                                    {{ number_format($auth->documentoAfiliado, 0, '', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-slate-600" title="{{ $auth->servicioAutorizado }}">
                                        {{ $auth->servicioAutorizado }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($auth->estadoAutorizacion == 1)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aprobado
                                        </span>
                                    @elseif ($auth->estadoAutorizacion == 2)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Rechazado
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    {{ isset($auth->created_at) ? date('d/m/Y H:i', strtotime($auth->created_at)) : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    <div class="inline-flex gap-2">
                                        <!-- Edit button -->
                                        <button 
                                            onclick="openEditModal(this)"
                                            data-id="{{ $auth->id }}"
                                            data-nombre-afiliado="{{ $auth->nombreAfiliado }}"
                                            data-documento-afiliado="{{ $auth->documentoAfiliado }}"
                                            data-servicio-autorizado="{{ $auth->servicioAutorizado }}"
                                            data-estado-autorizacion="{{ $auth->estadoAutorizacion }}"
                                            class="p-2 text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors cursor-pointer"
                                            title="Editar autorización"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                            </svg>
                                        </button>

                                        <!-- Delete button -->
                                        <button 
                                            onclick="confirmDelete('{{ $auth->id }}', '{{ $auth->nombreAfiliado }}')"
                                            class="p-2 text-rose-600 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors cursor-pointer"
                                            title="Eliminar autorización"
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
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                        </span>
                                        <div class="text-sm font-semibold text-slate-500">No se encontraron autorizaciones</div>
                                        <p class="text-xs text-slate-400 max-w-xs">Intenta ajustar los filtros de búsqueda o registra una nueva autorización médica.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($autorizaciones->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $autorizaciones->links() }}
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
            <div class="bg-gradient-to-r from-purple-600 to-indigo-700 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-bold">Nueva Autorización Médica</h3>
                <button onclick="closeModal('createModal')" class="text-white/80 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('autorizaciones.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                
                <div class="flex flex-col gap-1">
                    <label for="create_nombreAfiliado" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nombre del Afiliado *</label>
                    <input type="text" name="nombreAfiliado" id="create_nombreAfiliado" required max="100" placeholder="Juan Pérez..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label for="create_documentoAfiliado" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Documento *</label>
                        <input type="number" name="documentoAfiliado" id="create_documentoAfiliado" required min="0" placeholder="10293847..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                    </div>
                    
                    <div class="flex flex-col gap-1">
                        <label for="create_estadoAutorizacion" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado *</label>
                        <select name="estadoAutorizacion" id="create_estadoAutorizacion" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                            <option value="0">Pendiente</option>
                            <option value="1">Aprobado</option>
                            <option value="2">Rechazado</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="create_servicioAutorizado" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Servicio Autorizado *</label>
                    <input type="text" name="servicioAutorizado" id="create_servicioAutorizado" required max="100" placeholder="Consulta General, Radiografía..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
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
            <div class="bg-gradient-to-r from-purple-600 to-indigo-700 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-bold">Editar Autorización Médica</h3>
                <button onclick="closeModal('editModal')" class="text-white/80 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <div class="flex flex-col gap-1">
                    <label for="edit_nombreAfiliado" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nombre del Afiliado *</label>
                    <input type="text" name="nombreAfiliado" id="edit_nombreAfiliado" required max="100" placeholder="Juan Pérez..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1">
                        <label for="edit_documentoAfiliado" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Documento *</label>
                        <input type="number" name="documentoAfiliado" id="edit_documentoAfiliado" required min="0" placeholder="10293847..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                    </div>
                    
                    <div class="flex flex-col gap-1">
                        <label for="edit_estadoAutorizacion" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Estado *</label>
                        <select name="estadoAutorizacion" id="edit_estadoAutorizacion" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                            <option value="0">Pendiente</option>
                            <option value="1">Aprobado</option>
                            <option value="2">Rechazado</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="edit_servicioAutorizado" class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Servicio Autorizado *</label>
                    <input type="text" name="servicioAutorizado" id="edit_servicioAutorizado" required max="100" placeholder="Consulta General, Radiografía..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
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
            const nombre = button.getAttribute('data-nombre-afiliado');
            const documento = button.getAttribute('data-documento-afiliado');
            const servicio = button.getAttribute('data-servicio-autorizado');
            const estado = button.getAttribute('data-estado-autorizacion');

            // Populate form
            document.getElementById('edit_nombreAfiliado').value = nombre;
            document.getElementById('edit_documentoAfiliado').value = documento;
            document.getElementById('edit_servicioAutorizado').value = servicio;
            document.getElementById('edit_estadoAutorizacion').value = estado;

            // Set Form action URL dynamically
            document.getElementById('editForm').action = `/autorizaciones/${id}`;

            // Open modal
            openModal('editModal');
        }

        function confirmDelete(id, name) {
            if (confirm(`¿Estás seguro de que deseas eliminar la autorización de "${name}"? Esta acción no se puede deshacer.`)) {
                const deleteForm = document.getElementById('deleteForm');
                deleteForm.action = `/autorizaciones/${id}`;
                deleteForm.submit();
            }
        }
    </script>
</body>
</html>
