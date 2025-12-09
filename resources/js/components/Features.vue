<template>
<section id="features" class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-gray-900 to-black py-24 lg:py-32">
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0 z-0">
        <div class="absolute -right-40 top-20 h-96 w-96 rounded-full bg-blue-600/10 blur-3xl"></div>
        <div class="absolute -left-32 bottom-10 h-[30rem] w-[30rem] rounded-full bg-orange-500/10 blur-3xl"></div>
        
        <!-- Patrón de puntos -->
        <div class="absolute inset-0 opacity-20">
            <div class="h-full w-full" style="background-image: radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.15) 1px, transparent 0); background-size: 24px 24px;"></div>
        </div>
    </div>
    
    <div class="container relative z-10 mx-auto px-6 sm:px-8 lg:px-12">
        <!-- Encabezado de la sección -->
        <div class="mb-20 text-center">
            <div class="inline-flex items-center rounded-full bg-gradient-to-r from-orange-500/10 to-orange-500/5 px-4 py-1.5 text-sm font-medium text-orange-400">
                <span class="relative flex h-3 w-3 mr-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex h-3 w-3 rounded-full bg-orange-500"></span>
                </span>
                Tecnología de vanguardia
            </div>
            
            <h2 class="mt-6 bg-gradient-to-r from-white to-gray-300 bg-clip-text text-3xl font-extrabold tracking-tight text-transparent sm:text-4xl md:text-5xl">
                Características que <span class="bg-gradient-to-r from-orange-400 to-amber-500 bg-clip-text">revolucionan</span> la entrega de paquetes
            </h2>
            
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-gray-300">
                Nuestra plataforma integra las tecnologías más avanzadas para hacer que la gestión de entregas sea 
                más eficiente, más transparente y más rentable para todo tipo de negocios.
            </p>
        </div>
        
        <!-- Grid de características -->
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <!-- Feature 1 -->
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800/40 to-gray-900/40 p-1 backdrop-blur-sm transition-all duration-300 hover:scale-[1.02] hover:from-orange-500/10 hover:to-orange-500/5">
                <div class="h-full rounded-lg bg-gray-900/80 p-8 transition-colors duration-300 group-hover:bg-gray-900/90">
                    <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-orange-500/10 blur-3xl transition-all duration-500 group-hover:bg-orange-500/20 group-hover:blur-2xl"></div>
                    
                    <div class="relative">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-r from-orange-500/20 to-orange-500/10 p-3 shadow-lg shadow-orange-900/10">
                            <svg class="h-8 w-8 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        
                        <h3 class="mb-4 text-xl font-bold text-white">Seguimiento en Tiempo Real</h3>
                        
                        <p class="mb-6 text-gray-300">
                            Proporciona a tus clientes actualizaciones en vivo con precisión GPS para cada paquete, 
                            con historial de ubicación e información detallada del repartidor.
                        </p>
                        
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Precisión GPS de alta resolución
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Actualizaciones cada 30 segundos
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Compartible con destinatarios
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800/40 to-gray-900/40 p-1 backdrop-blur-sm transition-all duration-300 hover:scale-[1.02] hover:from-blue-500/10 hover:to-blue-500/5">
                <div class="h-full rounded-lg bg-gray-900/80 p-8 transition-colors duration-300 group-hover:bg-gray-900/90">
                    <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-blue-500/10 blur-3xl transition-all duration-500 group-hover:bg-blue-500/20 group-hover:blur-2xl"></div>
                    
                    <div class="relative">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-r from-blue-500/20 to-blue-500/10 p-3 shadow-lg shadow-blue-900/10">
                            <svg class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        
                        <h3 class="mb-4 text-xl font-bold text-white">Gestión Multi-Sucursal</h3>
                        
                        <p class="mb-6 text-gray-300">
                            Panel de control unificado para gestionar todas tus sucursales, con asignación
                            inteligente de repartidores y optimización automática de rutas.
                        </p>
                        
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Gestión de inventario centralizada
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Permisos por rol personalizable
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Balanceo de carga automático
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800/40 to-gray-900/40 p-1 backdrop-blur-sm transition-all duration-300 hover:scale-[1.02] hover:from-green-500/10 hover:to-green-500/5">
                <div class="h-full rounded-lg bg-gray-900/80 p-8 transition-colors duration-300 group-hover:bg-gray-900/90">
                    <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-green-500/10 blur-3xl transition-all duration-500 group-hover:bg-green-500/20 group-hover:blur-2xl"></div>
                    
                    <div class="relative">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-r from-green-500/20 to-green-500/10 p-3 shadow-lg shadow-green-900/10">
                            <svg class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        
                        <h3 class="mb-4 text-xl font-bold text-white">Confirmación de Entrega</h3>
                        
                        <p class="mb-6 text-gray-300">
                            Sistema avanzado de verificación con firmas digitales, captura de fotos
                            georreferenciadas y códigos QR para entregas 100% verificables.
                        </p>
                        
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Firmas biométricas seguras
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Verificación facial opcional
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Certificación blockchain
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Feature 4 -->
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800/40 to-gray-900/40 p-1 backdrop-blur-sm transition-all duration-300 hover:scale-[1.02] hover:from-purple-500/10 hover:to-purple-500/5">
                <div class="h-full rounded-lg bg-gray-900/80 p-8 transition-colors duration-300 group-hover:bg-gray-900/90">
                    <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-purple-500/10 blur-3xl transition-all duration-500 group-hover:bg-purple-500/20 group-hover:blur-2xl"></div>
                    
                    <div class="relative">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-r from-purple-500/20 to-purple-500/10 p-3 shadow-lg shadow-purple-900/10">
                            <svg class="h-8 w-8 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        
                        <h3 class="mb-4 text-xl font-bold text-white">Analíticas Avanzadas</h3>
                        
                        <p class="mb-6 text-gray-300">
                            Inteligencia artificial que analiza patrones de entrega, predice demanda y 
                            recomienda estrategias para optimizar recursos y rutas.
                        </p>
                        
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Dashboards personalizables
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Predicción de picos de demanda
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Exportación en múltiples formatos
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Feature 5 -->
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800/40 to-gray-900/40 p-1 backdrop-blur-sm transition-all duration-300 hover:scale-[1.02] hover:from-red-500/10 hover:to-red-500/5">
                <div class="h-full rounded-lg bg-gray-900/80 p-8 transition-colors duration-300 group-hover:bg-gray-900/90">
                    <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-red-500/10 blur-3xl transition-all duration-500 group-hover:bg-red-500/20 group-hover:blur-2xl"></div>
                    
                    <div class="relative">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-r from-red-500/20 to-red-500/10 p-3 shadow-lg shadow-red-900/10">
                            <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        
                        <h3 class="mb-4 text-xl font-bold text-white">Notificaciones Inteligentes</h3>
                        
                        <p class="mb-6 text-gray-300">
                            Sistema multicanal (email, SMS, push, WhatsApp) que envía notificaciones
                            personalizadas según preferencias del cliente y contexto de la entrega.
                        </p>
                        
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Integración con WhatsApp Business
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Personalización por marca
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Alertas de voz interactivas
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Feature 6 -->
            <div class="group relative overflow-hidden rounded-xl bg-gradient-to-br from-gray-800/40 to-gray-900/40 p-1 backdrop-blur-sm transition-all duration-300 hover:scale-[1.02] hover:from-yellow-500/10 hover:to-yellow-500/5">
                <div class="h-full rounded-lg bg-gray-900/80 p-8 transition-colors duration-300 group-hover:bg-gray-900/90">
                    <div class="absolute -right-20 -top-20 h-40 w-40 rounded-full bg-yellow-500/10 blur-3xl transition-all duration-500 group-hover:bg-yellow-500/20 group-hover:blur-2xl"></div>
                    
                    <div class="relative">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-r from-yellow-500/20 to-yellow-500/10 p-3 shadow-lg shadow-yellow-900/10">
                            <svg class="h-8 w-8 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        
                        <h3 class="mb-4 text-xl font-bold text-white">Gestión de Excepciones</h3>
                        
                        <p class="mb-6 text-gray-300">
                            Flujos de trabajo automatizados para manejar incidencias, con 
                            resolución asistida que propone acciones correctivas inmediatas.
                        </p>
                        
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Resolución automatizada de casos
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Reruteo inteligente de paquetes
                            </li>
                            <li class="flex items-center">
                                <svg class="mr-2 h-4 w-4 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Historial completo de incidencias
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- CTA -->
        <div class="mx-auto mt-20 max-w-3xl rounded-2xl bg-gradient-to-r from-gray-800/50 to-gray-900/50 p-1 backdrop-blur-sm">
            <div class="rounded-xl bg-gradient-to-br from-gray-900 to-black p-8 sm:p-10">
                <div class="flex flex-col items-center justify-between gap-8 sm:flex-row">
                    <div>
                        <h3 class="text-2xl font-bold text-white">¿Listo para revolucionar tus entregas?</h3>
                        <p class="mt-2 text-gray-300">Prueba nuestra plataforma durante 30 días sin costo.</p>
                    </div>
                    <a 
                        href="#demo" 
                        class="group relative overflow-hidden rounded-lg bg-gradient-to-r from-orange-500 to-amber-500 px-8 py-4 text-center font-medium text-white shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-orange-500/20"
                    >
                        <span class="relative z-10">Solicitar demo</span>
                        <span class="absolute inset-0 z-0 translate-y-full bg-gradient-to-r from-amber-500 to-orange-500 transition-transform duration-300 group-hover:translate-y-0"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
</template>