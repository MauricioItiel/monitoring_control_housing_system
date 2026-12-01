<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ficha Técnica - {{ $ficha->codigo_ficha }}</title>
    <style>
        /* ===== RESET Y BASE ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #1e293b;
            background: #ffffff;
            padding: 20px 25px;
        }

        /* ===== ENCABEZADO CON DOS LOGOS ===== */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #2c3e50;
        }

        .header-row {
            display: table-row;
        }

        .header-cell {
            display: table-cell;
            vertical-align: middle;
            width: 20%;
        }

        .header-cell-center {
            display: table-cell;
            vertical-align: middle;
            width: 60%;
            text-align: center;
        }

        .header-cell:first-child {
            text-align: left;
        }

        .header-cell:last-child {
            text-align: right;
        }

        .logo-left,
        .logo-right {
            width: 70px;
            height: auto;
            display: inline-block;
            vertical-align: middle;
        }

        .header-title {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.3;
        }

        .header-subtitle {
            font-size: 10px;
            font-weight: 600;
            color: #5a6b7c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* ===== CUERPO DEL DOCUMENTO ===== */
        .certificate-body {
            background: transparent;
            border: none;
            padding: 0;
            margin-top: 0;
            box-shadow: none;
        }

        /* ===== INFORMACIÓN DE LA VIVIENDA ===== */
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }

        .info-row {
            display: table-row;
        }

        .info-item {
            display: table-cell;
            padding: 3px 8px 3px 0;
            border-bottom: 1px solid #e5e7eb;
            width: 50%;
        }

        .info-item:nth-child(odd) {
            padding-right: 20px;
        }

        .info-label {
            font-weight: 600;
            color: #4a5a6b;
            font-size: 10.5px;
            letter-spacing: 0.2px;
            display: inline-block;
            min-width: 160px;
        }

        .info-value {
            color: #1e293b;
            font-weight: 400;
            font-size: 10.5px;
        }

        /* ===== AVANCE TOTAL DESTACADO ===== */
        .avance-box {
            display: table;
            width: 100%;
            margin: 12px 0;
            border: 2px solid #2c3e50;
            background: #f1f5f9;
        }

        .avance-box-cell {
            display: table-cell;
            text-align: center;
            vertical-align: middle;
            padding: 10px;
        }

        .avance-label {
            font-size: 11px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .avance-value {
            font-size: 28px;
            font-weight: 900;
            color: #1e40af;
            margin-top: 2px;
        }

        /* ===== BADGE DE ETIQUETA ===== */
        .badge-etiqueta {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: white;
        }

        /* ===== TABLA DE OBRAS ===== */
        .table-wrapper {
            border: 1px solid #d1d5db;
            margin: 16px 0 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }

        table thead {
            background: #3b4a5e;
            color: white;
        }

        table th {
            padding: 6px 8px;
            text-align: left;
            font-weight: 700;
            letter-spacing: 0.3px;
            border-right: 1px solid #5a6b7c;
        }

        table th:last-child {
            border-right: none;
        }

        table td {
            padding: 5px 8px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
            vertical-align: top;
        }

        table td:last-child {
            border-right: none;
        }

        table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* ===== FILA DE CATEGORÍA ===== */
        .categoria-row {
            background-color: #e0e7ff !important;
        }

        .categoria-row td {
            font-weight: 700;
            color: #4338ca;
            padding: 5px 8px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #c7d2fe;
        }

        /* ===== ESTATUS ===== */
        .estatus {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .estatus-por_iniciar { background: #fee2e2; color: #991b1b; }
        .estatus-en_desarrollo { background: #fef3c7; color: #92400e; }
        .estatus-culminado { background: #d1fae5; color: #065f46; }
        .estatus-n_a { background: #f3f4f6; color: #6b7280; }

        /* ===== BARRA DE PROGRESO ===== */
        .progress-wrapper {
            display: table;
            width: 100%;
        }

        .progress-cell-bar {
            display: table-cell;
            width: 70%;
            vertical-align: middle;
        }

        .progress-cell-text {
            display: table-cell;
            width: 30%;
            vertical-align: middle;
            text-align: right;
            font-weight: 700;
            font-size: 9px;
            padding-left: 5px;
        }

        .progress-bar-container {
            width: 100%;
            height: 10px;
            background: #e5e7eb;
            border: 1px solid #d1d5db;
            position: relative;
        }

        .progress-bar-fill {
            height: 100%;
            background: #4f46e5;
        }

        /* ===== GALERÍA DE IMÁGENES ===== */
        .images-section {
            margin: 16px 0;
            page-break-inside: avoid;
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 4px;
        }

        .images-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .images-row {
            display: table-row;
        }

        .image-cell {
            display: table-cell;
            width: 20%;
            padding: 3px;
            text-align: center;
            vertical-align: top;
        }

        .image-cell img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border: 1px solid #d1d5db;
        }

        /* ===== TEXTO LEGAL ===== */
        .legal-text {
            margin: 16px 0 18px;
            padding: 12px 16px;
            background: #f8fafc;
            border-left: 3px solid #2c3e50;
            font-size: 10px;
            line-height: 1.6;
            text-align: justify;
            color: #1e293b;
        }

        .legal-text strong {
            color: #2c3e50;
        }

        .legal-text .highlight {
            background: #e5e9f0;
            padding: 1px 6px;
            border-radius: 3px;
            font-weight: 700;
            color: #1e293b;
        }

        /* ===== FOOTER ===== */
        .footer {
            display: table;
            table-layout: fixed;
            width: 100%;
            margin-top: 16px;
            padding-top: 10px;
            border-top: 1px solid #d1d5db;
            page-break-inside: avoid;
            page-break-before: avoid;
        }

        .footer-cell {
            display: table-cell;
            vertical-align: bottom;
            width: 50%;
        }

        .footer-left {
            text-align: left;
        }

        .footer-right {
            text-align: right;
        }

        .codigo {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            font-weight: 700;
            color: #2c3e50;
            background: #f1f3f5;
            padding: 3px 12px;
            border-radius: 4px;
            display: inline-block;
            letter-spacing: 0.3px;
            margin-bottom: 3px;
        }

        .fecha-info {
            font-size: 9px;
            color: #5a6b7c;
            line-height: 1.4;
        }

        .fecha-info span {
            font-weight: 600;
            color: #1e293b;
        }

        .hash-label {
            font-size: 8px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
            margin-top: 6px;
            margin-bottom: 2px;
            letter-spacing: 0.3px;
        }

        .hash-box {
            font-family: 'Courier New', monospace;
            font-size: 7px;
            color: #475569;
            background: #f1f5f9;
            padding: 4px 6px;
            border-radius: 3px;
            border: 1px solid #e2e8f0;
            word-break: break-all;
            line-height: 1.3;
            max-width: 300px;
        }

        .qr-container {
            display: inline-block;
            text-align: center;
            background: white;
            padding: 4px;
            border: 1px solid #d1d5db;
        }

        .qr-container img {
            width: 80px;
            height: 80px;
            display: block;
            margin: 0 auto;
        }

        .qr-label {
            font-size: 7px;
            color: #5a6b7c;
            margin-top: 2px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* ===== SELLO DECORATIVO ===== */
        .stamp {
            position: absolute;
            bottom: 60px;
            right: 30px;
            opacity: 0.04;
            font-size: 50px;
            color: #2c3e50;
            transform: rotate(-12deg);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 8px;
            pointer-events: none;
        }

        /* ===== MENSAJE SIN DATOS ===== */
        .empty-message {
            text-align: center;
            padding: 20px;
            border: 1px dashed #d1d5db;
            color: #6b7280;
            margin: 16px 0;
            font-size: 10px;
            font-style: italic;
        }

        /* ===== FOOTER INSTITUCIONAL CENTRADO ===== */
        .footer-institucional {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid #d1d5db;
            text-align: center;
            font-size: 9px;
            color: #5a6b7c;
            page-break-inside: avoid;
        }

        .footer-institucional .entity {
            font-weight: 700;
            color: #2c3e50;
            font-size: 10px;
            margin-bottom: 3px;
        }

        .footer-institucional .fecha-validacion {
            font-size: 8px;
            margin-top: 2px;
        }

        /* ===== IMPRESIÓN ===== */
        @media print {
            body {
                padding: 12px 18px;
            }
            .header {
                border-bottom-width: 1.5px;
            }
            .qr-container {
                border: 1px solid #d1d5db;
            }
            .stamp {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================================ -->
    <!-- HEADER: Logo izquierda | Título | Logo derecha               -->
    <!-- ============================================================ -->
    <div class="header">
        <div class="header-row">
            <div class="header-cell">
                @php
                    $logoIzqPath = public_path('/logo.png');
                @endphp
                @if(file_exists($logoIzqPath))
                    <img src="{{ $logoIzqPath }}" alt="Logo Gobierno" class="logo-left">
                @endif
            </div>
            <div class="header-cell-center">
                <div class="header-title">
                    Ficha Técnica de Vivienda
                </div>
            </div>
            <div class="header-cell">
                @php
                    $logoDerPath = public_path('/obras_publicas.png');
                @endphp
                @if(file_exists($logoDerPath))
                    <img src="{{ $logoDerPath }}" alt="Logo Institución" class="logo-right">
                @endif
            </div>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- CUERPO PRINCIPAL                                              -->
    <!-- ============================================================ -->
    <div class="certificate-body">

        <!-- Información del Documento -->
        <div style="margin-bottom: 14px;">
            <div style="font-size: 12px; font-weight: 700; color: #2c3e50; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; border-bottom: 1px solid #d1d5db; padding-bottom: 4px;">
                Información del Documento
            </div>
            <div style="background: #f8fafc; border: 1px solid #e5e7eb; padding: 10px; border-radius: 4px;">
                <div style="display: table; width: 100%; margin-bottom: 4px;">
                    <div style="display: table-cell; width: 40%; font-weight: 600; color: #4a5a6b; font-size: 10px;">Código de Ficha:</div>
                    <div style="display: table-cell; font-family: 'Courier New', monospace; font-weight: 700; color: #1e293b; font-size: 10px;">{{ $ficha->codigo_ficha }}</div>
                </div>
                <div style="display: table; width: 100%; margin-bottom: 4px;">
                    <div style="display: table-cell; width: 40%; font-weight: 600; color: #4a5a6b; font-size: 10px;">Fecha de Generación:</div>
                    <div style="display: table-cell; color: #1e293b; font-size: 10px;">{{ $ficha->fecha_generacion->format('d/m/Y') }}</div>
                </div>
                <div style="display: table; width: 100%; margin-bottom: 4px;">
                    <div style="display: table-cell; width: 40%; font-weight: 600; color: #4a5a6b; font-size: 10px;">Generado por:</div>
                    <div style="display: table-cell; color: #1e293b; font-size: 10px;">{{ $user->name ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <!-- Avance Total Destacado -->
        <div class="avance-box">
            <div class="avance-box-cell">
                <div class="avance-label">Avance Total de la Vivienda</div>
                <div class="avance-value">{{ number_format($datos['vivienda']['avance_total'] ?? 0, 1) }}%</div>
            </div>
        </div>

        <!-- Datos de la Vivienda -->
        <div style="margin-bottom: 14px;">
            <div style="font-size: 12px; font-weight: 700; color: #2c3e50; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; border-bottom: 1px solid #d1d5db; padding-bottom: 4px;">
                Datos de la Vivienda
            </div>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-item">
                        <span class="info-label">CÓDIGO DE VIVIENDA</span>
                        <span class="info-value" style="font-weight: 600;">{{ $datos['vivienda']['codigo_vivienda'] ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">SECTOR</span>
                        <span class="info-value">{{ $datos['vivienda']['sector'] ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-item">
                        <span class="info-label">PROPIETARIO(S)</span>
                        <span class="info-value">{{ $datos['vivienda']['propietario'] ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">NÚMERO DE FAMILIAS</span>
                        <span class="info-value">{{ $datos['vivienda']['numero_familias'] ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-item">
                        <span class="info-label">CLASIFICACIÓN</span>
                        <span class="info-value">
                            @php
                                $etiqueta = $datos['vivienda']['etiqueta'] ?? 'gris';
                                $colorEtiqueta = match($etiqueta) {
                                    'verde' => '#047857',
                                    'amarillo' => '#b45309',
                                    'rojo' => '#b91c1c',
                                    'azul' => '#1e40af',
                                    'negro' => '#1e293b',
                                    default => '#475569'
                                };
                            @endphp
                            <span class="badge-etiqueta" style="background: {{ $colorEtiqueta }};">
                                {{ ucfirst($etiqueta) }}
                            </span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">REGISTRADO POR</span>
                        <span class="info-value">{{ $datos['auditoria']['creado_por'] ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-item">
                        <span class="info-label">FECHA DE REGISTRO</span>
                        <span class="info-value">{{ $datos['auditoria']['fecha_creacion'] ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">ÚLTIMA ACTUALIZACIÓN</span>
                        <span class="info-value">{{ $datos['auditoria']['ultima_actualizacion'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Obras -->
        @if(count($datos['obras'] ?? []) > 0)
            <div style="margin-bottom: 14px;">
                <div style="font-size: 12px; font-weight: 700; color: #2c3e50; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; border-bottom: 1px solid #d1d5db; padding-bottom: 4px;">
                    Obras Registradas ({{ count($datos['obras']) }})
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 22%;">CATEGORÍA</th>
                                <th style="width: 30%;">ACTIVIDAD</th>
                                <th style="width: 15%;">ESTATUS</th>
                                <th style="width: 18%;">AVANCE</th>
                                <th style="width: 15%;">OBSERVACIÓN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $categoriaActual = '';
                            @endphp
                            @foreach($datos['obras'] as $obra)
                                @if($categoriaActual !== ($obra['categoria'] ?? ''))
                                    <tr class="categoria-row">
                                        <td colspan="5">{{ $obra['categoria'] ?? 'Sin categoría' }}</td>
                                    </tr>
                                    @php
                                        $categoriaActual = $obra['categoria'] ?? '';
                                    @endphp
                                @endif
                                <tr>
                                    <td>-</td>
                                    <td>{{ $obra['actividad'] ?? 'Sin actividad' }}</td>
                                    <td>
                                        @php
                                            $estatus = $obra['estatus'] ?? 'n_a';
                                        @endphp
                                        <span class="estatus estatus-{{ $estatus }}">
                                            {{ ucfirst(str_replace('_', ' ', $estatus)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($estatus !== 'n_a')
                                            <div class="progress-wrapper">
                                                <div class="progress-cell-bar">
                                                    <div class="progress-bar-container">
                                                        <div class="progress-bar-fill" style="width: {{ min(100, max(0, $obra['porcentaje_avance'] ?? 0)) }}%"></div>
                                                    </div>
                                                </div>
                                                <div class="progress-cell-text">
                                                    {{ number_format($obra['porcentaje_avance'] ?? 0, 0) }}%
                                                </div>
                                            </div>
                                        @else
                                            <span style="color: #9ca3af;">N/A</span>
                                        @endif
                                    </td>
                                    <td style="font-size: 8.5px;">{{ $obra['observacion'] ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="empty-message">
                No hay obras registradas para esta vivienda al momento de generar la ficha
            </div>
        @endif

       {{--  <!-- Registro Fotográfico -->
        @if(!empty($datos['vivienda']['images_path']) && count($datos['vivienda']['images_path']) > 0)
            <div class="images-section">
                <div class="section-title">Registro Fotográfico ({{ count($datos['vivienda']['images_path']) }} imágenes)</div>
                <div class="images-grid">
                    @foreach(array_chunk($datos['vivienda']['images_path'], 5) as $row)
                        <div class="images-row">
                            @foreach($row as $path)
                                @php
                                    $fullPath = storage_path('app/public/' . $path);
                                @endphp
                                @if(file_exists($fullPath))
                                    <div class="image-cell">
                                        <img src="{{ $fullPath }}" alt="Imagen">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Texto legal -->
        <div class="legal-text">
            El presente documento constituye una <strong>FICHA TÉCNICA DE VIVIENDA</strong>, emitida en calidad de 
            <strong>COMPROBANTE DE VALIDACIÓN</strong> del estado actual de las obras registradas en el sistema, 
            con el fin de documentar el avance físico y la clasificación visual de la vivienda para efectos de 
            seguimiento, planificación y ejecución de los planes de rehabilitación de infraestructura y atención 
            social integral.
            <br><br>
            La información aquí contenida ha sido debidamente convalidada y sistematizada por el 
            <strong>Ministerio del Poder Popular para Obras Públicas</strong>. Este documento no revierte carácter 
            legal e institucional distinto al de <strong>COMPROBANTE TÉCNICO DE AVANCE</strong>, y su validez está 
            sujeta a la verificación mediante el código QR y hash de validación mostrados.
            <br><br>
            Registrado oficialmente bajo el código correlativo
            <span class="highlight">{{ $ficha->codigo_ficha }}</span>, con fecha de generación en sistema del
            <strong>{{ $ficha->fecha_generacion->format('d/m/Y') }}</strong>.
        </div> --}}

        <!-- ============================================================ -->
        <!-- FOOTER CON QR Y HASH                                        -->
        <!-- ============================================================ -->
        <div class="footer">
            <div class="footer-cell footer-left">
                <div class="codigo">{{ $ficha->codigo_ficha }}</div>
                <div class="fecha-info">
                    <span>Generado:</span> {{ $ficha->fecha_generacion->format('d/m/Y') }}
                </div>
                <div class="hash-label">Hash de validación:</div>
                <div class="hash-box">{{ $ficha->hash_validacion }}</div>
            </div>
            <div class="footer-cell footer-right">
                <div class="qr-container">
                    @php
                        try {
                            $qrService = app(\App\Services\QrService::class);
                            $qrDataUri = $qrService->generateDataUri($ficha->urlPublica(), 150);
                        } catch (\Exception $e) {
                            $qrDataUri = null;
                        }
                    @endphp
                    @if($qrDataUri)
                        <img src="{{ $qrDataUri }}" alt="Código QR de validación">
                    @endif
                    <div class="qr-label">Escanear para validar</div>
                </div>
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- FOOTER INSTITUCIONAL CENTRADO                                -->
        <!-- ============================================================ -->
        <div class="footer-institucional">
            <div class="entity">Ministerio del Poder Popular para Obras Públicas</div>
            <div class="fecha-validacion">Ficha generada el {{ now()->format('d/m/Y') }}</div>
        </div>

        <!-- Sello decorativo muy sutil -->
        <div class="stamp">VÁLIDO</div>

    </div> <!-- /.certificate-body -->

</body>
</html>