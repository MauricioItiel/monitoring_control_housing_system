<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Common\Version;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class QrService
{
    public const DEFAULT_SIZE = 300;
    public const DEFAULT_MARGIN = 10;

    /**
     * Genera un código QR en formato PNG.
     * Compatible con chillerlan/php-qrcode v6.x.
     */
    public function generatePng(
        string $content,
        int $size = self::DEFAULT_SIZE,
        int $margin = self::DEFAULT_MARGIN
    ): string {
        // La versión 6 usa "scale" (tamaño del módulo) en lugar de un tamaño fijo en píxeles.
        // Calculamos un scale aproximado para acercarnos al tamaño deseado.
        // 25 es un número aproximado de módulos para un QR típico.
        $estimatedModules = 25;
        $scale = max(1, (int) floor($size / $estimatedModules));

        $options = new QROptions([
            // Versión: auto-selecciona la más pequeña posible.
            'version'         => Version::AUTO,

            // Nivel de corrección de errores. También acepta el string 'M'.
            'eccLevel'        => EccLevel::M,

            // Clase concreta de salida para PNG (GD).
            'outputInterface' => QRGdImagePNG::class,

            // Devolver datos binarios puros en lugar de un Data URI.
            'outputBase64'    => false,

            // Escala de los módulos.
            'scale'           => $scale,

            // Margen blanco alrededor del QR (quiet zone).
            'quietzoneSize'   => $margin,

            // Fondo transparente desactivado (fondo blanco por defecto).
            'imageTransparent'=> false,
        ]);

        try {
            $qrCode = new QRCode($options);

            // render() devuelve los datos binarios de la imagen PNG.
            return $qrCode->render($content);
        } catch (\Throwable $e) {
            Log::error('Error generando QR: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Genera un código QR en formato Data URI (para incrustar en HTML).
     */
    public function generateDataUri(
        string $content,
        int $size = self::DEFAULT_SIZE,
        int $margin = self::DEFAULT_MARGIN
    ): string {
        $pngData = $this->generatePng($content, $size, $margin);

        return 'data:image/png;base64,' . base64_encode($pngData);
    }

    /**
     * Genera un código QR y lo guarda en el disco "public" de Laravel.
     */
    public function generateAndSave(
        string $content,
        string $path,
        int $size = self::DEFAULT_SIZE,
        int $margin = self::DEFAULT_MARGIN
    ): string {
        $pngData = $this->generatePng($content, $size, $margin);

        Storage::disk('public')->put($path, $pngData);

        return $path;
    }
}