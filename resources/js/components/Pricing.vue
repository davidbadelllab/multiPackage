<template>
   <section id="pricing" class="relative overflow-hidden py-24 lg:py-32">
    <!-- Fondo con gradiente y elementos decorativos -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-orange-50 dark:from-gray-900 dark:via-gray-900 dark:to-gray-900"></div>
        <div class="absolute bottom-0 left-0 h-96 w-96 rounded-full bg-orange-300/10 blur-3xl dark:bg-orange-500/5"></div>
        <div class="absolute right-0 top-0 h-96 w-96 rounded-full bg-blue-300/10 blur-3xl dark:bg-blue-500/5"></div>
        
        <!-- Patrón de fondo sutil -->
        <div class="absolute inset-0 opacity-5">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <pattern id="gridPattern" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M0 0 L40 0 L40 40 L0 40 Z" fill="none" stroke="currentColor" stroke-width="0.5" class="text-orange-500/30"></path>
                </pattern>
                <rect width="100%" height="100%" fill="url(#gridPattern)" />
            </svg>
        </div>
    </div>
    
    <div class="container relative z-10 mx-auto px-6 sm:px-8 lg:px-12">
        <!-- Encabezado de sección -->
        <div class="mb-20 text-center">
            <div class="inline-flex items-center rounded-full bg-gradient-to-r from-orange-100 to-orange-50 px-4 py-1.5 text-sm font-medium text-orange-600 dark:from-orange-500/20 dark:to-orange-500/10 dark:text-orange-400">
                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Precios transparentes
            </div>
            
            <h2 class="mt-6 text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl md:text-5xl">
                Planes adaptados a tus <span class="bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent dark:from-orange-400 dark:to-amber-500">necesidades</span>
            </h2>
            
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-gray-600 dark:text-gray-300">
                Escoge el plan que mejor se adapte a tu empresa. Sin costos ocultos ni sorpresas.
            </p>
        </div>
        
        <!-- Toggle con diseño mejorado -->
        <div class="relative mx-auto mb-16 flex max-w-xs items-center justify-center">
            <div class="absolute -inset-8 rounded-full bg-orange-200/20 blur-xl dark:bg-orange-900/10"></div>
            <div class="relative flex items-center rounded-full bg-white p-1 shadow-md dark:bg-gray-800">
                <span id="monthly" class="cursor-pointer rounded-full bg-orange-500 px-4 py-2 text-sm font-medium text-white">Mensual</span>
                <span id="annual" class="cursor-pointer px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300">Anual</span>
            </div>
            <div class="relative ml-4 rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800 dark:bg-green-900/30 dark:text-green-400">
                20% Ahorro
            </div>
        </div>
        
        <!-- Planes de precios con diseño mejorado -->
        <div class="relative mx-auto grid max-w-6xl gap-8 sm:gap-10 lg:grid-cols-3">
            <!-- Plan Starter -->
            <div class="group relative flex flex-col overflow-hidden rounded-2xl p-1 transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-b from-gray-200/70 to-gray-100/40 dark:from-gray-800/40 dark:to-gray-900/60"></div>
                <div class="relative flex h-full flex-col overflow-hidden rounded-xl bg-white p-8 shadow-xl dark:bg-gray-900">
                    <div class="mb-8 flex items-center justify-between">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Starter</h3>
                        <div class="rounded-full bg-orange-100 px-4 py-1.5 text-xs font-semibold text-orange-600 dark:bg-orange-900/20 dark:text-orange-400">
                            Popular
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <div class="flex items-end">
                            <span class="text-5xl font-extrabold text-gray-900 dark:text-white">$49</span>
                            <span class="ml-1 text-lg font-medium text-gray-500 dark:text-gray-400">/mes</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Para empresas que están comenzando con entregas a domicilio</p>
                    </div>
                    
                    <div class="mb-8 space-y-4">
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Hasta 2 sucursales</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Hasta 5 repartidores</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">500 entregas mensuales</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Seguimiento básico</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Soporte por email</p>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <button class="group relative w-full overflow-hidden rounded-xl border-2 border-orange-500 bg-white px-5 py-3 text-base font-semibold text-orange-500 transition-all duration-300 hover:text-white dark:bg-transparent dark:text-orange-400">
                            <span class="relative z-10">Comenzar ahora</span>
                            <span class="absolute inset-0 z-0 translate-y-full bg-orange-500 transition-transform duration-300 group-hover:translate-y-0"></span>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Plan Professional - Destacado -->
            <div class="group relative flex flex-col overflow-hidden rounded-2xl p-1 transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl lg:scale-105">
                <div class="absolute inset-0 bg-gradient-to-b from-orange-500 to-amber-500"></div>
                <div class="absolute -right-16 -top-16 h-32 w-32 rounded-full bg-orange-300 opacity-30 blur-xl"></div>
                <div class="absolute -left-16 -bottom-16 h-48 w-48 rounded-full bg-amber-300 opacity-20 blur-xl"></div>
                
                <div class="relative flex h-full flex-col overflow-hidden rounded-xl bg-white p-8 shadow-xl dark:bg-gray-900">
                    <div class="absolute -right-4 -top-4 rotate-12 transform rounded-lg bg-orange-500 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white shadow-lg dark:bg-orange-600">
                        Recomendado
                    </div>
                    
                    <div class="mb-8 flex items-center justify-between">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Professional</h3>
                    </div>
                    
                    <div class="mb-8">
                        <div class="flex items-end">
                            <span class="text-5xl font-extrabold text-gray-900 dark:text-white">$99</span>
                            <span class="ml-1 text-lg font-medium text-gray-500 dark:text-gray-400">/mes</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Para negocios en crecimiento con más volumen de entregas</p>
                    </div>
                    
                    <div class="mb-8 space-y-4">
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Hasta 5 sucursales</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Hasta 15 repartidores</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">2,000 entregas mensuales</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Seguimiento en tiempo real</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Notificaciones automáticas</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Soporte prioritario</p>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <button class="group relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-5 py-3 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:shadow-orange-500/25">
                            <span class="relative z-10">Comenzar ahora</span>
                            <span class="absolute inset-0 z-0 translate-y-full bg-gradient-to-r from-amber-500 to-orange-500 transition-transform duration-300 group-hover:translate-y-0"></span>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Plan Enterprise -->
            <div class="group relative flex flex-col overflow-hidden rounded-2xl p-1 transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-b from-gray-200/70 to-gray-100/40 dark:from-gray-800/40 dark:to-gray-900/60"></div>
                <div class="relative flex h-full flex-col overflow-hidden rounded-xl bg-white p-8 shadow-xl dark:bg-gray-900">
                    <div class="mb-8 flex items-center justify-between">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Enterprise</h3>
                        <div class="rounded-full bg-blue-100 px-4 py-1.5 text-xs font-semibold text-blue-600 dark:bg-blue-900/20 dark:text-blue-400">
                            Avanzado
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <div class="flex items-end">
                            <span class="text-5xl font-extrabold text-gray-900 dark:text-white">$249</span>
                            <span class="ml-1 text-lg font-medium text-gray-500 dark:text-gray-400">/mes</span>
                        </div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Para grandes empresas con altos volúmenes de entregas</p>
                    </div>
                    
                    <div class="mb-8 space-y-4">
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Sucursales ilimitadas</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Repartidores ilimitados</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Entregas ilimitadas</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Analíticas avanzadas</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">API personalizable</p>
                        </div>
                        <div class="flex items-center">
                            <div class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="ml-3 text-base font-medium text-gray-700 dark:text-gray-300">Soporte 24/7</p>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <button class="group relative w-full overflow-hidden rounded-xl border-2 border-orange-500 bg-white px-5 py-3 text-base font-semibold text-orange-500 transition-all duration-300 hover:text-white dark:bg-transparent dark:text-orange-400">
                            <span class="relative z-10">Comenzar ahora</span>
                            <span class="absolute inset-0 z-0 translate-y-full bg-orange-500 transition-transform duration-300 group-hover:translate-y-0"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Información adicional con diseño mejorado -->
        <div class="mx-auto mt-20 max-w-3xl rounded-2xl bg-white p-2 shadow-xl dark:bg-gray-900/60">
            <div class="rounded-xl bg-gray-50 p-8 dark:bg-gray-800/50">
                <div class="flex flex-col items-center md:flex-row md:justify-between">
                    <div class="mb-6 max-w-lg md:mb-0">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">¿Necesitas una solución personalizada?</h3>
                        <p class="mt-2 text-gray-600 dark:text-gray-300">
                            Contáctanos para obtener un plan a la medida de tus necesidades específicas.
                        </p>
                    </div>
                    <a href="#contact" class="group relative overflow-hidden rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 px-6 py-3 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:shadow-orange-500/25">
                        <span class="relative z-10">Contactar ventas</span>
                        <span class="absolute inset-0 z-0 translate-y-full bg-gradient-to-r from-amber-500 to-orange-500 transition-transform duration-300 group-hover:translate-y-0"></span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Sección de Preguntas Frecuentes con diseño mejorado -->
        <div class="mt-24">
            <div class="mb-12 text-center">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Preguntas Frecuentes</h3>
                <p class="mx-auto mt-4 max-w-2xl text-gray-600 dark:text-gray-300">
                    Respuestas a las dudas más comunes sobre nuestros servicios y planes.
                </p>
            </div>
            
            <div class="mx-auto grid max-w-3xl gap-6">
                <!-- Pregunta 1 -->
                <div class="group overflow-hidden rounded-xl bg-white p-1 shadow-lg transition-all duration-300 hover:shadow-xl dark:bg-gray-900/80">
                    <div class="rounded-lg bg-white p-6 dark:bg-gray-900">
                        <div class="flex items-center justify-between">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">¿Puedo cambiar de plan en cualquier momento?</h4>
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 text-gray-600 dark:text-gray-300">
                            <p>
                                Sí, puedes actualizar o degradar tu plan en cualquier momento. Los cambios se aplican al inicio del siguiente ciclo de facturación. No hay penalizaciones por cambiar de plan y conservarás todos tus datos y configuraciones.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Pregunta 2 -->
                <div class="group overflow-hidden rounded-xl bg-white p-1 shadow-lg transition-all duration-300 hover:shadow-xl dark:bg-gray-900/80">
                    <div class="rounded-lg bg-white p-6 dark:bg-gray-900">
                        <div class="flex items-center justify-between">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">¿Ofrecen un período de prueba?</h4>
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 text-gray-600 dark:text-gray-300">
                            <p>
                                Sí, ofrecemos un período de prueba gratuito de 14 días para todos nuestros planes. Durante este período, tendrás acceso completo a todas las características del plan seleccionado sin compromiso de pago.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Pregunta 3 -->
                <div class="group overflow-hidden rounded-xl bg-white p-1 shadow-lg transition-all duration-300 hover:shadow-xl dark:bg-gray-900/80">
                    <div class="rounded-lg bg-white p-6 dark:bg-gray-900">
                        <div class="flex items-center justify-between">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">¿Qué métodos de pago aceptan?</h4>
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 text-gray-600 dark:text-gray-300">
                            <p>
                                Aceptamos todas las principales tarjetas de crédito (Visa, Mastercard, American Express), PayPal y transferencias bancarias para planes anuales. Para clientes Enterprise, también ofrecemos opciones de facturación personalizadas.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Pregunta 4 -->
                <div class="group overflow-hidden rounded-xl bg-white p-1 shadow-lg transition-all duration-300 hover:shadow-xl dark:bg-gray-900/80">
                    <div class="rounded-lg bg-white p-6 dark:bg-gray-900">
                        <div class="flex items-center justify-between">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">¿Ofrecen soporte técnico?</h4>
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/20">
                                <svg class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 text-gray-600 dark:text-gray-300">
                            <p>
                                Todos nuestros planes incluyen soporte técnico. El plan Starter incluye soporte por email con tiempo de respuesta de 24 horas. El plan Professional incluye soporte prioritario con tiempo de respuesta de 12 horas. El plan Enterprise incluye soporte 24/7 por email, chat y teléfono.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</template>

<script setup>
// Toggle functionality for monthly/annual pricing could be added here
</script>