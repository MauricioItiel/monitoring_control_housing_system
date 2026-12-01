<?php

namespace App\Services;

use App\Models\FichaTecnicaVivienda;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FichaTecnicaPdfService
{
    /**
     * Genera y descarga el PDF de una ficha técnica
     */
    public function download(FichaTecnicaVivienda $ficha)
    {
        try {
            // Cargar relaciones si no están cargadas
            $ficha->load(['vivienda.usuario', 'user']);

            $pdf = Pdf::loadView('pdf.ficha-tecnica', [
                'ficha' => $ficha,
                'vivienda' => $ficha->vivienda,
                'datos' => $ficha->datos_snapshot,
                'user' => $ficha->user,
            ]);

            // Configurar opciones del PDF
            $pdf->setPaper('a4', 'portrait');
            $pdf->setOption('isHtml5ParserEnabled', true);
            $pdf->setOption('isRemoteEnabled', true);

            $filename = 'ficha-tecnica-' . $ficha->codigo_ficha . '.pdf';

            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error generando PDF', [
                'ficha_id' => $ficha->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new \Exception('Error al generar el PDF: ' . $e->getMessage());
        }
    }

    /**
     * Genera el PDF y lo guarda en storage
     */
    public function saveToStorage(FichaTecnicaVivienda $ficha, string $path = null): string
    {
        try {
            $ficha->load(['vivienda.usuario', 'user']);

            $pdf = Pdf::loadView('pdf.ficha-tecnica', [
                'ficha' => $ficha,
                'vivienda' => $ficha->vivienda,
                'datos' => $ficha->datos_snapshot,
                'user' => $ficha->user,
            ]);

            $pdf->setPaper('a4', 'portrait');

            if (!$path) {
                $path = 'fichas-tecnicas/' . $ficha->codigo_ficha . '.pdf';
            }

            Storage::disk('public')->put($path, $pdf->output());

            return $path;

        } catch (\Exception $e) {
            Log::error('Error guardando PDF', [
                'ficha_id' => $ficha->id,
                'error' => $e->getMessage(),
            ]);

            throw new \Exception('Error al guardar el PDF: ' . $e->getMessage());
        }
    }

    /**
     * Genera el PDF y lo devuelve como string (para adjuntar en emails, etc.)
     */
    public function generateString(FichaTecnicaVivienda $ficha): string
    {
        try {
            $ficha->load(['vivienda.usuario', 'user']);

            $pdf = Pdf::loadView('pdf.ficha-tecnica', [
                'ficha' => $ficha,
                'vivienda' => $ficha->vivienda,
                'datos' => $ficha->datos_snapshot,
                'user' => $ficha->user,
            ]);

            $pdf->setPaper('a4', 'portrait');

            return $pdf->output();

        } catch (\Exception $e) {
            Log::error('Error generando PDF como string', [
                'ficha_id' => $ficha->id,
                'error' => $e->getMessage(),
            ]);

            throw new \Exception('Error al generar el PDF: ' . $e->getMessage());
        }
    }
}