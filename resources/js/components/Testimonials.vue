<template>
    <section class="relative overflow-hidden py-24 lg:py-32">
    <!-- Fondo con gradiente y elementos decorativos -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-50 to-orange-50 dark:from-gray-900 dark:via-gray-900 dark:to-gray-900"></div>
        <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-orange-300/10 blur-3xl dark:bg-orange-500/5"></div>
        <div class="absolute right-0 top-0 h-80 w-80 rounded-full bg-blue-300/10 blur-3xl dark:bg-blue-500/5"></div>
        
        <!-- Patrón de citas sutiles en el fondo -->
        <div class="absolute inset-0 opacity-5">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <pattern id="quotePattern" width="160" height="160" patternUnits="userSpaceOnUse">
                    <path d="M40,20 Q60,0 80,20 L80,60 Q60,80 40,60 Z" fill="currentColor" class="text-orange-500"></path>
                </pattern>
                <rect width="100%" height="100%" fill="url(#quotePattern)" />
            </svg>
        </div>
    </div>
    
    <div class="container relative z-10 mx-auto px-6 sm:px-8 lg:px-12">
        <!-- Encabezado de sección -->
        <div class="mb-20 text-center">
            <div class="inline-flex items-center rounded-full bg-gradient-to-r from-orange-100 to-orange-50 px-4 py-1.5 text-sm font-medium text-orange-600 dark:from-orange-500/20 dark:to-orange-500/10 dark:text-orange-400">
                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
                Testimonios verificados
            </div>
            
            <h2 class="mt-6 text-3xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-4xl md:text-5xl">
                Lo que dicen <span class="bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent dark:from-orange-400 dark:to-amber-500">nuestros clientes</span>
            </h2>
            
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-gray-600 dark:text-gray-300">
                Empresas de todos los tamaños han transformado su experiencia de entrega gracias a nuestra plataforma inteligente.
            </p>
        </div>

        <!-- Estadísticas destacadas -->
        <div class="mb-16 grid grid-cols-2 gap-4 md:grid-cols-4">
            <div class="rounded-xl bg-white p-6 text-center shadow-xl dark:bg-gray-800/90">
                <div class="text-3xl font-bold text-orange-500">98%</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Satisfacción cliente</div>
            </div>
            <div class="rounded-xl bg-white p-6 text-center shadow-xl dark:bg-gray-800/90">
                <div class="text-3xl font-bold text-orange-500">35%</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Reducción de costos</div>
            </div>
            <div class="rounded-xl bg-white p-6 text-center shadow-xl dark:bg-gray-800/90">
                <div class="text-3xl font-bold text-orange-500">5,000+</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Empresas activas</div>
            </div>
            <div class="rounded-xl bg-white p-6 text-center shadow-xl dark:bg-gray-800/90">
                <div class="text-3xl font-bold text-orange-500">10M+</div>
                <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Entregas mensuales</div>
            </div>
        </div>
        
        <!-- Carrusel de testimonios -->
        <div class="grid gap-8 md:grid-cols-6 lg:grid-cols-12">
            <!-- Testimonio destacado - ocupa 6 columnas en md y 8 en lg -->
            <div class="md:col-span-6 lg:col-span-8">
                <div class="relative h-full">
                    <!-- Comillas decorativas -->
                    <div class="absolute -left-6 -top-6 h-12 w-12 text-orange-300 opacity-50 dark:text-orange-600">
                        <svg fill="currentColor" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10,8H6a2,2,0,0,0-2,2v4a2,2,0,0,0,2,2h4v6H6a6,6,0,0,1-6-6V10A6,6,0,0,1,6,4h4Zm16,0H22a2,2,0,0,0-2,2v4a2,2,0,0,0,2,2h4v6H22a6,6,0,0,1-6-6V10a6,6,0,0,1,6-6h4Z"/>
                        </svg>
                    </div>
                    
                    <div class="group relative h-full overflow-hidden rounded-2xl bg-white p-1 shadow-xl transition-all duration-300 hover:shadow-2xl dark:bg-gray-800/90">
                        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-orange-100 opacity-30 blur-3xl transition-all duration-700 group-hover:bg-orange-200 dark:bg-orange-900/30 dark:group-hover:bg-orange-900/40"></div>
                        <div class="absolute -bottom-10 -left-10 h-40 w-40 rounded-full bg-blue-100 opacity-30 blur-3xl transition-all duration-700 group-hover:bg-blue-200 dark:bg-blue-900/30 dark:group-hover:bg-blue-900/40"></div>
                        
                        <div class="relative h-full rounded-xl bg-white p-8 dark:bg-gray-800">
                            <div class="flex items-center space-x-2 mb-6">
                                <div class="flex">
                                    <svg class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <svg class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <svg class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <svg class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <svg class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <svg class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </div>
                                <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/30 dark:text-green-400">Verificado</span>
                            </div>
                            
                            <blockquote class="mb-8">
                                <p class="text-lg leading-relaxed text-gray-700 dark:text-gray-300">
                                    "MultiPackage transformó completamente nuestra logística. <span class="font-semibold text-orange-600 dark:text-orange-400">Nuestros tiempos de entrega se redujeron en un 35%</span> y las llamadas de clientes preguntando por sus pedidos disminuyeron drásticamente. La plataforma unificada para gestionar múltiples sucursales es intuitiva y potente, exactamente lo que necesitábamos para escalar nuestras operaciones. El retorno de inversión fue evidente en menos de dos meses."
                                </p>
                            </blockquote>
                            
                            <div class="mt-auto flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 overflow-hidden rounded-full bg-gradient-to-br from-orange-200 to-pink-200 p-0.5 dark:from-orange-500/30 dark:to-pink-500/30">
                                        <img
                                            src="https://api.dicebear.com/6.x/personas/svg?seed=María"
                                            alt="María López"
                                            class="rounded-full bg-white dark:bg-gray-800"
                                        />
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-bold text-gray-900 dark:text-white">María López</h4>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Directora de Logística, SuperExpress</p>
                                    </div>
                                </div>
                                <div class="h-8 w-8 rounded-full bg-orange-100 p-1 text-orange-500 dark:bg-orange-900/30">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Columna de testimonios secundarios - ocupa 6 columnas en md y 4 en lg -->
            <div class="md:col-span-6 lg:col-span-4 space-y-8">
                <!-- Testimonio secundario 1 -->
                <div class="group relative overflow-hidden rounded-2xl bg-white p-1 shadow-xl transition-all duration-300 hover:shadow-2xl dark:bg-gray-800/90">
                    <div class="absolute -right-10 -top-10 h-20 w-20 rounded-full bg-blue-100 opacity-30 blur-2xl transition-all duration-700 group-hover:bg-blue-200 dark:bg-blue-900/30 dark:group-hover:bg-blue-900/40"></div>
                    
                    <div class="relative rounded-xl bg-white p-6 dark:bg-gray-800">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="flex">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                        </div>
                        
                        <blockquote class="mb-5">
                            <p class="text-gray-600 dark:text-gray-300">
                                "Como una pequeña empresa en crecimiento, la transparencia en las entregas es crucial. MultiPackage nos permite ofrecer <span class="text-blue-600 dark:text-blue-400 font-medium">seguimiento en tiempo real</span> a nuestros clientes y las analíticas nos han ayudado a identificar oportunidades de mejora inesperadas."
                            </p>
                        </blockquote>
                        
                        <div class="flex items-center">
                            <div class="h-10 w-10 overflow-hidden rounded-full bg-gradient-to-br from-blue-200 to-indigo-200 p-0.5 dark:from-blue-500/30 dark:to-indigo-500/30">
                                <img
                                    src="https://api.dicebear.com/6.x/personas/svg?seed=Carlos"
                                    alt="Carlos Rodríguez"
                                    class="rounded-full bg-white dark:bg-gray-800"
                                />
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white">Carlos Rodríguez</h4>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Fundador, EcoDelivery</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonio secundario 2 -->
                <div class="group relative overflow-hidden rounded-2xl bg-white p-1 shadow-xl transition-all duration-300 hover:shadow-2xl dark:bg-gray-800/90">
                    <div class="absolute -left-10 -top-10 h-20 w-20 rounded-full bg-purple-100 opacity-30 blur-2xl transition-all duration-700 group-hover:bg-purple-200 dark:bg-purple-900/30 dark:group-hover:bg-purple-900/40"></div>
                    
                    <div class="relative rounded-xl bg-white p-6 dark:bg-gray-800">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="flex">
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </div>
                        </div>
                        
                        <blockquote class="mb-5">
                            <p class="text-gray-600 dark:text-gray-300">
                                "La integración con nuestros sistemas existentes fue sorprendentemente sencilla. El soporte técnico fue excepcional durante todo el proceso y ahora <span class="text-purple-600 dark:text-purple-400 font-medium">gestionamos más de 500 entregas diarias</span> sin complicaciones."
                            </p>
                        </blockquote>
                        
                        <div class="flex items-center">
                            <div class="h-10 w-10 overflow-hidden rounded-full bg-gradient-to-br from-purple-200 to-pink-200 p-0.5 dark:from-purple-500/30 dark:to-pink-500/30">
                                <img
                                    src="https://api.dicebear.com/6.x/personas/svg?seed=Ana"
                                    alt="Ana Martínez"
                                    class="rounded-full bg-white dark:bg-gray-800"
                                />
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-bold text-gray-900 dark:text-white">Ana Martínez</h4>
                                <p class="text-xs text-gray-500 dark:text-gray-400">CTO, LogisticsPro</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botón para ver más testimonios -->
        <div class="mt-12 text-center">
            <a href="#" class="inline-flex items-center rounded-lg bg-orange-50 px-6 py-3 text-base font-medium text-orange-600 transition hover:bg-orange-100 dark:bg-orange-900/20 dark:text-orange-400 dark:hover:bg-orange-900/30">
                Ver más testimonios
                <svg class="ml-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
</section>
</template>

<script setup>
// Component logic can be added here if needed
</script>