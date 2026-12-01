<?php

use App\Http\Controllers\FichaTecnicaController;
use App\Http\Controllers\QrController; // ⭐ IMPORTANTE: Agregado para que funcione la ruta QR
use App\Livewire\Dashboard;
use App\Livewire\FichasTecnicas\HistorialVivienda as FichaTecnicaHistorial;
use App\Livewire\FichasTecnicas\Index as FichaTecnicaIndex;
use App\Livewire\FichasTecnicas\Detail as FichaTecnicaDetail;
use App\Livewire\Viviendas\Create as ViviendaCreate;
use App\Livewire\Viviendas\Detail as ViviendaDetail;
use App\Livewire\Viviendas\Edit as ViviendaEdit;
use App\Livewire\Viviendas\Index as ViviendaIndex;
use App\Livewire\Viviendas\QrLabels as ViviendaQrLabels;

// Catálogos - Categorías
use App\Livewire\Catalogos\Categorias\Index as CategoriasIndex;
use App\Livewire\Catalogos\Categorias\Create as CategoriasCreate;
use App\Livewire\Catalogos\Categorias\Edit as CategoriasEdit;

// Catálogos - Actividades
use App\Livewire\Catalogos\Actividades\Index as ActividadesIndex;
use App\Livewire\Catalogos\Actividades\Create as ActividadesCreate;
use App\Livewire\Catalogos\Actividades\Edit as ActividadesEdit;

// Administración
use App\Livewire\Admin\Usuarios\Index as UsuariosIndex;
use App\Livewire\Admin\Usuarios\Create as UsuariosCreate;
use App\Livewire\Admin\Usuarios\Edit as UsuariosEdit;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ═══════════════════════════════════════════════════════════════
// RUTAS PÚBLICAS (sin autenticación)
// ═══════════════════════════════════════════════════════════════

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    return redirect()->route('dashboard');
})->name('home');

Route::get('/register', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.register');
})->name('register');

// ⭐ Validación pública de ficha técnica histórica (snapshot congelado)
Route::get('/validacion/ficha-tecnica/{qrToken}', [FichaTecnicaController::class, 'showPublic'])
    ->name('fichas-tecnicas.public')
    ->where('qrToken', '[a-zA-Z0-9\-]{32,64}'); // Restricción de seguridad para formato UUID

// ⭐ Vista pública DINÁMICA de la vivienda (QR PERMANENTE)
Route::get('/vivienda/{qrToken}', [FichaTecnicaController::class, 'showViviendaPublic'])
    ->name('viviendas.publica')
    ->where('qrToken', '[a-zA-Z0-9\-]{32,64}'); // Restricción de seguridad para formato UUID

// ═══════════════════════════════════════════════════════════════
// RUTAS AUTENTICADAS
// ═══════════════════════════════════════════════════════════════

Route::middleware(['auth', 'verified'])->group(function () {
    
    // ═══════════════════════════════════════════════════════════════
    // DASHBOARD
    // ═══════════════════════════════════════════════════════════════
    Route::get('dashboard', Dashboard::class)->name('dashboard');

    // ═══════════════════════════════════════════════════════════════
    // MÓDULO: VIVIENDAS
    // ═══════════════════════════════════════════════════════════════
    Route::middleware('role:Super Admin|Supervisor|Usuario de Carga|Usuario Vista')
        ->prefix('viviendas')
        ->name('viviendas.')
        ->group(function () {
            
            Route::get('/', ViviendaIndex::class)->name('index');
            
            Route::middleware('role:Super Admin|Supervisor|Usuario de Carga')->group(function () {
                Route::get('/crear', ViviendaCreate::class)->name('create');
            });
            
            Route::get('/{vivienda}/detalle', ViviendaDetail::class)
                ->name('show')
                ->where('vivienda', '[a-zA-Z0-9\-]{32,36}'); // UUID estricto
            
            Route::middleware('role:Super Admin|Supervisor|Usuario de Carga')->group(function () {
                Route::get('/{vivienda}/editar', ViviendaEdit::class)
                    ->name('edit')
                    ->where('vivienda', '[a-zA-Z0-9\-]{32,36}');
            });
            
            Route::get('/{vivienda}/fichas-tecnicas', FichaTecnicaHistorial::class)
                ->name('fichas-tecnicas.historial')
                ->where('vivienda', '[a-zA-Z0-9\-]{32,36}');
            
            Route::middleware('role:Super Admin|Supervisor|Usuario de Carga')->group(function () {
                Route::post('/{vivienda}/ficha-tecnica/generar', [FichaTecnicaController::class, 'generate'])
                    ->name('fichas-tecnicas.generate')
                    ->where('vivienda', '[a-zA-Z0-9\-]{32,36}');
            });
        });

    // ═══════════════════════════════════════════════════════════
    // MÓDULO: ETIQUETAS QR (Impresión masiva)
    // ═══════════════════════════════════════════════════════════
    Route::middleware('role:Super Admin|Supervisor|Usuario de Carga')
        ->prefix('qr')
        ->name('qr.')
        ->group(function () {
            // ⭐ Esta ruta POST coincide perfectamente con el formulario de qr-labels.blade.php
            Route::post('/generate', [QrController::class, 'generateLabels'])
                ->name('generate');
        });
    
    // ═══════════════════════════════════════════════════════════════
    // MÓDULO: FICHAS TÉCNICAS (Globales - Snapshots históricos)
    // ═══════════════════════════════════════════════════════════════
    Route::middleware('role:Super Admin|Supervisor|Usuario de Carga|Usuario Vista')
        ->prefix('fichas-tecnicas')
        ->name('fichas-tecnicas.')
        ->group(function () {
            
            Route::get('/', FichaTecnicaIndex::class)->name('index');
            
            Route::get('/{ficha}/ver', FichaTecnicaDetail::class)
                ->name('show')
                ->where('ficha', '[0-9]+'); // ID numérico estricto
        });
    
    // Descargar ficha técnica (PDF histórico)
    Route::middleware('role:Super Admin|Supervisor|Usuario de Carga|Usuario Vista')
        ->get('/descargar-ficha/{ficha}', [FichaTecnicaController::class, 'download'])
        ->name('fichas-tecnicas.download')
        ->where('ficha', '[0-9]+');

    // ═══════════════════════════════════════════════════════════════
    // MÓDULO: CATÁLOGOS (Super Admin y Supervisor)
    // ═══════════════════════════════════════════════════════════════
    Route::middleware('role:Super Admin|Supervisor')
        ->group(function () {
            
            Route::prefix('categorias')->name('categorias.')->group(function () {
                Route::get('/', CategoriasIndex::class)->name('index');
                Route::get('/crear', CategoriasCreate::class)->name('create');
                Route::get('/{categoria}/editar', CategoriasEdit::class)
                    ->name('edit')
                    ->where('categoria', '[0-9]+');
            });
            
            Route::prefix('actividades')->name('actividades.')->group(function () {
                Route::get('/', ActividadesIndex::class)->name('index');
                Route::get('/crear', ActividadesCreate::class)->name('create');
                Route::get('/{actividad}/editar', ActividadesEdit::class)
                    ->name('edit')
                    ->where('actividad', '[0-9]+');
            });
        });

    // ═══════════════════════════════════════════════════════════════
    // MÓDULO: ADMINISTRACIÓN (Solo Super Admin)
    // ═══════════════════════════════════════════════════════════════
    Route::middleware('role:Super Admin')
        ->prefix('usuarios')
        ->name('users.')
        ->group(function () {
            Route::get('/', UsuariosIndex::class)->name('index');
            Route::get('/crear', UsuariosCreate::class)->name('create');
            Route::get('/{usuario}/editar', UsuariosEdit::class)
                ->name('edit')
                ->where('usuario', '[0-9]+');
        });
});

// ═══════════════════════════════════════════════════════════════
// RUTAS DE CONFIGURACIÓN (Perfil, Seguridad, Apariencia, etc.)
// ═══════════════════════════════════════════════════════════════
require __DIR__.'/settings.php';