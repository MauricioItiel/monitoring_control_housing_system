<?php

namespace App\Services;

use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\WebpEncoder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageService
{
    /**
     * Procesa y comprime una imagen a formato WebP
     * Compatible con Intervention Image v4.x
     * 
     * @param UploadedFile $file Archivo subido
     * @param string $directory Directorio de destino (ej: 'inspecciones/casas')
     * @param int $quality Calidad de compresión (1-100, recomendado 80-85)
     * @param int $maxWidth Ancho máximo (mantiene aspect ratio)
     * @param int $maxHeight Alto máximo (mantiene aspect ratio)
     * @return string Ruta relativa del archivo guardado
     */
    public function processAndSave(
        UploadedFile $file,
        string $directory = 'uploads',
        int $quality = 82,
        int $maxWidth = 1920,
        int $maxHeight = 1920
    ): string {
        // Generar nombre único
        $filename = uniqid() . '_' . time() . '.webp';
        $path = $directory . '/' . $filename;

        // ⭐ Intervention Image v4: usar decode()
        $image = Image::decode($file);
        
        // Redimensionar manteniendo aspect ratio
        $image->scaleDown(width: $maxWidth, height: $maxHeight);
        
        // ⭐ v4: Usar WebpEncoder directamente
        $encoded = $image->encode(new WebpEncoder(quality: $quality));

        // Guardar en storage público (cast a string para obtener binario)
        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    /**
     * Procesa múltiples imágenes
     * 
     * @param array $files Array de UploadedFile
     * @param string $directory Directorio de destino
     * @param int $quality Calidad de compresión
     * @return array Array de rutas relativas
     */
    public function processMultiple(
        array $files,
        string $directory = 'uploads',
        int $quality = 82
    ): array {
        $paths = [];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $paths[] = $this->processAndSave($file, $directory, $quality);
            }
        }

        return $paths;
    }

    /**
     * Elimina una imagen del storage
     * 
     * @param string $path Ruta relativa del archivo
     * @return bool
     */
    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }

    /**
     * Elimina múltiples imágenes
     * 
     * @param array $paths Array de rutas relativas
     * @return void
     */
    public function deleteMultiple(array $paths): void
    {
        foreach ($paths as $path) {
            $this->delete($path);
        }
    }

    /**
     * Crea una miniatura (thumbnail)
     * Compatible con Intervention Image v4.x
     * 
     * @param UploadedFile $file Archivo subido
     * @param string $directory Directorio de destino
     * @param int $width Ancho del thumbnail
     * @param int $height Alto del thumbnail
     * @param int $quality Calidad
     * @return string Ruta del thumbnail
     */
    public function createThumbnail(
        UploadedFile $file,
        string $directory = 'thumbnails',
        int $width = 300,
        int $height = 300,
        int $quality = 75
    ): string {
        $filename = 'thumb_' . uniqid() . '_' . time() . '.webp';
        $path = $directory . '/' . $filename;

        // ⭐ Intervention Image v4: decode() + cover() + encode()
        $image = Image::decode($file);
        $image->cover($width, $height);
        $encoded = $image->encode(new WebpEncoder(quality: $quality));

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }
}