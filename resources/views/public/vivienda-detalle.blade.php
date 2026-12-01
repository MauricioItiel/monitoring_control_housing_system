<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información de Vivienda - {{ $vivienda->codigo_vivienda }}</title>
    <link rel="icon" href="/logo.png" sizes="any">
    <link rel="icon" href="/logo.png" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Arial', 'Helvetica', sans-serif;
        }
        .header-border {
            border-bottom: 2px solid #2c3e50;
        }
        .logo-img {
            width: 70px;
            height: auto;
        }
        .badge-live {
            background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%);
            border-left: 4px solid #2563eb;
            animation: pulse-live 3s ease-in-out infinite;
        }
        @keyframes pulse-live {
            0%, 100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.2); }
            50% { box-shadow: 0 0 0 6px rgba(37, 99, 235, 0); }
        }
        .info-label {
            color: #4a5a6b;
            font-weight: 600;
        }
        .info-value {
            color: #1e293b;
        }
        .table-header {
            background: #3b4a5e;
            color: white;
        }
        .table-row-even {
            background-color: #f8fafc;
        }
        .avance-box {
            background: linear-gradient(135deg, #3b4a5e 0%, #2c3e50 100%);
            color: white;
            border-radius: 8px;
            padding: 4px 8px;
            text-align: center;
        }
        .avance-value {
            font-size: 1.5rem;
            font-weight: 900;
            line-height: 1;
        }
        .categoria-header {
            background-color: #e0e7ff;
            color: #4338ca;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        .progress-bar-container {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            background: #4f46e5;
            border-radius: 4px;
        }
        .live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #2563eb;
        }
        .live-indicator::before {
            content: '';
            width: 8px;
            height: 8px;
            background: #2563eb;
            border-radius: 50%;
            animation: live-blink 1.5s ease-in-out infinite;
        }
        @keyframes live-blink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }

        /* ESTILOS SECCIÓN DE INTERVENCIÓN*/
        .intervencion-box {
            background: #e0e7ff;
            border-left: 4px solid #3b4a5e;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .intervencion-title {
            color: #2c3e50;
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .intervencion-icon {
            width: 20px;
            height: 20px;
            color: #7e22ce;
            flex-shrink: 0;
        }
        .intervencion-badge-activa {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #7e22ce;
            color: white;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-left: auto;
        }
        .intervencion-badge-activa::before {
            content: '';
            width: 6px;
            height: 6px;
            background: #fbbf24;
            border-radius: 50%;
            animation: live-blink 1.5s ease-in-out infinite;
            box-shadow: 0 0 4px #fbbf24;
        }
        .intervencion-grupo {
            background: white;
            border: 1px solid #3b4a5e;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 12px;
        }
        .intervencion-grupo-label {
            font-size: 0.65rem;
            color: #4a5a6b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 2px;
        }
        .intervencion-grupo-nombre {
            font-size: 0.875rem;
            color: #1e293b;
            font-weight: 700;
        }
        .intervencion-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .intervencion-stat-card {
            background: white;
            border: 1px solid #3b4a5e;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
        }
        .intervencion-stat-label {
            font-size: 0.6rem;
            color: #4a5a6b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-weight: 600;
            margin-bottom: 2px;
            line-height: 1.2;
        }
        .intervencion-stat-value {
            font-size: 1.1rem;
            font-weight: 900;
            color: #2c3e50;
            line-height: 1;
        }
        .intervencion-comparativa-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 0.7rem;
        }
        .intervencion-comparativa-label {
            color: #4a5a6b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .intervencion-diferencia {
            font-weight: 700;
            font-size: 0.7rem;
        }
        .intervencion-diferencia.positiva {
            color: #059669;
        }
        .intervencion-diferencia.negativa {
            color: #dc2626;
        }
        .intervencion-diferencia.neutra {
            color: #64748b;
        }
        .intervencion-progress-bar {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: visible;
            position: relative;
            margin-bottom: 6px;
        }
        .intervencion-progress-fill {
            height: 100%;
            background: #4f46e5;
            border-radius: 4px;
            transition: width 0.5s ease-out;
        }
        .intervencion-progress-marker {
            position: absolute;
            top: -3px;
            bottom: -3px;
            width: 3px;
            background: #7e22ce;
            border-radius: 2px;
            box-shadow: 0 0 0 1px white;
        }
        .intervencion-leyenda {
            display: flex;
            justify-content: space-between;
            font-size: 0.6rem;
            color: #4a5a6b;
            font-weight: 600;
        }
        .intervencion-leyenda-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .intervencion-leyenda-dot {
            width: 8px;
            height: 8px;
            border-radius: 2px;
            display: inline-block;
        }
        .intervencion-leyenda-dot.grupo {
            background: #4f46e5;
        }
        .intervencion-leyenda-dot.vivienda {
            background: #7e22ce;
        }
        .intervencion-mensaje {
            background: white;
            border: 1px solid #e9d5ff;
            border-radius: 6px;
            padding: 10px 12px;
            text-align: center;
            font-size: 0.75rem;
            color: #4a5a6b;
        }

        /* ESTILOS SECCIÓN DE OBSERVACIONES */
        .observacion-box {
            background: #fffbeb; 
            border-left: 4px solid #fffbeb;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .observacion-title {
            color: #2c3e50;
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .observacion-icon {
            width: 20px;
            height: 20px;
            color: #d97706;
            flex-shrink: 0;
        }
        .observacion-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #d97706;
            color: white;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-left: auto;
        }
        .observacion-content {
            background: white;
            border: 1px solid #fcd34d;
            border-radius: 6px;
            padding: 12px 14px;
            font-size: 0.875rem;
            color: #1e293b;
            line-height: 1.6;
            white-space: pre-line; /* Preserva saltos de línea del textarea */
            word-wrap: break-word;
        }
        .observacion-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #fcd34d;
            font-size: 0.7rem;
            color: #4a5a6b;
        }
        .observacion-meta-item {
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
        }
        .observacion-meta-item svg {
            width: 12px;
            height: 12px;
            color: #d97706;
            flex-shrink: 0;
        }
        .observacion-char-count {
            font-family: 'Courier New', monospace;
            font-size: 0.65rem;
            color: #6b7280;
            background: #fef3c7;
            padding: 2px 8px;
            border-radius: 10px;
            border: 1px solid #fcd34d;
        }

        /* ===== LIGHTBOX ===== */
        .lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .lightbox.active {
            display: flex;
            animation: fadeIn 0.2s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .lightbox img {
            max-width: 95vw;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
        }
        .lightbox-btn {
            position: absolute;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            z-index: 10;
        }
        .lightbox-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.05);
        }
        .lightbox-btn:active {
            transform: scale(0.95);
        }
        .lightbox-close {
            top: 20px;
            right: 20px;
        }
        .lightbox-prev {
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        .lightbox-next {
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        .lightbox-counter {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }
        .gallery-image {
            cursor: zoom-in;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .gallery-image:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .badge-live { animation: none; }
            .live-indicator::before { animation: none; }
            .intervencion-badge-activa::before { animation: none; }
            .lightbox { display: none !important; }
            .observacion-box {
                box-shadow: none;
                border: 2px solid #d97706;
                break-inside: avoid;
            }
            .intervencion-box {
                box-shadow: none;
                border: 2px solid #3b4a5e;
                break-inside: avoid;
            }
        }

        @media (max-width: 640px) {
            .lightbox-btn {
                width: 40px;
                height: 40px;
            }
            .lightbox-prev { left: 10px; }
            .lightbox-next { right: 10px; }
            .lightbox-close { top: 10px; right: 10px; }
            .intervencion-stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 6px;
            }
            .intervencion-stat-value {
                font-size: 1rem;
            }
            .intervencion-stat-label {
                font-size: 0.55rem;
            }
            .intervencion-leyenda {
                font-size: 0.55rem;
            }
            .observacion-box {
                padding: 14px 16px;
            }
            .observacion-content {
                font-size: 0.8125rem;
                padding: 10px 12px;
            }
            .observacion-meta {
                font-size: 0.65rem;
            }
        }
    </style>
</head>
<body class="min-h-screen py-8 px-4">

    <div class="container mx-auto max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- HEADER con dos logos (izquierda y derecha) y título -->
        <div class="flex items-center justify-between px-6 py-4 header-border">
            <div class="w-1/5">
                @if(file_exists(public_path('/logo.png')))
                    <img src="{{ '/logo.png' }}" alt="Logo Gobierno" class="logo-img">
                @endif
            </div>

            <div class="w-3/5 text-center">
                <h1 class="text-xl font-bold text-[#2c3e50] uppercase tracking-wide">
                    Información Pública de Vivienda
                </h1>
                <p class="text-xs text-[#5a6b7c] font-semibold uppercase tracking-wider mt-1">
                    Datos oficiales en tiempo real
                </p>
            </div>

            <div class="w-1/5 text-right">
                @if(file_exists(public_path('/obras_publicas.png')))
                    <img src="{{ '/obras_publicas.png' }}" alt="Logo Institución" class="logo-img inline-block">
                @endif
            </div>
        </div>

        <!-- CUERPO PRINCIPAL -->
        <div class="p-6">

            <!-- Información de la Vivienda -->
            <div class="mb-6">
                <h3 class="text-md font-bold text-[#2c3e50] uppercase tracking-wide mb-3">
                    Información de la Vivienda
                </h3>
                <div class="bg-gray-50 rounded-lg p-4 space-y-2 border border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="info-label">Código de Vivienda:</span>
                        <span class="font-mono text-gray-800 font-semibold">{{ $vivienda->codigo_vivienda }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Sector:</span>
                        <span class="info-value">{{ $vivienda->sector ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Propietario(s):</span>
                        <span class="info-value">{{ $vivienda->propietario ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Número de Familias:</span>
                        <span class="info-value">{{ $vivienda->numero_familias ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="info-label">Clasificación:</span>
                        @php
                            $etiqueta = $vivienda->etiqueta ?? 'gris';
                            $colorBadge = match($etiqueta) {
                                'verde' => 'bg-green-100 text-green-800 border-green-300',
                                'amarillo' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                'rojo' => 'bg-red-100 text-red-800 border-red-300',
                                'azul' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'negro' => 'bg-gray-900 text-white border-gray-900',
                                default => 'bg-gray-100 text-gray-800 border-gray-300'
                            };
                        @endphp
                        <span class="px-3 py-1 rounded text-xs font-bold uppercase border {{ $colorBadge }}">
                            {{ ucfirst($etiqueta) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Registrado por:</span>
                        <span class="info-value">{{ $vivienda->usuario->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Fecha de Registro:</span>
                        <span class="info-value">{{ $vivienda->created_at?->format('d/m/Y') ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Última Actualización:</span>
                        <span class="info-value font-semibold text-blue-700">
                            {{ $vivienda->updated_at?->format('d/m/Y H:i') ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>

            
            <!-- Avance Total Destacado -->
            <div class="avance-box mb-6">
                <p class="text-sm uppercase tracking-wider opacity-90 mb-1">Avance Total de la Vivienda</p>
                <div class="avance-value">{{ number_format($stats['avanceActual'], 1) }}%</div>
                <p class="text-xs opacity-75 mt-2">Actualizado automáticamente</p>
            </div>

            <!-- ESTADO DE INTERVENCIÓN (estilo institucional) -->
            @if($intervencion['en_intervencion'] ?? false)
                <div class="intervencion-box">
                    {{-- Header compacto --}}
                    <div class="intervencion-title">
                        <span>Estado de Intervención</span>
                    </div>

                    {{-- Nombre del grupo --}}
                    @if($intervencion['grupo_intervencion'])
                        <div class="intervencion-grupo">
                            <p class="intervencion-grupo-label">Grupo de Intervención</p>
                            <p class="intervencion-grupo-nombre">{{ $intervencion['grupo_intervencion'] }}</p>
                        </div>
                    @endif

                    {{-- Estadísticas del grupo (solo si hay grupo y datos) --}}
                    @if($intervencion['grupo_intervencion'] && $intervencion['promedio_grupo'] !== null)
                        @php
                            $avanceVivienda = $stats['avanceActual'] ?? 0;
                            $promedioGrupo = $intervencion['promedio_grupo'] ?? 0;
                            $diferencia = $intervencion['diferencia_con_grupo'] ?? 0;
                            
                            // Determinar clase de diferencia
                            if ($diferencia > 0.5) {
                                $diferenciaClass = 'positiva';
                                $diferenciaIcon = '▲';
                            } elseif ($diferencia < -0.5) {
                                $diferenciaClass = 'negativa';
                                $diferenciaIcon = '▼';
                            } else {
                                $diferenciaClass = 'neutra';
                                $diferenciaIcon = '=';
                            }
                        @endphp

                        {{-- Grid de 2 estadísticas compactas --}}
                        <div class="intervencion-stats-grid">
                            <div class="intervencion-stat-card">
                                <p class="intervencion-stat-label">Promedio Grupo</p>
                                <p class="intervencion-stat-value">{{ number_format($promedioGrupo, 1) }}%</p>
                            </div>
                            <div class="intervencion-stat-card">
                                <p class="intervencion-stat-label">Total en Grupo</p>
                                <p class="intervencion-stat-value">{{ $intervencion['total_viviendas_grupo'] }}</p>
                            </div>
                        </div>
                    @else
                        {{-- Mensaje cuando no hay grupo o datos suficientes --}}
                        <div class="intervencion-mensaje">
                            @if(!$intervencion['grupo_intervencion'])
                                Esta vivienda está en intervención pero aún no tiene un grupo asignado.
                            @else
                                No hay suficientes datos para calcular estadísticas del grupo.
                            @endif
                        </div>
                    @endif
                </div>
            @endif

            <!-- Tabla de Obras en Tiempo Real -->
            @php
                $obras = $vivienda->obras->sortBy('orden');
                $obrasPorCategoria = $obras->groupBy('id_categoria');
            @endphp
            @if($obras->isNotEmpty())
                <div class="mb-6">
                    <h3 class="text-md font-bold text-[#2c3e50] uppercase tracking-wide mb-3">
                        Obras Registradas ({{ $obras->count() }})
                    </h3>
                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="w-full text-sm">
                            <thead class="table-header">
                                <tr>
                                    <th class="px-3 py-2 text-left font-bold text-xs">Categoría</th>
                                    <th class="px-3 py-2 text-left font-bold text-xs">Actividad</th>
                                    <th class="px-3 py-2 text-left font-bold text-xs">Estatus</th>
                                    <th class="px-3 py-2 text-left font-bold text-xs w-40">Avance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($obrasPorCategoria as $categoriaId => $obrasCategoria)
                                    @php
                                        $categoria = $obrasCategoria->first()->categoria;
                                    @endphp
                                    <tr class="categoria-header">
                                        <td colspan="4" class="px-3 py-2">
                                            {{ $categoria->nombre_categoria ?? 'Sin categoría' }}
                                        </td>
                                    </tr>
                                    @foreach($obrasCategoria as $obra)
                                        <tr class="border-t border-gray-200">
                                            <td class="px-3 py-2 text-gray-500 text-xs">-</td>
                                            <td class="px-3 py-2 text-gray-700 text-xs">
                                                {{ $obra->actividad->nombre_actividad ?? 'Sin actividad' }}
                                                @if($obra->observacion)
                                                    <div class="text-[10px] text-gray-500 italic mt-0.5">
                                                        {{ Str::limit($obra->observacion, 60) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2">
                                                @php
                                                    $estatus = $obra->estatus ?? 'n_a';
                                                    $estatusColor = match($estatus) {
                                                        'por_iniciar' => 'bg-red-100 text-red-800',
                                                        'en_desarrollo' => 'bg-yellow-100 text-yellow-800',
                                                        'culminado' => 'bg-green-100 text-green-800',
                                                        'n_a' => 'bg-gray-100 text-gray-600',
                                                        default => 'bg-gray-100 text-gray-600'
                                                    };
                                                    $estatusLabel = match($estatus) {
                                                        'por_iniciar' => 'Por iniciar',
                                                        'en_desarrollo' => 'En desarrollo',
                                                        'culminado' => 'Culminado',
                                                        'n_a' => 'N/A',
                                                        default => ucfirst($estatus)
                                                    };
                                                @endphp
                                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $estatusColor }}">
                                                    {{ $estatusLabel }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-2">
                                                @if($estatus !== 'n_a')
                                                    <div class="flex items-center gap-2">
                                                        <div class="progress-bar-container flex-1">
                                                            <div class="progress-bar-fill" style="width: {{ min(100, max(0, $obra->porcentaje_avance ?? 0)) }}%"></div>
                                                        </div>
                                                        <span class="text-xs font-semibold text-gray-700 min-w-[35px] text-right">
                                                            {{ number_format($obra->porcentaje_avance ?? 0, 0) }}%
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="text-xs text-gray-400">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="mb-6 p-4 border border-dashed border-gray-300 rounded-lg text-center text-gray-500 text-sm">
                    No hay obras registradas para esta vivienda actualmente
                </div>
            @endif

            <!-- Registro Fotográfico -->
            @php
                $images = $vivienda->images_path ?? [];
            @endphp
            @if(count($images) > 0)
                <div class="mb-6">
                    <h3 class="text-md font-bold text-[#2c3e50] uppercase tracking-wide mb-3">
                        Registro Fotográfico ({{ count($images) }} imágenes)
                        <span class="text-xs font-normal text-gray-500 ml-2">· Toca para ampliar</span>
                    </h3>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                        @foreach($images as $index => $path)
                            @php
                                $fullPath = storage_path('app/public/' . $path);
                            @endphp
                            @if(file_exists($fullPath))
                                <div 
                                    class="aspect-square rounded border border-gray-200 overflow-hidden bg-gray-50 gallery-image"
                                    data-src="{{ asset('storage/' . $path) }}"
                                    data-index="{{ $index }}"
                                >
                                    <img src="{{ asset('storage/' . $path) }}" alt="Imagen {{ $index + 1 }}" class="w-full h-full object-cover pointer-events-none">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- OBSERVACIONES (solo si tiene contenido) -->
            @if($vivienda->tieneObservacion())
                <div class="observacion-box">
                    {{-- Header con título, ícono y badge --}}
                    <div class="observacion-title">
                        <span>Observación</span>
                    </div>

                    {{-- Contenedor del texto (preserva saltos de línea) --}}
                    <div class="observacion-content">{{ $vivienda->observacion }}</div>
                </div>
            @endif

            <!-- Texto legal -->
            <div class="bg-gray-50 border-l-4 border-[#2c3e50] p-4 rounded-r-lg mb-4">
                <p class="text-xs text-gray-700 leading-relaxed text-justify">
                    La información aquí mostrada corresponde al <strong>estado actual en tiempo real</strong> de la vivienda. 
                    Los datos se actualizan 
                    automáticamente cada vez que se registra un cambio en el sistema oficial.
                </p>
            </div>

            <!-- Información de consulta -->
            <div class="text-center text-[10px] text-gray-500 mt-4">
                <p>
                    Consulta realizada el <strong>{{ now()->format('d/m/Y \a \l\a\s H:i:s') }}</strong> 
                </p>
            </div>

        </div> <!-- /cuerpo -->

        <!-- FOOTER (institucional) -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-center text-xs text-[#5a6b7c]">
            <p class="font-semibold">Ministerio del Poder Popular para Obras Públicas</p>
            <p class="mt-1 text-[10px]">Sistema de Gestión de Viviendas e Infraestructura</p>
            <p class="mt-1 text-[10px]">Información pública de acceso libre vía código QR</p>
        </div>

    </div> <!-- /container -->

    <!-- LIGHTBOX MODAL -->
    <div class="lightbox no-print" id="lightbox">
        <button class="lightbox-btn lightbox-close" id="lightbox-close" aria-label="Cerrar">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <button class="lightbox-btn lightbox-prev" id="lightbox-prev" aria-label="Anterior">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button class="lightbox-btn lightbox-next" id="lightbox-next" aria-label="Siguiente">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        <img id="lightbox-img" src="" alt="Imagen ampliada">
        <div class="lightbox-counter" id="lightbox-counter">1 / 1</div>
    </div>

    <!-- LIGHTBOX SCRIPT -->
    <script>
        (function() {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxCounter = document.getElementById('lightbox-counter');
            const btnClose = document.getElementById('lightbox-close');
            const btnPrev = document.getElementById('lightbox-prev');
            const btnNext = document.getElementById('lightbox-next');

            const galleryImages = Array.from(document.querySelectorAll('.gallery-image'));
            const totalImages = galleryImages.length;
            let currentIndex = 0;

            if (totalImages === 0) return;

            function openLightbox(index) {
                currentIndex = index;
                updateLightboxImage();
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('active');
                document.body.style.overflow = '';
            }

            function updateLightboxImage() {
                const img = galleryImages[currentIndex];
                lightboxImg.src = img.getAttribute('data-src');
                lightboxCounter.textContent = (currentIndex + 1) + ' / ' + totalImages;

                if (totalImages === 1) {
                    btnPrev.style.display = 'none';
                    btnNext.style.display = 'none';
                } else {
                    btnPrev.style.display = 'flex';
                    btnNext.style.display = 'flex';
                }
            }

            function nextImage() {
                if (totalImages <= 1) return;
                currentIndex = (currentIndex + 1) % totalImages;
                updateLightboxImage();
            }

            function prevImage() {
                if (totalImages <= 1) return;
                currentIndex = (currentIndex - 1 + totalImages) % totalImages;
                updateLightboxImage();
            }

            galleryImages.forEach(function(img, index) {
                img.addEventListener('click', function() {
                    openLightbox(index);
                });
            });

            btnClose.addEventListener('click', closeLightbox);
            btnNext.addEventListener('click', nextImage);
            btnPrev.addEventListener('click', prevImage);

            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) {
                    closeLightbox();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (!lightbox.classList.contains('active')) return;

                if (e.key === 'Escape') {
                    closeLightbox();
                } else if (e.key === 'ArrowRight') {
                    nextImage();
                } else if (e.key === 'ArrowLeft') {
                    prevImage();
                }
            });

            let touchStartX = 0;
            let touchEndX = 0;
            const swipeThreshold = 50;

            lightbox.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            lightbox.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            }, { passive: true });

            function handleSwipe() {
                const diff = touchStartX - touchEndX;
                if (Math.abs(diff) < swipeThreshold) return;

                if (diff > 0) {
                    nextImage();
                } else {
                    prevImage();
                }
            }
        })();
    </script>

</body>
</html>