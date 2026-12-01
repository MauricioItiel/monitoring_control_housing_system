<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación de Ficha Técnica - {{ $ficha->codigo_ficha }}</title>
    <link rel="icon" href="/logo.png" sizes="any">
    <link rel="icon" href="/logo.png" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/logo.png.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Estilos adicionales para mantener consistencia con la ficha */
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
        .badge-valid {
            background-color: #e6f7e6;
            border-left: 4px solid #2e7d32;
        }
        .badge-invalid {
            background-color: #fde8e8;
            border-left: 4px solid #c62828;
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
        .legal-footer {
            color: #5a6b7c;
            font-size: 0.75rem;
        }
        .avance-box {
            background: linear-gradient(135deg, #3b4a5e 0%, #2c3e50 100%);
            color: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }
        .avance-value {
            font-size: 2.5rem;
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
        .hash-display {
            font-family: 'Courier New', monospace;
            font-size: 0.65rem;
            color: #475569;
            background: #f1f5f9;
            padding: 6px 10px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            word-break: break-all;
            line-height: 1.3;
        }
    </style>
</head>
<body class="min-h-screen py-8 px-4">

    <div class="container mx-auto max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden">

        <!-- ========================================================= -->
        <!-- HEADER con dos logos (izquierda y derecha) y título       -->
        <!-- ========================================================= -->
        <div class="flex items-center justify-between px-6 py-4 header-border">
            <!-- Logo izquierdo -->
            <div class="w-1/5">
                @if(file_exists(public_path('/logo.png')))
                    <img src="{{ '/logo.png' }}" alt="Logo Gobierno" class="logo-img">
                @endif
            </div>

            <!-- Título centrado -->
            <div class="w-3/5 text-center">
                <h1 class="text-xl font-bold text-[#2c3e50] uppercase tracking-wide">
                    Validación de Ficha Técnica de Vivienda
                </h1>
                <!--<p class="text-xs text-[#5a6b7c] font-semibold uppercase tracking-wider">
                    Sistema de Verificación Oficial · SGG-SSTCH-A02
                </p>-->
            </div>

            <!-- Logo derecho -->
            <div class="w-1/5 text-right">
                @if(file_exists(public_path('/obras_publicas.png')))
                    <img src="{{ '/obras_publicas.png' }}" alt="Logo Institución" class="logo-img inline-block">
                @endif
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- CUERPO PRINCIPAL                                           -->
        <!-- ========================================================= -->
        <div class="p-6">

            <!-- Estado de Validez -->
            @if($ficha->esValida())
                <div class="badge-valid p-4 rounded-lg mb-6 flex items-start gap-3">
                    <svg class="w-6 h-6 text-green-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h2 class="text-lg font-bold text-green-800">FICHA TÉCNICA VÁLIDA Y AUTÉNTICA</h2>
                        <p class="text-sm text-green-700">
                            Este documento ha sido verificado mediante hash criptográfico y es oficial
                        </p>
                    </div>
                </div>
            @else
                <div class="badge-invalid p-4 rounded-lg mb-6 flex items-start gap-3">
                    <svg class="w-6 h-6 text-red-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <div>
                        <h2 class="text-lg font-bold text-red-800">✗ FICHA NO VÁLIDA</h2>
                        <p class="text-sm text-red-700">
                            El hash de validación no coincide. Este documento ha sido alterado o no es auténtico.
                            La información contenida <strong>no debe considerarse confiable</strong> para efectos oficiales.
                        </p>
                    </div>
                </div>
            @endif

            <!-- Información del Documento -->
            <div class="mb-6">
                <h3 class="text-md font-bold text-[#2c3e50] uppercase tracking-wide mb-3">
                    Información del Documento
                </h3>
                <div class="bg-gray-50 rounded-lg p-4 space-y-2 border border-gray-200">
                    <div class="flex justify-between">
                        <span class="info-label">Código de Ficha:</span>
                        <span class="font-mono text-gray-800 font-semibold">{{ $ficha->codigo_ficha }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Fecha de Generación:</span>
                        <span class="info-value">{{ $ficha->fecha_generacion->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Generado por:</span>
                        <span class="info-value">{{ $ficha->user->name ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="info-label">Hash de Validación:</span>
                        </div>
                        <div class="hash-display">{{ $ficha->hash_validacion }}</div>
                    </div>
                </div>
            </div>

            <!-- Avance Total Destacado -->
            @php
                $avanceTotal = $ficha->datos_snapshot['vivienda']['avance_total'] ?? 0;
            @endphp
            <div class="avance-box mb-6">
                <p class="text-sm uppercase tracking-wider opacity-90 mb-1">Avance Total de la Vivienda</p>
                <div class="avance-value">{{ number_format($avanceTotal, 1) }}%</div>
            </div>

            <!-- Datos de la Vivienda -->
            <div class="mb-6">
                <h3 class="text-md font-bold text-[#2c3e50] uppercase tracking-wide mb-3">
                    Datos de la Vivienda
                </h3>
                <div class="bg-gray-50 rounded-lg p-4 space-y-2 border border-gray-200">
                    @php
                        $vivienda = $ficha->datos_snapshot['vivienda'] ?? [];
                    @endphp
                    <div class="flex justify-between">
                        <span class="info-label">Código de Vivienda:</span>
                        <span class="info-value font-semibold">{{ $vivienda['codigo_vivienda'] ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Sector:</span>
                        <span class="info-value">{{ $vivienda['sector'] ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Propietario(s):</span>
                        <span class="info-value">{{ $vivienda['propietario'] ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Número de Familias:</span>
                        <span class="info-value">{{ $vivienda['numero_familias'] ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="info-label">Clasificación:</span>
                        @php
                            $etiqueta = $vivienda['etiqueta'] ?? 'gris';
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
                        <span class="info-value">{{ $ficha->datos_snapshot['auditoria']['creado_por'] ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="info-label">Fecha de Registro:</span>
                        <span class="info-value">{{ $ficha->datos_snapshot['auditoria']['fecha_creacion'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Tabla de Obras -->
            @php
                $obras = $ficha->datos_snapshot['obras'] ?? [];
            @endphp
            @if(count($obras) > 0)
                <div class="mb-6">
                    <h3 class="text-md font-bold text-[#2c3e50] uppercase tracking-wide mb-3">
                        Obras Registradas ({{ count($obras) }})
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
                                @php
                                    $categoriaActual = '';
                                @endphp
                                @foreach($obras as $obra)
                                    @if($categoriaActual !== ($obra['categoria'] ?? ''))
                                        <tr class="categoria-header">
                                            <td colspan="4" class="px-3 py-2">
                                                {{ $obra['categoria'] ?? 'Sin categoría' }}
                                            </td>
                                        </tr>
                                        @php
                                            $categoriaActual = $obra['categoria'] ?? '';
                                        @endphp
                                    @endif
                                    <tr class="border-t border-gray-200">
                                        <td class="px-3 py-2 text-gray-500 text-xs">-</td>
                                        <td class="px-3 py-2 text-gray-700 text-xs">{{ $obra['actividad'] ?? 'Sin actividad' }}</td>
                                        <td class="px-3 py-2">
                                            @php
                                                $estatus = $obra['estatus'] ?? 'n_a';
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
                                                        <div class="progress-bar-fill" style="width: {{ min(100, max(0, $obra['porcentaje_avance'] ?? 0)) }}%"></div>
                                                    </div>
                                                    <span class="text-xs font-semibold text-gray-700 min-w-[35px] text-right">
                                                        {{ number_format($obra['porcentaje_avance'] ?? 0, 0) }}%
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-xs text-gray-400">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="mb-6 p-4 border border-dashed border-gray-300 rounded-lg text-center text-gray-500 text-sm">
                    No hay obras registradas para esta vivienda al momento de generar la ficha
                </div>
            @endif

            <!-- Registro Fotográfico (miniaturas) -->
            @if(!empty($vivienda['images_path']) && count($vivienda['images_path']) > 0)
                <div class="mb-6">
                    <h3 class="text-md font-bold text-[#2c3e50] uppercase tracking-wide mb-3">
                        Registro Fotográfico ({{ count($vivienda['images_path']) }} imágenes)
                    </h3>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                        @foreach($vivienda['images_path'] as $path)
                            @php
                                $fullPath = storage_path('app/public/' . $path);
                            @endphp
                            @if(file_exists($fullPath))
                                <div class="aspect-square rounded border border-gray-200 overflow-hidden bg-gray-50">
                                    <img src="{{ asset('storage/' . $path) }}" alt="Imagen" class="w-full h-full object-cover">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- <!-- Botón de descarga -->
            @if($ficha->esValida())
                <a href="{{ route('fichas-tecnicas.download', $ficha->id) }}" 
                   target="_blank"
                   class="block w-full py-4 bg-[#3b4a5e] hover:bg-[#2c3e50] text-white text-center font-bold rounded-lg transition-all transform hover:scale-[1.01] shadow-md">
                    Descargar PDF Completo de la Ficha Técnica
                </a>
            @else
                <div class="block w-full py-4 bg-gray-300 text-gray-500 text-center font-bold rounded-lg cursor-not-allowed">
                    Descarga no disponible (documento alterado)
                </div>
            @endif --}}

        </div> <!-- /cuerpo -->

        <!-- ========================================================= -->
        <!-- FOOTER (institucional)                                    -->
        <!-- ========================================================= -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 text-center text-xs text-[#5a6b7c]">
            <p class="font-semibold">Ministerio del Poder Popular para Obras Públicas</p>
            <p class="mt-1 text-[10px]">Validación generada el {{ now()->format('d/m/Y') }}</p>
            <!--<p class="mt-1 text-[10px] font-bold">Secretaría General de Gobierno · Estado La Guaira</p>-->
        </div>

    </div> <!-- /container -->

</body>
</html>