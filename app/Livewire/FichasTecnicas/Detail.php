<?php

namespace App\Livewire\FichasTecnicas;

use App\Models\FichaTecnicaVivienda;
use App\Services\QrService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Detail extends Component
{
    public FichaTecnicaVivienda $ficha;
    public bool $showQrModal = false;

    public function mount(FichaTecnicaVivienda $ficha): void
    {
        $user = Auth::user();

        if (!$user->hasRole(['Super Admin', 'Supervisor', 'Usuario de Carga', 'Usuario Vista'])) {
            abort(403, 'No tienes permiso para ver esta ficha técnica.');
        }

        if (!$ficha || !$ficha->exists) {
            abort(404, 'Ficha técnica no encontrada.');
        }

        $this->ficha = $ficha->load(['vivienda.usuario', 'user']);
    }

    public function toggleQrModal(): void
    {
        $this->showQrModal = !$this->showQrModal;
    }

    public function deleteFicha(): void
    {
        $user = Auth::user();

        if (!$user->hasRole('Super Admin')) {
            session()->flash('error', 'No tienes permiso para eliminar fichas técnicas.');
            return;
        }

        try {
            $codigo = $this->ficha->codigo_ficha;
            $this->ficha->delete();

            session()->flash('success', "Ficha técnica {$codigo} eliminada correctamente.");

            $this->redirect(route('fichas-tecnicas.index'), navigate: true);
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }

    public function render(QrService $qrService)
    {
        $qrImage = null;
        try {
            if ($this->ficha->qr_token) {
                $qrImage = $qrService->generateDataUri($this->ficha->urlPublica(), 250);
            }
        } catch (\Exception $e) {
            \Log::warning('Error generando QR de ficha: ' . $e->getMessage());
        }

        $datos = $this->ficha->datos_snapshot ?? [];
        $viviendaData = $datos['vivienda'] ?? [];
        $obras = $datos['obras'] ?? [];
        $auditoria = $datos['auditoria'] ?? [];

        // Agrupar obras por categoría
        $obrasPorCategoria = collect($obras)->groupBy('categoria');

        return view('livewire.fichas-tecnicas.detail', [
            'datos' => $datos,
            'viviendaData' => $viviendaData,
            'obrasPorCategoria' => $obrasPorCategoria,
            'auditoria' => $auditoria,
            'esValida' => $this->ficha->esValida(),
            'qrImage' => $qrImage,
        ]);
    }
}