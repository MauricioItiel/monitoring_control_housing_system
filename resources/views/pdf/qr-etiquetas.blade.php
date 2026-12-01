<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>Etiquetas QR - Viviendas</title>
<style>
    /* ═══════════════════════════════════════════════ */
    /* CONFIGURACIÓN DE PÁGINA                         */
    /* A4 horizontal 297×210mm · margen 8mm            */
    /* Área útil: 281 × 194 mm                         */
    /* ═══════════════════════════════════════════════ */
    @page {
        size: A4 landscape;
        margin: 8mm;
    }

    html, body {
        margin: 0;
        padding: 0;
        font-family: 'Helvetica', 'Arial', sans-serif;
        color: #1a1a1a;
        background: #ffffff;
        /* TRUCO: colapsa cualquier nodo de texto en blanco
           que DomPDF pudiera interpretar como contenido */
        font-size: 0;
        line-height: 0;
    }

    /* ═══════════════════════════════════════════════ */
    /* CONTENEDOR DE PÁGINA (una por cada 6 QR)        */
    /* ═══════════════════════════════════════════════ */
    .page {
        width: 281mm;
        height: 193mm;
        page-break-inside: avoid;
        overflow: hidden;
    }

    /* ═══════════════════════════════════════════════ */
    /* REJILLA 3 × 2                                   */
    /* ═══════════════════════════════════════════════ */
    .grid {
        width: 281mm;
        height: 193mm;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .grid > tbody > tr > td {
        width: 93.67mm;      /* 281mm ÷ 3 columnas */
        height: 96.5mm;      /* 193mm ÷ 2 filas    */
        padding: 3mm;
        text-align: center;
        vertical-align: middle;
        border: 1px dashed #d9d9d9;
    }

    /* Solo se conservan las líneas interiores */
    .grid td.no-top    { border-top: none; }
    .grid td.no-left   { border-left: none; }
    .grid td.no-right  { border-right: none; }
    .grid td.no-bottom { border-bottom: none; }

    /* ═══════════════════════════════════════════════ */
    /* TABLA INTERNA DE CADA ETIQUETA                  */
    /* Garantiza apilado vertical:                     */
    /*   Logo → QR → Código → Sector                   */
    /* ═══════════════════════════════════════════════ */
    .etiqueta {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }

    .etiqueta > tbody > tr > td {
        border: none;
        padding: 0;
        text-align: center;
        vertical-align: middle;
        background: transparent;
    }

    .etiqueta .row-logo { padding-bottom: 1mm; }
    .etiqueta .row-qr   { padding-bottom: 1mm; }
    .etiqueta .row-code { padding-bottom: 1mm; }

    /* ═══════════════════════════════════════════════ */
    /* ELEMENTOS VISUALES                              */
    /* ═══════════════════════════════════════════════ */
    .logo {
        display: block;
        width: 25mm;
        height: 20mm;
        max-height: 20mm;
        margin: 0 auto;
    }

    .qr-image {
        display: block;
        width: 45mm;
        height: 45mm;
        margin: 0 auto;
    }

    .codigo {
        display: block;
        font-size: 13pt;
        font-weight: bold;
        color: #111111;
        text-align: center;
        line-height: 1.15;
        word-wrap: break-word;
        margin: 0;
        padding: 0;
    }

    .sector {
        display: block;
        font-size: 9pt;
        font-weight: 500;
        color: #555555;
        text-align: center;
        line-height: 1.15;
        word-wrap: break-word;
        margin: 0;
        padding: 0;
    }
</style>
</head>
<body>
@php
    // Agrupar los QR en bloques de 6 para formar páginas
    $chunks = array_chunk($qrData, 6);

    // Preparar el logo en Base64 (100% compatible con DomPDF)
    $logoPath = public_path('logo.png');
    $logoBase64 = '';

    if (file_exists($logoPath)) {
        $logoData = file_get_contents($logoPath);
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($logoData) ?: 'image/png';
        $logoBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($logoData);
    } else {
        // PNG transparente 1×1 como fallback
        $logoBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';
    }
@endphp

@foreach($chunks as $chunk)
<div class="page" @if(!$loop->first) style="page-break-before: always;" @endif>
    <table class="grid">
        <tr>
            {{-- Fila 1 · Columna 1 --}}
            <td class="no-top no-left">
                @if(isset($chunk[0]))
                <table class="etiqueta">
                    <tr><td class="row-logo"><img src="{{ $logoBase64 }}" class="logo" alt="Logo"></td></tr>
                    <tr><td class="row-qr"><img src="{{ $chunk[0]['qr_image'] }}" class="qr-image" alt="QR"></td></tr>
                    <tr><td class="row-code"><div class="codigo">{{ $chunk[0]['codigo_vivienda'] }}</div></td></tr>
                    {{-- <tr><td><div class="sector">{{ $chunk[0]['sector'] }}</div></td></tr> --}}
                </table>
                @endif
            </td>

            {{-- Fila 1 · Columna 2 --}}
            <td class="no-top">
                @if(isset($chunk[1]))
                <table class="etiqueta">
                    <tr><td class="row-logo"><img src="{{ $logoBase64 }}" class="logo" alt="Logo"></td></tr>
                    <tr><td class="row-qr"><img src="{{ $chunk[1]['qr_image'] }}" class="qr-image" alt="QR"></td></tr>
                    <tr><td class="row-code"><div class="codigo">{{ $chunk[1]['codigo_vivienda'] }}</div></td></tr>
                    {{-- <tr><td><div class="sector">{{ $chunk[1]['sector'] }}</div></td></tr> --}}
                </table>
                @endif
            </td>

            {{-- Fila 1 · Columna 3 --}}
            <td class="no-top no-right">
                @if(isset($chunk[2]))
                <table class="etiqueta">
                    <tr><td class="row-logo"><img src="{{ $logoBase64 }}" class="logo" alt="Logo"></td></tr>
                    <tr><td class="row-qr"><img src="{{ $chunk[2]['qr_image'] }}" class="qr-image" alt="QR"></td></tr>
                    <tr><td class="row-code"><div class="codigo">{{ $chunk[2]['codigo_vivienda'] }}</div></td></tr>
                   {{-- <tr><td><div class="sector">{{ $chunk[2]['sector'] }}</div></td></tr> --}}
                </table>
                @endif
            </td>
        </tr>
        <tr>
            {{-- Fila 2 · Columna 1 --}}
            <td class="no-bottom no-left">
                @if(isset($chunk[3]))
                <table class="etiqueta">
                    <tr><td class="row-logo"><img src="{{ $logoBase64 }}" class="logo" alt="Logo"></td></tr>
                    <tr><td class="row-qr"><img src="{{ $chunk[3]['qr_image'] }}" class="qr-image" alt="QR"></td></tr>
                    <tr><td class="row-code"><div class="codigo">{{ $chunk[3]['codigo_vivienda'] }}</div></td></tr>
                   {{-- <tr><td><div class="sector">{{ $chunk[3]['sector'] }}</div></td></tr>  --}}
                </table>
                @endif
            </td>

            {{-- Fila 2 · Columna 2 --}}
            <td class="no-bottom">
                @if(isset($chunk[4]))
                <table class="etiqueta">
                    <tr><td class="row-logo"><img src="{{ $logoBase64 }}" class="logo" alt="Logo"></td></tr>
                    <tr><td class="row-qr"><img src="{{ $chunk[4]['qr_image'] }}" class="qr-image" alt="QR"></td></tr>
                    <tr><td class="row-code"><div class="codigo">{{ $chunk[4]['codigo_vivienda'] }}</div></td></tr>
                    {{-- <tr><td><div class="sector">{{ $chunk[4]['sector'] }}</div></td></tr> --}}
                </table>
                @endif
            </td>

            {{-- Fila 2 · Columna 3 --}}
            <td class="no-bottom no-right">
                @if(isset($chunk[5]))
                <table class="etiqueta">
                    <tr><td class="row-logo"><img src="{{ $logoBase64 }}" class="logo" alt="Logo"></td></tr>
                    <tr><td class="row-qr"><img src="{{ $chunk[5]['qr_image'] }}" class="qr-image" alt="QR"></td></tr>
                    <tr><td class="row-code"><div class="codigo">{{ $chunk[5]['codigo_vivienda'] }}</div></td></tr>
                    {{-- <tr><td><div class="sector">{{ $chunk[5]['sector'] }}</div></td></tr> --}}
                </table>
                @endif
            </td>
        </tr>
    </table>
</div>
@endforeach
</body>
</html>