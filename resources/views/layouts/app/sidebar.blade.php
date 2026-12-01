<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                @php
                    $user = auth()->user();
                    $logoHref = match(true) {
                        $user->hasRole('Supervisor') && !$user->hasRole('Super Admin') => route('viviendas.index'),
                        $user->hasRole('Usuario de Carga') && !$user->hasRole('Super Admin') => route('viviendas.index'),
                        $user->hasRole('Usuario Vista') && !$user->hasRole('Super Admin') => route('viviendas.index'),
                        default => route('dashboard'),
                    };
                @endphp
                <x-app-logo :sidebar="true" :href="$logoHref" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>

                <!-- ═══════════════════════════════════════════════════════════════ -->
                <!-- MÓDULO: Dashboard (visible para todos los roles autenticados) -->
                <!-- ═══════════════════════════════════════════════════════════════ -->
                <flux:sidebar.group :heading="__('Principal')" class="grid">
                    <flux:sidebar.item 
                        icon="presentation-chart-line" 
                        :href="route('dashboard')" 
                        :current="request()->routeIs('dashboard')" 
                        wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <!-- ═══════════════════════════════════════════════════════════════ -->
                <!-- MÓDULO: Gestión de Viviendas -->
                <!-- Visible para: Super Admin, Supervisor, Usuario de Carga, Usuario Vista -->
                <!-- ═══════════════════════════════════════════════════════════════ -->
                @role('Super Admin|Supervisor|Usuario de Carga|Usuario Vista')
                    <flux:sidebar.group :heading="__('Gestión de Viviendas')" class="grid">
                        <flux:sidebar.item 
                            icon="home" 
                            :href="route('viviendas.index')" 
                            :current="request()->routeIs('viviendas.index')" 
                            wire:navigate>
                            <div class="flex items-center justify-between w-full">
                                <span>{{ __('Listado de Viviendas') }}</span>
                            </div>
                        </flux:sidebar.item>

                        @role('Super Admin|Supervisor|Usuario de Carga')
                            <flux:sidebar.item 
                                icon="plus-circle" 
                                :href="route('viviendas.create')" 
                                :current="request()->routeIs('viviendas.create')" 
                                wire:navigate>
                                {{ __('Registrar Nueva Vivienda') }}
                            </flux:sidebar.item>

                            <!-- NUEVO: Enlace para generar etiquetas QR -->
                            {{-- <flux:sidebar.item 
                                icon="qr-code" 
                                :href="route('viviendas.index') . '#qr-labels'" 
                                :current="request()->routeIs('viviendas.index') && request()->has('qr')" 
                                wire:navigate>
                                <div class="flex items-center justify-between w-full">
                                    <span>{{ __('Imprimir Etiquetas QR') }}</span>
                                </div>
                            </flux:sidebar.item> --}}
                        @endrole
                    </flux:sidebar.group>

                    @role('Super Admin|Supervisor|Usuario de Carga|Usuario Vista')
                        <flux:sidebar.group :heading="__('Reportes')" class="grid">
                            <flux:sidebar.item 
                                icon="document-text" 
                                :href="route('fichas-tecnicas.index')" 
                                :current="request()->routeIs('fichas-tecnicas.*')" 
                                wire:navigate>
                                Historial de Fichas
                            </flux:sidebar.item>
                        </flux:sidebar.group>
                    @endrole

                    

                <!-- ═══════════════════════════════════════════════════════════════ -->
                <!-- MÓDULO: Catálogos de Actividades (Solo Super Admin y Supervisor) -->
                <!-- ═══════════════════════════════════════════════════════════════ -->
                @role('Super Admin|Supervisor')
                    <flux:sidebar.group :heading="__('Catálogos')" class="grid">
                        <flux:sidebar.item 
                            icon="tag" 
                            :href="route('categorias.index')" 
                            :current="request()->routeIs('categorias*')" 
                            wire:navigate>
                            {{ __('Categorías de Actividades') }}
                        </flux:sidebar.item>

                        <flux:sidebar.item 
                            icon="clipboard-document-list" 
                            :href="route('actividades.index')" 
                            :current="request()->routeIs('actividades*')" 
                            wire:navigate>
                            {{ __('Listado de Actividades') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>

                    <!-- Información rápida para Supervisor -->
                    @if(auth()->user()->hasRole('Supervisor') && !auth()->user()->hasRole('Super Admin'))
                        <div class="mx-3 my-3 p-3 rounded-lg bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 border border-indigo-200/60 dark:border-indigo-800/40">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span class="text-xs font-semibold text-indigo-700 dark:text-indigo-300">Supervisor</span>
                            </div>
                            <div class="space-y-1">
                                <p class="text-[10px] text-indigo-700/90 dark:text-indigo-400/90 leading-relaxed">
                                    Supervisa viviendas, gestiona catálogos y genera fichas técnicas.
                                </p>
                                <p class="text-[10px] text-indigo-600/80 dark:text-indigo-400/80 leading-relaxed">
                                    Acceso completo excepto administración de usuarios.
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Información rápida para Usuario de Carga -->
                    @if(auth()->user()->hasRole('Usuario de Carga') && !auth()->user()->hasRole('Super Admin'))
                        <div class="mx-3 my-3 p-3 rounded-lg bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-200/60 dark:border-blue-800/40">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V20a2 2 0 01-2 2z"/>
                                </svg>
                                <span class="text-xs font-semibold text-blue-700 dark:text-blue-300">Usuario de Carga</span>
                            </div>
                            <div class="space-y-1">
                                <p class="text-[10px] text-blue-700/90 dark:text-blue-400/90 leading-relaxed">
                                    Registra y actualiza viviendas con sus obras técnicas.
                                </p>
                                <p class="text-[10px] text-blue-600/80 dark:text-blue-400/80 leading-relaxed">
                                    Genera fichas técnicas con código QR para validación.
                                </p>
                            </div>
                            <div class="mt-2 pt-2 border-t border-blue-200/50 dark:border-blue-800/50">
                                <p class="text-[9px] text-blue-600/80 dark:text-blue-400/80 italic flex items-start gap-1">
                                    <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Máximo 5 imágenes por vivienda</span>
                                </p>
                            </div>
                        </div>
                    @endif

                    <!-- Información rápida para Usuario Vista -->
                    @if(auth()->user()->hasRole('Usuario Vista') && !auth()->user()->hasRole('Super Admin'))
                        <div class="mx-3 my-3 p-3 rounded-lg bg-gradient-to-br from-zinc-50 to-slate-50 dark:from-zinc-900/20 dark:to-slate-900/20 border border-zinc-200/60 dark:border-zinc-800/40">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-4 h-4 text-zinc-600 dark:text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-300">Usuario Vista</span>
                            </div>
                            <div class="space-y-1">
                                <p class="text-[10px] text-zinc-600/90 dark:text-zinc-400/90 leading-relaxed">
                                    Consulta información de viviendas y obras registradas.
                                </p>
                                <p class="text-[10px] text-zinc-600/80 dark:text-zinc-400/80 leading-relaxed">
                                    Descarga fichas técnicas y valida códigos QR.
                                </p>
                            </div>
                            <div class="mt-2 pt-2 border-t border-zinc-200/50 dark:border-zinc-800/50">
                                <p class="text-[9px] text-zinc-600/80 dark:text-zinc-400/80 italic flex items-start gap-1">
                                    <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Solo lectura - No puedes modificar datos</span>
                                </p>
                            </div>
                        </div>
                    @endif
                @endrole

                    <!-- Flujo de Trabajo (solo para Supervisor) -->
                    @if(auth()->user()->hasRole('Supervisor') && !auth()->user()->hasRole('Super Admin'))
                        <div class="mx-3 my-2">
                            <div class="text-[9px] text-zinc-500 dark:text-zinc-400 uppercase tracking-wider font-semibold mb-2">
                                Flujo de Trabajo
                            </div>
                            <div class="space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[9px] font-bold text-blue-600 dark:text-blue-400">1</span>
                                    </div>
                                    <span class="text-[10px] text-zinc-600 dark:text-zinc-400">Definir Categorías</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[9px] font-bold text-indigo-600 dark:text-indigo-400">2</span>
                                    </div>
                                    <span class="text-[10px] text-zinc-600 dark:text-zinc-400">Crear Actividades</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-purple-100 dark:bg-purple-900/40 flex items-center justify-center flex-shrink-0">
                                        <span class="text-[9px] font-bold text-purple-600 dark:text-purple-400">3</span>
                                    </div>
                                    <span class="text-[10px] text-zinc-600 dark:text-zinc-400">Asignar a Viviendas</span>
                                </div>
                            </div>
                        </div>
                    @endif
                @endrole

                <!-- ═══════════════════════════════════════════════════════════════ -->
                <!-- MÓDULO: Administración del Sistema (Solo Super Admin) -->
                <!-- ═══════════════════════════════════════════════════════════════ -->
                @role('Super Admin')
                    <flux:sidebar.group :heading="__('Administración')" class="grid">
                        <flux:sidebar.item 
                            icon="users" 
                            :href="route('users.index')" 
                            :current="request()->routeIs('users*')" 
                            wire:navigate>
                            {{ __('Gestión de Usuarios') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>

                    <div class="mx-3 my-3 p-3 rounded-lg bg-gradient-to-br from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border border-red-200/60 dark:border-red-800/40">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span class="text-xs font-semibold text-red-700 dark:text-red-300">Super Administrador</span>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] text-red-700/90 dark:text-red-400/90 leading-relaxed">
                                <strong>Acceso total</strong> al sistema
                            </p>
                            <p class="text-[10px] text-red-600/80 dark:text-red-400/80 leading-relaxed">
                                Gestiona usuarios, roles y todos los módulos.
                            </p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-red-200/50 dark:border-red-800/50">
                            <p class="text-[9px] text-red-600/80 dark:text-red-400/80 italic flex items-start gap-1">
                                <svg class="w-3 h-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Puedes eliminar fichas técnicas y viviendas</span>
                            </p>
                        </div>
                    </div>
                @endrole

            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                    
                                    @if(auth()->user()->hasRole('Super Admin'))
                                        <flux:text class="truncate text-red-600 dark:text-red-400 text-[11px]">
                                            Super Administrador
                                        </flux:text>
                                    @elseif(auth()->user()->hasRole('Supervisor'))
                                        <flux:text class="truncate text-indigo-600 dark:text-indigo-400 text-[11px]">
                                            Supervisor
                                        </flux:text>
                                    @elseif(auth()->user()->hasRole('Usuario de Carga'))
                                        <flux:text class="truncate text-blue-600 dark:text-blue-400 text-[11px]">
                                            Usuario de Carga
                                        </flux:text>
                                    @elseif(auth()->user()->hasRole('Usuario Vista'))
                                        <flux:text class="truncate text-zinc-600 dark:text-zinc-400 text-[11px]">
                                            Usuario Vista
                                        </flux:text>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
        @stack('scripts')
    </body>
</html>