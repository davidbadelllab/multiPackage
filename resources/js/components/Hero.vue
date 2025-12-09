<template>
<section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-gray-900 to-black py-24 lg:py-32">
    <!-- Elementos decorativos de fondo -->
    <div class="absolute inset-0 z-0">
        <div class="absolute -left-20 top-10 h-96 w-96 rounded-full bg-orange-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-20 h-[30rem] w-[30rem] rounded-full bg-blue-600/10 blur-3xl"></div>
        <div class="absolute left-1/3 top-1/4 h-64 w-64 rounded-full bg-purple-500/10 blur-3xl"></div>
        
        <!-- Patrón de puntos -->
        <div class="absolute inset-0 opacity-20">
            <div class="h-full w-full" style="background-image: radial-gradient(circle at 1px 1px, rgba(255, 255, 255, 0.15) 1px, transparent 0); background-size: 24px 24px;"></div>
        </div>
    </div>

    <div class="container relative z-10 mx-auto px-6 sm:px-8 lg:px-12">
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <!-- Contenido de texto con estilo mejorado -->
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center rounded-full bg-gradient-to-r from-orange-500/10 to-orange-500/5 px-4 py-1.5 text-sm font-medium text-orange-400">
                    <span class="mr-2 inline-block h-2 w-2 rounded-full bg-orange-500"></span>
                    Nueva plataforma logística inteligente
                </div>
                
                <h1 class="mt-6 bg-gradient-to-r from-white to-gray-300 bg-clip-text text-4xl font-extrabold tracking-tight text-transparent sm:text-5xl lg:text-6xl xl:text-7xl">
                    Entrega de paquetes
                    <span class="mt-1 block bg-gradient-to-r from-orange-400 to-amber-500 bg-clip-text text-transparent">simplificada al máximo</span>
                </h1>
                
                <p class="mt-6 text-lg leading-relaxed text-gray-300 sm:text-xl">
                    Lleva tu logística al siguiente nivel con nuestra plataforma basada en IA. 
                    <span class="text-orange-300">Seguimiento en tiempo real</span>, gestión eficiente y 
                    experiencia superior para tus clientes en una sola solución integral.
                </p>
                
                <div class="mt-10 flex flex-col space-y-4 sm:flex-row sm:space-x-4 sm:space-y-0 lg:justify-start">
                    <a 
                        href="#how-it-works" 
                        class="group relative overflow-hidden rounded-lg bg-gradient-to-r from-orange-500 to-amber-500 px-8 py-4 text-center font-medium text-white shadow-xl transition-all duration-300 hover:scale-105 hover:shadow-orange-500/20"
                    >
                        <span class="relative z-10">Empezar ahora</span>
                        <span class="absolute inset-0 z-0 translate-y-full bg-gradient-to-r from-amber-500 to-orange-500 transition-transform duration-300 group-hover:translate-y-0"></span>
                    </a>
                    <a 
                        href="#features" 
                        class="group rounded-lg border border-gray-700 bg-gray-800/50 px-8 py-4 text-center font-medium text-white backdrop-blur-sm transition-all duration-300 hover:border-orange-500/30 hover:bg-gray-800/80 hover:text-orange-300"
                    >
                        Conocer más
                        <svg class="ml-2 inline-block h-5 w-5 transform transition-transform duration-300 group-hover:translate-x-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
                
                <!-- Métricas de confianza -->
                <div class="mt-12 grid grid-cols-3 gap-4 border-t border-gray-800 pt-8">
                    <div>
                        <div class="text-3xl font-bold text-white">98%</div>
                        <div class="mt-1 text-sm text-gray-400">Entregas a tiempo</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white">+5000</div>
                        <div class="mt-1 text-sm text-gray-400">Clientes activos</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white">24/7</div>
                        <div class="mt-1 text-sm text-gray-400">Soporte premium</div>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard moderno e impresionante -->
            <div class="relative mx-auto max-w-lg lg:max-w-none">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-gray-900 to-gray-800 p-2 shadow-2xl ring-1 ring-gray-700/60">
                    <!-- Barra superior con efecto de vidrio -->
                    <div class="flex items-center justify-between rounded-xl bg-gray-800/80 p-3 backdrop-blur-sm backdrop-saturate-150">
                        <div class="flex space-x-2">
                            <div class="h-3 w-3 rounded-full bg-red-400"></div>
                            <div class="h-3 w-3 rounded-full bg-yellow-400"></div>
                            <div class="h-3 w-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="h-8 w-40 rounded-md bg-gray-700/70 p-2">
                                <div class="h-full w-1/2 rounded-sm bg-orange-500/50"></div>
                            </div>
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-700/70">
                                <div class="h-4 w-4 rounded-full bg-white/80"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contenido del dashboard -->
                    <div class="mt-3 p-4">
                        <!-- Panel de mapa -->
                        <div class="rounded-xl bg-gray-800/30 p-4 ring-1 ring-white/5">
                            <div class="flex items-center justify-between">
                                <div class="text-sm font-medium text-white">Rutas de entrega activas</div>
                                <div class="flex h-6 items-center rounded-md bg-orange-500/20 px-2 text-xs font-medium text-orange-400">15 en curso</div>
                            </div>
                            
                            <!-- Mapa estilizado -->
                            <div class="mt-4 h-48 overflow-hidden rounded-lg bg-gray-800">
                                <div class="h-full w-full bg-[#1a2c42] opacity-90">
                                    <!-- Representación estilizada de un mapa -->
                                    <svg width="100%" height="100%" viewBox="0 0 400 200" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0,50 Q100,80 200,50 T400,70" fill="none" stroke="#2d4b6b" stroke-width="1"/>
                                        <path d="M0,100 Q150,120 250,90 T400,110" fill="none" stroke="#2d4b6b" stroke-width="1"/>
                                        <path d="M0,150 Q100,180 200,150 T400,170" fill="none" stroke="#2d4b6b" stroke-width="1"/>
                                        <path d="M50,0 Q80,100 50,200" fill="none" stroke="#2d4b6b" stroke-width="1"/>
                                        <path d="M150,0 Q180,100 150,200" fill="none" stroke="#2d4b6b" stroke-width="1"/>
                                        <path d="M250,0 Q280,100 250,200" fill="none" stroke="#2d4b6b" stroke-width="1"/>
                                        <path d="M350,0 Q380,100 350,200" fill="none" stroke="#2d4b6b" stroke-width="1"/>
                                        
                                        <!-- Ruta activa -->
                                        <path d="M80,30 C120,40 150,90 200,110 C250,130 300,110 330,160" fill="none" stroke="#f97316" stroke-width="2" stroke-dasharray="5,3"/>
                                        
                                        <!-- Puntos de entrega -->
                                        <circle cx="80" cy="30" r="4" fill="#3b82f6"/>
                                        <circle cx="200" cy="110" r="4" fill="#f97316"/>
                                        <circle cx="330" cy="160" r="6" fill="#f97316">
                                            <animate attributeName="opacity" values="1;0.6;1" dur="2s" repeatCount="indefinite"/>
                                        </circle>
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Información de entrega -->
                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div class="rounded-lg bg-gray-800/80 p-2">
                                    <div class="text-xs text-gray-400">Tiempo est.</div>
                                    <div class="text-sm font-medium text-white">18 min</div>
                                </div>
                                <div class="rounded-lg bg-gray-800/80 p-2">
                                    <div class="text-xs text-gray-400">Distancia</div>
                                    <div class="text-sm font-medium text-white">3.4 km</div>
                                </div>
                                <div class="rounded-lg bg-gray-800/80 p-2">
                                    <div class="text-xs text-gray-400">Paradas</div>
                                    <div class="text-sm font-medium text-white">2/5</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Métricas de rendimiento -->
                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <div class="rounded-xl bg-gradient-to-br from-green-500/10 to-emerald-500/5 p-4 ring-1 ring-green-500/20">
                                <div class="flex items-center">
                                    <div class="rounded-lg bg-green-500/20 p-2">
                                        <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <div class="ml-3 text-sm font-medium text-green-400">Eficiencia</div>
                                </div>
                                <div class="mt-3 text-2xl font-bold text-white">94.2%</div>
                                <div class="mt-1 h-2 w-full rounded-full bg-gray-700/50">
                                    <div class="h-full w-[94%] rounded-full bg-gradient-to-r from-green-400 to-emerald-500"></div>
                                </div>
                            </div>
                            
                            <div class="rounded-xl bg-gradient-to-br from-blue-500/10 to-indigo-500/5 p-4 ring-1 ring-blue-500/20">
                                <div class="flex items-center">
                                    <div class="rounded-lg bg-blue-500/20 p-2">
                                        <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                    </div>
                                    <div class="ml-3 text-sm font-medium text-blue-400">Productividad</div>
                                </div>
                                <div class="mt-3 text-2xl font-bold text-white">+28%</div>
                                <div class="mt-1 h-2 w-full rounded-full bg-gray-700/50">
                                    <div class="h-full w-[78%] rounded-full bg-gradient-to-r from-blue-400 to-indigo-500"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Elementos decorativos flotantes -->
                <div class="absolute -bottom-6 -left-6 h-32 w-32 rounded-full bg-orange-500/10 blur-xl"></div>
                <div class="absolute -right-10 top-1/2 h-24 w-24 rounded-full bg-blue-500/10 blur-xl"></div>
                
                <!-- Notificación flotante -->
                <div class="absolute -right-4 -top-4 w-64 translate-y-0 transform rounded-lg bg-white/10 p-3 shadow-xl backdrop-blur-lg transition-all duration-300 hover:-translate-y-1 hover:bg-white/15">
                    <div class="flex items-center">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-500">
                            <svg class="h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <div class="text-sm font-medium text-white">Nueva entrega</div>
                            <div class="text-xs text-gray-300">Zona Centro, 10 min</div>
                        </div>
                    </div>
                    <div class="mt-2 h-1 w-full overflow-hidden rounded-full bg-gray-700">
                        <div class="h-full w-3/4 animate-pulse rounded-full bg-orange-500"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</template>