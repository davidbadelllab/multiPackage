<template>
   <section id="how-it-works" class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-orange-50 py-24 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 lg:py-32">
    <!-- Elementos decorativos -->
    <div class="absolute inset-0 z-0 opacity-40 dark:opacity-20">
        <div class="absolute -left-16 bottom-1/3 h-64 w-64 rounded-full bg-orange-300/20 blur-3xl dark:bg-orange-500/10"></div>
        <div class="absolute right-0 top-1/4 h-96 w-96 rounded-full bg-blue-300/20 blur-3xl dark:bg-blue-500/10"></div>
        
        <!-- Patrón de fondo sutil -->
        <div class="absolute inset-0">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="dotPattern" width="40" height="40" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1" fill="currentColor" class="text-orange-500/10 dark:text-orange-500/5" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#dotPattern)" />
            </svg>
        </div>
    </div>
    
    <div class="container relative z-10 mx-auto px-6 sm:px-8 lg:px-12">
        <!-- Encabezado de sección -->
        <div class="mb-20 text-center">
            <div class="inline-flex items-center rounded-full bg-gradient-to-r from-orange-100 to-orange-50 px-4 py-1.5 text-sm font-medium text-orange-600 dark:from-orange-500/20 dark:to-orange-500/10 dark:text-orange-400">
                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Proceso simplificado
            </div>
            
            <h2 class="mt-6 text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl md:text-5xl">
                Cómo funciona <span class="bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent dark:from-orange-400 dark:to-amber-500">MultiPackage</span>
            </h2>
            
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-gray-600 dark:text-gray-300">
                Una plataforma intuitiva y potente que optimiza tus entregas desde la recepción hasta la confirmación final.
            </p>
        </div>
        
        <!-- Timeline con pasos -->
        <div class="relative">
            <!-- Línea conectora central -->
            <div class="absolute left-1/2 top-8 hidden h-[calc(100%-4rem)] w-1 -translate-x-1/2 transform rounded-full bg-gradient-to-b from-orange-400 via-orange-300 to-orange-500/20 dark:from-orange-500 dark:via-orange-600/30 dark:to-orange-700/10 md:block"></div>
            
            <div class="space-y-24 md:space-y-32">
                <!-- Paso 1 -->
                <div class="relative md:grid md:grid-cols-2 md:items-center md:gap-16">
                    <!-- Indicador de paso -->
                    <div class="absolute left-1/2 top-8 z-10 hidden -translate-x-1/2 transform md:block">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-orange-500 to-amber-500 shadow-lg shadow-orange-500/20 dark:border-gray-800">
                            <span class="text-xl font-bold text-white">1</span>
                        </div>
                    </div>
                    
                    <!-- Contenido izquierdo -->
                    <div class="relative md:text-right">
                        <div class="inline-flex md:hidden items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-500 h-12 w-12 mb-4 shadow-lg shadow-orange-500/20">
                            <span class="text-lg font-bold text-white">1</span>
                        </div>
                        
                        <div class="rounded-xl bg-white p-1 shadow-xl transition-transform duration-300 hover:scale-[1.02] dark:bg-gray-800/90 dark:shadow-gray-700/10">
                            <div class="rounded-lg bg-white px-6 py-8 dark:bg-gray-800">
                                <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-500/20">
                                    <svg class="h-8 w-8 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                
                                <h3 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">Registro y Configuración</h3>
                                
                                <p class="mb-6 text-gray-600 dark:text-gray-300">
                                    Configura tu cuenta en minutos con nuestro asistente inteligente. Personaliza completamente el sistema para adaptarlo a la estructura exacta de tu empresa.
                                </p>
                                
                                <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Configuración de múltiples sucursales</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Gestión avanzada de permisos</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Personalización de la interfaz</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Imagen/Ilustración derecha -->
                    <div class="mt-8 md:mt-0">
                        <div class="overflow-hidden rounded-xl bg-white p-2 shadow-xl dark:bg-gray-800/30">
                            <div class="relative rounded-lg bg-orange-50 dark:bg-gray-800">
                                <!-- Ilustración del dashboard de configuración -->
                                <div class="aspect-[4/3] overflow-hidden rounded-lg p-4">
                                    <div class="flex h-8 items-center justify-between">
                                        <div class="flex space-x-2">
                                            <div class="h-3 w-3 rounded-full bg-red-400"></div>
                                            <div class="h-3 w-3 rounded-full bg-yellow-400"></div>
                                            <div class="h-3 w-3 rounded-full bg-green-400"></div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <div class="h-5 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6 grid grid-cols-3 gap-4">
                                        <div class="col-span-1 space-y-3">
                                            <div class="h-8 w-full rounded-lg bg-orange-200 dark:bg-orange-700/30"></div>
                                            <div class="h-24 rounded-lg bg-orange-100 dark:bg-orange-900/20">
                                                <div class="flex h-full flex-col items-center justify-center">
                                                    <div class="h-10 w-10 rounded-full bg-orange-500/30"></div>
                                                    <div class="mt-2 h-2 w-16 rounded bg-gray-300 dark:bg-gray-600"></div>
                                                </div>
                                            </div>
                                            <div class="h-24 rounded-lg bg-blue-100 dark:bg-blue-900/20">
                                                <div class="flex h-full flex-col items-center justify-center">
                                                    <div class="h-10 w-10 rounded-full bg-blue-500/30"></div>
                                                    <div class="mt-2 h-2 w-16 rounded bg-gray-300 dark:bg-gray-600"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-2 rounded-lg bg-white p-4 dark:bg-gray-900">
                                            <div class="mb-4 h-6 w-24 rounded bg-gray-200 dark:bg-gray-700"></div>
                                            <div class="space-y-3">
                                                <div class="flex items-center space-x-2">
                                                    <div class="h-4 w-4 rounded bg-orange-300 dark:bg-orange-700"></div>
                                                    <div class="h-4 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <div class="h-4 w-4 rounded bg-orange-300 dark:bg-orange-700"></div>
                                                    <div class="h-4 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <div class="h-4 w-4 rounded bg-orange-300 dark:bg-orange-700"></div>
                                                    <div class="h-4 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                </div>
                                                <div class="mt-6 h-10 w-full rounded-lg bg-orange-200 dark:bg-orange-700/30"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Paso 2 -->
                <div class="relative md:grid md:grid-cols-2 md:items-center md:gap-16">
                    <!-- Indicador de paso -->
                    <div class="absolute left-1/2 top-8 z-10 hidden -translate-x-1/2 transform md:block">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-orange-500 to-amber-500 shadow-lg shadow-orange-500/20 dark:border-gray-800">
                            <span class="text-xl font-bold text-white">2</span>
                        </div>
                    </div>
                    
                    <!-- Imagen/Ilustración izquierda -->
                    <div class="mt-8 md:mt-0">
                        <div class="overflow-hidden rounded-xl bg-white p-2 shadow-xl dark:bg-gray-800/30">
                            <div class="relative rounded-lg bg-orange-50 dark:bg-gray-800">
                                <!-- Ilustración de creación de envíos -->
                                <div class="aspect-[4/3] overflow-hidden rounded-lg p-4">
                                    <div class="flex h-8 items-center justify-between">
                                        <div class="flex space-x-2">
                                            <div class="h-3 w-3 rounded-full bg-red-400"></div>
                                            <div class="h-3 w-3 rounded-full bg-yellow-400"></div>
                                            <div class="h-3 w-3 rounded-full bg-green-400"></div>
                                        </div>
                                        <div class="h-5 w-40 rounded bg-orange-200 dark:bg-orange-700/30"></div>
                                    </div>
                                    
                                    <div class="mt-6 grid grid-cols-5 gap-4">
                                        <div class="col-span-2 space-y-3">
                                            <div class="h-8 w-full rounded-lg bg-green-200 dark:bg-green-700/30 flex items-center justify-center">
                                                <div class="h-4 w-4/5 rounded bg-green-300 dark:bg-green-600"></div>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="h-20 rounded-lg bg-white p-3 dark:bg-gray-900">
                                                    <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="mt-3 h-6 w-full rounded bg-orange-100 dark:bg-orange-900/20"></div>
                                                </div>
                                                <div class="h-20 rounded-lg bg-white p-3 dark:bg-gray-900">
                                                    <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="mt-3 h-6 w-full rounded bg-orange-100 dark:bg-orange-900/20"></div>
                                                </div>
                                                <div class="h-20 rounded-lg bg-white p-3 dark:bg-gray-900">
                                                    <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="mt-3 h-6 w-full rounded bg-orange-100 dark:bg-orange-900/20"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-span-3 rounded-lg bg-white p-4 dark:bg-gray-900">
                                            <div class="mb-4 h-6 w-3/4 rounded bg-gray-200 dark:bg-gray-700"></div>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div class="space-y-2">
                                                    <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="h-10 rounded-lg bg-gray-100 dark:bg-gray-800"></div>
                                                </div>
                                                <div class="space-y-2">
                                                    <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="h-10 rounded-lg bg-gray-100 dark:bg-gray-800"></div>
                                                </div>
                                                <div class="space-y-2">
                                                    <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="h-10 rounded-lg bg-gray-100 dark:bg-gray-800"></div>
                                                </div>
                                                <div class="space-y-2">
                                                    <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="h-10 rounded-lg bg-gray-100 dark:bg-gray-800"></div>
                                                </div>
                                            </div>
                                            <div class="mt-6 flex justify-end">
                                                <div class="h-10 w-32 rounded-lg bg-orange-200 dark:bg-orange-700/30"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contenido derecho -->
                    <div class="relative mt-8 md:mt-0">
                        <div class="inline-flex md:hidden items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-500 h-12 w-12 mb-4 shadow-lg shadow-orange-500/20">
                            <span class="text-lg font-bold text-white">2</span>
                        </div>
                        
                        <div class="rounded-xl bg-white p-1 shadow-xl transition-transform duration-300 hover:scale-[1.02] dark:bg-gray-800/90 dark:shadow-gray-700/10">
                            <div class="rounded-lg bg-white px-6 py-8 dark:bg-gray-800">
                                <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-500/20">
                                    <svg class="h-8 w-8 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                                
                                <h3 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">Creación de Envíos</h3>
                                
                                <p class="mb-6 text-gray-600 dark:text-gray-300">
                                    Genera envíos en segundos con nuestro formulario inteligente que predice campos y optimiza el proceso. Escanea códigos de barras o utiliza nuestra API para integraciones.
                                </p>
                                
                                <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                    <li class="flex items-center">
                                        <svg class="mr-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Importación masiva de datos</span>
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="mr-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Autocompletado de direcciones</span>
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="mr-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Códigos QR y etiquetas personalizadas</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Paso 3 -->
                <div class="relative md:grid md:grid-cols-2 md:items-center md:gap-16">
                    <!-- Indicador de paso -->
                    <div class="absolute left-1/2 top-8 z-10 hidden -translate-x-1/2 transform md:block">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-orange-500 to-amber-500 shadow-lg shadow-orange-500/20 dark:border-gray-800">
                            <span class="text-xl font-bold text-white">3</span>
                        </div>
                    </div>
                    
                    <!-- Contenido izquierdo -->
                    <div class="relative md:text-right">
                        <div class="inline-flex md:hidden items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-500 h-12 w-12 mb-4 shadow-lg shadow-orange-500/20">
                            <span class="text-lg font-bold text-white">3</span>
                        </div>
                        
                        <div class="rounded-xl bg-white p-1 shadow-xl transition-transform duration-300 hover:scale-[1.02] dark:bg-gray-800/90 dark:shadow-gray-700/10">
                            <div class="rounded-lg bg-white px-6 py-8 dark:bg-gray-800">
                                <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-500/20">
                                    <svg class="h-8 w-8 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                
                                <h3 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">Asignación de Repartidores</h3>
                                
                                <p class="mb-6 text-gray-600 dark:text-gray-300">
                                    Algoritmo de IA que calcula las rutas óptimas en tiempo real considerando tráfico, clima y patrón histórico de entregas para maximizar la eficiencia.
                                </p>
                                
                                <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Balanceo automático de cargas</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Predicción de tiempos de entrega</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Optimización multiparada</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Imagen/Ilustración derecha -->
                    <div class="mt-8 md:mt-0">
                        <div class="overflow-hidden rounded-xl bg-white p-2 shadow-xl dark:bg-gray-800/30">
                            <div class="relative rounded-lg bg-orange-50 dark:bg-gray-800">
                                <!-- Ilustración de asignación de repartidores -->
                                <div class="aspect-[4/3] overflow-hidden rounded-lg p-4">
                                    <!-- Mapa estilizado con rutas -->
                                    <div class="h-full w-full bg-blue-50 dark:bg-gray-900 rounded-lg overflow-hidden relative">
                                        <!-- Representación estilizada de un mapa -->
                                        <svg width="100%" height="100%" viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="400" height="300" fill="#f3f8ff" class="dark:fill-gray-900" />
                                            
                                            <!-- Calles del mapa -->
                                            <path d="M0,50 Q100,60 200,50 T400,70" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            <path d="M0,100 Q150,120 250,90 T400,110" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            <path d="M0,150 Q100,170 200,150 T400,170" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            <path d="M0,230 Q100,220 200,230 T400,210" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            
                                            <path d="M50,0 Q60,100 50,300" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            <path d="M150,0 Q140,150 150,300" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            <path d="M250,0 Q260,120 250,300" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            <path d="M350,0 Q340,150 350,300" fill="none" stroke="#e2e8f0" stroke-width="2" class="dark:stroke-gray-700"/>
                                            
                                            <!-- Rutas activas -->
                                            <path d="M80,30 C120,40 150,90 200,110 C250,130 300,110 330,160" fill="none" stroke="#f97316" stroke-width="3" stroke-dasharray="5,3"/>
                                            <path d="M150,260 C180,230 220,210 260,230 C300,250 330,240 350,200" fill="none" stroke="#0ea5e9" stroke-width="3" stroke-dasharray="5,3"/>
                                            <path d="M30,180 C60,150 90,130 120,150 C150,170 180,190 230,120" fill="none" stroke="#8b5cf6" stroke-width="3" stroke-dasharray="5,3"/>
                                            
                                            <!-- Puntos de entrega -->
                                            <circle cx="80" cy="30" r="6" fill="#f97316"/>
                                            <circle cx="200" cy="110" r="6" fill="#f97316"/>
                                            <circle cx="330" cy="160" r="8" fill="#f97316">
                                                <animate attributeName="opacity" values="1;0.6;1" dur="2s" repeatCount="indefinite"/>
                                            </circle>
                                            
                                            <circle cx="150" cy="260" r="6" fill="#0ea5e9"/>
                                            <circle cx="260" cy="230" r="6" fill="#0ea5e9"/>
                                            <circle cx="350" cy="200" r="8" fill="#0ea5e9">
                                                <animate attributeName="opacity" values="1;0.6;1" dur="2s" repeatCount="indefinite"/>
                                            </circle>
                                            
                                            <circle cx="30" cy="180" r="6" fill="#8b5cf6"/>
                                            <circle cx="120" cy="150" r="6" fill="#8b5cf6"/>
                                            <circle cx="230" cy="120" r="8" fill="#8b5cf6">
                                                <animate attributeName="opacity" values="1;0.6;1" dur="2s" repeatCount="indefinite"/>
                                            </circle>
                                            
                                            <!-- Iconos de vehículos -->
                                            <circle cx="140" cy="80" r="8" fill="#f97316" stroke="#fff" stroke-width="2"/>
                                            <circle cx="210" cy="220" r="8" fill="#0ea5e9" stroke="#fff" stroke-width="2"/>
                                            <circle cx="70" cy="160" r="8" fill="#8b5cf6" stroke="#fff" stroke-width="2"/>
                                        </svg>
                                        
                                        <!-- Leyenda -->
                                        <div class="absolute bottom-2 right-2 bg-white/80 dark:bg-gray-800/80 rounded p-2 text-xs">
                                            <div class="flex items-center space-x-1">
                                                <div class="h-3 w-3 rounded-full bg-orange-500"></div>
                                                <div class="h-2 w-12 rounded bg-gray-300 dark:bg-gray-600"></div>
                                            </div>
                                            <div class="flex items-center space-x-1 mt-1">
                                                <div class="h-3 w-3 rounded-full bg-blue-500"></div>
                                                <div class="h-2 w-12 rounded bg-gray-300 dark:bg-gray-600"></div>
                                            </div>
                                            <div class="flex items-center space-x-1 mt-1">
                                                <div class="h-3 w-3 rounded-full bg-purple-500"></div>
                                                <div class="h-2 w-12 rounded bg-gray-300 dark:bg-gray-600"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Paso 4 -->
                <div class="relative md:grid md:grid-cols-2 md:items-center md:gap-16">
                    <!-- Indicador de paso -->
                    <div class="absolute left-1/2 top-8 z-10 hidden -translate-x-1/2 transform md:block">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-orange-500 to-amber-500 shadow-lg shadow-orange-500/20 dark:border-gray-800">
                            <span class="text-xl font-bold text-white">4</span>
                        </div>
                    </div>
                    
                    <!-- Imagen/Ilustración izquierda -->
                    <div class="mt-8 md:mt-0">
                        <div class="overflow-hidden rounded-xl bg-white p-2 shadow-xl dark:bg-gray-800/30">
                            <div class="relative rounded-lg bg-orange-50 dark:bg-gray-800">
                                <!-- Ilustración de seguimiento y entrega -->
                                <div class="aspect-[4/3] overflow-hidden rounded-lg p-4">
                                    <!-- App móvil de seguimiento -->
                                    <div class="mx-auto h-full w-3/4 rounded-3xl bg-white p-3 shadow-lg dark:bg-gray-900">
                                        <div class="h-6 w-full rounded-full bg-gray-200 dark:bg-gray-800 relative">
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <div class="h-2 w-16 rounded-full bg-gray-300 dark:bg-gray-700"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-4 h-10 w-full rounded-lg bg-orange-100 dark:bg-orange-900/20 flex items-center px-3">
                                            <div class="h-6 w-6 rounded-full bg-orange-500"></div>
                                            <div class="ml-2 h-4 w-24 rounded bg-gray-200 dark:bg-gray-700"></div>
                                        </div>
                                        
                                        <div class="mt-4 h-32 w-full rounded-lg bg-blue-50 dark:bg-gray-800 p-2">
                                            <div class="h-full w-full rounded bg-white dark:bg-gray-900 p-2">
                                                <!-- Mini mapa estilizado -->
                                                <svg width="100%" height="100%" viewBox="0 0 200 150" xmlns="http://www.w3.org/2000/svg">
                                                    <rect width="200" height="150" fill="#f3f8ff" class="dark:fill-gray-800" />
                                                    
                                                    <!-- Calles simplificadas -->
                                                    <path d="M0,30 L200,30" stroke="#e2e8f0" stroke-width="1" class="dark:stroke-gray-700"/>
                                                    <path d="M0,70 L200,70" stroke="#e2e8f0" stroke-width="1" class="dark:stroke-gray-700"/>
                                                    <path d="M0,110 L200,110" stroke="#e2e8f0" stroke-width="1" class="dark:stroke-gray-700"/>
                                                    
                                                    <path d="M40,0 L40,150" stroke="#e2e8f0" stroke-width="1" class="dark:stroke-gray-700"/>
                                                    <path d="M100,0 L100,150" stroke="#e2e8f0" stroke-width="1" class="dark:stroke-gray-700"/>
                                                    <path d="M160,0 L160,150" stroke="#e2e8f0" stroke-width="1" class="dark:stroke-gray-700"/>
                                                    
                                                    <!-- Ruta activa -->
                                                    <path d="M30,40 L100,40 L100,90 L160,90 L160,120" stroke="#f97316" stroke-width="2" stroke-dasharray="3,2"/>
                                                    
                                                    <!-- Puntos -->
                                                    <circle cx="30" cy="40" r="3" fill="#f97316"/>
                                                    <circle cx="100" cy="90" r="3" fill="#f97316"/>
                                                    <circle cx="160" cy="120" r="5" fill="#f97316">
                                                        <animate attributeName="opacity" values="1;0.6;1" dur="1.5s" repeatCount="indefinite"/>
                                                    </circle>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-4 space-y-2">
                                            <div class="flex items-center">
                                                <div class="h-6 w-6 rounded-full bg-green-500 flex-shrink-0"></div>
                                                <div class="ml-2 h-4 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                            </div>
                                            <div class="h-12 w-full rounded-lg bg-gray-100 dark:bg-gray-800 p-2 flex items-center">
                                                <div class="h-8 w-8 rounded-full bg-orange-200 dark:bg-orange-900/30"></div>
                                                <div class="ml-2">
                                                    <div class="h-3 w-16 rounded bg-gray-300 dark:bg-gray-700"></div>
                                                    <div class="mt-1 h-3 w-24 rounded bg-gray-200 dark:bg-gray-600"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contenido derecho -->
                    <div class="relative mt-8 md:mt-0">
                        <div class="inline-flex md:hidden items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-500 h-12 w-12 mb-4 shadow-lg shadow-orange-500/20">
                            <span class="text-lg font-bold text-white">4</span>
                        </div>
                        
                        <div class="rounded-xl bg-white p-1 shadow-xl transition-transform duration-300 hover:scale-[1.02] dark:bg-gray-800/90 dark:shadow-gray-700/10">
                            <div class="rounded-lg bg-white px-6 py-8 dark:bg-gray-800">
                                <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-500/20">
                                    <svg class="h-8 w-8 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                    </svg>
                                </div>
                                
                                <h3 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">Seguimiento y Entrega</h3>
                                
                                <p class="mb-6 text-gray-600 dark:text-gray-300">
                                    Plataforma móvil para clientes que muestra la ubicación exacta de los paquetes con ETA preciso y acceso a toda la información del repartidor y del envío.
                                </p>
                                
                                <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                    <li class="flex items-center">
                                        <svg class="mr-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Seguimiento en tiempo real</span>
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="mr-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Comunicación directa con repartidor</span>
                                    </li>
                                    <li class="flex items-center">
                                        <svg class="mr-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Confirmación digital con firma y foto</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Paso 5 -->
                <div class="relative md:grid md:grid-cols-2 md:items-center md:gap-16">
                    <!-- Indicador de paso -->
                    <div class="absolute left-1/2 top-8 z-10 hidden -translate-x-1/2 transform md:block">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full border-4 border-white bg-gradient-to-br from-orange-500 to-amber-500 shadow-lg shadow-orange-500/20 dark:border-gray-800">
                            <span class="text-xl font-bold text-white">5</span>
                        </div>
                    </div>
                    
                    <!-- Contenido izquierdo -->
                    <div class="relative md:text-right">
                        <div class="inline-flex md:hidden items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-500 h-12 w-12 mb-4 shadow-lg shadow-orange-500/20">
                            <span class="text-lg font-bold text-white">5</span>
                        </div>
                        
                        <div class="rounded-xl bg-white p-1 shadow-xl transition-transform duration-300 hover:scale-[1.02] dark:bg-gray-800/90 dark:shadow-gray-700/10">
                            <div class="rounded-lg bg-white px-6 py-8 dark:bg-gray-800">
                                <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-500/20">
                                    <svg class="h-8 w-8 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                
                                <h3 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">Análisis y Reportes</h3>
                                
                                <p class="mb-6 text-gray-600 dark:text-gray-300">
                                    Dashboards interactivos con aprendizaje automático que identifican patrones, predicen tendencias y ofrecen recomendaciones prácticas para optimizar operaciones.
                                </p>
                                
                                <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-300">
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>KPIs personalizables en tiempo real</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Análisis predictivo de demanda</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                    <li class="flex items-center justify-end md:justify-end">
                                        <span>Métricas de satisfacción del cliente</span>
                                        <svg class="ml-2 h-5 w-5 flex-shrink-0 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Imagen/Ilustración derecha -->
                    <div class="mt-8 md:mt-0">
                        <div class="overflow-hidden rounded-xl bg-white p-2 shadow-xl dark:bg-gray-800/30">
                            <div class="relative rounded-lg bg-orange-50 dark:bg-gray-800">
                                <!-- Ilustración de análisis y reportes -->
                                <div class="aspect-[4/3] overflow-hidden rounded-lg p-4">
                                    <div class="flex h-8 items-center justify-between">
                                        <div class="flex space-x-2">
                                            <div class="h-3 w-3 rounded-full bg-red-400"></div>
                                            <div class="h-3 w-3 rounded-full bg-yellow-400"></div>
                                            <div class="h-3 w-3 rounded-full bg-green-400"></div>
                                        </div>
                                        <div class="flex space-x-3">
                                            <div class="h-5 w-16 rounded bg-gray-200 dark:bg-gray-700"></div>
                                            <div class="h-5 w-16 rounded bg-gray-200 dark:bg-gray-700"></div>
                                            <div class="h-5 w-16 rounded bg-gray-200 dark:bg-gray-700"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 grid grid-cols-3 gap-3">
                                        <div class="col-span-2 rounded-lg bg-white p-3 dark:bg-gray-900 shadow">
                                            <div class="mb-2 flex justify-between items-center">
                                                <div class="h-5 w-32 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="flex space-x-2">
                                                    <div class="h-4 w-8 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                    <div class="h-4 w-8 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                </div>
                                            </div>
                                            
                                            <!-- Gráfico de barras simulado -->
                                            <div class="h-32 w-full flex items-end justify-between px-2">
                                                <div class="h-60% w-6 rounded-t bg-orange-400"></div>
                                                <div class="h-75% w-6 rounded-t bg-orange-400"></div>
                                                <div class="h-45% w-6 rounded-t bg-orange-400"></div>
                                                <div class="h-90% w-6 rounded-t bg-orange-400"></div>
                                                <div class="h-60% w-6 rounded-t bg-orange-400"></div>
                                                <div class="h-75% w-6 rounded-t bg-orange-400"></div>
                                                <div class="h-50% w-6 rounded-t bg-orange-400"></div>
                                                <div class="h-80% w-6 rounded-t bg-orange-400"></div>
                                            </div>
                                            
                                            <div class="mt-2 grid grid-cols-8 gap-1 px-2">
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="h-2 w-full rounded bg-gray-200 dark:bg-gray-700"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-span-1 space-y-3">
                                            <div class="rounded-lg bg-white p-3 dark:bg-gray-900 shadow">
                                                <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="mt-2 flex items-center">
                                                    <div class="text-2xl font-bold text-orange-500">95%</div>
                                                    <div class="ml-2 h-4 w-10 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                </div>
                                                <div class="mt-1 h-2 w-full rounded-full bg-gray-100 dark:bg-gray-800">
                                                    <div class="h-full w-[95%] rounded-full bg-orange-500"></div>
                                                </div>
                                            </div>
                                            
                                            <div class="rounded-lg bg-white p-3 dark:bg-gray-900 shadow">
                                                <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="mt-2 flex items-center">
                                                    <div class="text-2xl font-bold text-green-500">87%</div>
                                                    <div class="ml-2 h-4 w-10 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                </div>
                                                <div class="mt-1 h-2 w-full rounded-full bg-gray-100 dark:bg-gray-800">
                                                    <div class="h-full w-[87%] rounded-full bg-green-500"></div>
                                                </div>
                                            </div>
                                            
                                            <div class="rounded-lg bg-white p-3 dark:bg-gray-900 shadow">
                                                <div class="h-4 w-20 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                <div class="mt-2 flex items-center">
                                                    <div class="text-2xl font-bold text-blue-500">78%</div>
                                                    <div class="ml-2 h-4 w-10 rounded bg-gray-200 dark:bg-gray-700"></div>
                                                </div>
                                                <div class="mt-1 h-2 w-full rounded-full bg-gray-100 dark:bg-gray-800">
                                                    <div class="h-full w-[78%] rounded-full bg-blue-500"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CTA Final con efecto de vidrio -->
            <div class="relative mt-24">
                <div class="absolute -inset-4 rounded-xl bg-gradient-to-r from-orange-500/20 to-amber-500/20 blur-xl"></div>
                <div class="relative overflow-hidden rounded-xl bg-white/10 backdrop-blur-xl dark:bg-gray-900/50">
                    <div class="absolute -bottom-8 -right-8 h-32 w-32 rounded-full bg-orange-500/20 blur-xl"></div>
                    <div class="absolute -top-8 -left-8 h-32 w-32 rounded-full bg-blue-500/20 blur-xl"></div>
                    
                    <div class="relative px-6 py-10 sm:py-12 sm:px-12">
                        <div class="text-center">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white sm:text-3xl">
                                ¿Listo para transformar tus entregas?
                            </h3>
                            <p class="mx-auto mt-3 max-w-xl text-lg text-gray-600 dark:text-gray-300">
                                Comienza ahora y experimenta la potencia de MultiPackage con nuestra versión de prueba gratuita por 14 días.
                            </p>
                            
                            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                                <a 
                                    href="#pricing" 
                                    class="group relative overflow-hidden rounded-lg bg-gradient-to-r from-orange-500 to-amber-500 px-8 py-4 text-center font-medium text-white shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-orange-500/20 w-full sm:w-auto"
                                >
                                    <span class="relative z-10">Comenzar ahora</span>
                                    <span class="absolute inset-0 z-0 translate-y-full bg-gradient-to-r from-amber-500 to-orange-500 transition-transform duration-300 group-hover:translate-y-0"></span>
                                </a>
                                
                                <a 
                                    href="#contact" 
                                    class="group rounded-lg border border-gray-300 bg-white px-8 py-4 text-center font-medium text-gray-700 backdrop-blur-sm transition-all duration-300 hover:border-orange-500/30 hover:bg-orange-50 hover:text-orange-600 dark:border-gray-700 dark:bg-gray-800/30 dark:text-gray-200 dark:hover:border-orange-500/30 dark:hover:bg-gray-800/50 dark:hover:text-orange-400 w-full sm:w-auto"
                                >
                                    Contactar con ventas
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</template>