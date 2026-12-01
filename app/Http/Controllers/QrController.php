<?php

namespace App\Http\Controllers;

use App\Models\Vivienda;
use App\Services\QrService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class QrController extends Controller
{
    private QrService $qrService;

    /**
     * Inyección de dependencias del servicio QR
     * Esto nos permite reutilizar la lógica compatible con chillerlan/php-qrcode v6.x
     */
    public function __construct(QrService $qrService)
    {
        $this->qrService = $qrService;
    }

    /**
     * Generar PDF con etiquetas QR (4 por página, horizontal)
     */
    public function generateLabels(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->hasAnyRole(['Super Admin', 'Supervisor', 'Usuario de Carga'])) {
            abort(403, 'No tienes permiso para generar etiquetas QR.');
        }

        // Validar IDs de viviendas seleccionadas
        $validated = $request->validate([
            'vivienda_ids'   => 'required|array|min:1|max:200',
            'vivienda_ids.*' => 'required|string|exists:viviendas,id',
        ]);

        $viviendas = Vivienda::whereIn('id', $validated['vivienda_ids'])
            ->orderBy('codigo_vivienda')
            ->get();

        if ($viviendas->isEmpty()) {
            return back()->with('error', 'No se encontraron viviendas válidas.');
        }

        // Generar las imágenes QR en Data URI (base64) para cada vivienda
        $qrData = $this->generarQrCodes($viviendas);

        // Si no se pudo generar ningún QR, abortar
        if (empty($qrData)) {
            return back()->with('error', 'No se pudo generar ningún código QR. Revisa los logs.');
        }

        // Configuración DomPDF
        $pdf = Pdf::loadView('pdf.qr-etiquetas', [
            'qrData' => $qrData,
            'fecha'  => now()->translatedFormat('d/m/Y H:i'),
        ])
        ->setPaper('a4', 'landscape')
        ->setOption('isHtml5ParserEnabled', true)
        ->setOption('isRemoteEnabled', true)
        ->setOption('defaultFont', 'Helvetica')
        ->setOption('dpi', 150) // Buena calidad para impresión
        ->setOption('margin_top', 5)
        ->setOption('margin_right', 5)
        ->setOption('margin_bottom', 5)
        ->setOption('margin_left', 5);

        $filename = 'Etiquetas_QR_' . now()->format('Ymd_His') . '.pdf';

        Log::info('[QR] Etiquetas generadas exitosamente', [
            'user_id'  => $user->id,
            'cantidad' => count($qrData),
            'archivo'  => $filename,
        ]);

        return $pdf->download($filename);
    }

    /**
     * Genera imágenes QR en Data URI (base64) para cada vivienda
     * usando el QrService que ya está adaptado a chillerlan/php-qrcode v6.x
     */
    private function generarQrCodes($viviendas): array
    {
        $qrData = [];

        foreach ($viviendas as $vivienda) {
            // El contenido del QR es la URL pública de validación de la vivienda
            $qrContent = route('viviendas.publica', ['qrToken' => $vivienda->qr_token]);

            try {
                // Usamos generateDataUri() que devuelve "data:image/png;base64,..."
                // ideal para incrustar directamente en el HTML del PDF
                $qrBase64 = $this->qrService->generateDataUri(
                    content: $qrContent,
                    size: 300,   // Tamaño aproximado en píxeles
                    margin: 2    // Margen blanco (quiet zone) pequeño para maximizar el QR
                );

                $qrData[] = [
                    'codigo_vivienda' => $vivienda->codigo_vivienda,
                    'qr_image'        => $qrBase64, // Data URI listo para <img src="...">
                    'sector'          => $vivienda->sector,
                    'propietario'     => $vivienda->propietario,
                ];
            } catch (\Throwable $e) {
                Log::error('[QR] Error generando QR para vivienda', [
                    'vivienda_id'       => $vivienda->id,
                    'codigo_vivienda'   => $vivienda->codigo_vivienda,
                    'error'             => $e->getMessage(),
                ]);
                // Continuamos con las siguientes viviendas sin romper todo el proceso
            }
        }

        return $qrData;
    }
}